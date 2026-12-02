<?php

namespace Tests\Feature;

use App\Services\Mail\InvalidMailRecipient;
use App\Services\Mail\MailDisabled;
use App\Services\Mail\MailRecipients;
use App\Services\Mail\OutgoingMailPolicy;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as Notifications;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class MailSendingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'mail_policy_testing',
            'database.connections.mail_policy_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'cache.default' => 'array', 'mail.enabled' => true, 'mail.default' => 'array', 'mail.from.address' => 'burial@example.test']);
        foreach (['genders', 'relationships', 'civilStatus', 'religions', 'nationalities', 'educations', 'districts', 'assistances', 'modes'] as $lookup) {
            Cache::put($lookup, collect(), 3600);
        }
    }

    protected function tearDown(): void
    {
        DB::purge('mail_policy_testing');
        parent::tearDown();
    }

    public function test_raw_mail_normalizes_all_recipients_without_provider_tags(): void
    {
        Mail::raw('Synthetic content', function ($message) {
            $message->to('USER@Example.Test', 'User')->cc('CC@Example.Test')->bcc('BCC@Example.Test')->subject('Synthetic test');
        });
        $sent = Mail::mailer()->getSymfonyTransport()->messages();
        $this->assertCount(1, $sent);
        $message = $sent->first()->getOriginalMessage();
        $this->assertFalse($message->getHeaders()->has('X-SES-MESSAGE-TAGS'));
        $this->assertSame('user@example.test', $message->getTo()[0]->getAddress());
        $this->assertSame('User', $message->getTo()[0]->getName());
        $this->assertSame('cc@example.test', $message->getCc()[0]->getAddress());
        $this->assertSame('bcc@example.test', $message->getBcc()[0]->getAddress());
    }

    public function test_mailables_and_notifications_use_the_same_recipient_policy(): void
    {
        Mail::to('Mailable@Example.Test')->sendNow(new class extends Mailable
        {
            public function build(): static
            {
                return $this->subject('Mailable')->html('<p>Synthetic</p>');
            }
        });
        Notifications::route('mail', 'Notification@Example.Test')->notify(new class extends Notification
        {
            public function via(mixed $notifiable): array
            {
                return ['mail'];
            }

            public function toMail(mixed $notifiable): MailMessage
            {
                return (new MailMessage)->subject('Notification')->line('Synthetic');
            }
        });
        $sent = Mail::mailer()->getSymfonyTransport()->messages();
        $this->assertCount(2, $sent);
        $this->assertSame(['mailable@example.test', 'notification@example.test'],
            $sent->map(fn ($message) => $message->getOriginalMessage()->getTo()[0]->getAddress())->values()->all());
        foreach ($sent as $message) {
            $this->assertFalse($message->getOriginalMessage()->getHeaders()->has('X-SES-MESSAGE-TAGS'));
        }
    }

    public function test_disabled_mail_blocks_raw_mail_before_transport_and_can_be_enabled(): void
    {
        config(['mail.enabled' => false]);
        try {
            Mail::raw('Synthetic', fn ($message) => $message->to('staff@example.test'));
            $this->fail('Disabled mail must not reach the transport.');
        } catch (MailDisabled) {
            $this->assertCount(0, Mail::mailer()->getSymfonyTransport()->messages());
        }
        config(['mail.enabled' => true]);
        Mail::raw('Synthetic', fn ($message) => $message->to('staff@example.test'));
        $this->assertCount(1, Mail::mailer()->getSymfonyTransport()->messages());
    }

    public function test_invalid_address_is_rejected_without_including_the_address_in_the_error(): void
    {
        try {
            app(MailRecipients::class)->normalize('invalid secret value');
            $this->fail('Invalid mail recipient accepted.');
        } catch (InvalidMailRecipient $error) {
            $this->assertSame('A valid recipient email address is required.', $error->getMessage());
        }
        $this->assertSame('staff@example.test', app(MailRecipients::class)->normalize(' STAFF@Example.Test '));
    }

    public function test_no_recipients_is_rejected_before_transport(): void
    {
        $this->expectException(InvalidMailRecipient::class);
        app(OutgoingMailPolicy::class)->sending(new MessageSending(new Email));
    }
}
