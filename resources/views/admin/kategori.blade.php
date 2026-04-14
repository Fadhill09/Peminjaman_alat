@extends('admin.layout.app')

@section('title', 'Admin - Kategori')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle mb-4">
            <h1 class="fw-bold">Kategori</h1>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">
                        <i class="bi bi-tag fs-5 text-primary"></i>
                        Data Kategori</span>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#modalTambahKategori">
                    + Tambah Kategori
                </button>
            </div>



            <div class="card-body mt-2">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 ">

                    <form method="GET" action="{{ route('kategori.index') }}" class="position-relative"
                        style="max-width: 360px; width:100%;">

                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control ps-5 pe-5 shadow-sm rounded-pill" placeholder="Cari kategori..." required>

                        <button
                            class="btn btn-primary btn-sm rounded-pill
                           position-absolute top-50 end-0 translate-middle-y me-1 px-3">
                            Cari
                        </button>

                    </form>

                    @if (request('search'))
                        <a href="{{ route('kategori.index') }}" class="btn btn-light btn-sm rounded-pill">
                            Reset
                        </a>
                    @endif

                </div>




                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Keterangan</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategoris as $kategori)
                                <tr class="text-center">
                                    <td>{{ $kategori->nama_kategori }}</td>
                                    <td class="text-center">
                                        @if ($kategori->keterangan)
                                            {{ $kategori->keterangan }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-2">

                                            <Button type="button"
                                                class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditKategori{{ $kategori->id_kategori }}">
                                                <i class="bi bi-pencil"></i>
                                                <span class="d-none d-md-inline">Edit</span>
                                            </Button>

                                            <form action="{{ route('kategori.destroy', $kategori) }}" method="POST"
                                                class="m-0 p-0" onsubmit="return confirm('Yakin mau hapus kategori ini?')">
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
                            @endforeach

                            @if ($kategoris->count() == 0)
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Data kategori masih kosong
                                    </td>
                                </tr>
                            @endif
                        </tbody>

                    </table>
                    <div class="d-flex justify-content-center justify-content-md-end mt-3">
                        {{ $kategoris->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <form method="POST" action="{{ route('kategori.store') }}">
                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Kategori</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        @foreach ($kategoris as $kategori)
            <div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">


                        <form method="POST" action="{{ route('kategori.update', ['kategori' => $kategori->id]) }}">
                            @csrf
                            @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Kategori</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}"
                                        class="form-control" required>
                                </div>




                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3">{{ $kategori->keterangan }}</textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Simpan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    </main>

@endsection
