@extends('layouts.app')
@section('title', 'Kelola Tanaman')

@section('content')
<div class="container mt-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0">Data Tanaman Kebun</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('tanaman.pdf') }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
            <a href="{{ route('tanaman.create') }}" class="btn btn-daun"><i class="bi bi-plus-lg"></i> Tambah tanaman</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="kartu p-3 table-responsive">
        <table id="tabel" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>ID</th><th>Gambar</th><th>Nama Tanaman</th><th>Jenis</th>
                    <th>Umur</th><th>Lokasi Penanaman</th><th>Jenis Perawatan</th><th class="text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tanaman as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td>
                            @if ($t->gambar)
                                <img class="thumb" src="{{ asset('storage/'.$t->gambar) }}" alt="{{ $t->nama_tanaman }}">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $t->nama_tanaman }}</td>
                        <td>{{ $t->jenis }}</td>
                        <td>{{ $t->umur }} bulan</td>
                        <td>{{ $t->lokasi_penanaman }}</td>
                        <td>{{ $t->jenis_perawatan }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('tanaman.edit', $t) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('tanaman.destroy', $t) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data {{ $t->nama_tanaman }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#tabel').DataTable({
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
        columnDefs: [{ orderable: false, targets: [1, 7] }]
    });
</script>
@endpush
