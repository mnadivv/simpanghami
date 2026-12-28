<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SimpanghamiAuthController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Kata sandi maksimal 72 byte.');
                    }
                }],
        ], [
            'required' => 'Lengkapi semua kolom.',
            'email.email' => 'Periksa kembali alamat email.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'password.min' => 'Gunakan minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi belum cocok.',
            'max' => 'Isian terlalu panjang.',
        ]);

        $user = new User;
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        // Hak admin hanya dapat diberikan dari terminal oleh pengelola.
        $user->role = 'mahasiswa';
        $user->save();
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], ['required' => 'Lengkapi email dan kata sandi.', 'email.email' => 'Periksa alamat email.']);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi belum sesuai.']);
        }

        $request->session()->regenerate();

        $redirect = $request->input('redirect') ?: $request->query('redirect') ?: $request->session()->get('url.intended');
        if (is_string($redirect) && $this->isInternalPath($redirect)) {
            $request->session()->forget('url.intended');

            return redirect()->to($redirect);
        }

        return $this->dashboard($request);
    }

    private function isInternalPath(string $path): bool
    {
        return str_starts_with($path, '/') && ! str_starts_with($path, '//') && ! str_contains($path, '\\');
    }

    public function googleRedirect(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! is_string($clientId) || $clientId === '' || ! is_string($clientSecret) || $clientSecret === '') {
            return redirect()->route('login')->with('error', 'Google OAuth belum dikonfigurasi. Hubungi administrator.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
        ]);

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function googleCallback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        $state = $request->query('state');

        if (! is_string($expectedState) || ! is_string($state) || ! hash_equals($expectedState, $state)) {
            return redirect()->route('login')->with('error', 'Sesi login Google tidak valid. Coba lagi.');
        }

        if ($request->query('error')) {
            return redirect()->route('login')->with('error', 'Masuk Google dibatalkan.');
        }

        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            return redirect()->route('login')->with('error', 'Kode login Google tidak valid.');
        }

        try {
            $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'code' => $code,
                'redirect_uri' => $this->googleRedirectUri(),
                'grant_type' => 'authorization_code',
            ]);

            if (! $token->successful()) {
                throw new \RuntimeException('Google token exchange failed.');
            }

            $profile = Http::withToken((string) $token->json('access_token'))
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if (! $profile->successful()) {
                throw new \RuntimeException('Google profile request failed.');
            }

            $profile = $profile->json();

            if (! is_array($profile)) {
                throw new \RuntimeException('Google profile invalid.');
            }
        } catch (\Throwable) {
            return redirect()->route('login')->with('error', 'Masuk Google gagal. Coba lagi.');
        }

        $email = $profile['email'] ?? null;

        if (! is_string($email) || $email === '' || ($profile['email_verified'] ?? false) !== true) {
            return redirect()->route('login')->with('error', 'Email Google belum terverifikasi.');
        }

        $name = is_string($profile['name'] ?? null) && $profile['name'] !== '' ? $profile['name'] : 'Pengguna';
        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = new User;
            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make(Str::password(32));
            $user->role = 'mahasiswa';
            $user->email_verified_at = now();
            $user->save();
        } else {
            $user->name = $name;
            $user->email_verified_at = $user->email_verified_at ?? now();
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $request->session()->get('url.intended');
        if (is_string($redirect) && $this->isInternalPath($redirect)) {
            $request->session()->forget('url.intended');

            return redirect()->to($redirect);
        }

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect()->route('mahasiswa.dashboard'),
        };
    }

    private function googleRedirectUri(): string
    {
        $redirect = config('services.google.redirect') ?: '/auth/google/callback';

        return str_starts_with($redirect, 'http') ? $redirect : url($redirect);
    }

    public function dashboard(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            default => abort(403),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
