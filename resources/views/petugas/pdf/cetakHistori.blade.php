<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .sub {
            font-size: 11px;
            color: #777;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            vertical-align: top;
        }

        .label {
            width: 35%;
            color: #666;
        }

        .value {
            font-weight: bold;
        }

        .section-title {
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 11px;
            border-radius: 4px;
            color: #fff;
        }

        .success { background: #28a745; }
        .danger { background: #dc3545; }
        .secondary { background: #6c757d; }

        ul {
            margin: 0;
            padding-left: 15px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT</h2>
        <div class="sub">
            Dicetak pada {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    <div class="card">

        {{-- DATA UTAMA --}}
        <div class="section-title">Informasi Peminjaman</div>
        <table>
            <tr>
                <td class="label">ID Peminjaman</td>
                <td class="value">{{ $item->id }}</td>
            </tr>
            <tr>
                <td class="label">Nama Peminjam</td>
                <td class="value">{{ $item->user->nama ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Peminjaman</td>
                <td class="value">{{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jadwal Pengembalian</td>
                <td class="value">{{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        {{-- ALAT --}}
        <div class="section-title">Detail Alat</div>
        <table>
            <tr>
                <td class="label">Daftar Alat</td>
                <td class="value">
                    <ul>
                        @foreach ($item->details as $detail)
                            <li>
                                {{ $detail->alat?->nama_alat }} (x{{ $detail->jumlah }})
                            </li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        </table>

        {{-- STATUS --}}
        <div class="section-title">Status & Denda</div>
        <table>
            <tr>
                <td class="label">Status</td>
                <td class="value">
                    @if ($item->status == 'selesai' && $item->hari_telat == 0)
                        <span class="badge success">Tepat Waktu</span>
                    @elseif ($item->status == 'selesai' && $item->hari_telat > 0)
                        <span class="badge danger">Terlambat</span>
                    @else
                        <span class="badge secondary">{{ ucfirst($item->status) }}</span>
                    @endif
                </td>
            </tr>

            <tr>
                <td class="label">Hari Telat</td>
                <td class="value">{{ $item->hari_telat }} hari</td>
            </tr>

            <tr>
                <td class="label">Denda</td>
                <td class="value">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
            </tr>
        </table>

    </div>

    {{-- FOOTER --}}
    <div class="footer">
        Sistem Peminjaman Alat
    </div>

</div>

</body>
</html>