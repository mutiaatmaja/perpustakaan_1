@extends('layouts.app')

@section('title', $buku->Judul)
@section('subtitle', 'Detail Buku')

@section('header-actions')
<a href="{{ route('buku.index') }}" class="btn btn-secondary" id="btn-kembali-detail">
    <i class="fas fa-arrow-left"></i>
    Kembali
</a>
@endsection

@section('content')
<div style="display:grid; grid-template-columns: 280px 1fr; gap:2rem; align-items:start;">

    <!-- Left: Cover + Actions -->
    <div style="position:sticky; top:6rem;">
        <div class="card animate-fade-in">
            <!-- Book Cover -->
            <div style="
                aspect-ratio: 3/4;
                position: relative;
                overflow: hidden;
                background: linear-gradient(135deg, #0d2318, #162e1e, #1a3b25);
                border-radius:1.25rem 1.25rem 0 0;
            ">
                @if($buku->Cover)
                    <img
                        src="{{ Str::startsWith($buku->Cover, 'http') ? $buku->Cover : Storage::url($buku->Cover) }}"
                        alt="{{ $buku->Judul }}"
                        style="width:100%; height:100%; object-fit:cover;"
                    >
                @else
                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-book" style="font-size:4rem; color:rgba(52,211,153,0.15);"></i>
                    </div>
                @endif

                <!-- Availability Overlay -->
                <div style="
                    position: absolute;
                    top: 1rem;
                    right: 1rem;
                ">
                    @if($buku->isAvailable())
                        <span class="badge badge-success" style="font-size:0.7rem; padding:0.3rem 0.75rem;">
                            <i class="fas fa-check"></i>
                            Tersedia
                        </span>
                    @else
                        <span class="badge badge-danger" style="font-size:0.7rem; padding:0.3rem 0.75rem;">
                            <i class="fas fa-xmark"></i>
                            Dipinjam
                        </span>
                    @endif
                </div>
            </div>

            <!-- Stock Info -->
            <div style="
                padding: 1rem 1.25rem;
                border-bottom: 1px solid rgba(52,211,153,0.06);
                display: flex;
                align-items: center;
                justify-content: space-between;
            ">
                <div style="text-align:center; flex:1;">
                    <p style="font-family:'Space Grotesk',sans-serif; font-size:1.5rem; font-weight:700; color:#ecfdf5;">{{ $buku->getAvailableStock() }}</p>
                    <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em;">Tersedia</p>
                </div>
                <div style="width:1px; height:40px; background:rgba(52,211,153,0.1);"></div>
                <div style="text-align:center; flex:1;">
                    <p style="font-family:'Space Grotesk',sans-serif; font-size:1.5rem; font-weight:700; color:#ecfdf5;">{{ $buku->Stok }}</p>
                    <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em;">Total Stok</p>
                </div>
            </div>

            <!-- Actions -->
            <div style="padding:1.25rem; display:flex; flex-direction:column; gap:0.625rem;">
                @if(auth()->user()->isPeminjam())
                    @if($buku->isAvailable())
                    <form action="{{ route('peminjaman.store.user') }}" method="POST">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
                        <button type="submit" class="btn btn-primary" style="width:100%;" id="btn-pinjam-buku">
                            <i class="fas fa-rotate-left"></i>
                            Pinjam Buku Ini
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="BukuID" value="{{ $buku->BukuID }}">
                        <button type="submit" class="btn btn-secondary" style="width:100%;" id="btn-simpan-koleksi">
                            <i class="fas fa-bookmark"></i>
                            Simpan ke Koleksi
                        </button>
                    </form>
                @endif

                @if(auth()->user()->canManageBooks())
                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-warning" style="width:100%;" id="btn-edit-detail-buku">
                        <i class="fas fa-pen"></i>
                        Edit Buku
                    </a>
                    <form action="{{ route('buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width:100%;" id="btn-hapus-detail-buku">
                            <i class="fas fa-trash"></i>
                            Hapus Buku
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Right: Details -->
    <div style="display:flex; flex-direction:column; gap:1.5rem;">

        <!-- Main Info -->
        <div class="card animate-fade-in" style="animation-delay:0.05s;">
            <div class="card-body" style="padding:2rem;">
                <!-- Categories -->
                <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-bottom:1.25rem;">
                    @foreach($buku->kategori as $kat)
                        <span class="badge badge-primary">
                            <i class="fas fa-tag" style="font-size:0.6rem;"></i>
                            {{ $kat->NamaKategori }}
                        </span>
                    @endforeach
                </div>

                <h1 style="font-family:'Space Grotesk',sans-serif; font-size:1.875rem; font-weight:700; color:#ecfdf5; line-height:1.3; margin-bottom:0.5rem;">
                    {{ $buku->Judul }}
                </h1>
                <p style="font-size:1rem; color:#6b7280; margin-bottom:1.5rem;">
                    oleh <span style="color:#a7f3d0; font-weight:600;">{{ $buku->Penulis }}</span>
                </p>

                <!-- Rating -->
                <div style="
                    display: flex;
                    align-items: center;
                    gap: 0.875rem;
                    padding: 1.25rem 0;
                    border-top: 1px solid rgba(52,211,153,0.06);
                    border-bottom: 1px solid rgba(52,211,153,0.06);
                    margin-bottom: 1.5rem;
                ">
                    @php $rating = $buku->getAverageRating(); @endphp
                    <div style="display:flex; gap:3px;">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star" style="font-size:1.125rem; color:{{ $i <= $rating ? '#f59e0b' : '#2d3748' }};"></i>
                        @endfor
                    </div>
                    <span style="font-size:0.875rem; color:#94a3b8;">
                        <span style="color:#ecfdf5; font-weight:600; font-family:'Space Grotesk',sans-serif;">{{ number_format($rating, 1) }}</span>
                        dari 5
                        <span style="color:#6b7280;">({{ $buku->ulasan->count() }} ulasan)</span>
                    </span>
                </div>

                <!-- Detail Grid -->
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:1rem;">
                    <div style="
                        padding: 1rem;
                        background: rgba(255,255,255,0.02);
                        border: 1px solid rgba(52,211,153,0.06);
                        border-radius: 0.75rem;
                    ">
                        <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.4rem;">Penerbit</p>
                        <p style="font-size:0.9rem; font-weight:600; color:#ecfdf5;">{{ $buku->Penerbit }}</p>
                    </div>
                    <div style="
                        padding: 1rem;
                        background: rgba(255,255,255,0.02);
                        border: 1px solid rgba(52,211,153,0.06);
                        border-radius: 0.75rem;
                    ">
                        <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.4rem;">Tahun Terbit</p>
                        <p style="font-size:0.9rem; font-weight:600; color:#ecfdf5;">{{ $buku->TahunTerbit }}</p>
                    </div>
                    <div style="
                        padding: 1rem;
                        background: rgba(255,255,255,0.02);
                        border: 1px solid rgba(52,211,153,0.06);
                        border-radius: 0.75rem;
                    ">
                        <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.4rem;">Total Stok</p>
                        <p style="font-size:0.9rem; font-weight:600; color:#ecfdf5;">{{ $buku->Stok }} eksemplar</p>
                    </div>
                    <div style="
                        padding: 1rem;
                        background: rgba(255,255,255,0.02);
                        border: 1px solid rgba(52,211,153,0.06);
                        border-radius: 0.75rem;
                    ">
                        <p style="font-size:0.7rem; color:#6b7280; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:0.4rem;">Total Pinjaman</p>
                        <p style="font-size:0.9rem; font-weight:600; color:#ecfdf5;">{{ $buku->Stok - $buku->getAvailableStock() }} kali</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        @if($buku->Deskripsi)
        <div class="card animate-fade-in" style="animation-delay:0.1s;">
            <div class="card-header">
                <h2 style="display:flex; align-items:center; gap:0.625rem;">
                    <span style="width:28px; height:28px; background:rgba(96,165,250,0.1); border:1px solid rgba(96,165,250,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#60a5fa; font-size:0.75rem;">
                        <i class="fas fa-align-left"></i>
                    </span>
                    Deskripsi
                </h2>
            </div>
            <div class="card-body">
                <p style="color:#94a3b8; line-height:1.8; white-space:pre-line; font-size:0.9375rem;">{{ $buku->Deskripsi }}</p>
            </div>
        </div>
        @endif

        <!-- Reviews -->
        <div class="card animate-fade-in" style="animation-delay:0.15s;">
            <div class="card-header">
                <h2 style="display:flex; align-items:center; gap:0.625rem;">
                    <span style="width:28px; height:28px; background:rgba(245,158,11,0.1); border:1px solid rgba(245,158,11,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#f59e0b; font-size:0.75rem;">
                        <i class="fas fa-star"></i>
                    </span>
                    Ulasan
                    <span style="
                        display:inline-flex; align-items:center; justify-content:center;
                        min-width:24px; height:20px;
                        background: rgba(52,211,153,0.1);
                        border: 1px solid rgba(52,211,153,0.2);
                        border-radius: 999px;
                        font-size: 0.7rem;
                        font-weight: 700;
                        color: #34d399;
                        padding: 0 0.5rem;
                    ">{{ $buku->ulasan->count() }}</span>
                </h2>
            </div>
            <div class="card-body">

                <!-- Add Review Form -->
                <form action="{{ route('ulasan.store', $buku) }}" method="POST" style="margin-bottom:2rem; padding-bottom:2rem; border-bottom:1px solid rgba(52,211,153,0.06);">
                    @csrf
                    <div style="display:flex; align-items:flex-start; gap:0.875rem;">
                        <div style="
                            width: 40px;
                            height: 40px;
                            border-radius: 50%;
                            background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                            border: 1px solid rgba(52,211,153,0.2);
                            display: flex; align-items: center; justify-content: center;
                            color: #34d399; font-weight: 700; font-size: 0.875rem;
                            flex-shrink: 0;
                        ">
                            {{ strtoupper(substr(auth()->user()->NamaLengkap, 0, 1)) }}
                        </div>
                        <div style="flex:1; display:flex; flex-direction:column; gap:0.875rem;">
                            <div>
                                <label class="form-label">Rating</label>
                                <div style="display:flex; gap:0.375rem;" id="rating-container">
                                    @for($i = 1; $i <= 5; $i++)
                                    <button type="button" onclick="setRating({{ $i }})" class="rating-star" data-rating="{{ $i }}" style="
                                        background: none;
                                        border: none;
                                        cursor: pointer;
                                        font-size: 1.5rem;
                                        color: #2d3748;
                                        transition: color 0.15s, transform 0.15s;
                                        padding: 0.125rem;
                                    ">
                                        <i class="fas fa-star"></i>
                                    </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="Rating" id="rating-input" value="5">
                            </div>
                            <div>
                                <textarea
                                    name="Ulasan"
                                    rows="3"
                                    class="form-input"
                                    placeholder="Tulis ulasan Anda tentang buku ini..."
                                    required
                                    id="ulasan-input"
                                ></textarea>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary" id="btn-kirim-ulasan">
                                    <i class="fas fa-paper-plane"></i>
                                    Kirim Ulasan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Reviews List -->
                @if($buku->ulasan->count() > 0)
                <div style="display:flex; flex-direction:column; gap:1.5rem;">
                    @foreach($buku->ulasan as $ulasan)
                    <div style="display:flex; gap:0.875rem;" id="ulasan-{{ $ulasan->UlasanID }}">
                        <div style="
                            width: 38px; height: 38px;
                            border-radius: 50%;
                            background: rgba(255,255,255,0.06);
                            border: 1px solid rgba(255,255,255,0.08);
                            display: flex; align-items: center; justify-content: center;
                            color: #94a3b8; font-size: 0.8rem; font-weight: 600;
                            flex-shrink: 0;
                        ">
                            {{ strtoupper(substr($ulasan->user->NamaLengkap, 0, 1)) }}
                        </div>
                        <div style="flex:1;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.375rem;">
                                <div>
                                    <span style="font-size:0.875rem; font-weight:600; color:#ecfdf5;">{{ $ulasan->user->NamaLengkap }}</span>
                                    <div style="display:flex; gap:2px; margin-top:0.2rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star" style="font-size:0.7rem; color:{{ $i <= $ulasan->Rating ? '#f59e0b' : '#2d3748' }};"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div style="display:flex; align-items:center; gap:0.75rem;">
                                    <span style="font-size:0.75rem; color:#4b5563;">{{ $ulasan->created_at->diffForHumans() }}</span>
                                    @if($ulasan->UserID === auth()->id() || auth()->user()->isAdmin())
                                    <form action="{{ route('ulasan.destroy', $ulasan) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none; border:none; cursor:pointer; color:#f87171; font-size:0.8125rem; padding:0.25rem; border-radius:4px; transition:all 0.2s;" onmouseover="this.style.background='rgba(248,113,113,0.1)'" onmouseout="this.style.background='none'">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            <p style="font-size:0.875rem; color:#94a3b8; line-height:1.7;">{{ $ulasan->Ulasan }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state" style="padding:2.5rem 1rem;">
                    <i class="fas fa-comments"></i>
                    <p>Belum ada ulasan</p>
                    <small>Jadilah yang pertama memberikan ulasan!</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function setRating(rating) {
    document.getElementById('rating-input').value = rating;
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach((star, index) => {
        const icon = star.querySelector('i');
        if (index < rating) {
            star.style.color = '#f59e0b';
            star.style.transform = 'scale(1.1)';
        } else {
            star.style.color = '#2d3748';
            star.style.transform = 'scale(1)';
        }
    });
}
// Default 5 stars
setRating(5);

// Hover effect
document.querySelectorAll('.rating-star').forEach((star) => {
    star.addEventListener('mouseenter', () => {
        const r = parseInt(star.dataset.rating);
        document.querySelectorAll('.rating-star').forEach((s, i) => {
            s.style.color = i < r ? '#fbbf24' : '#374151';
        });
    });
    star.addEventListener('mouseleave', () => {
        setRating(parseInt(document.getElementById('rating-input').value));
    });
});
</script>
@endpush

@endsection