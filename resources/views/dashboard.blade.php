@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas perpustakaan')

@section('content')
    <div style="display:flex; flex-direction:column; gap:2rem;">

        <!-- Welcome Banner -->
        <div style="
        background: linear-gradient(135deg, #0d2318 0%, #162e1e 50%, #122519 100%);
        border: 1px solid rgba(52,211,153,0.12);
        border-radius: 1.25rem;
        padding: 2rem 2.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;"
            class="animate-fade-in">
            <div
                style="position:absolute; top:-80px; right:-80px; width:280px; height:280px; border-radius:50%; background:radial-gradient(circle, rgba(52,211,153,0.08) 0%, transparent 70%); pointer-events:none;">
            </div>
            <div style="position:relative; z-index:1;">
                <p
                    style="font-size:0.8rem; color:#34d399; font-weight:600; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">
                    <span class="glow-dot" style="margin-right:0.5rem;"></span>
                    {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </p>
                <h2
                    style="font-family:'Space Grotesk',sans-serif; font-size:1.75rem; font-weight:700; color:#ecfdf5; margin-bottom:0.375rem;">
                    Halo, {{ explode(' ', auth()->user()->NamaLengkap)[0] }}! 👋
                </h2>
                <p style="color:#6b7280; font-size:0.9375rem;">
                    @if (auth()->user()->canManageBooks())
                        Kelola koleksi, pantau peminjaman, dan buat laporan hari ini.
                    @else
                        Temukan buku favoritmu dan nikmati membaca.
                    @endif
                </p>
            </div>
            <div style="display:none; position:relative; z-index:1;" class="lg-show">
                <div
                    style="
                width: 80px; height: 80px;
                background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                border: 1px solid rgba(52,211,153,0.2);
                border-radius: 20px;
                display: flex; align-items: center; justify-content: center;
                font-size: 2rem; color: #34d399;
            ">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:1.25rem;">

            <!-- Total Buku -->
            <div class="stat-card animate-fade-in" style="animation-delay:0.05s;">
                <div class="stat-icon"
                    style="background: rgba(96,165,250,0.1); color: #60a5fa; border: 1px solid rgba(96,165,250,0.15);">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-value">{{ $totalBuku }}</div>
                <div class="stat-label">Total Koleksi Buku</div>
                <div
                    style="margin-top:0.875rem; font-size:0.75rem; color:#34d399; display:flex; align-items:center; gap:0.3rem;">
                    <i class="fas fa-arrow-up"></i> Stok aktif perpustakaan
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="stat-card animate-fade-in" style="animation-delay:0.1s;">
                <div class="stat-icon"
                    style="background: rgba(52,211,153,0.1); color: #34d399; border: 1px solid rgba(52,211,153,0.15);">
                    <i class="fas fa-rotate-left"></i>
                </div>
                <div class="stat-value">{{ $totalPeminjaman }}</div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div
                    style="margin-top:0.875rem; font-size:0.75rem; color:#34d399; display:flex; align-items:center; gap:0.3rem;">
                    <i class="fas fa-clock"></i> Buku aktif dipinjam
                </div>
            </div>

            @if (auth()->user()->canManageBooks())
                <!-- Total User -->
                <div class="stat-card animate-fade-in" style="animation-delay:0.15s;">
                    <div class="stat-icon"
                        style="background: rgba(251,146,60,0.1); color: #fb923c; border: 1px solid rgba(251,146,60,0.15);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-value">{{ $totalUser ?? 0 }}</div>
                    <div class="stat-label">Total Pengguna</div>
                    <div
                        style="margin-top:0.875rem; font-size:0.75rem; color:#fb923c; display:flex; align-items:center; gap:0.3rem;">
                        <i class="fas fa-user-check"></i> Akun terdaftar
                    </div>
                </div>

                <!-- Buku Terlambat -->
                <div class="stat-card animate-fade-in" style="animation-delay:0.2s;">
                    <div class="stat-icon"
                        style="background: rgba(248,113,113,0.1); color: #f87171; border: 1px solid rgba(248,113,113,0.15);">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                    <div class="stat-value">{{ $bukuTerlambat ?? 0 }}</div>
                    <div class="stat-label">Terlambat Kembali</div>
                    <div
                        style="margin-top:0.875rem; font-size:0.75rem; color:#f87171; display:flex; align-items:center; gap:0.3rem;">
                        <i class="fas fa-exclamation-circle"></i> Perlu tindakan segera
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Grid -->
        <div style="display:grid; grid-template-columns: 1fr 340px; gap:1.5rem; align-items:start;">

            <!-- Buku Terbaru -->
            <div class="card animate-fade-in" style="animation-delay:0.25s;">
                <div class="card-header">
                    <h2 style="display:flex; align-items:center; gap:0.625rem;">
                        <span
                            style="width:28px; height:28px; background:rgba(245,158,11,0.1); border:1px solid rgba(245,158,11,0.2); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#f59e0b; font-size:0.75rem;">
                            <i class="fas fa-star"></i>
                        </span>
                        Buku Terbaru
                    </h2>
                    <a href="{{ route('buku.index') }}"
                        style="font-size:0.8125rem; color:#34d399; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:0.375rem;">
                        Lihat Semua <i class="fas fa-arrow-right" style="font-size:0.7rem;"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if ($bukuTerbaru->count() > 0)
                        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:1.25rem;">
                            @foreach ($bukuTerbaru as $buku)
                                <a href="{{ route('buku.show', $buku) }}" class="book-card" style="text-decoration:none;">
                                    <div class="book-cover">
                                        @if ($buku->Cover)
                                            <img src="{{ Str::startsWith($buku->Cover, 'http') ? $buku->Cover : Storage::url($buku->Cover) }}"
                                                alt="{{ $buku->Judul }}">
                                        @else
                                            <div class="book-cover-placeholder">
                                                <i class="fas fa-book"
                                                    style="font-size:2.5rem; color:rgba(52,211,153,0.2);"></i>
                                            </div>
                                        @endif
                                        <div class="book-overlay">
                                            @if ($buku->isAvailable())
                                                <span class="badge badge-success">Tersedia</span>
                                            @else
                                                <span class="badge badge-danger">Dipinjam</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="padding:0.875rem;">
                                        <h3 style="font-size:0.8125rem; font-weight:600; color:#ecfdf5; line-height:1.4;"
                                            class="line-clamp-2">{{ $buku->Judul }}</h3>
                                        <p style="font-size:0.75rem; color:#6b7280; margin-top:0.25rem;"
                                            class="line-clamp-1">{{ $buku->Penulis }}</p>
                                        <div style="display:flex; gap:2px; margin-top:0.5rem;">
                                            @php $rating = $buku->getAverageRating(); @endphp
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star"
                                                    style="font-size:0.625rem; color:{{ $i <= $rating ? '#f59e0b' : '#2d3748' }};"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <p>Belum ada buku</p>
                            <small>Tambahkan buku ke koleksi perpustakaan</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                @if (auth()->user()->isPeminjam())
                    <!-- Peminjaman Aktif User -->
                    <div class="card animate-fade-in" style="animation-delay:0.3s;">
                        <div class="card-header">
                            <h2 style="display:flex; align-items:center; gap:0.625rem;">
                                <span
                                    style="width:28px; height:28px; background:rgba(52,211,153,0.1); border:1px solid rgba(52,211,153,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#34d399; font-size:0.75rem;">
                                    <i class="fas fa-rotate-left"></i>
                                </span>
                                Peminjaman Aktif
                            </h2>
                        </div>
                        <div class="card-body" style="padding:1rem;">
                            @if (isset($peminjamanAktif) && $peminjamanAktif->count() > 0)
                                <div style="display:flex; flex-direction:column; gap:0.625rem;">
                                    @foreach ($peminjamanAktif as $pinjam)
                                        <div
                                            style="
                            display:flex; align-items:center; gap:0.75rem;
                            padding:0.875rem;
                            background: rgba(255,255,255,0.02);
                            border: 1px solid rgba(52,211,153,0.06);
                            border-radius:0.75rem;
                        ">
                                            <div
                                                style="
                                width:40px; height:52px;
                                background: linear-gradient(135deg, #0d2318, #162e1e);
                                border-radius:6px;
                                display:flex; align-items:center; justify-content:center;
                                color:rgba(52,211,153,0.3); font-size:0.9rem;
                                flex-shrink:0;
                            ">
                                                <i class="fas fa-book"></i>
                                            </div>
                                            <div style="flex:1; min-width:0;">
                                                <p style="font-size:0.8125rem; font-weight:600; color:#ecfdf5;"
                                                    class="line-clamp-1">{{ $pinjam->buku->Judul }}</p>
                                                <p style="font-size:0.7rem; color:#6b7280; margin-top:0.15rem;">
                                                    <i class="fas fa-calendar" style="margin-right:0.25rem;"></i>
                                                    {{ $pinjam->getDueDate()->format('d M Y') }}
                                                </p>
                                                <div style="margin-top:0.35rem;">
                                                    @if ($pinjam->isDue())
                                                        <span class="badge badge-danger">Terlambat</span>
                                                    @else
                                                        <span
                                                            class="badge badge-success">{{ $pinjam->getDaysRemaining() }}
                                                            hari</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="empty-state" style="padding:2rem 1rem;">
                                    <i class="fas fa-rotate-left"></i>
                                    <p>Tidak ada peminjaman aktif</p>
                                    <a href="{{ route('buku.index') }}" class="btn btn-primary btn-sm"
                                        style="margin-top:0.875rem;">
                                        <i class="fas fa-book"></i> Cari Buku
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="card animate-fade-in" style="animation-delay:0.35s;">
                    <div class="card-header">
                        <h2 style="display:flex; align-items:center; gap:0.625rem;">
                            <span
                                style="width:28px; height:28px; background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#fbbf24; font-size:0.75rem;">
                                <i class="fas fa-bolt"></i>
                            </span>
                            Aksi Cepat
                        </h2>
                    </div>
                    <div class="card-body" style="padding:1rem; display:flex; flex-direction:column; gap:0.5rem;">
                        <a href="{{ route('buku.index') }}" class="quick-action">
                            <div class="quick-action-icon" style="background:rgba(96,165,250,0.1); color:#60a5fa;">
                                <i class="fas fa-magnifying-glass"></i>
                            </div>
                            <span class="quick-action-label">Cari Buku</span>
                            <i class="fas fa-chevron-right quick-action-arrow"></i>
                        </a>

                        @if (auth()->user()->canManageBooks())
                            <a href="{{ route('buku.create') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:rgba(52,211,153,0.1); color:#34d399;">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <span class="quick-action-label">Tambah Buku</span>
                                <i class="fas fa-chevron-right quick-action-arrow"></i>
                            </a>
                            <a href="{{ route('peminjaman.create') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:rgba(251,146,60,0.1); color:#fb923c;">
                                    <i class="fas fa-rotate-left"></i>
                                </div>
                                <span class="quick-action-label">Catat Peminjaman</span>
                                <i class="fas fa-chevron-right quick-action-arrow"></i>
                            </a>
                            <a href="{{ route('laporan.index') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:rgba(167,139,250,0.1); color:#a78bfa;">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <span class="quick-action-label">Lihat Laporan</span>
                                <i class="fas fa-chevron-right quick-action-arrow"></i>
                            </a>
                        @else
                            <a href="{{ route('koleksi.index') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:rgba(244,114,182,0.1); color:#f472b6;">
                                    <i class="fas fa-bookmark"></i>
                                </div>
                                <span class="quick-action-label">Koleksi Saya</span>
                                <i class="fas fa-chevron-right quick-action-arrow"></i>
                            </a>
                            <a href="{{ route('peminjaman.index') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:rgba(52,211,153,0.1); color:#34d399;">
                                    <i class="fas fa-list-check"></i>
                                </div>
                                <span class="quick-action-label">Riwayat Pinjam</span>
                                <i class="fas fa-chevron-right quick-action-arrow"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
