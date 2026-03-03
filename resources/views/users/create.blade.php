@extends('layouts.app')

@section('title', 'Tambah User')
@section('subtitle', 'Buat akun pengguna baru')

@section('content')
<div style="max-width: 640px; margin: 0 auto;">
    <div class="card animate-fade-in">

        <div class="card-header">
            <h2 style="display:flex; align-items:center; gap:0.625rem;">
                <span style="width:28px; height:28px; background:rgba(52,211,153,0.1); border:1px solid rgba(52,211,153,0.15); border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#34d399; font-size:0.75rem;">
                    <i class="fas fa-user-plus"></i>
                </span>
                Tambah User Baru
            </h2>
            <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm" id="btn-kembali-tambah-user">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="card-body" style="display:flex; flex-direction:column; gap:1.125rem;">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.125rem;">

                    <!-- Username -->
                    <div>
                        <label for="Username" class="form-label">Username <span style="color:#f87171;">*</span></label>
                        <input type="text" name="Username" id="Username" value="{{ old('Username') }}" class="form-input" required>
                        @error('Username')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="Email" class="form-label">Email <span style="color:#f87171;">*</span></label>
                        <input type="email" name="Email" id="Email" value="{{ old('Email') }}" class="form-input" required>
                        @error('Email')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Lengkap (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="NamaLengkap" class="form-label">Nama Lengkap <span style="color:#f87171;">*</span></label>
                        <input type="text" name="NamaLengkap" id="NamaLengkap" value="{{ old('NamaLengkap') }}" class="form-input" required>
                        @error('NamaLengkap')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat (full width) -->
                    <div style="grid-column:1/-1;">
                        <label for="Alamat" class="form-label">Alamat</label>
                        <textarea name="Alamat" id="Alamat" rows="2" class="form-input" style="min-height:80px;">{{ old('Alamat') }}</textarea>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="Password" class="form-label">Password <span style="color:#f87171;">*</span></label>
                        <input type="password" name="Password" id="Password" class="form-input" required>
                        @error('Password')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="Role" class="form-label">Role <span style="color:#f87171;">*</span></label>
                        <select name="Role" id="Role" class="form-input" required>
                            <option value="peminjam" {{ old('Role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                            <option value="petugas" {{ old('Role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="administrator" {{ old('Role') == 'administrator' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('Role')
                            <p style="margin-top:0.375rem; font-size:0.8rem; color:#f87171;">{{ $message }}</p>
                        @enderror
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
                <a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-batal-tambah-user">
                    <i class="fas fa-xmark"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary" id="btn-simpan-user">
                    <i class="fas fa-floppy-disk"></i>
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
