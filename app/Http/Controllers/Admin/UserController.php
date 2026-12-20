<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Aksi status & penghapusan akun.
 * Daftar, tambah, dan ubah akun dikelola di DataPetugasController.
 */
class UserController extends Controller
{
    public function aktifkan($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_active' => true
        ]);

        return back()->with('success', 'User berhasil diaktifkan');
    }

    public function nonaktifkan($id)
    {
        // Pengaman: Jangan biarkan Admin menonaktifkan dirinya sendiri
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri!');
        }

        $user = User::findOrFail($id);

        $user->update([
            'is_active' => false
        ]);

        return back()->with('success', 'User berhasil dinonaktifkan');
    }

    public function destroy($id)
    {
        // Pengaman: Jangan biarkan Admin menghapus dirinya sendiri
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        User::findOrFail($id)->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}
