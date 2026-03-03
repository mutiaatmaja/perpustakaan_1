@extends('layouts.app')

@section('title', 'Koleksi Saya')
@section('subtitle', 'Buku favorit yang Anda simpan')

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">

    @if($koleksi->count() > 0)
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:1.25rem;">
        @foreach($koleksi as $item)
        <div class="book-card animate-fade-in" id="koleksi-{{ $item->KoleksiID }}">
            <a href="{{ route('buku.show', $item->buku) }}" style="text-decoration:none; display:block;">
                <div class="book-cover">
                    @if($item->buku->Cover)
                        <img src="{{ Storage::url($item->buku->Cover) }}" alt="{{ $item->buku->Judul }}">
                    @else
                        <div class="book-cover-placeholder">
                            <i class="fas fa-book" style="font-size:2.5rem; color:rgba(52,211,153,0.15);"></i>
                        </div>
                    @endif
                    <!-- Favorite Badge -->
                    <div style="position:absolute; top:0.75rem; right:0.75rem;">
                        <div style="
                            width: 30px; height: 30px;
                            background: rgba(248,113,113,0.15);
                            border: 1px solid rgba(248,113,113,0.25);
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            color: #f87171; font-size: 0.75rem;
                            backdrop-filter: blur(4px);
                        ">
                            <i class="fas fa-heart"></i>
                        </div>
                    </div>
                </div>
            </a>

            <div style="padding:1rem;">
                <a href="{{ route('buku.show', $item->buku) }}" style="text-decoration:none;">
                    <h3 class="line-clamp-2" style="font-size:0.875rem; font-weight:600; color:#ecfdf5; line-height:1.45; margin-bottom:0.25rem;">
                        {{ $item->buku->Judul }}
                    </h3>
                </a>
                <p class="line-clamp-1" style="font-size:0.775rem; color:#6b7280; margin-bottom:0.875rem;">{{ $item->buku->Penulis }}</p>

                <div style="display:flex; gap:0.4rem;">
                    @if($item->buku->isAvailable())
                    <form action="{{ route('peminjaman.store.user') }}" method="POST" style="flex:1;">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $item->buku->BukuID }}">
                        <button type="submit" class="btn btn-primary btn-sm" style="width:100%;" id="btn-pinjam-koleksi-{{ $item->KoleksiID }}">
                            <i class="fas fa-rotate-left" style="font-size:0.7rem;"></i>
                        </button>
                    </form>
                    @else
                    <button class="btn btn-secondary btn-sm" style="flex:1;" disabled>
                        <i class="fas fa-clock" style="font-size:0.7rem;"></i>
                    </button>
                    @endif

                    <form action="{{ route('koleksi.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus dari koleksi?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" id="btn-hapus-koleksi-{{ $item->KoleksiID }}">
                            <i class="fas fa-trash" style="font-size:0.7rem;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @else
    <div class="card animate-fade-in">
        <div class="empty-state" style="padding:6rem 2rem;">
            <i class="fas fa-heart" style="font-size:3.5rem; color:rgba(248,113,113,0.3);"></i>
            <p style="font-size:1.125rem; font-weight:600;">Koleksi Anda Masih Kosong</p>
            <small>Simpan buku favorit untuk akses yang lebih mudah</small>
            <a href="{{ route('buku.index') }}" class="btn btn-primary" style="margin-top:1.5rem;" id="btn-jelajahi-buku">
                <i class="fas fa-magnifying-glass"></i>
                Jelajahi Buku
            </a>
        </div>
    </div>
    @endif

</div>
@endsection
