<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FolderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_bucket' => 'required|exists:buckets,id_bucket',
            'id_folder_induk' => 'nullable|exists:folders,id_folder',
            'nama_folder' => 'required|string|max:150',
        ]);

        $bucket = Bucket::findOrFail($validated['id_bucket']);

        $parentId = $validated['id_folder_induk'] ?? null;

        if ($parentId) {
            $parent = Folder::findOrFail($parentId);

            if ($parent->id_bucket != $bucket->id_bucket) {
                return back()->with('error', 'Folder induk tidak sesuai dengan bucket.');
            }
        }

        $duplicate = DB::table('folders')
            ->where('id_bucket', $bucket->id_bucket)
            ->whereRaw('LOWER(nama_folder) = LOWER(?)', [
                $validated['nama_folder']
            ])
            ->when(
                $parentId,
                fn ($query) => $query->where('id_folder_induk', $parentId),
                fn ($query) => $query->whereNull('id_folder_induk')
            )
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with('error', 'Nama folder sudah digunakan pada lokasi tersebut.');
        }

        Folder::create([
            'id_bucket' => $bucket->id_bucket,
            'id_folder_induk' => $parentId,
            'nama_folder' => $validated['nama_folder'],
        ]);

        return redirect()
            ->route('buckets.show', $bucket)
            ->with('success', 'Folder berhasil dibuat.');
    }

    public function destroy(Folder $folder)
    {
        $bucketId = $folder->id_bucket;

        $folderIds = [$folder->id_folder];

        // Mengumpulkan seluruh subfolder.
        for ($i = 0; $i < count($folderIds); $i++) {
            $children = Folder::where(
                'id_folder_induk',
                $folderIds[$i]
            )->pluck('id_folder')->toArray();

            foreach ($children as $childId) {
                if (!in_array($childId, $folderIds)) {
                    $folderIds[] = $childId;
                }
            }
        }

        // Hapus file fisik dari storage.
        $files = DB::table('files')
            ->whereIn('id_folder', $folderIds)
            ->get();

        foreach ($files as $file) {
            Storage::disk('bucket_storage')->delete($file->path_file);
        }

        // Hapus folder utama. Foreign key cascade menghapus turunannya.
        $folder->delete();

        return redirect()
            ->route('buckets.show', $bucketId)
            ->with('success', 'Folder dan seluruh isinya berhasil dihapus.');
    }
}