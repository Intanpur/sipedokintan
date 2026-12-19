<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisposisiPimpinan extends Model
{
    use HasFactory;

    protected $table = 'disposisi_pimpinan';

    protected $fillable = [
        'folder_id',
        'pimpinan_id',
        'token',
        'token_expires_at',
        'status_review',
        'catatan_pimpinan',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];

    public function folder()
    {
        return $this->belongsTo(FolderDokumentasi::class, 'folder_id');
    }

    public function pimpinan()
    {
        return $this->belongsTo(User::class, 'pimpinan_id');
    }

    /** Waktu kedaluwarsa baru untuk token kurasi (dihitung dari sekarang). */
    public static function newTokenExpiry(): \Illuminate\Support\Carbon
    {
        return now()->addDays((int) config('services.kurasi.token_ttl_days', 14));
    }

    /**
     * Cari disposisi berdasarkan token kurasi.
     * 404 jika token tidak ada, 410 jika sudah kedaluwarsa.
     */
    public static function findByActiveTokenOrFail(string $token): self
    {
        $disposisi = static::where('token', $token)->first();

        abort_if($disposisi === null, 404);

        abort_if(
            $disposisi->token_expires_at === null || $disposisi->token_expires_at->isPast(),
            410,
            'Tautan kurasi sudah kedaluwarsa. Minta petugas mengirim ulang tautan.'
        );

        return $disposisi;
    }
}
