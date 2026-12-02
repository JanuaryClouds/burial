# Application mail

## Context

Mail runs during the request through `ImmediateMailService` to fit shared hosting. Browser-side asynchronous requests provide progress feedback; they do not make SMTP a background job.

## Required behavior

1. Use the existing immediate-mail service and registered message handlers for application mail. Persist delivery/attempt outcomes and perform SMTP outside the business transaction. Do not introduce queued mail, workers, scheduled retries, or a separate SMTP client.
2. Validate and normalize every To/Cc/Bcc address through the provider-independent mail policy. The SES tags, shared-log connections/queries, and mock-log commands are removed and must not be required for readiness or sending.
3. Honor `MAIL_ENABLE` through `config('mail.enabled')`, defaulting to disabled. Audit disabled application attempts as skipped without rendering/sending or claiming SMTP acceptance. Enabling mail permits explicit eligible manual retry, never an automatic flush. Keep existing external databases, old mock files, and historical audit records untouched.
4. Keep credentials, message payloads, recovery tokens, bodies, and raw transport diagnostics out of logs and public error responses. Preserve templates, contents, encryption keys, account eligibility, and authorization.
5. Production uses Microsoft 365 SMTP with required TLS and certificate verification. Mailbox authentication permission and a controlled Hostinger acceptance test are deployment prerequisites. Do not weaken tenant settings or assume credentials prove readiness. Local/testing may use Mailpit/array transports. Never claim success through a log fallback.
6. Keep recovery acknowledgements generic. Citizens recover through the Portal; eligible internal accounts use the existing expiring, single-use reset flow.
7. Retry only through the authorized manual-retry flow, rechecking eligibility. Do not revive terminal historical records or retry already successful/active deliveries. Preserve the warning that interrupted SMTP delivery may be uncertain and retry may duplicate a message. Invitation renewal extends the existing pending link by 24 hours without another email; initial sends and explicit resends remain separate.
8. Preserve the existing application encryption key. Delivery recipients and payloads depend on it.

## Interpretation and references

- A local `sent` outcome must be labeled SMTP acceptance, not inbox delivery or proof of reading. Later delivery/bounce tracking is deferred.
- Exact token lifetimes, throttles, interruption grace periods, environment settings, handler extension points, and checks are maintained in [Email setup and operations](../../docs/email.md).
- Owning code: [ImmediateMailService](../../app/Services/Mail/ImmediateMailService.php), [OutgoingMailPolicy](../../app/Services/Mail/OutgoingMailPolicy.php), and [MailRecipients](../../app/Services/Mail/MailRecipients.php).
