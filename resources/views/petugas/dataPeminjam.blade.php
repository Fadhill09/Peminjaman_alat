<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Petugas - Data Peminjam</title>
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

<body>

    @include('petugas.layout.navbar')
    @include('petugas.layout.sidebar')

    <main id="main" class="main">
        <div class="pagetitle mb-3">
            <h1 class="fw-bold">Data Peminjaman</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body mt-2">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold">
                            <i class="bi bi-person fs-5 text-primary"></i>
                            Data Peminjaman
                        </span>
                    </div>
                </div>


                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th style="width: 5%">ID</th>
                                <th>Nama</th>
                                <th>Nama Alat</th>
                                <th>Status</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($peminjaman as $p)
                                <tr class="text-center">
                                    <td>{{ $p->id }}</td>
                                    <td>{{ $p->user->nama }}</td>
                                    <td class="text-center">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($p->details as $detail)
                                                <li>{{ $detail->alat?->nama_alat }} (x{{ $detail->jumlah }})</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        @php
                                            $now = now()->startOfDay();
                                            $deadline = \Carbon\Carbon::parse($p->tanggal_pengembalian)->startOfDay();

                                            if ($p->status == 'pengajuan_kembali') {
                                                $badge = 'info';
                                                $label = 'Menunggu Verifikasi';
                                            } elseif ($p->status == 'dipinjam') {
                                                if ($now->gt($deadline)) {
                                                    $badge = 'danger';
                                                    $label = 'Terlambat';
                                                } else {
                                                    $badge = 'primary';
                                                    $label = 'Sedang Dipinjam';
                                                }
                                            } else {
                                                $badge = 'secondary';
                                                $label = ucfirst($p->status);
                                            }
                                        @endphp

                                        <span class="badge bg-{{ $badge }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#detailModal{{ $p->id }}">
                                            Detail
                                        </button>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada data peminjaman aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="card-footer bg-white d-flex justify-content-center">
                        {{ $peminjaman->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    @foreach ($peminjaman as $p)
        <div class="modal fade" id="detailModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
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
                                            {{ $p->details->sum('jumlah') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted w-25">Tanggal Peminjaman</th>
                                        <td class="fw-semibold">{{ $p->tanggal_peminjaman }}</td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted w-25">Jadwal Pengembalian</th>
                                        <td class="fw-semibold">{{ $p->tanggal_pengembalian }}</td>
                                    </tr>
                                    <td>
                                        @php
                                            $now = now()->startOfDay();
                                            $deadline = \Carbon\Carbon::parse($p->tanggal_pengembalian)->startOfDay();

                                            if ($p->status == 'pengajuan_kembali') {
                                                $badge = 'info';
                                                $label = 'Menunggu Verifikasi';
                                            } elseif ($p->status == 'dipinjam') {
                                                if ($now->gt($deadline)) {
                                                    $badge = 'danger';
                                                    $label = 'Terlambat';
                                                } else {
                                                    $badge = 'primary';
                                                    $label = 'Sedang Dipinjam';
                                                }
                                            } else {
                                                $badge = 'secondary';
                                                $label = ucfirst($p->status);
                                            }
                                        @endphp

                                        <span class="badge bg-{{ $badge }}">
                                            {{ $label }}
                                        </span>
                                    </td>

                                    <tr>
                                        <th class="text-muted">Hari Telat</th>
                                        <td>
                                            {{ $p->hari_telat }} hari
                                        </td>
                                    </tr>

                                    <tr>
                                        <th class="text-muted">Denda</th>
                                        <td class="fw-semibold text-danger">
                                            Rp {{ number_format($p->denda, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endforeach


    @include('petugas.layout.footer')

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <script src="{{ asset('template/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/quill/quill.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/php-email-form/validate.js') }}"></script>

    <script src="{{ asset('template/assets/js/main.js') }}"></script>

</body>

</html>
