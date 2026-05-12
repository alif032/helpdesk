<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Client;
use App\Http\Controllers\Helpdesk;
use App\Http\Controllers\Katim;
use App\Http\Controllers\Teknisi;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

// Route::get('dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth'])->group(function () {

    // Logic Redirect Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match (true) {
            $user->hasRole('Admin') => redirect()->route('admin.dashboard'),
            $user->hasRole('Helpdesk') => redirect()->route('helpdesk.dashboard'),
            $user->hasRole('Katim') => redirect()->route('katim.dashboard'),
            $user->hasRole('Teknisi') => redirect()->route('teknisi.dashboard'),
            default => redirect()->route('client.dashboard'),
        };
    })->name('dashboard');

    // --- GRUP ADMIN (Monitoring & Management) ---
    Route::prefix('admin')->middleware('role:Admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // MONITORING TIKET
        Route::get('/monitoring-ticket', [Admin\TicketController::class, 'monitoring'])->name('monitoring-ticket');
        Route::get('/tickets', [Admin\TicketController::class, 'index'])->name('tickets');
        Route::get('/tickets/history', [Admin\TicketController::class, 'history'])->name('tickets.history');
        
        // MANGEMENT USER
        Route::resource('users', Admin\UserController::class);
        Route::resource('opd', Admin\OpdController::class);

        // -- MANAGEMENT ROLE HALAMAN UTAMA & TABLE --
        Route::get('/roles', [Admin\RolePermissionController::class, 'index'])->name('roles.index'); 

        // MENYIMPAN ROLE BARU
        Route::post('/roles', [Admin\RolePermissionController::class, 'store'])->name('roles.store');

        // MEMPERBAHARUI DATA ROLE YANG ADA & MENENTUKAN ROLE NAMA MANA YANG DIUPDATE
        Route::put('/roles/{id}', [Admin\RolePermissionController::class, 'update'])->name('roles.update');

        // MENGHAPUS ROLE (DELETE)
        Route::delete('/roles/{id}', [Admin\RolePermissionController::class, 'destroy'])->name('roles.destroy');

        // -- MANAGEMENT PERMISSION SIMPAN PERMISSION BARU --
        Route::post('/permissions/store', [Admin\RolePermissionController::class, 'storePermission'])->name('permissions.store');

        // HAPUS PERMISSION BARU 
        Route::delete('/permissions/{id}', [Admin\RolePermissionController::class, 'destroyPermission'])->name('permissions.destroy');

        //-- MANAGEMENT SLA -- 
        Route::get('/sla', [Admin\SlaController::class, 'index'])->name('sla.index');
        Route::post('/sla', [Admin\SlaController::class, 'store'])->name('sla.store');
    });

    // --- GRUP HELPDESK (Internal Kominfo) ---
    Route::prefix('helpdesk')->middleware('role:Helpdesk')->name('helpdesk.')->group(function () {
        Route::get('/dashboard', [Helpdesk\DashboardController::class, 'index'])->name('dashboard');

        // Tiket Aktif / Riwayat
        Route::get('/tickets', [Helpdesk\TicketController::class, 'index'])->name('tickets.index'); // Tambahkan .index

        // Form Create & Store
        Route::get('/tickets/create', [Helpdesk\TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [Helpdesk\TicketController::class, 'store'])->name('tickets.store'); // Tambahkan route store

        // Detail Tiket
        Route::get('/tickets/{id}', [Helpdesk\TicketController::class, 'show'])->name('tickets.show'); // Tambahkan route show

        // History (Opsional jika ingin dipisah)
        Route::get('/tickets/history', [Helpdesk\TicketController::class, 'history'])->name('tickets.history');
    });

    // --- GRUP CLIENT (OPD Lain) ---
    Route::prefix('client')->middleware('role:Client')->name('client.')->group(function () {
        Route::get('/dashboard', [Client\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        // Manajemen Tiket
        Route::get('/tickets', [Client\TicketController::class, 'index'])->middleware('can:ticket.view.own')->name('tickets.index');           // Daftar aduan & riwayat
        Route::get('/tickets/create', [Client\TicketController::class, 'create'])->middleware('can:ticket.create')->name('tickets.create');   // Form input
        Route::post('/tickets', [Client\TicketController::class, 'store'])->middleware('can:ticket.create')->name('tickets.store');          // Proses simpan aduan
        Route::get('/tickets/{id}', [Client\TicketController::class, 'show'])->middleware('can:ticket.view.own')->name('tickets.show');        // Detail & Timeline Progres

        // Aksi Khusus
        Route::post('/tickets/{id}/confirm', [Client\TicketController::class, 'confirm'])->name('tickets.confirm'); // Konfirmasi selesai
    });

    // --- GRUP KATIM ---
    Route::prefix('katim')->middleware('role:Katim')->name('katim.')->group(function () {
        Route::get('/dashboard', [Katim\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        // 1. DAFTARKAN HISTORY DI SINI (Harus di atas {id})
        Route::get('/tickets/history', [Katim\TicketController::class, 'history'])->name('tickets.history');

        // 2. Tiket Masuk
        Route::get('/tickets', [Katim\TicketController::class, 'index'])->middleware('can:ticket.handle.team')->name('tickets.index');

        // 3. Detail Tiket (Pindahkan ke bawah history agar tidak bentrok)
        Route::get('/tickets/{id}', [Katim\TicketController::class, 'show'])->middleware('can:ticket.view.history')->name('tickets.show');

        // 4. Aksi Proses & Pending
        Route::post('/tickets/{id}/process', [Katim\TicketController::class, 'process'])->middleware('can:ticket.handle.team')->name('tickets.process');
        Route::post('/tickets/{id}/pending', [Katim\TicketController::class, 'pending'])->middleware('can:ticket.handle.team')->name('tickets.pending');
    });

    // --- GRUP TEKNISI ---
    Route::prefix('teknisi')->middleware('role:Teknisi')->name('teknisi.')->group(function () {
        Route::get('/dashboard', [Teknisi\DashboardController::class, 'index'])->name('dashboard');


        // 1. Route Daftar Tiket Masuk (Index)
        Route::get('/tickets', [Teknisi\TicketController::class, 'index'])->name('tickets.index');

        // 2. Route Histori Pekerjaan Teknisi
        Route::get('/tickets/history', [Teknisi\TicketController::class, 'history'])->name('tickets.history');

        // 3. Route Detail Tiket
        Route::get('/tickets/{id}', [Teknisi\TicketController::class, 'show'])->name('tickets.show');

        // 4. Aksi Klaim dan Selesai
        Route::post('/tickets/{id}/claim', [Teknisi\TicketController::class, 'claim'])->name('tickets.claim');
        Route::post('/tickets/{id}/complete', [Teknisi\TicketController::class, 'complete'])->name('tickets.complete');
    });
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__ . '/settings.php';
