<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Http\Request;

class BucketController extends Controller
{
    public function index()
    {
        $buckets = Bucket::with(['folders.files'])
            ->withCount('folders')
            ->orderBy('id_bucket')
            ->get();

        $totalBuckets = Bucket::count();
        $totalFolders = Folder::count();
        $totalFiles = StoredFile::count();

        $totalStorage = $this->formatBytes(
            (int) StoredFile::sum('ukuran_bytes')
        );

        return view('dashboard.index', compact(
            'buckets',
            'totalBuckets',
            'totalFolders',
            'totalFiles',
            'totalStorage'
        ));
    }

    private function formatBytes($bytes)
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $index = (int) floor(log($bytes, 1024));
        $index = min($index, count($units) - 1);

        return round($bytes / pow(1024, $index), 2) . ' ' . $units[$index];
    }
}