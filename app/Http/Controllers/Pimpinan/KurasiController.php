<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\DisposisiPimpinan;
use App\Models\Dokumentasi;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class KurasiController extends Controller
{
    /**
     * Menampilkan halaman kurasi berdasarkan token disposisi.
     * File yang ditampilkan hanya berasal dari folder disposisi terkait.
     */
    public function show($token)
    {
        $disposisi = DisposisiPimpinan::findByActiveTokenOrFail($token)->load(['folder.kegiatan', 'pimpinan']);

        $files = Dokumentasi::where(
                'folder_id',
                $disposisi->folder_id
            )
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->get();

        return view(
            'pimpinan.kurasi_wa',
            compact('disposisi', 'files')
        );
    }

    /**
     * Menyimpan hasil kurasi pimpinan.
     * Hanya file dalam folder disposisi yang boleh diperbarui.
     */
    public function submit(Request $request, $token)
    {
        $request->validate([
            'selected_files' => 'nullable|array',
            'selected_files.*' => 'required|integer|distinct',
            'catatan_pimpinan' => 'nullable|string|max:5000',
        ]);

        $disposisi = DisposisiPimpinan::findByActiveTokenOrFail($token)->load(['folder', 'pimpinan']);

        $selectedFileIds = collect(
            $request->input('selected_files', [])
        )
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        // Pastikan semua file yang dipilih memang berasal
        // dari folder disposisi ini.
        if (!empty($selectedFileIds)) {
            $validFileCount = Dokumentasi::where(
                    'folder_id',
                    $disposisi->folder_id
                )
                ->whereIn('id', $selectedFileIds)
                ->count();

            if ($validFileCount !== count($selectedFileIds)) {
                throw ValidationException::withMessages([
                    'selected_files' =>
                        'Terdapat file yang bukan milik folder kurasi ini.',
                ]);
            }
        }

        DB::transaction(function () use (
            $disposisi,
            $selectedFileIds,
            $request
        ) {
            // Tandai file yang dipilih.
            if (!empty($selectedFileIds)) {
                Dokumentasi::where(
                        'folder_id',
                        $disposisi->folder_id
                    )
                    ->whereIn('id', $selectedFileIds)
                    ->update([
                        'status' => 'dipilih',
                        'selected_by' => $disposisi->pimpinan_id,
                        'instruksi_edit' =>
                            $request->input('catatan_pimpinan'),
                    ]);
            }

            // File yang tidak dipilih hanya direset
            // dalam folder disposisi yang sedang diproses.
            $fileTidakDipilih = Dokumentasi::where(
                'folder_id',
                $disposisi->folder_id
            );

            if (!empty($selectedFileIds)) {
                $fileTidakDipilih->whereNotIn(
                    'id',
                    $selectedFileIds
                );
            }

            $fileTidakDipilih->update([
                'status' => 'tidak_dipilih',
                'selected_by' => null,
                'instruksi_edit' => null,
            ]);

            // Selesaikan disposisi yang sedang diproses.
            $disposisi->update([
                'status_review' => 'selesai',
                'catatan_pimpinan' =>
                    $request->input('catatan_pimpinan'),
            ]);
        });

        // Catat aktivitas setelah transaksi berhasil.
        LogHelper::record(
            'selected',
            null,
            'Pimpinan menyelesaikan kurasi via WA untuk folder: '
            . ($disposisi->folder->nama_folder
                ?? 'ID ' . $disposisi->folder_id)
            . ' (' . count($selectedFileIds) . ' file dipilih)'
        );

        // Halaman ini diakses tanpa login (lewat token), jadi kembali ke halaman kurasi itu sendiri.
        return redirect()
            ->route('pimpinan.kurasi.wa', $token)
            ->with(
                'success',
                'Kurasi berhasil disimpan. '
                . count($selectedFileIds)
                . ' file dipilih untuk diteruskan ke Tim Editor.'
            );
    }

    /**
     * Menghapus file dari folder disposisi terkait (akses lewat token).
     */
    public function destroyFile($token, $id)
    {
        $disposisi = DisposisiPimpinan::findByActiveTokenOrFail($token);

        $file = Dokumentasi::where(
                'folder_id',
                $disposisi->folder_id
            )
            ->findOrFail($id);

        $physicalPath = $file->path_file;

        DB::transaction(function () use ($file) {
            // Hapus data file dari database.
            $file->delete();
        });

        // Hapus berkas fisik setelah data berhasil dihapus.
        if ($physicalPath && \App\Support\MediaAccess::exists($physicalPath)) {
            \App\Support\MediaAccess::deleteFile($physicalPath);
        }

        return redirect()
            ->route('pimpinan.kurasi.wa', $token)
            ->with('success', 'File berhasil dihapus!');
    }
}
