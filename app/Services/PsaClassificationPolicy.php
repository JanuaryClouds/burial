<?php

namespace App\Services;

class PsaClassificationPolicy
{
    public function mock(): bool
    {
        return (bool) config('services.psa_classification.mock', false);
    }

    public function mockAllowed(): bool
    {
        return app()->environment('local', 'testing', 'demo', 'staging');
    }

    public function assertAllowed(): void
    {
        if ($this->mock() && ! $this->mockAllowed()) {
            throw new \RuntimeException('PSA mock data is allowed only in local, testing, demo, or staging environments.');
        }
    }
}
