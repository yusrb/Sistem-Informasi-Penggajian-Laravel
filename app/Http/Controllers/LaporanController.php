<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

public function index()
{
    $finePerDay = 1000;

    $peminjaman = Peminjaman::with(['buku','anggota'])
        ->whereNull('tanggal_kembali')
        ->where('status','dipinjam')
        ->whereHas('buku', fn($q) => $q->where('status','dipinjam'))
        ->orderBy('tanggal_pinjam','desc')
        ->paginate(10);

    $peminjaman->getCollection()->transform(function ($item) use ($finePerDay) {
        if ($item->tanggal_pinjam) {
            $dueDate = Carbon::parse($item->tanggal_pinjam)->addDays(7);
            $daysOverdue = $dueDate->isPast() ? $dueDate->diffInDays(now()) : 0;
            $item->denda = $daysOverdue * $finePerDay;
            $item->due_date = $dueDate;
            $item->days_overdue = $daysOverdue;
        } else {
            $item->denda = 0;
            $item->due_date = null;
            $item->days_overdue = 0;
        }
        return $item;
    });

    return view('laporan.index', compact('peminjaman', 'finePerDay'));
}
    public function cetak()
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'dipinjam')
            ->whereHas('buku', function ($query) {
                $query->where('status', 'dipinjam');
            })
            ->get();

        $pdf = Pdf::loadView('laporan.cetak', compact('peminjaman'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_peminjaman.pdf');
    }

    public function print()
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'dipinjam')
            ->whereHas('buku', function ($query) {
                $query->where('status', 'dipinjam');
            })
            ->get();

        return view('laporan.cetak', compact('peminjaman'));
    }

    public function indexDenda()
    {
        $finePerDay = 1000;
        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])
            ->whereNull('tanggal_kembali')
            ->whereNotNull('tanggal_pinjam')
            ->whereRaw('tanggal_pinjam + INTERVAL 7 DAY < NOW()')
            ->paginate(10);

        $peminjaman->transform(function ($item) use ($finePerDay) {
            if ($item->tanggal_pinjam) {
                $dueDate = Carbon::parse($item->tanggal_pinjam)->addDays(7);
                $daysOverdue = $dueDate->diffInDays(Carbon::now());
                $item->denda = $daysOverdue * $finePerDay;
                $item->due_date = $dueDate;
                $item->days_overdue = $daysOverdue;
            } else {
                $item->denda = 0;
                $item->due_date = null;
                $item->days_overdue = 0;
            }
            return $item;
        });

        return view('laporan.cetak', compact('peminjaman', 'finePerDay'));
    }

    public function cetakDenda()
    {
        $finePerDay = 1000;
        $peminjaman = Peminjaman::with(['buku', 'anggota.user'])
            ->whereNull('tanggal_kembali')
            ->whereNotNull('tanggal_pinjam')
            ->whereRaw('tanggal_pinjam + INTERVAL 7 DAY < NOW()')
            ->get();

        $peminjaman->transform(function ($item) use ($finePerDay) {
            if ($item->tanggal_pinjam) {
                $dueDate = Carbon::parse($item->tanggal_pinjam)->addDays(7);
                $daysOverdue = $dueDate->diffInDays(Carbon::now());
                $item->denda = $daysOverdue * $finePerDay;
                $item->due_date = $dueDate;
                $item->days_overdue = $daysOverdue;
            } else {
                $item->denda = 0;
                $item->due_date = null;
                $item->days_overdue = 0;
            }
            return $item;
        });

        $pdf = Pdf::loadView('laporan.cetak', compact('peminjaman', 'finePerDay'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_denda.pdf');
    }
}
