<?php

namespace Tests\Feature;

use App\Livewire\Faq\Edit;
use App\Livewire\Faq\Index;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));
        $this->assertContains(config('activitylog.database_connection'), [null, '', 'sqlite']);
        config([
            'services.portal.users.mock' => false,
            'activitylog.enabled' => true,
            'suspicious-login.monitoring_enabled' => false,
        ]);
    }

    public function test_superadmin_can_manage_faqs_and_both_pages_follow_the_catalog(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole(Role::findOrCreate('superadmin'));
        $client = User::factory()->create(['citizen_uuid' => (string) Str::uuid()]);
        $question = 'What do I need to submit?';
        $answer = "Check the requirements list.\nBring the original documents to your interview.";
        $changedAnswer = "Read the <strong>requirements</strong> before applying.\nBring the originals.";

        $this->actingAs($editor);
        $this->get(route('system.faqs.index'))->assertOk();
        Livewire::test(Index::class)
            ->set('form.question', $question)
            ->set('form.answer', $answer)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('FAQ created.');

        $faq = Faq::sole();
        $this->assertSame($question, $faq->question);
        $this->assertSame($answer, $faq->answer);

        $viewUrl = route('system.faqs.edit', $faq);
        $this->get(route('system.faqs.index'))->assertOk()->assertSee($viewUrl);
        $this->get($viewUrl)->assertOk()->assertSee('Edit history');

        Livewire::test(Edit::class, ['faq' => $faq])
            ->set('form.answer', $changedAnswer)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('FAQ updated.')
            ->assertSee($answer)
            ->assertSee($changedAnswer)
            ->call('save')
            ->assertSee('No changes to save.');

        $entry = Activity::inLog('faq')->forSubject($faq)->sole();
        $this->assertTrue($entry->causer->is($editor));
        $this->assertSame('updated', $entry->event);
        $this->assertSame(['answer' => $answer], $entry->properties->get('old'));
        $this->assertSame(['answer' => $changedAnswer], $entry->properties->get('attributes'));
        $this->assertSame($changedAnswer, $faq->fresh()->answer);

        $this->assertFaqVisibility($client, $question, $changedAnswer, true);

        $this->actingAs($editor);
        Livewire::test(Edit::class, ['faq' => $faq->fresh()])
            ->call('delete')
            ->assertRedirect(route('system.faqs.index'));
        $this->assertSoftDeleted($faq);
        Livewire::test(Index::class)->assertDontSee($question)->call('showFaqs', true)->assertSee($question);

        $this->assertFaqVisibility($client, $question, $changedAnswer, false);

        $this->actingAs($editor);
        $deletedFaq = Faq::onlyTrashed()->findOrFail($faq->id);
        $this->get($viewUrl)->assertOk()->assertSee('Restore FAQ');
        Livewire::test(Edit::class, ['faq' => $deletedFaq])
            ->call('restore')
            ->assertRedirect(route('system.faqs.index'));
        $this->assertNotSoftDeleted($faq);

        $this->assertFaqVisibility($client, $question, $changedAnswer, true);
    }

    public function test_validation_rejects_blank_faqs_and_does_not_log_invalid_updates(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole(Role::findOrCreate('superadmin'));
        $this->actingAs($editor);

        Livewire::test(Index::class)
            ->set('form.question', '   ')
            ->call('save')
            ->assertHasErrors(['form.question' => 'required', 'form.answer' => 'required']);
        $this->assertDatabaseEmpty('faqs');

        $faq = Faq::factory()->create();
        Livewire::test(Edit::class, ['faq' => $faq])
            ->set('form.answer', str_repeat('a', 10001))
            ->call('save')
            ->assertHasErrors(['form.answer' => 'max']);
        $this->assertSame($faq->answer, $faq->fresh()->answer);
        $this->assertSame(0, Activity::inLog('faq')->count());
    }

    public function test_faq_cms_rejects_clients_staff_and_signed_out_visitors(): void
    {
        $faq = Faq::factory()->create();
        $visitor = User::factory()->create(['citizen_uuid' => (string) Str::uuid()]);
        $staff = User::factory()->create();
        $staff->assignRole(Role::findOrCreate('CSWDO'));

        $this->get(route('system.faqs.index'))->assertRedirect();
        foreach ([$visitor, $staff] as $account) {
            $this->actingAs($account);
            $this->getJson(route('system.faqs.index'))->assertForbidden();
            $this->getJson(route('system.faqs.edit', $faq))->assertForbidden();
            Livewire::test(Index::class)->assertForbidden();
            Livewire::test(Edit::class, ['faq' => $faq])->assertForbidden();
        }

        $this->getJson(route('client.help'))->assertForbidden();
    }

    private function assertFaqVisibility(User $client, string $question, string $answer, bool $visible): void
    {
        auth()->logout();
        $landing = $this->get(route('landing.page'))->assertOk();
        $this->actingAs($client);
        $help = $this->get(route('client.help'))->assertOk();

        foreach ([$landing, $help] as $response) {
            if ($visible) {
                $response->assertSeeInOrder(['<summary', e($question), '</summary>', e($answer), '</details>'], false)
                    ->assertDontSee('<strong>requirements</strong>', false);
            } else {
                $response->assertDontSee($question)->assertDontSee($answer);
            }
        }

        if ($visible) {
            $help->assertSeeInOrder([$question, 'Contact CSWDO', 'Give feedback']);
        }
    }
}
