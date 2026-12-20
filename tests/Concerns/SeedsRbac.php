<?php

namespace Tests\Concerns;

use App\Models\Dokumentasi;
use App\Models\FolderDokumentasi;
use App\Models\Kegiatan;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\PermissionRegistrar;

/**
 * Bantuan untuk test yang butuh peran & permission Spatie.
 * Pemakai trait wajib memakai RefreshDatabase.
 */
trait SeedsRbac
{
    protected function seedRbac(): void
    {
        $this->seed(RolePermissionSeeder::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /** Pengguna aktif dengan peran tertentu (null = tanpa peran). */
    protected function makeUser(?string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true])->fresh();
    }

    /** Satu berkas dokumentasi di dalam kegiatan milik $petugas dan ditujukan ke $pimpinan. */
    protected function makeDokumentasi(User $petugas, User $pimpinan, string $status, string $relPath): Dokumentasi
    {
        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => 'Liputan Uji',
            'lokasi' => 'Kantor',
            'tanggal_kegiatan' => now()->toDateString(),
            'waktu_mulai' => '08:00',
            'created_by' => $petugas->id,
            'pimpinan_id' => $pimpinan->id,
        ]);

        $folder = FolderDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_folder' => 'Folder Uji',
            'created_by' => $petugas->id,
        ]);

        return Dokumentasi::create([
            'folder_id' => $folder->id,
            'uploaded_by' => $petugas->id,
            'tipe_file' => 'foto',
            'nama_file' => 'sample.jpg',
            'path_file' => $relPath,
            'ukuran_file' => 1,
            'status' => $status,
        ]);
    }
}
