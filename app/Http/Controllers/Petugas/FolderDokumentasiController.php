<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use App\Models\User;
use App\Models\DisposisiPimpinan;
use App\Services\FonnteService;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FolderDokumentasiController extends Controller
{
    protected FonnteService $fonnteService;

    public function __construct(FonnteService $fonnteService)
    {
        $this->fonnteService = $fonnteService;
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX FOLDER
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = FolderDokumentasi::with([
            'kegiatan',
            'dokumentasi'
        ])->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(
                'nama_folder',
                'like',
                '%' . $search . '%'
            );
        }

        $folders = $query
            ->paginate(12)
            ->withQueryString();

        return view(
            'petugas.folder.index',
            compact('folders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW FOLDER
    |--------------------------------------------------------------------------
    */
    public function show(Request $request, $folderId)
    {
        $folder = FolderDokumentasi::with('kegiatan')
            ->findOrFail($folderId);

        /*
        |--------------------------------------------------------------------------
        | QUERY DOKUMENTASI
        |--------------------------------------------------------------------------
        */
        $query = Dokumentasi::where(
            'folder_id',
            $folder->id
        )->with('uploader');

        /*
        |--------------------------------------------------------------------------
        | SEARCH NAMA FILE
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(
                'nama_file',
                'like',
                '%' . $search . '%'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER FOTO / VIDEO
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('type') &&
            in_array($request->type, ['foto', 'video'])
        ) {
            $query->where(
                'tipe_file',
                $request->type
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SORTING
        |--------------------------------------------------------------------------
        */
        switch ($request->get('sort', 'terbaru')) {
            case 'nama':
                $query
                    ->orderBy('nama_file', 'asc')
                    ->orderBy('id', 'asc');
                break;

            case 'terlama':
                $query
                    ->orderBy('uploaded_at', 'asc')
                    ->orderBy('id', 'asc');
                break;

            case 'ukuran':
                $query
                    ->orderBy('ukuran_file', 'desc')
                    ->orderBy('id', 'desc');
                break;

            case 'terbaru':
            default:
                $query
                    ->orderByDesc('uploaded_at')
                    ->orderByDesc('id');
                break;
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
        $dokumentasi = $query
            ->paginate(12)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | LIST PIMPINAN
        |--------------------------------------------------------------------------
        */
        $pimpinanList = User::where(
            'role',
            'pimpinan'
        )->get();

        return view(
            'petugas.folder.show',
            compact(
                'folder',
                'dokumentasi',
                'pimpinanList'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD MULTIPLE FILE
    |--------------------------------------------------------------------------
    */
    public function upload(Request $request, $folderId)
    {
        $request->validate([
            'files' => 'required|array|min:1',
            'files.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi,mkv,webm',
                'max:512000',
            ],
        ]);

        $folder = FolderDokumentasi::findOrFail($folderId);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {

                $path = $file->store(
                    'dokumentasi',
                    'public'
                );

                $tipe = str_contains(
                    $file->getMimeType(),
                    'video'
                )
                    ? 'video'
                    : 'foto';

                $dokumentasi = Dokumentasi::create([
                    'folder_id'   => $folder->id,
                    'nama_file'   => $file->getClientOriginalName(),
                    'path_file'   => $path,
                    'tipe_file'   => $tipe,
                    'ukuran_file' => $file->getSize(),
                    'uploaded_at' => now(),
                    'uploaded_by' => Auth::id(),
                ]);

                LogHelper::record(
                    'upload',
                    $dokumentasi->id,
                    'Mengunggah file ' .
                    $file->getClientOriginalName() .
                    ' ke folder ' .
                    $folder->nama_folder
                );
            }
        }

        return redirect()
            ->route(
                'petugas.folder.show',
                ['folder' => $folder->id]
            )
            ->with(
                'success',
                'Dokumentasi berhasil diunggah.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RENAME FOLDER
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $folderId)
    {
        $folder = FolderDokumentasi::findOrFail($folderId);

        $request->validate([
            'nama_folder' => 'required|string|max:255',
        ]);

        $namaLama = $folder->nama_folder;

        $folder->update([
            'nama_folder' => trim($request->nama_folder),
        ]);

        LogHelper::record(
            'edit_upload',
            null,
            'Mengubah nama folder dari "' .
            $namaLama .
            '" menjadi "' .
            $folder->nama_folder .
            '"'
        );

        return redirect()
            ->route(
                'petugas.folder.show',
                ['folder' => $folder->id]
            )
            ->with(
                'success',
                'Nama folder berhasil diubah.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE FOLDER
    |--------------------------------------------------------------------------
    */
    public function destroy($folderId)
    {
        $folder = FolderDokumentasi::findOrFail($folderId);

        $dokumentasi = Dokumentasi::where(
            'folder_id',
            $folder->id
        )->get();

        foreach ($dokumentasi as $file) {

            if (
                $file->path_file &&
                Storage::disk('public')->exists(
                    $file->path_file
                )
            ) {
                Storage::disk('public')->delete(
                    $file->path_file
                );
            }
        }

        LogHelper::record(
            'archive',
            null,
            'Menghapus folder ' .
            $folder->nama_folder .
            ' beserta seluruh isinya'
        );

        Dokumentasi::where(
            'folder_id',
            $folder->id
        )->delete();

        $folder->disposisi()->delete();

        $folder->delete();

        return redirect()
            ->route('petugas.dashboard')
            ->with(
                'success',
                'Folder berhasil dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PREVIEW FILE
    |--------------------------------------------------------------------------
    */
    public function preview($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        $disk = Storage::disk('public');

        if (
            !$dokumentasi->path_file ||
            !$disk->exists($dokumentasi->path_file)
        ) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = $disk->path(
            $dokumentasi->path_file
        );

        if (!file_exists($path)) {
            abort(404, 'File fisik tidak ditemukan.');
        }

        LogHelper::record(
            'view',
            $dokumentasi->id,
            'Melihat/Membuka preview file ' .
            $dokumentasi->nama_file
        );

        return response()->file($path);
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD FILE
    |--------------------------------------------------------------------------
    */
    public function download($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        $disk = Storage::disk('public');

        if (
            !$dokumentasi->path_file ||
            !$disk->exists($dokumentasi->path_file)
        ) {
            abort(404, 'File tidak ditemukan.');
        }

        LogHelper::record(
            'download',
            $dokumentasi->id,
            'Mengunduh file ' .
            $dokumentasi->nama_file
        );

        return response()->download(
            $disk->path(
                $dokumentasi->path_file
            ),
            $dokumentasi->nama_file
        );
    }


   
public function renameFile(Request $request, $id)
{
    $dokumentasi = Dokumentasi::findOrFail($id);

    $request->validate([
        'nama_file' => [
            'required',
            'string',
            'max:255',
        ],
    ]);

    $namaLama = $dokumentasi->nama_file;
    $namaBaru = trim($request->input('nama_file'));

    if ($namaBaru === '') {
        return response()->json([
            'success' => false,
            'message' => 'Nama file tidak boleh kosong.',
        ], 422);
    }

    $extension = pathinfo($namaLama, PATHINFO_EXTENSION);

    if ($extension) {
        $namaTanpaEkstensi = pathinfo($namaBaru, PATHINFO_FILENAME);
        $namaTanpaEkstensi = trim($namaTanpaEkstensi);

        if ($namaTanpaEkstensi === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nama file tidak boleh kosong.',
            ], 422);
        }

        $namaBaru = $namaTanpaEkstensi . '.' . $extension;
    }

    if ($namaBaru === $namaLama) {
        return response()->json([
            'success' => true,
            'message' => 'Nama file tidak mengalami perubahan.',
            'nama_file' => $namaLama,
        ]);
    }

    $dokumentasi->nama_file = $namaBaru;
    $dokumentasi->save();

    LogHelper::record(
        'edit_upload',
        $dokumentasi->id,
        'Mengubah nama file dari "' . $namaLama . '" menjadi "' . $namaBaru . '"'
    );

    return response()->json([
        'success' => true,
        'message' => 'Nama file berhasil diperbarui.',
        'nama_file' => $dokumentasi->nama_file,
    ], 200);
}
    /*
    |--------------------------------------------------------------------------
    | DELETE FILE
    |--------------------------------------------------------------------------
    */
    public function destroyFile($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        $folderId = $dokumentasi->folder_id;
        $namaFile = $dokumentasi->nama_file;

        if (
            $dokumentasi->path_file &&
            Storage::disk('public')->exists(
                $dokumentasi->path_file
            )
        ) {
            Storage::disk('public')->delete(
                $dokumentasi->path_file
            );
        }

        LogHelper::record(
            'delete',
            $dokumentasi->id,
            'Menghapus file ' . $namaFile
        );

        $dokumentasi->delete();

        return redirect()
            ->route(
                'petugas.folder.show',
                ['folder' => $folderId]
            )
            ->with(
                'success',
                'File berhasil dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM FOLDER KE PIMPINAN
    |--------------------------------------------------------------------------
    */
    public function kirimPimpinan(
        Request $request,
        $folderId
    ) {
        $request->validate([
            'pimpinan_id' => 'required|exists:users,id',
        ]);

        $folder = FolderDokumentasi::with(
            'dokumentasi'
        )->findOrFail($folderId);

        $pimpinan = User::findOrFail(
            $request->pimpinan_id
        );

        $token = Str::random(40);

        /*
        |--------------------------------------------------------------------------
        | BUAT / UPDATE DISPOSISI
        |--------------------------------------------------------------------------
        */
        DisposisiPimpinan::updateOrCreate(
            [
                'folder_id'   => $folder->id,
                'pimpinan_id' => $pimpinan->id,
            ],
            [
                'token'         => $token,
                'status_review' => 'pending',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | KIRIM WHATSAPP
        |--------------------------------------------------------------------------
        */
        if (!empty($pimpinan->no_hp)) {

            $magicUrl = route(
                'pimpinan.kurasi.wa',
                $token
            );

            try {

                $this->fonnteService->sendMagicLink(
                    $pimpinan->no_hp,
                    $pimpinan->name,
                    $folder,
                    $magicUrl
                );

            } catch (\Exception $e) {

                // Tidak menggagalkan proses disposisi.
            }
        }

        /*
        |--------------------------------------------------------------------------
        | LOG AKTIVITAS
        |--------------------------------------------------------------------------
        */
        LogHelper::record(
            'selected',
            null,
            'Berhasil mengirimkan folder "' .
            $folder->nama_folder .
            '" ke menu Kurasi Pimpinan (' .
            $pimpinan->name .
            ')'
        );

        return back()->with(
            'success',
            'Folder berhasil dikirim ke menu Kurasi Pimpinan ' .
            $pimpinan->name .
            '!'
        );
    }
}