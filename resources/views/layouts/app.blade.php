<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Perpustakaan Digital</title>
    <meta name="description"
        content="Sistem Perpustakaan Digital — Kelola buku, peminjaman, dan koleksi Anda dengan mudah">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <div style="display:flex; min-height:100vh;">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar">

            <!-- Logo -->
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="sidebar-logo-text">
                    <h1>Perpustakaan</h1>
                    <span>Digital Library</span>
                </div>
            </div>

            <!-- Main Navigation -->
            <div class="sidebar-section">
                <p class="sidebar-section-label">Menu Utama</p>
                <nav class="sidebar-nav">
                    <a href="{{ auth()->user()->Role == 'administrator' ? route('dashboard.admin') : route('dashboard.peminjam') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                        <i class="fas fa-grid-2"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('buku.index') }}"
                        class="sidebar-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                        <i class="fas fa-book"></i>
                        <span>Katalog Buku</span>
                    </a>
                    <a href="{{ route('peminjaman.index') }}"
                        class="sidebar-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        <i class="fas fa-rotate-left"></i>
                        <span>Peminjaman</span>
                    </a>
                    <a href="{{ route('koleksi.index') }}"
                        class="sidebar-link {{ request()->routeIs('koleksi.*') ? 'active' : '' }}">
                        <i class="fas fa-bookmark"></i>
                        <span>Koleksi Saya</span>
                    </a>
                </nav>
            </div>

            @if (auth()->user()->canManageBooks())
                <div class="sidebar-divider"></div>
                <div class="sidebar-section">
                    <p class="sidebar-section-label">Manajemen</p>
                    <nav class="sidebar-nav">
                        <a href="{{ route('kategori.index') }}"
                            class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="fas fa-tag"></i>
                            <span>Kategori</span>
                        </a>
                        <a href="{{ route('laporan.index') }}"
                            class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="fas fa-chart-line"></i>
                            <span>Laporan</span>
                        </a>
                    </nav>
                </div>
            @endif

            @if (auth()->user()->isAdmin())
                <div class="sidebar-divider"></div>
                <div class="sidebar-section">
                    <p class="sidebar-section-label">Administrator</p>
                    <nav class="sidebar-nav">
                        <a href="{{ route('users.index') }}"
                            class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="fas fa-users-gear"></i>
                            <span>Kelola User</span>
                        </a>




                    </nav>
                </div>
            @endif




            <!-- User Profile -->

            <div class="sidebar-user">
                <div class="sidebar-user-card" style="display:flex; align-items:center; justify-content:space-between;">

                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="sidebar-avatar">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap, 0, 1)) }}
                        </div>

                        <div class="sidebar-user-info">
                            <p class="sidebar-user-name">{{ auth()->user()->NamaLengkap }}</p>
                            <p class="sidebar-user-role">{{ auth()->user()->Role }}</p>
                        </div>
                    </div>

                    <!-- LOGOUT ICON -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            style="background:none; border:none; cursor:pointer; color:#9ca3af; font-size:16px;">
                            <i class="fas fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>

        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="main-content">

            <!-- Top Header -->
            <header class="top-header">
                <div>
                    <h2 class="header-title">@yield('title', 'Dashboard')</h2>
                    @hasSection('subtitle')
                        <p class="header-subtitle">@yield('subtitle')</p>
                    @endif
                </div>
                <div style="display:flex; align-items:center; gap:1rem;">
                    @yield('header-actions')
                </div>
            </header>

            <!-- Content -->
            <div class="content-area">

                @if (session('success'))
                    <div class="alert alert-success animate-fade-in">
                        <i class="fas fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger animate-fade-in">
                        <i class="fas fa-circle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger animate-fade-in">
                        <i class="fas fa-triangle-exclamation"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')

            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>
