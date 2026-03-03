@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('subtitle', 'Kelola kategori / genre buku')

@section('header-actions')
    <a href="{{ route('kategori.create') }}" class="btn btn-primary" id="btn-tambah-kategori">
        <i class="fas fa-plus"></i>
        Tambah Kategori
    </a>
@endsection

@section('content')
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:1.25rem;">

        @forelse($kategori as $kat)
            <div class="card animate-fade-in" id="card-kategori-{{ $kat->KategoriID }}"
                style="transition: transform 0.25s, box-shadow 0.25s; cursor:default;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 40px rgba(0,0,0,0.35)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                <div class="card-body">
                    <!-- Icon + Actions -->
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem;">
                        <div
                            style="
                    width: 48px; height: 48px;
                    background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                    border: 1px solid rgba(52,211,153,0.2);
                    border-radius: 14px;
                    display: flex; align-items: center; justify-content: center;
                    color: #34d399; font-size: 1.125rem;
                ">
                            <i class="fas fa-tag"></i>
                        </div>

                        <div style="display:flex; gap:0.375rem;">
                            <a href="{{ route('kategori.edit', $kat) }}" class="btn btn-warning btn-sm"
                                id="btn-edit-kategori-{{ $kat->KategoriID }}" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $kat) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    id="btn-hapus-kategori-{{ $kat->KategoriID }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <h3
                        style="font-size:1rem; font-weight:700; color:#ecfdf5; margin-bottom:0.375rem; font-family:'Space Grotesk',sans-serif;">
                        {{ $kat->NamaKategori }}
                    </h3>
                    <p style="font-size:0.8125rem; color:#6b7280;">
                        <span style="color:#34d399; font-weight:600;">{{ $kat->buku_count }}</span> buku tersedia
                    </p>
                </div>
            </div>
        @empty
            <div style="grid-column:1/-1;">
                <div class="card animate-fade-in">
                    <div class="empty-state" style="padding:5rem 2rem;">
                        <i class="fas fa-tags" style="font-size:3.5rem;"></i>
                        <p style="font-size:1.125rem; font-weight:600;">Belum ada kategori</p>
                        <small>Tambahkan kategori untuk mengorganisir koleksi buku</small>
                        <a href="{{ route('kategori.create') }}" class="btn btn-primary" style="margin-top:1.5rem;"
                            id="btn-tambah-kategori-empty">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
