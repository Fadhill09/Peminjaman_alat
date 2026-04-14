<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Riwayat Peminjaman</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link href="{{ asset('asset/logo.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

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

                {{-- Title --}}
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Riwayat Peminjaman</h2>
                </div>

                <div class="mb-3 d-flex gap-2">
                    <select id="filter-status" class="form-select w-auto">
                        <option value="all">Semua</option>
                        <option value="tepat">Selesai (Tepat Waktu)</option>
                        <option value="telat">Selesai (Terlambat)</option>
                        <option value="ditolak">Ditolak</option>
                    </select>

                    <button class="btn btn-primary" onclick="loadRiwayat()">
                        Cari
                    </button>

                    <button id="btn-reset" class="btn btn-outline-secondary">
                        Reset
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Id</th>
                                <th>Nama Alat</th>
                                <th>Status</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody id="riwayat-body">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="card-footer bg-white d-flex justify-content-center">
                        {{ $riwayat->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </section>


        <div id="modal-container"></div>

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
        document.getElementById('btn-reset')
            .addEventListener('click', () => {
                document.getElementById('filter-status').value = 'all';
                loadRiwayat();
            });

        function loadRiwayat() {

            // 🚫 kalau modal lagi kebuka → skip refresh
            if (document.querySelector('.modal.show')) {
                return;
            }

            let filter = document.getElementById('filter-status')?.value || 'all';

            fetch('/api/riwayat-full')
                .then(res => res.json())
                .then(data => {

                    // 🔥 FILTER
                    if (filter === 'ditolak') {
                        data = data.filter(item => item.status === 'ditolak');

                    } else if (filter === 'tepat') {
                        data = data.filter(item =>
                            item.status === 'selesai' && item.hari_telat == 0
                        );

                    } else if (filter === 'telat') {
                        data = data.filter(item =>
                            item.status === 'selesai' && item.hari_telat > 0
                        );
                    }

                    let tableHTML = '';
                    let modalHTML = '';

                    // ✅ CEK KOSONG SETELAH FILTER
                    if (data.length === 0) {
                        tableHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Tidak ada data sesuai filter
                    </td>
                </tr>
                `;
                    } else {

                        data.forEach((item, index) => {
                            let alatList = (item.details ?? [])
                                .map(d => d.alat ? `<li>${d.alat.nama_alat} (x${d.jumlah})</li>` : '')
                                .filter(Boolean)
                                .join('');

                            let status = mapStatus(item.status, item.hari_telat);

                            // ✅ TABLE
                            tableHTML += `
                    <tr class="text-center">
                      <td>${item.id}</td> 
                      
                        <td class="text-start">
                            <ul class="mb-0 ps-3">
                                ${alatList}
                            </ul>
                        </td>

                        <td>
                            <span class="badge ${status.cls}">
                                ${status.text}
                            </span>
                        </td>

                        <td>
                            <button class="btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalInfoRiwayat${item.id}">
                                Info
                            </button>
                        </td>
                    </tr>
                        `;

                            // ✅ MODAL (dibikin lebih clean & konsisten)
                            modalHTML += `
                        <div class="modal fade" id="modalInfoRiwayat${item.id}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                <div class="modal-content shadow-sm">

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Detail Peminjaman
                                        </h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-3">
                                                <tbody>

                                                    <tr>
                                                        <th class="text-muted w-50">ID</th>
                                                        <td>${item.id}</td>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-muted">Nama Alat</th>
                                                        <td>
                                                            <ul class="mb-0 ps-3">
                                                                ${alatList}
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-muted w-50">Kategori</th>
                                                        <td>
                                                            ${
                                                                item.details?.map(d => d.alat?.kategori?.nama_kategori)
                                                                    .filter(Boolean)
                                                                    .join(', ') || '-'
                                                            }
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-muted">Tanggal Peminjaman</th>
                                                        <td>${item.tanggal_peminjaman ?? '-'}</td>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-muted">Jadwal Dikembalikan</th>
                                                        <td>${item.tanggal_pengembalian ?? '-'}</td>
                                                    </tr>

                                                    <tr>
                                                        <th class="text-muted">Tanggal Pengembalian</th>
                                                        <td>${item.tanggal_pengajuan_pengembalian 
                                                            ? item.tanggal_pengajuan_pengembalian.split(' ')[0] 
                                                            : '-'}</td>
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
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                            Tutup
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    `;
                        });

                    }

                    document.getElementById('riwayat-body').innerHTML = tableHTML;
                    document.getElementById('modal-container').innerHTML = modalHTML;
                });
        }

        // helper
        function mapStatus(status, hari_telat) {

            if (status === 'ditolak') {
                return {
                    text: 'Ditolak',
                    cls: 'bg-danger'
                };
            }

            if (status === 'selesai') {
                if (hari_telat > 0) {
                    return {
                        text: `Terlambat (${hari_telat} hari)`,
                        cls: 'bg-warning text-dark'
                    };
                }
                return {
                    text: 'Tepat Waktu',
                    cls: 'bg-success'
                };
            }

            return {
                text: status.replace('_', ' '),
                cls: 'bg-secondary'
            };
        }
        // format rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        // pertama load
        loadRiwayat();

        // auto tiap 5 detik
        setInterval(loadRiwayat, 5000);
    </script>

</body>

</html>
