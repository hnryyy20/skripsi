<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardKadisController;
use App\Http\Controllers\DashboardKabidController;
use App\Http\Controllers\DashboardStaffController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EvmController;
/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Monev PUPRD Tomohon
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes (Laravel Breeze)
require __DIR__.'/auth.php';

// Protected Routes - Harus Login
Route::middleware(['auth'])->group(function () {

    // Dashboard - Role-based routing
    Route::get('/dashboard', function() {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return app(DashboardController::class)->index();
        } elseif ($user->isKadis()) {
            return redirect()->route('dashboard.kadis.index');
        } elseif ($user->isKabid()) {
            return redirect()->route('dashboard.kabid.index');
        } else {
            return redirect()->route('dashboard.staff.index');
        }
    })->name('dashboard');

    // Dashboard Kadis (Kepala Dinas)
    Route::prefix('dashboard/kadis')->name('dashboard.kadis.')->middleware(['role:kadis'])->group(function () {
        Route::get('/', [DashboardKadisController::class, 'index'])->name('index');
        Route::get('/bidang/{bidang}', [DashboardKadisController::class, 'showBidang'])->name('bidang');
    });

    // Dashboard Kabid (Kepala Bidang)
    Route::prefix('dashboard/kabid')->name('dashboard.kabid.')->middleware(['role:kabid'])->group(function () {
        Route::get('/', [DashboardKabidController::class, 'index'])->name('index');
        Route::get('/kegiatan/{id}', [DashboardKabidController::class, 'showKegiatan'])->name('kegiatan');
    });

    // Dashboard Staff
    Route::prefix('dashboard/staff')->name('dashboard.staff.')->middleware(['role:staff'])->group(function () {
        Route::get('/', [DashboardStaffController::class, 'index'])->name('index');
        Route::get('/kegiatan/{id}', [DashboardStaffController::class, 'showMyKegiatan'])->name('kegiatan');
        Route::post('/kegiatan/{id}/progress', [DashboardStaffController::class, 'quickUpdateProgress'])->name('kegiatan.progress');
    });

    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('update.password');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // User Management (Admin Only)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::post('users/{user}/restore', [App\Http\Controllers\UserController::class, 'restore'])->name('users.restore');
        Route::post('users/{user}/reset-password', [App\Http\Controllers\UserController::class, 'resetPassword'])->name('users.reset-password');
    });

    // Kegiatan Management (Admin, Kadis, Kabid can manage)
    Route::middleware(['role:admin,kadis,kabid'])->group(function () {
        Route::resource('kegiatan', App\Http\Controllers\KegiatanController::class);
        Route::post('kegiatan/{id}/restore', [App\Http\Controllers\KegiatanController::class, 'restore'])->name('kegiatan.restore');
        
        // ===== EXPORT PDF KEGIATAN (NEW) =====
        Route::get('kegiatan/{kegiatan}/export-pdf', [App\Http\Controllers\KegiatanController::class, 'exportPdf'])->name('kegiatan.export-pdf');
    });

    // Laporan Progress Management (All authenticated users can create/view laporan)
    Route::resource('laporan', App\Http\Controllers\LaporanController::class);
    Route::get('laporan/kegiatan/{kegiatan}', [App\Http\Controllers\LaporanController::class, 'byKegiatan'])->name('laporan.byKegiatan');

    // Rekap & Export Routes
    Route::get('laporan-rekap/kegiatan', [App\Http\Controllers\LaporanController::class, 'rekapKegiatan'])->name('laporan.rekap');
    Route::get('laporan-rekap/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('/laporan-anggaran/export-excel', [App\Http\Controllers\LaporanController::class, 'exportAnggaranExcel'])
        ->name('laporan.anggaran.export.excel')
        ->middleware('auth');
    
    // Laporan Anggaran Routes
    Route::get('laporan-anggaran', [App\Http\Controllers\LaporanController::class, 'rekapAnggaran'])->name('laporan.anggaran');
    Route::get('laporan-anggaran/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportAnggaranPdf'])->name('laporan.anggaran.export.pdf');

    // Additional Laporan Routes (for rekap/export)
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('rekap/kegiatan', [App\Http\Controllers\LaporanController::class, 'rekapKegiatan'])->name('rekap');
        Route::get('rekap/anggaran', [App\Http\Controllers\LaporanController::class, 'rekapAnggaran'])->name('anggaran');
        Route::get('export/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdf'])->name('export.pdf');
    });

});

// ==================================================
// NOTIFICATIONS
// ==================================================
Route::middleware(['auth'])->group(function () {
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::get('/count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('count');
        Route::get('/recent', [App\Http\Controllers\NotificationController::class, 'getRecent'])->name('recent');
        Route::post('/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::delete('/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/read-all/delete', [App\Http\Controllers\NotificationController::class, 'deleteAllRead'])->name('delete-all-read');
    });
});

