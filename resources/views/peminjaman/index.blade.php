@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('subtitle', 'Kelola peminjaman buku perpustakaan')

@section('header-actions')
@if(auth()->user()->canManageBooks())
<a href="{{ route('peminjaman.create') }}" class="btn btn-primary" id="btn-tambah-peminjaman">
    <i class="fas fa-plus"></i>
    Tambah Peminjaman
</a>
@endif
@endsection

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">

    <!-- Filter -->
    <div class="card animate-fade-in">
        <div class="card-body" style="padding:1.25rem 1.5rem;">
            <form action="{{ route('peminjaman.index') }}" method="GET" style="display:flex; flex-wrap:wrap; gap:0.875rem; align-items:flex-end;">
                <div style="flex:1; min-width:220px; position:relative;">
                    <span style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#4b5563; font-size:0.875rem; pointer-events:none;">
                        <i class="fas fa-magnifying-glass"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-input"
                        style="padding-left:2.75rem;"
                        placeholder="Cari judul buku atau nama peminjam..."
                        id="search-peminjaman"
                    >
                </div>
                <div style="min-width:180px;">
                    <select name="status" class="form-input" id="filter-status">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" id="btn-filter-peminjaman">
                    <i class="fas fa-sliders"></i>
                    Filter
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary" id="btn-reset-peminjaman">
                    <i class="fas fa-xmark"></i>
                    Reset
                </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card animate-fade-in" style="animation-delay:0.1s;">
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Buku</th>
                        @if(auth()->user()->canManageBooks())
                        <th>Peminjam</th>
                        @endif
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $item)
                    <tr id="row-peminjaman-{{ $item->PeminjamanID }}">
                        <td style="color:#4b5563; font-size:0.8rem;">{{ $peminjaman->firstItem() + $index }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:0.875rem;">
                                <div style="
                                    width:40px; height:52px;
                                    border-radius:6px;
                                    overflow:hidden;
                                    flex-shrink:0;
                                    background: linear-gradient(135deg, #0d2318, #162e1e);
                                    display:flex; align-items:center; justify-content:center;
                                    color:rgba(52,211,153,0.2);
                                ">
                                    @if($item->buku->Cover)
                                        <img src="{{ Storage::url($item->buku->Cover) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <i class="fas fa-book" style="font-size:0.9rem;"></i>
                                    @endif
                                </div>
                                <div>
                                    <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5;">{{ Str::limit($item->buku->Judul, 35) }}</p>
                                    <p style="font-size:0.75rem; color:#6b7280; margin-top:0.125rem;">{{ $item->buku->Penulis }}</p>
                                </div>
                            </div>
                        </td>
                        @if(auth()->user()->canManageBooks())
                        <td>
                            <div style="display:flex; align-items:center; gap:0.625rem;">
                                <div style="
                                    width:32px; height:32px;
                                    background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                                    border: 1px solid rgba(52,211,153,0.15);
                                    border-radius:50%;
                                    display:flex; align-items:center; justify-content:center;
                                    color:#34d399; font-size:0.75rem; font-weight:700;
                                    flex-shrink:0;
                                ">
                                    {{ strtoupper(substr($item->user->NamaLengkap, 0, 1)) }}
                                </div>
                                <span style="font-size:0.875rem; color:#a7f3d0;">{{ $item->user->NamaLengkap }}</span>
                            </div>
                        </td>
                        @endif
                        <td style="font-size:0.8125rem; white-space:nowrap;">{{ $item->TanggalPeminjaman->format('d M Y') }}</td>
                        <td style="font-size:0.8125rem; white-space:nowrap;">{{ $item->getDueDate()->format('d M Y') }}</td>
                        <td style="font-size:0.8125rem; white-space:nowrap; color:#6b7280;">
                            {{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d M Y') : '—' }}
                        </td>
                        <td>
                            @if($item->StatusPeminjaman == 'dipinjam')
                                @if($item->isDue())
                                    <span class="badge badge-danger"><i class="fas fa-triangle-exclamation"></i> Terlambat</span>
                                @else
                                    <span class="badge badge-primary"><i class="fas fa-rotate-left"></i> Dipinjam</span>
                                @endif
                            @elseif($item->StatusPeminjaman == 'dikembalikan')
                                <span class="badge badge-success"><i class="fas fa-check"></i> Dikembalikan</span>
                            @else
                                <span class="badge badge-danger">{{ ucfirst($item->StatusPeminjaman) }}</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-secondary btn-sm" id="btn-detail-peminjaman-{{ $item->PeminjamanID }}" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->canManageBooks() && $item->StatusPeminjaman == 'dipinjam')
                                <form action="{{ route('peminjaman.return', $item) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" id="btn-kembali-{{ $item->PeminjamanID }}" title="Kembalikan">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->canManageBooks() ? 8 : 7 }}" style="padding:0;">
                            <div class="empty-state">
                                <i class="fas fa-rotate-left"></i>
                                <p>Tidak ada data peminjaman</p>
                                <small>Belum ada transaksi peminjaman yang tercatat</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($peminjaman->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid rgba(52,211,153,0.06);">
            {{ $peminjaman->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
