<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BucketController extends Controller
{
    public function index()
    {
        $buckets = Bucket::with(['folders.files'])
            ->withCount('folders')
            ->orderBy('id_bucket')
            ->get();
        return view('dashboard.index', compact('buckets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bucket' => 'required|string|max:100|unique:buckets,nama_bucket',
            'deskripsi' => 'nullable|string',
        ]);

        Bucket::create($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Bucket berhasil dibuat.');
    }

    public function show(Bucket $bucket, Request $request)
    {
        $folders = Folder::where('id_bucket', $bucket->id_bucket)
            ->with(['files', 'parent'])
            ->orderBy('nama_folder')
            ->get();

        $searchQuery = $request->query('q');

        $searchResults = collect();

        if ($searchQuery) {
            $searchResults = StoredFile::whereHas('folder', function ($query) use ($bucket) {
                $query->where('id_bucket', $bucket->id_bucket);
            })
                ->where('nama_file', 'ILIKE', '%' . $searchQuery . '%')
                ->with('folder')
                ->orderBy('nama_file')
                ->get();
        }

        return view('buckets.show', compact(
            'bucket',
            'folders',
            'searchQuery',
            'searchResults'
        ));
    }

    public function destroy(Bucket $bucket)
    {
        $folders = Folder::where('id_bucket', $bucket->id_bucket)
            ->with('files')
            ->get();

        foreach ($folders as $folder) {
            foreach ($folder->files as $file) {
                Storage::disk('bucket_storage')->delete($file->path_file);
            }
        }

        $bucket->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Bucket dan seluruh isinya berhasil dihapus.');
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