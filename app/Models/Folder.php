<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Folder extends Model
{
    protected $table = 'folders';
    protected $primaryKey = 'id_folder';

    public $timestamps = false;

    protected $fillable = [
        'id_bucket',
        'id_folder_induk',
        'nama_folder',
    ];

    public function bucket(): BelongsTo
    {
        return $this->belongsTo(
            Bucket::class,
            'id_bucket',
            'id_bucket'
        );
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Folder::class,
            'id_folder_induk',
            'id_folder'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            Folder::class,
            'id_folder_induk',
            'id_folder'
        );
    }

    public function files(): HasMany
    {
        return $this->hasMany(
            StoredFile::class,
            'id_folder',
            'id_folder'
        );
    }
}