    <link href="{{ asset('asset/logo.png') }}" rel="icon">
    <link href="{{ asset('template/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="{{ asset('user_template2/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('user_template2/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('user_template2/assets/css/main.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <div class="container">
        <div class="min-vh-100 d-flex align-items-center justify-content-center">

            <div class="card w-100 shadow-lg border-0 rounded-4 p-4" style="max-width: 400px;">

                <!-- Logo -->
                <div class="text-center mb-4">
                    <img src="{{ asset('asset/logo.png') }}"  class="mb-3" style="height:60px;">
                    <h4 class="fw-bold mb-1">Welcome Back</h4>
                    <small class="text-muted">Login ke akun kamu</small>
                </div>

                <!-- Status -->
                @if (session('status'))
                    <div class="alert alert-success text-center py-2">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label small text-muted">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control"
                                placeholder="Masukkan username" required autofocus>
                        </div>
                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Masukkan password" required>

                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                <i id="eyeIcon" class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Remember -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        {{-- <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember">
                    <label class="form-check-label small text-muted">
                        Remember me
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-decoration-none">
                        Lupa?
                    </a>
                @endif --}}
                    </div>

                    <!-- Button -->
                    <button class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Login
                    </button>

                </form>

                <!-- Footer -->
                <div class="text-center mt-4">
                    <small class="text-muted">© {{ date('Y') }} PinjamPicks</small>
                </div>


            </div>

        </div>
    </div>
    <script src="{{ asset('user_template2/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('user_template2/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <script src="{{ asset('user_template2/assets/js/main.js') }}"></script>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
