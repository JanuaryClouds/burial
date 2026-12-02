<?php

namespace App\Services\Mail;

class MailRecipients
{
    public function normalize(string $email): string
    {
        $email = strtolower(trim($email));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidMailRecipient;
        }

        return $email;
    }
}
