<?php
namespace App\Http\Controllers\Petugas;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\FolderDokumentasi;
use App\Models\Dokumentasi;
use App\Models\User;
class DashboardController extends Controller
{
    public function index()
    {
        $listPimpinan = User::where('role', 'pimpinan')->get();
        $totalKegiatan = Kegiatan::count();
        $totalFolder = FolderDokumentasi::count();
        $totalFoto = Dokumentasi::where('tipe_file', 'foto')->count();
        $totalVideo = Dokumentasi::where('tipe_file', 'video')->count();
        $kegiatanTerbaru = Kegiatan::latest()->take(5)->get();
        $folderTerbaru = FolderDokumentasi::with('kegiatan')->latest()->take(6)->get();
        $folders = FolderDokumentasi::with(['kegiatan', 'dokumentasi'])->latest()->get();
        $recentFiles = Dokumentasi::with(['folder.kegiatan'])->latest()->take(8)->get();
        $totalBytes = (float) Dokumentasi::sum('ukuran_file');
        $storageMB = $totalBytes / 1048576;
        $storageUsed = $storageMB;
        $uploadHariIni = Dokumentasi::where(function ($query) {
            $query->whereDate('created_at', today())
                ->orWhereDate('uploaded_at', today());
        })->count();
        return view('petugas.dashboardpetugas', compact(
            'listPimpinan',
            'totalKegiatan',
            'totalFolder',
            'totalFoto',
            'totalVideo',
            'kegiatanTerbaru',
            'folderTerbaru',
            'folders',
            'recentFiles',
            'totalBytes',
            'storageMB',
            'storageUsed',
            'uploadHariIni'
        ));
    }
}
