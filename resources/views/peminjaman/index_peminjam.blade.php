@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-secondary">
            <div class="card-header bg-dark text-white">
                Form Peminjaman
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Pilih Buku</label>
                        <select name="buku_id" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($buku as $b)
                                <option value="{{ $b->id }}">{{ $b->judul }} ({{ $b->penulis }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Pinjam Buku</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-secondary">
            <div class="card-header bg-dark text-white">
                Riwayat Peminjaman Saya
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman as $p)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td>{{ $p->buku->judul }}</td>
                            <td>{{ $p->tanggal_peminjaman }}</td>
                            <td>{{ $p->tanggal_pengembalian }}</td>
                            <td>
                                @if($p->status_peminjaman == 'dipinjam')
                                    <span class="text-secondary fw-bold">Dipinjam</span>
                                @else
                                    <span class="text-dark fw-bold">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach

                        @if($peminjaman->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat peminjaman.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection