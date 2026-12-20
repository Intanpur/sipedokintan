<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index()
    {
        // Hanya tampilkan kegiatan yang folder & berkasnya masih ada (belum dihapus)
        $kegiatan = Kegiatan::with(['createdBy', 'folder.dokumentasi'])
            ->whereHas('folder.dokumentasi')
            ->latest()
            ->get();

        // Hitung statistik dari data yang benar-benar masih ada
        $totalKegiatan = $kegiatan->count();

        $totalUpload = $kegiatan->sum(function ($item) {
            return $item->folder?->dokumentasi?->count() ?? 0;
        });

        // Download: hanya hitung log dari berkas yang masih ada
        $dokumentasiIds = $kegiatan
            ->flatMap(fn ($item) => $item->folder?->dokumentasi?->pluck('id') ?? collect())
            ->values();

        $totalDownload = ActivityLog::where('activity', 'download')
            ->whereIn('dokumentasi_id', $dokumentasiIds)
            ->count();

        return view('admin.kegiatan.index', compact(
            'kegiatan',
            'totalKegiatan',
            'totalUpload',
            'totalDownload'
        ));
    }

    public function show($id)
    {
        // Jika kegiatan/folder sudah dihapus petugas atau pimpinan, tampilkan 404
        $kegiatan = Kegiatan::with([
            'createdBy',
            'folder.uploader',
            'folder.dokumentasi.uploader',
        ])
            ->whereHas('folder')
            ->findOrFail($id);

        $folder = $kegiatan->folder;

        // Hitung ukuran file otomatis jika kolom 'ukuran' / 'ukuran_file' kosong atau 0
        if ($folder && $folder->dokumentasi) {
            foreach ($folder->dokumentasi as $doc) {
                $ukuranVal = $doc->ukuran_file ?? $doc->ukuran ?? 0;

                if (empty($ukuranVal) || $ukuranVal == 0) {
                    $rawPath   = $doc->path_file ?? $doc->path ?? '';
                    $cleanPath = ltrim(preg_replace('#^public/#', '', $rawPath), '/');

                    if (!empty($cleanPath) && \App\Support\MediaAccess::exists($cleanPath)) {
                        $doc->ukuran_file = \App\Support\MediaAccess::fileSize($cleanPath);
                    }
                }
            }
        }

        // ID berkas yang masih ada
        $dokumentasiIds = $folder?->dokumentasi?->pluck('id')->toArray() ?? [];

        // Log aktivitas hanya untuk berkas yang masih ada
        $logs = ActivityLog::whereIn('dokumentasi_id', $dokumentasiIds)
            ->with(['user', 'dokumentasi'])
            ->latest()
            ->get();

        return view('admin.kegiatan.show', compact('kegiatan', 'folder', 'logs'));
    }
}