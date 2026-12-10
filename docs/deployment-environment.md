# Maintainer environment and deployment guide

This guide accompanies the sectioned [`.env.example`](../.env.example). It explains what a deployment needs and records the differences between that template and the current implementation. Reviewed against the repository on November 11, 2026.

**Configuration status:** `config/services.php` reads the new integration names, with legacy names as fallbacks. Explicit new values (including blank endpoints and `false` flags) take precedence. Existing internal config paths remain compatible with current clients. Fileserver uploads and retrieval now consume `services.fileserver.post` and `.get` using the same authenticated action-based API contract as the mock.

## How to read the template

- **Prerequisites** are resources or agreements to obtain from the external system's maintainer before enabling an integration.
- **Required** means required for the feature or deployment described by that section. It does not mean every integration must be enabled to start the application.
- **Optional** means conditional or defaulted. A setting listed as optional can become mandatory when its feature is used; image encryption is one such case.
- GET and POST represent independently configured capabilities, not a choice between two operating modes. Use literal `true` or `false` for switches. A configured switch only controls behavior where a client actually checks it.

The intended convention is `<SERVICE>_<METHOD>_ENABLE`, `_ENDPOINT`, and `_API_KEY`. If the provider supplies one endpoint and key for both methods, repeat the issued values in both method groups. If it supports only one method, enable and configure that capability only. Separate variables do not establish that the application supports both capabilities or that the provider accepts both HTTP methods at the same URL.

Keep real credentials in the deployment environment, outside version control. Quote values containing spaces or `#`. A blank assignment is an explicit empty value; it does not necessarily select a configuration default. Remove unused optional assignments when you want their defaults. Keep each variable defined once.

## Application, database, and accounts

| Settings | Requirement and purpose |
| --- | --- |
| `APP_NAME`, `APP_URL` | Set the application label and canonical URL. Use the public HTTPS URL for UAT/production, including any application subdirectory. Recovery links use this URL. |
| `APP_ENV`, `APP_DEBUG` | Use `local` for development, an agreed value such as `uat` for UAT, and `production` for production. Use `APP_DEBUG=false` on shared deployments. The comment at the top of the example is only a human label. |
| `APP_KEY` | Required application encryption secret. Generate for a new installation with `php artisan key:generate`; preserve it on subsequent deployments and restores. Existing encrypted mail payloads depend on it. |
| `APP_PRODUCTION_URLS` | Optional comma-separated deployment URLs, exposed as `app.production_urls`; no current behavior or redirect policy consumes this metadata. |
| `SCOUT_DRIVER` | Search driver; the example selects `database`. |
| `DEBUGBAR_ENABLED` | Optional Debugbar switch; the example disables it. |
| `APP_TIMEZONE` | Optional, currently defaults to `UTC`; set explicitly if the deployment needs a different application timezone. |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Application database connection. Use the intended MySQL database and issued credentials; the example's root account and database name are local placeholders. |
| `SUPERADMIN_EMAIL_ADDRESS`, `SUPERADMIN_PASSWORD` | Superadmin seeding credentials. A valid email is required; the password must meet the account policy for new accounts. Existing passwords are preserved. Changing the email does not rename or remove previous accounts. Refresh cached configuration after changes. |
| `ADMIN_PASSWORD` | Needed when account seeders create demo staff accounts, subject to the application's password policy. It is an initial seeding secret, not a runtime override of existing passwords. Do not run demo seeders as production provisioning. |
| `CSWDO_DEPT_HEAD`, `CSWDO_SOCIAL_WELFARE_OFFICER`, `CSWDO_DEPARTMENT_EMAIL` | Supply the department's approved values. The system-setting seeder also reads these values into stored settings; changing the environment alone does not rewrite database records. |
| `CSWDO_WORK_HOURS_START`, `CSWDO_WORK_HOURS_END` | Department working hours. Config defaults are 7 and 16; the example explicitly selects 8 and 16. |
| `CSP_MODE` | Set explicitly to `report-only`, `enforce`, or `off`. Default when absent is `report-only`. Validate application and external-service compatibility before enforcement. |

`API_KEYS` is a comma-separated allowlist consumed by the application's API-key middleware. Issue secrets only for clients that need those protected routes. No application/configuration consumers were found for `API_TEST_KEY` or `API_FUNERAL_ASSISTANCE_KEY`; their presence in the example currently grants no access and they are not established runtime requirements.

## Integration name transition

Use the updated example names. The legacy column lists supported fallbacks for existing deployments, except where noted. Fileserver URLs must include the complete new API path; the old upload-path setting is no longer used. Omitted capability groups are not configurable operations: Portal users support GET and notifications support POST.

| Updated example | Legacy fallback | Notes |
| --- | --- | --- |
| `PORTAL_USERS_SSO_SECRET_KEY` | `SSO_SECRET_KEY` | Shared signing secret agreed with the Portal. |
| `PORTAL_USERS_GET_ENABLE` | `PORTAL_USERS_ENABLE_GET` | Citizen lookup and signed-entry paths use this flag. |
| `PORTAL_USERS_GET_ENDPOINT` | `PORTAL_USERS_ENDPOINT` | Citizen lookup URL. |
| `PORTAL_USERS_GET_API_KEY` | `PORTAL_USERS_API_KEY` | Citizen lookup credential. |
| `PORTAL_NOTIFICATION_POST_ENABLE` | `PORTAL_NOTIFICATION_ENABLE_POST` | Controls sending Portal notifications. |
| `PORTAL_NOTIFICATION_POST_ENDPOINT` | `PORTAL_NOTIFICATION_ENDPOINT` | Notification URL. |
| `PORTAL_NOTIFICATION_POST_API_KEY` | `PORTAL_NOTIFICATION_API_KEY` | Notification credential. |
| `PORTAL_USERS_SEEDER` | None | Controls preset citizen seeding. Explicit `false` skips presets. When absent, the legacy preset default remains true. Legacy `PORTAL_USERS_SEED_FROM_PORTAL=true` still selects remote seeding instead. |
| `FILESERVER_GET_ENABLE` | `FILESERVER_ENABLE_GET` | Controls image retrieval through `get()`. |
| `FILESERVER_POST_ENABLE` | `FILESERVER_ENABLE_POST` | Controls uploads. |
| `FILESERVER_GET_ENDPOINT`, `FILESERVER_POST_ENDPOINT` | `FILESERVER_ENDPOINT` | Complete API URL, including `/apiburial/` or the direct script; repeat the same URL for both methods. `FILESERVER_API` is no longer consumed. |
| `FILESERVER_GET_API_KEY`, `FILESERVER_POST_API_KEY` | `FILESERVER_API_KEY` | Undated system secret; repeat the same secret for both methods. |
| `SMS_POST_ENABLE` | `SMS_ENABLE_POST` | Controls sending SMS. |
| `SMS_POST_ENDPOINT` | `SMS_ENDPOINT` | SMS submission URL. |
| `SMS_POST_API_KEY` | `SMS_API_KEY` | SMS credential. |
| `PSA_CLASSIFICATION_MOCK_ENABLE` | None | Fixed Taguig/Pateros options; defaults false. Allowed only in local, testing, demo, and staging. Overrides live GET when enabled. |
| `PSA_CLASSIFICATION_GET_ENABLE` | `PSA_CLASSIFICATION` | Enables live lookups when mock mode is disabled. |
| `PSA_CLASSIFICATION_GET_ENDPOINT` | `PSA_CLASSIFICATION_ENDPOINT` | Geographic lookup base URL. |
| `PSA_CLASSIFICATION_GET_VERSION` | `PSA_CLASSIFICATION_VERSION` | Version segment appended to the base URL. |
| `PSA_CLASSIFICATION_GET_API_KEY` | `PSA_CLASSIFICATION_API_KEY` | Lookup token. |

`PORTAL_ENDPOINT`, `PORTAL_MOCK`, and all `FILESERVER_MOCK*` variables retain their names. The configuration also exposes legacy `DISBURSEMENT_SYSTEM_ENABLE_GET`, `DISBURSEMENT_SYSTEM_ENABLE_POST`, `DISBURSEMENT_SYSTEM_ENDPOINT`, `DISBURSEMENT_SYSTEM_API_KEY`, which are absent from the example. Configuration entries alone do not establish an implemented integration.

## TLC Portal and notifications

