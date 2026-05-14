<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'eSPPD' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('app-icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.2.0/dist/css/coreui.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @livewireStyles
    <style>
        :root {
            --brand: #0f766e;
            --brand-strong: #115e59;
            --brand-deep: #123047;
            --accent: #f59e0b;
            --ink: #172033;
            --muted: #64748b;
            --line: #d7e3e8;
            --soft: #f3f7f8;
        }
        body { background: var(--soft); color: var(--ink); font-size: .95rem; }
        body::before { content: ""; position: fixed; inset: 0; pointer-events: none; background: radial-gradient(circle at 18% 8%, rgba(15, 118, 110, .08), transparent 28%), radial-gradient(circle at 80% 0%, rgba(245, 158, 11, .08), transparent 24%); }
        body.sidebar-open { overflow: hidden; }
        .app-shell { min-height: 100vh; display: grid; grid-template-columns: 260px 1fr; align-items: start; }
        .sidebar { background: linear-gradient(180deg, #102337 0%, #0f172a 100%); color: white; padding: 1rem; position: sticky; top: 0; height: 100vh; overflow-y: auto; z-index: 30; border-right: 1px solid rgba(255,255,255,.08); display: flex; flex-direction: column; }
        .sidebar-backdrop { display: none; }
        .sidebar a { color: #cfe7ed; border-radius: .55rem; display: flex; align-items: center; gap: .7rem; padding: .72rem .8rem; text-decoration: none; font-weight: 600; transition: background .18s ease, color .18s ease, transform .18s ease; }
        .sidebar a i { width: 1.2rem; text-align: center; color: #8fd5ce; }
        .sidebar a:hover { background: rgba(255,255,255,.08); color: white; transform: translateX(2px); }
        .sidebar a.active { background: linear-gradient(135deg, rgba(15,118,110,.96), rgba(18,48,71,.96)); color: white; box-shadow: inset 3px 0 0 var(--accent), 0 10px 24px rgba(0,0,0,.16); }
        .sidebar a.active i { color: white; }
        .brand-box { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.10); border-radius: .75rem; padding: .85rem; margin-bottom: 1rem; display: flex; align-items: center; gap: .75rem; }
        .brand-icon { width: 44px; height: 44px; border-radius: .75rem; box-shadow: 0 10px 24px rgba(0,0,0,.18); }
        .brand-title { font-weight: 800; letter-spacing: .2px; line-height: 1; }
        .brand-subtitle { color: #8fd5ce; font-size: .78rem; margin-top: .25rem; }
        .sidebar-footer { margin-top: auto; padding-top: 1rem; color: #9fb7c3; font-size: .76rem; line-height: 1.35; }
        .sidebar-footer strong { color: #e6f4f1; font-weight: 700; }
        .content { padding: 1.25rem; min-width: 0; position: relative; z-index: 1; }
        .topbar { position: sticky; top: 0; z-index: 25; margin: -1.25rem -1.25rem 1rem; padding: 1rem 1.25rem; background: rgba(243, 247, 248, .92); border-bottom: 1px solid var(--line); backdrop-filter: blur(12px); box-shadow: 0 8px 24px rgba(18, 48, 71, .06); }
        .topbar h1 { font-weight: 800; color: var(--brand-deep); }
        .page-card { background: rgba(255,255,255,.96); border: 1px solid var(--line); border-radius: .65rem; box-shadow: 0 12px 28px rgba(18, 48, 71, .07); }
        .metric { border-left: 0; position: relative; overflow: hidden; }
        .metric::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: linear-gradient(180deg, var(--brand), var(--accent)); }
        .table { --bs-table-hover-bg: #f1f8f7; }
        .table td, .table th { vertical-align: middle; }
        .table thead th { color: #516174; font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; border-bottom-color: var(--line); }
        .btn-info { --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand-strong); --bs-btn-hover-border-color: var(--brand-strong); }
        .btn-outline-info { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); }
        .text-info { color: var(--brand) !important; }
        .text-bg-info { background-color: var(--brand) !important; }
        .form-control, .form-select { border-color: #cfdae0; border-radius: .55rem; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(15, 118, 110, .14); }
        .badge-status { text-transform: capitalize; }
        .form-label { font-weight: 600; }
        .app-user-pill { display: inline-flex; align-items: center; gap: .5rem; padding: .35rem .65rem; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--muted); }
        .app-avatar { width: 28px; height: 28px; border-radius: 50%; display: inline-grid; place-items: center; background: #dff4f1; color: var(--brand-deep); font-weight: 800; }
        .mobile-menu-button, .mobile-sidebar-close { display: none; }
        @media (max-width: 1024px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar { position: fixed; top: 0; left: 0; width: min(84vw, 300px); height: 100vh; max-height: none; transform: translateX(calc(-100% - 32px)); transition: transform .22s ease, visibility .22s ease; box-shadow: none; visibility: hidden; pointer-events: none; }
            body.sidebar-open .sidebar { transform: translateX(0); visibility: visible; pointer-events: auto; box-shadow: 18px 0 40px rgba(15, 23, 42, .28); }
            .sidebar-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .48); z-index: 28; }
            body.sidebar-open .sidebar-backdrop { display: block; }
            .content { padding: .85rem; }
            .topbar { top: 0; margin: -.85rem -.85rem .85rem; padding: .75rem .85rem; gap: .75rem; }
            .topbar h1 { font-size: 1.05rem; }
            .mobile-menu-button { display: inline-flex; }
            .mobile-sidebar-close { display: inline-flex; margin-left: auto; color: #dbeafe; border-color: rgba(255,255,255,.18); }
            .app-user-pill { max-width: calc(100vw - 7.5rem); overflow: hidden; }
            .app-user-pill span:last-child { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .page-card { border-radius: .55rem; box-shadow: 0 8px 20px rgba(18, 48, 71, .06); }
            .table-responsive { margin-inline: -.25rem; padding-inline: .25rem; }
            .btn { min-height: 38px; }
        }
        @media (max-width: 560px) {
            body { font-size: .9rem; }
            .content { padding: .65rem; }
            .topbar { margin: -.65rem -.65rem .75rem; padding: .65rem; }
            .topbar > div:first-child { min-width: 0; }
            .topbar > div:last-child { width: 100%; justify-content: space-between; }
            .app-user-pill { max-width: calc(100vw - 6.25rem); padding: .28rem .45rem; }
            .app-avatar { width: 26px; height: 26px; }
            .page-card { padding: .85rem !important; }
            .nav-tabs { overflow-x: auto; overflow-y: hidden; flex-wrap: nowrap; white-space: nowrap; }
            .d-flex.flex-wrap.gap-2 .btn, .d-flex.gap-2 .btn { flex: 1 1 auto; }
        }
    </style>
</head>
<body>
@auth
    <div class="app-shell">
        <div class="sidebar-backdrop" data-sidebar-close onclick="document.body.classList.remove('sidebar-open')"></div>
        <aside class="sidebar">
            <div class="brand-box">
                <img class="brand-icon" src="{{ asset('app-icon.svg') }}" alt="Ikon eSPPD">
                <div>
                    <div class="brand-title fs-5">eSPPD</div>
                    <div class="brand-subtitle">Perjalanan Dinas</div>
                </div>
                <button class="btn btn-sm mobile-sidebar-close" type="button" data-sidebar-close onclick="document.body.classList.remove('sidebar-open')" aria-label="Tutup menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <nav class="d-grid gap-1">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="{{ request()->routeIs('pegawai.*') ? 'active' : '' }}" href="{{ route('pegawai.index') }}"><i class="bi bi-people"></i> Pegawai</a>
                @if(auth()->user()->hasRole('admin'))
                    <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Akun</a>
                @endif
                <a class="{{ request()->routeIs('surat-tugas.*') ? 'active' : '' }}" href="{{ route('surat-tugas.index') }}"><i class="bi bi-file-earmark-text"></i> Surat Tugas</a>
                <a class="{{ request()->routeIs('sppd.*') ? 'active' : '' }}" href="{{ route('sppd.index') }}"><i class="bi bi-briefcase"></i> SPPD</a>
                @if(auth()->user()->hasRole(['admin','operator','bendahara']))
                    <a class="{{ request()->routeIs('standar-biaya.*') ? 'active' : '' }}" href="{{ route('standar-biaya.index') }}"><i class="bi bi-cash-stack"></i> Standar Biaya</a>
                @endif
                @if(auth()->user()->hasRole(['admin','operator','pimpinan','bendahara']))
                    <a class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}"><i class="bi bi-bar-chart"></i> Laporan</a>
                @endif
                @if(auth()->user()->hasRole(['admin','pimpinan']))
                    <a class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}" href="{{ route('riwayat.index') }}"><i class="bi bi-clock-history"></i> Riwayat</a>
                @endif
                @if(auth()->user()->hasRole('admin'))
                    <a class="{{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}"><i class="bi bi-gear"></i> Pengaturan</a>
                @endif
            </nav>
            <div class="sidebar-footer">
                <div>Powered by</div>
                <strong>Combrof Digital Solution</strong>
            </div>
        </aside>
        <main class="content">
            <div class="topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-info btn-sm mobile-menu-button" type="button" data-sidebar-toggle onclick="document.body.classList.add('sidebar-open')" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="h4 mb-0">{{ $title ?? 'eSPPD' }}</h1>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="app-user-pill">
                        <span class="app-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }} - {{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                    </form>
                </div>
            </div>
            @include('partials.flash')
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>
@else
    {{ $slot ?? '' }}
    @yield('content')
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const openMenu = () => body.classList.add('sidebar-open');
    const closeMenu = () => body.classList.remove('sidebar-open');

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', openMenu);
    });
    document.querySelectorAll('[data-sidebar-close], .sidebar a').forEach((element) => {
        element.addEventListener('click', closeMenu);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
});
</script>
@livewireScripts
@stack('scripts')
</body>
</html>
