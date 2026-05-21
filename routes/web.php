<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Archive\LetterArchivesController;
use App\Http\Controllers\Dasawisma\AnggotaKeluargaController;
use App\Http\Controllers\Dasawisma\PendudukController;
use App\Http\Controllers\Dasawisma\KeluargaController;
use App\Http\Controllers\Dasawisma\DasawismaKeluargaController;
use App\Http\Controllers\Dasawisma\KelompokDasawismaController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\LoadDataController;




Route::get('/', [LoginController::class, 'showLoginForm'])->name('show-login-form');
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/rbac', [RolePermissionController::class, 'index'])->name('rbac.index');
        Route::post('/rbac/{role}', [RolePermissionController::class, 'update'])->name('rbac.update');
        Route::post('/rbac/permissions', [RolePermissionController::class, 'storePermission'])->name('rbac.permissions.store');

        Route::get('/rbac/users', [UserRoleController::class, 'index'])->name('rbac.users');
        Route::post('/rbac/users/{user}', [UserRoleController::class, 'update'])->name('rbac.users.update');
    });

    // Route::post('/switch-role', function () {
    //     $role = request('role');
    //     if (auth()->user()->hasRole($role)) {
    //         session(['active_role' => $role]);
    //     }
    //     return redirect()->back();web
    // })->name('switch.role');
});

