<?php

namespace App\Services\Mail;

use Illuminate\Mail\Events\MessageSending;
use Symfony\Component\Mime\Address;

class OutgoingMailPolicy
{
    public function sending(MessageSending $event): void
    {
        if (! config('mail.enabled')) {
            throw new MailDisabled;
        }
        $recipients = app(MailRecipients::class);
        $count = 0;
        foreach (['To', 'Cc', 'Bcc'] as $group) {
            $normalized = [];
            foreach ($event->message->{'get'.$group}() as $address) {
                $normalized[] = new Address($recipients->normalize($address->getAddress()), $address->getName());
                $count++;
            }
            $event->message->{strtolower($group)}(...$normalized);
        }
        if ($count === 0) {
            throw new InvalidMailRecipient;
        }
    }
}
