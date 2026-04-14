<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kategoris = Kategori::when($search, function ($query) use ($search) {
            $query->where('nama_kategori', 'like', "%$search%")
                ->orWhere('keterangan', 'like', "%$search%");
        })
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required',
            'keterangan' => 'nullable',
        ]);

        $kategori = Kategori::create($data); // ← simpan ke variabel

        logActivity('create', 'Menambah kategori: ' . $kategori->nama_kategori);

        return redirect()->route('kategori.index');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => 'required',
            'keterangan' => 'nullable',
        ]);

        $kategori->update($data);

        logActivity('update', 'Mengubah kategori: ' . $kategori->nama_kategori);

        return redirect()->route('kategori.index');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        logActivity('delete', 'Menghapus kategori: ' . $kategori->nama_kategori);

        return redirect()->route('kategori.index');
    }
}
