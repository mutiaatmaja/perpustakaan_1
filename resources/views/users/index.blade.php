@extends('layouts.app')

@section('title', 'Kelola User')
@section('subtitle', 'Manajemen akun pengguna sistem')

@section('header-actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary" id="btn-tambah-user">
        <i class="fas fa-user-plus"></i>
        Tambah User
    </a>
@endsection

@section('content')
    <div style="display:flex; flex-direction:column; gap:1.5rem;">

        <!-- Filter -->
        <div class="card animate-fade-in">
            <div class="card-body" style="padding:1.25rem 1.5rem;">
                <form action="{{ route('users.index') }}" method="GET"
                    style="display:flex; flex-wrap:wrap; gap:0.875rem; align-items:flex-end;">
                    <div style="flex:1; min-width:220px; position:relative;">
                        <span
                            style="position:absolute; left:1rem; top:50%; transform:translateY(-50%); color:#4b5563; font-size:0.875rem; pointer-events:none;">
                            <i class="fas fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-input"
                            style="padding-left:2.75rem;" placeholder="Cari username, nama, atau email..." id="search-user">
                    </div>
                    <div style="min-width:180px;">
                        <select name="role" class="form-input" id="filter-role">
                            <option value="">Semua Role</option>
                            <option value="administrator" {{ request('role') == 'administrator' ? 'selected' : '' }}>
                                Administrator</option>
                            <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                            <option value="peminjam" {{ request('role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" id="btn-filter-user">
                        <i class="fas fa-sliders"></i>
                        Filter
                    </button>
                    @if (request('search') || request('role'))
                        <a href="{{ route('users.index') }}" class="btn btn-secondary" id="btn-reset-user">
                            <i class="fas fa-xmark"></i>
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- User Table -->
        <div class="card animate-fade-in" style="animation-delay:0.1s;">
            <div class="table-container">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr id="row-user-{{ $user->UserID }}">
                                <td style="color:#4b5563; font-size:0.8rem;">{{ $users->firstItem() + $index }}</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.875rem;">
                                        <!-- Avatar -->
                                        <div
                                            style="
                                    width: 40px; height: 40px;
                                    border-radius: 50%;
                                    flex-shrink: 0;
                                    display: flex; align-items: center; justify-content: center;
                                    font-size: 0.875rem; font-weight: 700;
                                    @if ($user->Role == 'administrator') background: linear-gradient(135deg, rgba(248,113,113,0.15), rgba(239,68,68,0.08));
                                        border: 1px solid rgba(248,113,113,0.2);
                                        color: #f87171;
                                    @elseif($user->Role == 'petugas')
                                        background: linear-gradient(135deg, rgba(251,146,60,0.15), rgba(245,158,11,0.08));
                                        border: 1px solid rgba(251,146,60,0.2);
                                        color: #fb923c;
                                    @else
                                        background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
                                        border: 1px solid rgba(52,211,153,0.2);
                                        color: #34d399; @endif
                                ">
                                            {{ strtoupper(substr($user->NamaLengkap, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p style="font-size:0.875rem; font-weight:600; color:#ecfdf5;">
                                                {{ $user->NamaLengkap }}</p>
                                            <p style="font-size:0.75rem; color:#6b7280; margin-top:0.1rem;">
                                                {{ '@' . $user->Username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.8125rem; color:#94a3b8;">{{ $user->Email }}</td>
                                <td>
                                    @if ($user->Role == 'administrator')
                                        <span class="badge badge-danger"><i class="fas fa-crown"
                                                style="font-size:0.6rem;"></i> Administrator</span>
                                    @elseif($user->Role == 'petugas')
                                        <span class="badge badge-warning"><i class="fas fa-star"
                                                style="font-size:0.6rem;"></i> Petugas</span>
                                    @else
                                        <span class="badge badge-success"><i class="fas fa-user"
                                                style="font-size:0.6rem;"></i> Peminjam</span>
                                    @endif
                                </td>
                                <td style="font-size:0.8rem; color:#6b7280; white-space:nowrap;">
                                    {{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.5rem;">
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-secondary btn-sm"
                                            id="btn-detail-user-{{ $user->UserID }}" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm"
                                            id="btn-edit-user-{{ $user->UserID }}" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @if ($user->UserID !== auth()->id())
                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    id="btn-hapus-user-{{ $user->UserID }}" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:0;">
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p>Tidak ada data user</p>
                                        <small>Belum ada pengguna yang terdaftar</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div style="padding:1rem 1.5rem; border-top:1px solid rgba(52,211,153,0.06);">
                    {{ $users->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
