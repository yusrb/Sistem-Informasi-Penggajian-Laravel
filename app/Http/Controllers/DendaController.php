<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use Illuminate\Routing\Controller;
class DendaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:anggota']);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $anggota = Anggota::where('user_id', $user->id)->firstOrFail();
        $search = $request->query('search');

        $finePerDay = 1000;
        $peminjaman = Peminjaman::with(['buku'])
            ->where('id_anggota', $anggota->id)
            ->whereNull('tanggal_kembali')
            ->whereRaw('tanggal_pinjam + INTERVAL 7 DAY < NOW()')
            ->when($search, function ($query, $search) {
                return $query->whereHas('buku', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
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

        return view('peminjaman.denda', compact('peminjaman', 'user', 'finePerDay'));
    }
}