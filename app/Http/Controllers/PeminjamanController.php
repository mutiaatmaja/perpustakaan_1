<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Peminjaman::with(['user', 'buku']);

        // Jika peminjam, hanya tampilkan peminjaman sendiri
        if ($user->isPeminjam()) {
            $query->where('UserID', $user->UserID);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('StatusPeminjaman', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('buku', function($q) use ($search) {
                $q->where('Judul', 'like', "%{$search}%");
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('NamaLengkap', 'like', "%{$search}%")
                  ->orWhere('Username', 'like', "%{$search}%");
            });
        }

        $peminjaman = $query->latest()->paginate(15);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $buku = Buku::where('Stok', '>', 0)->get();
        $users = User::where('Role', 'peminjam')->get();
        return view('peminjaman.create', compact('buku', 'users'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'UserID' => $user->canManageBooks() ? 'required|exists:users,UserID' : 'nullable',
        ]);

        $buku = Buku::findOrFail($validated['BukuID']);

        // Check availability
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Check if user already has this book borrowed
        $existingLoan = Peminjaman::where('BukuID', $validated['BukuID'])
            ->where('UserID', $user->isPeminjam() ? $user->UserID : $validated['UserID'])
            ->where('StatusPeminjaman', 'dipinjam')
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Buku ini sudah dipinjam oleh pengguna!');
        }

        Peminjaman::create([
            'BukuID' => $validated['BukuID'],
            'UserID' => $user->isPeminjam() ? $user->UserID : $validated['UserID'],
            'TanggalPeminjaman' => now(),
            'StatusPeminjaman' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function show(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        // Check access
        if ($user->isPeminjam() && $peminjaman->UserID !== $user->UserID) {
            abort(403);
        }

        $peminjaman->load(['user', 'buku']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function returnBook(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        // Check access - only petugas/admin can process returns
        if (!$user->canManageBooks()) {
            abort(403);
        }

        if ($peminjaman->StatusPeminjaman !== 'dipinjam') {
            return back()->with('error', 'Buku ini sudah dikembalikan!');
        }

        // Check if late
        $status = $peminjaman->isDue() ? 'terlambat' : 'dikembalikan';

        $peminjaman->update([
            'TanggalPengembalian' => now(),
            'StatusPeminjaman' => $status,
        ]);

        $message = $status === 'terlambat' 
            ? 'Buku berhasil dikembalikan (terlambat)!' 
            : 'Buku berhasil dikembalikan!';

        return redirect()->route('peminjaman.index')->with('success', $message);
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        
        if (!$user->canManageBooks()) {
            abort(403);
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function createUser()
    {
        $buku = Buku::whereRaw('Stok > (SELECT COUNT(*) FROM peminjaman WHERE peminjaman.BukuID = buku.BukuID AND StatusPeminjaman = "dipinjam")')->get();
        return view('peminjaman.create-user', compact('buku'));
    }

    public function storeUser(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
        ]);

        $buku = Buku::findOrFail($validated['BukuID']);

        // Check availability
        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Check if user already has this book borrowed
        $existingLoan = Peminjaman::where('BukuID', $validated['BukuID'])
            ->where('UserID', $user->UserID)
            ->where('StatusPeminjaman', 'dipinjam')
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'Anda sudah meminjam buku ini!');
        }

        Peminjaman::create([
            'BukuID' => $validated['BukuID'],
            'UserID' => $user->UserID,
            'TanggalPeminjaman' => now(),
            'StatusPeminjaman' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Berhasil meminjam buku!');
    }
}
