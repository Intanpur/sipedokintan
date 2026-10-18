<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index()
    {
        $files = Dokumentasi::with([
                    'uploader',
                    'folder',
                    'editor',
                    'approver'
                ])
                ->latest()
                ->get();

        // Hitung ukuran file fisik secara otomatis jika kolom ukuran di DB masih null/0
        foreach ($files as $file) {
            if (empty($file->ukuran) || $file->ukuran == 0) {
                $rawPath = $file->path_file ?? $file->path ?? '';
                $cleanPath = ltrim(str_replace('public/', '', $rawPath), '/');

                if (!empty($cleanPath) && Storage::disk('public')->exists($cleanPath)) {
                    $file->ukuran = Storage::disk('public')->size($cleanPath);
                }
            }
        }

        return view('admin.dokumentasi.index', compact('files'));
    }

    public function show($id)
    {
        $file = Dokumentasi::with([
                    'uploader',
                    'folder',
                    'activityLogs'
                ])
                ->findOrFail($id);

        // Hitung ukuran file jika di DB masih null/0
        if (empty($file->ukuran) || $file->ukuran == 0) {
            $rawPath = $file->path_file ?? $file->path ?? '';
            $cleanPath = ltrim(str_replace('public/', '', $rawPath), '/');

            if (!empty($cleanPath) && Storage::disk('public')->exists($cleanPath)) {
                $file->ukuran = Storage::disk('public')->size($cleanPath);
            }
        }

        return view('admin.dokumentasi.show', compact('file'));
    }

    public function destroy($id)
    {
        $file = Dokumentasi::findOrFail($id);

        // Hapus file fisik secara aman menggunakan Storage Facade
        $rawPath = $file->path_file ?? $file->path ?? '';
        $cleanPath = ltrim(str_replace('public/', '', $rawPath), '/');

        if (!empty($cleanPath) && Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }

        $file->delete();

        return back()->with('success', 'Dokumentasi berhasil dihapus');
    }
}