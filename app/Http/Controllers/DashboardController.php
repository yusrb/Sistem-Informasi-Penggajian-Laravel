<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count(); // Adjusted to use 'stok' from BukuController
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::whereNull('tanggal_kembali')->count();
        $peminjamanTerbaru = Peminjaman::with(['buku', 'anggota'])->latest()->take(5)->get();

        $kategoriPopuler = Kategori::withCount('buku')
            ->orderBy('buku_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($kategori, $index) {
                $totalBuku = Buku::count();
                $colors = ['#4f46e5', '#818cf8', '#facc15', '#9ca3af', '#ef4444']; // Indigo, light indigo, yellow, gray, red
                return [
                    'nama' => $kategori->nama,
                    'jumlah' => $kategori->buku_count,
                    'persentase' => $totalBuku > 0 ? ($kategori->buku_count / $totalBuku) * 100 : 0,
                    'color' => $colors[$index % count($colors)],
                ];
            });

        $chartData = $this->getChartData(6);

        return view('dashboard.index', compact(
            'user',
            'totalBuku',
            'bukuTersedia',
            'totalAnggota',
            'totalPeminjaman',
            'peminjamanTerbaru',
            'kategoriPopuler',
            'chartData'
        ));
    }

    public function chartData(Request $request)
    {
        $period = $request->query('period', 6); // Default to 6 months
        return response()->json($this->getChartData($period));
    }

    private function getChartData($months)
    {
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subMonths($months);
        $labels = [];
        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subMonths($i);
            $labels[] = $date->format('M');
            $data[] = Peminjaman::whereMonth('tanggal_pinjam', $date->month)
                ->whereYear('tanggal_pinjam', $date->year)
                ->count();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}