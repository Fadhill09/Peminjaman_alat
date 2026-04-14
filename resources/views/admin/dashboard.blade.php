@extends('admin.layout.app')

@section('title', 'Admin - Dashboard')

@section('content')
    <main id="main" class="main">

        <div class="pagetitle mb-4">
            <h1 class="fw-bold mb-0">Dashboard</h1>
        </div>

        <section class="section dashboard">
            <div class="row g-4">

                {{-- Summary Cards --}}
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total Alat</small>
                                <h3 class="fw-bold mb-0">{{ $totalAlat }}</h3>
                            </div>
                            <div class="icon bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                                <i class="bi bi-box fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Kategori</small>
                                <h3 class="fw-bold mb-0">{{ $totalKategori }}</h3>
                            </div>
                            <div class="icon bg-success bg-opacity-10 text-success rounded-circle p-3">
                                <i class="bi bi-tags fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Total User</small>
                                <h3 class="fw-bold mb-0" data-bs-toggle="tooltip" data-bs-html="true"
                                    title="
                                    Admin: {{ $totalAdmin }} <br>
                                    Petugas: {{ $totalPetugas }} <br>       
                                    User Biasa: {{ $totalUserBiasa }}
                                    ">
                                    {{ $totalUser }}</h3>
                            </div>

                            <div
                                class="icon
                                    bg-info bg-opacity-10 text-info rounded-circle p-3">
                                <i class="bi bi-people fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filter Card --}}
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body mb-5">
                            <form method="GET" class="row align-items-end g-3">

                                <div class="col-md-4">
                                    <label class="form-label text-muted small">
                                        Tanggal Mulai
                                    </label>
                                    <input type="date" name="start_date" value="{{ $start }}"
                                        class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label text-muted small">
                                        Tanggal Akhir
                                    </label>
                                    <input type="date" name="end_date" value="{{ $end }}" class="form-control">
                                </div>

                                <div class="col-md-2">
                                    <button class="btn btn-primary w-100">
                                        Terapkan
                                    </button>
                                </div>

                                {{-- 🔥 RESET --}}
                                {{-- @if (request('start_date') || request('end_date'))
                                    <div class="col-md-2">
                                        <a href="{{ url()->current() }}" class="btn btn-outline-secondary w-100">
                                            Reset
                                        </a>
                                    </div>
                                @endif --}}

                            </form>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-semibold mb-0">
                                    Statistik Peminjaman
                                </h5>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($start)->format('d M Y') }}
                                    —
                                    {{ \Carbon\Carbon::parse($end)->format('d M Y') }}
                                </small>
                            </div>

                            <canvas id="chartPeminjaman" height="90"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const ctx = document.getElementById('chartPeminjaman');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartData->pluck('tanggal')),
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: @json($chartData->pluck('total')),
                        backgroundColor: '#0d6efd',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

        });

        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(
                document.querySelectorAll('[data-bs-toggle="tooltip"]')
            );

            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

@endsection
