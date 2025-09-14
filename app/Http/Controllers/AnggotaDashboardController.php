<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class AnggotaDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'anggota') {
                abort(403, 'Akses hanya untuk anggota.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->anggota) {
            return redirect()->route('profil.index')
                ->with('error', 'Data anggota belum lengkap, tuan ✨');
        }

        $query = Buku::with('kategori')->where('stok', '>', 0);
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }
        if ($kategori_id = $request->input('kategori_id')) {
            $query->where('kategori_id', $kategori_id);
        }
        $buku = $query->paginate(9);

        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])
            ->where('id_anggota', $user->anggota->id)
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(5);

        $peminjamanTerlambat = Peminjaman::where('id_anggota', $user->anggota->id)
            ->where('status', 'dipinjam')
            ->where('tanggal_pinjam', '<', Carbon::now()->subDays(7))
            ->count();

        $bukuTersedia = Buku::where('stok', '>', 0)->count();

        $peminjamanAktif = Peminjaman::where('id_anggota', $user->anggota->id)
            ->where('status', 'dipinjam')
            ->count();

        $kategoriList = Kategori::all();

        $kategoriPopuler = Kategori::withCount(['buku' => function ($query) {
            $query->whereHas('peminjaman', function ($q) {
                $q->where('status', 'dipinjam');
            });
        }])
        ->orderBy('buku_count', 'desc')
        ->take(5)
        ->get()
        ->map(function ($kategori, $index) {
            $total = Peminjaman::where('status', 'dipinjam')->count();
            $persentase = $total ? ($kategori->buku_count / $total) * 100 : 0;
            return [
                'nama' => $kategori->nama,
                'jumlah' => $kategori->buku_count,
                'persentase' => $persentase,
                'color' => ['#4f46e5', '#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe'][$index % 5]
            ];
        });

        $chartData = $this->getChartData(6);

        return view('anggota.dashboard', compact(
            'user',
            'buku',
            'peminjaman',
            'bukuTersedia',
            'peminjamanAktif',
            'peminjamanTerlambat',
            'kategoriList',
            'kategoriPopuler',
            'chartData'
        ));
    }

    private function getChartData($months)
    {
        $labels = [];
        $data = [];
        $startDate = Carbon::now()->subMonths($months - 1)->startOfMonth();

        for ($i = 0; $i < $months; $i++) {
            $month = $startDate->copy()->addMonths($i);
            $labels[] = $month->format('M Y');
            $data[] = Peminjaman::where('id_anggota', Auth::user()->anggota->id)
                ->whereMonth('tanggal_pinjam', $month->month)
                ->whereYear('tanggal_pinjam', $month->year)
                ->count();
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public function chartData(Request $request)
    {
        $period = $request->input('period', 6);
        return response()->json($this->getChartData($period));
    }
}