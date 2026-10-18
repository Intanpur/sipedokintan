<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Helpers\LogHelper;

class EditingController extends Controller
{
    /**
     * Status berkas yang dapat ditampilkan oleh Editor.
     */
    private array $allowedStatuses = [
        'dipilih',
        'editing',
        'selesai',
    ];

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
         *
         * Tetap kirim seluruh daftar folder agar tombol Kembali
         * dapat kembali ke daftar Tugas Editing.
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
     * Menampilkan detail satu folder melalui halaman terpisah,
     * jika route show masih digunakan.
     */
   
public function show($id)
{
    $statuses = $this->allowedStatuses;

    // Ambil folder yang diklik dari Dashboard Editor.
    $folder = FolderDokumentasi::with([
        'kegiatan',
        'dokumentasi' => function ($query) use ($statuses) {
            $query->whereIn('status', $statuses)
                  ->orderByDesc('uploaded_at')
                  ->orderByDesc('id');
        },
    ])->findOrFail($id);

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
     * Mengunduh satu berkas mentah.
     */
    public function download($id)
    {
        $file = Dokumentasi::findOrFail($id);

        if (empty($file->path_file)) {
            return back()->with(
                'error',
                'Path file tidak terdaftar di database.'
            );
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($file->path_file)) {
            return back()->with(
                'error',
                'File fisik tidak ditemukan di storage server.'
            );
        }

        $downloadName = $file->nama_file
            ?: basename($file->path_file);

        LogHelper::record(
            'download',
            $file->id,
            'Editor mengunduh mentahan file: ' . $downloadName
        );

        return response()->download(
            $disk->path($file->path_file),
            $downloadName
        );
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

        $doc = Dokumentasi::findOrFail($id);

        $path = $request->file('file_final')
            ->store('dokumentasi/final', 'public');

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
            Storage::disk('public')->exists($oldPath)
        ) {
            Storage::disk('public')->delete($oldPath);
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
        $doc = Dokumentasi::findOrFail($id);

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
