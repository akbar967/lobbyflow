<?php

use App\Livewire\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('login page is accessible to unauthenticated users and shows Google Gmail sign-in', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertSee('LobbyFlow Enterprise');
    $response->assertSee('Masuk dengan Google (Gmail)');
    $response->assertDontSee('Masuk sbg Admin');
    $response->assertDontSee('Masuk sbg Resepsionis');
});

test('admin can log in with valid credentials and redirect to dashboard', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin@lobbyflow.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post(route('login.post'), [
        'email' => 'admin@lobbyflow.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('visitors.index'));
    $this->assertAuthenticatedAs($admin);
});

test('user can sign in via Gmail modal with valid gmail address and rejects non-gmail', function () {
    Livewire::test(Login::class)
        ->call('openGmailModal')
        ->assertSet('showGmailModal', true)
        ->set('gmailAddress', 'bukan@yahoo.com')
        ->call('loginWithGmail')
        ->assertHasErrors(['gmailAddress'])
        ->set('gmailAddress', 'akbar.lobby@gmail.com')
        ->set('gmailName', 'Akbar Lobby')
        ->call('loginWithGmail')
        ->assertHasNoErrors()
        ->assertRedirect(route('visitors.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'akbar.lobby@gmail.com',
        'name' => 'Akbar Lobby',
        'role' => 'receptionist',
    ]);
});

test('google oauth redirects to google and authenticates on callback', function () {
    config()->set('services.google.client_id', 'test-client-id');
    config()->set('services.google.client_secret', 'test-client-secret');

    $redirect = $this->get(route('auth.google'));
    $redirect->assertRedirect();
    expect($redirect->headers->get('Location'))->toContain('https://accounts.google.com/o/oauth2/v2/auth');

    $state = session('google_oauth_state');

    Http::fake([
        'oauth2.googleapis.com/token' => Http::response(['access_token' => 'fake-google-token'], 200),
        'www.googleapis.com/oauth2/v3/userinfo' => Http::response([
            'email' => 'google.user@gmail.com',
            'name' => 'Google User',
        ], 200),
    ]);

    $callback = $this->get(route('auth.google.callback', ['state' => $state, 'code' => 'auth-code-123']));
    $callback->assertRedirect(route('visitors.index'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'google.user@gmail.com']);
});

test('logout terminates user session and redirects to login page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('gmail modal login cannot hijack an existing admin account', function () {
    User::factory()->admin()->create([
        'email' => 'boss.admin@gmail.com',
        'password' => bcrypt('super-secret'),
    ]);

    Livewire::test(Login::class)
        ->call('openGmailModal')
        ->set('gmailAddress', 'boss.admin@gmail.com')
        ->call('loginWithGmail')
        ->assertHasErrors(['gmailAddress']);

    $this->assertGuest();
});
