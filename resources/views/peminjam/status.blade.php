<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Status Peminjaman</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link href="{{ asset('asset/logo.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">

    <link href="{{ asset('user_template2/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('user_template2/assets/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

    @include('peminjam.layout.navbar')

    <main class="main py-5">
        <section id="hero" class="hero section">
            <div class="container" data-aos="fade-up">

                <div class="text-center mb-5">
                    <h2 class="fw-bold">Alat yang dipinjam</h2>
                </div>


                <div class="card shadow-sm">
                    <div class="card-body mt-4">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>id</th>
                                        <th>Alat</th>
                                        <th>Jadwal Pengembalian</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="table-body">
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
        </section>

    </main>


    @include('peminjam.layout.footer')



    <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <div id="preloader"></div>


    <script src="{{ asset('user_template2/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <script src="{{ asset('user_template2/assets/js/main.js') }}"></script>

    <script>
        function loadTable() {
            fetch('/api/status')
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    data.forEach(item => {

                        let namaAlat = item.details
                            .map(d => d.alat?.nama_alat + ' (x' + d.jumlah + ')')
                            .filter(Boolean)
                            .join('<br>');

                        let statusBadge = '';
                        let hariTelat = item.hari_telat ?? 0;

                        // 🔥 STATUS
                        if (item.status === 'pengajuan') {
                            statusBadge = '<span class="badge bg-secondary">Pengajuan Peminjaman</span>';
                        } else if (item.status === 'menunggu_persetujuan') {
                            statusBadge = '<span class="badge bg-secondary">Menunggu Persetujuan</span>';
                        } else if (item.status === 'dipinjam' && hariTelat > 0) {
                            statusBadge = '<span class="badge bg-danger">Terlambat</span>';
                        } else if (item.status === 'dipinjam') {
                            statusBadge = '<span class="badge bg-warning">Sedang Dipinjam</span>';
                        } else if (item.status === 'pengajuan_kembali') {
                            statusBadge = '<span class="badge bg-info">Pengajuan Pengembalian</span>';
                        } else if (item.status === 'menunggu_verifikasi') {
                            statusBadge = '<span class="badge bg-primary">Menunggu Verifikasi</span>';
                        } else {
                            statusBadge = `<span class="badge bg-dark">${item.status}</span>`;
                        }

                        // 🔥 TOMBOL (INI HARUS DI DALAM LOOP)
                        let tombol = '';

                        if (item.status === 'pengajuan' || item.status === 'menunggu_persetujuan') {
                            tombol = `<span class="text-muted">Menunggu ACC</span>`;
                        } else if (item.status === 'pengajuan_kembali') {
                            tombol = `<button class="btn btn-sm btn-secondary" disabled>
                                Sudah Diajukan
                              </button>`;
                        } else if (item.status === 'menunggu_verifikasi') {
                            tombol = `<span class="text-primary">Sedang Diverifikasi</span>`;
                        } else {
                            tombol = `
                        <form method="POST" action="/peminjam/pengajuan/${item.id}">
                            <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                            <button class="btn btn-sm btn-warning">
                                Ajukan Pengembalian
                            </button>
                        </form>
                    `;
                        }

                        // 🔥 MASUKIN KE TABLE
                        html += `
                <tr>
                    <td>${item.id}</td>
                    <td>${namaAlat}</td>
                    <td>${item.tanggal_pengembalian ?? '-'}</td>
                    <td>${statusBadge}</td>
                    <td>${tombol}</td>
                </tr>
                `;
                    });

                    document.getElementById('table-body').innerHTML = html;
                });
        }

        loadTable();
        setInterval(loadTable, 5000);
    </script>
</body>

</html>
