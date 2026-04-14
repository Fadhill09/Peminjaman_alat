<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Petugas - Pengajuan Peminjaman</title>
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
            <h1 class="fw-bold">Pengajuan Peminjaman</h1>
        </div>

        <div class="card shadow-sm">
            <div class="card-body mt-2">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">
                        <i class="bi bi-file-earmark-plus fs-5 text-primary"></i>
                        Pengajuan peminjaman
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th style="width: 5%">Id</th>
                                <th>Nama</th>
                                <th>Alat</th>
                                <th>Tanggal</th>
                                <th style="width: 18%">Aksi</th>
                            </tr>
                        </thead>

                        {{-- TABEL DIKONTROL OLEH JS --}}
                        <tbody id="tabel-peminjaman">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="card-footer bg-white d-flex justify-content-center">
                        {{ $peminjaman->links('pagination::bootstrap-5') }}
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
    <script>
        const csrf = "{{ csrf_token() }}";
    </script>

    <script>
        function peminjamanRow(item, index) {
            return `
        <tr class="text-center">
            <td>${index + 1}</td>
            <td>${item.user?.nama ?? '-'}</td>
      <td>
            ${item.details.map(d => 
             `${d.alat?.nama_alat} (x${d.jumlah})`
             ).join('<br>')}
            </td>
            <td>
                <small class="text-muted">
                    ${item.tanggal_peminjaman ?? '-'}
                    <br> s/d <br>
                    ${item.tanggal_pengembalian ?? '-'}
                </small>
            </td>
            <td>
               <div class="d-flex justify-content-center gap-2">

                        <form action="/petugas/peminjaman/${item.id}/acc" method="POST">
                                        <input type="hidden" name="_token" value="${csrf}">
                                        <input type="hidden" name="_method" value="PUT">
                                        <button type="submit"
                                            class="btn btn-success btn-sm px-3 d-flex align-items-center gap-1">
                                            <i class="bi bi-check-circle"></i>
                                            <span>Terima</span>
                                        </button>
                                    </form>

                                    <form action="/petugas/peminjaman/${item.id}/tolak" method="POST"
                                          onsubmit="return confirm('Yakin mau menolak peminjaman ini?')">
                                        <input type="hidden" name="_token" value="${csrf}">
                                        <input type="hidden" name="_method" value="PUT">
                                        <button type="submit"
                                            class="btn btn-outline-danger btn-sm px-3 d-flex align-items-center gap-1">
                                            <i class="bi bi-x-circle"></i>
                                            <span>Tolak</span>
                                        </button>
                        </form>

                 </div>
            </td>
        </tr>
        `;
        }

        function loadPeminjaman() {
            fetch('/petugas/peminjaman-pending')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('tabel-peminjaman');
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Tidak ada permintaan peminjaman
                                </td>
                            </tr>`;
                        return;
                    }

                    data.forEach((item, index) => {
                        tbody.innerHTML += peminjamanRow(item, index);
                    });

                });
        }

        loadPeminjaman();
        setInterval(loadPeminjaman, 4000);
    </script>

</body>

</html>
