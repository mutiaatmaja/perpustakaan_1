@extends('layouts.app')

@section('title', 'Pinjam Buku')
@section('subtitle', 'Pilih buku yang ingin dipinjam')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card animate-fade-in">

        <div class="card-header">
            <h2 style="display:flex; align-items:center; gap:0.625rem;">
                <span style="width:28px; height:28px; background:rgba(52,211,153,0.1); border:1px solid rgba(52,211,153,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#34d399; font-size:0.75rem;">
                    <i class="fas fa-rotate-left"></i>
                </span>
                Pinjam Buku
            </h2>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm" id="btn-kembali-pinjam">
                <i class="fas fa-arrow-left"></i>
                Katalog
            </a>
        </div>

        <form action="{{ route('peminjaman.store.user') }}" method="POST">
            @csrf
            <div class="card-body" style="display:flex; flex-direction:column; gap:1.25rem;">

                <div>
                    <label for="BukuID" class="form-label">Pilih Buku <span style="color:#f87171;">*</span></label>
                    <select name="BukuID" id="BukuID" class="form-input" required>
                        <option value="">— Pilih Buku —</option>
                        @foreach($buku as $item)
                            <option value="{{ $item->BukuID }}" {{ old('BukuID') == $item->BukuID ? 'selected' : '' }}>
                                {{ $item->Judul }} — {{ $item->Penulis }}
                            </option>
                        @endforeach
                    </select>
                    @error('BukuID')
                        <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Box -->
                <div style="
                    background: rgba(251,146,60,0.06);
                    border: 1px solid rgba(251,146,60,0.2);
                    border-radius: 0.875rem;
                    padding: 1rem 1.25rem;
                    display: flex;
                    align-items: flex-start;
                    gap: 0.875rem;
                ">
                    <i class="fas fa-circle-info" style="color:#fb923c; font-size:1rem; margin-top:0.125rem; flex-shrink:0;"></i>
                    <div>
                        <p style="font-weight:600; color:#fb923c; font-size:0.875rem; margin-bottom:0.375rem;">Ketentuan Peminjaman</p>
                        <ul style="font-size:0.8125rem; color:rgba(251,146,60,0.75); line-height:1.9; list-style:none; padding:0;">
                            <li>• Maksimal masa pinjam adalah <strong style="color:#fb923c;">14 hari</strong></li>
                            <li>• Keterlambatan pengembalian akan dicatat dalam sistem</li>
                            <li>• Pastikan buku dalam kondisi baik saat dikembalikan</li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div style="
                padding: 1.25rem 1.5rem;
                border-top: 1px solid rgba(52,211,153,0.06);
                display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem;
                background: rgba(255,255,255,0.01);
            ">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary" id="btn-batal-pinjam">
                    <i class="fas fa-xmark"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btn-konfirmasi-pinjam">
                    <i class="fas fa-check"></i>
                    Konfirmasi Pinjam
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
