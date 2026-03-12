@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom-0 d-flex justify-content-between align-items-center pt-4 pb-2 px-4">
        <h5 class="mb-0 text-dark fw-bold">Katalog Buku</h5>
        @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
        <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
            Tambah Buku Baru
        </button>
        @endif
    </div>
    <div class="card-body px-4">
        @if(session('success'))
            <div class="alert alert-secondary">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle text-secondary">
                <thead class="table-light text-muted">
                    <tr>
                        <th class="fw-medium">No</th>
                        <th class="fw-medium">Judul Buku</th>
                        <th class="fw-medium">Kategori</th>
                        <th class="fw-medium">Penulis</th>
                        <th class="fw-medium">Penerbit</th>
                        <th class="fw-medium">Tahun</th>
                        <th class="fw-medium">Stok</th>
                        <th class="fw-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @foreach($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('buku.show', $item->id) }}" class="text-decoration-none text-dark fw-bold">{{ $item->judul }}</a></td>
                        <td>
                            @foreach($item->kategori_relasi as $relasi)
                                <span class="badge bg-secondary fw-normal">{{ $relasi->kategori->nama_kategori }}</span>
                            @endforeach
                        </td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>
                            <span class="badge bg-{{ $item->stok > 0 ? 'dark' : 'secondary' }} fw-normal">
                                {{ $item->stok }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if(auth()->user()->role == 'peminjam')
                                <a href="{{ route('buku.show', $item->id) }}" class="btn btn-outline-dark btn-sm">Lihat & Pinjam</a>
                                @endif

                                @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editBukuModal{{ $item->id }}">Edit</button>
                                <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <div class="modal fade" id="editBukuModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header border-bottom-0">
                                    <h6 class="modal-title fw-bold">Edit Buku & Stok</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('buku.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body text-secondary">
                                        <div class="mb-3"><label class="form-label small">Judul Buku</label><input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required></div>
                                        <div class="mb-3">
                                            <label class="form-label small">Kategori Buku</label>
                                            <select name="kategori_id" class="form-select">
                                                <option value="">-- Kosongkan Jika Tidak Diubah --</option>
                                                @foreach($kategori as $kat) <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option> @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3"><label class="form-label small">Penulis</label><input type="text" name="penulis" class="form-control" value="{{ $item->penulis }}" required></div>
                                        <div class="mb-3"><label class="form-label small">Penerbit</label><input type="text" name="penerbit" class="form-control" value="{{ $item->penerbit }}" required></div>
                                        <div class="mb-3"><label class="form-label small">Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" value="{{ $item->tahun_terbit }}" required></div>
                                        <div class="mb-3"><label class="form-label small">Jumlah Stok</label><input type="number" name="stok" class="form-control" value="{{ $item->stok }}" required></div>
                                    </div>
                                    <div class="modal-footer border-top-0">
                                        <button type="submit" class="btn btn-dark w-100">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
<div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h6 class="modal-title fw-bold">Tambah Buku Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                <div class="modal-body text-secondary">
                    <div class="mb-3"><label class="form-label small">Judul Buku</label><input type="text" name="judul" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label small">Kategori Buku</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat) <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option> @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small">Penulis</label><input type="text" name="penulis" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small">Penerbit</label><input type="text" name="penerbit" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small">Tahun Terbit</label><input type="number" name="tahun_terbit" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small">Jumlah Stok</label><input type="number" name="stok" class="form-control" value="0" required></div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="submit" class="btn btn-dark w-100">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection