@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card border-secondary">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Detail Buku</span>
                <span class="badge bg-secondary text-white fs-6">Stok: {{ $buku->stok }}</span>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <h3 class="fw-bold">{{ $buku->judul }}</h3>
                <p class="mb-2">
                    <strong>Kategori:</strong>
                    @foreach($buku->kategori_relasi as $relasi)
                        <span class="badge bg-secondary">{{ $relasi->kategori->nama_kategori }}</span>
                    @endforeach
                </p>
                <p class="mb-2"><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                <p class="mb-2"><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                <p class="mb-4"><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>

                @if(auth()->user()->role == 'peminjam')
                <div class="mt-4 border-top pt-3">
                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                        <div class="mb-3">
                            <label class="fw-bold text-dark mb-1">Tentukan Tanggal Pengembalian:</label>
                            <input type="date" name="tanggal_pengembalian" class="form-control border-secondary" min="{{ date('Y-m-d') }}" required>
                            <small class="text-muted">*Denda Rp 2.000/hari jika terlambat mengembalikan.</small>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 fw-bold mb-2" {{ $buku->stok < 1 ? 'disabled' : '' }}>
                            {{ $buku->stok < 1 ? 'Maaf, Stok Habis' : 'Pinjam Buku Ini' }}
                        </button>
                    </form>

                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit" class="btn btn-outline-dark w-100 fw-bold">Tambahkan ke Koleksi Pribadi</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">

        @if(auth()->user()->role == 'peminjam')
        <div class="card border-secondary mb-4">
            <div class="card-header bg-light text-dark fw-bold border-bottom-0">Berikan Ulasan & Rating Anda</div>
            <div class="card-body pt-0">
                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                    <div class="mb-3">
                        <label class="text-dark">Ulasan Anda</label>
                        <textarea name="ulasan" class="form-control border-secondary" rows="3" placeholder="Tuliskan pendapat Anda tentang buku ini..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-dark">Rating (1 - 5)</label>
                        <select name="rating" class="form-select border-secondary" required>
                            <option value="5">5 - Sangat Bagus</option>
                            <option value="4">4 - Bagus</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Buruk</option>
                            <option value="1">1 - Sangat Buruk</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-dark">Kirim Ulasan</button>
                </form>
            </div>
        </div>
        @endif

        <div class="card border-secondary">
            <div class="card-header bg-light text-dark fw-bold border-bottom-0">Ulasan Pembaca Lainnya</div>
            <div class="card-body pt-0">
                @foreach($buku->ulasan as $u)
                <div class="border-bottom border-secondary mb-3 pb-2">
                    <h6 class="fw-bold mb-1 text-dark">
                        {{ $u->user->nama_lengkap }}
                        <span class="badge bg-dark ms-2">Rating: {{ $u->rating }}/5</span>
                    </h6>
                    <p class="mb-0 text-secondary">{{ $u->ulasan }}</p>
                    <small class="text-muted" style="font-size: 0.8rem;">Dikirim pada: {{ $u->created_at->format('d M Y, H:i') }}</small>
                </div>
                @endforeach

                @if($buku->ulasan->isEmpty())
                <p class="text-center text-muted my-3">Belum ada ulasan untuk buku ini. Jadilah yang pertama memberikan ulasan!</p>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection