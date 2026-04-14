 <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="{{ route('admin.dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
     
      </li>

        <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('users.index') }}">
          <i class="bi bi-people"></i>
          <span>User</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('kategori.index') }}">
          <i class="bi bi-tag"></i>
          <span>Kategori</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('alat.index') }}">
          <i class="bi bi-box"></i>
          <span>Alat</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('admin.logAktifitas') }}">
          <i class="bi bi-activity"></i>
          <span>Log Aktifitas</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('admin.histori') }}">
          <i class="bi bi-clock-history"></i>
          <span>Histori</span>
        </a>
      </li>


    </ul>

</aside>

