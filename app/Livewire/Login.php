<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Login - LobbyFlow')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public bool $showGmailModal = false;

    public string $gmailAddress = '';

    public string $gmailName = '';

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirect(route('visitors.index'));
        }
    }

    protected function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }

    protected $messages = [
        'email.required' => 'Email pengguna wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'password.required' => 'Password wajib diisi.',
    ];

    public function login()
    {
        $this->validate();

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->addError('email', "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.");

            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::clear($throttleKey);
            session()->regenerate();

            $user = Auth::user();
            $roleLabel = $user->isAdmin() ? 'Administrator' : 'Resepsionis';

            session()->flash('success', "Selamat datang kembali, {$user->name}! Masuk sebagai {$roleLabel}.");

            return $this->redirectIntended(route('visitors.index'));
        }

        RateLimiter::hit($throttleKey, 60);
        $this->addError('email', 'Email atau password yang Anda masukkan salah.');
    }

    public function openGmailModal(): void
    {
        $this->resetErrorBag(['gmailAddress', 'gmailName']);
        $this->showGmailModal = true;
    }

    public function closeGmailModal(): void
    {
        $this->showGmailModal = false;
        $this->reset(['gmailAddress', 'gmailName']);
        $this->resetErrorBag(['gmailAddress', 'gmailName']);
    }

    public function loginWithGmail()
    {
        if (! app()->environment('local', 'testing')) {
            $this->addError('gmailAddress', 'Login cepat Gmail hanya tersedia di mode pengembangan. Gunakan Google OAuth atau email & password.');

            return;
        }

        $this->validate([
            'gmailAddress' => ['required', 'email', 'ends_with:@gmail.com'],
            'gmailName' => ['nullable', 'string', 'max:100'],
        ], [
            'gmailAddress.required' => 'Alamat Gmail wajib diisi.',
            'gmailAddress.email' => 'Format alamat Gmail tidak valid.',
            'gmailAddress.ends_with' => 'Gunakan alamat email Google yang berakhiran @gmail.com.',
        ]);

        $normalizedEmail = strtolower(trim($this->gmailAddress));
        $existingUser = User::where('email', $normalizedEmail)->first();

        if ($existingUser && $existingUser->isAdmin()) {
            $this->addError('gmailAddress', 'Akun Administrator wajib masuk menggunakan email & password atau Google OAuth resmi.');

            return;
        }

        $displayName = trim($this->gmailName) !== ''
            ? trim($this->gmailName)
            : Str::headline(Str::before($normalizedEmail, '@'));

        $user = $existingUser ?? User::create([
            'email' => $normalizedEmail,
            'name' => $displayName,
            'password' => bcrypt(Str::random(32)),
            'role' => 'receptionist',
        ]);

        Auth::login($user, true);
        session()->regenerate();

        $roleLabel = $user->isAdmin() ? 'Administrator' : 'Resepsionis';
        session()->flash('success', "Berhasil masuk dengan Google ({$user->email}) sebagai {$roleLabel}.");

        return $this->redirect(route('visitors.index'));
    }

    /**
     * Redirect ke Google OAuth 2.0 (jika GOOGLE_CLIENT_ID & SECRET terkonfigurasi di .env)
     */
    public static function redirectToGoogle()
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! $clientId || ! $clientSecret) {
            return redirect()->route('login')
                ->with('error', 'Google OAuth belum dikonfigurasi di .env (GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET). Silakan gunakan form masuk Gmail.');
        }

        $state = Str::random(40);
        session()->put('google_oauth_state', $state);

        $redirectUri = url(config('services.google.redirect', '/auth/google/callback'));

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    /**
     * Callback Google OAuth 2.0
     */
    public static function handleGoogleCallback(Request $request)
    {
        $expectedState = session()->pull('google_oauth_state');
        if (! $expectedState || $request->query('state') !== $expectedState) {
            return redirect()->route('login')
                ->with('error', 'Sesi autentikasi Google tidak valid. Silakan coba masuk kembali.');
        }

        $code = $request->query('code');
        if (! $code) {
            return redirect()->route('login')
                ->with('error', 'Proses masuk dengan Google dibatalkan.');
        }

        $redirectUri = url(config('services.google.redirect', '/auth/google/callback'));

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
            return redirect()->route('login')
                ->with('error', 'Gagal memverifikasi token Google. Silakan coba lagi.');
        }

        $userInfo = Http::withToken($tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $userInfo->successful() || ! $userInfo->json('email') || $userInfo->json('email_verified') === false) {
            return redirect()->route('login')
                ->with('error', 'Gagal mengambil atau memverifikasi profil akun Google Anda.');
        }

        $email = strtolower((string) $userInfo->json('email'));
        $name = (string) ($userInfo->json('name') ?: Str::headline(Str::before($email, '@')));

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => bcrypt(Str::random(32)),
                'role' => 'receptionist',
            ]
        );

        Auth::login($user, true);
        $request->session()->regenerate();

        $roleLabel = $user->isAdmin() ? 'Administrator' : 'Resepsionis';

        return redirect()->route('visitors.index')
            ->with('success', "Berhasil masuk dengan Google ({$user->email}) sebagai {$roleLabel}.");
    }

    /**
     * HTTP POST Fallback Handler (menggantikan AuthController::login)
     */
    public static function handleLoginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $roleLabel = $user->isAdmin() ? 'Administrator' : 'Resepsionis';

            return redirect()->intended(route('visitors.index'))
                ->with('success', "Selamat datang kembali, {$user->name}! Masuk sebagai {$roleLabel}.");
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * HTTP POST Logout Handler (menggantikan AuthController::logout)
     */
    public static function handleLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    public function render()
    {
        return view('livewire.login');
    }
}
