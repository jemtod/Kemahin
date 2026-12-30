<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $this->seed(RoleSeeder::class);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard.penyewa', absolute: false));
        $this->assertDatabaseHas('users', ['username' => 'testuser', 'phone' => '081234567890']);
        $this->assertTrue(User::where('username', 'testuser')->firstOrFail()->hasRole('penyewa'));
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_failed_registration_rolls_back_the_user_and_role_so_it_can_be_retried(): void
    {
        $this->seed(RoleSeeder::class);
        Event::listen(Registered::class, function (): void {
            throw new RuntimeException('Registration listener failed.');
        });

        $payload = [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $this->from('/register')->post('/register', $payload)
            ->assertRedirect('/register')
            ->assertSessionHas('error', 'Pendaftaran gagal. Silakan coba kembali.');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('model_has_roles', 0);

        Event::forget(Registered::class);

        $this->post('/register', $payload)
            ->assertRedirect(route('dashboard.penyewa', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_shows_clear_username_and_password_confirmation_errors(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'username' => 'test#user',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ]);

        $response->assertSessionHasErrors([
            'username' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_). Jangan gunakan #.',
            'password' => 'Konfirmasi kata sandi tidak sama.',
        ]);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
