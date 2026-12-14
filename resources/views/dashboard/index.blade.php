@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="welcome-section">
    <div>
        <span class="eyebrow">OVERVIEW STORAGE</span>
        <h1>Selamat datang di CloudBox!</h1>
        <p>Kelola seluruh dokumen akademik dengan lebih mudah dan terorganisir.</p>
    </div>

    <div class="welcome-icon">
        <i class="fa-solid fa-cloud"></i>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-database"></i>
        </div>
        <div>
            <span>Total Bucket</span>
            <h2>{{ $totalBuckets ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fa-solid fa-folder"></i>
        </div>
        <div>
            <span>Total Folder</span>
            <h2>{{ $totalFolders ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-file-lines"></i>
        </div>
        <div>
            <span>Total File</span>
            <h2>{{ $totalFiles ?? 0 }}</h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fa-solid fa-hard-drive"></i>
        </div>
        <div>
            <span>Total Penyimpanan</span>
            <h2>{{ $totalStorage ?? '0 B' }}</h2>
        </div>
    </div>

</div>

<div class="section-heading">
    <div>
        <h2>Bucket Storage</h2>
        <p>Daftar tempat penyimpanan dokumen institusi.</p>
    </div>

    <button class="btn btn-primary" onclick="openModal('bucketModal')">
        <i class="fa-solid fa-plus"></i>
        Buat Bucket
    </button>
</div>

<div class="bucket-grid">

    @forelse($buckets ?? [] as $bucket)

        <div class="bucket-card">

            <div class="bucket-card-top">
                <div class="bucket-icon">
                    <i class="fa-solid fa-database"></i>
                </div>

                <div class="dropdown">
                    <button class="icon-button"
                            onclick="toggleDropdown('dropdown-{{ $bucket->id_bucket }}')">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>

                    <div class="dropdown-menu"
                         id="dropdown-{{ $bucket->id_bucket }}">

                        <form action="{{ route('buckets.destroy', $bucket->id_bucket) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus bucket ini beserta seluruh isinya?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="dropdown-danger">
                                <i class="fa-solid fa-trash"></i>
                                Hapus Bucket
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            <h3>{{ $bucket->nama_bucket }}</h3>

            <p>{{ $bucket->deskripsi }}</p>

            <div class="bucket-meta">
                <span>
                    <i class="fa-solid fa-folder"></i>
                    {{ $bucket->folders_count ?? $bucket->folders->count() }} Folder
                </span>

                <span>
                    <i class="fa-solid fa-file"></i>
                    {{ $bucket->files_count ?? $bucket->folders->sum(fn($folder) => $folder->files->count()) }} File
                </span>
            </div>

            <a href="{{ route('buckets.show', $bucket->id_bucket) }}"
               class="bucket-action">
                Buka Bucket
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    @empty

        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            <h3>Belum ada bucket</h3>
            <p>Buat bucket pertama untuk mulai menyimpan dokumen.</p>
        </div>

    @endforelse

</div>

<div class="modal-overlay" id="bucketModal">
    <div class="modal-box">

        <div class="modal-header">
            <div>
                <h3>Buat Bucket Baru</h3>
                <p>Tambahkan tempat penyimpanan baru.</p>
            </div>

            <button class="icon-button" onclick="closeModal('bucketModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('buckets.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Bucket</label>
                <input type="text"
                       name="nama_bucket"
                       placeholder="Contoh: bucket-akademik"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi"
                          rows="3"
                          placeholder="Deskripsi bucket..."></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-light"
                        onclick="closeModal('bucketModal')">
                    Batal
                </button>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Buat Bucket
                </button>
            </div>
        </form>

    </div>
</div>

@endsection