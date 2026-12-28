<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SimpanghamiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/mahasiswa')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_registration_ignores_requested_role_and_logout_ends_session(): void
    {
        $email = uniqid().'@example.test';
        $password = 'test-only-'.bin2hex(random_bytes(12));
        $this->post('/register', [
            'name' => 'Uji Mahasiswa', 'email' => $email, 'role' => 'admin',
            'password' => $password, 'password_confirmation' => $password,
        ])->assertRedirect('/mahasiswa');
        $user = User::where('email', $email)->firstOrFail();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->get('/mahasiswa')->assertOk();
        $this->get('/admin')->assertForbidden();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_login_and_role_boundary(): void
    {
        $password = 'test-only-'.bin2hex(random_bytes(12));
        $user = User::factory()->create(['role' => 'admin', 'password' => Hash::make($password)]);
        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => $password])->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
        $this->get('/mahasiswa')->assertForbidden();
    }

    public function test_login_redirects_to_internal_path(): void
    {
        $password = 'test-only-'.bin2hex(random_bytes(12));
        $user = User::factory()->create(['role' => 'mahasiswa', 'password' => Hash::make($password)]);

        $this->post('/login', ['email' => $user->email, 'password' => $password, 'redirect' => '/game-simulasi'])
            ->assertRedirect('/game-simulasi');
    }

    public function test_login_ignores_external_redirect(): void
    {
        $password = 'test-only-'.bin2hex(random_bytes(12));
        $user = User::factory()->create(['role' => 'mahasiswa', 'password' => Hash::make($password)]);

        $this->post('/login', ['email' => $user->email, 'password' => $password, 'redirect' => 'https://evil.example'])
            ->assertRedirect('/mahasiswa');
    }

    public function test_login_page_keeps_redirect_target(): void
    {
        $this->get('/login?redirect=/game-simulasi')
            ->assertSee('name="redirect"', false)
            ->assertSee('value="/game-simulasi"', false);
    }

    public function test_login_page_offers_google_oauth_and_register_does_not(): void
    {
        $this->get('/login')->assertSee('Masuk dengan Google');
        $this->get('/register')->assertDontSee('Masuk dengan Google');
    }

    public function test_google_redirect_builds_authorization_url_with_state(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $response = $this->get('/auth/google/redirect');
        $response->assertRedirect();

        parse_str((string) parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);

        $this->assertSame('test-client-id', $query['client_id']);
        $this->assertSame('http://localhost/auth/google/callback', $query['redirect_uri']);
        $this->assertSame('code', $query['response_type']);
        $this->assertSame('openid email profile', $query['scope']);
        $this->assertSame($query['state'], session('google_oauth_state'));
    }

    public function test_google_callback_creates_student_and_logs_in(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $this->withSession(['google_oauth_state' => 'state-123']);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'access-token']),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-sub',
                'email' => 'google@example.test',
                'email_verified' => true,
                'name' => 'Google User',
            ]),
        ]);

        $this->get('/auth/google/callback?code=abc&state=state-123')
            ->assertRedirect('/mahasiswa');

        $this->assertAuthenticated();

        $user = User::where('email', 'google@example.test')->firstOrFail();

        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame('Google User', $user->name);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_google_callback_logs_in_existing_admin(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);

        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
            'password' => Hash::make('test-only-password'),
        ]);

        $this->withSession(['google_oauth_state' => 'state-123']);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'access-token']),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-sub',
                'email' => 'admin@example.test',
                'email_verified' => true,
                'name' => 'Admin Google',
            ]),
        ]);

        $this->get('/auth/google/callback?code=abc&state=state-123')
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->assertSame('Admin Google', $admin->fresh()->name);
    }

    public function test_google_callback_rejects_invalid_state(): void
    {
        $this->withSession(['google_oauth_state' => 'expected-state']);

        $this->get('/auth/google/callback?code=abc&state=wrong-state')
            ->assertRedirect('/login')
            ->assertSessionHas('error');
    }

    public function test_google_callback_rejects_google_error(): void
    {
        $this->withSession(['google_oauth_state' => 'expected-state']);

        $this->get('/auth/google/callback?error=access_denied&state=expected-state')
            ->assertRedirect('/login')
            ->assertSessionHas('error');
    }
}
