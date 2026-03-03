@extends('layouts.app')

@section('title', $user->NamaLengkap)
@section('subtitle', 'Detail Pengguna')

@section('header-actions')
<a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-kembali-detail-user">
    <i class="fas fa-arrow-left"></i>
    Kembali
</a>
@endsection

@section('content')
<div style="display:grid; grid-template-columns:260px 1fr; gap:2rem; align-items:start;">

    <!-- Profile Card -->
    <div style="position:sticky; top:6rem;">
        <div class="card animate-fade-in" style="text-align:center;">
            <div class="card-body" style="padding:2rem 1.5rem;">

                <!-- Avatar -->
                @php
                    $roleColor = $user->Role == 'administrator' ? '#f87171' : ($user->Role == 'petugas' ? '#fb923c' : '#34d399');
                    $roleBg = $user->Role == 'administrator' ? 'rgba(248,113,113,0.12)' : ($user->Role == 'petugas' ? 'rgba(251,146,60,0.12)' : 'rgba(52,211,153,0.12)');
                    $roleBorder = $user->Role == 'administrator' ? 'rgba(248,113,113,0.2)' : ($user->Role == 'petugas' ? 'rgba(251,146,60,0.2)' : 'rgba(52,211,153,0.2)');
                @endphp

                <div style="
                    width: 88px; height: 88px;
                    border-radius: 50%;
                    background: {{ $roleBg }};
                    border: 2px solid {{ $roleBorder }};
                    display: flex; align-items: center; justify-content: center;
                    font-size: 2rem; font-weight: 700;
                    color: {{ $roleColor }};
                    margin: 0 auto 1.25rem;
                    font-family: 'Space Grotesk', sans-serif;
                ">
                    {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
                </div>

                <h2 style="font-size:1.125rem; font-weight:700; color:#ecfdf5; margin-bottom:0.25rem;">{{ $user->NamaLengkap }}</h2>
                <p style="font-size:0.875rem; color:#6b7280; margin-bottom:1rem;">@{{ $user->Username }}</p>

                @if($user->Role == 'administrator')
                    <span class="badge badge-danger"><i class="fas fa-crown" style="font-size:0.6rem;"></i> Administrator</span>
                @elseif($user->Role == 'petugas')
                    <span class="badge badge-warning"><i class="fas fa-star" style="font-size:0.6rem;"></i> Petugas</span>
                @else
                    <span class="badge badge-success"><i class="fas fa-user" style="font-size:0.6rem;"></i> Peminjam</span>
                @endif

                <!-- Info List -->
                <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid rgba(52,211,153,0.08); display:flex; flex-direction:column; gap:0.875rem; text-align:left;">
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <i class="fas fa-envelope" style="color:#4b5563; font-size:0.875rem; width:18px; text-align:center;"></i>
                        <span style="font-size:0.8125rem; color:#94a3b8; word-break:break-all;">{{ $user->Email }}</span>
                    </div>
                    @if($user->Alamat)
                    <div style="display:flex; align-items:flex-start; gap:0.75rem;">
                        <i class="fas fa-location-dot" style="color:#4b5563; font-size:0.875rem; width:18px; text-align:center; margin-top:0.125rem;"></i>
                        <span style="font-size:0.8125rem; color:#94a3b8;">{{ $user->Alamat }}</span>
                    </div>
                    @endif
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <i class="fas fa-calendar" style="color:#4b5563; font-size:0.875rem; width:18px; text-align:center;"></i>
                        <span style="font-size:0.8125rem; color:#6b7280;">Bergabung {{ $user->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                <!-- Edit Button -->
                <div style="margin-top:1.5rem;">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning" style="width:100%;" id="btn-edit-detail-user">
                        <i class="fas fa-pen"></i>
                        Edit User
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Stats + Activity -->
    <div style="display:flex; flex-direction:column; gap:1.5rem;">

        <!-- Stats -->
        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:1rem;">
            <div class="stat-card animate-fade-in">
                <div class="stat-icon" style="background:rgba(96,165,250,0.08); border-color:rgba(96,165,250,0.15); color:#60a5fa;">
                    <i class="fas fa-rotate-left"></i>
                </div>
                <div class="stat-info">
                    <p class="stat-value">{{ $user->peminjaman->count() }}</p>
                    <p class="stat-label">Total Pinjam</p>
                </div>
            </div>
            <div class="stat-card animate-fade-in" style="animation-delay:0.05s;">
                <div class="stat-icon" style="background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.15); color:#34d399;">
                    <i class="fas fa-check"></i>
                </div>
                <div class="stat-info">
                    <p class="stat-value">{{ $user->peminjaman->where('StatusPeminjaman', 'dikembalikan')->count() }}</p>
                    <p class="stat-label">Dikembalikan</p>
                </div>
            </div>
            <div class="stat-card animate-fade-in" style="animation-delay:0.1s;">
                <div class="stat-icon" style="background:rgba(248,113,113,0.08); border-color:rgba(248,113,113,0.15); color:#f87171;">
                    <i class="fas fa-bookmark"></i>
                </div>
                <div class="stat-info">
                    <p class="stat-value">{{ $user->koleksiPribadi->count() }}</p>
                    <p class="stat-label">Koleksi</p>
                </div>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="card animate-fade-in" style="animation-delay:0.15s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                    <i class="fas fa-clock-rotate-left" style="color:#60a5fa;"></i>
                    Riwayat Peminjaman
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                @if($user->peminjaman->count() > 0)
                <div style="display:flex; flex-direction:column;">
                    @foreach($user->peminjaman->take(5) as $index => $pinjam)
                    <div style="
                        display: flex; align-items: center; gap: 1rem;
                        padding: 1rem 1.5rem;
                        border-bottom: {{ $index < 4 && $index < $user->peminjaman->count() - 1 ? '1px solid rgba(52,211,153,0.06)' : 'none' }};
                    ">
                        <!-- Book Thumbnail -->
                        <div style="
                            width: 40px; height: 52px; border-radius: 6px;
                            background: linear-gradient(135deg, #0d2318, #162e1e);
                            overflow: hidden; flex-shrink: 0;
                            display: flex; align-items: center; justify-content: center;
                            color: rgba(52,211,153,0.15);
                        ">
                            @if($pinjam->buku->Cover)
                                <img src="{{ Storage::url($pinjam->buku->Cover) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <i class="fas fa-book" style="font-size:0.875rem;"></i>
                            @endif
                        </div>

                        <div style="flex:1;">
                            <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5; margin-bottom:0.2rem;" class="line-clamp-1">{{ $pinjam->buku->Judul }}</p>
                            <p style="font-size:0.775rem; color:#6b7280;">{{ $pinjam->TanggalPeminjaman->format('d M Y') }}</p>
                        </div>

                        @if($pinjam->StatusPeminjaman == 'dipinjam')
                            @if($pinjam->isDue())
                                <span class="badge badge-danger" style="font-size:0.7rem;">Terlambat</span>
                            @else
                                <span class="badge badge-primary" style="font-size:0.7rem;">Dipinjam</span>
                            @endif
                        @else
                            <span class="badge badge-success" style="font-size:0.7rem;">Selesai</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state" style="padding:2.5rem 1rem;">
                    <i class="fas fa-book-open"></i>
                    <p>Belum ada riwayat peminjaman</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
