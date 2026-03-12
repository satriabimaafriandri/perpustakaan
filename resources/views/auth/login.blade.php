@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-light" style="background-color: #343a40;">
            <div class="card-body p-4">
                <h4 class="text-center mb-4 fw-bold">Login</h4>

                @if(session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="color: #adb5bd;">Username</label>
                        <input type="text" name="username" class="form-control bg-secondary text-light border-0" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="color: #adb5bd;">Password</label>
                        <input type="password" name="password" class="form-control bg-secondary text-light border-0" required>
                    </div>

                    <button type="submit" class="btn w-100 text-light fw-bold" style="background-color: #495057;">
                        Login
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <small style="color: #adb5bd;">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-light text-decoration-none fw-bold">Registrasi</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection