@extends('layouts.app')

@section('title', 'Edit Buku')
@section('subtitle', 'Perbarui informasi buku')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="card animate-fade-in">

        <div class="card-header">
            <h2 style="display:flex; align-items:center; gap:0.625rem;" class="line-clamp-1">
                <span style="width:28px; height:28px; background:rgba(251,146,60,0.1); border:1px solid rgba(251,146,60,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#fb923c; font-size:0.75rem; flex-shrink:0;">
                    <i class="fas fa-pen"></i>
                </span>
                Edit: {{ Str::limit($buku->Judul, 40) }}
            </h2>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm" id="btn-kembali-edit" style="flex-shrink:0;">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <form action="{{ route('buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body" style="display:flex; flex-direction:column; gap:1.25rem;">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

                    <!-- Judul (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="Judul" class="form-label">Judul Buku <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Judul" id="Judul" value="{{ old('Judul', $buku->Judul) }}" class="form-input" required>
                        @error('Judul')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penulis -->
                    <div>
                        <label for="Penulis" class="form-label">Penulis <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Penulis" id="Penulis" value="{{ old('Penulis', $buku->Penulis) }}" class="form-input" required>
                        @error('Penulis')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label for="Penerbit" class="form-label">Penerbit <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Penerbit" id="Penerbit" value="{{ old('Penerbit', $buku->Penerbit) }}" class="form-input" required>
                        @error('Penerbit')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Terbit -->
                    <div>
                        <label for="TahunTerbit" class="form-label">Tahun Terbit <span style="color:#f87171;">*</span></label>
                        <input type="number" name="TahunTerbit" id="TahunTerbit" value="{{ old('TahunTerbit', $buku->TahunTerbit) }}" class="form-input" min="1800" max="{{ date('Y') }}" required>
                        @error('TahunTerbit')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="Stok" class="form-label">Jumlah Stok <span style="color:#f87171;">*</span></label>
                        <input type="number" name="Stok" id="Stok" value="{{ old('Stok', $buku->Stok) }}" class="form-input" min="1" required>
                        @error('Stok')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="Deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="Deskripsi" id="Deskripsi" rows="4" class="form-input">{{ old('Deskripsi', $buku->Deskripsi) }}</textarea>
                        @error('Deskripsi')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori (full width) -->
                    <div style="grid-column:1/-1;">
                        <label class="form-label">Kategori</label>
                        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:0.625rem; margin-top:0.5rem;">
                            @foreach($kategori as $kat)
                            <label style="
                                display: flex; align-items: center; gap: 0.625rem;
                                padding: 0.625rem 0.875rem;
                                background: rgba(255,255,255,0.02);
                                border: 1px solid rgba(52,211,153,0.08);
                                border-radius: 0.625rem;
                                cursor: pointer;
                                transition: all 0.2s;
                                font-size: 0.875rem;
                                color: #94a3b8;
                            " onmouseover="this.style.background='rgba(52,211,153,0.06)'; this.style.borderColor='rgba(52,211,153,0.2)'; this.style.color='#ecfdf5';"
                               onmouseout="this.style.background='rgba(255,255,255,0.02)'; this.style.borderColor='rgba(52,211,153,0.08)'; this.style.color='#94a3b8';">
                                <input
                                    type="checkbox"
                                    name="kategori[]"
                                    value="{{ $kat->KategoriID }}"
                                    style="width:16px; height:16px; accent-color:#34d399; cursor:pointer;"
                                    {{ in_array($kat->KategoriID, old('kategori', $bukuKategori)) ? 'checked' : '' }}
                                >
                                {{ $kat->NamaKategori }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Cover (full width) -->
                    <div style="grid-column:1/-1;">
                        <label class="form-label">Cover Buku</label>
                        <div style="
                            border: 2px dashed rgba(52,211,153,0.2);
                            border-radius: 0.875rem;
                            padding: 2rem;
                            text-align: center;
                            cursor: pointer;
                            transition: all 0.3s;
                        " onclick="document.getElementById('Cover').click();"
                           onmouseover="this.style.borderColor='rgba(52,211,153,0.4)'; this.style.background='rgba(52,211,153,0.03)';"
                           onmouseout="this.style.borderColor='rgba(52,211,153,0.2)'; this.style.background='transparent';">
                            <input type="file" name="Cover" id="Cover" accept="image/*" style="display:none;" onchange="previewImage(this)">

                            <div id="preview-container" style="{{ $buku->Cover ? '' : 'display:none;' }} margin-bottom:1rem;">
                                <img id="preview-image"
                                    src="{{ $buku->Cover ? (Str::startsWith($buku->Cover, 'http') ? $buku->Cover : Storage::url($buku->Cover)) : '' }}"
                                    alt="Preview"
                                    style="max-height:180px; max-width:160px; margin:0 auto; border-radius:8px; object-fit:cover;">
                                <p style="font-size:0.8rem; color:#6b7280; margin-top:0.625rem;">Klik untuk ganti cover</p>
                            </div>

                            <div id="upload-placeholder" style="{{ $buku->Cover ? 'display:none;' : '' }}">
                                <div style="
                                    width: 48px; height: 48px;
                                    background: rgba(52,211,153,0.08);
                                    border: 1px solid rgba(52,211,153,0.15);
                                    border-radius: 12px;
                                    display: flex; align-items: center; justify-content: center;
                                    margin: 0 auto 0.875rem;
                                    color: #34d399; font-size: 1.125rem;
                                ">
                                    <i class="fas fa-cloud-arrow-up"></i>
                                </div>
                                <p style="font-size:0.9375rem; font-weight:600; color:#ecfdf5; margin-bottom:0.25rem;">Klik untuk upload cover baru</p>
                                <p style="font-size:0.8rem; color:#6b7280;">PNG, JPG, GIF maksimal 2MB</p>
                            </div>
                        </div>
                        @error('Cover')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div style="
                padding: 1.25rem 1.5rem;
                border-top: 1px solid rgba(52,211,153,0.06);
                display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem;
                background: rgba(255,255,255,0.01);
            ">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary" id="btn-batal-edit">
                    <i class="fas fa-xmark"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btn-simpan-edit">
                    <i class="fas fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('preview-image');
    const previewContainer = document.getElementById('preview-container');
    const placeholder = document.getElementById('upload-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection