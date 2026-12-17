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
use App\Http\Controllers\StockOpnameController;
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

    // Operational Write Routes (Admin & Operator only — blocked 403 for Viewer / Kepala Sekolah)
    // Placed BEFORE wildcard {item}/{procurement}/{stockOpname} routes so /create triggers 403 for Viewer instead of 404.
    Route::middleware('operator')->group(function () {
        Route::get('items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('items', [ItemController::class, 'store'])->name('items.store');
        Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::match(['put', 'patch'], 'items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        Route::post('asset-units/{assetUnit}/condition', [AssetUnitController::class, 'updateCondition'])->name('asset_units.update-condition');

        Route::get('opening-balances', [OpeningBalanceController::class, 'index'])->name('opening_balances.index');
        Route::post('opening-balances', [OpeningBalanceController::class, 'store'])->name('opening_balances.store');
        Route::get('opening-balances/template', [OpeningBalanceController::class, 'downloadTemplate'])->name('opening_balances.template');
        Route::post('opening-balances/import', [OpeningBalanceController::class, 'importExcel'])->name('opening_balances.import');

        Route::get('procurements/create', [ProcurementController::class, 'create'])->name('procurements.create');
        Route::post('procurements', [ProcurementController::class, 'store'])->name('procurements.store');

        Route::get('item_exits/create', [ItemExitController::class, 'create'])->name('item_exits.create');
        Route::post('item_exits', [ItemExitController::class, 'store'])->name('item_exits.store');

        Route::get('asset-mutations/create', [AssetMutationController::class, 'create'])->name('asset_mutations.create');
        Route::post('asset-mutations', [AssetMutationController::class, 'store'])->name('asset_mutations.store');

        Route::get('asset-loans/create', [AssetLoanController::class, 'create'])->name('asset_loans.create');
        Route::post('asset-loans', [AssetLoanController::class, 'store'])->name('asset_loans.store');
        Route::post('asset-loans/{assetLoan}/return', [AssetLoanController::class, 'returnLoan'])->name('asset_loans.return');

        Route::post('stock-opnames', [StockOpnameController::class, 'store'])->name('stock_opnames.store');
        Route::put('stock-opnames/{stockOpname}', [StockOpnameController::class, 'update'])->name('stock_opnames.update');

        Route::post('/reports/archive-semester/queue', [ReportController::class, 'queueSemesterArchive'])->name('reports.archive.queue');
    });

    // Read-Only / View Routes (Admin, Operator & Viewer)
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::get('items/{item}/print-label', [ItemController::class, 'printLabel'])->name('items.print-label');
    Route::get('items/{item}', [ItemController::class, 'show'])->name('items.show');

    Route::get('api/asset-units/search', [AssetUnitController::class, 'searchJson'])->name('api.asset_units.search');
    Route::get('asset-units', [AssetUnitController::class, 'index'])->name('asset_units.index');
    Route::get('asset-units/disposals', [AssetUnitController::class, 'disposals'])->name('asset_units.disposals');
    Route::get('qr-labels/f4-pdf', [AssetUnitController::class, 'labelsF4Pdf'])->name('asset_units.labels-f4');
    Route::get('asset-units/{assetUnit}', [AssetUnitController::class, 'show'])->name('asset_units.show');
    Route::get('asset-units/{assetUnit}/label-thermal', [AssetUnitController::class, 'labelThermal'])->name('asset_units.label-thermal');

    Route::get('procurements', [ProcurementController::class, 'index'])->name('procurements.index');
    Route::get('procurements/{procurement}', [ProcurementController::class, 'show'])->name('procurements.show');

    Route::get('item_exits', [ItemExitController::class, 'index'])->name('item_exits.index');

    Route::get('asset-mutations', [AssetMutationController::class, 'index'])->name('asset_mutations.index');
    Route::get('asset-mutations/{assetMutation}/bast', [AssetMutationController::class, 'bastPdf'])->name('asset_mutations.bast');

    Route::get('asset-loans', [AssetLoanController::class, 'index'])->name('asset_loans.index');
    Route::get('asset-loans/{assetLoan}/receipt', [AssetLoanController::class, 'receiptPdf'])->name('asset_loans.receipt');

    Route::get('stock-opnames', [StockOpnameController::class, 'index'])->name('stock_opnames.index');
    Route::get('stock-opnames/{stockOpname}/berita-acara', [StockOpnameController::class, 'beritaAcaraPdf'])->name('stock_opnames.berita-acara');
    Route::get('stock-opnames/{stockOpname}', [StockOpnameController::class, 'show'])->name('stock_opnames.show');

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
