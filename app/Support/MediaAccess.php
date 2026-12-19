<?php

namespace App\Support;

use App\Models\DisposisiPimpinan;
use App\Models\Dokumentasi;
use App\Models\User;

/**
 * Pusat aturan akses berkas dokumentasi.
 *
 * Semua endpoint yang menyajikan berkas (preview, unduh, tampilan di view)
 * harus memakai class ini, agar:
 *  - hanya pengguna yang berhak yang bisa membuka berkas, dan
 *  - path fisik tidak pernah keluar dari folder storage yang diizinkan.
 */
class MediaAccess
{
    /** Status berkas yang boleh dilihat dan diproses oleh Editor. */
    public const EDITOR_STATUSES = ['dipilih', 'editing', 'selesai'];

    /**
     * Mengembalikan path fisik berkas, atau null jika tidak ditemukan
     * atau path mencoba keluar dari folder storage.
     */
    public static function physicalPath(?string $storedPath): ?string
    {
        $relative = ltrim(
            preg_replace('#^(public/|storage/)#i', '', trim((string) $storedPath)),
            '/'
        );

        if ($relative === '' || str_contains($relative, "\0") || str_contains($relative, '..')) {
            return null;
        }

        $relative = str_replace('/', DIRECTORY_SEPARATOR, $relative);

        foreach ([storage_path('app/public'), storage_path('app/private')] as $base) {
            $root = realpath($base);
            $real = realpath($base . DIRECTORY_SEPARATOR . $relative);

            if (
                $root !== false &&
                $real !== false &&
                is_file($real) &&
                str_starts_with($real, $root . DIRECTORY_SEPARATOR)
            ) {
                return $real;
            }
        }

        return null;
    }

    /**
     * Simpan berkas upload baru di disk PRIVAT (storage/app/private).
     * Berkas lama di storage/app/public tetap terbaca oleh physicalPath().
     */
    public static function storeUpload(\Illuminate\Http\UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'local');
    }

    public static function exists(?string $storedPath): bool
    {
        return self::physicalPath($storedPath) !== null;
    }

    public static function fileSize(?string $storedPath): ?int
    {
        $physical = self::physicalPath($storedPath);

        return $physical === null ? null : filesize($physical);
    }

    /** Hapus berkas fisik jika ada (diam jika tidak ada). */
    public static function deleteFile(?string $storedPath): void
    {
        $physical = self::physicalPath($storedPath);

        if ($physical !== null) {
            @unlink($physical);
        }
    }

    /**
     * Aturan siapa boleh melihat berkas:
     *  - admin & petugas: seluruh berkas (tim petugas berbagi folder);
     *  - pimpinan: berkas dari kegiatan yang ditujukan kepadanya,
     *    atau folder yang didisposisikan kepadanya;
     *  - editor: hanya berkas yang sudah diseleksi (dipilih/editing/selesai).
     */
    public static function canView(User $user, Dokumentasi $dokumentasi): bool
    {
        if ($user->can('media.view-any')) {
            return true;
        }

        if ($user->can('media.view-assigned')) {
            $pimpinanKegiatan = (int) ($dokumentasi->folder?->kegiatan?->pimpinan_id ?? 0);

            if ($pimpinanKegiatan === (int) $user->id) {
                return true;
            }

            return DisposisiPimpinan::where('folder_id', $dokumentasi->folder_id)
                ->where('pimpinan_id', $user->id)
                ->exists();
        }

        if ($user->can('media.view-selected')) {
            return in_array($dokumentasi->status, self::EDITOR_STATUSES, true);
        }

        return false;
    }
}
