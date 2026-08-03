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
use App\Http\Controllers\WelcomeController;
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
        Route::post('/tickets/{id}/waiting-confirmation', [Admin\TicketController::class, 'setWaitingConfirmation'])->name('tickets.waiting-confirmation');
        Route::patch('/tickets/{ticket}/delegate', [Admin\TicketController::class, 'delegate'])->name('tickets.delegate');
        Route::patch('/tickets/{ticket}/transfer', [Admin\TicketController::class, 'transfer'])->name('tickets.transfer');

        // MANGEMENT USER
        Route::resource('users', Admin\UserController::class);

        Route::post('/users/{id}/update', [Admin\UserController::class, 'update'])->name('users.update_custom');
        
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

        Route::resource('subcategories', Admin\SubcategoryController::class);

    });
    
    // --- GRUP HELPDESK ---
    Route::prefix('helpdesk')->middleware('role:Helpdesk')->name('helpdesk.')->group(function () {
        Route::get('/dashboard', [Helpdesk\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        Route::prefix('tickets')->name('tickets.')->group(function () {
            Route::get('/', [Helpdesk\TicketController::class, 'index'])->middleware('can:ticket.view.own')->name('index');
            Route::get('/create', [Helpdesk\TicketController::class, 'create'])->middleware('can:ticket.create')->name('create');
            Route::post('/', [Helpdesk\TicketController::class, 'store'])->middleware('can:ticket.create')->name('store');
            Route::get('/{id}', [Helpdesk\TicketController::class, 'show'])->middleware('can:ticket.view.own')->name('show');
            Route::post('/{id}/upload-attachment', [Helpdesk\TicketController::class, 'uploadAttachment'])->middleware('can:ticket.view.own')->name('upload-attachment');
        });
    });

    // --- GRUP CLIENT (OPD) ---
    Route::prefix('client')->middleware('role:Client')->name('client.')->group(function () {
        Route::get('/dashboard', [Client\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        Route::prefix('tickets')->name('tickets.')->group(function () {
            Route::get('/', [Client\TicketController::class, 'index'])->middleware('can:ticket.view.own')->name('index');
            Route::get('/create', [Client\TicketController::class, 'create'])->middleware('can:ticket.create')->name('create');
            Route::post('/', [Client\TicketController::class, 'store'])->middleware('can:ticket.create')->name('store');
            Route::get('/{id}', [Client\TicketController::class, 'show'])->middleware('can:ticket.view.own')->name('show');
            Route::post('/{id}/upload-attachment', [Client\TicketController::class, 'uploadAttachment'])->middleware('can:ticket.view.own')->name('upload-attachment');
            Route::post('/{id}/confirm', [Client\TicketController::class, 'confirm'])->middleware('can:ticket.view.own')->name('confirm');
        });
    });

    // --- GRUP KATIM ---
    Route::prefix('katim')->middleware('role:Katim')->name('katim.')->group(function () {
        Route::get('/dashboard', [Katim\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        Route::prefix('tickets')->name('tickets.')->group(function () {
            Route::get('/', [Katim\TicketController::class, 'index'])->middleware('can:ticket.handle.team')->name('index');
            Route::get('/history', [Katim\TicketController::class, 'history'])->middleware('can:ticket.view.history')->name('history');
            Route::get('/{id}', [Katim\TicketController::class, 'show'])->middleware('can:ticket.handle.team')->name('show');
            Route::get('/{id}/download', [Katim\TicketController::class, 'download'])->middleware('can:ticket.download_report')->name('download');

            // Aksi Katim
            Route::post('/{id}/process', [Katim\TicketController::class, 'process'])->middleware('can:ticket.handle.team')->name('process');
            Route::post('/{id}/pending', [Katim\TicketController::class, 'pending'])->middleware('can:ticket.set_pending')->name('pending');
            Route::post('/{id}/forward-other-team', [Katim\TicketController::class, 'forwardOtherTeam'])->middleware('can:ticket.forward_otherteam')->name('forward.otherteam');

            // Tambahan: Delegasi Langsung ke Teknisi (Lock Teknisi)
            Route::post('/{id}/delegate', [Katim\TicketController::class, 'delegate'])->middleware('can:ticket.forward_technician')->name('delegate');
        });
    });

    // --- GRUP TEKNISI ---
    Route::prefix('teknisi')->middleware('role:Teknisi')->name('teknisi.')->group(function () {
        Route::get('/dashboard', [Teknisi\DashboardController::class, 'index'])->middleware('can:dashboard.view')->name('dashboard');

        Route::prefix('tickets')->name('tickets.')->group(function () {
            // Melihat pool antrean tim
            Route::get('/', [Teknisi\TicketController::class, 'index'])->middleware('can:ticket.handle.team')->name('index');
            Route::get('/my-tasks', [Teknisi\TicketController::class, 'myTasks'])->middleware('can:ticket.start_working')->name('my-tasks.index');
            Route::get('/history', [Teknisi\TicketController::class, 'history'])->middleware('can:ticket.view.history')->name('history');
            Route::get('/{id}', [Teknisi\TicketController::class, 'show'])->middleware('can:ticket.handle.team')->name('show');
            Route::get('/{id}/download', [Teknisi\TicketController::class, 'download'])->middleware('can:ticket.download_report')->name('download');

            // Aksi Kerja Teknisi
            Route::post('/{id}/claim', [Teknisi\TicketController::class, 'claim'])->middleware('can:ticket.start_working')->name('claim');
            Route::post('/{id}/complete', [Teknisi\TicketController::class, 'complete'])->middleware('can:ticket.complete')->name('complete');

            // --- TAMBAHKAN FITUR OPER TUGAS DI SINI ---
            Route::post('/{id}/handover', [Teknisi\TicketController::class, 'handover'])->middleware('can:ticket.handover_task')->name('handover');
        });
    });
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

require __DIR__ . '/settings.php';