<?php

namespace App\Policies;

use App\Models\FolderDokumentasi;
use App\Models\User;

/**
 * Folder diubah/dihapus oleh pembuatnya (petugas) atau admin (manage-any).
 * Pimpinan hanya boleh menghapus folder dari kegiatan yang ditujukan kepadanya.
 */
class FolderDokumentasiPolicy
{
    public function update(User $user, FolderDokumentasi $folder): bool
    {
        return $user->can('manage-any')
            || ($user->can('folder.update') && (int) $folder->created_by === (int) $user->id);
    }

    public function delete(User $user, FolderDokumentasi $folder): bool
    {
        if ($user->can('manage-any')) {
            return true;
        }

        if ($user->can('folder.delete') && (int) $folder->created_by === (int) $user->id) {
            return true;
        }

        return $user->hasRole('pimpinan')
            && (int) ($folder->kegiatan?->pimpinan_id ?? 0) === (int) $user->id;
    }
}
