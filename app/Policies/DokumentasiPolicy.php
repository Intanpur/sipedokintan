<?php

namespace App\Policies;

use App\Models\Dokumentasi;
use App\Models\User;

/**
 * Berkas hanya boleh diubah/dihapus oleh pengunggahnya,
 * kecuali pengguna punya izin 'manage-any' (admin).
 */
class DokumentasiPolicy
{
    public function rename(User $user, Dokumentasi $dokumentasi): bool
    {
        return $user->can('manage-any')
            || ($user->can('dokumentasi.rename') && $this->isUploader($user, $dokumentasi));
    }

    public function delete(User $user, Dokumentasi $dokumentasi): bool
    {
        return $user->can('manage-any')
            || ($user->can('dokumentasi.delete') && $this->isUploader($user, $dokumentasi));
    }

    private function isUploader(User $user, Dokumentasi $dokumentasi): bool
    {
        return (int) $dokumentasi->uploaded_by === (int) $user->id;
    }
}
