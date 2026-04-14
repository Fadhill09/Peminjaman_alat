<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Petugas - Pengembalian</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            <h1 class="fw-bold">Pengembalian</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body mt-2">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold">
                            <i class="bi bi-arrow-return-left fs-5 text-primary"></i>
                            Pengembalian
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
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>

                        {{-- <tbody>
                            @forelse ($peminjaman as $p)
                                {{-- @php
                                    $isTelat = $p->hari_telat > 0;

                                    $statusClass = match ($p->status) {
                                        'dipinjam' => $isTelat ? 'danger' : 'primary',
                                        'selesai' => 'success',
                                        default => 'secondary',
                                    };
                                @endphp 

                                <tr class="text-center">
                                    <td>{{ $p->id }}</td>
                                    <td>{{ $p->user->nama }}</td>
                                    <td class="text-start">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($p->details as $detail)
                                                <li>
                                                    {{ $detail->alat?->nama_alat }} (x{{ $detail->jumlah }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#pengembalianModal{{ $p->id }}">
                                            Terima Pengembalian
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada data pengajuan Pengembalian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody> --}}

                        <tbody id="table-body">
                            <td colspan="6" class="text-center text-muted py-4">
                                Memuat data...
                            </td>
                        </tbody>
                    </table>

                    <div class="card-footer bg-white d-flex justify-content-center">
                        {{ $peminjaman->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modalPengembalian" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="modalContent">
                <!-- isi dari JS -->
            </div>
        </div>
    </div>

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

    <script>
        function loadTable() {
            fetch('/api/pengembalian')
                .then(res => res.json())
                .then(data => {

                    let tbody = document.getElementById('table-body');

                    // ✅ loading state
                    tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Memuat data...
                        </td>
                    </tr>
                `;

                    // ✅ kalau kosong
                    if (data.length === 0) {
                        tbody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Tidak ada pengajuan pengembalian
                            </td>
                        </tr>
                    `;
                        return;
                    }

                    let html = '';

                    data.forEach((p, index) => {
                        let alat = p.details
                            .map(d => d.alat ? `${d.alat.nama_alat} (x${d.jumlah})` : null)
                            .filter(Boolean)
                            .join('<br>');

                        html += `
                        <tr class="text-center">
                            <td>${index + 1}</td>
                            <td>${p.user?.nama ?? '-'}</td>
                            <td class="text-start">${alat}</td>
                            <td>
                                <button class="btn btn-sm btn-primary"
                                    onclick='openModal(this)'
                                    data-item='${encodeURIComponent(JSON.stringify(p))}'>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    `;
                    });

                    tbody.innerHTML = html;
                });
        }

        function openModal(el) {
            let item = JSON.parse(decodeURIComponent(el.getAttribute('data-item')));

            let totalJumlah = (item.details || []).reduce((sum, d) => sum + d.jumlah, 0);

            let html = `
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Detail Pengembalian - ${item.user?.nama ?? '-'}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-4">
                            <tbody>
                                <tr>
                            <th class="text-muted w-25">Jumlah</th>
                            <td class="fw-semibold">${totalJumlah}</td>
                        </tr>

                        <tr>
                            <th class="text-muted w-25">Tanggal Peminjaman</th>
                            <td class="fw-semibold">${formatTanggal(item.tanggal_peminjaman)}</td>
                        </tr>

                        <tr>
                            <th class="text-muted w-25">Jadwal Pengembalian</th>
                            <td class="fw-semibold">${formatTanggal(item.tanggal_pengembalian)}</td>
                        </tr>

                        <tr>
                            <th class="text-muted">Tanggal Pengajuan Pengembalian</th>
                            <td class="fw-semibold">
                                ${formatTanggal(item.tanggal_pengajuan_pengembalian)}
                            </td>
                        </tr>

                        <tr>
                            <th class="text-muted">Hari Telat</th>
                            <td>${item.hari_telat ?? 0} hari</td>
                        </tr>

                        <tr>
                            <th class="text-muted">Denda</th>
                            <td class="fw-semibold text-danger">
                                Rp ${formatRupiah(item.denda ?? 0)}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-top pt-3">
                <button class="btn btn-primary w-100"
                    onclick="this.disabled=true; terimaPengembalian(${item.id})">
                    Terima Pengembalian
                </button>
            </div>
             </div>
                 `;

            document.getElementById('modalContent').innerHTML = html;

            let modalEl = document.getElementById('modalPengembalian');
            let modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }

        let modalInstance;

        function terimaPengembalian(id) {
            fetch(`/petugas/${id}/kembalikan`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Gagal');
                    return res.text();
                })
                .then(() => {

                    // ✅ cara aman ambil modal instance
                    let modalEl = document.getElementById('modalPengembalian');
                    let modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) modal.hide();

                    loadTable();
                });
        }

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        function formatTanggal(tgl) {
            if (!tgl) return '-';
            return new Date(tgl).toLocaleDateString('id-ID');
        }

        // pertama load
        loadTable();

        // auto refresh
        setInterval(loadTable, 5000);
    </script>
</body>

</html>
