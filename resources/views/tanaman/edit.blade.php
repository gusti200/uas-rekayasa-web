@extends('layouts.app')
@section('title', 'Ubah Tanaman')

@section('content')
<div class="container mt-4" style="max-width: 760px;">
    <h1 class="h3 mb-3">Ubah tanaman</h1>
    <form action="{{ route('tanaman.update', $tanaman) }}" method="POST" enctype="multipart/form-data" class="kartu p-4">
        @csrf @method('PUT')
        @include('tanaman._form')
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-daun">Simpan perubahan</button>
            <a href="{{ route('tanaman.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
