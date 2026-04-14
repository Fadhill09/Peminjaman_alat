<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Petugas - Data alat</title>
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
    {{-- Tambah crud edit keadaan barang --}}
    @include('petugas.layout.navbar')
    @include('petugas.layout.sidebar')
    <main id="main" class="main">
        <div class="pagetitle mb-3">
            <h1 class="fw-bold">Data Alat</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body mt-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="bi bi-clipboard-data fs-5 text-primary"></i>
                        Data Alat
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Alat</th>
                                <th>Kategori</th>

                                <th>Kondisi</th>
                                <th width="150">Aksi</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_alat }}</td>
                                    <td>{{ $item->nama_kategori }}</td>
                                    <td class="text-center">
                                        @php
                                            $badgeClass = match ($item->kondisi) {
                                                'baik' => 'bg-success',
                                                'kurang baik' => 'bg-warning text-dark',
                                                'rusak' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge rounded-pill px-3 {{ $badgeClass }}">
                                            {{ ucfirst($item->kondisi) }}
                                        </span>
                                    </td>

                                    <td>
                                        <button type="button"
                                            class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1"
                                            data-bs-toggle="modal" data-bs-target="#modalEditAlat{{ $item->id }}">
                                            <i class="bi bi-pencil"></i>
                                            <span class="d-none d-md-inline">Edit</span>
                                        </button>
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#detailModal{{ $item->id }}">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="card-footer bg-white d-flex justify-content-center">
                        {{ $data->links('pagination::bootstrap-5') }}
                    </div>



                    @foreach ($data as $item)
                        <div class="modal fade" id="modalEditAlat{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('petugas.alat.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5>Edit Alat</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <label>Nama Alat</label>
                                            <input type="text" name="nama_alat" class="form-control"
                                                value="{{ $item->nama_alat }}" required>
                                        </div>

                                        <div class="modal-body">
                                            <label>Kondisi</label>
                                            <select name="kondisi" class="form-select" required>
                                                <option value="baik"
                                                    {{ $item->kondisi == 'baik' ? 'selected' : '' }}>
                                                    Baik
                                                </option>
                                                <option value="kurang baik"
                                                    {{ $item->kondisi == 'kurang baik' ? 'selected' : '' }}>
                                                    Kurang
                                                    Baik</option>
                                                <option value="rusak"
                                                    {{ $item->kondisi == 'rusak' ? 'selected' : '' }}>
                                                    Rusak
                                                </option>
                                            </select>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content shadow">

                                    <!-- HEADER -->
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Detail Alat - {{ $item->nama_alat }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <!-- BODY -->
                                    <div class="modal-body">
                                        <div class="row text-center">

                                            <!-- Stok Tersedia -->
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <div class="text-muted small">Stok Tersedia</div>
                                                    <div class="fs-4 fw-bold text-success">
                                                        {{ $item->tersedia }}
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Sedang Dipinjam -->
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <div class="text-muted small">Sedang Dipinjam</div>
                                                    <div class="fs-4 fw-bold text-primary">
                                                        {{ $item->dipinjam ?? 0 }}
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Total -->
                                            <div class="col-md-4 mb-3">
                                                <div class="border rounded p-3">
                                                    <div class="text-muted small">Total Alat</div>
                                                    <div class="fs-4 fw-bold text-dark">
                                                        {{ $item->tersedia + ($item->dipinjam ?? 0) }}
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <!-- FOOTER -->
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


    </main>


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
