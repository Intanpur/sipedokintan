<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\EnsureUserIsActive;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MediaController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DataPetugasController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\FolderDokumentasiController as AdminFolderDokumentasiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\PermissionController;

use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\KegiatanController as PetugasKegiatanController;
use App\Http\Controllers\Petugas\FolderDokumentasiController as PetugasFolderDokumentasiController;
use App\Http\Controllers\Petugas\DokumentasiController;

use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\SeleksiController;
use App\Http\Controllers\Pimpinan\KurasiController;

use App\Http\Controllers\Editor\DashboardController as EditorDashboardController;
use App\Http\Controllers\Editor\EditingController;

/*
|--------------------------------------------------------------------------
| Otorisasi
|--------------------------------------------------------------------------
| role:<peran>        -> peran Spatie (admin, petugas, pimpinan, editor)
| permission:<izin>   -> izin Spatie (lihat RolePermissionSeeder)
| Kepemilikan data    -> Policy (App\Policies) dipanggil dari controller
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| KURASI PIMPINAN (AKSES PUBLIK LEWAT TOKEN, BUKAN LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/kurasi-wa/{token}', [KurasiController::class, 'show'])
        ->name('pimpinan.kurasi.wa');

    Route::get('/kurasi-wa/{token}/file/{id}', [MediaController::class, 'kurasi'])
        ->name('pimpinan.kurasi.wa.file');
});

Route::middleware('throttle:20,1')->group(function () {
    Route::post('/kurasi-wa/{token}/submit', [KurasiController::class, 'submit'])
        ->name('pimpinan.kurasi.submit');

    Route::delete('/kurasi-wa/{token}/file/{id}', [KurasiController::class, 'destroyFile'])
        ->name('pimpinan.kurasi.wa.destroyFile');
});

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:login')
    ->name('login.post');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| PENGGUNA TERAUTENTIKASI & AKTIF
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {

    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Satu-satunya jalur penyajian berkas (akses dicek per berkas di MediaAccess).
    Route::get('/media/file/{id}', [MediaController::class, 'show'])
        ->name('media.file');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->middleware('role:admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::middleware('permission:users.manage')->group(function () {
                Route::patch('/users/{id}/aktifkan', [UserController::class, 'aktifkan'])
                    ->name('users.aktifkan');

                Route::patch('/users/{id}/nonaktifkan', [UserController::class, 'nonaktifkan'])
                    ->name('users.nonaktifkan');

                Route::delete('/users/{id}', [UserController::class, 'destroy'])
                    ->name('users.destroy');

                Route::resource('datapetugas', DataPetugasController::class);

                Route::get('/hakakses', [DataPetugasController::class, 'hakAkses'])
                    ->name('hakakses');

                Route::put('/hakakses/{id}', [DataPetugasController::class, 'updateRole'])
                    ->name('hakakses.update');

                Route::get('/permissions', [PermissionController::class, 'index'])
                    ->name('permissions.index');

                Route::put('/permissions', [PermissionController::class, 'update'])
                    ->name('permissions.update');
            });

            Route::get('/folder/{id}/download-zip', [AdminFolderDokumentasiController::class, 'downloadZip'])
                ->middleware('permission:zip.download')
                ->name('folder.downloadZip');

            Route::get('/file/{id}/preview', [MediaController::class, 'show'])
                ->name('folder.preview');

            Route::get('/file/{id}/download', [MediaController::class, 'download'])
                ->name('folder.download');

            Route::resource('kegiatan', AdminKegiatanController::class)
                ->only(['index', 'show'])
                ->middleware('permission:kegiatan.view');

            Route::resource('folder', AdminFolderDokumentasiController::class)
                ->only(['index', 'store', 'show'])
                ->middleware('permission:folder.view');

            Route::get('/activity-logs', [ActivityLogController::class, 'index'])
                ->middleware('permission:activity-log.view')
                ->name('activity-logs.index');
        });

    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */
    Route::prefix('petugas')
        ->middleware('role:petugas')
        ->name('petugas.')
        ->group(function () {

            Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('kegiatan', PetugasKegiatanController::class)
                ->except(['edit'])
                ->middlewareFor(['index', 'show'], 'permission:kegiatan.view')
                ->middlewareFor(['create', 'store'], 'permission:kegiatan.create')
                ->middlewareFor(['update'], 'permission:kegiatan.update')
                ->middlewareFor(['destroy'], 'permission:kegiatan.delete');

            Route::get('/folder', [PetugasFolderDokumentasiController::class, 'index'])
                ->middleware('permission:folder.view')
                ->name('folder.index');

            Route::get('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'show'])
                ->middleware('permission:folder.view')
                ->name('folder.show');

            Route::post('/folder/{folder}/upload', [DokumentasiController::class, 'store'])
                ->middleware('permission:dokumentasi.upload')
                ->name('folder.upload');

            Route::post('/folder/{folder}/kirim-pimpinan', [PetugasFolderDokumentasiController::class, 'kirimPimpinan'])
                ->middleware('permission:dokumentasi.share')
                ->name('folder.kirimPimpinan');

            Route::put('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'update'])
                ->middleware('permission:folder.update')
                ->name('folder.update');

            Route::delete('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'destroy'])
                ->middleware('permission:folder.delete')
                ->name('folder.destroy');

            Route::get('/file/{dokumentasi}/preview', [PetugasFolderDokumentasiController::class, 'preview'])
                ->middleware('permission:dokumentasi.view')
                ->name('folder.preview');

            Route::get('/file/{dokumentasi}/download', [PetugasFolderDokumentasiController::class, 'download'])
                ->middleware('permission:dokumentasi.view')
                ->name('folder.download');

            Route::put('/file/{dokumentasi}/rename', [PetugasFolderDokumentasiController::class, 'renameFile'])
                ->middleware('permission:dokumentasi.rename')
                ->name('folder.renameFile');

            Route::delete('/file/{dokumentasi}', [PetugasFolderDokumentasiController::class, 'destroyFile'])
                ->middleware('permission:dokumentasi.delete')
                ->name('folder.destroyFile');

            Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])
                ->middleware('permission:dokumentasi.delete')
                ->name('dokumentasi.destroy');

            Route::put('/dokumentasi/{id}', [DokumentasiController::class, 'update'])
                ->middleware('permission:dokumentasi.rename')
                ->name('dokumentasi.update');

            Route::post('/dokumentasi/{id}/share', [DokumentasiController::class, 'share'])
                ->middleware('permission:dokumentasi.share')
                ->name('dokumentasi.share');

            Route::post('/dokumentasi/{id}/share-pimpinan', [DokumentasiController::class, 'shareSingleFileToPimpinan'])
                ->middleware('permission:dokumentasi.share')
                ->name('dokumentasi.share-pimpinan');
        });

    /*
    |--------------------------------------------------------------------------
    | PIMPINAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('pimpinan')
        ->middleware('role:pimpinan')
        ->name('pimpinan.')
        ->group(function () {

            Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/kegiatan', [PimpinanDashboardController::class, 'kegiatan'])
                ->middleware('permission:kegiatan.view')
                ->name('kegiatan');

            Route::get('/dokumentasi', [PimpinanDashboardController::class, 'dokumentasi'])
                ->middleware('permission:seleksi.view')
                ->name('dokumentasi');

            Route::delete('/kegiatan/{id}', [PimpinanDashboardController::class, 'destroy'])
                ->middleware('permission:kegiatan.delete')
                ->name('kegiatan.destroy');

            Route::delete('/folder/{id}', [PimpinanDashboardController::class, 'destroyFolder'])
                ->middleware('permission:folder.delete')
                ->name('folder.destroy');

            Route::get('/dokumentasi/{id}', [SeleksiController::class, 'show'])
                ->middleware('permission:seleksi.view')
                ->name('dokumentasi.show');

            Route::get('/kurasi', [SeleksiController::class, 'index'])
                ->middleware('permission:seleksi.view')
                ->name('kurasi.index');

            Route::get('/seleksi', [SeleksiController::class, 'index'])
                ->middleware('permission:seleksi.view')
                ->name('seleksi.index');

            Route::get('/seleksi/{id}', [SeleksiController::class, 'show'])
                ->middleware('permission:seleksi.view')
                ->name('seleksi.show');

            Route::post('/seleksi/pilih/{id}', [SeleksiController::class, 'pilih'])
                ->middleware('permission:seleksi.decide')
                ->name('seleksi.pilih');

            Route::post('/seleksi/tolak/{id}', [SeleksiController::class, 'tolak'])
                ->middleware('permission:seleksi.decide')
                ->name('seleksi.tolak');

            Route::post('/seleksi/kirim-editor/{id}', [SeleksiController::class, 'kirimEditor'])
                ->middleware('permission:seleksi.decide')
                ->name('seleksi.kirimEditor');

            Route::get('/laporan', [PimpinanDashboardController::class, 'laporan'])
                ->middleware('permission:laporan.view')
                ->name('laporan');
        });

    /*
    |--------------------------------------------------------------------------
    | EDITOR
    |--------------------------------------------------------------------------
    */
    Route::prefix('editor')
        ->middleware('role:editor')
        ->name('editor.')
        ->group(function () {

            Route::get('/dashboard', [EditorDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/tugas', [EditingController::class, 'index'])
                ->middleware('permission:editing.view')
                ->name('tugas.index');

            Route::get('/proses-editing', [EditingController::class, 'index'])
                ->middleware('permission:editing.view')
                ->name('prosesEditing');

            Route::get('/download-zip/{folderId}', [EditorDashboardController::class, 'downloadZip'])
                ->middleware('permission:zip.download')
                ->name('downloadZip');

            Route::post('/upload-final/{dokumentasiId}', [EditingController::class, 'upload'])
                ->middleware('permission:editing.process')
                ->name('uploadFinal');

            Route::get('/editing', [EditingController::class, 'index'])
                ->middleware('permission:editing.view')
                ->name('editing.index');

            Route::get('/editing/{id}', [EditingController::class, 'show'])
                ->middleware('permission:editing.view')
                ->name('editing.show');

            Route::get('/editing/{id}/download', [EditingController::class, 'download'])
                ->middleware('permission:editing.process')
                ->name('editing.download');

            Route::put('/editing/{id}/selesai', [EditingController::class, 'selesai'])
                ->middleware('permission:editing.process')
                ->name('editing.selesai');
        });
});
