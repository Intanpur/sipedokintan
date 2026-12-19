<?php

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

/**
 * Kegiatan diubah/dihapus oleh pembuatnya (petugas) atau admin (manage-any).
 * Pimpinan hanya boleh menghapus kegiatan yang ditujukan kepadanya.
 */
class KegiatanPolicy
{
    public function update(User $user, Kegiatan $kegiatan): bool
    {
        return $user->can('manage-any')
            || ($user->can('kegiatan.update') && (int) $kegiatan->created_by === (int) $user->id);
    }

    public function delete(User $user, Kegiatan $kegiatan): bool
    {
        if ($user->can('manage-any')) {
            return true;
        }

        if ($user->can('kegiatan.delete') && (int) $kegiatan->created_by === (int) $user->id) {
            return true;
        }

        return $user->hasRole('pimpinan')
            && (int) $kegiatan->pimpinan_id === (int) $user->id;
    }
}
