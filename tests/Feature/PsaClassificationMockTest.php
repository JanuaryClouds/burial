<?php

namespace Tests\Feature;

use App\Livewire\Beneficiary\Edit as EditBeneficiary;
use App\Livewire\Client\Create as CreateClient;
use App\Livewire\Client\Edit as EditClient;
use App\Models\Address;
use App\Models\Beneficiary;
use App\Models\Client;
use App\Models\User;
use App\Services\AddressService;
use App\Services\ConfigurationReadinessService;
use App\Services\PsaClassificationService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class PsaClassificationMockTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.psa_classification.mock' => true, 'services.psa_classification.get' => false,
            'services.psa_classification.endpoint' => '', 'services.psa_classification.version' => '', 'services.psa_classification.api_key' => '',
            'cache.default' => 'array', 'session.driver' => 'array', 'mail.enabled' => false,
            'app.key' => 'base64:'.base64_encode(str_repeat('p', 32)), 'database.default' => 'psa_testing',
            'database.connections.psa_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]]);
        Http::preventStrayRequests();
    }

    protected function tearDown(): void
    {
        DB::purge('psa_testing');
        parent::tearDown();
    }

    #[TestWith(['local', false])]
    #[TestWith(['testing', true])]
    #[TestWith(['demo', false])]
    #[TestWith(['staging', true])]
    public function test_mock_catalog_works_offline_in_supported_environments(string $environment, bool $liveEnabled): void
    {
        $this->app->instance('env', $environment);
        config(['services.psa_classification.get' => $liveEnabled, 'database.default' => 'unconfigured_offline_connection']);
        $psa = app(PsaClassificationService::class);

        $this->assertSame(['13:0:0:0' => 'National Capital Region (NCR)'], $psa->getRegionOptions());
        $this->assertSame(['13:815:0:0' => 'City of Taguig'], $psa->getProvinceOptions('13:0:0:0'));
        $this->assertSame(['13:817:1:0' => 'Pateros'], $psa->getMunicipalityOptions('13:0:0:0'));
        $this->assertCount(38, $psa->getBarangayOptions('13:815:0:0'));
        $this->assertCount(10, $psa->getBarangayOptions('13:817:1:0'));
        Http::assertNothingSent();
    }

    public function test_all_supplied_barangay_names_and_parent_keys_are_preserved_and_sorted(): void
    {
        $expected = json_decode(file_get_contents(base_path('tests/Support/psa-classification-options.json')), true, flags: JSON_THROW_ON_ERROR);
        $psa = app(PsaClassificationService::class);
        foreach (['taguig' => '13:815:0:0', 'pateros' => '13:817:1:0'] as $locality => $parent) {
            $options = $psa->getBarangayOptions($parent);
            $sorted = $options;
            asort($sorted);
            $this->assertSame($sorted, $options);
            $this->assertCount(count($expected[$locality]), $options);
            foreach ($expected[$locality] as $key => $label) {
                $this->assertSame($label, $options[$key]);
            }
        }
        $this->assertSame([], $psa->getBarangayOptions('13:815:1:0'));
        $this->assertSame([], $psa->getBarangayOptions('13:999:0:0'));
        $this->assertSame([], $psa->getProvinceOptions('4:0:0:0'));
        $this->assertSame([], $psa->getMunicipalityOptions('13:815:0:0'));
        Http::assertNothingSent();
    }

    #[TestWith(['production'])]
    #[TestWith(['preview'])]
    public function test_mock_is_rejected_in_unsupported_environments(string $environment): void
    {
        $this->app->instance('env', $environment);
        $row = collect(app(ConfigurationReadinessService::class)->inspect())->keyBy('label')['PSA classification (supplementary)'];
        $this->assertSame('Invalid configuration', $row['status']);
        Http::assertNothingSent();
        $this->expectExceptionMessage('PSA mock data is allowed only');
        app(PsaClassificationService::class);
    }

    public function test_readiness_does_not_require_live_credentials_for_mock(): void
    {
        $row = collect(app(ConfigurationReadinessService::class)->inspect())->keyBy('label')['PSA classification (supplementary)'];
        $this->assertSame('Mock', $row['mode']);
        $this->assertSame('Configuration complete', $row['status']);
        $this->assertStringContainsString('Taguig (38 barangays)', $row['detail']);
        Http::assertNothingSent();
    }

    public function test_disabled_live_service_does_not_implicitly_enable_mock(): void
    {
        config(['services.psa_classification.mock' => false]);
        $this->expectExceptionMessage('PSA Classification not enabled');
        app(PsaClassificationService::class);
    }

    public function test_missing_live_credentials_do_not_implicitly_enable_mock(): void
    {
        config(['services.psa_classification.mock' => false, 'services.psa_classification.get' => true]);
        $this->expectExceptionMessage('PSA Classification requires');
        app(PsaClassificationService::class);
    }

    public function test_live_responses_use_the_api_and_failure_never_activates_mock(): void
    {
        config(['services.psa_classification.mock' => false, 'services.psa_classification.get' => true,
            'services.psa_classification.endpoint' => 'https://psa.test', 'services.psa_classification.version' => 'v1', 'services.psa_classification.api_key' => 'test-key']);
        Http::fake(['https://psa.test/v1/regions*' => Http::sequence()
            ->push(['count' => 1, 'results' => [['reg' => 4, 'area_name' => 'Live region']]])
            ->pushStatus(403)->pushStatus(403)->pushStatus(403)]);
        $this->assertSame(['4:0:0:0' => 'Live region'], app(PsaClassificationService::class)->getRegionOptions());
        Http::assertSent(fn ($request) => str_contains($request->url(), 'token=test-key'));
        $this->expectExceptionMessage('PSA Classification request failed');
        app(PsaClassificationService::class)->getRegionOptions();
    }

    private function database(): User
    {
        foreach (['genders', 'relationships', 'civilStatus', 'religions', 'nationalities', 'educations', 'districts', 'assistances', 'modes'] as $lookup) {
            Cache::put($lookup, collect(), 3600);
        }
        Artisan::call('migrate', ['--database' => 'psa_testing', '--force' => true]);
        foreach (['sexes', 'religions', 'nationalities', 'civil_statuses', 'educations', 'relationships'] as $table) {
            DB::table($table)->insert(['name' => $table]);
        }
        $user = User::factory()->create(['citizen_uuid' => (string) Str::uuid()]);
        $this->actingAs($user);
        session(['citizen.sso_uuid' => $user->citizen_uuid]);

        return $user;
    }

    private function pateros(): array
    {
        return ['regionCode' => '13:0:0:0', 'provinceCode' => null, 'municipalityCode' => '13:817:1:0',
            'barangayCode' => '13:817:1:1', 'regionCode_display' => 'Forged region', 'provinceCode_display' => null,
            'municipalityCode_display' => 'Forged municipality', 'barangayCode_display' => 'Forged barangay',
            'street' => 'Main Street', 'houseNumber' => '12'];
    }

    private function outside(Client|Beneficiary $model): Address
    {
        return Address::factory()->create(['addressable_type' => $model::class, 'addressable_id' => $model->uuid,
            'region_code' => '4', 'region_name' => 'Outside Region', 'province_code' => '21', 'province_name' => 'Outside City',
            'municipality_code' => null, 'municipality_name' => null, 'barangay_code' => '2', 'barangay_name' => 'Outside Barangay']);
    }

    public function test_municipality_saves_trusted_labels_and_keeps_parent_for_reloading(): void
    {
        $user = $this->database();
        $client = Client::factory()->create(['user_id' => $user->id]);

        $address = app(AddressService::class)->store($this->pateros(), $client);

        $this->assertDatabaseHas('addresses', ['uuid' => $address->uuid, 'province_code' => '817', 'municipality_code' => '1', 'province_name' => null, 'municipality_name' => 'Pateros', 'barangay_name' => 'Aguho']);
        Livewire::test(EditClient::class, ['client' => $client->fresh()])
            ->assertSet('addressForm.provinceCode', null)->assertSet('addressForm.municipalityCode', '13:817:1:0')
            ->assertSet('addressForm.barangayCode', '13:817:1:1')->assertCount('barangays', 10);
        Http::assertNothingSent();
    }

    public function test_cross_city_replacement_is_rejected_without_changing_saved_address(): void
    {
        $user = $this->database();
        $client = Client::factory()->create(['user_id' => $user->id]);
        $address = $this->outside($client);
        $data = $this->pateros();
        $data['barangayCode'] = '13:815:0:1';
        try {
            app(AddressService::class)->update($address, $data);
            $this->fail('Cross-city selection was accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('addressForm.barangayCode', $exception->errors());
        }
        $this->assertDatabaseHas('addresses', ['uuid' => $address->uuid, 'region_name' => 'Outside Region', 'barangay_code' => '2']);
    }

    public function test_client_can_edit_other_details_while_saved_address_stays_trusted(): void
    {
        $user = $this->database();
        $client = Client::factory()->create(['user_id' => $user->id, 'date_of_birth' => '1980-01-01']);
        $address = $this->outside($client);

        Livewire::test(EditClient::class, ['client' => $client->fresh()])
            ->assertSet('regions.4:0:0:0', 'Outside Region')
            ->set('form.contactNumber', '09123456789')->set('addressForm.regionCode_display', 'Forged')
            ->call('save')->assertDispatched('notification:alert');

        $this->assertDatabaseHas('clients', ['uuid' => $client->uuid, 'contact_number' => '09123456789']);
        $this->assertDatabaseHas('addresses', ['uuid' => $address->uuid, 'region_name' => 'Outside Region', 'barangay_name' => 'Outside Barangay']);
        $this->assertArrayNotHasKey('4:0:0:0', app(PsaClassificationService::class)->getRegionOptions());
    }

    public function test_beneficiary_editor_preserves_existing_address(): void
    {
        $user = $this->database();
        $beneficiary = Beneficiary::factory()->create(['created_by' => $user->id, 'date_of_birth' => '1950-01-01', 'date_of_death' => '2020-01-01']);
        $address = $this->outside($beneficiary);

        Livewire::test(EditBeneficiary::class, ['beneficiary' => $beneficiary->fresh()])
            ->assertSet('addressForm.barangayCode', '4:21:0:2')->set('form.firstName', 'Updated')
            ->call('save')->assertDispatched('notification:alert');

        $this->assertSame('Updated', $beneficiary->fresh()->first_name);
        $this->assertDatabaseHas('addresses', ['uuid' => $address->uuid, 'region_name' => 'Outside Region']);
    }

    public function test_previous_client_address_is_available_only_to_its_owner_for_autofill(): void
    {
        $user = $this->database();
        $client = Client::factory()->create(['user_id' => $user->id, 'date_of_birth' => '1980-01-01']);
        $address = $this->outside($client);
        Livewire::test(CreateClient::class)->assertSet('addressForm.barangayCode', '4:21:0:2')->assertSee('Outside Barangay');
        $new = Client::factory()->create(['user_id' => $user->id]);
        $data = [...app(AddressService::class)->selection($address), 'street' => 'Main Street', 'houseNumber' => '1'];
        $copy = app(AddressService::class)->store($data, $new);
        $this->assertSame('Outside Barangay', $copy->barangay_name);

        $other = User::factory()->create(['citizen_uuid' => (string) Str::uuid()]);
        $this->actingAs($other);
        $foreign = Client::factory()->create(['user_id' => $other->id]);
        $this->expectException(ValidationException::class);
        app(AddressService::class)->store($data, $foreign);
    }
}
