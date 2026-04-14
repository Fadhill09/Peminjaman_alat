<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Log;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kategori = $request->kategori;

        $alats = Alat::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_alat', 'like', "%$search%")
                        ->orWhereHas('kategori', function ($q2) use ($search) {
                            $q2->where('nama_kategori', 'like', "%$search%");
                        });
                });
            })
            ->when($kategori, function ($query) use ($kategori) {
                $query->where('kategori_id', $kategori);
            })
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::all();

        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_alat' => 'required',
            'jumlah' => 'required|integer',
            'kondisi' => 'required|in:baik,kurang baik,rusak',
        ]);

        $alat = Alat::create($data);

        // LOG setelah create
        logActivity('create', 'Menambah alat: ' . $alat->nama_alat);

        return redirect()->route('alat.index');
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_alat'   => 'required',
            'jumlah'        => 'required|integer',
            'kondisi'     => 'required',
        ]);

        logActivity('update', 'Update alat: ' . $alat->nama_alat);


        $alat->update($data);
        return redirect()->route('alat.index');
    }

    public function destroy(Alat $alat)
    {

        $alat->delete();
        return redirect()->route('alat.index');
        logActivity('delete', 'Menghapus alat: ' . $alat->nama_alat);
    }
}
