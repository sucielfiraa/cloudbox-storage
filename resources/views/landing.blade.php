@extends('layouts.guest')

@section('title', 'CloudBox - Your Files, One Cloud')

@section('content')

<div class="landing-page">

    <!-- NAVBAR -->
    <nav class="landing-navbar">
        <a href="{{ route('landing') }}" class="landing-brand">
            <div class="landing-brand-icon">
                <i class="fa-solid fa-cloud"></i>
            </div>

            <span>CloudBox</span>
        </a>
    
    <div class="landing-nav-links">
        <a href="{{ route('landing') }}#beranda">Beranda</a>
        <a href="{{ route('landing') }}#fitur">Fitur</a>
        <a href="{{ route('landing') }}#tentang">Tentang</a>
    </div>

        <a href="{{ route('dashboard') }}" class="landing-nav-button">
            Buka Dashboard
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </nav>


    <!-- HERO -->
    <section class="landing-hero" id="beranda">

        <div class="hero-content">

            <div class="hero-badge">
                <i class="fa-solid fa-cloud"></i>
                Your Personal Cloud Storage
            </div>

            <h1>
                Your Files,<br>
                Organized in <span>One Cloud.</span>
            </h1>

            <p>
                Simpan, kelola, dan temukan dokumen dengan lebih mudah.
                Semua file pentingmu dapat dikelola dalam satu tempat
                penyimpanan yang praktis dan terorganisir.
            </p>

            <div class="hero-actions">
                <a href="{{ route('dashboard') }}" class="hero-primary-button">
                    Jelajahi CloudBox
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="{{ route('landing') }}#fitur" class="hero-secondary-button">
                    Pelajari Fitur
                </a>
            </div>

            <div class="hero-note">
                <i class="fa-solid fa-circle-check"></i>
                Praktis, terorganisir, dan mudah digunakan.
            </div>

        </div>


        <!-- HERO ILLUSTRATION -->
        <div class="hero-visual">

            <div class="visual-glow"></div>

            <div class="cloud-main-card">

                <div class="cloud-card-top">
                    <div class="cloud-card-icon">
                        <i class="fa-solid fa-cloud"></i>
                    </div>

                    <div>
                        <strong>CloudBox Storage</strong>
                        <span>Your files, in one place</span>
                    </div>

                    <i class="fa-solid fa-ellipsis"></i>
                </div>


                <div class="cloud-storage-preview">

                    <div class="storage-preview-title">
                        <strong>My Storage</strong>
                        <span>Organized files</span>
                    </div>

                    <div class="storage-folder-list">

                        <div class="storage-folder-item">
                            <div class="preview-icon blue">
                                <i class="fa-solid fa-folder"></i>
                            </div>
                            <div>
                                <strong>Documents</strong>
                                <span>12 files</span>
                            </div>
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>

                        <div class="storage-folder-item">
                            <div class="preview-icon purple">
                                <i class="fa-solid fa-folder"></i>
                            </div>
                            <div>
                                <strong>Projects</strong>
                                <span>8 files</span>
                            </div>
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>

                        <div class="storage-folder-item">
                            <div class="preview-icon cyan">
                                <i class="fa-solid fa-folder"></i>
                            </div>
                            <div>
                                <strong>Personal</strong>
                                <span>5 files</span>
                            </div>
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>

                    </div>

                    <div class="storage-upload-preview">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <div>
                            <strong>Upload your files</strong>
                            <span>Keep everything organized</span>
                        </div>
                    </div>

                </div>

            </div>

            <div class="floating-file-card">
                <div class="floating-file-icon">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                    <strong>Document.pdf</strong>
                    <span>Ready to access</span>
                </div>
                <i class="fa-solid fa-circle-check"></i>
            </div>

        </div>

    </section>


    <!-- FEATURES -->
    <section class="landing-features" id="fitur">

        <div class="section-heading">
            <span>WHAT YOU CAN DO</span>

            <h2>Everything you need,<br>
                in one simple place.</h2>

            <p>
                Kelola penyimpanan file dengan fitur yang sederhana
                untuk membantu pekerjaanmu menjadi lebih teratur.
            </p>
        </div>


        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon feature-blue">
                    <i class="fa-solid fa-database"></i>
                </div>

                <h3>Bucket Management</h3>

                <p>
                    Buat dan kelola beberapa bucket untuk
                    mengelompokkan penyimpanan file.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon feature-purple">
                    <i class="fa-solid fa-folder-tree"></i>
                </div>

                <h3>Folder Organization</h3>

                <p>
                    Susun file ke dalam folder dan subfolder
                    agar lebih mudah ditemukan.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon feature-cyan">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>

                <h3>File Upload</h3>

                <p>
                    Unggah berbagai dokumen ke dalam
                    penyimpanan secara praktis.
                </p>
            </div>


            <div class="feature-card">
                <div class="feature-icon feature-green">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

                <h3>Quick Search</h3>

                <p>
                    Temukan dokumen dengan lebih cepat
                    melalui fitur pencarian nama file.
                </p>
            </div>

        </div>

    </section>


    <!-- ABOUT / CTA -->
    <section class="landing-cta" id="tentang">

        <div class="cta-content">
            <span>READY TO GET STARTED?</span>

            <h2>All your files.<br>One organized space.</h2>

            <p>
                Mulai kelola penyimpanan file dengan lebih mudah
                bersama CloudBox.
            </p>

            <a href="{{ route('dashboard') }}" class="cta-button">
                Mulai Sekarang
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="cta-decoration">
            <i class="fa-solid fa-cloud"></i>
        </div>

    </section>


    <!-- FOOTER -->
    <footer class="landing-footer">

        <a href="{{ route('landing') }}" class="landing-brand">
            <div class="landing-brand-icon">
                <i class="fa-solid fa-cloud"></i>
            </div>
            <span>CloudBox</span>
        </a>

        <p>© {{ date('Y') }} CloudBox. Cloud Storage Management.</p>

    </footer>

</div>

@endsection