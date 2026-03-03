@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('subtitle', 'Perbarui nama kategori buku')

@section('content')
<div style="max-width: 520px; margin: 0 auto;">
    <div class="card animate-fade-in">

        <div class="card-header">
            <h2 style="display:flex; align-items:center; gap:0.625rem;">
                <span style="width:28px; height:28px; background:rgba(251,146,60,0.1); border:1px solid rgba(251,146,60,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#fb923c; font-size:0.75rem;">
                    <i class="fas fa-pen"></i>
                </span>
                Edit Kategori
            </h2>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary btn-sm" id="btn-kembali-edit-kategori">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <form action="{{ route('kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div>
                    <label for="NamaKategori" class="form-label">Nama Kategori <span style="color:#f87171;">*</span></label>
                    <input
                        type="text"
                        name="NamaKategori"
                        id="NamaKategori"
                        value="{{ old('NamaKategori', $kategori->NamaKategori) }}"
                        class="form-input"
                        required
                    >
                    @error('NamaKategori')
                        <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div style="
                padding: 1.25rem 1.5rem;
                border-top: 1px solid rgba(52,211,153,0.06);
                display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem;
                background: rgba(255,255,255,0.01);
            ">
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary" id="btn-batal-edit-kategori">
                    <i class="fas fa-xmark"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btn-simpan-edit-kategori">
                    <i class="fas fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
