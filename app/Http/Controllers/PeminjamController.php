<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{


    public function index()
    {
        return view('peminjam.dashboard');
    }

    public function daftarPeminjaman(Request $request)
    {
        $search = $request->search;

        $alats = Alat::with('kategori')
            ->where('kondisi', '!=', 'rusak')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_alat', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($q) use ($search) {
                        $q->where('nama_kategori', 'like', "%{$search}%");
                    });
            })
            ->paginate(10)
            ->withQueryString();


        return view('peminjam.peminjaman', compact('alats'));
    }

    public function riwayatPeminjaman()
    {
        $riwayat = Peminjaman::with('details.alat.kategori')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['selesai', 'ditolak'])
            ->latest()
            ->paginate(10);

        return view('peminjam.riwayat', compact('riwayat'));
    }

    public function peminjamanStatus()
    {
        $peminjaman = Peminjaman::with('details.alat')
            ->where('user_id', auth()->id())
            ->whereIn('status', [
                'pengajuan',
                'menunggu_persetujuan',
                'dipinjam',
                'pengajuan_kembali',
                'menunggu_verifikasi',
            ])
            ->latest()
            ->paginate(10);


        return view('peminjam.status', compact('peminjaman'));
    }

    public function pengajuanPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Tidak bisa mengajukan pengembalian');
        }

        $peminjaman->update([
            'status' => 'pengajuan_kembali',
            'tanggal_pengajuan_pengembalian' => now()
        ]);

        logActivity('update', 'User mengajukan pengembalian ID: ' . $peminjaman->id);

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim');
    }

    // =============================
    // CART SYSTEM
    // =============================

    // ➕ Tambah ke keranjang
    public function addToCart(Alat $alat)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$alat->id])) {

            // 🔥 batas stok
            if ($cart[$alat->id]['jumlah'] >= $alat->jumlah) {
                return back()->with('error', 'Stok tidak cukup');
            }

            $cart[$alat->id]['jumlah']++;
        } else {
            $cart[$alat->id] = [
                'nama' => $alat->nama_alat,
                'jumlah' => 1,
                'stok' => $alat->jumlah
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Masuk keranjang');
    }

    public function removeCart(Alat $alat)
    {
        $cart = session()->get('cart', []);
        unset($cart[$alat->id]);

        session()->put('cart', $cart);

        return back();
    }

    public function checkout(Request $request)
    {
        $cart = json_decode($request->cart, true);

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong');
        }

        // 🔥 validasi tanggal
        if ($request->tanggal_pengembalian < now()->toDateString()) {
            return back()->with('error', 'Tanggal pengembalian tidak valid');
        }

        DB::transaction(function () use ($cart, $request) {

            $peminjaman = Peminjaman::create([
                'user_id' => auth()->id(),
                'tanggal_peminjaman' => now(),
                'tanggal_pengembalian' => $request->tanggal_pengembalian,
                'status' => 'pengajuan',
            ]);

            foreach ($cart as $alat_id => $item) {
                $alat = Alat::find($alat_id);

                if (!$alat) continue;

                if ($alat->jumlah < $item['jumlah']) {
                    throw new \Exception("Stok {$alat->nama_alat} tidak cukup");
                }

                $peminjaman->details()->create([
                    'alat_id' => $alat_id,
                    'jumlah' => $item['jumlah'],
                ]);
            }
        });

        // 🔥 penting
        session()->forget('cart');

        return redirect()->route('peminjam.status')
            ->with('success', 'Berhasil checkout');
    }
}
