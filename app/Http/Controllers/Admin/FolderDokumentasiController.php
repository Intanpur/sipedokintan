<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ZipArchive;

class FolderDokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $query = FolderDokumentasi::with([
            'kegiatan',
            'user'
        ])
        ->withCount([
            'dokumentasi as foto_count' => function ($q) {
                $q->where('tipe_file', 'foto');
            },
            'dokumentasi as video_count' => function ($q) {
                $q->where('tipe_file', 'video');
            }
        ]);

        // 1. Filter Pencarian (Nama Folder, Kegiatan, atau Petugas)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_folder', 'like', '%' . $request->search . '%')
                ->orWhereHas('kegiatan', function ($k) use ($request) {
                    $k->where('nama_kegiatan', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('user', function ($u) use ($request) {
                    $u->where('name', 'like', '%' . $request->search . '%');
                });
            });
        }

        // 2. Filter Status (Aman walau kolom status belum dimigrasi di DB)
        if ($request->filled('status') && Schema::hasColumn('folder_dokumentasi', 'status')) {
            if ($request->status === 'proses') {
                // Menggabungkan alur proses jika ada data dari workflow terdahulu
                $query->whereIn('status', ['proses', 'dikirim_pimpinan', 'dikirim_editor', 'proses_edit']);
            } else {
                $query->where('status', $request->status);
            }
        }

        // 3. Logika Pengurutan
        $sortKey = $request->input('urutkan', $request->input('sort', 'terbaru'));

        switch ($sortKey) {
            case 'terlama':
                $query->oldest();
                break;

            case 'terbanyak':
                $query->withCount('dokumentasi as files_count')
                      ->orderByDesc('files_count');
                break;

            case 'terbaru':
            default:
                $query->latest();
                break;
        }

        // Bawa query string filter di pagination
        $folders = $query->paginate(10)->withQueryString();

        // Statistik Ringkasan Card
        $totalFolder = FolderDokumentasi::count();
        $totalFoto = Dokumentasi::where('tipe_file', 'foto')->count();
        $totalVideo = Dokumentasi::where('tipe_file', 'video')->count();
        $totalUkuranStorage = $this->formatSize(
            Dokumentasi::sum('ukuran_file')
        );

        return view('admin.folder.index', compact(
            'folders',
            'totalFolder',
            'totalFoto',
            'totalVideo',
            'totalUkuranStorage'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_folder' => 'required|string|max:255',
            'kegiatan_id' => 'required|exists:kegiatan,id',
        ]);

        $data = [
            'nama_folder' => $request->nama_folder,
            'kegiatan_id' => $request->kegiatan_id,
            'created_by'  => Auth::id(), // Fallback foreign key creator
            'user_id'     => Auth::id(),
        ];

        // Hanya isi status jika kolomnya ada di tabel
        if (Schema::hasColumn('folder_dokumentasi', 'status')) {
            $data['status'] = 'draft';
        }

        $folder = FolderDokumentasi::create($data);

        if (class_exists(ActivityLog::class)) {
            ActivityLog::create([
                'user_id'  => Auth::id(),
                'activity' => 'Membuat folder baru: ' . $folder->nama_folder,
                'status'   => 'Selesai',
            ]);
        }

        return redirect()->back()->with('success', 'Folder berhasil dibuat!');
    }

    public function show($id)
{
    $folder = FolderDokumentasi::with([
        'kegiatan',
        'user',
        'dokumentasi.uploader'
    ])->findOrFail($id);

    $files = $folder->dokumentasi;
    
    // Hitung jumlah statistik foto & video
    $totalFoto = $files->where('tipe_file', 'foto')->count();
    $totalVideo = $files->where('tipe_file', 'video')->count();

    // Hitung total ukuran file dalam Byte, lalu format ukurannya
    $totalUkuranBytes = $files->sum('ukuran_file');
    $totalUkuranFormatted = $this->formatSize($totalUkuranBytes);

    return view('admin.folder.show', compact(
        'folder', 
        'files', 
        'totalFoto', 
        'totalVideo', 
        'totalUkuranFormatted'
    ));
}
    public function downloadZip(Request $request, $id)
    {
        $type = $request->query('type', 'all');
        $folder = FolderDokumentasi::findOrFail($id);

        $query = Dokumentasi::where('folder_id', $id)->orWhere('folder_dokumentasi_id', $id);
        
        if ($type === 'foto') {
            $query->where('tipe_file', 'foto');
        } elseif ($type === 'video') {
            $query->where('tipe_file', 'video');
        }
        
        $files = $query->get();

        if ($files->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada file untuk diunduh.');
        }

        $zip = new ZipArchive();
        $zipFileName = 'Folder_' . Str::slug($folder->nama_folder) . '_' . $type . '_' . time() . '.zip';
        $zipPath = storage_path('app/public/' . $zipFileName);

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($files as $file) {
                $rawPath = $file->path_file ?? $file->path ?? '';
                $cleanPath = ltrim(str_replace('public/', '', $rawPath), '/');
                $filePath = storage_path('app/public/' . $cleanPath);
                
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file->nama_file ?? basename($filePath));
                }
            }
            $zip->close();
        }

        if (class_exists(ActivityLog::class)) {
            ActivityLog::create([
                'user_id'  => Auth::id(),
                'activity' => 'Mendownload ZIP (' . $type . ') dari folder: ' . $folder->nama_folder,
                'status'   => 'Selesai',
            ]);
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    private function formatSize($size)
    {
        if ($size >= 1073741824) {
            return round($size / 1073741824, 2) . ' GB';
        }

        if ($size >= 1048576) {
            return round($size / 1048576, 2) . ' MB';
        }

        if ($size >= 1024) {
            return round($size / 1024, 2) . ' KB';
        }

        return $size . ' B';
    }
}