<?php

namespace App\Http\Controllers;

use App\Models\DisposisiPimpinan;
use App\Models\Dokumentasi;
use App\Support\MediaAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Satu-satunya jalur penyajian berkas dokumentasi.
 * Berkas di storage publik tidak boleh diakses langsung lewat URL /storage.
 */
class MediaController extends Controller
{
    /** Tampilkan berkas inline (gambar/video) untuk pengguna yang berhak. */
    public function show(Request $request, $id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        // 404 (bukan 403) agar keberadaan ID berkas tidak bisa ditebak.
        abort_unless(
            $request->user() && MediaAccess::canView($request->user(), $dokumentasi),
            404
        );

        return $this->inlineResponse($dokumentasi);
    }

    /** Unduh berkas untuk pengguna yang berhak. */
    public function download(Request $request, $id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        abort_unless(
            $request->user() && MediaAccess::canView($request->user(), $dokumentasi),
            404
        );

        $physical = $this->physical($dokumentasi);

        $downloadName = basename($dokumentasi->nama_file ?: $physical);

        return response()->download($physical, $downloadName);
    }

    /**
     * Berkas untuk halaman kurasi publik (akses lewat token disposisi).
     * Hanya berkas yang berada di folder milik token tersebut yang disajikan.
     */
    public function kurasi(string $token, $id)
    {
        $disposisi = DisposisiPimpinan::findByActiveTokenOrFail($token);

        $dokumentasi = Dokumentasi::where('folder_id', $disposisi->folder_id)
            ->findOrFail($id);

        return $this->inlineResponse($dokumentasi);
    }

    private function inlineResponse(Dokumentasi $dokumentasi)
    {
        $physical = $this->physical($dokumentasi);

        return response()->file($physical, [
            'Content-Type' => File::mimeType($physical) ?: 'application/octet-stream',
        ]);
    }

    private function physical(Dokumentasi $dokumentasi): string
    {
        $physical = MediaAccess::physicalPath($dokumentasi->path_file ?? $dokumentasi->path ?? null);

        abort_if($physical === null, 404, 'File fisik tidak ditemukan.');

        return $physical;
    }
}
