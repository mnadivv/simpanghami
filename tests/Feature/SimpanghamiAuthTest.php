<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpanghamiAuthTest extends TestCase
{
    use DatabaseTransactions;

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
}
