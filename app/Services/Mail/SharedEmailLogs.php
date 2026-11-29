<?php

namespace App\Services\Mail;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDOException;
use Throwable;

class SharedEmailLogs
{
    public function mockEnabled(): bool
    {
        if (! config('email_logs.mock')) {
            return false;
        }
        if (! app()->environment('local', 'testing')) {
            throw new SharedEmailLogsUnavailable('mock_not_allowed');
        }

        return true;
    }

    public function connection(): Connection
    {
        $mock = $this->mockEnabled();
        $name = $mock ? 'email_logs_mock' : 'email_logs_db';
        $settings = config('database.connections.'.$name, []);
        if (($settings['driver'] ?? null) !== ($mock ? 'sqlite' : 'mysql') || empty($settings['database'])) {
            throw new SharedEmailLogsUnavailable('invalid_driver_or_missing_database');
        }
        if (! $mock && (empty($settings['host']) || empty($settings['username']))) {
            throw new SharedEmailLogsUnavailable('missing_host_or_username');
        }
        // Never select the application's default connection or reuse its SQLite file.
        $main = config('database.connections.'.config('database.default'), []);
        if (config('database.default') === $name || ($mock && ($main['driver'] ?? null) === 'sqlite'
            && $settings['database'] !== ':memory:' && $settings['database'] === ($main['database'] ?? null))) {
            throw new SharedEmailLogsUnavailable('main_database_reused');
        }

        return DB::connection($name);
    }

    public function normalize(string $email): string
    {
        $email = strtolower(trim($email));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidMailRecipient;
        }

        return $email;
    }

    public function assertAllowed(array $recipients): void
    {
        if ($recipients === []) {
            throw new InvalidMailRecipient;
        }
        $recipients = array_values(array_unique(array_map($this->normalize(...), $recipients)));
        try {
            $blocked = $this->connection()->table('email_logs')->whereIn('recipient', $recipients)
                ->where(function ($query) {
                    $query->where(fn ($q) => $q->where('event_type', 'Bounce')->where('bounce_type', 'Permanent'))
                        ->orWhere('event_type', 'Complaint');
                })->exists();
        } catch (Throwable $exception) {
            $this->logFailure($exception);
            throw new SharedEmailLogsUnavailable;
        }
        if ($blocked) {
            throw new SuppressedRecipient;
        }
    }

    private function logFailure(Throwable $exception): void
    {
        $sqlstate = $exception instanceof PDOException ? ($exception->errorInfo[0] ?? null) : null;
        $driverCode = $exception instanceof PDOException ? ($exception->errorInfo[1] ?? null) : null;
        $sqlstate = is_string($sqlstate) && preg_match('/^[A-Z0-9]{5}$/D', $sqlstate) ? $sqlstate : null;
        $driverCode = (is_int($driverCode) || is_string($driverCode)) && preg_match('/^[0-9]{1,5}$/D', (string) $driverCode)
            ? (int) $driverCode : null;
        $reason = $exception instanceof SharedEmailLogsUnavailable ? $exception->reason : match ($driverCode) {
            1045 => 'authentication_failed',
            1044, 1142, 1143 => 'permission_denied',
            1049 => 'database_missing',
            1146 => 'table_missing',
            1054 => 'schema_mismatch',
            2002, 2003, 2005 => 'connection_failed',
            2026 => 'tls_failed',
            default => 'database_check_failed',
        };
        try {
            Log::error('Email suppression check failed; sending stopped.', [
                'connection' => config('email_logs.mock') ? 'email_logs_mock' : 'email_logs_db',
                'reason' => $reason, 'sqlstate' => $sqlstate, 'driver_code' => $driverCode,
            ]);
        } catch (Throwable) {
            // Preserve the safe, fail-closed outcome even when the logging destination is unavailable.
        }
    }
}
