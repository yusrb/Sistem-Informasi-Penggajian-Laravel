<?php
namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller;

class AnggotaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $anggota = Anggota::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('id_anggota', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('nama', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
            })
            ->paginate(10);

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function show(Anggota $anggota, Request $request)
    {
        if (Auth::user()->role !== 'admin' && Auth::id() !== $anggota->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->where('id_anggota', $anggota->id)
            ->orderBy('tanggal_pinjam', 'desc')
            ->paginate(10);

        return view('anggota.show', compact('anggota', 'peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,anggota',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto', 'public');
        }

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'foto' => $fotoPath,
        ]);

        $lastAnggota = Anggota::orderBy('id', 'desc')->first();
        $lastId = $lastAnggota ? (int) substr($lastAnggota->id_anggota, 3) : 0;
        $newIdAnggota = 'ANG' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

        Anggota::create([
            'id_anggota' => $newIdAnggota,
            'user_id' => $user->id,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit(Anggota $anggota)
    {
        if (Auth::user()->role !== 'admin' && Auth::id() !== $anggota->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $anggota->user_id,
            'role' => 'required|in:admin,anggota',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = $anggota->user->foto;
        if ($request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('foto', 'public');
        }

        $anggota->user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui');
    }

    public function destroy(Anggota $anggota)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if ($anggota->user->foto) {
            Storage::disk('public')->delete($anggota->user->foto);
        }

        $anggota->user->delete();
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus');
    }
}