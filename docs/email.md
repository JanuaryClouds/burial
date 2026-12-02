# Microsoft 365 email, invitations, and local audit

All application mail should go through `ImmediateMailService`. It persists a delivery, claims it atomically, sends SMTP during the HTTP request, and records the outcome. The browser uses `fetch` and shows a sending indicator. No queue, job, scheduler, cron, or post-response execution is used. SMTP acceptance is recorded as sent; downstream delivery and bounces are not tracked.

## Local Mailpit

`MAIL_ENABLE` defaults to `false`. Disabled application attempts are recorded as `skipped` with recipient, timestamps, and actor where available. No mail is rendered or sent, and no SMTP acceptance is claimed. Enabling mail allows explicit authorized retries; there is no automatic catch-up sending. Laravel Mailables, notifications, and raw mail are also blocked while disabled.

Run Mailpit separately, then configure the local environment:

```dotenv
APP_URL=http://127.0.0.1:8000
MAIL_ENABLE=true
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_SCHEME=smtp
MAIL_REQUIRE_TLS=false
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_TIMEOUT=15
MAIL_FROM_ADDRESS=burial@example.test
MAIL_FROM_NAME="Burial Assistance"
```

Mailpit's usual inbox is `http://127.0.0.1:8025`. Use the actual local application URL for `APP_URL`. Clear cached configuration after changing settings with `php artisan config:clear`. No external email-log database or mock-log initialization is needed. These examples do not change the actual environment or start Mailpit.

## Mail policy and audit outcomes

Every To/Cc/Bcc recipient is validated and normalized through a provider-independent policy. Use `ImmediateMailService` for application mail to retain local audit records. The SES tags, shared-log connections/queries, and mock-log commands are removed. Existing external databases and old local mock files remain untouched.

The local `mail_deliveries` and `mail_delivery_attempts` records retain message type, encrypted recipient, creation/attempt/send timestamps, safe outcomes, and the acting administrator on manual retries. Stored `sent` is displayed as **Accepted by SMTP**. It does not prove delivery, inbox placement, or reading; later delivery/bounce tracking is deferred.

Historical outcomes remain readable. Earlier `shared_logs_unavailable` failures may be explicitly retried through the configured SMTP service when their payload and account/invitation remain eligible. Terminal historical `suppressed`, `invalid_recipient`, or `ineligible` records are not revived; purged payloads are not reconstructed. Credentials, tokens, bodies, and raw SMTP diagnostics remain excluded from application logs and public responses.

## Microsoft 365 on Hostinger

Use the actual public HTTPS application URL, issued mailbox credentials, and authorized From address:

```dotenv
APP_ENV=production
APP_URL=https://your-public-burial-domain
MAIL_ENABLE=true
MAIL_MAILER=smtp
MAIL_HOST=smtp.office365.com
MAIL_PORT=587
MAIL_SCHEME=smtp
MAIL_REQUIRE_TLS=true
MAIL_USERNAME=team-mailbox@example.org
MAIL_PASSWORD="replace-with-issued-mailbox-password"
MAIL_TIMEOUT=15
MAIL_FROM_ADDRESS=team-mailbox@example.org
MAIL_FROM_NAME="Burial Assistance"
```

