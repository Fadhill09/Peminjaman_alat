<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {

    // Route::view('/admin/dashboard', 'admin.dashboard');
    // Route::view('/petugas/dashboard', 'petugas.dashboard');
    // Route::view('/peminjam/dashboard', 'peminjam.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('admin/histori-peminjaman', [AdminController::class, 'historiPeminjaman'])->name('admin.histori');
    Route::get('admin/log-aktifitas', [AdminController::class, 'logAktifitas'])->name('admin.logAktifitas');

    Route::resource('admin/users', UserController::class);
    Route::resource('admin/kategori', KategoriController::class);
    Route::resource('admin/alat', AlatController::class);
});




Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');
    Route::get('/petugas/peminjaman-pending', [PetugasController::class, 'peminjamanPending'])->name('petugas.peminjamanPending');

    // acc/Tolak
    Route::get('/petugas/pengajuan-peminjaman', [PetugasController::class, 'pengajuanPeminjaman'])->name('petugas.pengajuanPeminjaman');
    Route::put('/petugas/peminjaman/{id}/acc', [PetugasController::class, 'acc'])->name('petugas.peminjaman.acc');
    Route::put('/petugas/peminjaman/{id}/tolak', [PetugasController::class, 'tolak'])->name('petugas.peminjaman.tolak');
    // data peminjam
    Route::get('/petugas/data-peminjam', [PetugasController::class, 'dataPeminjaman'])->name('petugas.formData');
    // pengembalian 
    Route::post('/petugas/{id}/kembalikan', [PetugasController::class, 'kembalikan'])->name('petugas.kembalikan');
    Route::get('/petugas/pengembalian', [PetugasController::class, 'PengembalianPending'])->name('petugas.pengembalianPending');
    Route::get('/api/pengembalian', function () {
        return \App\Models\Peminjaman::with(['user', 'details.alat'])
            ->where('status', 'pengajuan_kembali')
            ->get();
    });
    // data alat
    Route::get('/petugas/data-alat', [PetugasController::class, 'dataAlat'])->name('petugas.dataAlat');
    Route::put('/petugas/alat/{id}', [PetugasController::class, 'updateDataAlat'])->name('petugas.alat.update');
    // histori peminjaman
    Route::get('/petugas/histori-peminjaman', [PetugasController::class, 'historiPeminjaman'])->name('petugas.histori');
    Route::get('/peminjaman/{id}/pdf', [PetugasController::class, 'downloadPdf']);
});




Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamController::class, 'index'])->name('peminjam.dashboard');

    // Peminjaman
    Route::get('/peminjaman', [PeminjamController::class, 'daftarPeminjaman'])->name('peminjam.daftarPeminjaman');
    Route::post('/peminjaman/{alat}', [PeminjamController::class, 'store'])->name('peminjaman.store');
    Route::get('/api/alat-stok', function () {
        return \App\Models\Alat::select('id', 'jumlah')->get();
    });

    // Riwayat Peminjaman
    Route::get('/riwayat', [PeminjamController::class, 'riwayatPeminjaman'])->name('peminjam.riwayat');
    Route::get('/api/riwayat-full', function () {
        return \App\Models\Peminjaman::with('details.alat.kategori')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['selesai', 'ditolak'])
            ->latest()
            ->get();
    });
    // Status Peminjaman
    Route::get('/status', [PeminjamController::class, 'peminjamanStatus'])->name('peminjam.status');
    Route::get('/api/status', function () {
        return \App\Models\Peminjaman::with('details.alat')
            ->whereIn('status', [
                'pengajuan',
                'menunggu_persetujuan',
                'dipinjam',
                'pengajuan_kembali',
                'menunggu_verifikasi',
            ])
            ->get();
    });
    Route::post('/peminjam/pengajuan/{id}', [PeminjamController::class, 'pengajuanPengembalian'])
        ->name('peminjam.pengembalian');

    Route::post('/cart/add/{alat}', [PeminjamController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [PeminjamController::class, 'cart'])->name('cart.index');
    Route::post('/cart/remove/{alat}', [PeminjamController::class, 'removeCart'])->name('cart.remove');
    Route::post('/cart/checkout', [PeminjamController::class, 'checkout'])->name('cart.checkout');
});




require __DIR__ . '/auth.php';
