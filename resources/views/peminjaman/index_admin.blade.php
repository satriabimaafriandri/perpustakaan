@extends('layouts.app')

@section('content')
<div class="card border-0" style="border: 1px solid #d1d5db;">
    <div class="card-header text-white" style="background-color: #4b5563;">
        <h5 class="mb-0">Daftar Peminjaman Aktif</h5>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-secondary border-0" style="background-color: #e5e7eb; color: #374151;">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-hover align-middle">
            <thead style="background-color: #374151; color: #ffffff;">
                <tr>
                    <th class="border-0">Peminjam</th>
                    <th class="border-0">Judul Buku</th>
                    <th class="border-0">Tgl Pinjam</th>
                    <th class="border-0">Tgl Kembali</th>
                    <th class="border-0">Status</th>
                    <th class="border-0">Denda</th>
                    <th class="border-0">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $p)
                <tr>
                    <td>{{ $p->user->nama_lengkap }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ $p->tanggal_peminjaman }}</td>
                    <td>{{ $p->tanggal_pengembalian }}</td>
                    <td>
                        @if($p->status_peminjaman == 'dipinjam')
                            <span class="badge bg-secondary">Dipinjam</span>
                        @else
                            <span class="badge" style="background-color: #9ca3af; color: white;">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="fw-bold text-secondary">Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                    <td>
                        @if($p->status_peminjaman == 'dipinjam')
                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                            @csrf @method('PUT')
                            <button type="submit" class="btn btn-outline-dark btn-sm">Tandai Kembali</button>
                        </form>
                        @else
                            <span class="text-muted">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection