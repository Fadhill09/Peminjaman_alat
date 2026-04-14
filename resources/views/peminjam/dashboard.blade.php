<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Dashboard</title>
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

    <main class="main">


        <section id="hero" class="hero section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
                                <div class="badge-item">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Terpercaya</span>
                                </div>
                                <div class="badge-item">
                                    <i class="bi bi-clock"></i>
                                    <span>Sigap & Cepat </span>
                                </div>
                                <div class="badge-item">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.9/5 Rating</span>
                                </div>
                            </div>

                            <h1 data-aos="fade-right" data-aos-delay="300">
                                Sistem <span class="highlight">Peminjaman Alat</span> yang Praktis & Terstruktur
                            </h1>

                            <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                                PinjamPicks adalah aplikasi berbasis web yang digunakan untuk mengelola proses
                                peminjaman alat secara terstruktur dan efisien. Aplikasi ini membantu pengguna dalam
                                melakukan pengajuan peminjaman, pemantauan status, serta pengelolaan data alat dan
                                peminjaman secara terpusat.

                            </p>

                            <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="3"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>Years Experience</p>
                                </div>
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="500"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>borrower</p>
                                </div>
                                <div class="stat-item">
                                    <h3><span data-purecounter-start="0" data-purecounter-end="50"
                                            data-purecounter-duration="2" class="purecounter"></span>+</h3>
                                    <p>Tools</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>

        @include('peminjam.layout.footer')
    </main>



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

</body>

</html>
