<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\FolderDokumentasi;
use App\Models\DisposisiPimpinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogHelper;

class SeleksiController extends Controller
{
    /**
     * Query dasar: hanya folder yang kegiatan induknya
     * ditujukan kepada pimpinan yang sedang login.
     */
    private function folderMilikPimpinan($pimpinanId)
    {
        return FolderDokumentasi::whereHas('kegiatan', function ($query) use ($pimpinanId) {
            $query->where('pimpinan_id', $pimpinanId);
        });
    }

    /**
     * Query dasar: hanya file dokumentasi yang berada di folder
     * milik pimpinan yang sedang login.
     */
    private function fileMilikPimpinan($pimpinanId)
    {
        return Dokumentasi::whereHas('folder.kegiatan', function ($query) use ($pimpinanId) {
            $query->where('pimpinan_id', $pimpinanId);
        });
    }

    public function index()
    {
        $pimpinanId = Auth::id();

        $folders = $this->folderMilikPimpinan($pimpinanId)
            ->with(['kegiatan.creator', 'dokumentasi', 'disposisi' => function ($q) use ($pimpinanId) {
                $q->where('pimpinan_id', $pimpinanId);
            }])
            ->orderByRaw("
                CASE 
                    WHEN (
                        SELECT status_review 
                        FROM disposisi_pimpinan 
                        WHERE disposisi_pimpinan.folder_id = folder_dokumentasi.id 
                          AND pimpinan_id = ? 
                        LIMIT 1
                    ) IN ('selesai', 'terkirim', 'completed') THEN 1 
                    ELSE 0 
                END ASC
            ", [$pimpinanId])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pimpinan.seleksi.index', compact('folders'));
    }

    // Menampilkan isi folder (termasuk folder kosong).
    // Folder milik pimpinan lain menghasilkan 404.
    public function show($id)
    {
        $pimpinanId = Auth::id();

        $folder = $this->folderMilikPimpinan($pimpinanId)
            ->with(['kegiatan.creator', 'dokumentasi.uploader'])
            ->findOrFail($id);

        $files = Dokumentasi::with('uploader')
            ->where('folder_id', $folder->id)
            ->get();

        return view('pimpinan.seleksi.show', compact('folder', 'files'));
    }

    public function pilih($id)
    {
        $file = $this->fileMilikPimpinan(Auth::id())->findOrFail($id);

        $file->update([
            'status' => 'dipilih',
            'selected_by' => Auth::id(),
        ]);

        LogHelper::record(
            'selected',
            $file->id,
            'Pimpinan memilih file: ' . $file->nama_file . ' untuk diedit'
        );

        return back()->with('success', 'File berhasil dipilih untuk diedit.');
    }

    public function tolak($id)
    {
        $file = $this->fileMilikPimpinan(Auth::id())->findOrFail($id);

        $file->update([
            'status' => 'ditolak',
            'selected_by' => Auth::id(),
        ]);

        LogHelper::record(
            'reject',
            $file->id,
            'Pimpinan menolak file: ' . $file->nama_file
        );

        return back()->with('success', 'File ditolak.');
    }

    public function kirimEditor(Request $request, $id)
    {
        $pimpinanId = Auth::id();

        // Pastikan folder milik pimpinan yang login (404 jika bukan).
        $folder = $this->folderMilikPimpinan($pimpinanId)->findOrFail($id);

        $validated = $request->validate([
            'selected_files'   => 'nullable|array',
            'selected_files.*' => 'required|integer',
            'catatan_pimpinan' => 'nullable|string|max:5000',
        ]);

        $selectedFileIds = array_map('intval', $validated['selected_files'] ?? []);

        // 1. Update file yang tidak dicentang/dipilih
        Dokumentasi::where('folder_id', $folder->id)
            ->whereNotIn('id', $selectedFileIds)
            ->update([
                'status' => 'proses'
            ]);

        // 2. Update file yang dicentang pimpinan
        //    (dibatasi hanya file di dalam folder ini)
        if (!empty($selectedFileIds)) {
            Dokumentasi::where('folder_id', $folder->id)
                ->whereIn('id', $selectedFileIds)
                ->update([
                    'status' => 'dipilih',
                    'selected_by' => $pimpinanId,
                    'instruksi_edit' => $request->input('catatan_pimpinan')
                ]);
        }

        // 3. Update status folder menjadi 'dikirim_editor'
        $folder->update([
            'status' => 'dikirim_editor'
        ]);

        // 4. Update status review pada disposisi pimpinan menjadi 'selesai'
        DisposisiPimpinan::where('folder_id', $folder->id)
            ->where('pimpinan_id', $pimpinanId)
            ->update([
                'status_review' => 'selesai',
                'updated_at'    => now()
            ]);

        // 5. Rekam log aktivitas
        LogHelper::record(
            'assign_editor',
            null,
            'Pimpinan mengirim ' . count($selectedFileIds) . ' file dari folder "' . $folder->nama_folder . '" ke Tim Editor'
        );

        return redirect()->route('pimpinan.seleksi.index')
            ->with('success', 'Hasil seleksi dan instruksi berhasil dikirimkan ke Tim Editor!');
    }
}