@extends('admin.layout.app')

@section('title', 'Admin - Histori Peminjaman')

@section('content')

    <main id="main" class="main">

        <div class="pagetitle mb-4">
            <h1 class="fw-bold">Histori Peminjaman</h1>
        </div>

        <div class="card shadow-sm">

            <div class="card-body mt-2">
                <div class="card-header bg-white">

                    {{-- BARIS ATAS --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history fs-5 text-primary"></i>
                            <span class="fw-semibold">Histori Peminjaman</span>
                        </div>

                        <div>
                            <small class="text-muted fw-bold">Total Peminjaman:</small>
                            <span class="fw-bold text-primary">
                                {{ $peminjamans->total() }}
                            </span>
                        </div>
                    </div>

                    {{-- BARIS BAWAH (FILTER) --}}
                    <form method="GET" class="d-flex flex-wrap gap-2">
                        <input type="date" name="from" class="form-control w-auto" value="{{ request('from') }}">

                        <input type="date" name="to" class="form-control w-auto" value="{{ request('to') }}">

                        <button class="btn btn-primary">Filter</button>

                        <a href="{{ route('admin.histori') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </form>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th style="width:5%">Id</th>
                                <th class="text-center">Peminjam</th>
                                <th class="text-center">Alat</th>
                                <th class="text-center">Tanggal Pengembalian</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($peminjamans as $item)
                                <tr class="text-center">
                                    <td>
                                        {{ $item->id }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->user->nama ?? '-' }}
                                    </td>

                                    <td class="text-center">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($item->details as $detail)
                                                <li>
                                                    {{ $detail->alat?->nama_alat }} (x{{ $detail->jumlah }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        {{ $item->tanggal_pengajuan_pengembalian
                                            ? \Carbon\Carbon::parse($item->tanggal_pengajuan_pengembalian)->toDateString()
                                            : '-' }}
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#modalDetail{{ $item->id }}">
                                            Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Tidak ada histori peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white d-flex justify-content-center">
                    {{ $peminjamans->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>

        @foreach ($peminjamans as $item)
            <div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content shadow-sm">

                        {{-- HEADER --}}
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Detail Peminjaman
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        {{-- BODY --}}
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-4">
                                    <tbody>
                                        <tr>
                                            <th class="text-muted w-25">Jumlah</th>
                                            <td class="fw-semibold">
                                                {{ $item->details->sum('jumlah') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted w-25">Tanggal Peminjaman</th>
                                            <td class="fw-semibold">{{ $item->tanggal_peminjaman }}</td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted w-25">Jadwal Dikembalikan</th>
                                            <td class="fw-semibold">
                                                {{ $item->tanggal_pengembalian ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->toDateString() : '-' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted">Status</th>
                                            <td>
                                                @if ($item->status === 'ditolak')
                                                    <span class="badge bg-dark">Ditolak</span>
                                                @elseif ($item->status === 'selesai')
                                                    @if ($item->hari_telat > 0)
                                                        <span class="badge bg-danger">Terlambat
                                                            ({{ $item->hari_telat }} hari)</span>
                                                    @else
                                                        <span class="badge bg-success">Tepat Waktu</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-muted">Hari Telat</th>
                                            <td>
                                                {{ $item->hari_telat }} hari
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="text-muted">Denda</th>
                                            <td class="fw-semibold text-danger">
                                                Rp {{ number_format($item->denda, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </main>

@endsection