Quote passwords containing dotenv-special characters. Microsoft must permit SMTP AUTH and password authentication for the mailbox and authorize the From address. This implementation does not change tenant security settings or add OAuth token handling. Microsoft's published timeline disables Basic SMTP AUTH by default for existing tenants at the end of December 2026; confirm the supported method before rollout. See [SMTP AUTH settings](https://learn.microsoft.com/en-us/exchange/clients-and-mobile-in-exchange-online/authenticated-client-smtp-submission) and [Microsoft's published timeline](https://techcommunity.microsoft.com/blog/exchange/updated-exchange-online-smtp-auth-basic-authentication-deprecation-timeline/4489835).

For Microsoft 365 use `smtp` with required STARTTLS on port 587. Keep certificate verification enabled. Remove a leftover `MAIL_URL` unless deliberately configured, because it overrides individual SMTP settings. `MAIL_ENCRYPTION` is obsolete; use `MAIL_SCHEME`. Credentials belong in the server environment, never source control or the settings frontend.

Set `APP_URL` to the public HTTPS origin, including any application subdirectory. Recovery URLs are built from this value, not the request Host header. The SMTP timeout defaults to 15 seconds; the web server/PHP request timeout must allow for database operations, rendering, and SMTP. Production delivery rejects non-SMTP mailers, including log fallback. Cache configuration again after deployment using `php artisan config:cache`.

No new schema migration is needed for this transport change or skipped status. Existing installations still need their previously deployed mail, reset-token, invitation, and account schema. Preserve `APP_KEY`, which protects stored recipients/payloads. Deploy and refresh cached configuration through CI/CD. Confirm SMTP acceptance and its local audit row with a controlled send from Hostinger to an agreed staff recipient. No continuous process runs on Hostinger.

## Recovery and manual retry

Active internal accounts, including superadmins, can request recovery from the internal login screen. Citizens recover through the Portal. Requests always show a generic acknowledgement; transport failures are visible only to active superadmins under **System â†’ Failed Emails**. There is no additional sidebar link.

Reset tokens expire after 60 minutes and are consumed once. Requests are limited to one per email per minute and five per IP per minute. Reset submissions and administrator retries have separate five-per-minute limits. Resetting clears the initial-password flag, revokes API tokens, and invalidates existing staff sessions through the password-hash comparison. It does not automatically sign the user in.

A failed recovery email reuses a valid token on retry. An expired or replaced token is regenerated. Account deactivation, loss of internal access, email changes, or a password change blocks that recovery message. Successful messages and permanently ineligible messages have their sensitive payload removed; attempts retain safe outcomes only. Raw SMTP exceptions, credentials, tokens, and bodies are not included in failure descriptions.

An interrupted send remains `sending` until its claim is at least five minutes old (or ten times the configured SMTP timeout, whichever is greater). It then appears as uncertain in Emails; no timer or background process is necessary. A record left pending before its first claim also appears after that grace period. A manual retry records an interrupted sending attempt as uncertain before claiming a new attempt. The UI warns that it may send a duplicate: exactly-once SMTP delivery cannot be guaranteed if a connection or PHP request dies after acceptance. Do not retry while an original server request is still running. Keep host request lifetimes below the interruption grace period.

## Extending mail

Add an immutable payload implementing `MessagePayload`, a handler with `prepare(MailDelivery)` returning a non-queued Mailable, and register its type in `ImmediateMailService`. Persist through `record()` inside a business transaction if necessary; call `deliver()` only after commit. Alternatively, `send()` records and delivers directly outside transactions. Handlers must recheck current authorization and whether retrying still makes sense. Never serialize arbitrary PHP objects, Mailable instances, credentials, or untrusted template names into delivery payloads.

## Verification

Run `php vendor/bin/phpunit --filter='MailSendingTest|PasswordRecoveryTest|InvitationOnboardingTest|SuperadminMfaTest|SystemInspectionTest'` for mail policy, enable/disable behavior, auditing, recovery, invitations, security notifications, and readiness. Tests use isolated SQLite data and array transports or simulated failures. Mail fakes bypass Laravel's sending events, so policy tests use a real array transport.

`php artisan test --filter=PasswordRecoveryTest` uses isolated in-memory SQLite and an array transport or simulated transport failures. Run account-management regressions alongside it. To enable the optional real SMTP smoke test against local Mailpit, set `BURIAL_MAILPIT_SMOKE=1` in the test command's environment; it sends synthetic messages, forces a local connection refusal, and verifies manual retry through SMTP. It never changes the configured application database or environment file. SQLite tests validate claims and replay rejection; actual concurrent row-lock behavior relies on the production database supporting transactions and row locks.

For a local manual check: request recovery for an active internal account, inspect the link in Mailpit, reset and sign in; then stop Mailpit, request another reset, inspect Emails as superadmin, restart Mailpit, and retry. Confirm unknown/citizen/inactive addresses show the same acknowledgement. SMTP credentials and real Hostinger connectivity still require a production smoke test once supplied.

## Invitation onboarding

Deploy the additive `2026_11_19_100000_create_user_invitations.php` migration through the normal audited migration process before opening Users. It creates `user_invitations` and adds a nullable invitation reference to `mail_deliveries`. It does not change existing users, roles, passwords, or their first-login requirements. No seeder, queue worker, job, scheduler, or Node build is needed.

In **Users → Invite staff / Manage invitations**, superadmins enter an email and optional operational roles. The invitee supplies their own name, contact number, and password. Baseline `staff` membership is automatic; CSWDO is an explicit operational selection. `superadmin` cannot be assigned by invitation. Pending role selections can be edited and audited; onboarding applies the latest valid selection. No user account exists until successful acceptance. Existing-account addresses (including citizen accounts) and duplicate outstanding invitations are rejected. Expired invitations remain outstanding until accepted or revoked.

Links expire exactly 24 hours after creation. **Renew 24 hours (no email)** explicitly sets expiry to 24 hours from now, keeps the same token, and logs the actor and old/new expiry. It works before or after expiration without contacting SMTP or the shared suppression database. Opening the link does not extend or consume it. Renewal restores access for anyone holding that link, so revoke unexpected or compromised invitations instead. Tokens are not displayed to administrators. For an incorrect email, revoke and create a new invitation.

**Resend email** reuses the token and retains a future expiry. An expired link is renewed before sending and the renewal is audited, including when the send subsequently fails. The same behavior applies to manual retries from Emails. Initial creation and resends show progress through a browser request while PHP sends immediately; closing the browser or a transport interruption can leave an uncertain outcome. A resending administrator may send a duplicate. Active send claims block retries and resends; interrupted claims follow the existing grace period. Accepted/revoked invitations cannot be renewed, resent, or retried, and their recoverable token is erased. Previously sent mail may remain in the recipient's mailbox but its link is unusable.

**System → Emails** retains the existing `/system/failed-emails` URL and now lists all outcomes with message/status filters and attempt history. SMTP acceptance is not proof of inbox delivery. Failed mail is manually retried after the service recovers; there are no automatic sends. Permanent suppression and ineligible messages cannot be retried. Shared suppression checks, SES tagging, and existing safe error codes still apply to invitations. Invitation creation/management is limited to 10 requests per administrator per minute; public onboarding is limited to 60 requests per IP and 10 per token per minute.

Owners can edit their own profile names and contact number. Superadmins can manage other accounts' roles and status, but cannot edit their profile or password. Account emails are fixed after onboarding; a verified email-change process is outside this release. Existing temporary-password accounts retain their forced password change. Controlled bootstrap seeders still create users directly.

Set `APP_NAME` to the public system name and `APP_URL` to the trusted application URL (HTTPS in production, no credentials/query/fragment). Invitation and recovery mail share the CSWDO layout, embedded PNG logo, inline styles, escaped dynamic content, action button, fallback URL, and plain-text alternative. Preserve `APP_KEY` because outstanding tokens and delivery payloads are encrypted. Keep web-server access logs and monitoring configured to redact `/admin/invitations/{token}` and password-reset URLs; never copy those links into ordinary application logs or support tickets.

For local verification, invite a synthetic address and inspect the HTML, text, logo attachment, and link in Mailpit. Accept once and sign in; reopening must fail. Let another invite expire, renew without sending mail, and reopen the original link. Stop Mailpit to verify failed delivery visibility and retry after restart. The automated suite uses isolated SQLite and array mail; production MySQL lock behavior and real AWS delivery require environment-specific checks.

The invitations DataTable refreshes in the browser every 10 seconds while visible, when returning to the tab, and after invitation actions. Search, sorting, pagination, and unsaved pending-role selections are preserved. Accepted or revoked invitations lose their controls on refresh, including when unsaved edits exist. Failed refreshes pause row actions until a successful refresh. Server row locks and eligibility checks remain authoritative: stale role, renewal, resend, and revoke requests return HTTP 409 after acceptance and cannot modify the created user. No queue or background server job is involved.
