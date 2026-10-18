
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

use App\Http\Middleware\EnsureUserIsActive;

/*
|--------------------------------------------------------------------------
| LOGIN & AUTH CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DataPetugasController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\FolderDokumentasiController as AdminFolderDokumentasiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ActivityLogController;

/*
|--------------------------------------------------------------------------
| PETUGAS CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\KegiatanController as PetugasKegiatanController;
use App\Http\Controllers\Petugas\FolderDokumentasiController as PetugasFolderDokumentasiController;
use App\Http\Controllers\Petugas\DokumentasiController;

/*
|--------------------------------------------------------------------------
| PIMPINAN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\SeleksiController;
use App\Http\Controllers\Pimpinan\KurasiController;

/*
|--------------------------------------------------------------------------
| EDITOR CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Editor\DashboardController as EditorDashboardController;
use App\Http\Controllers\Editor\EditingController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| MEDIA STREAM ROUTE (MULTI-PATH CHECK)
|--------------------------------------------------------------------------
*/
Route::get('/media/file/{id}', function ($id) {
    $file = \App\Models\Dokumentasi::findOrFail($id);

    $rawPath = $file->path_file ?? $file->path ?? '';

    $cleanPath = ltrim(
        preg_replace('#^public/#', '', $rawPath),
        '/'
    );

    if (empty(trim($cleanPath))) {
        abort(404, 'Path file di database kosong.');
    }

    // 1. Storage disk public
    if (
        Storage::disk('public')->exists($cleanPath) &&
        !is_dir(Storage::disk('public')->path($cleanPath))
    ) {
        return response()->file(
            Storage::disk('public')->path($cleanPath)
        );
    }

    // 2. Storage disk local
    foreach ([$rawPath, $cleanPath] as $localPath) {
        if (
            !empty($localPath) &&
            Storage::disk('local')->exists($localPath) &&
            !is_dir(Storage::disk('local')->path($localPath))
        ) {
            return response()->file(
                Storage::disk('local')->path($localPath)
            );
        }
    }

    // 3. Folder public/storage
    $publicPath = public_path('storage/' . $cleanPath);

    if (file_exists($publicPath) && !is_dir($publicPath)) {
        return response()->file($publicPath);
    }

    abort(404, 'File fisik tidak ditemukan di folder storage.');
})->name('media.file');

/*
|--------------------------------------------------------------------------
| KURASI WA PIMPINAN (PUBLIC ACCESS VIA TOKEN)
|--------------------------------------------------------------------------
*/
Route::get('/kurasi-wa/{token}', [KurasiController::class, 'show'])
    ->name('pimpinan.kurasi.wa');

Route::post('/kurasi-wa/{token}/submit', [KurasiController::class, 'submit'])
    ->name('pimpinan.kurasi.submit');

