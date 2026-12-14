<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Support\EnvironmentFixtures;
use Tests\TestCase;

class RoleBadgeTest extends TestCase
{
    use EnvironmentFixtures;

    protected function setUp(): void
    {
        parent::setUp();
        $this->initializeEnvironment();
    }

    protected function tearDown(): void
    {
        DB::purge('environment_testing');
        parent::tearDown();
    }

    /** @return array<string, array{0: list<string>, 1: string}> */
    public static function roleCombinations(): array
    {
        return [
            'staff without workflow permissions' => [['staff'], 'staff'],
            'department role' => [['Accounting'], 'staff'],
            'custom internal role' => [['Review Team'], 'staff'],
            'office before staff' => [['staff', 'CSWDO', 'Budget'], 'CSWDO'],
            'administrator before office and staff' => [['staff', 'CSWDO', 'superadmin', 'Accounting'], 'superadmin'],
        ];
    }

    #[DataProvider('roleCombinations')]
    /** @param list<string> $roles */
    public function test_renders_one_highest_priority_badge_with_all_assigned_roles(array $roles, string $badge): void
    {
        $user = User::factory()->create();
        foreach ($roles as $role) {
            $user->assignRole(Role::findOrCreate($role, 'web'));
        }

        $html = Blade::render('<x-role-badge :user="$user" />', compact('user'));

        $document = new \DOMDocument;
        @$document->loadHTML($html);
        $buttons = (new \DOMXPath($document))->query('//button[@data-role-badge]');
        $this->assertSame(1, $buttons->length);
        $button = $buttons->item(0);
        $this->assertSame($badge, $button->getAttribute('data-role-badge'));
        $tooltipRoles = explode(', ', $button->getAttribute('title'));
        $this->assertEqualsCanonicalizing($roles, $tooltipRoles);
        $this->assertSame('Roles: '.$button->getAttribute('title'), $button->getAttribute('aria-label'));
        $this->assertSame('false', $button->getAttribute('data-bs-html'));
    }

    public function test_citizen_dashboard_has_no_avatar_or_role_badge_and_keeps_account_actions(): void
    {
        $this->citizen();

        $response = $this->get(route('dashboard'));

        $response->assertOk()->assertDontSee('data-role-badge', false)
            ->assertDontSee('metronic/media/avatars/blank.png', false)
            ->assertSee('Account options')->assertSee(route('sso.logout'), false);
    }

    public function test_staff_dashboard_uses_the_badge_component(): void
    {
        $user = User::factory()->create(['email' => 'staff@example.test']);
        $user->assignRole(Role::findOrCreate('staff', 'web'));
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));

        $response->assertOk()->assertSee('data-role-badge="staff"', false)
            ->assertDontSee('metronic/media/avatars/blank.png', false)
            ->assertSee($user->email)->assertSee(route('sso.logout'), false);
    }

    public function test_direct_permissions_do_not_promote_the_staff_badge(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('staff', 'web'));
        $user->givePermissionTo(Permission::findOrCreate('Workflow Accounting', 'web'));

        $html = Blade::render('<x-role-badge :user="$user" />', compact('user'));

        $this->assertStringContainsString('data-role-badge="staff"', $html);
        $this->assertStringNotContainsString('Workflow Accounting', $html);
    }

    public function test_role_names_are_escaped_in_tooltip_attributes(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('Review <img src=x onerror=alert(1)> "Team"', 'web'));

        $html = Blade::render('<x-role-badge :user="$user" />', compact('user'));

        $this->assertStringContainsString('&lt;img', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('"Team"', $html);
    }

    public function test_next_request_observes_changed_roles_even_with_a_loaded_relation(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('CSWDO', 'web'));
        Blade::render('<x-role-badge :user="$user" />', compact('user'));
        $user->fresh()->syncRoles(Role::findOrCreate('staff', 'web'));
        request()->attributes->remove('burial.access_roles.'.$user->id);

        $html = Blade::render('<x-role-badge :user="$user" />', compact('user'));

        $this->assertStringContainsString('data-role-badge="staff"', $html);
        $this->assertStringNotContainsString('CSWDO', $html);
    }
}
