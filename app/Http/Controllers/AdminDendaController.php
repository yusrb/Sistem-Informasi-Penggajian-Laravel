<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Carbon\Carbon;

class AdminDendaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $finePerDay = 1000;

        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])
            ->whereNull('tanggal_kembali')
            ->whereRaw('tanggal_pinjam + INTERVAL 7 DAY < NOW()')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('buku', function ($q) use ($search) {
                        $q->where('judul', 'like', "%{$search}%");
                    })->orWhereHas('anggota.user', function ($q) use ($search) {
                        $q->where('nama', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);

        $peminjaman->getCollection()->transform(function ($item) use ($finePerDay) {
            $dueDate = Carbon::parse($item->tanggal_pinjam)->addDays(7);
            $daysOverdue = $dueDate->diffInDays(Carbon::now());
            $item->denda = $daysOverdue * $finePerDay;
            $item->due_date = $dueDate;
            return $item;
        });

        return view('manajemen_denda.index', compact('peminjaman', 'finePerDay'));
    }
}