<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Application;
use App\Models\Client;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Tests\Support\EnvironmentFixtures;
use Tests\TestCase;

class SpaNavigationTest extends TestCase
{
    use EnvironmentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        $this->initializeEnvironment();
    }

    protected function tearDown(): void
    {
        DB::purge('environment_testing');
        parent::tearDown();
    }

    private function links(string $html, string $url): \DOMNodeList
    {
        $document = new \DOMDocument;
        @$document->loadHTML($html);

        return (new \DOMXPath($document))->query('//a[@href="'.$url.'"]');
    }

    public function test_dashboard_enables_core_sidebar_links_but_keeps_system_navigation_normal(): void
    {
        $this->staff();

        $response = $this->get(route('dashboard'))->assertOk();

        foreach (['dashboard', 'application.index', 'client.index', 'beneficiary.index'] as $name) {
            $links = $this->links($response->getContent(), route($name));
            $this->assertGreaterThan(0, $links->length, $name);
            foreach ($links as $link) {
                $this->assertTrue($link->hasAttribute('wire:navigate'), $name);
            }
        }
        foreach ($this->links($response->getContent(), route('system.index')) as $link) {
            $this->assertFalse($link->hasAttribute('wire:navigate'));
        }
        $response->assertSee('data-navigate-track', false)
            ->assertSee('data-spa-navigation-loader', false)
            ->assertSee(asset('images/city_logo.webp'), false)
            ->assertSee('Loading page');
    }

    public function test_only_opted_in_tables_render_navigation_metadata(): void
    {
        $columns = collect([['data' => 'name'], ['data' => 'show_route']]);
        $data = collect([['name' => 'Record', 'show_route' => route('application.show', 'example')]]);

        $html = Blade::render('<x-data-table data-table-id="core" :columns="$columns" :data="$data" :navigate="true" />
            <x-data-table data-table-id="ordinary" :columns="$columns" :data="$data" />', compact('columns', 'data'));

        $document = new \DOMDocument;
        @$document->loadHTML($html);
        $xpath = new \DOMXPath($document);
        $this->assertSame('true', $xpath->query('//table[@id="dataTable-core"]')->item(0)->getAttribute('data-navigate-records'));
        $this->assertSame('false', $xpath->query('//table[@id="dataTable-ordinary"]')->item(0)->getAttribute('data-navigate-records'));
    }

    public function test_citizen_lists_keep_the_same_response_and_enable_record_navigation(): void
    {
        $this->citizen();

        foreach (['dashboard', 'application.index', 'client.index', 'beneficiary.index'] as $name) {
            $this->withHeader('X-Livewire-Navigate', '')->get(route($name))->assertOk()
                ->assertSee('data-navigate-records="true"', false);
        }
    }

    public function test_navigation_requests_cannot_read_another_citizens_application(): void
    {
        $owner = $this->citizen();
        $application = Application::factory()->create([
            'client_uuid' => $this->client($owner)->uuid,
            'beneficiary_uuid' => $this->beneficiary($owner)->uuid,
            'relationship_id' => 1,
        ]);
        $this->citizen();

        $this->withHeader('X-Livewire-Navigate', '')->get(route('application.show', $application))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('error', 'You do not have permission to access this page.');
    }

    public function test_nested_pages_move_desktop_breadcrumbs_into_the_header_and_keep_mobile_navigation(): void
    {
        $owner = $this->citizen();
        $client = Client::factory()->create(['user_id' => $owner->id]);
        Address::factory()->for($client, 'addressable')->create([
            'region_code' => '130000000', 'region_name' => 'NCR',
            'municipality_code' => '137607000', 'municipality_name' => 'Taguig City',
            'barangay_code' => '137607001', 'barangay_name' => 'Bagumbayan',
        ]);

        $response = $this->withHeader('X-Livewire-Navigate', '')->get(route('client.show', $client));

        $response->assertOk();
        $document = new \DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new \DOMXPath($document);
        $header = $xpath->query('//div[@id="main-header-web"]')->item(0);
        $this->assertSame(1, $xpath->query('.//nav[@aria-label="Breadcrumb"]', $header)->length);
        $this->assertStringNotContainsString('Today is', $header->textContent);
        $this->assertSame(route('client.index'), $xpath->query('.//nav//a', $header)->item(0)->getAttribute('href'));
        $this->assertSame(1, $xpath->query('//div[contains(concat(" ", normalize-space(@class), " "), " content ")]//nav[contains(@class,"d-lg-none")]')->length);
    }
}
