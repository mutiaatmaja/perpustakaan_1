<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $data = [
            'totalBuku' => Buku::count(),
            'totalPeminjaman' => Peminjaman::where('StatusPeminjaman', 'dipinjam')->count(),
            'bukuTerbaru' => Buku::latest()->take(6)->get(),
        ];

        if ($user->isPeminjam()) {
            $data['peminjamanAktif'] = Peminjaman::where('UserID', $user->UserID)
                ->where('StatusPeminjaman', 'dipinjam')
                ->with('buku')
                ->get();
            $data['riwayatPeminjaman'] = Peminjaman::where('UserID', $user->UserID)
                ->with('buku')
                ->latest()
                ->take(5)
                ->get();
        }

        if ($user->canManageBooks()) {
            $data['totalUser'] = User::count();
            $data['peminjamanHariIni'] = Peminjaman::whereDate('TanggalPeminjaman', today())->count();
            $data['bukuTerlambat'] = Peminjaman::where('StatusPeminjaman', 'dipinjam')
                ->whereDate('TanggalPeminjaman', '<', now()->subDays(14))
                ->count();
        }

        return view('dashboard', $data);
    }
}