/*
|--------------------------------------------------------------------------
| LOGIN & LOGOUT
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED & ACTIVE USER ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFIL USER & 2FA
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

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

        // Route Aktivasi & Nonaktifkan User
        Route::patch('/users/{id}/aktifkan', [UserController::class, 'aktifkan'])
            ->name('users.aktifkan');

        Route::patch('/users/{id}/nonaktifkan', [UserController::class, 'nonaktifkan'])
            ->name('users.nonaktifkan');

        /*
        |--------------------------------------------------------------------------
        | ROUTE DOWNLOAD ZIP FOLDER
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/folder/{id}/download-zip',
            [AdminFolderDokumentasiController::class, 'downloadZip']
        )->name('folder.downloadZip');

        /*
        |--------------------------------------------------------------------------
        | ROUTE PREVIEW DOKUMENTASI UNTUK ADMIN
        |--------------------------------------------------------------------------
        | Nama route ini digunakan oleh:
        | route('admin.folder.preview', $file->id)
        |
        | File tetap diambil berdasarkan ID dokumentasi.
        | PERUBAHAN: file langsung disajikan (tidak lagi redirect ke media.file),
        | agar gambar/video tampil tanpa bergantung pada route lain.
        */
       Route::get('/file/{id}/preview', function ($id) {
    $file = \App\Models\Dokumentasi::find($id);

    if (!$file) {
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    $rawPath = $file->path_file ?? $file->path ?? '';
    $cleanPath = ltrim(preg_replace('#^(public/|storage/|\/)#i', '', trim($rawPath)), '/');

    if (empty($cleanPath)) {
        return response()->json(['message' => 'Path di database kosong'], 404);
    }

    $physicalPath = null;

    // Cek lokasi fisik berkas di server
    if (Storage::disk('public')->exists($cleanPath)) {
        $physicalPath = Storage::disk('public')->path($cleanPath);
    } elseif (Storage::disk('local')->exists($cleanPath)) {
        $physicalPath = Storage::disk('local')->path($cleanPath);
    } elseif (file_exists(public_path('storage/' . $cleanPath))) {
        $physicalPath = public_path('storage/' . $cleanPath);
    } elseif (file_exists(public_path($cleanPath))) {
        $physicalPath = public_path($cleanPath);
    }

    if (!$physicalPath || !is_file($physicalPath)) {
        return response()->json(['message' => 'File fisik tidak ditemukan: ' . $cleanPath], 404);
    }

    // Bersihkan buffer agar binary gambar tidak korup
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $mimeType = \Illuminate\Support\Facades\File::mimeType($physicalPath) ?: 'application/octet-stream';

    return response()->file($physicalPath, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline',
        'Access-Control-Allow-Origin' => '*',
    ]);
})->name('folder.preview');
        /*
        |--------------------------------------------------------------------------
        | ROUTE DOWNLOAD DOKUMENTASI UNTUK ADMIN
        |--------------------------------------------------------------------------
        | Nama route ini digunakan oleh:
        | route('admin.folder.download', $file->id)
        */
        Route::get('/file/{id}/download', function ($id) {
            $file = \App\Models\Dokumentasi::findOrFail($id);

            $rawPath = $file->path_file ?? $file->path ?? '';

            $cleanPath = ltrim(
                preg_replace('#^public/#', '', $rawPath),
                '/'
            );

            if (empty(trim($cleanPath))) {
                abort(404, 'Path dokumentasi tidak ditemukan.');
            }

            $physicalPath = null;

            // 1. Periksa storage public.
            if (
                Storage::disk('public')->exists($cleanPath) &&
                !is_dir(Storage::disk('public')->path($cleanPath))
            ) {
                $physicalPath = Storage::disk('public')->path($cleanPath);
            }

            // 2. Periksa storage local.
            if (!$physicalPath) {
                foreach ([$rawPath, $cleanPath] as $localPath) {
                    if (
                        !empty($localPath) &&
                        Storage::disk('local')->exists($localPath) &&
                        !is_dir(Storage::disk('local')->path($localPath))
                    ) {
                        $physicalPath = Storage::disk('local')->path($localPath);
                        break;
                    }
                }
            }

            // 3. Periksa public/storage.
            if (!$physicalPath) {
                $candidate = public_path('storage/' . $cleanPath);

                if (file_exists($candidate) && !is_dir($candidate)) {
                    $physicalPath = $candidate;
                }
            }

            if (!$physicalPath || !is_file($physicalPath)) {
                abort(404, 'File fisik dokumentasi tidak ditemukan.');
            }

            $downloadName = $file->nama_file
                ?? $file->nama
                ?? basename($physicalPath);
                while (ob_get_level() > 0) {
    ob_end_clean();
}

return response()->download(
    $physicalPath,
    basename($downloadName)
);

        })->name('folder.download');

        /*
        |--------------------------------------------------------------------------
        | RESOURCE ADMIN
        |--------------------------------------------------------------------------
        */
        Route::resource('datapetugas', DataPetugasController::class);

        Route::resource('kegiatan', AdminKegiatanController::class);

        Route::resource('folder', AdminFolderDokumentasiController::class);

        Route::resource('users', UserController::class);

        /*
        |--------------------------------------------------------------------------
        | HAK AKSES
        |--------------------------------------------------------------------------
        */
        Route::get('/hakakses', [DataPetugasController::class, 'hakAkses'])
            ->name('hakakses');

        Route::put('/hakakses/{id}', [DataPetugasController::class, 'updateRole'])
            ->name('hakakses.update');

        /*
        |--------------------------------------------------------------------------
        | LOG AKTIVITAS ADMIN
        |--------------------------------------------------------------------------
        */
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');
    });

    /*
    |--------------------------------------------------------------------------
    | PETUGAS
    |--------------------------------------------------------------------------
    */
    Route::prefix('petugas')
        ->middleware(['auth', 'role:petugas'])
        ->name('petugas.')
        ->group(function () {

            Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('kegiatan', PetugasKegiatanController::class);

            Route::get('/folder', [PetugasFolderDokumentasiController::class, 'index'])
                ->name('folder.index');

            Route::get('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'show'])
                ->name('folder.show');

            Route::post('/folder/{folder}/upload', [DokumentasiController::class, 'store'])
                ->name('folder.upload');

            Route::post('/folder/{folder}/kirim-pimpinan', [PetugasFolderDokumentasiController::class, 'kirimPimpinan'])
                ->name('folder.kirimPimpinan');

            Route::put('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'update'])
                ->name('folder.update');

            Route::delete('/folder/{folder}', [PetugasFolderDokumentasiController::class, 'destroy'])
                ->name('folder.destroy');

            Route::get('/file/{dokumentasi}/preview', [PetugasFolderDokumentasiController::class, 'preview'])
                ->name('folder.preview');

            Route::get('/file/{dokumentasi}/download', [PetugasFolderDokumentasiController::class, 'download'])
                ->name('folder.download');

            Route::put('/file/{dokumentasi}/rename', [PetugasFolderDokumentasiController::class, 'renameFile'])
                ->name('folder.renameFile');

            Route::delete('/file/{dokumentasi}', [PetugasFolderDokumentasiController::class, 'destroyFile'])
                ->name('folder.destroyFile');

            Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])
                ->name('dokumentasi.destroy');

            Route::put('/dokumentasi/{id}', [DokumentasiController::class, 'update'])
                ->name('dokumentasi.update');

            Route::post('/dokumentasi/{id}/share', [DokumentasiController::class, 'share'])
                ->name('dokumentasi.share');

            Route::post('/dokumentasi/{id}/share-pimpinan', [DokumentasiController::class, 'shareSingleFileToPimpinan'])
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

            // Dashboard & Monitoring
            Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/kegiatan', [PimpinanDashboardController::class, 'kegiatan'])
                ->name('kegiatan');

            Route::get('/dokumentasi', [PimpinanDashboardController::class, 'dokumentasi'])
                ->name('dokumentasi');

            // Hapus Kegiatan
            Route::delete('/kegiatan/{id}', [PimpinanDashboardController::class, 'destroy'])
                ->name('kegiatan.destroy');

            // Hapus Folder
            Route::delete('/folder/{id}', [PimpinanDashboardController::class, 'destroyFolder'])
                ->name('folder.destroy');

            // Detail Dokumentasi
            Route::get('/dokumentasi/{id}', [SeleksiController::class, 'show'])
                ->name('dokumentasi.show');

            // Kurasi / Seleksi Foto/Video
            Route::get('/kurasi', [SeleksiController::class, 'index'])
                ->name('kurasi.index');

            Route::delete('/kurasi/{token}/file/{id}', [KurasiController::class, 'destroyFile'])
                ->name('kurasi.destroyFile');

            Route::get('/seleksi', [SeleksiController::class, 'index'])
                ->name('seleksi.index');

            Route::get('/seleksi/{id}', [SeleksiController::class, 'show'])
                ->name('seleksi.show');

            Route::post('/seleksi/pilih/{id}', [SeleksiController::class, 'pilih'])
                ->name('seleksi.pilih');

            Route::post('/seleksi/tolak/{id}', [SeleksiController::class, 'tolak'])
                ->name('seleksi.tolak');

            Route::post('/seleksi/kirim-editor/{id}', [SeleksiController::class, 'kirimEditor'])
                ->name('seleksi.kirimEditor');

            // Laporan/Statistik
            Route::get('/laporan', [PimpinanDashboardController::class, 'laporan'])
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

            // Tugas / Proses Editing
            Route::get('/tugas', [EditingController::class, 'index'])
                ->name('tugas.index');

            Route::get('/proses-editing', [EditingController::class, 'index'])
                ->name('prosesEditing');

            Route::get('/download-zip/{folderId}', [EditorDashboardController::class, 'downloadZip'])
                ->name('downloadZip');

            Route::post('/upload-final/{dokumentasiId}', [EditingController::class, 'upload'])
                ->name('uploadFinal');

            Route::get('/editing/{id}/download', [EditingController::class, 'download'])
                ->name('editing.download');

            Route::resource('editing', EditingController::class);

            Route::put('/editing/{id}/selesai', [EditingController::class, 'selesai'])
                ->name('editing.selesai');
        });
});

/*
|--------------------------------------------------------------------------
| TEST SESSION
|--------------------------------------------------------------------------
*/
Route::get('/test-session', function (Request $request) {
    $request->session()->put('test', 'berhasil');

    return [
        'session_id' => $request->session()->getId(),
        'session_test' => $request->session()->get('test'),
    ];
});
