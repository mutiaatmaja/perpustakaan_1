@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('subtitle', 'Informasi lengkap peminjaman buku')

@section('header-actions')
<a href="{{ route('peminjaman.index') }}" class="btn btn-secondary" id="btn-kembali-detail-peminjaman">
    <i class="fas fa-arrow-left"></i>
    Kembali
</a>
@endsection

@section('content')
<div style="max-width: 760px; margin: 0 auto; display:flex; flex-direction:column; gap:1.5rem;">

    <!-- Status Banner -->
    @php
        $isDipinjam = $peminjaman->StatusPeminjaman == 'dipinjam';
        $isDue = $peminjaman->isDue();
        $isDikembalikan = $peminjaman->StatusPeminjaman == 'dikembalikan';

        $bannerBg = $isDipinjam ? ($isDue ? 'rgba(248,113,113,0.08)' : 'rgba(96,165,250,0.08)') : 'rgba(52,211,153,0.08)';
        $bannerBorder = $isDipinjam ? ($isDue ? 'rgba(248,113,113,0.25)' : 'rgba(96,165,250,0.25)') : 'rgba(52,211,153,0.25)';
        $bannerColor = $isDipinjam ? ($isDue ? '#f87171' : '#60a5fa') : '#34d399';
        $bannerIcon = $isDipinjam ? ($isDue ? 'fa-triangle-exclamation' : 'fa-rotate-left') : 'fa-check-circle';
    @endphp
    <div class="card animate-fade-in" style="background:{{ $bannerBg }}; border-color:{{ $bannerBorder }};">
        <div class="card-body" style="padding:1.5rem;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:1rem;">
                    <div style="
                        width: 52px; height: 52px;
                        border-radius: 50%;
                        background: rgba(255,255,255,0.05);
                        border: 1px solid {{ $bannerBorder }};
                        display: flex; align-items: center; justify-content: center;
                        color: {{ $bannerColor }};
                        font-size: 1.25rem;
                        flex-shrink: 0;
                    ">
                        <i class="fas {{ $bannerIcon }}"></i>
                    </div>
                    <div>
                        <p style="font-weight:700; color:{{ $bannerColor }}; font-size:1rem; margin-bottom:0.25rem;">
                            @if($isDipinjam)
                                @if($isDue) Buku Terlambat Dikembalikan
                                @else Buku Sedang Dipinjam
                                @endif
                            @else Buku Sudah Dikembalikan
                            @endif
                        </p>
                        <p style="font-size:0.875rem; color:{{ $bannerColor }}; opacity:0.75;">
                            @if($isDipinjam)
                                @if($isDue) Terlambat {{ abs($peminjaman->getDaysRemaining()) }} hari
                                @else Sisa {{ $peminjaman->getDaysRemaining() }} hari lagi hingga jatuh tempo
                                @endif
                            @else Dikembalikan pada {{ $peminjaman->TanggalPengembalian->format('d F Y') }}
                            @endif
                        </p>
                    </div>
                </div>

                @if(auth()->user()->canManageBooks() && $isDipinjam)
                <form action="{{ route('peminjaman.return', $peminjaman) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success" id="btn-kembalikan-buku" onclick="return confirm('Konfirmasi pengembalian buku?')">
                        <i class="fas fa-check"></i>
                        Kembalikan Buku
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Book & Borrower Info -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

        <!-- Book Info -->
        <div class="card animate-fade-in" style="animation-delay:0.05s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem;">
                    <i class="fas fa-book" style="color:#34d399;"></i>
                    Informasi Buku
                </h3>
            </div>
            <div class="card-body">
                <div style="display:flex; gap:1rem; align-items:flex-start;">
                    <div style="
                        width: 60px; height: 80px; border-radius: 8px;
                        background: linear-gradient(135deg, #0d2318, #162e1e);
                        overflow: hidden; flex-shrink: 0;
                        display: flex; align-items: center; justify-content: center;
                        color: rgba(52,211,153,0.2);
                    ">
                        @if($peminjaman->buku->Cover)
                            <img src="{{ Storage::url($peminjaman->buku->Cover) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <i class="fas fa-book" style="font-size:1.25rem;"></i>
                        @endif
                    </div>
                    <div style="flex:1;">
                        <h4 style="font-size:0.9375rem; font-weight:600; color:#ecfdf5; margin-bottom:0.25rem; line-height:1.4;">{{ $peminjaman->buku->Judul }}</h4>
                        <p style="font-size:0.8rem; color:#94a3b8;">{{ $peminjaman->buku->Penulis }}</p>
                        <p style="font-size:0.8rem; color:#6b7280;">{{ $peminjaman->buku->Penerbit }}</p>
                        <a href="{{ route('buku.show', $peminjaman->buku) }}" style="display:inline-flex; align-items:center; gap:0.375rem; font-size:0.8rem; color:#34d399; text-decoration:none; margin-top:0.625rem;">
                            Lihat Detail <i class="fas fa-arrow-right" style="font-size:0.65rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrower Info -->
        <div class="card animate-fade-in" style="animation-delay:0.1s;">
            <div class="card-header">
                <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem;">
                    <i class="fas fa-user" style="color:#60a5fa;"></i>
                    Informasi Peminjam
                </h3>
            </div>
            <div class="card-body">
                <div style="display:flex; align-items:center; gap:1rem;">
                    <div style="
                        width: 52px; height: 52px; border-radius: 50%;
                        background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                        border: 1px solid rgba(52,211,153,0.2);
                        display: flex; align-items: center; justify-content: center;
                        color: #34d399; font-size: 1.125rem; font-weight: 700;
                        flex-shrink: 0;
                    ">
                        {{ strtoupper(substr($peminjaman->user->NamaLengkap, 0, 1)) }}
                    </div>
                    <div>
                        <h4 style="font-size:0.9375rem; font-weight:600; color:#ecfdf5; margin-bottom:0.2rem;">{{ $peminjaman->user->NamaLengkap }}</h4>
                        <p style="font-size:0.8rem; color:#94a3b8;">@{{ $peminjaman->user->Username }}</p>
                        <p style="font-size:0.8rem; color:#6b7280;">{{ $peminjaman->user->Email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card animate-fade-in" style="animation-delay:0.15s;">
        <div class="card-header">
            <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem;">
                <i class="fas fa-timeline" style="color:#f59e0b;"></i>
                Timeline Peminjaman
            </h3>
        </div>
        <div class="card-body">
            <div style="display:flex; flex-direction:column; gap:0; position:relative;">

                <!-- Vertical Line -->
                <div style="
                    position: absolute;
                    left: 19px;
                    top: 24px;
                    bottom: 24px;
                    width: 2px;
                    background: rgba(52,211,153,0.1);
                "></div>

                <!-- Event 1: Dipinjam -->
                <div style="display:flex; gap:1.25rem; align-items:flex-start; padding-bottom:1.5rem; position:relative; z-index:1;">
                    <div style="
                        width: 40px; height: 40px;
                        border-radius: 50%;
                        background: rgba(96,165,250,0.1);
                        border: 2px solid rgba(96,165,250,0.2);
                        display: flex; align-items: center; justify-content: center;
                        color: #60a5fa; font-size: 0.875rem;
                        flex-shrink: 0;
                    ">
                        <i class="fas fa-rotate-left"></i>
                    </div>
                    <div style="padding-top:0.5rem;">
                        <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5; margin-bottom:0.25rem;">Buku Dipinjam</p>
                        <p style="font-size:0.8rem; color:#6b7280;">{{ $peminjaman->TanggalPeminjaman->format('d F Y') }}</p>
                    </div>
                </div>

                <!-- Event 2: Jatuh Tempo -->
                <div style="display:flex; gap:1.25rem; align-items:flex-start; padding-bottom:1.5rem; position:relative; z-index:1;">
                    <div style="
                        width: 40px; height: 40px;
                        border-radius: 50%;
                        background: {{ $isDue ? 'rgba(248,113,113,0.1)' : 'rgba(251,146,60,0.1)' }};
                        border: 2px solid {{ $isDue ? 'rgba(248,113,113,0.25)' : 'rgba(251,146,60,0.25)' }};
                        display: flex; align-items: center; justify-content: center;
                        color: {{ $isDue ? '#f87171' : '#fb923c' }}; font-size: 0.875rem;
                        flex-shrink: 0;
                    ">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div style="padding-top:0.5rem;">
                        <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5; margin-bottom:0.25rem;">Jatuh Tempo</p>
                        <p style="font-size:0.8rem; color:#6b7280;">{{ $peminjaman->getDueDate()->format('d F Y') }}</p>
                        @if($isDipinjam && $isDue)
                            <span class="badge badge-danger" style="margin-top:0.375rem;">Terlambat {{ abs($peminjaman->getDaysRemaining()) }} hari</span>
                        @elseif($isDipinjam)
                            <span class="badge badge-warning" style="margin-top:0.375rem;">{{ $peminjaman->getDaysRemaining() }} hari lagi</span>
                        @endif
                    </div>
                </div>

                @if($peminjaman->TanggalPengembalian)
                <!-- Event 3: Dikembalikan -->
                <div style="display:flex; gap:1.25rem; align-items:flex-start; position:relative; z-index:1;">
                    <div style="
                        width: 40px; height: 40px;
                        border-radius: 50%;
                        background: rgba(52,211,153,0.1);
                        border: 2px solid rgba(52,211,153,0.25);
                        display: flex; align-items: center; justify-content: center;
                        color: #34d399; font-size: 0.875rem;
                        flex-shrink: 0;
                    ">
                        <i class="fas fa-check"></i>
                    </div>
                    <div style="padding-top:0.5rem;">
                        <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5; margin-bottom:0.25rem;">Buku Dikembalikan</p>
                        <p style="font-size:0.8rem; color:#6b7280;">{{ $peminjaman->TanggalPengembalian->format('d F Y') }}</p>
                        <span class="badge badge-success" style="margin-top:0.375rem;">Selesai</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
