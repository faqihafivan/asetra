<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        SchoolSetting::create([
            'school_name' => 'SMK Negeri 3 Palu',
            'city' => 'Palu',
            'principal_name' => 'H. Hamka, S.Pd',
            'principal_nip' => '19690427 199412 1 003',
            'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
            'asset_officer_nip' => '19940203 201908 1 001',
            'active_semester' => 'Ganjil 2026/2027',
        ]);

        $response = $this->get('/login');

        $response->assertStatus(200)
            ->assertSee('Masuk ke ASETRA')
            ->assertSee('MASUK KE SISTEM')
            ->assertSee('SMK Negeri 3 Palu')
            ->assertSee('Ganjil 2026/2027')
            ->assertDontSee('https://fonts.')
            ->assertDontSee('cdn.');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'auth.login',
            'subject_id' => $user->id,
        ]);
    }

    public function test_users_can_authenticate_using_username(): void
    {
        $user = User::factory()->create([
            'username' => 'petugas_gudang',
            'role' => 'operator',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'petugas_gudang',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors([
            'email' => 'Email/username atau kata sandi tidak sesuai.',
        ]);
    }

    public function test_inactive_users_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'username' => 'nonaktif_test',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif_test',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Akun Anda telah dinonaktifkan',
            session('errors')->first('email')
        );
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();
        $throttleKey = strtolower($user->email).'|127.0.0.1';
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );

        RateLimiter::clear($throttleKey);
    }

    public function test_json_login_returns_redirect_and_user_payload(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Uji',
            'role' => 'admin',
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200)
            ->assertJsonPath('user.name', 'Admin Uji')
            ->assertJsonPath('user.role', 'admin')
            ->assertJsonStructure(['message', 'redirect', 'user' => ['name', 'role']]);
    }

    public function test_users_can_logout_and_audit_log_is_recorded(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');

        $this->assertTrue(
            ActivityLog::where('user_id', $user->id)
                ->where('action', 'auth.logout')
                ->exists()
        );
    }
}
