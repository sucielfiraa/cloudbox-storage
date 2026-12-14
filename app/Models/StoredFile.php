<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoredFile extends Model
{
    protected $table = 'files';
    protected $primaryKey = 'id_file';

    public $timestamps = false;

    protected $fillable = [
        'id_folder',
        'nama_file',
        'nama_file_simpan',
        'path_file',
        'ekstensi',
        'mime_type',
        'ukuran_bytes',
    ];

    protected $casts = [
        'ukuran_bytes' => 'integer',
        'diunggah_pada' => 'datetime',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(
            Folder::class,
            'id_folder',
            'id_folder'
        );
    }
}