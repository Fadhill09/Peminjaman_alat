<?php

namespace App\Http\Controllers;


use App\Models\Log;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $start = $request->start_date ?? now()->startOfMonth()->toDateString();
        $end   = $request->end_date ?? now()->endOfMonth()->toDateString();

        $chartData = \App\Models\Peminjaman::selectRaw(
            'DATE(tanggal_peminjaman) as tanggal,
         COUNT(*) as total'
        )
            ->whereBetween('tanggal_peminjaman', [$start, $end])
            ->groupByRaw('DATE(tanggal_peminjaman)')
            ->orderBy('tanggal')
            ->get();

        return view('admin.dashboard', [
            'totalAlat'     => \App\Models\Alat::count(),
            'totalKategori' => \App\Models\Kategori::count(),
            'totalUser'     => \App\Models\User::count(),

            'totalAdmin'       => \App\Models\User::where('role', 'admin')->count(),
            'totalPetugas'     => \App\Models\User::where('role', 'petugas')->count(),
            'totalUserBiasa'   => \App\Models\User::where('role', 'peminjam')->count(),

            'chartData'     => $chartData,
            'start'         => $start,
            'end'           => $end,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */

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

        return view('admin.histori', compact('peminjamans'));
    }

    public function logAktifitas(Request $request)
    {
        $query = Log::with('user')->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        $logs = $query->paginate(10)->withQueryString();

        Log::where('created_at', '<', now()->subDays(30))->delete();

        return view('admin.logAktifitas', compact('logs'));
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
