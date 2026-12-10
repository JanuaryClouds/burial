<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FooterVersionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.default' => 'array', 'database.default' => 'footer_testing',
            'database.connections.footer_testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        foreach (['genders', 'relationships', 'civilStatus', 'religions', 'nationalities', 'educations', 'districts', 'assistances', 'modes'] as $lookup) {
            Cache::put($lookup, collect(), 3600);
        }
    }

    public function test_footer_displays_and_escapes_the_configured_version_after_attribution(): void
    {
        config(['app.version' => 'beta-2026w50a<script>']);

        $html = view('components.page-footer', ['email' => 'office@example.test'])->render();

        $this->assertStringContainsString('beta-2026w50a&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertLessThan(strpos($html, 'beta-2026w50a'), strpos($html, 'Powered by Information Technology Office'));
        $this->assertStringContainsString('mailto:office@example.test', $html);
        $this->assertStringContainsString('data-back-to-top', $html);
    }
}
