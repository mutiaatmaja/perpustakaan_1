@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('subtitle', 'Jelajahi koleksi buku perpustakaan')

@section('header-actions')
    @if (auth()->user()->canManageBooks())
        <a href="{{ route('buku.create') }}" class="btn btn-primary" id="btn-tambah-buku">
            <i class="fas fa-plus"></i>
            Tambah Buku
        </a>
    @endif
@endsection

@section('content')
    <div style="display:flex; flex-direction:column; gap:1.5rem;">

        <!-- Search & Filter -->
        <div class="card animate-fade-in">
            <div class="card-body" style="padding:1.25rem 1.5rem;">
                <form action="{{ route('buku.index') }}" method="GET"
                    style="display:flex; flex-wrap:wrap; gap:0.875rem; align-items:flex-end;">
                    <div style="flex:1; min-width:220px; position:relative;">
                        <span
                            style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#4b5563; font-size:0.875rem; pointer-events:none;">
                            <i class="fas fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-input"
                            style="padding-left:2.75rem;" placeholder="Cari judul, penulis, atau penerbit..."
                            id="search-buku">
                    </div>
                    <div style="min-width:180px;">
                        <select name="kategori" class="form-input" id="filter-kategori">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->KategoriID }}"
                                    {{ request('kategori') == $kat->KategoriID ? 'selected' : '' }}>
                                    {{ $kat->NamaKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" id="btn-filter-buku">
                        <i class="fas fa-sliders"></i>
                        Filter
                    </button>
                    @if (request('search') || request('kategori'))
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary" id="btn-reset-filter">
                            <i class="fas fa-xmark"></i>
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Book Grid -->
        @if ($buku->count() > 0)
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(170px, 1fr)); gap:1.25rem;">
                @foreach ($buku as $item)
                    <div class="book-card animate-fade-in" id="book-{{ $item->BukuID }}">
                        <a href="{{ route('buku.show', $item) }}" style="text-decoration:none; display:block;">
                            <div class="book-cover">
                                @if ($item->Cover)
                                    <img src="{{ Str::startsWith($item->Cover, 'http') ? $item->Cover : Storage::url($item->Cover) }}"
                                        alt="{{ $item->Judul }}">
                                @else
                                    <div class="book-cover-placeholder">
                                        <i class="fas fa-book" style="font-size:3rem; color:rgba(52,211,153,0.15);"></i>
                                    </div>
                                @endif
                                <div class="book-overlay">
                                    @if ($item->isAvailable())
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Tersedia</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-xmark"></i> Dipinjam</span>
                                    @endif
                                </div>
                            </div>
                        </a>

                        <div style="padding:1rem;">
                            <a href="{{ route('buku.show', $item) }}" style="text-decoration:none;">
                                <h3 class="line-clamp-2"
                                    style="font-size:0.875rem; font-weight:600; color:#ecfdf5; line-height:1.45; transition:color 0.2s;">
                                    {{ $item->Judul }}
                                </h3>
                            </a>
                            <p class="line-clamp-1" style="font-size:0.775rem; color:#6b7280; margin-top:0.25rem;">
                                {{ $item->Penulis }}</p>

                            <div
                                style="display:flex; align-items:center; justify-content:space-between; margin-top:0.625rem;">
                                <span
                                    style="font-size:0.7rem; color:#4b5563; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.06); padding:0.2rem 0.5rem; border-radius:4px;">
                                    {{ $item->TahunTerbit }}
                                </span>
                                <div style="display:flex; gap:2px;">
                                    @php $rating = $item->getAverageRating(); @endphp
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star"
                                            style="font-size:0.6rem; color:{{ $i <= $rating ? '#f59e0b' : '#2d374850' }};"></i>
                                    @endfor
                                </div>
                            </div>

                            @if (auth()->user()->canManageBooks())
                                <div
                                    style="display:flex; gap:0.5rem; margin-top:0.875rem; padding-top:0.875rem; border-top:1px solid rgba(52,211,153,0.06);">
                                    <a href="{{ route('buku.edit', $item) }}" class="btn btn-secondary btn-sm"
                                        style="flex:1;" id="btn-edit-buku-{{ $item->BukuID }}">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('buku.destroy', $item) }}" method="POST" style="flex:1;"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;"
                                            id="btn-hapus-buku-{{ $item->BukuID }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div style="display:flex; justify-content:center;">
                {{ $buku->withQueryString()->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="card animate-fade-in">
                <div class="empty-state" style="padding:5rem 2rem;">
                    <i class="fas fa-book-open" style="font-size:3.5rem;"></i>
                    <p style="font-size:1.125rem; font-weight:600;">Tidak ada buku ditemukan</p>
                    <small>Coba ubah kata kunci pencarian atau filter kategori</small>
                    @if (auth()->user()->canManageBooks())
                        <a href="{{ route('buku.create') }}" class="btn btn-primary" style="margin-top:1.5rem;"
                            id="btn-tambah-buku-empty">
                            <i class="fas fa-plus"></i> Tambah Buku Baru
                        </a>
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection
