<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Sumber kebenaran hak akses (Spatie laravel-permission).
 *
 * - Peran: admin, petugas, pimpinan, editor.
 * - Izin dikelompokkan per fitur. Route memakai middleware role:/permission:,
 *   dan kepemilikan data dicek di Policy (App\Policies).
 * - Jalankan ulang seeder ini setelah mengubah daftar izin; aman dijalankan berulang.
 */
class RolePermissionSeeder extends Seeder
{
    public const ROLES = ['admin', 'petugas', 'pimpinan', 'editor'];

    public const PERMISSIONS = [
        // Administrasi
        'users.manage',
        'activity-log.view',
        'manage-any', // Lewati pengecekan kepemilikan (admin)

        // Kegiatan & folder
        'kegiatan.view', 'kegiatan.create', 'kegiatan.update', 'kegiatan.delete',
        'folder.view', 'folder.update', 'folder.delete',

        // Dokumentasi (berkas)
        'dokumentasi.view', 'dokumentasi.upload', 'dokumentasi.rename',
        'dokumentasi.delete', 'dokumentasi.share',

        // Seleksi & editing
        'seleksi.view', 'seleksi.decide',
        'editing.view', 'editing.process',

        // Akses berkas (dibaca oleh MediaAccess)
        'media.view-any',      // seluruh berkas
        'media.view-assigned', // berkas kegiatan yang ditujukan ke pimpinan
        'media.view-selected', // berkas yang sudah diseleksi (editor)

        // Lain-lain
        'zip.download',
        'laporan.view',
    ];

    /** Izin per peran. Admin mendapat seluruh izin. */
    public const ROLE_PERMISSIONS = [
        'petugas' => [
            'kegiatan.view', 'kegiatan.create', 'kegiatan.update', 'kegiatan.delete',
            'folder.view', 'folder.update', 'folder.delete',
            'dokumentasi.view', 'dokumentasi.upload', 'dokumentasi.rename',
            'dokumentasi.delete', 'dokumentasi.share',
            'media.view-any', 'zip.download',
        ],
        'pimpinan' => [
            'kegiatan.view', 'kegiatan.delete',
            'folder.view', 'folder.delete',
            'seleksi.view', 'seleksi.decide',
            'dokumentasi.view', 'media.view-assigned', 'laporan.view',
        ],
        'editor' => [
            'editing.view', 'editing.process',
            'dokumentasi.view', 'media.view-selected', 'zip.download',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // Hapus izin lama yang tidak lagi dipakai (mis. izin dari seeder sebelumnya).
        Permission::whereNotIn('name', self::PERMISSIONS)->where('guard_name', 'web')->delete();

        foreach (self::ROLES as $roleName) {
            $role = Role::findOrCreate($roleName, 'web');

            $permissions = $roleName === 'admin'
                ? self::PERMISSIONS
                : (self::ROLE_PERMISSIONS[$roleName] ?? []);

            $role->syncPermissions($permissions);
        }

        // Peran lama 'pemimpin' (tidak dipakai aplikasi) dihapus jika tidak ada pengguna.
        Role::where('name', 'pemimpin')->where('guard_name', 'web')->get()
            ->each(fn (Role $role) => $role->users()->count() === 0 && $role->delete());

        // Samakan peran Spatie dengan kolom users.role untuk semua pengguna.
        User::query()->whereNotNull('role')->each(function (User $user) {
            $user->syncRoles([$user->role]);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
