@extends('admin.layout.app')

@section('title', 'Admin - Log Aktifitas')

@section('content')

    <main id="main" class="main">

        <div class="pagetitle mb-3">
            <h1 class="fw-bold">Log Aktifitas</h1>
        </div>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold">
                        <i class="bi bi-activity fs-5 text-primary"></i>
                        Log Aktivitas
                    </span>
                </div>
            </div>

            <div class="card-body mt-2">

                <!-- TABLE -->
                <div class="table-responsive">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-auto">
                            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                        </div>

                        <div class="col-auto">
                            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                        </div>

                        <div class="col-auto">
                            <button class="btn btn-primary">Filter</button>
                            <a href="{{ route('admin.logAktifitas') }}" class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                    </form>
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Deskripsi</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $log)
                                <tr class="text-center">


                                    <td>
                                        {{ optional($log->user)->nama ?? '-' }}
                                    </td>
                                    @php
                                        $role = optional($log->user)->role;
                                    @endphp

                                    <td>
                                        <span
                                            class="badge rounded-pill px-3
                                             {{ $role === 'admin' ? 'bg-danger' : 'bg-info text-dark' }}">  
                                            {{ ucfirst($role ?? '-') }}
                                        </span>
                                    </td>

                                    <td class="text-start">
                                        {{ $log->deskripsi }}
                                    </td>


                                    <td>
                                        <small class="text-muted">
                                            {{ $log->created_at->diffForHumans() }}
                                            ({{ $log->created_at->translatedFormat('d F Y') }})
                                        </small>
                                    </td>

                                </tr>
                            @endforeach

                            @if ($logs->count() == 0)
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Belum ada aktivitas
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center justify-content-md-end mt-3">
                        {{ $logs->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
        </div>

    </main>

@endsection
