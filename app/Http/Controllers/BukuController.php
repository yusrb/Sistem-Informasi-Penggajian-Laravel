<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

class BukuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Buku::with('kategori');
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
        $buku = $query->paginate(10);
        $kategoriList = Kategori::all();
        return view('buku.index', compact('buku', 'kategoriList'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }

public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);

        $sameAuthorBooks = Buku::with('kategori')
            ->where('id', '!=', $id)
            ->where('penulis', $buku->penulis)
            ->take(4)
            ->get();

        $relatedBooks = Buku::with('kategori')
            ->where('id', '!=', $id)
            ->where('kategori_id', $buku->kategori_id)
            ->where('penulis', '!=', $buku->penulis)
            ->take(4)
            ->get();

        return view('buku.show', compact('buku', 'sameAuthorBooks', 'relatedBooks'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:3048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['judul', 'penulis', 'kategori_id', 'stok', 'deskripsi']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('images/buku', 'public');
        }

        Buku::create($data);
        return redirect()->route('buku.index')->with('sukses', 'Buku ditambahkan');
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori,id',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:3048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['judul', 'penulis', 'kategori_id', 'stok', 'deskripsi']);
        if ($request->hasFile('gambar')) {
            if ($buku->gambar) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('images/buku', 'public');
        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('sukses', 'Buku diperbarui');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->gambar) {
            Storage::disk('public')->delete($buku->gambar);
        }
        $buku->delete();
        return redirect()->route('buku.index')->with('sukses', 'Buku dihapus');
    }
}