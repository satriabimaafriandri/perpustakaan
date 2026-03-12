@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card bg-dark text-white border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="text-center mb-4 fw-bold">Registrasi Peminjam</h4>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-light">Username</label>
                        <input type="text" name="username" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Email</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Password</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light">Alamat</label>
                        <textarea name="alamat" class="form-control bg-dark text-white border-secondary" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-secondary w-100 py-2">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection