@extends('layouts.app')

@section('title', 'Laporan Buku')
@section('subtitle', 'Statistik koleksi perpustakaan')

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">

    <!-- Stats Grid -->
    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem;">
        <div class="stat-card animate-fade-in">
            <div class="stat-icon" style="background:rgba(96,165,250,0.08); border-color:rgba(96,165,250,0.15); color:#60a5fa;">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['totalBuku'] }}</p>
                <p class="stat-label">Judul Buku</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.05s;">
            <div class="stat-icon" style="background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.15); color:#34d399;">
                <i class="fas fa-copy"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['totalStok'] }}</p>
                <p class="stat-label">Total Eksemplar</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.1s;">
            <div class="stat-icon" style="background:rgba(251,146,60,0.08); border-color:rgba(251,146,60,0.15); color:#fb923c;">
                <i class="fas fa-rotate-left"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['sedangDipinjam'] }}</p>
                <p class="stat-label">Sedang Dipinjam</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.15s;">
            <div class="stat-icon" style="background:rgba(167,139,250,0.08); border-color:rgba(167,139,250,0.15); color:#a78bfa;">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['kategori'] }}</p>
                <p class="stat-label">Kategori</p>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

        <!-- Most Borrowed -->
        <div class="card animate-fade-in" style="animation-delay:0.2s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                    <i class="fas fa-trophy" style="color:#f59e0b;"></i>
                    Buku Terpopuler
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                @if($mostBorrowed->count() > 0)
                <div style="display:flex; flex-direction:column;">
                    @foreach($mostBorrowed as $index => $item)
                    <div style="
                        display: flex; align-items: center; gap: 0.875rem;
                        padding: 0.875rem 1.5rem;
                        border-bottom: 1px solid rgba(52,211,153,0.05);
                    ">
                        <!-- Rank Badge -->
                        <div style="
                            width: 32px; height: 32px;
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            font-size: 0.8rem; font-weight: 700; flex-shrink: 0;
                            {{ $index == 0 ? 'background:rgba(245,158,11,0.15); border:1px solid rgba(245,158,11,0.25); color:#f59e0b;' : '' }}
                            {{ $index == 1 ? 'background:rgba(148,163,184,0.1); border:1px solid rgba(148,163,184,0.15); color:#94a3b8;' : '' }}
                            {{ $index == 2 ? 'background:rgba(251,146,60,0.12); border:1px solid rgba(251,146,60,0.2); color:#fb923c;' : '' }}
                            {{ $index > 2 ? 'background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); color:#6b7280;' : '' }}
                        ">
                            {{ $index + 1 }}
                        </div>
                        <div style="flex:1;">
                            <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5;" class="line-clamp-1">{{ Str::limit($item->Judul, 32) }}</p>
                            <p style="font-size:0.775rem; color:#6b7280; margin-top:0.1rem;" class="line-clamp-1">{{ $item->Penulis }}</p>
                        </div>
                        <span style="font-family:'Space Grotesk',sans-serif; font-size:0.9rem; font-weight:700; color:#34d399; flex-shrink:0;">
                            {{ $item->peminjaman_count }}×
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state" style="padding:2.5rem 1rem;">
                    <i class="fas fa-book-open"></i>
                    <p>Belum ada data peminjaman</p>
                </div>
                @endif
            </div>
        </div>

        <!-- All Books Table -->
        <div class="card animate-fade-in" style="animation-delay:0.25s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                    <i class="fas fa-list" style="color:#60a5fa;"></i>
                    Semua Buku
                </h3>
            </div>
            <div class="table-container" style="max-height: 400px; overflow-y: auto;">
                <table class="table-modern">
                    <thead style="position:sticky; top:0; background:#0d2318; z-index:10;">
                        <tr>
                            <th>Judul</th>
                            <th>Stok</th>
                            <th>Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $item)
                        <tr>
                            <td>
                                <p style="font-size:0.875rem; font-weight:500; color:#ecfdf5;" class="line-clamp-1">{{ Str::limit($item->Judul, 28) }}</p>
                                <p style="font-size:0.75rem; color:#6b7280; margin-top:0.1rem;">{{ $item->Penulis }}</p>
                            </td>
                            <td style="font-size:0.875rem; color:#94a3b8;">{{ $item->Stok }}</td>
                            <td>
                                <span class="badge {{ $item->active_loans > 0 ? 'badge-warning' : 'badge-success' }}" style="font-size:0.7rem;">
                                    {{ $item->active_loans }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
