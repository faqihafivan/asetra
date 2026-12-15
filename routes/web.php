<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AssetLoanController;
use App\Http\Controllers\AssetMutationController;
use App\Http\Controllers\AssetUnitController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemExitController;
use App\Http\Controllers\KirController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\FundingSourceController;
use App\Http\Controllers\Master\LocationController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\MediaGalleryController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Katalog Barang
    Route::get('items/{item}/print-label', [ItemController::class, 'printLabel'])->name('items.print-label');
    Route::resource('items', ItemController::class);

    // Unit Aset Ber-KIR, QR Labels & Usulan Penghapusan
    Route::get('asset-units', [AssetUnitController::class, 'index'])->name('asset_units.index');
    Route::get('asset-units/disposals', [AssetUnitController::class, 'disposals'])->name('asset_units.disposals');
    Route::get('qr-labels/f4-pdf', [AssetUnitController::class, 'labelsF4Pdf'])->name('asset_units.labels-f4');
    Route::get('asset-units/{assetUnit}', [AssetUnitController::class, 'show'])->name('asset_units.show');
    Route::post('asset-units/{assetUnit}/condition', [AssetUnitController::class, 'updateCondition'])->name('asset_units.update-condition');
    Route::get('asset-units/{assetUnit}/label-thermal', [AssetUnitController::class, 'labelThermal'])->name('asset_units.label-thermal');

    // Saldo Awal Aset Lama (2012-2025)
    Route::get('opening-balances', [OpeningBalanceController::class, 'index'])->name('opening_balances.index');
    Route::post('opening-balances', [OpeningBalanceController::class, 'store'])->name('opening_balances.store');
    Route::get('opening-balances/template', [OpeningBalanceController::class, 'downloadTemplate'])->name('opening_balances.template');
    Route::post('opening-balances/import', [OpeningBalanceController::class, 'importExcel'])->name('opening_balances.import');

    // Pengadaan (Barang Masuk) & Barang Keluar (ATK/Bahan Praktik)
    Route::resource('procurements', ProcurementController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('item_exits', ItemExitController::class)->only(['index', 'create', 'store']);

    // Mutasi Aset (BAST)
    Route::get('asset-mutations', [AssetMutationController::class, 'index'])->name('asset_mutations.index');
    Route::get('asset-mutations/create', [AssetMutationController::class, 'create'])->name('asset_mutations.create');
    Route::post('asset-mutations', [AssetMutationController::class, 'store'])->name('asset_mutations.store');
    Route::get('asset-mutations/{assetMutation}/bast', [AssetMutationController::class, 'bastPdf'])->name('asset_mutations.bast');

    // Peminjaman & Pengembalian Alat
    Route::get('asset-loans', [AssetLoanController::class, 'index'])->name('asset_loans.index');
    Route::get('asset-loans/create', [AssetLoanController::class, 'create'])->name('asset_loans.create');
    Route::post('asset-loans', [AssetLoanController::class, 'store'])->name('asset_loans.store');
    Route::post('asset-loans/{assetLoan}/return', [AssetLoanController::class, 'returnLoan'])->name('asset_loans.return');
    Route::get('asset-loans/{assetLoan}/receipt', [AssetLoanController::class, 'receiptPdf'])->name('asset_loans.receipt');

    // Generator KIR F4
    Route::get('kir', [KirController::class, 'index'])->name('kir.index');
    Route::get('kir/print-all', [KirController::class, 'printAll'])->name('kir.print-all');
    Route::get('kir/room/{location}', [KirController::class, 'printRoom'])->name('kir.print-room');

    // Laporan & Ekspor
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/archive-semester', [ReportController::class, 'downloadSemesterArchive'])->name('reports.archive.semester');
});

// Admin Only Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('funding_sources', FundingSourceController::class);

    // Manajemen Akun Petugas
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::resource('users', UserController::class)->except(['show']);

    // Pengaturan Sekolah & Kop Surat KIR
    Route::get('settings/school', [SchoolSettingController::class, 'edit'])->name('settings.school.edit');
    Route::put('settings/school', [SchoolSettingController::class, 'update'])->name('settings.school.update');

    // Galeri Dokumentasi Terstruktur & Audit Log
    Route::get('gallery', [MediaGalleryController::class, 'index'])->name('gallery.index');
    Route::get('gallery/download-zip', [MediaGalleryController::class, 'downloadZip'])->name('gallery.download-zip');
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');

    // Full Backup ZIP & DB Dump
    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::get('/backup/download', [BackupController::class, 'download'])->name('backup.download');
    Route::get('/backup/download-db', [BackupController::class, 'downloadDatabase'])->name('backup.download-db');
});

require __DIR__.'/auth.php';
