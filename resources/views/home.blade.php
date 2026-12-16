@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Isi kebun kami, tanaman demi tanaman.</h1>
        <p class="mt-3 fs-5">Daftar tanaman yang kami tanam, lengkap dengan jenis, umur, lokasi, dan cara perawatannya.</p>
    </div>
</section>

<div class="container mt-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <h2 class="mb-0">Tanaman di kebun ({{ $tanaman->count() }})</h2>
        <input type="search" id="cari" class="form-control" style="max-width: 280px" placeholder="Cari nama atau jenis tanaman">
    </div>

    <div class="row g-4" id="daftar">
        @forelse ($tanaman as $t)
    <div class="col-sm-6 col-lg-4 item" data-teks="{{ strtolower($t->nama_tanaman.' '.$t->jenis.' '.$t->lokasi_penanaman) }}">
        <div class="kartu kartu-klik" role="button" tabindex="0"
             data-bs-toggle="modal" data-bs-target="#detailModal"
             data-id="{{ $t->id }}"
             data-nama="{{ $t->nama_tanaman }}"
             data-jenis="{{ $t->jenis }}"
             data-umur="{{ $t->umur }} bulan"
             data-lokasi="{{ $t->lokasi_penanaman }}"
             data-rawat="{{ $t->jenis_perawatan }}"
             data-gambar="{{ $t->gambar ? asset('storage/'.$t->gambar) : '' }}">
            @if ($t->gambar)
                <img src="{{ asset('storage/'.$t->gambar) }}" alt="{{ $t->nama_tanaman }}">
            @else
                <div class="tanpa-gambar"><i class="bi bi-image"></i></div>
            @endif
            <div class="p-3">
                <h3 class="h5">{{ $t->nama_tanaman }}</h3>
                <dl class="meta mb-0">
                    <dt>Jenis</dt><dd>{{ $t->jenis }}</dd>
                    <dt>Umur</dt><dd>{{ $t->umur }} bulan</dd>
                    <dt>Lokasi penanaman</dt><dd>{{ $t->lokasi_penanaman }}</dd>
                    <dt>Perawatan</dt><dd>{{ $t->jenis_perawatan }}</dd>
                </dl>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">Belum ada data tanaman.</p>
@endforelse
    </div>
    <p id="kosong" class="text-muted d-none">Tidak ada tanaman yang cocok dengan pencarian.</p>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <img id="m-gambar" src="" alt="" class="w-100 d-none" style="height: 260px; object-fit: cover;">
            <div class="modal-header">
                <h2 class="modal-title h4" id="m-nama"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <dl class="meta mb-0">
                    <dt>ID Tanaman</dt><dd id="m-id"></dd>
                    <dt>Jenis</dt><dd id="m-jenis"></dd>
                    <dt>Umur</dt><dd id="m-umur"></dd>
                    <dt>Lokasi penanaman</dt><dd id="m-lokasi"></dd>
                    <dt>Jenis perawatan</dt><dd id="m-rawat"></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#cari').on('input', function () {
        const kata = $(this).val().toLowerCase().trim();
        let ada = 0;
        $('#daftar .item').each(function () {
            const cocok = $(this).data('teks').includes(kata);
            $(this).toggle(cocok);
            if (cocok) ada++;
        });
        $('#kosong').toggleClass('d-none', ada > 0);
    });

document.getElementById('detailModal').addEventListener('show.bs.modal', function (e) {
    const d = e.relatedTarget.dataset;
    $('#m-nama').text(d.nama);
    $('#m-id').text(d.id);
    $('#m-jenis').text(d.jenis);
    $('#m-umur').text(d.umur);
    $('#m-lokasi').text(d.lokasi);
    $('#m-rawat').text(d.rawat);
    $('#m-gambar').attr({ src: d.gambar, alt: d.nama }).toggleClass('d-none', !d.gambar);
});

$('.kartu-klik').on('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); this.click(); }
});
</script>
@endpush
