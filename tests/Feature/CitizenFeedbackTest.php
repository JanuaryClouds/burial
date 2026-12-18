<?php

namespace Tests\Feature;

use App\Models\CitizenFeedback;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CitizenFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
        config(['suspicious-login.monitoring_enabled' => false]);
    }

    public function test_active_clients_can_navigate_from_the_footer_to_help_and_feedback(): void
    {
        SystemSetting::create(['uuid' => Str::uuid()->toString(), 'department_email' => 'office@example.test']);
        $this->actingAs($this->citizen());

        $footer = Blade::render('<x-page-footer />');
        $this->assertStringContainsString('href="'.route('client.help').'"', $footer);
        $this->assertStringNotContainsString('office@example.test', $footer);
        $this->assertStringContainsString(config('app.version'), $footer);

        $this->get(route('client.help'))->assertOk()
            ->assertSee('mailto:office@example.test')
            ->assertSee(route('client.feedback.create'));

        $this->get(route('client.feedback.create'))->assertOk()
            ->assertSee('Overall rating (required)')
            ->assertSee(route('client.feedback.store'));
    }

    public function test_inactive_clients_can_read_help_but_cannot_open_or_submit_feedback(): void
    {
        config(['services.cswdo.department_email' => 'fallback@example.test']);
        $this->actingAs($this->citizen(['is_active' => false]));

        $this->get(route('client.help'))->assertOk()
            ->assertSee('mailto:fallback@example.test')
            ->assertSee('href="'.route('client.help').'"', false)
            ->assertDontSee(route('client.feedback.create'));
        $this->get(route('client.feedback.create'))->assertRedirect(route('dashboard'))->assertSessionHas('error');
        $this->postJson(route('client.feedback.store'), $this->submission())->assertForbidden();
        $this->assertDatabaseEmpty('citizen_feedback');
    }

    #[DataProvider('internalRoles')]
    public function test_internal_accounts_cannot_access_client_help_or_feedback(string $role): void
    {
        $staff = User::factory()->create();
        $staff->assignRole(Role::findOrCreate($role));
        $this->actingAs($staff);

        $this->assertStringNotContainsString(route('client.help'), Blade::render('<x-page-footer />'));
        $this->getJson(route('client.help'))->assertForbidden();
        $this->getJson(route('client.feedback.create'))->assertForbidden();
        $this->postJson(route('client.feedback.store'), $this->submission())->assertForbidden();
        $this->assertDatabaseEmpty('citizen_feedback');
    }

    public static function internalRoles(): array
    {
        return [['CSWDO'], ['superadmin']];
    }

    public function test_signed_out_visitors_cannot_access_client_help_or_feedback(): void
    {
        $this->get(route('client.help'))->assertRedirect();
        $this->get(route('client.feedback.create'))->assertRedirect();
        $this->post(route('client.feedback.store'), $this->submission())->assertRedirect();
        $this->assertDatabaseEmpty('citizen_feedback');
    }

    public function test_feedback_belongs_to_the_signed_in_client_and_retries_save_only_once(): void
    {
        $client = $this->citizen();
        $otherClient = $this->citizen();
        $this->actingAs($client);
        $form = $this->get(route('client.feedback.create'))->assertOk();
        $submission = ['submission_id' => $form->viewData('submissionId'), 'rating' => '4',
            'comment' => 'The instructions were clear.', 'user_id' => $otherClient->id];

        $this->post(route('client.feedback.store'), $submission)
            ->assertRedirect(route('client.feedback.create'));
        $this->post(route('client.feedback.store'), [...$submission, 'rating' => 5])
            ->assertRedirect(route('client.feedback.create'));

        $freshForm = $this->get(route('client.feedback.create'))->assertOk()
            ->assertSee('Thank you. Your feedback has been saved.');
        $this->assertDatabaseCount('citizen_feedback', 1);
        $feedback = CitizenFeedback::query()->sole();
        $this->assertTrue($feedback->user->is($client));
        $this->assertSame(4, $feedback->rating);
        $this->assertSame($submission['comment'], $feedback->comment);
        $this->assertNotSame($feedback->comment, DB::table('citizen_feedback')->value('comment'));

        $this->post(route('client.feedback.store'), [
            'submission_id' => $freshForm->viewData('submissionId'),
            'rating' => 2,
        ])->assertRedirect(route('client.feedback.create'));
        $this->assertDatabaseCount('citizen_feedback', 2);
        $this->assertDatabaseHas('citizen_feedback', ['user_id' => $client->id, 'rating' => 2, 'comment' => null]);
    }

    public function test_invalid_feedback_does_not_save_and_the_client_can_correct_the_form(): void
    {
        $this->actingAs($this->citizen());
        $submission = $this->submission();

        $this->from(route('client.feedback.create'))->post(route('client.feedback.store'), [
            ...$submission, 'rating' => 6, 'comment' => str_repeat('x', 2001),
        ])->assertRedirect(route('client.feedback.create'))->assertSessionHasErrors(['rating', 'comment']);

        $this->assertDatabaseEmpty('citizen_feedback');
        $this->get(route('client.feedback.create'))->assertOk()
            ->assertViewHas('submissionId', $submission['submission_id'])
            ->assertDontSee('Your feedback has been saved.');
    }

    private function citizen(array $attributes = []): User
    {
        return User::factory()->create(['citizen_uuid' => Str::uuid()->toString(), ...$attributes]);
    }

    /** @return array{submission_id: string, rating: int} */
    private function submission(): array
    {
        return ['submission_id' => Str::uuid()->toString(), 'rating' => 4];
    }
}
