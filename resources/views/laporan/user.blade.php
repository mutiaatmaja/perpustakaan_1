@extends('layouts.app')

@section('title', 'Laporan User')
@section('subtitle', 'Statistik pengguna perpustakaan')

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">

    <!-- Stats Grid -->
    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem;">
        <div class="stat-card animate-fade-in">
            <div class="stat-icon" style="background:rgba(96,165,250,0.08); border-color:rgba(96,165,250,0.15); color:#60a5fa;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['totalUser'] }}</p>
                <p class="stat-label">Total User</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.05s;">
            <div class="stat-icon" style="background:rgba(248,113,113,0.08); border-color:rgba(248,113,113,0.15); color:#f87171;">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['administrator'] }}</p>
                <p class="stat-label">Administrator</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.1s;">
            <div class="stat-icon" style="background:rgba(251,146,60,0.08); border-color:rgba(251,146,60,0.15); color:#fb923c;">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['petugas'] }}</p>
                <p class="stat-label">Petugas</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.15s;">
            <div class="stat-icon" style="background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.15); color:#34d399;">
                <i class="fas fa-user"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['peminjam'] }}</p>
                <p class="stat-label">Peminjam</p>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

        <!-- Most Active Borrowers -->
        <div class="card animate-fade-in" style="animation-delay:0.2s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                    <i class="fas fa-star" style="color:#f59e0b;"></i>
                    Peminjam Teraktif
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                @if($activeBorrowers->count() > 0)
                <div style="display:flex; flex-direction:column;">
                    @foreach($activeBorrowers as $index => $user)
                    <div style="
                        display: flex; align-items: center; gap: 0.875rem;
                        padding: 0.875rem 1.5rem;
                        border-bottom: 1px solid rgba(52,211,153,0.05);
                    ">
                        <!-- Rank -->
                        <div style="
                            width: 28px; height: 28px; border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            font-size: 0.75rem; font-weight: 700; flex-shrink: 0;
                            {{ $index == 0 ? 'background:rgba(245,158,11,0.15); border:1px solid rgba(245,158,11,0.25); color:#f59e0b;' : '' }}
                            {{ $index == 1 ? 'background:rgba(148,163,184,0.1); border:1px solid rgba(148,163,184,0.15); color:#94a3b8;' : '' }}
                            {{ $index == 2 ? 'background:rgba(251,146,60,0.12); border:1px solid rgba(251,146,60,0.2); color:#fb923c;' : '' }}
                            {{ $index > 2 ? 'background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); color:#6b7280;' : '' }}
                        ">
                            {{ $index + 1 }}
                        </div>
                        <!-- Avatar -->
                        <div style="
                            width: 36px; height: 36px; border-radius: 50%;
                            background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.15);
                            display: flex; align-items: center; justify-content: center;
                            color: #34d399; font-weight: 700; font-size: 0.875rem; flex-shrink: 0;
                        ">
                            {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
                        </div>
                        <div style="flex:1;">
                            <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5;" class="line-clamp-1">{{ $user->NamaLengkap }}</p>
                            <p style="font-size:0.75rem; color:#6b7280;">@{{ $user->Username }}</p>
                        </div>
                        <span style="font-family:'Space Grotesk',sans-serif; font-size:0.875rem; font-weight:700; color:#34d399; flex-shrink:0;">
                            {{ $user->peminjaman_count }}×
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state" style="padding:2.5rem 1rem;">
                    <i class="fas fa-users"></i>
                    <p>Belum ada data peminjaman</p>
                </div>
                @endif
            </div>
        </div>

        <!-- All Users Table -->
        <div class="card animate-fade-in" style="animation-delay:0.25s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                    <i class="fas fa-list" style="color:#60a5fa;"></i>
                    Semua User
                </h3>
            </div>
            <div class="table-container" style="max-height:400px; overflow-y:auto;">
                <table class="table-modern">
                    <thead style="position:sticky; top:0; background:#0d2318; z-index:10;">
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Total</th>
                            <th>Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <p style="font-size:0.875rem; font-weight:500; color:#ecfdf5;" class="line-clamp-1">{{ $user->NamaLengkap }}</p>
                                <p style="font-size:0.75rem; color:#6b7280;">@{{ $user->Username }}</p>
                            </td>
                            <td>
                                @if($user->Role == 'administrator')
                                    <span class="badge badge-danger" style="font-size:0.7rem;">Admin</span>
                                @elseif($user->Role == 'petugas')
                                    <span class="badge badge-warning" style="font-size:0.7rem;">Petugas</span>
                                @else
                                    <span class="badge badge-success" style="font-size:0.7rem;">Peminjam</span>
                                @endif
                            </td>
                            <td style="font-size:0.875rem; color:#94a3b8;">{{ $user->peminjaman_count }}</td>
                            <td>
                                <span class="badge {{ $user->active_loans > 0 ? 'badge-warning' : 'badge-success' }}" style="font-size:0.7rem;">
                                    {{ $user->active_loans }}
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
