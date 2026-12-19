<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Helpers\LogHelper;

class KegiatanController extends Controller
{
    /**
     * Tampilkan SEMUA kegiatan (agar bisa diakses oleh seluruh petugas).
     * Hanya kegiatan yang masih memiliki folder yang ditampilkan,
     * sehingga kegiatan yang foldernya sudah dihapus pimpinan tidak
     * menghasilkan link 404.
     */
    public function index()
    {
        $kegiatan = Kegiatan::with(['creator', 'folder' => function ($query) {
                $query->withCount('dokumentasi as files_count');
            }])
            ->whereHas('folder')
            ->latest()
            ->get();

        return view('petugas.kegiatan.index', compact('kegiatan'));
    }

    /**
     * Form tambah kegiatan.
     */
    public function create()
    {
        $pimpinan = User::where('role', 'pimpinan')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('petugas.kegiatan.create', compact('pimpinan'));
    }

    /**
     * Simpan kegiatan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan'    => 'required|string|max:255',
            'lokasi'           => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'waktu_mulai'      => 'nullable',
            'pimpinan_id'      => ['required', Rule::exists('users', 'id')->where('role', 'pimpinan')],
            'deskripsi'        => 'nullable|string',
        ]);

        [$kegiatan, $folder] = DB::transaction(function () use ($request) {
            $kegiatan = Kegiatan::create([
                'nama_kegiatan'    => $request->nama_kegiatan,
                'lokasi'           => $request->lokasi,
                'tanggal_kegiatan' => $request->tanggal_kegiatan,
                'waktu_mulai'      => $request->waktu_mulai,
                'pimpinan_id'      => $request->pimpinan_id,
                'deskripsi'        => $request->deskripsi,
                'created_by'       => Auth::id(), // Petugas A (Pembuat Pertama)
            ]);

            $folder = FolderDokumentasi::create([
                'kegiatan_id' => $kegiatan->id,
                'created_by'  => Auth::id(),
                'nama_folder' => $kegiatan->nama_kegiatan,
                'total_foto'  => 0,
                'total_video' => 0,
            ]);

            return [$kegiatan, $folder];
        });

        // REKAM LOG AKTIVITAS
        LogHelper::record(
            'upload',
            null,
            'Membuat kegiatan liputan baru: ' . $kegiatan->nama_kegiatan . ' di ' . $kegiatan->lokasi
        );

        // Route folder.show membutuhkan ID FOLDER, bukan ID kegiatan.
        return redirect()
            ->route('petugas.folder.show', $folder->id)
            ->with('success', 'Kegiatan berhasil dibuat.');
    }

    /**
     * Detail kegiatan (Bisa dibuka oleh petugas mana saja).
     */
    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $folder = FolderDokumentasi::where('kegiatan_id', $kegiatan->id)->first();

        if (!$folder) {
            $folder = FolderDokumentasi::create([
                'kegiatan_id' => $kegiatan->id,
                'created_by'  => Auth::id(),
                'nama_folder' => $kegiatan->nama_kegiatan,
                'total_foto'  => 0,
                'total_video' => 0,
            ]);
        }

        $folder->load('dokumentasi', 'kegiatan');

        return view('petugas.kegiatan.show', compact('kegiatan', 'folder'));
    }

    /**
     * Update kegiatan & nama folder.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kegiatan'    => 'required|string|max:255',
            'lokasi'           => 'nullable|string|max:255',
            'tanggal_kegiatan' => 'nullable|date',
            'waktu_mulai'      => 'nullable',
            'pimpinan_id'      => ['nullable', Rule::exists('users', 'id')->where('role', 'pimpinan')],
            'deskripsi'        => 'nullable|string',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $this->authorize('update', $kegiatan);

        $namaLama = $kegiatan->nama_kegiatan;

        // Update data kegiatan
        $kegiatan->update([
            'nama_kegiatan'    => $request->nama_kegiatan,
            'lokasi'           => $request->lokasi ?? $kegiatan->lokasi,
            'tanggal_kegiatan' => $request->tanggal_kegiatan ?? $kegiatan->tanggal_kegiatan,
            'waktu_mulai'      => $request->waktu_mulai ?? $kegiatan->waktu_mulai,
            'pimpinan_id'      => $request->pimpinan_id ?? $kegiatan->pimpinan_id,
            'deskripsi'        => $request->deskripsi ?? $kegiatan->deskripsi,
        ]);

        // Synchronize nama folder
        $folder = FolderDokumentasi::where('kegiatan_id', $kegiatan->id)->first();
        if ($folder) {
            $folder->update([
                'nama_folder' => $request->nama_kegiatan,
            ]);
        }

        // REKAM LOG AKTIVITAS
        LogHelper::record(
            'edit_upload',
            null,
            'Mengubah data kegiatan dari "' . $namaLama . '" menjadi "' . $request->nama_kegiatan . '"'
        );

        return redirect()->back()->with('success', 'Nama kegiatan berhasil diperbarui.');
    }

    /**
     * Hapus kegiatan beserta isinya.
     */
    public function destroy($id)
    {
        $kegiatan = Kegiatan::with('folder.dokumentasi')->findOrFail($id);
        $this->authorize('delete', $kegiatan);

        $namaKegiatan = $kegiatan->nama_kegiatan;

        if ($kegiatan->folder) {
            foreach ($kegiatan->folder->dokumentasi as $doc) {
                if ($doc->path_file && \App\Support\MediaAccess::exists($doc->path_file)) {
                    \App\Support\MediaAccess::deleteFile($doc->path_file);
                }
            }

            $kegiatan->folder->dokumentasi()->delete();
            $kegiatan->folder->delete();
        }

        $kegiatan->delete();

        // REKAM LOG AKTIVITAS
        LogHelper::record(
            'archive',
            null,
            'Menghapus kegiatan liputan "' . $namaKegiatan . '" beserta seluruh dokumentasinya'
        );

        return redirect()->back()->with('success', 'Kegiatan beserta folder dan file berhasil dihapus seluruhnya.');
    }
}