@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0 text-primary fw-bold">Laporan Peminjaman Buku</h4>
        <button onclick="window.print()" class="btn btn-secondary shadow-sm print-hidden">
            <i class="bi bi-printer"></i> Cetak Laporan (PDF)
        </button>
    </div>
    <div class="card-body">

        <div class="card bg-light border-0 mb-4 print-hidden">
            <div class="card-body">
                <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="{{ $tgl_awal }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="{{ $tgl_akhir }}">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            Filter Data
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center mb-4 d-none d-print-block">
            <h2 class="fw-bold">LAPORAN PEMINJAMAN PERPUSTAKAAN DIGITAL</h2>
            @if($tgl_awal && $tgl_akhir)
                <p>Periode: {{ date('d/m/Y', strtotime($tgl_awal)) }} s/d {{ date('d/m/Y', strtotime($tgl_akhir)) }}</p>
            @else
                <p>Periode: Semua Waktu</p>
            @endif
            <hr>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th class="text-center">Tgl Peminjaman</th>
                        <th class="text-center">Tgl Pengembalian</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporan as $data)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $data->user->nama_lengkap }}</td>
                        <td>{{ $data->buku->judul }}</td>
                        <td class="text-center">{{ date('d/m/Y', strtotime($data->tanggal_peminjaman)) }}</td>
                        <td class="text-center">{{ date('d/m/Y', strtotime($data->tanggal_pengembalian)) }}</td>
                        <td class="text-center">
                            @if($data->status_peminjaman == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-danger">
                            Rp {{ number_format($data->denda, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach

                    @if($laporan->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Tidak ditemukan data peminjaman pada rentang tanggal tersebut.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="row mt-5 d-none d-print-block">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Dicetak pada: {{ date('d F Y') }}</p>
                <p>Petugas Perpustakaan,</p>
                <br><br><br>
                <p class="fw-bold">( _________________________ )</p>
            </div>
        </div>
    </div>
</div>

<style>
    /* CSS untuk mengatur tampilan saat dicetak */
    @media print {
        /* Sembunyikan Navbar, Tombol, dan Form Filter saat cetak */
        .navbar, .print-hidden, .btn, .card-header button {
            display: none !important;
        }

        /* Atur agar card tidak memiliki border dan bayangan saat cetak */
        .card {
            border: none !important;
            box-shadow: none !important;
        }

        /* Atur margin halaman saat cetak */
        @page {
            margin: 2cm;
        }

        /* Pastikan tabel mengambil lebar penuh */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
    }
</style>
@endsection