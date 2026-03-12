@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border border-secondary bg-light rounded-3">
            <div class="card-body py-4">
                <h4 class="fw-bold text-dark mb-1">Selamat Datang, {{ $user->nama_lengkap }}!</h4>
                <p class="mb-0 text-secondary">
                    Anda login sebagai: <span class="badge bg-dark fw-normal">{{ strtoupper($user->role) }}</span>
                </p>
            </div>
        </div>
    </div>

    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
    <div class="col-md-12">
        <div class="card border border-secondary rounded-3">
            <div class="card-header bg-dark text-white border-bottom-0 py-3">
                <h6 class="mb-0 fw-bold">Pantauan Ulasan Pengguna Terkini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Peminjam</th>
                                <th>Buku yang Diulas</th>
                                <th>Isi Ulasan</th>
                                <th>Rating</th>
                                <th class="pe-4">Waktu Ulasan</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @isset($ulasan)
                                @foreach($ulasan as $u)
                                <tr>
                                    <td class="ps-4 text-secondary">{{ $loop->iteration }}</td>
                                    <td class="fw-medium text-dark">{{ $u->user->nama_lengkap }}</td>
                                    <td class="text-secondary">{{ $u->buku->judul }}</td>
                                    <td class="text-secondary">{{ $u->ulasan }}</td>
                                    <td>
                                        <span class="badge bg-secondary fw-normal">
                                            ⭐ {{ $u->rating }} / 5
                                        </span>
                                    </td>
                                    <td class="text-secondary pe-4">{{ $u->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                                @endforeach

                                @if($ulasan->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">
                                        Belum ada ulasan dari pengguna saat ini.
                                    </td>
                                </tr>
                                @endif
                            @endisset
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection