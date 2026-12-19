<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\DisposisiPimpinan;
use App\Models\Dokumentasi;
use App\Models\FolderDokumentasi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Query dasar kegiatan milik pimpinan yang login
     * yang MASIH memiliki folder dokumentasi.
     *
     * Kegiatan tanpa folder (misalnya folder sudah dihapus)
     * tidak ditampilkan lagi di dashboard, sehingga tidak
     * menimbulkan link ke halaman seleksi yang menghasilkan 404.
     */
    private function kegiatanAktif($pimpinanId)
    {
        return Kegiatan::where('pimpinan_id', $pimpinanId)
            ->whereHas('folder');
    }

    /**
     * Dashboard pimpinan.
     * Hanya menampilkan kegiatan yang ditujukan
     * kepada pimpinan yang sedang login.
     */
    public function index()
    {
        $pimpinanId = Auth::id();

        $folderIds = FolderDokumentasi::whereHas(
            'kegiatan',
            function ($query) use ($pimpinanId) {
                $query->where('pimpinan_id', $pimpinanId);
            }
        )->pluck('id');

        $totalKegiatan = $this->kegiatanAktif($pimpinanId)->count();

        $totalFolder = $folderIds->count();

        $totalFoto = Dokumentasi::whereIn('folder_id', $folderIds)
            ->where('tipe_file', 'foto')
            ->count();

        $totalVideo = Dokumentasi::whereIn('folder_id', $folderIds)
            ->where('tipe_file', 'video')
            ->count();

        $totalBerkas = $totalFoto + $totalVideo;

        $kegiatanTerbaru = $this->kegiatanAktif($pimpinanId)
            ->withCount('dokumentasi')
            ->with(['folder', 'createdBy'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('pimpinan.dashboard', compact(
            'totalKegiatan',
            'totalFolder',
            'totalFoto',
            'totalVideo',
            'totalBerkas',
            'kegiatanTerbaru'
        ));
    }

    /**
     * Daftar folder untuk halaman Kurasi.
     * Hanya mengambil folder yang kegiatan induknya
     * ditujukan kepada pimpinan yang sedang login.
     */
    public function kegiatan(Request $request)
    {
        $pimpinanId = Auth::id();

        $foldersQuery = FolderDokumentasi::query()
            ->whereHas('kegiatan', function ($query) use ($pimpinanId) {
                $query->where('pimpinan_id', $pimpinanId);
            })
            ->with([
                'kegiatan',
                'dokumentasi',
                'disposisi',
            ]);

        if ($request->filled('kegiatan_id')) {
            $foldersQuery->where(
                'kegiatan_id',
                $request->integer('kegiatan_id')
            );
        }

        $folders = $foldersQuery
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return view('pimpinan.seleksi.index', compact('folders'));
    }

    /**
     * Daftar dokumentasi milik kegiatan
     * yang ditujukan kepada pimpinan yang login.
     */
    public function dokumentasi()
    {
        $pimpinanId = Auth::id();

        $files = Dokumentasi::whereHas(
                'folder.kegiatan',
                function ($query) use ($pimpinanId) {
                    $query->where('pimpinan_id', $pimpinanId);
                }
            )
            ->with([
                'folder.kegiatan',
                'uploader',
            ])
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->get();

        return view('pimpinan.dokumentasi', compact('files'));
    }

    /**
     * Halaman laporan.
     */
    public function laporan()
    {
        return view('pimpinan.laporan');
    }

    /**
     * Mengambil dokumentasi untuk modal detail melalui AJAX.
     */
    public function getFiles($id)
    {
        $pimpinanId = Auth::id();

        $kegiatan = Kegiatan::where(
            'pimpinan_id',
            $pimpinanId
        )
            ->with('folder.dokumentasi')
            ->findOrFail($id);

        $folderIds = FolderDokumentasi::where(
            'kegiatan_id',
            $kegiatan->id
        )->pluck('id');

        $files = Dokumentasi::whereIn('folder_id', $folderIds)
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->get();

        $html = view(
            'pimpinan.partials.modal_files',
            compact('kegiatan', 'files')
        )->render();

        return response()->json([
            'html' => $html,
        ]);
    }

    /**
     * Menghapus satu folder beserta dokumentasinya.
     * Folder hanya dapat dihapus oleh pimpinan
     * yang dituju oleh kegiatan terkait.
     */
    public function destroyFolder($id)
    {
        $pimpinanId = Auth::id();

        // Pastikan folder terhubung dengan kegiatan
        // milik pimpinan yang sedang login.
        $folder = FolderDokumentasi::query()
            ->where('id', $id)
            ->whereHas('kegiatan', function ($query) use ($pimpinanId) {
                $query->where('pimpinan_id', $pimpinanId);
            })
            ->first();

        if (!$folder) {
            return redirect()
                ->route('pimpinan.kurasi.index')
                ->with(
                    'error',
                    'Folder tidak ditemukan atau bukan milik kegiatan Anda.'
                );
        }

        // Ambil dokumentasi sebelum menghapus record.
        $files = Dokumentasi::where(
            'folder_id',
            $folder->id
        )->get();

        // Simpan path file fisik.
        $filePaths = $files
            ->map(function ($file) {
                return $file->path_file ?? $file->path ?? null;
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        $kegiatanId = $folder->kegiatan_id;

        // Hapus record database dalam satu transaksi.
        DB::transaction(function () use ($folder, $files, $kegiatanId) {
            foreach ($files as $file) {
                $file->delete();
            }

            DisposisiPimpinan::where(
                'folder_id',
                $folder->id
            )->delete();

            $folder->delete();

            // Jika kegiatan sudah tidak punya folder lagi, hapus juga
            // kegiatannya agar tidak menjadi data yatim di sisi petugas.
            $masihAdaFolder = FolderDokumentasi::where(
                'kegiatan_id',
                $kegiatanId
            )->exists();

            if (!$masihAdaFolder) {
                Kegiatan::where('id', $kegiatanId)->delete();
            }
        });

        // Hapus file fisik setelah transaksi database berhasil.
        foreach ($filePaths as $path) {
            $normalizedPath = preg_replace('#^public/#', '', $path);

            if (\App\Support\MediaAccess::exists($normalizedPath)) {
                \App\Support\MediaAccess::deleteFile($normalizedPath);
            }
        }

        return redirect()
            ->route('pimpinan.kurasi.index')
            ->with(
                'success',
                'Folder dan dokumentasinya berhasil dihapus.'
            );
    }

    /**
     * Menghapus kegiatan beserta folder dan dokumentasi.
     * Hanya kegiatan milik pimpinan yang login yang bisa dihapus.
     */
    public function destroy($id)
    {
        $pimpinanId = Auth::id();

        $kegiatan = Kegiatan::where(
            'pimpinan_id',
            $pimpinanId
        )->findOrFail($id);

        // Kumpulkan path file sebelum record dihapus.
        $folders = FolderDokumentasi::where(
            'kegiatan_id',
            $kegiatan->id
        )->get();

        $filePaths = [];

        foreach ($folders as $folder) {
            $files = Dokumentasi::where(
                'folder_id',
                $folder->id
            )->get();

            foreach ($files as $file) {
                $path = $file->path_file ?? $file->path ?? null;

                if ($path) {
                    $filePaths[] = $path;
                }
            }
        }

        // Hapus record database dalam satu transaksi.
        DB::transaction(function () use ($kegiatan, $folders) {
            foreach ($folders as $folder) {
                Dokumentasi::where(
                    'folder_id',
                    $folder->id
                )->delete();

                DisposisiPimpinan::where(
                    'folder_id',
                    $folder->id
                )->delete();

                $folder->delete();
            }

            $kegiatan->delete();
        });

        // Hapus file fisik setelah transaksi berhasil.
        foreach (array_unique($filePaths) as $path) {
            $normalizedPath = preg_replace('#^public/#', '', $path);

            if (\App\Support\MediaAccess::exists($normalizedPath)) {
                \App\Support\MediaAccess::deleteFile($normalizedPath);
            }
        }

        return redirect()
            ->route('pimpinan.dashboard')
            ->with(
                'success',
                'Kegiatan dan seluruh berkas berhasil dihapus.'
            );
    }
}