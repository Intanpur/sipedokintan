<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DataPetugasController extends Controller
{
    /**
     * Menampilkan daftar seluruh petugas/user dengan pagination.
     */
    public function index()
    {
        $petugas = User::where('role', '!=', 'admin')
            ->latest()
            ->paginate(10);

        return view('admin.datapetugas.index', compact('petugas'));
    }

    /**
     * Menampilkan form tambah petugas.
     */
    public function create()
    {
        return view('admin.datapetugas.create');
    }

    /**
     * Menyimpan data petugas baru ke tabel users.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'username'  => 'required|string|max:100',
            'password'  => 'required|string|min:8',
            'role'      => 'required|in:admin,petugas,pimpinan,editor',
            'is_active' => 'required|in:0,1',
            'no_hp'     => 'nullable|string|max:20',
        ]);

        $email = str_contains($request->username, '@') 
            ? $request->username 
            : strtolower($request->username) . '@sipedok.com';

        if (User::where('email', $email)->exists()) {
            return back()->withInput()->withErrors(['username' => 'Username/Email ini sudah digunakan pengguna lain.']);
        }

        User::create([
            'name'      => $request->nama,
            'email'     => $email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'no_hp'     => $request->no_hp,
            'is_active' => (int) $request->is_active,
        ]);

        return redirect()
            ->route('admin.datapetugas.index')
            ->with('success', 'Data petugas berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit petugas.
     */
    public function edit($id)
    {
        $petugas = User::findOrFail($id);
        
        // Memetakan field database agar sesuai dengan nama input Blade
        $petugas->nama = $petugas->name;
        $petugas->username = str_replace('@sipedok.com', '', $petugas->email);

        return view('admin.datapetugas.edit', compact('petugas'));
    }

    /**
     * Memperbarui data petugas di tabel users.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'      => 'required|string|max:255',
            'username'  => 'required|string|max:100',
            'role'      => 'required|in:admin,petugas,pimpinan,editor',
            'is_active' => 'required|in:0,1',
            'no_hp'     => 'nullable|string|max:20',
            'password'  => 'nullable|string|min:8',
        ]);

        // Admin tidak boleh menurunkan peran atau menonaktifkan akunnya sendiri.
        if ((int) $id === (int) Auth::id() && ($request->role !== 'admin' || (int) $request->is_active !== 1)) {
            return back()->withInput()->withErrors([
                'role' => 'Anda tidak dapat menurunkan peran atau menonaktifkan akun Anda sendiri.',
            ]);
        }

        $email = str_contains($request->username, '@') 
            ? $request->username 
            : strtolower($request->username) . '@sipedok.com';

        // Cek jika username dipakai user lain
        $emailExist = User::where('email', $email)->where('id', '!=', $id)->exists();
        if ($emailExist) {
            return back()->withInput()->withErrors(['username' => 'Username ini sudah dipakai petugas lain.']);
        }

        $dataUpdate = [
            'name'      => $request->nama,
            'email'     => $email,
            'role'      => $request->role,
            'no_hp'     => $request->no_hp,
            'is_active' => (int) $request->is_active,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        $user->update($dataUpdate);

        return redirect()
            ->route('admin.datapetugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    /**
     * Halaman Hak Akses: daftar seluruh pengguna beserta peran dan statusnya.
     */
    public function hakAkses()
    {
        $users = User::latest()->paginate(15);

        return view('admin.hak-akses', compact('users'));
    }

    /**
     * Mengubah peran dan status akun. Peran Spatie ikut disinkronkan oleh model User.
     */
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'role'      => 'required|in:admin,petugas,pimpinan,editor',
            'is_active' => 'required|in:0,1',
        ]);

        if ((int) $id === (int) Auth::id() && ($request->role !== 'admin' || (int) $request->is_active !== 1)) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat menurunkan peran atau menonaktifkan akun Anda sendiri.',
            ]);
        }

        $user->update([
            'role'      => $request->role,
            'is_active' => (int) $request->is_active,
        ]);

        return redirect()
            ->route('admin.hakakses')
            ->with('success', 'Hak akses ' . $user->name . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if ((int) $id === (int) Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.datapetugas.index')
            ->with('success', 'Data petugas berhasil dihapus.');
    }
}