  <header id="header" class="header fixed-top">

      <div class="topbar d-flex align-items-center dark-background">
          <div class="container d-flex justify-content-center justify-content-md-between">
              <div class="contact-info d-flex align-items-center">
                  <i class="bi bi-envelope d-flex align-items-center"><a href="#">pinjamPicks@gmail.com</a></i>
                  <i class="bi bi-phone d-flex align-items-center ms-4"><span>0878 1851 3536</span></i>
              </div>
              {{-- <div class="social-links d-none d-md-flex align-items-center">
                  <a href="#!" class="twitter"><i class="bi bi-twitter-x"></i></a>
                  <a href="#!" class="facebook"><i class="bi bi-facebook"></i></a>
                  <a href="#!" class="instagram"><i class="bi bi-instagram"></i></a>
                  <a href="#!" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div> --}}
          </div>
      </div><!-- End Top Bar -->    
      <div class="branding d-flex align-items-cente">

          <div class="container position-relative d-flex align-items-center justify-content-between">
              <a href="index.html" class="logo d-flex align-items-center">
                  <!-- Uncomment the line below if you also wish to use an image logo -->
                  <img src="{{ asset('asset/logo.png') }}" alt=""> 
                  <h1 class="sitename">PinjamPicks</h1>
              </a>

              <nav id="navmenu" class="navmenu">
                  <ul>
                      <li><a href="{{ route('peminjam.dashboard') }}" class="active">Dashboard</a></li>
                      <li><a href="{{ route('peminjam.daftarPeminjaman') }}">Peminjaman</a></li>
                      <li><a href="{{ route('peminjam.status') }}">Status</a></li>
                      <li><a href="{{ route('peminjam.riwayat') }}">Riwayat</a></li>
                         {{-- <li><a href="#">Tentang </a></li> --}}
                      <li>
                          <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button type="submit"
                                  class="btn btn-link d-flex align-items-center px-3 py-2 text-start nav-link">
                                  Keluar
                              </button>
                          </form>


                      </li>
                  </ul>
                  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
              </nav>

          </div>

      </div>

  </header>
