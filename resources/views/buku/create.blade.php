@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('subtitle', 'Tambahkan buku baru ke perpustakaan')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="card animate-fade-in">

        <div class="card-header">
            <h2 style="display:flex; align-items:center; gap:0.625rem;">
                <span style="width:28px; height:28px; background:rgba(52,211,153,0.1); border:1px solid rgba(52,211,153,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#34d399; font-size:0.75rem;">
                    <i class="fas fa-plus"></i>
                </span>
                Form Tambah Buku
            </h2>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary btn-sm" id="btn-kembali-tambah">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="display:flex; flex-direction:column; gap:1.5rem;">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">

                    <!-- Judul (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="Judul" class="form-label">Judul Buku <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Judul" id="Judul" value="{{ old('Judul') }}" class="form-input" placeholder="Masukkan judul buku" required>
                        @error('Judul')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penulis -->
                    <div>
                        <label for="Penulis" class="form-label">Penulis <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Penulis" id="Penulis" value="{{ old('Penulis') }}" class="form-input" placeholder="Nama penulis" required>
                        @error('Penulis')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label for="Penerbit" class="form-label">Penerbit <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Penerbit" id="Penerbit" value="{{ old('Penerbit') }}" class="form-input" placeholder="Nama penerbit" required>
                        @error('Penerbit')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Terbit -->
                    <div>
                        <label for="TahunTerbit" class="form-label">Tahun Terbit <span style="color:#f87171;">*</span></label>
                        <input type="number" name="TahunTerbit" id="TahunTerbit" value="{{ old('TahunTerbit') }}" class="form-input" placeholder="{{ date('Y') }}" min="1800" max="{{ date('Y') }}" required>
                        @error('TahunTerbit')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="Stok" class="form-label">Jumlah Stok <span style="color:#f87171;">*</span></label>
                        <input type="number" name="Stok" id="Stok" value="{{ old('Stok', 1) }}" class="form-input" placeholder="1" min="1" required>
                        @error('Stok')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="Deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="Deskripsi" id="Deskripsi" rows="4" class="form-input" placeholder="Sinopsis atau deskripsi buku...">{{ old('Deskripsi') }}</textarea>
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
                                display: flex;
                                align-items: center;
                                gap: 0.625rem;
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
                                    {{ in_array($kat->KategoriID, old('kategori', [])) ? 'checked' : '' }}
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
                            padding: 2.5rem;
                            text-align: center;
                            cursor: pointer;
                            transition: all 0.3s;
                        " id="coverDropzone"
                           onclick="document.getElementById('Cover').click();"
                           onmouseover="this.style.borderColor='rgba(52,211,153,0.4)'; this.style.background='rgba(52,211,153,0.03)';"
                           onmouseout="this.style.borderColor='rgba(52,211,153,0.2)'; this.style.background='transparent';">
                            <input type="file" name="Cover" id="Cover" accept="image/*" style="display:none;" onchange="previewImage(this)">

                            <div id="preview-container" style="display:none; margin-bottom:1.25rem;">
                                <img id="preview-image" src="" alt="Preview" style="max-height:200px; max-width:180px; margin:0 auto; border-radius:8px; object-fit:cover;">
                            </div>

                            <div id="upload-placeholder">
                                <div style="
                                    width: 56px; height: 56px;
                                    background: rgba(52,211,153,0.08);
                                    border: 1px solid rgba(52,211,153,0.15);
                                    border-radius: 14px;
                                    display: flex; align-items: center; justify-content: center;
                                    margin: 0 auto 1rem;
                                    color: #34d399; font-size: 1.25rem;
                                ">
                                    <i class="fas fa-cloud-arrow-up"></i>
                                </div>
                                <p style="font-size:0.9375rem; font-weight:600; color:#ecfdf5; margin-bottom:0.375rem;">Klik untuk upload cover</p>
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
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 0.75rem;
                background: rgba(255,255,255,0.01);
            ">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary" id="btn-batal-tambah">
                    <i class="fas fa-xmark"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btn-simpan-buku">
                    <i class="fas fa-floppy-disk"></i>
                    Simpan Buku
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