Obtain the Portal return/logout URL, citizen lookup endpoint and API key, agreed SSO signing secret, and notification endpoint and key from the Portal team. Configure citizen GET and notification POST independently using the new names above. `PORTAL_ENDPOINT` is the return destination, not the citizen API endpoint.

`PORTAL_MOCK=true` exposes development citizen entry behavior; keep it false on shared deployments. Unsigned UUID entry is restricted to local/testing environments. Use `PORTAL_USERS_SEEDER=true` with mock mode for preset local seed data; `false` skips presets. Legacy `PORTAL_USERS_SEED_FROM_PORTAL` defaults to false. Setting it true makes the seeder request Portal users and requires a working citizen lookup integration; it does not require mock mode.

## Fileserver

Configure the full API URL and undated system secret supplied by the fileserver
owner. Use identical endpoint/key values for GET and POST:

```dotenv
FILESERVER_MOCK=false
FILESERVER_GET_ENABLE=true
FILESERVER_GET_ENDPOINT=https://files.example.invalid/apiburial/
FILESERVER_GET_API_KEY=replace-with-system-secret
FILESERVER_POST_ENABLE=true
FILESERVER_POST_ENDPOINT=https://files.example.invalid/apiburial/
FILESERVER_POST_API_KEY=replace-with-system-secret
```

The URL is used exactly as supplied: no `/burial/{filename}`, `/x`, or legacy
upload path is appended. The direct PHP-script URL is also supported. Do not put
a token or query string in the configured URL. Do not include the date in the
secret: Burial prepends the current `YYYYMMDD` for every request, including
retrieval and upload existence checks. Align `APP_TIMEZONE` with the server's
calendar date. User personal access tokens are no longer consulted for storage.

Both destinations use multipart POST `action=upload` and GET `action=download`,
with `token`, `folder`, and `file` parameters as appropriate. Set
`FILESERVER_MOCK=true` only locally/in tests to select the loopback server instead;
it uses the independent `FILESERVER_MOCK_TOKEN`. In local/testing the mock flag controls storage: disabled skips images; enabled requires the mock. Real GET/POST flags do not enable real calls there. Production ignores the mock flag and follows real GET/POST configuration. Upload preflight makes an authenticated GET using the POST URL/key,
even if `FILESERVER_GET_ENABLE=false`; the upstream API must allow that check.
Disabled production retrieval makes no network request; disabled production uploads block submissions needing required or selected images. See [environment-aware submission and scheduling](environment-aware-submissions.md). Redirects and automatic retries are disabled.

New documents use the single-level `document-requirement-{id}` folder and submit
a generated `.jpg.enc` filename. The returned `file` and `folder` are validated and
saved in `application_document_files`; fetching uses that saved location, so
server timestamp prefixes do not break retrieval. Mock and remote references are
separate. An existing reference is not overwritten. When no reference exists,
fetching tries the deterministic requirement location and then the historical flat
filename, using the authenticated new API for both. This does not migrate or move
old remote files, and does not discover files previously renamed without a saved
reference. Existing references that return 404 do not fall back to another file.

Deploy the new `2026_11_11_120000_create_application_document_files_table.php`
migration before enabling the integration. It only creates metadata storage;
it does not copy files or credentials. Apply it through the normal reviewed
migration process. The migration has only been exercised in isolated test databases,
not against the shared application database. Requirement/application deletion is
restricted when file references exist; deleting a row never deletes upstream bytes.
A successful upstream write followed by a database failure/transaction rollback
can leave an unreferenced file; do not blindly retry or delete remote documents.

`FILESERVER_ENCRYPTION_KEY` remains required for uploads and encrypted reads.
Use a base64-encoded 32-byte key, optionally prefixed with `base64:`. Preserve the
existing key; it is separate from `APP_KEY`. Encryption/decryption is unchanged;
there is no encryption toggle or plaintext fallback. Remote `.enc` acceptance and
byte preservation are still unverified. The reference's `reencoded: true` example
must be clarified before claiming real encrypted uploads work end to end.

The browser continues to use Burial's authorized image route. System secrets
and upstream URLs are never sent to the browser. Connection failures return
sanitized messages instead of exceptions containing token-bearing request URLs.

See [Local fileserver](fileserver-mock.md) for mock setup. Defaults are port 8099,
duplicate policy `reject`, and maximum 30720 KiB (accepted range 1–30720).

## SMS and geographic classifications

SMS needs the provider's POST endpoint and issued key only when sending is enabled. There is no implemented SMS GET capability.

Live PSA lookups need GET enabled, a valid base endpoint, version, and token. The service appends `/{version}/{geographic-level}` and sends the token as a query parameter. Missing configuration or API failures never activate mock data.

Cloned instances can use the fixed Q2_2026 catalog without a key, database reference tables, or network requests:

```dotenv
APP_ENV=local
PSA_CLASSIFICATION_MOCK_ENABLE=true
PSA_CLASSIFICATION_GET_ENABLE=false
```

For hosted clones use `APP_ENV=demo` or `APP_ENV=staging`. Mock mode is also available in `testing`; enabling it in production or any other environment is a configuration error. The live system should keep `PSA_CLASSIFICATION_MOCK_ENABLE=false` and its existing API settings. Refresh cached configuration through the reviewed deployment process after changing environment values.

The catalog includes NCR, City of Taguig in the Province/City dropdown (`13:815:0:0`, 38 barangays), and Pateros in the Municipality dropdown (`13:817:1:0`, 10 barangays). The component identifiers and barangay names come from sanitized PSA Q2_2026 responses supplied on 10 December 2026. Geographic coverage can also be checked against the official [Taguig](https://psa.gov.ph/classification/psgc/barangays/1381500000) and [Pateros](https://psa.gov.ph/classification/psgc/barangays/1381701000) lists. This snapshot never refreshes automatically.

Loading options writes no classification data to the database. Submitted addresses are still saved normally. Existing saved addresses outside the catalog remain visible and can be preserved during unrelated edits or the owner's previous-address autofill. Replacing the geographic selection requires a supported option; saved values do not expand the global catalog. Configuration readiness shows the effective PSA mode without probing the provider.

## Microsoft 365 SMTP and local email audit

`MAIL_ENABLE=false` is the default. Disabled application attempts are audited as skipped without contacting SMTP; enable it to send or explicitly retry eligible records. For production set `MAIL_ENABLE=true`, `MAIL_MAILER=smtp`, `MAIL_HOST=smtp.office365.com`, `MAIL_PORT=587`, `MAIL_SCHEME=smtp`, and `MAIL_REQUIRE_TLS=true`. Supply the team's mailbox credentials and approved sender through `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME`. Microsoft must permit password-based SMTP AUTH for this mailbox. `MAIL_TIMEOUT` defaults to 15 seconds. Set `APP_URL` to the public HTTPS application address.

`MAIL_ENCRYPTION` is not read by the current SMTP configuration. Optional `MAIL_URL`, if supplied outside the example, overrides individual SMTP settings; review it when troubleshooting. `MAIL_EHLO_DOMAIN` is an optional SMTP identity.

The SES integration and shared-log connection are removed. Local application email history is retained; existing external databases and mock files remain untouched. No shared-log credentials or background workers are required.

For local Mailpit use `127.0.0.1:1025`, `MAIL_ENABLE=true`, `MAIL_SCHEME=smtp`, `MAIL_REQUIRE_TLS=false`, and null credentials. See [Email setup and operations](email.md) for exact settings and checks. CI/CD must refresh cached configuration after environment changes. A controlled send from Hostinger remains necessary to establish production connectivity and authentication.

Sender identity belongs to SMTP configuration. Initial invitation sends, link renewal without mail, and authorized retries remain separate actions.

## Infrastructure and optional drivers

| Group | Deployment requirement |
| --- | --- |
| `LOG_CHANNEL`, `LOG_DEPRECATIONS_CHANNEL`, `LOG_LEVEL` | Select configured channels and the desired logging level. The example uses `stack`, `null`, and `debug`; choose the operational log level for the deployment. |
| `CACHE_DRIVER`, `SESSION_DRIVER`, `SESSION_LIFETIME` | The example uses file-backed cache/sessions and a 120-minute session lifetime. Ensure storage is writable. Optional `SESSION_SECURE_COOKIE=true` is appropriate for an HTTPS-only deployment; set `SESSION_DOMAIN` only if needed. |
| `QUEUE_CONNECTION`, `BROADCAST_DRIVER`, `FILESYSTEM_DISK` | The example selects `sync`, `log`, and `local`. Immediate SMTP runs during the request without a queue worker. Local filesystem selection does not replace the external image service. |
| `MEMCACHED_HOST` | Only needed when selecting Memcached. |
| `REDIS_HOST`, `REDIS_PASSWORD`, `REDIS_PORT` | Only needed when a selected cache, session, or queue connection uses Redis. |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION` | Conditional on an AWS-backed service. With ordinary SMTP and local disks, no AWS credentials are required merely because these placeholders exist. |
| `AWS_BUCKET`, `AWS_USE_PATH_STYLE_ENDPOINT` | Conditional on S3 storage. Optional `AWS_ENDPOINT` and `AWS_URL` are also supported by filesystem configuration. |
| `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_HOST`, `PUSHER_PORT`, `PUSHER_SCHEME`, `PUSHER_APP_CLUSTER` | Conditional on choosing Pusher broadcasting instead of the example's log driver. |
| `VITE_*` | Retained template/build inputs. The supported Hostinger workflow uses existing public assets and has no Node/npm frontend build step. Do not put private secrets in frontend build variables. |

Other framework/package driver-specific options remain in `config/`; this guide covers the example and deployment-relevant project additions rather than every package option. `.env.testing` remains separate and must target isolated test resources.

## Deployment procedure

1. Install the locked Composer dependencies and check platform requirements as described in the [README](../README.md). Point the web root to `public/` and make `storage/` and `bootstrap/cache/` writable.
2. Prepare the deployment environment with the application/database settings and credentials for the capabilities actually used. Supply the new integration names and complete fileserver API URLs and system secrets. Preserve existing application and image encryption keys.
3. Back up the application database and review pending migrations through the deployment process. Do not use the demo seeders to initialize production or migrate the externally owned email-log database.
4. After installing the environment, run `php artisan config:clear`, then `php artisan config:cache` for deployment. These commands apply configuration; they do not make unsupported new variable names work. Avoid publishing configuration dumps containing secrets.
5. Verify staff login, Portal signed entry/return, geographic address lookup, a synthetic document upload and authorized fetch, and enabled notification/SMS delivery using agreed test recipients. With `MAIL_ENABLE=true`, verify Microsoft 365 SMTP acceptance and its local audit record; also verify skipped records with mail disabled. Confirm actual upstream requests when checking disabled capabilities, given the upload-existence-check limitation.

Future configuration changes should update `config/`, every consuming service, `.env.example`, this guide, and affected integration documentation together. Verify actual remote byte preservation before claiming encrypted fileserver compatibility.

## Authentication monitoring deployment

Install locked Composer dependencies (including `spatie/laravel-suspicious-login`
1.0.0), deploy the monitoring configuration, services, views, and the new
`create_login_attempts_table` migration together. Apply that migration only in
the normal reviewed deployment window; local implementation/tests do not apply
it to a shared database. Refresh the normal package/config/view caches during
deployment. No Node/npm commands, workers, jobs, or external lookup credentials
are needed. Leave `suspicious-login.enabled=false`; staff integration is explicit.

`AUTHENTICATION_MONITORING_ENABLED` defaults to true. Set it to false and rebuild
the deployment's configuration cache to stop new monitoring and alerts while
retaining normal login, MFA, existing security audits, and log access. For code
rollback, restore the preceding code and lockfile together and preserve the new
table until its audit data is reviewed/backed up. Do not drop monitoring history
as an incidental rollback step.

`suspicious-login.php` configures local checks, thresholds, the 900-second alert
grouping window, and `prune_after_days` (365 by default). Trusted proxy settings
must reflect the real hosting network: a score's IP is Laravel's resolved peer
address, not an assumed physical device/location. Arbitrary forwarded or
Cloudflare location headers are not trusted by this feature.

Preview retention cleanup with:

```powershell
php artisan auth-monitor:prune --dry-run --no-interaction
```

After the normal operational review/backups, run
`php artisan auth-monitor:prune --no-interaction`. This deletes authentication
activities (including classified legacy security entries) and package credential
attempts at or before the retention cutoff, in batches of 500. It preserves
general activity and does not delete previously delivered internal notifications.
No scheduled task is required. Do not run cleanup against a shared database as
a verification step.
