<!-- Sidebar Component -->
<div class="sidebar" id="sidebar">
    <!-- Brand / Logo -->
    <div class="sidebar-brand">
        <img src="https://tomohon.go.id/wp-content/uploads/2023/01/logo-tomohon.jpg" alt="Logo Tomohon" class="sidebar-logo">
        <style>
.sidebar-brand {
    text-align: center;
    background: #1E3A8A;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}
.sidebar-logo {
    max-height: 120px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}
.logo-title {
    font-size: 18px;
    font-weight: bold;
    color: #fff;
    margin-top: 10px;
}
.logo-subtitle {
    font-size: 14px;
    color: #fff;
}
        </style>
        <h5 class="mt-2 logo-title">DINAS PEKERJAAN UMUM DAN PENATAAN RUANG DAERAH KOTA TOMOHON</h5>
        <small class="logo-subtitle">Kota Tomohon</small>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar-menu">

        <!-- MENU UTAMA -->
        <div class="menu-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <!-- MANAJEMEN DATA (Admin Only) -->
        @if(auth()->user()->isAdmin())
        <div class="menu-label mt-3">Manajemen Data</div>
        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Kelola Pengguna</span>
        </a>
        @endif

        <!-- MANAJEMEN DATA (Admin, Kadis, Kabid) -->
        @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
        @if(!auth()->user()->isAdmin())
        <div class="menu-label mt-3">Manajemen Data</div>
        @endif
        <a href="{{ route('kegiatan.index') }}" class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i>
            <span>Kelola Kegiatan</span>
        </a>
        @endif

        <!-- Laporan Progress (semua role) -->
        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Laporan Progress</span>
        </a>

        <!-- LAPORAN -->
        <div class="menu-label mt-3">Laporan</div>
        <a href="{{ route('laporan.rekap') }}" class="{{ request()->routeIs('laporan.rekap') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i>
            <span>Rekap Kegiatan</span>
        </a>
        <a href="{{ route('laporan.anggaran') }}" class="{{ request()->routeIs('laporan.anggaran*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Laporan Anggaran</span>
        </a>

        <!-- ANALISIS EVM (Admin, Kadis, Kabid) ────────────────--> 
        @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
        <a href="{{ route('evm.dashboard') }}" class="{{ request()->routeIs('evm.*') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Analisis EVM</span>
        </a>
        @endif
        {{-- ──────────────────────────────────────────────────────── --}}

        <!-- PENGATURAN -->
        <div class="menu-label mt-3">Pengaturan</div>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Profil Saya</span>
        </a>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>

        <!-- Logout Form (Hidden) -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

    </div>
</div>