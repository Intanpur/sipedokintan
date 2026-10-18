<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dokumentasi extends Model
{
    use HasFactory; // <-- Hapus SoftDeletes di sini

    protected $table = 'dokumentasi';

    protected $touches = ['folder'];

    protected $fillable = [
        'folder_id',
        'uploaded_by',
        'assigned_to',
        'selected_by',
        'editor_id',
        'approved_by',
        'tipe_file',
        'nama_file',
        'path_file',
        'file_final_path',
        'instruksi_edit',
        'ukuran_file',
        'status',
        'edited_at',
        'approved_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'edited_at'   => 'datetime',
        'approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function folder()
    {
        return $this->belongsTo(FolderDokumentasi::class, 'folder_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function selectedBy()
    {
        return $this->belongsTo(User::class, 'selected_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getSizeFormattedAttribute()
    {
        $bytes = $this->ukuran_file;

        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        }

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }

    public function getIconAttribute()
    {
        return strtolower($this->tipe_file) == 'video'
            ? 'bi-camera-video-fill'
            : 'bi-image-fill';
    }

    public function getBadgeColorAttribute()
    {
        return strtolower($this->tipe_file) == 'video'
            ? 'primary'
            : 'success';
    }
}