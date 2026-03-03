@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('subtitle', 'Statistik dan data peminjaman buku')

@section('header-actions')
<a href="{{ route('laporan.export.peminjaman', request()->query()) }}" class="btn btn-success" id="btn-export-peminjaman">
    <i class="fas fa-download"></i>
    Export CSV
</a>
@endsection

@section('content')
<div style="display:flex; flex-direction:column; gap:1.5rem;">

    <!-- Filter -->
    <div class="card animate-fade-in">
        <div class="card-body" style="padding:1.25rem 1.5rem;">
            <form action="{{ route('laporan.peminjaman') }}" method="GET" style="display:flex; flex-wrap:wrap; gap:0.875rem; align-items:flex-end;">
                <div>
                    <label class="form-label" style="font-size:0.8rem;">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-input" id="filter-start-date">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.8rem;">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-input" id="filter-end-date">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.8rem;">Status</label>
                    <select name="status" class="form-input" id="filter-status-laporan">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" id="btn-terapkan-laporan">
                    <i class="fas fa-sliders"></i>
                    Terapkan
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Grid -->
    <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem;">
        <div class="stat-card animate-fade-in">
            <div class="stat-icon" style="background:rgba(96,165,250,0.08); border-color:rgba(96,165,250,0.15); color:#60a5fa;">
                <i class="fas fa-list-check"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['total'] }}</p>
                <p class="stat-label">Total</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.05s;">
            <div class="stat-icon" style="background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.15); color:#34d399;">
                <i class="fas fa-rotate-left"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['dipinjam'] }}</p>
                <p class="stat-label">Dipinjam</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.1s;">
            <div class="stat-icon" style="background:rgba(52,211,153,0.08); border-color:rgba(52,211,153,0.15); color:#34d399;">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['dikembalikan'] }}</p>
                <p class="stat-label">Dikembalikan</p>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay:0.15s;">
            <div class="stat-icon" style="background:rgba(248,113,113,0.08); border-color:rgba(248,113,113,0.15); color:#f87171;">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <div class="stat-info">
                <p class="stat-value">{{ $stats['terlambat'] }}</p>
                <p class="stat-label">Terlambat</p>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="card animate-fade-in" style="animation-delay:0.2s;">
        <div class="card-header">
            <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                <i class="fas fa-chart-line" style="color:#34d399;"></i>
                Grafik Peminjaman
            </h3>
        </div>
        <div class="card-body">
            <canvas id="peminjamanChart" height="90"></canvas>
        </div>
    </div>

    <!-- Table -->
    <div class="card animate-fade-in" style="animation-delay:0.25s;">
        <div class="card-header">
            <h3 style="display:flex; align-items:center; gap:0.5rem; font-size:0.9rem;">
                <i class="fas fa-table-list" style="color:#60a5fa;"></i>
                Data Peminjaman
            </h3>
        </div>
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $item)
                    <tr>
                        <td style="color:#4b5563; font-size:0.8rem;">{{ $index + 1 }}</td>
                        <td style="font-size:0.8125rem; white-space:nowrap;">{{ $item->TanggalPeminjaman->format('d M Y') }}</td>
                        <td style="font-size:0.8125rem; white-space:nowrap; color:#6b7280;">
                            {{ $item->TanggalPengembalian ? $item->TanggalPengembalian->format('d M Y') : '—' }}
                        </td>
                        <td style="font-size:0.875rem; color:#a7f3d0;">{{ $item->user->NamaLengkap }}</td>
                        <td style="font-size:0.875rem; color:#ecfdf5;">{{ Str::limit($item->buku->Judul, 38) }}</td>
                        <td>
                            @if($item->StatusPeminjaman == 'dipinjam')
                                <span class="badge badge-primary">Dipinjam</span>
                            @elseif($item->StatusPeminjaman == 'dikembalikan')
                                <span class="badge badge-success">Dikembalikan</span>
                            @else
                                <span class="badge badge-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:0;">
                            <div class="empty-state">
                                <i class="fas fa-rotate-left"></i>
                                <p>Tidak ada data peminjaman</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('peminjamanChart').getContext('2d');
const chartData = @json($chartData);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: Object.keys(chartData),
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: Object.values(chartData),
            borderColor: '#34d399',
            backgroundColor: 'rgba(52, 211, 153, 0.06)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#34d399',
            pointBorderColor: '#0d2318',
            pointBorderWidth: 2,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0d2318',
                borderColor: 'rgba(52,211,153,0.2)',
                borderWidth: 1,
                titleColor: '#ecfdf5',
                bodyColor: '#94a3b8',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, color: '#4b5563' },
                grid: { color: 'rgba(52,211,153,0.05)' },
                border: { color: 'rgba(52,211,153,0.1)' }
            },
            x: {
                ticks: { color: '#4b5563' },
                grid: { color: 'rgba(52,211,153,0.05)' },
                border: { color: 'rgba(52,211,153,0.1)' }
            }
        }
    }
});
</script>
@endpush
@endsection
