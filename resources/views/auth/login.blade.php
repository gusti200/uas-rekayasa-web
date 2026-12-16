@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container" style="max-width: 420px; margin-top: 4rem;">
    <div class="kartu p-4">
        <h1 class="h3 mb-1">Masuk</h1>
        <p class="text-muted">Masuk untuk mengelola data tanaman.</p>
        <div class="alert alert-success py-2 small" role="alert">
            <strong>Akun demo</strong><br>
            Username: <code>admin</code><br>
            Password: <code>admin123</code>
        </div>

        <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror" autofocus>
                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-daun w-100">Masuk</button>
        </form>
    </div>
</div>
@endsection
