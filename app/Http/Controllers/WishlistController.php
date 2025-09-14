<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class WishlistController extends Controller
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
        $kategori_id = $request->query('kategori_id');

        $kategori = Kategori::all();
        $wishlist = Wishlist::with(['buku.kategori'])
            ->where('id_anggota', $anggota->id)
            ->when($search, function ($query, $search) {
                return $query->whereHas('buku', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->when($kategori_id, function ($query, $kategori_id) {
                return $query->whereHas('buku', function ($q) use ($kategori_id) {
                    $q->where('kategori_id', $kategori_id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('wishlist.index', compact('wishlist', 'user', 'kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:buku,id',
        ]);

        try {
            $user = Auth::user();
            $anggota = Anggota::where('user_id', $user->id)->first();

            if (!$anggota) {
                return redirect()->back()->with('error', 'Data anggota tidak ditemukan untuk pengguna ini.');
            }

            $existing = Wishlist::where('id_anggota', $anggota->id)
                ->where('id_buku', $validated['id_buku'])
                ->exists();

            if ($existing) {
                return redirect()->back()->with('error', 'Buku sudah ada di wishlist.');
            }

            Wishlist::create([
                'id_anggota' => $anggota->id,
                'id_buku' => $validated['id_buku'],
            ]);

            return redirect()->route('wishlist.index')->with('success', 'Buku berhasil ditambahkan ke wishlist.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan buku ke wishlist: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $anggota = Anggota::where('user_id', $user->id)->firstOrFail();

            $wishlist = Wishlist::where('id_anggota', $anggota->id)
                ->where('id', $id)
                ->firstOrFail();

            $wishlist->delete();

            return redirect()->route('wishlist.index')->with('success', 'Buku berhasil dihapus dari wishlist.');
        } catch (\Exception $e) {
            return redirect()->route('wishlist.index')->with('error', 'Gagal menghapus buku dari wishlist: ' . $e->getMessage());
        }
    }
}