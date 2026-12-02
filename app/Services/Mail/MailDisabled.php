<?php

namespace App\Services\Mail;

final class MailDisabled extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('Email sending is disabled. No email was sent.');
    }
}