Route::middleware(['auth'])->group(function () {
    //Route::middleware('role:admin')->group(function () {
    // Letter Archive Routes
    Route::prefix('letter-archive')->name('letter-archive.')->group(function () {
        Route::get('index/{config_year}', [LetterArchivesController::class, 'index'])->name('index');
        Route::get('/data-index/{config_year}', [LetterArchivesController::class, 'dataIndex'])->name('data-index');
        Route::get('/create', [LetterArchivesController::class, 'create'])->name('create');
        Route::post('/store/{config_year}', [LetterArchivesController::class, 'store'])->name('store');
        Route::get('show/{id}', [LetterArchivesController::class, 'show'])->name('show');
        Route::get('edit/{id}', [LetterArchivesController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [LetterArchivesController::class, 'update'])->name('update');
        Route::delete('/{id}', [LetterArchivesController::class, 'destroy'])->name('destroy');
    });

    // Penduduk Routes
    Route::prefix('penduduk')->name('penduduk.')->group(function () {
        Route::get('index', [PendudukController::class, 'index'])->name('index');
        Route::get('/data-index', [PendudukController::class, 'dataIndex'])->name('data-index');
        Route::get('/create', [PendudukController::class, 'create'])->name('create');
        Route::post('/store', [PendudukController::class, 'store'])->name('store');
        Route::get('show/{nik}', [PendudukController::class, 'show'])->name('show');
        Route::get('edit/{nik}', [PendudukController::class, 'edit'])->name('edit');
        Route::put('update/{nik}', [PendudukController::class, 'update'])->name('update');
        Route::delete('destroy/{nik}', [PendudukController::class, 'destroy'])->name('destroy');
        Route::get('/print/{nik}', [PendudukController::class, 'printPDF'])->name('print');
    });

    // Keluarga Routes
    Route::prefix('keluarga')->name('keluarga.')->group(function () {
        Route::get('index', [KeluargaController::class, 'index'])->name('index');
        Route::get('/data-index', [KeluargaController::class, 'dataIndex'])->name('data-index');
        Route::get('/create', [KeluargaController::class, 'create'])->name('create');
        Route::post('/store', [KeluargaController::class, 'store'])->name('store');
        Route::get('show/{no_kk}', [KeluargaController::class, 'show'])->name('show');
        Route::get('edit/{no_kk}', [KeluargaController::class, 'edit'])->name('edit');
        Route::put('update/{no_kk}', [KeluargaController::class, 'update'])->name('update');
        Route::delete('destroy/{no_kk}', [KeluargaController::class, 'destroy'])->name('destroy');
    });

    // Anggota Keluarga Routes
    Route::prefix('anggota-keluarga')->name('anggota-keluarga.')->group(function () {
        Route::get('index/{id_keluarga}', [AnggotaKeluargaController::class, 'index'])->name('index');
        Route::get('/data-index/{no_kk}', [AnggotaKeluargaController::class, 'dataIndex'])->name('data-index');
        Route::get('/create/{id_keluarga}', [AnggotaKeluargaController::class, 'create'])->name('create');
        Route::post('/store/{no_kk}', [AnggotaKeluargaController::class, 'store'])->name('store');
        Route::get('show/{id}', [AnggotaKeluargaController::class, 'show'])->name('show');
        Route::get('edit/{id}', [AnggotaKeluargaController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [AnggotaKeluargaController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [AnggotaKeluargaController::class, 'destroy'])->name('destroy');
    });

    // Dasawisma Keluarga Routes
    Route::prefix('dasawisma-keluarga')->name('dasawisma-keluarga.')->group(function () {
        Route::get('index', [DasawismaKeluargaController::class, 'index'])->name('index');
        Route::get('/data-index', [DasawismaKeluargaController::class, 'dataIndex'])->name('data-index');
        Route::get('/create', [DasawismaKeluargaController::class, 'create'])->name('create');
        Route::post('/store/{no_kk}', [DasawismaKeluargaController::class, 'store'])->name('store');
        Route::get('show/{no_kk}', [DasawismaKeluargaController::class, 'show'])->name('show');
        Route::get('edit/{no_kk}', [DasawismaKeluargaController::class, 'edit'])->name('edit');
        Route::put('update/{no_kk}', [DasawismaKeluargaController::class, 'update'])->name('update');
        Route::get('destroy/{no_kk}', [DasawismaKeluargaController::class, 'destroy'])->name('destroy');
    });

    // Load Data Warga
    Route::prefix('load-data')->name('load-data.')->group(function () {
        Route::get('warga', [LoadDataController::class, 'warga'])->name('warga');
        Route::get('kelompok-dasawisma', [LoadDataController::class, 'kelompokDasawisma'])->name('kelompok-dasawisma');
        Route::get('kepala-keluarga', [LoadDataController::class, 'kepalaKeluarga'])->name('kepala-keluarga');
    });

    // Lampiran Routes
    Route::prefix('lampiran')->name('lampiran.')->group(function () {
        Route::get('index-catatan-keluarga', [LampiranController::class, 'indexCatatanKeluarga'])->name('index-catatan-keluarga');
        Route::get('data-index-catatan-keluarga', [LampiranController::class, 'dataIndexCatatanKeluarga'])->name('data-index-catatan-keluarga');
        Route::get('index-catatan-data-kegiatan-warga', [LampiranController::class, 'indexCatatanDataKegiatanWarga'])->name('index-catatan-data-kegiatan-warga');
        Route::get('data-index-catatan-data-kegiatan-warga', [LampiranController::class, 'dataIndexCatatanDataKegiatanWarga'])->name('data-index-catatan-data-kegiatan-warga');
        Route::get('index-catatan-kelahiran-kematian', [LampiranController::class, 'indexCatatanKelahiranKematian'])->name('index-catatan-kelahiran-kematian');
        Route::get('data-index-catatan-kelahiran-kematian', [LampiranController::class, 'dataIndexCatatanKelahiranKematian'])->name('data-index-catatan-kelahiran-kematian');
        Route::get('index-catatan-kelahiran-kematian-bulan-tahun/{id_group_dasawisma}', [LampiranController::class, 'indexCatatanKelahiranKematianBulanTahun'])->name('index-catatan-kelahiran-kematian-bulan-tahun');

        Route::get('export-catatan-keluarga/{no_kk}', [LampiranController::class, 'exportCatatanKeluarga'])->name('export-catatan-keluarga');
        Route::get('export-catatan-catatan-data-kegiatan-warga/{id_group_dasawisma}', [LampiranController::class, 'exportCatatanDataKegiatanWarga'])->name('export-catatan-catatan-data-kegiatan-warga');
        Route::get('export-catatan-kelahiran-kematian/{id_group_dasawisma}/{tahun}/{bulan}', [LampiranController::class, 'exportCatatanKelahiranKematian'])->name('export-catatan-kelahiran-kematian');

        Route::get('export-kegiatan-warga', [LampiranController::class, 'exportKegiatanWarga'])->name('export-kegiatan-warga');
        Route::get('export-rekapitulasi-data-18a', [LampiranController::class, 'exportRekapitulasiData18a'])->name('export-rekapitulasi-data-18a');
        Route::get('export-rekapitulasi-data-18b', [LampiranController::class, 'exportRekapitulasiData18b'])->name('export-rekapitulasi-data-18b');
        Route::get('export-rekapitulasi-data-19', [LampiranController::class, 'exportRekapitulasiData19'])->name('export-rekapitulasi-data-19');
    });

    // Dasawisma Keluarga Routes
    Route::prefix('kelompok-dasawisma')->name('kelompok-dasawisma.')->group(function () {
        Route::get('index', [KelompokDasawismaController::class, 'index'])->name('index');
        Route::get('/data-index', [KelompokDasawismaController::class, 'dataIndex'])->name('data-index');
        Route::get('/create', [KelompokDasawismaController::class, 'create'])->name('create');
        Route::post('/store', [KelompokDasawismaController::class, 'store'])->name('store');
        Route::get('show/{id}', [KelompokDasawismaController::class, 'show'])->name('show');
        Route::get('edit/{id}', [KelompokDasawismaController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [KelompokDasawismaController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [KelompokDasawismaController::class, 'destroy'])->name('destroy');
    });
});
