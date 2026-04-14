@extends('admin.layout.app')

@section('title', 'Admin - Data User')

@section('content')

    <main id="main" class="main">

        <div class="pagetitle mb-4">
            <h1 class="fw-bold">Data User</h1>
        </div>

        <div class="card ">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">
                        <i class="bi bi-people fs-5 text-primary"></i>
                        Daftar User
                    </span>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#modalTambahUser">
                    <i class="bi bi-plus-lg"></i>
                    <span class="d-none d-md-inline">Tambah User</span>
                </button>
            </div>

            <div class="card-body mt-2">


                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <form method="GET" action="{{ route('users.index') }}"
                        class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-3">

                        {{-- 🔍 SEARCH --}}
                        <div class="position-relative" style="max-width: 360px; width:100%;">
                            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control ps-5 pe-5 shadow-sm rounded-pill" placeholder="Cari user...">

                            <button
                                class="btn btn-primary btn-sm rounded-pill
                       position-absolute top-50 end-0 translate-middle-y me-1 px-3">
                                Cari
                            </button>
                        </div>

                        {{-- 🧩 FILTER KANAN --}}
                        <div class="d-flex align-items-center gap-2">
                            <select name="role" class="form-select shadow-sm rounded-pill" onchange="this.form.submit()">

                                <option value="">Semua Role</option>

                                @foreach (['admin', 'petugas', 'peminjam'] as $r)
                                    <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>
                                        {{ ucfirst($r) }}
                                    </option>
                                @endforeach
                            </select>

                            @if (request('search') || request('role'))
                                <a href="{{ route('users.index') }}" class="btn btn-light rounded-pill">
                                    Reset
                                </a>
                            @endif
                        </div>

                    </form>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $u)
                                <tr class="text-center">
                                    <td class="fw-semibold">{{ $u->nama }}</td>
                                    <td>{{ $u->username }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-pill px-3
                                        {{ $u->role === 'admin' ? 'bg-danger' : 'bg-info text-dark' }}">
                                            {{ ucfirst($u->role) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-2">

                                            <button type="button"
                                                class="btn btn-warning btn-sm px-3 d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $u->id }}">
                                                <i class="bi bi-pencil"></i>
                                                <span class="d-none d-md-inline">Edit</span>
                                            </button>

                                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="m-0 p-0"
                                                onsubmit="return confirm('Yakin mau hapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-md-inline">Hapus</span>
                                                </button>
                                            </form>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Data user masih kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center justify-content-md-end mt-3">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>

                    <div class="d-flex justify-content-between align-items-center ">
                        <span class="badge bg-warning text-dark px-3">
                            Default Password: 1234567890
                        </span>

                        <span class="badge bg-info px-3">
                            Total User: {{ $users->count() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </main>

    @foreach ($users as $u)
        <div class="modal fade" id="modalEditUser{{ $u->id }}" tabindex="-1"
            aria-labelledby="modalEditUserLabel{{ $u->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditUserLabel{{ $u->id }}">Edit User —
                            {{ $u->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('users.update', $u) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nama{{ $u->id }}" class="form-label">Nama</label>
                                <input type="text" name="nama" id="nama{{ $u->id }}" class="form-control"
                                    placeholder="Nama" value="{{ $u->nama }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="username{{ $u->id }}" class="form-label">Username</label>
                                <input type="text" name="username" id="username{{ $u->id }}" class="form-control"
                                    placeholder="Username" value="{{ $u->username }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="password{{ $u->id }}" class="form-label">Password Baru
                                    (Opsional)
                                </label>
                                <input type="password" name="password" id="password{{ $u->id }}"
                                    class="form-control" placeholder="Biarkan kosong jika tidak ingin mengubah">
                            </div>
                            <div class="mb-3">
                                <label for="role{{ $u->id }}" class="form-label">Role</label>
                                <select name="role" id="role{{ $u->id }}" class="form-select" required>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="petugas" {{ $u->role === 'petugas' ? 'selected' : '' }}>Petugas
                                    </option>
                                    <option value="peminjam" {{ $u->role === 'peminjam' ? 'selected' : '' }}>Peminjam
                                    </option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahUserLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control"
                                placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="1234567890" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="peminjam">Peminjam</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
