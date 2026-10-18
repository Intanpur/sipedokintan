<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Prunable;

class ActivityLog extends Model
{
    use HasFactory, Prunable;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'dokumentasi_id',
        'folder_id',
        'activity',
        'description',
        'ip',
        'device',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Hapus log otomatis yang sudah lebih tua dari 30 hari
     */
    public function prunable()
    {
        return static::where('created_at', '<=', now()->subDays(30));
    }

    /**
     * Relasi ke User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'User Terhapus',
            'role' => '-',
        ]);
    }

    /**
     * Relasi ke Dokumentasi
     */
    public function dokumentasi(): BelongsTo
    {
        // Menghapus default 'File Terhapus/Tidak Ada' agar tidak salah baca saat dokumentasi_id null
        return $this->belongsTo(Dokumentasi::class);
    }

    /**
     * Relasi ke Folder
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(FolderDokumentasi::class, 'folder_id');
    }
}