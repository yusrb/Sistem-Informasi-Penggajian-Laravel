<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('buku', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                })->orWhereHas('anggota', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        $anggota = Anggota::all();
        return view('peminjaman.create', compact('buku', 'anggota'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:buku,id',
            'id_anggota' => 'required|exists:anggota,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        try {
            $buku = Buku::findOrFail($validated['id_buku']);
            if ($buku->stok <= 0) {
                return redirect()->route('peminjaman.create')->with('error', 'Buku tidak tersedia untuk dipinjam.');
            }

            Peminjaman::create([
                'id_buku' => $validated['id_buku'],
                'id_anggota' => $validated['id_anggota'],
                'tanggal_pinjam' => Carbon::parse($validated['tanggal_pinjam']),
                'tanggal_jatuh_tempo' => Carbon::parse($validated['tanggal_pinjam'])->addDays(7),
            ]);

            $buku->decrement('stok');

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
        } catch (\Exception $e) {
            return redirect()->route('peminjaman.create')->with('error', 'Gagal mencatat peminjaman: ' . $e->getMessage());
        }
    }

    public function show($peminjaman)
    {
        $user = Auth::user();
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->findOrFail($peminjaman);

        if ($user->role === 'anggota' && $peminjaman->id_anggota !== $user->anggota->id) {
            abort(403, 'Unauthorized access.');
        }

        $finePerDay = 1000;
        $dueDate = $peminjaman->tanggal_jatuh_tempo ?? Carbon::parse($peminjaman->tanggal_pinjam)->addDays(7);
        $fine = 0;
        if (!$peminjaman->tanggal_kembali && $dueDate->isPast()) {
            $daysOverdue = $dueDate->diffInDays(Carbon::now());
            $fine = $daysOverdue * $finePerDay;
        }

        return view('peminjaman.show', compact('peminjaman', 'fine'));
    }

    public function kembalikan(Request $request, $peminjaman)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($peminjaman);

            if ($peminjaman->tanggal_kembali) {
                return redirect()->route('peminjaman.index')->with('error', 'Buku ini sudah dikembalikan.');
            }

            $peminjaman->update([
                'tanggal_kembali' => Carbon::now(),
            ]);

            $peminjaman->buku->increment('stok');

            return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dikembalikan.');
        } catch (\Exception $e) {
            return redirect()->route('peminjaman.index')->with('error', 'Gagal mengembalikan buku: ' . $e->getMessage());
        }
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $anggota = Anggota::where('user_id', $user->id)->first();

        if (!$anggota) {
            abort(403, 'Data anggota tidak ditemukan untuk pengguna ini.');
        }

        $search = $request->query('search');
        $peminjaman = Peminjaman::with(['buku'])
            ->where('id_anggota', $anggota->id)
            ->when($search, function ($query, $search) {
                return $query->whereHas('buku', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);

        return view('anggota.riwayat', compact('peminjaman', 'user'));
    }
}