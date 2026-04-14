<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Daftar Alat</title>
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

    {{-- ================= STYLE ================= --}}
    <style>
        .alat-card {
            transition: 0.2s;
        }

        .alat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="index-page">

    @include('peminjam.layout.navbar')
    <main class="main py-5">
        <section id="hero" class="hero section">
            <div class="container py-5" data-aos="fade-up">

                {{-- Title --}}
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Daftar Alat</h2>
                    <p class="text-muted">Kelola & pinjam alat dengan cepat dan rapi</p>
                </div>

                {{-- Search --}}
                <div class="d-flex justify-content-center mb-4">

                    <form method="GET" action="{{ route('peminjam.daftarPeminjaman') }}" class="w-100 mb-4">
                        <div class="position-relative">

                            <i
                                class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control ps-5 pe-5 py-2 rounded-pill shadow-sm"
                                placeholder="Cari alat yang kamu butuhkan...">

                            <button
                                class="btn btn-primary rounded-pill position-absolute top-50 end-0 translate-middle-y me-1 px-4">
                                Cari
                            </button>

                        </div>
                    </form>
                </div>
      
                {{-- List Alat --}}
                <div class="row g-4">
                    @foreach ($alats as $alat)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm alat-card" data-alat-id="{{ $alat->id }}"
                                data-nama="{{ $alat->nama_alat }}">

                                <div class="card-body d-flex flex-column">
                                    <i class="bi bi-tools text-primary fs-5"></i>
                                    <h5 class="fw-semibold mb-2">
                                        {{ $alat->nama_alat }}
                                    </h5>

                                    <small class="text-muted mb-3">
                                        {{ $alat->kategori->nama_kategori ?? '-' }}
                                    </small>
                                    
                                    <p class="text-muted mb-3">
                                        <i class="bi bi-box-seam text-secondary me-1"></i>
                                        Stok:
                                        <strong class="text-dark jumlah-alat">
                                            {{ $alat->jumlah }}
                                        </strong>
                                    </p>

                                    @if ($alat->jumlah == 0)
                                        <span class="badge bg-danger mt-auto status-alat">
                                            Habis
                                        </span>
                                    @else
                                        <button type="button"
                                            class="btn btn-outline-primary mt-auto w-100 add-to-cart status-alat"
                                            data-id="{{ $alat->id }}" data-nama="{{ $alat->nama_alat }}">
                                            + Tambah
                                        </button>
                                    @endif

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ================= CART ================= --}}
                <div class="card mt-5 shadow">

                    <div class="card-header bg-dark text-white">
                        Keranjang
                    </div>

                    <div class="card-body" id="cart-items">
                        <p class="text-muted text-center">Belum ada alat</p>
                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                            Pinjam
                        </button>
                    </div>

                </div>

            </div>


            </div>

            <div class="d-flex justify-content-center mt-4 pagination-wrapper">
                {{ $alats->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
            </div>

            <div class="modal fade" id="checkoutModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf

                            <input type="hidden" name="cart" id="cart-hidden">

                            <div class="modal-header">
                                <h5>PinjamPicks</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <label>Estimasi Pengembalian</label>
                                <input type="date" name="tanggal_pengembalian" class="form-control" required>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button class="btn btn-success">Kirim</button>
                            </div>
                        </form>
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
        let cart = {}

        // =============================
        // RENDER CART
        // =============================
        function renderCart() {
            const container = document.getElementById('cart-items')
            container.innerHTML = ''

            const keys = Object.keys(cart)

            if (keys.length === 0) {
                container.innerHTML = `<p class="text-muted text-center">Belum ada alat</p>`
                return
            }

            keys.forEach(id => {
                const item = cart[id]

                container.innerHTML += `
                <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                    <div>
                        <strong>${item.nama}</strong><br>
                        Jumlah: ${item.jumlah}
                    </div>
                    <div class="d-flex gap-1">
                        <button onclick="kurangItem(${id})" class="btn btn-sm btn-warning">-</button>
                        <button onclick="tambahItem(${id})" class="btn btn-sm btn-primary">+</button>
                        <button onclick="removeItem(${id})" class="btn btn-sm btn-danger">x</button>
                    </div>
                </div>
            `
            })
        }

        function tambahItem(id) {
            cart[id].jumlah++
            renderCart()
        }

        function kurangItem(id) {
            cart[id].jumlah--

            if (cart[id].jumlah <= 0) {
                delete cart[id]
            }

            renderCart()
        }

        function removeItem(id) {
            delete cart[id]
            renderCart()
        }

        // =============================
        // EVENT DELEGATION (ANTI RE-BIND)
        // =============================
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('add-to-cart')) {
                const btn = e.target
                const id = btn.dataset.id
                const nama = btn.dataset.nama

                if (cart[id]) {
                    cart[id].jumlah++
                } else {
                    cart[id] = {
                        nama: nama,
                        jumlah: 1
                    }
                }

                renderCart()
            }
        })

        // =============================
        // AUTO REFRESH STOK
        // =============================
        function refreshStok() {
            fetch('/api/alat-stok')
                .then(res => res.json())
                .then(data => {
                    data.forEach(alat => {
                        const card = document.querySelector(
                            `.alat-card[data-alat-id="${alat.id}"]`
                        )
                        if (!card) return

                        // update jumlah
                        const jumlahEl = card.querySelector('.jumlah-alat')
                        jumlahEl.textContent = alat.jumlah

                        const statusEl = card.querySelector('.status-alat')

                        if (alat.jumlah == 0) {
                            if (statusEl.tagName !== 'SPAN') {
                                statusEl.outerHTML =
                                    `<span class="badge bg-danger mt-auto status-alat">Habis</span>`
                            }
                        } else {
                            if (statusEl.tagName !== 'BUTTON') {
                                statusEl.outerHTML = `
                                <button type="button"
                                    class="btn btn-outline-primary mt-auto w-100 add-to-cart status-alat"
                                    data-id="${alat.id}"
                                    data-nama="${card.dataset.nama}">
                                    + Tambah
                                </button>
                            `
                            }
                        }
                    })
                })
        }

        // jalan tiap 6 detik
        setInterval(refreshStok, 6000)

        document.querySelector('#checkoutModal form')
            .addEventListener('submit', function(e) {

                if (Object.keys(cart).length === 0) {
                    e.preventDefault()
                    alert('Keranjang masih kosong!')
                    return
                }

                document.getElementById('cart-hidden').value = JSON.stringify(cart)
            })
    </script>

</body>

</html>
