 <aside id="sidebar" class="sidebar">

     <ul class="sidebar-nav" id="sidebar-nav">

         {{-- Untuk menampilakan pesanan peminjam + tolak/terima --}}
         <li class="nav-item">
             <a class="nav-link " href="{{ route('petugas.dashboard') }}">
                 <i class="bi bi-grid"></i>
                 <span>Dashboard</span>
             </a>
         </li>

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('petugas.pengajuanPeminjaman') }}">
                 <i class="bi bi-file-earmark-plus"></i>
                 <span>Pengajuan Peminjaman</span>
             </a>
         </li>

         {{-- Untuk menampilakan siapa(user) saja yang maminjam barang --}}
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('petugas.formData') }}">
                 <i class="bi bi-person"></i>
                 <span>Data Peminjam</span>
             </a>
         </li>


         {{-- Untuk menampilakan jumlah barang yang di pinjam dan yang tersisa --}}
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('petugas.dataAlat') }}">
                 <i class="bi bi-clipboard-data"></i>
                 <span>Data Alat</span>
             </a>
         </li>

         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('petugas.pengembalianPending') }}">
                 <i class="bi bi-arrow-return-left"></i>
                 <span>Pengembalian</span>
             </a>
         </li>

         {{-- Untuk menampilakan histori pinjaman barang --}}
         <li class="nav-item">
             <a class="nav-link collapsed" href="{{ route('petugas.histori') }}">
                 <i class="bi bi-archive"></i>
                 <span>Histori Peminjaman</span>
             </a>
         </li>
     </ul>

 </aside>
 <!DOCTYPE html>
 <html lang="en">
