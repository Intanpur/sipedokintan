<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Helpers\LogHelper;
use App\Support\MediaAccess;

class EditingController extends Controller
{
    /**
     * Status berkas yang dapat ditampilkan oleh Editor.
     */
    private array $allowedStatuses = MediaAccess::EDITOR_STATUSES;

    /**
     * Pastikan berkas boleh diakses Editor (hanya berkas yang sudah diseleksi).
     * Mengembalikan 404 agar ID berkas lain tidak bisa ditebak.
     */
    private function findEditableOrFail($id): Dokumentasi
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        abort_unless(
            in_array($dokumentasi->status, $this->allowedStatuses, true),
            404
        );

        return $dokumentasi;
    }

    /**
     * Menampilkan daftar folder Tugas Editing.
     *
     * Jika URL memiliki ?folder_id=ID, kirim ID tersebut
     * ke Blade agar folder terkait dapat langsung dibuka.
     */
    public function index(Request $request)
    {
        $statuses = $this->allowedStatuses;

        // Ambil ID folder dari dashboard.
        $requestedFolderId = $request->query('folder_id');

        $selectedFolderId = null;

        // Query folder beserta kegiatan dan berkas yang relevan.
        $folders = FolderDokumentasi::with([
            'kegiatan',
            'dokumentasi' => function ($query) use ($statuses) {
                $query->whereIn('status', $statuses)
                      ->orderByDesc('uploaded_at')
                      ->orderByDesc('id');
            },
        ])
        ->whereHas('dokumentasi', function ($query) use ($statuses) {
            $query->whereIn('status', $statuses);
        })
        ->latest()
        ->get();

        /*
         * Pastikan folder yang diminta memang terdapat dalam
         * daftar folder yang boleh ditampilkan.
         */
        if (
            $requestedFolderId !== null &&
            ctype_digit((string) $requestedFolderId)
        ) {
            $folderExists = $folders->contains(
                fn ($folder) =>
                    (int) $folder->id === (int) $requestedFolderId
            );

            if ($folderExists) {
                $selectedFolderId = (int) $requestedFolderId;
            }
        }

        return view('editor.proses_editing', [
            'folders' => $folders,
            'selectedFolderId' => $selectedFolderId,
        ]);
    }

    /**
     * Menampilkan detail satu folder (hanya berkas yang sudah diseleksi).
     */
    public function show($id)
    {
        $statuses = $this->allowedStatuses;

        $folder = FolderDokumentasi::with([
            'kegiatan',
            'dokumentasi' => function ($query) use ($statuses) {
                $query->whereIn('status', $statuses)
                      ->orderByDesc('uploaded_at')
                      ->orderByDesc('id');
            },
        ])
        ->whereHas('dokumentasi', function ($query) use ($statuses) {
            $query->whereIn('status', $statuses);
        })
        ->findOrFail($id);

        // Kirim hanya folder yang dipilih.
        $folders = collect([$folder]);

        // ID ini dipakai Blade untuk membuka isi folder.
        $selectedFolderId = (int) $folder->id;

        return view('editor.proses_editing', compact(
            'folders',
            'selectedFolderId'
        ));
    }

    /**
     * Mengunduh satu berkas mentah (hanya yang sudah diseleksi).
     */
    public function download($id)
    {
        $file = $this->findEditableOrFail($id);

        $physicalPath = MediaAccess::physicalPath($file->path_file);

        if ($physicalPath === null) {
            return back()->with(
                'error',
                'File fisik tidak ditemukan di storage server.'
            );
        }

        $downloadName = $file->nama_file
            ?: basename($physicalPath);

        LogHelper::record(
            'download',
            $file->id,
            'Editor mengunduh mentahan file: ' . $downloadName
        );

        return response()->download($physicalPath, basename($downloadName));
    }

    /**
     * Mengunggah hasil editing final.
     */
    public function upload(Request $request, $id)
    {
        $request->validate([
            'file_final' => [
                'required',
                'file',
                'mimes:mp4,mkv,jpg,jpeg,png',
                'max:102400',
            ],
        ]);

        $doc = $this->findEditableOrFail($id);

        $path = $request->file('file_final')
            ->store('dokumentasi/final', 'local');

        // Hapus hasil final sebelumnya setelah upload baru berhasil.
        $oldPath = $doc->file_final_path;

        $doc->update([
            'file_final_path' => $path,
            'status' => 'selesai',
            'editor_id' => Auth::id(),
            'edited_at' => now(),
        ]);

        if (
            $oldPath &&
            $oldPath !== $path &&
            \App\Support\MediaAccess::exists($oldPath)
        ) {
            \App\Support\MediaAccess::deleteFile($oldPath);
        }

        LogHelper::record(
            'edit_upload',
            $doc->id,
            'Editor mengunggah hasil editan final untuk file: '
                . $doc->nama_file
        );

        return back()->with(
            'success',
            'Hasil editan final berhasil diunggah!'
        );
    }

    /**
     * Menandai proses editing berkas sebagai selesai.
     */
    public function selesai($id)
    {
        $doc = $this->findEditableOrFail($id);

        $doc->update([
            'status' => 'selesai',
        ]);

        LogHelper::record(
            'approve',
            $doc->id,
            'Editor menandai proses editing file '
                . $doc->nama_file
                . ' sebagai SELESAI'
        );

        return back()->with(
            'success',
            'Status berkas berhasil diubah menjadi SELESAI!'
        );
    }
}
