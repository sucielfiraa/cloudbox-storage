
@extends('layouts.app')

@section('content')

<div class="page-content">

    {{-- HEADER BUCKET --}}
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <span>{{ $bucket->nama_bucket }}</span>
            </div>

            <h1>{{ $bucket->nama_bucket }}</h1>

            <p>
                {{ $bucket->deskripsi ?: 'Kelola folder dan file di dalam bucket ini.' }}
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- STATISTIK BUCKET --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-folder"></i>
            </div>
            <div>
                <p>Total Folder</p>
                <h3>{{ $folders->count() }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-file"></i>
            </div>
            <div>
                <p>Total File</p>
                <h3>{{ $folders->sum(fn($folder) => $folder->files->count()) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <div>
                <p>Total Penyimpanan</p>
                <h3>
                    {{ number_format($folders->flatMap->files->sum('ukuran_bytes') / 1048576, 2) }}
                    MB
                </h3>
            </div>
        </div>

    </div>

    {{-- PENCARIAN FILE --}}
    <div class="content-card search-section">

        <form action="{{ route('files.search') }}" method="GET" class="search-form">

            <input
                type="hidden"
                name="bucket"
                value="{{ $bucket->id_bucket }}"
            >

            <input
                type="text"
                name="q"
                value="{{ $searchQuery ?? '' }}"
                placeholder="Cari nama file..."
                required
            >

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>

        </form>

    </div>

    {{-- HASIL PENCARIAN --}}
    @if(!empty($searchQuery))

        <div class="content-card">

            <div class="section-header">
                <div>
                    <h2>Hasil Pencarian</h2>
                    <p>
                        Hasil pencarian untuk "{{ $searchQuery }}"
                    </p>
                </div>

                <a
                    href="{{ route('buckets.show', $bucket->id_bucket) }}"
                    class="btn btn-secondary"
                >
                    Reset
                </a>
            </div>

            @forelse($searchResults as $result)

                <div class="file-item">

                    <div class="file-info">
                        <i class="fa-solid fa-file"></i>

                        <div>
                            <strong>{{ $result->nama_file }}</strong>
                            <p>
                                Folder: {{ $result->folder->nama_folder }}
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('files.download', $result->id_file) }}"
                        class="btn btn-primary"
                    >
                        <i class="fa-solid fa-download"></i>
                        Unduh
                    </a>

                </div>

            @empty

                <div class="empty-state">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h3>File tidak ditemukan</h3>
                    <p>Coba gunakan kata kunci lainnya.</p>
                </div>

            @endforelse

        </div>

    @endif

    {{-- DAFTAR FOLDER --}}
    <div class="content-card">

        <div class="section-header">

            <div>
                <h2>Folder Saya</h2>
                <p>Kelola folder dan file dalam bucket ini.</p>
            </div>

            <button
                type="button"
                class="btn btn-primary"
                onclick="openModal('folderModal')"
            >
                <i class="fa-solid fa-folder-plus"></i>
                Buat Folder
            </button>

        </div>

        @if($folders->isEmpty())

            <div class="empty-state">
                <i class="fa-solid fa-folder-open"></i>
                <h3>Belum ada folder</h3>
                <p>Buat folder pertama untuk mulai menyimpan file.</p>
            </div>

        @else

            <div class="folder-grid">

                @foreach($folders as $folder)

                    <div class="folder-card">

                        <div class="folder-card-header">

                            <div class="folder-icon">
                                <i class="fa-solid fa-folder"></i>
                            </div>

                            <div class="dropdown">

                                <button
                                    type="button"
                                    class="dropdown-toggle"
                                    onclick="toggleDropdown('folderDropdown{{ $folder->id_folder }}')"
                                >
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>

                                <div
                                    class="dropdown-menu"
                                    id="folderDropdown{{ $folder->id_folder }}"
                                >

                                    <form
                                        action="{{ route('folders.destroy', $folder->id_folder) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus folder beserta seluruh file dan subfolder di dalamnya?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="dropdown-delete">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus Folder
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                        <div class="folder-details">

                            <h3>{{ $folder->nama_folder }}</h3>

                            @if($folder->id_folder_induk)
                                <p>
                                    Subfolder dari:
                                    {{ $folder->parent->nama_folder ?? 'Folder induk' }}
                                </p>
                            @else
                                <p>Folder utama</p>
                            @endif

                            <span>
                                {{ $folder->files->count() }}
                                file
                            </span>

                        </div>

                        {{-- UPLOAD FILE --}}
                        <form
                            action="{{ route('files.upload') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="upload-form"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="id_folder"
                                value="{{ $folder->id_folder }}"
                            >

                            <label for="files{{ $folder->id_folder }}">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                Pilih File
                            </label>

                            <input
                                type="file"
                                name="files[]"
                                id="files{{ $folder->id_folder }}"
                                multiple
                                required
                            >

                            <button type="submit" class="btn btn-primary btn-small">
                                Unggah
                            </button>

                        </form>

                        {{-- DAFTAR FILE --}}
                        <div class="folder-files">

                            <h4>
                                <i class="fa-solid fa-file-lines"></i>
                                File dalam Folder
                            </h4>

                            @forelse($folder->files as $file)

                                <div class="file-item">

                                    <div class="file-info">

                                        <div class="file-icon">
                                            <i class="fa-solid fa-file"></i>
                                        </div>

                                        <div class="file-name">

                                            <strong title="{{ $file->nama_file }}">
                                                {{ $file->nama_file }}
                                            </strong>

                                            <small>
                                                {{ number_format($file->ukuran_bytes / 1024, 2) }}
                                                KB
                                            </small>

                                        </div>

                                    </div>

                                    <div class="file-actions">

                                        <a
                                            href="{{ route('files.download', $file->id_file) }}"
                                            title="Unduh file"
                                        >
                                            <i class="fa-solid fa-download"></i>
                                        </a>

                                        <form
                                            action="{{ route('files.destroy', $file->id_file) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus file ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" title="Hapus file">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            @empty

                                <p class="empty-file">
                                    Belum ada file di folder ini.
                                </p>

                            @endforelse

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</div>

{{-- MODAL BUAT FOLDER --}}
<div class="modal-overlay" id="folderModal">

    <div class="modal">

        <div class="modal-header">

            <div>
                <h2>Buat Folder Baru</h2>
                <p>Tambahkan folder ke dalam bucket ini.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('folderModal')"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <form action="{{ route('folders.store') }}" method="POST">

            @csrf

            <input
                type="hidden"
                name="id_bucket"
                value="{{ $bucket->id_bucket }}"
            >

            <div class="form-group">

                <label for="nama_folder">Nama Folder</label>

                <input
                    type="text"
                    name="nama_folder"
                    id="nama_folder"
                    placeholder="Contoh: Dokumen Kuliah"
                    maxlength="150"
                    required
                >

            </div>

            <div class="form-group">

                <label for="id_folder_induk">Folder Induk</label>

                <select name="id_folder_induk" id="id_folder_induk">

                    <option value="">Folder Utama</option>

                    @foreach($folders as $parentFolder)

                        <option value="{{ $parentFolder->id_folder }}">
                            {{ $parentFolder->nama_folder }}
                        </option>

                    @endforeach

                </select>

                <small>
                    Pilih folder induk jika ingin membuat subfolder.
                </small>

            </div>

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal('folderModal')"
                >
                    Batal
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-folder-plus"></i>
                    Simpan Folder
                </button>

            </div>

        </form>

    </div>

</div>

@endsection