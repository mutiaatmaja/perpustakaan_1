@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Laporan dan statistik perpustakaan')

@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:1.5rem;">

    <!-- Laporan Peminjaman -->
    <a href="{{ route('laporan.peminjaman') }}" id="card-laporan-peminjaman" style="text-decoration:none; display:block;" >
        <div class="card animate-fade-in" style="text-align:center; transition:transform 0.25s, box-shadow 0.25s;"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(0,0,0,0.4)';"
             onmouseout="this.style.transform=''; this.style.boxShadow='';">
            <div class="card-body" style="padding:2.5rem 1.5rem;">
                <div style="
                    width: 72px; height: 72px;
                    background: linear-gradient(135deg, rgba(96,165,250,0.2), rgba(59,130,246,0.1));
                    border: 1px solid rgba(96,165,250,0.25);
                    border-radius: 20px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1.75rem;
                    color: #60a5fa;
                    margin: 0 auto 1.5rem;
                    transition: transform 0.3s;
                " onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='';">
                    <i class="fas fa-rotate-left"></i>
                </div>
                <h3 style="font-family:'Space Grotesk',sans-serif; font-size:1.125rem; font-weight:700; color:#ecfdf5; margin-bottom:0.5rem;">Laporan Peminjaman</h3>
                <p style="font-size:0.875rem; color:#6b7280; line-height:1.6;">Statistik dan riwayat peminjaman buku perpustakaan</p>

                <div style="margin-top:1.25rem; display:inline-flex; align-items:center; gap:0.5rem; color:#60a5fa; font-size:0.875rem; font-weight:600;">
                    Lihat Laporan <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
                </div>
            </div>
        </div>
    </a>

    <!-- Laporan Buku -->
    <a href="{{ route('laporan.buku') }}" id="card-laporan-buku" style="text-decoration:none; display:block;">
        <div class="card animate-fade-in" style="text-align:center; transition:transform 0.25s, box-shadow 0.25s; animation-delay:0.05s;"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(0,0,0,0.4)';"
             onmouseout="this.style.transform=''; this.style.boxShadow='';">
            <div class="card-body" style="padding:2.5rem 1.5rem;">
                <div style="
                    width: 72px; height: 72px;
                    background: linear-gradient(135deg, rgba(52,211,153,0.2), rgba(16,185,129,0.1));
                    border: 1px solid rgba(52,211,153,0.25);
                    border-radius: 20px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1.75rem;
                    color: #34d399;
                    margin: 0 auto 1.5rem;
                    transition: transform 0.3s;
                " onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='';">
                    <i class="fas fa-book"></i>
                </div>
                <h3 style="font-family:'Space Grotesk',sans-serif; font-size:1.125rem; font-weight:700; color:#ecfdf5; margin-bottom:0.5rem;">Laporan Buku</h3>
                <p style="font-size:0.875rem; color:#6b7280; line-height:1.6;">Statistik koleksi buku dan buku terpopuler</p>

                <div style="margin-top:1.25rem; display:inline-flex; align-items:center; gap:0.5rem; color:#34d399; font-size:0.875rem; font-weight:600;">
                    Lihat Laporan <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
                </div>
            </div>
        </div>
    </a>

    <!-- Laporan User -->
    <a href="{{ route('laporan.user') }}" id="card-laporan-user" style="text-decoration:none; display:block;">
        <div class="card animate-fade-in" style="text-align:center; transition:transform 0.25s, box-shadow 0.25s; animation-delay:0.1s;"
             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(0,0,0,0.4)';"
             onmouseout="this.style.transform=''; this.style.boxShadow='';">
            <div class="card-body" style="padding:2.5rem 1.5rem;">
                <div style="
                    width: 72px; height: 72px;
                    background: linear-gradient(135deg, rgba(251,146,60,0.2), rgba(245,158,11,0.1));
                    border: 1px solid rgba(251,146,60,0.25);
                    border-radius: 20px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1.75rem;
                    color: #fb923c;
                    margin: 0 auto 1.5rem;
                    transition: transform 0.3s;
                " onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='';">
                    <i class="fas fa-users"></i>
                </div>
                <h3 style="font-family:'Space Grotesk',sans-serif; font-size:1.125rem; font-weight:700; color:#ecfdf5; margin-bottom:0.5rem;">Laporan User</h3>
                <p style="font-size:0.875rem; color:#6b7280; line-height:1.6;">Statistik pengguna dan peminjam aktif sistem</p>

                <div style="margin-top:1.25rem; display:inline-flex; align-items:center; gap:0.5rem; color:#fb923c; font-size:0.875rem; font-weight:600;">
                    Lihat Laporan <i class="fas fa-arrow-right" style="font-size:0.75rem;"></i>
                </div>
            </div>
        </div>
    </a>

</div>
@endsection
