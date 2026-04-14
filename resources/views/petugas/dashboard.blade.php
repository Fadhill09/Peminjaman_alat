<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Petugas - Dashboard</title>
    <meta content="" name="description">
    <meta content="" name="keywords">


    <link href="{{ asset('template/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

    <link href="{{ asset('template/assets/css/style.css') }}" rel="stylesheet">

</head>
<style>
    body {
        background: #f6f7fb;
        font-family: 'Inter', sans-serif;
    }

    /* CARD */
    .card-modern {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    }

    /* STAT */
    .stat-card {
        background: linear-gradient(145deg, #ffffff, #f1f3f7);
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    }

    .stat-label {
        font-size: 13px;
        color: #888;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 600;
    }

    /* TABLE */
    .modern-table th {
        font-size: 12px;
        color: #999;
        border-bottom: none;
    }

    .modern-table td {
        border-bottom: 1px solid #f1f1f1;
    }

    /* STATUS */
    .status-pill {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        background: #eee;
    }

    .status-pill.dipinjam {
        background: #e3f2fd;
        color: #1976d2;
    }

    .status-pill.dikembalikan {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-pill.ditolak {
        background: #fbe9e7;
        color: #c62828;
    }
</style>

<body>

    @include('petugas.layout.navbar')
    @include('petugas.layout.sidebar')

    <main id="main" class="main">
        <div class="pagetitle mb-3">
            <h1 class="fw-bold">Dashboard</h1>
        </div>

        {{-- <div class="card shadow-sm">
            <div class="card-body mt-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="bi bi-grid fs-5 text-primary"></i>
                        Dashboard
                    </span>

                </div>
            </div>
        </div> --}}

        <div class="card shadow-sm">
            <div class="card-body mt-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="bi bi-grid fs-5 text-primary"></i>
                        Dashboard
                    </span>

                </div>
            </div>
            <div class="container-fluid py-4">
                <!-- STATS -->
                <div class="row g-4 mb-4">

                    @php
                        $stats = [
                            ['label' => 'Total Alat', 'value' => $totalAlat],
                            ['label' => 'Dipinjam', 'value' => $dipinjam],
                            ['label' => 'Terlambat', 'value' => $terlambat],
                            ['label' => 'Ditolak', 'value' => $ditolak],
                        ];
                    @endphp

                    <div class="row">
                        @foreach ($stats as $stat)
                            <div class="col-md-3 mb-3">
                                <div class="card-modern p-3 text-center">
                                    <div class="text-muted small">{{ $stat['label'] }}</div>
                                    <div class="fw-bold fs-4">{{ $stat['value'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

                <!-- MAIN -->
                <div class="row g-4">

                    <!-- LEFT -->
                    <div class="col-lg-8">

                        <div class="card-modern p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="fw-semibold">Peminjaman Terbaru</span>
                                <span class="text-muted small">Realtime</span>
                            </div>

                            <table class="table align-middle mb-0 modern-table">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Alat</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($peminjamanTerbaru as $item)
                                        <tr>
                                            <td class="fw-medium">{{ $item->user->nama ?? '-' }}</td>
                                            <td>
                                                @foreach ($item->details as $d)
                                                    <div class="text-muted small">
                                                        {{ $d->alat->nama_alat ?? '-' }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <span class="status-pill {{ $item->status }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $item->created_at->format('d M') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-4">

                        <div class="card-modern p-4 mb-4">
                            <div class="fw-semibold mb-3">Terlambat</div>

                            @forelse ($barangTerlambat as $item)

                                @foreach ($item->details as $detail)
                                    @php
                                        $hariTelat = \Carbon\Carbon::parse($item->tanggal_pengembalian)->diffInDays(
                                            now(),
                                        );
                                    @endphp

                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="small">
                                            {{ $detail->alat?->nama_alat ?? '-' }}
                                        </span>

                                        <span class="text-danger small fw-semibold">
                                            {{ $hariTelat }} hari
                                        </span>
                                    </div>
                                @endforeach

                            @empty
                                <div class="text-muted small">
                                    Tidak ada keterlambatan
                                </div>
                            @endforelse
                        </div>

                        <div class="card-modern p-4">
                            <div class="fw-semibold mb-3">Stok Rendah</div>

                            @forelse ($stokKritis as $item)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small">
                                        {{ $item->nama_alat }}
                                    </span>

                                    <span
                                        class="small {{ $item->jumlah <= 1 ? 'text-danger fw-bold' : 'text-warning' }}">
                                        {{ $item->jumlah }}
                                    </span>
                                </div>
                            @empty
                                <div class="text-muted small">
                                    Semua stok aman
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
        </div>
    </main>

    @include('petugas.layout.footer')

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    {{-- VENDOR JS --}}
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/assets/js/main.js') }}"></script>

    {{-- CSRF --}}

</body>

</html>
