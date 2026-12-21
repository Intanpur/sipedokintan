<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    /**
     * Matriks peran x izin.
     */
    public function index()
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->whereIn('name', RolePermissionSeeder::ROLES)
            ->orderBy('name')
            ->get();

        $permissions = Permission::orderBy('name')->get();

        return view('admin.permissions.index', compact('roles', 'permissions'));
    }

    /**
     * Menyimpan izin per peran dari matriks. Peran admin (super admin) selalu memiliki seluruh izin
     * sehingga tidak bisa terkunci dari sistem.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'perms'   => 'nullable|array',
            'perms.*' => 'nullable|array',
            'perms.*.*' => 'string',
        ]);

        $allPermissions = Permission::pluck('name')->all();
        $submitted = $data['perms'] ?? [];

        $changes = [];

        foreach (Role::whereIn('name', RolePermissionSeeder::ROLES)->get() as $role) {
            $newNames = $role->name === 'admin'
                ? $allPermissions
                : array_values(array_intersect($submitted[$role->name] ?? [], $allPermissions));

            $oldNames = $role->permissions->pluck('name')->all();
            $added = array_diff($newNames, $oldNames);
            $removed = array_diff($oldNames, $newNames);

            if ($added || $removed) {
                $changes[] = $role->name
                    . ($added ? ' +[' . implode(',', $added) . ']' : '')
                    . ($removed ? ' -[' . implode(',', $removed) . ']' : '');
            }

            $role->syncPermissions($newNames);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($changes) {
            try {
                ActivityLog::create([
                    'user_id'     => Auth::id(),
                    'activity'    => 'Mengubah permission: ' . implode('; ', $changes),
                    'description' => 'Mengubah permission: ' . implode('; ', $changes),
                ]);
            } catch (\Throwable $e) {
                // Abaikan jika struktur tabel activity_logs berbeda
            }
        }

        return redirect()
            ->route('admin.permissions.index')
            ->with('success', $changes ? 'Permission berhasil diperbarui.' : 'Tidak ada perubahan permission.');
    }
}