Route::patch('/profile/foto', [ProfileController::class, 'updateFoto'])->name('profile.update.foto');
Route::delete('/profile/foto', [ProfileController::class, 'hapusFoto'])->name('profile.hapus.foto');

// ==================================================
// EVALUASI KEGIATAN (Admin, Kadis, Kabid only)
// ==================================================
Route::middleware(['auth', 'role:admin,kadis,kabid'])->group(function () {
    Route::prefix('evaluasi')->name('evaluasi.')->group(function () {
        Route::get('/kegiatan/{kegiatan}', [App\Http\Controllers\EvaluasiController::class, 'create'])->name('create');
        Route::post('/kegiatan/{kegiatan}', [App\Http\Controllers\EvaluasiController::class, 'store'])->name('store');
        Route::get('/{evaluasi}', [App\Http\Controllers\EvaluasiController::class, 'show'])->name('show');
        Route::get('/{evaluasi}/edit', [App\Http\Controllers\EvaluasiController::class, 'edit'])->name('edit');
        Route::put('/{evaluasi}', [App\Http\Controllers\EvaluasiController::class, 'update'])->name('update');
        Route::get('/performance/dashboard', [App\Http\Controllers\EvaluasiController::class, 'performanceDashboard'])->name('performance');
        Route::get('/export/{format}', [App\Http\Controllers\EvaluasiController::class, 'exportEvaluation'])->name('export');
    });
});

// ==================================================
// MILESTONES (Admin, Kadis, Kabid can manage)
// ==================================================
Route::middleware(['auth', 'role:admin,kadis,kabid'])->group(function () {
    Route::prefix('milestones')->name('milestones.')->group(function () {
        Route::get('/kegiatan/{kegiatan}', [App\Http\Controllers\MilestoneController::class, 'index'])->name('index');
        Route::post('/kegiatan/{kegiatan}', [App\Http\Controllers\MilestoneController::class, 'store'])->name('store');
        Route::get('/kegiatan/{kegiatan}/data', [App\Http\Controllers\MilestoneController::class, 'getMilestones'])->name('data');
        Route::put('/{milestone}', [App\Http\Controllers\MilestoneController::class, 'update'])->name('update');
        Route::post('/{milestone}/complete', [App\Http\Controllers\MilestoneController::class, 'markComplete'])->name('complete');
        Route::delete('/{milestone}', [App\Http\Controllers\MilestoneController::class, 'destroy'])->name('destroy');
        Route::get('/gantt/{kegiatan}', [App\Http\Controllers\MilestoneController::class, 'ganttView'])->name('gantt');
        Route::post('/kegiatan/{kegiatan}/reorder', [App\Http\Controllers\MilestoneController::class, 'updateOrder'])->name('reorder');
    });
});

// ==================================================
// MILESTONES - Read-only for all (Staff can view)
// ==================================================
Route::middleware(['auth'])->group(function () {
    Route::prefix('milestones')->name('milestones.')->group(function () {
        Route::get('/upcoming', [App\Http\Controllers\MilestoneController::class, 'getUpcoming'])->name('upcoming');
        Route::get('/overdue', [App\Http\Controllers\MilestoneController::class, 'getOverdue'])->name('overdue');
    });
});

// ==================================================
// COMMENTS (All authenticated users)
// ==================================================
Route::middleware(['auth'])->group(function () {
    Route::prefix('comments')->name('comments.')->group(function () {
        Route::get('/kegiatan/{kegiatan}', [App\Http\Controllers\CommentController::class, 'getComments'])->name('get');
        Route::post('/kegiatan/{kegiatan}', [App\Http\Controllers\CommentController::class, 'store'])->name('store');
        Route::put('/{comment}', [App\Http\Controllers\CommentController::class, 'update'])->name('update');
        Route::delete('/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('destroy');
        Route::post('/{comment}/reply', [App\Http\Controllers\CommentController::class, 'reply'])->name('reply');
        Route::post('/{comment}/resolve', [App\Http\Controllers\CommentController::class, 'markResolved'])->name('resolve');
        Route::post('/{comment}/open', [App\Http\Controllers\CommentController::class, 'markOpen'])->name('open');
        Route::get('/recent', [App\Http\Controllers\CommentController::class, 'getRecent'])->name('recent');
        Route::get('/attachment/{filename}', [App\Http\Controllers\CommentController::class, 'downloadAttachment'])->name('attachment');
    });
});

Route::middleware(['auth', 'role:admin,kadis,kabid'])->group(function () {
    Route::prefix('evm')->name('evm.')->group(function () {
        Route::get('/',              [EvmController::class, 'dashboard'])->name('dashboard');
        Route::get('/{kegiatan}',    [EvmController::class, 'show'])->name('show');
        Route::get('/{kegiatan}/api',[EvmController::class, 'apiData'])->name('api');
    });
});