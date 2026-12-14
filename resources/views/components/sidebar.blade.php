<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cloud"></i>
        </div>

        <div>
            <h2>CloudBox</h2>
            <span>Storage Management</span>
        </div>
    </div>

    <div class="sidebar-label">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <div class="sidebar-section">
        <div class="sidebar-label">BUCKET STORAGE</div>

        @foreach(($sidebarBuckets ?? []) as $item)
            <a href="{{ route('buckets.show', $item->id_bucket) }}"
               class="sidebar-link {{ request()->route('bucket') && request()->route('bucket')->id_bucket == $item->id_bucket ? 'active' : '' }}">

                <i class="fa-solid fa-database"></i>
                <span>{{ $item->nama_bucket }}</span>
            </a>
        @endforeach
    </div>

    <div class="sidebar-bottom">
        <div class="storage-card">
            <div class="storage-card-icon">
                <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>

            <strong>Cloud Storage</strong>
            <p>Kelola dokumen akademik dalam satu tempat.</p>
        </div>

        <div class="sidebar-version">
            <i class="fa-solid fa-shield-halved"></i>
            Bucket Storage v1.0
        </div>
    </div>

<div class="sidebar-account">
    <div class="sidebar-user-info">
        <div class="sidebar-user-avatar">
            {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
        </div>

        <div class="sidebar-user-detail">
            <strong>{{ auth()->user()->nama }}</strong>
            <small>{{ auth()->user()->email }}</small>
        </div>
    </div>

    <form action="{{ route('logout') }}" method="POST"
          onsubmit="return confirm('Apakah kamu yakin ingin logout dari CloudBox?')">
        @csrf

        <button type="submit" class="sidebar-logout">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.8">
                <path d="M10 17l5-5-5-5"/>
                <path d="M15 12H3"/>
                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
            </svg>
            Keluar
        </button>
    </form>
</div>

</aside>