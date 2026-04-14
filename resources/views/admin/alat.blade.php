@extends('admin.layout.app')

@section('title', 'Admin - Data Alat')

@section('content')

    <main id="main" class="main">

        <div class="pagetitle mb-4">
            <h1 class="fw-bold">Data Alat</h1>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-box fs-5 text-primary"></i>
                    <span class="fw-semibold fs-6">Daftar Alat</span>
                </div>

                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#modalTambahAlat">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Alat
                </button>
            </div>

            <div class="card-body mt-2">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <form method="GET" action="{{ route('alat.index') }}"
                        class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">

                        {{-- 🔍 SEARCH --}}
                        <div class="position-relative" style="max-width: 360px; width:100%;">
                            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control ps-5 pe-5 shadow-sm rounded-pill" placeholder="Cari alat...">

                            <button
                                class="btn btn-primary btn-sm rounded-pill
                       position-absolute top-50 end-0 translate-middle-y me-1 px-3">
                                Cari
                            </button>
                        </div>

                        {{-- 🧩 FILTER KANAN --}}
                        <div class="d-flex align-items-center gap-2">
                            <select name="kategori"  class="form-select shadow-sm rounded-pill" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>


                            @if (request('search') || request('kategori'))
                                <a href="{{ route('alat.index') }}" class="btn btn-light rounded-pill">
                                    Reset
                                </a>
                            @endif
                        </div>

                    </form>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr class="text-center">
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($alats as $a)
                                <tr>
                                    <td class="text-center">{{ $a->nama_alat }}</td>
                                    <td class="text-center">{{ $a->kategori?->nama_kategori ?? '-' }}</td>
                                    <td class="text-center">
                                        @if ($a->jumlah == 0)
                                            <span class="badge bg-danger">Habis</span>
                                        @else
                                            {{ $a->jumlah }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $badgeClass = match ($a->kondisi) {
                                                'baik' => 'bg-success',
                                                'kurang baik' => 'bg-warning text-dark',
                                                'rusak' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge rounded-pill px-3 {{ $badgeClass }}">
                                            {{ ucfirst($a->kondisi) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-2">

                                            <button type="button"
                                                class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal" data-bs-target="#modalEditAlat{{ $a->id }}">
                                                <i class="bi bi-pencil"></i>
                                                <span class="d-none d-md-inline">Edit</span>
                                            </button>

                                            <form action="{{ route('alat.destroy', $a->id) }}" method="POST"
                                                class="m-0 p-0" onsubmit="return confirm('Yakin hapus?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-md-inline">Hapus</span>
                                                </button>
                                            </form>

                                        </div>
                                    </td>


                                </tr>

                                <div class="modal fade" id="modalEditAlat{{ $a->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('alat.update', $a->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5>Edit Alat</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <label>Nama Alat</label>
                                                    <input type="text" name="nama_alat" class="form-control"
                                                        value="{{ $a->nama_alat }}" required>
                                                </div>

                                                <div class="modal-body">
                                                    <label>Kategori</label>
                                                    <select name="kategori_id" class="form-select" required>
                                                        @foreach ($kategoris as $k)
                                                            <option value="{{ $k->id }}"
                                                                {{ $a->kategori_id == $k->id ? 'selected' : '' }}>
                                                                {{ $k->nama_kategori }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="modal-body">
                                                    <label>Jumlah</label>
                                                    <input type="number" name="jumlah" class="form-control"
                                                        value="{{ $a->jumlah }}" required>
                                                </div>

                                                <div class="modal-body">
                                                    <label>Kondisi</label>
                                                    <select name="kondisi" class="form-select" required>
                                                        <option value="baik"
                                                            {{ $a->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                                                        <option value="kurang baik"
                                                            {{ $a->kondisi == 'kurang baik' ? 'selected' : '' }}>Kurang
                                                            Baik</option>
                                                        <option value="rusak"
                                                            {{ $a->kondisi == 'rusak' ? 'selected' : '' }}>Rusak
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Data kosong</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center justify-content-md-end mt-3">
                        {{ $alats->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahAlat" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('alat.store') }}" method="POST">
                            @csrf

                            <div class="modal-header">
                                <h5>Tambah Alat</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <label>Nama Alat</label>
                                <input type="text" name="nama_alat" class="form-control" required>
                            </div>

                            <div class="modal-body">
                                <label>Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="" disabled selected>Pilih</option>
                                    @foreach ($kategoris as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="modal-body">
                                <label>Jumlah</label>
                                <input type="number" name="jumlah" class="form-control" required>
                            </div>

                            <div class="modal-body">
                                <label>Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="baik">Baik</option>
                                    <option value="kurang baik">Kurang Baik</option>
                                    <option value="rusak">Rusak</option>
                                </select>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </main>

@endsection
