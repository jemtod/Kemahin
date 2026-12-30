<?php

namespace Tests\Feature\Auth;

use App\Models\Rental;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('penyewa');

        $response = $this->post('/login', [
            'login' => $user->username,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.penyewa', absolute: false));
    }

    public function test_users_can_authenticate_using_email(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('penyewa');

        $response = $this->post('/login', [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.penyewa', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', [
            'login' => $user->username,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors([
            'login' => 'Username, email, atau kata sandi tidak cocok.',
        ]);

        $this->assertGuest();
    }

    public function test_users_with_custom_roles_can_authenticate_and_open_their_dashboard(): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::create(['name' => 'inventory_editor', 'guard_name' => 'web']);
        $role->givePermissionTo('manage_items');
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->post('/login', ['login' => $user->username, 'password' => 'password'])
            ->assertRedirect(route('dashboard.role', ['role' => $role->name]));

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard.role', ['role' => $role->name]))->assertOk();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_role_dashboard_only_allows_the_matching_role(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('penyewa');

        $this->actingAs($user)
            ->get(route('dashboard.superadmin'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('dashboard.penyewa'))
            ->assertOk();
    }

    public static function dashboardPermissions(): array
    {
        return ['own rentals' => [false], 'all rentals permission' => [true]];
    }

    #[DataProvider('dashboardPermissions')]
    public function test_custom_role_dashboard_respects_rental_visibility_permission(bool $viewAll): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::create(['name' => 'inventory_editor', 'guard_name' => 'web']);
        $role->syncPermissions(['manage_items', 'view_dashboard_graphs', ...($viewAll ? ['view_all_rentals'] : [])]);
        $user = User::factory()->create();
        $user->assignRole($role);
        $ownRental = Rental::factory()->for($user)->create(['total_price' => 100000, 'status' => 'pending']);
        $privateRental = Rental::factory()->create(['code' => 'PRIVATE-OTHER-RENTAL', 'total_price' => 250000, 'status' => 'approved']);
        $expectedIds = $viewAll ? [$privateRental->id, $ownRental->id] : [$ownRental->id];

        $response = $this->actingAs($user)->get(route('dashboard.role', ['role' => $role->name]))
            ->assertOk()
            ->assertViewHas('recentRentals', fn ($rentals): bool => $rentals->modelKeys() === $expectedIds)
            ->assertViewHas('stats', fn (array $stats): bool => $stats['Penyewaan saya'] === count($expectedIds))
            ->assertViewHas('chart', fn (array $chart): bool => array_sum(array_column($chart['months'], 'count')) === count($expectedIds)
                && array_sum(array_column($chart['months'], 'revenue')) === ($viewAll ? 350000.0 : 100000.0));

        if (! $viewAll) {
            $response->assertDontSee($privateRental->code)->assertDontSee($privateRental->user->name);
        }
    }
}
