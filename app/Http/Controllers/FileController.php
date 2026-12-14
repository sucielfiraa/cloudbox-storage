<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_folder' => 'required|exists:folders,id_folder',
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|max:20480',
        ], [
            'files.required' => 'Pilih minimal satu file untuk diunggah.',
            'files.*.max' => 'Ukuran setiap file maksimal 20 MB.',
        ]);

        $folder = Folder::findOrFail($validated['id_folder']);

        $uploadedPaths = [];

        try {
            foreach ($request->file('files') as $uploadedFile) {
                $originalName = $uploadedFile->getClientOriginalName();

                $extension = $uploadedFile->getClientOriginalExtension();

                $storedName = Str::uuid() . (
                    $extension ? '.' . $extension : ''
                );

                $directory = 'buckets/' . $folder->id_bucket
                    . '/folders/' . $folder->id_folder;

                $path = $uploadedFile->storeAs(
                    $directory,
                    $storedName,
                    'bucket_storage'
                );

                if (!$path) {
                    throw new \RuntimeException('File gagal disimpan.');
                }

                $uploadedPaths[] = $path;

                StoredFile::create([
                    'id_folder' => $folder->id_folder,
                    'nama_file' => $originalName,
                    'nama_file_simpan' => $storedName,
                    'path_file' => $path,
                    'ekstensi' => $extension,
                    'mime_type' => $uploadedFile->getMimeType(),
                    'ukuran_bytes' => $uploadedFile->getSize(),
                ]);
            }
        } catch (Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('bucket_storage')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('buckets.show', $folder->id_bucket)
            ->with('success', 'File berhasil diunggah.');
    }

    public function download(StoredFile $file)
{
    $disk = Storage::disk('bucket_storage');

    if (!$disk->exists($file->path_file)) {
        abort(404, 'File tidak ditemukan di penyimpanan.');
    }

    return response()->download(
        $disk->path($file->path_file),
        $file->nama_file
    );
}

    public function destroy(StoredFile $file)
    {
        Storage::disk('bucket_storage')->delete($file->path_file);

        $bucketId = $file->folder->id_bucket;

        $file->delete();

        return redirect()
            ->route('buckets.show', $bucketId)
            ->with('success', 'File berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => 'required|string|max:255',
            'bucket' => 'required|exists:buckets,id_bucket',
        ]);

        $bucket = Bucket::findOrFail($validated['bucket']);

        return redirect()->route('buckets.show', [
            'bucket' => $bucket->id_bucket,
            'q' => $validated['q'],
        ]);
    }
}