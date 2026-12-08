<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Livewire\LobbyDashboard;
use App\Livewire\Login;
use App\Livewire\ReportDashboard;
use App\Livewire\VisitorBadge;
use App\Models\Visitor;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Autentikasi (Livewire Login & Google / Gmail OAuth)
Route::get('/login', Login::class)->name('login');
Route::post('/login', [Login::class, 'handleLoginPost'])
    ->middleware('throttle:10,1')
    ->name('login.post');
Route::get('/auth/google', [Login::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [Login::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [Login::class, 'handleLogout'])->name('logout');

// Halaman Resepsionis & Operasional Tamu (Livewire Full-Page)
Route::middleware(['auth'])->group(function () {
    Route::get('/', LobbyDashboard::class)->name('visitors.index');
    Route::post('/visitors', [LobbyDashboard::class, 'handleStore'])->name('visitors.store');
    Route::patch('/visitors/{id}/checkout', [LobbyDashboard::class, 'handleCheckout'])
        ->whereNumber('id')
        ->name('visitors.checkout');
    Route::get('/visitors/{id}/badge', VisitorBadge::class)
        ->whereNumber('id')
        ->name('visitors.badge');
    Route::get('/visitors/{id}/id-card', function (int $id) {
        $visitor = Visitor::findOrFail($id);
        abort_unless($visitor->id_card_image, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($visitor->id_card_image)) {
                return response()->file(Storage::disk($disk)->path($visitor->id_card_image));
            }
        }

        abort(404);
    })->whereNumber('id')->name('visitors.id-card');

    // Halaman Khusus Laporan & Analitik AI (HANYA UNTUK ADMIN - Livewire Full-Page)
    Route::middleware([EnsureUserIsAdmin::class])->group(function () {
        Route::get('/laporan', ReportDashboard::class)->name('reports.index');
        Route::get('/laporan/export-excel', [ReportDashboard::class, 'handleExportExcel'])->name('reports.export.excel');
        Route::get('/laporan/export-pdf', [ReportDashboard::class, 'handleExportPdf'])->name('reports.export.pdf');

        // Alias URL
        Route::redirect('/reports', '/laporan');
    });
});
