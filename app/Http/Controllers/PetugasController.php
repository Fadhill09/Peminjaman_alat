<?php

namespace App\Http\Controllers;


use App\Models\Alat;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PetugasController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [


            'totalAlat' => Alat::count(),

            'dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),

            'terlambat' => Peminjaman::where('status', 'dipinjam')
                ->whereDate('tanggal_pengembalian', '<', now())
                ->count(),

            'ditolak' => Peminjaman::where('status', 'ditolak')->count(),

            'stokKritis' => Alat::where('jumlah', '<=', 2)->get(),

            // 🔥 list barang telat (ambil relasi alat)
            'barangTerlambat' => Peminjaman::with('details.alat')
                ->where('status', 'dipinjam')
                ->whereDate('tanggal_pengembalian', '<', now())
                ->latest()
                ->take(5)
                ->get(),

            // 🆕 aktivitas terbaru
            'peminjamanTerbaru' => Peminjaman::with('user', 'details.alat')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }


    public function pengajuanPeminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'details.alat'])
            ->where('status', 'pengajuan') // ⬅️ ini yang benar
            ->latest()
            ->paginate(10);

        return view('petugas.pengajuanPeminjaman', compact('peminjaman'));
    }

    public function peminjamanPending()
    {
        return Peminjaman::with(['user', 'details.alat'])
            ->where('status', 'pengajuan')
            ->latest()
            ->get();
    }

    public function PengembalianPending()
    {
        $peminjaman = Peminjaman::with(['user', 'details.alat'])
            ->where('status', 'pengajuan_kembali')
            ->latest()
            ->paginate(10);

        return view('petugas.pengembalian', compact('peminjaman'));
    }

    public function dataPeminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'details.alat'])
            ->whereIn('status', ['dipinjam', 'pengajuan_kembali'])
            ->latest()
            ->paginate(10);

        return view('petugas.dataPeminjam', compact('peminjaman'));
    }

    public function dataAlat()
    {
        $data = DB::table('alats')
            ->leftJoin('kategoris', 'alats.kategori_id', '=', 'kategoris.id')
            ->leftJoin('detail_peminjamans', function ($join) {
                $join->on('alats.id', '=', 'detail_peminjamans.alat_id');
            })
            ->leftJoin('peminjamans', function ($join) {
                $join->on('detail_peminjamans.peminjaman_id', '=', 'peminjamans.id')
                    ->whereIn('peminjamans.status', ['dipinjam','pengajuan_kembali']);
            })
            ->select(
                'alats.id',
                'alats.nama_alat',
                'kategoris.nama_kategori',
                'alats.jumlah as tersedia',
                'alats.kondisi',
                DB::raw('COALESCE(SUM(CASE 
                WHEN peminjamans.id IS NOT NULL 
                THEN detail_peminjamans.jumlah 
                ELSE 0 END), 0) as dipinjam')
            )
            ->groupBy(
                'alats.id',
                'alats.nama_alat',
                'kategoris.nama_kategori',
                'alats.jumlah'
            )
            ->orderBy('alats.nama_alat', 'asc')
            ->paginate(10); // ✅ ini kuncinya

        return view('petugas.dataAlat', compact('data'));
    }

    public function updateDataAlat(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $alat->update([
            'nama_alat' => $request->nama_alat,
            'kondisi' => $request->kondisi,
        ]);

        logActivity('update', 'Update data alat: ' . $alat->nama_alat);

        return redirect()->back()->with('success', 'Data berhasil diupdate');
    }

    public function acc($id)
    {
        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::with('details.alat')
                ->lockForUpdate()
                ->where('status', 'pengajuan') // 🔥 penting
                ->findOrFail($id);

            foreach ($peminjaman->details as $detail) {
                $alat = $detail->alat;

                if ($alat->jumlah < $detail->jumlah) {
                    throw new \Exception("Stok {$alat->nama_alat} tidak cukup");
                }

                $alat->decrement('jumlah', $detail->jumlah);
            }

            $peminjaman->update([
                'status' => 'dipinjam'
            ]);
        });

        return back()->with('success', 'Peminjaman disetujui');
    }
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        logActivity('update', 'Menolak peminjaman ID: ' . $peminjaman->id);

        return back()->with('success', 'Peminjaman ditolak');
    }

    public function kembalikan($id)
    {
        DB::transaction(function () use ($id) {

            $p = Peminjaman::with('details.alat')->findOrFail($id);

            $now = now();
            $deadline = Carbon::parse($p->tanggal_pengembalian);

            $hariTelat = 0;
            $denda = 0;

            // hitung telat
            $now = now();
            $deadline = Carbon::parse($p->tanggal_pengembalian);
            $tanggalPengajuan = $p->tanggal_pengajuan_pengembalian;

            $hariTelat = 0;
            $denda = 0;

            // 🔥 hitung telat HANYA sampai tanggal pengajuan
            if ($tanggalPengajuan && Carbon::parse($tanggalPengajuan)->greaterThan($deadline)) {
                $hariTelat = $deadline->diffInDays($tanggalPengajuan);
                $hariTelat = max(1, $hariTelat);
                $denda = $hariTelat * 5000;
            }

            // update jadi selesai
            $p->update([
                'status' => 'selesai',
                'tanggal_dikembalikan' => $now,
                'hari_telat' => $hariTelat,
                'denda' => $denda,
            ]);

            // balikin stok
            foreach ($p->details as $detail) {
                if ($detail->alat) {
                    $detail->alat->increment('jumlah', $detail->jumlah);
                }
            }

            logActivity(
                'update',
                'Pengembalian alat untuk ID: ' . $p->id
            );
        });

        return back()->with('success', 'Pengembalian berhasil diproses');
    }
    
    public function historiPeminjaman(Request $request)
    {
        $query = Peminjaman::with(['user', 'details.alat'])
            ->whereIn('status', ['selesai', 'ditolak']);

        // 🔥 filter tanggal (pakai tanggal dikembalikan biar masuk akal)
        if ($request->filled('from')) {
            $query->whereDate('tanggal_dikembalikan', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal_dikembalikan', '<=', $request->to);
        }

        $peminjamans = $query
            ->latest('tanggal_dikembalikan')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.histori', compact('peminjamans'));
    }

    public function downloadPdf($id)
    {
        $item = Peminjaman::with('details')->findOrFail($id);

        $pdf = Pdf::loadView('petugas.pdf.cetakHistori', compact('item'));

        return $pdf->download('peminjaman-' . $item->id . '.pdf');
    }
}
