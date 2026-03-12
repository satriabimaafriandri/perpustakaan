@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="border-bottom pb-3 mb-4">
        <h4 class="mb-0 text-dark fw-bold">Koleksi Pribadi Saya</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-dark text-white bg-secondary border-0">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($koleksi as $item)
        <div class="col-md-4 mb-4">
            <div class="card border-secondary h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark">{{ $item->buku->judul }}</h5>
                    <p class="card-text text-secondary mb-1">{{ $item->buku->penulis }}</p>
                    <p class="card-text text-muted small">{{ $item->buku->tahun_terbit }}</p>

                    <div class="d-flex justify-content-between mt-auto pt-3 border-top">
                        <a href="{{ route('buku.show', $item->buku_id) }}" class="btn btn-dark btn-sm px-3">
                            Lihat Buku
                        </a>

                        <form action="{{ route('koleksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Keluarkan buku ini dari koleksi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($koleksi->isEmpty())
    <div class="text-center py-5 rounded bg-light border border-secondary">
        <h5 class="text-dark fw-bold mb-2">Koleksi Anda masih kosong.</h5>
        <p class="text-secondary mb-0">Silakan cari buku dan tambahkan ke koleksi pribadi Anda.</p>
    </div>
    @endif
</div>
@endsection