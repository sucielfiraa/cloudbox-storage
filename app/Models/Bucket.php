<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bucket extends Model
{
    protected $table = 'buckets';
    protected $primaryKey = 'id_bucket';

    public $timestamps = false;

    protected $fillable = [
        'nama_bucket',
        'deskripsi',
    ];

    public function folders(): HasMany
    {
        return $this->hasMany(
            Folder::class,
            'id_bucket',
            'id_bucket'
        );
    }
}