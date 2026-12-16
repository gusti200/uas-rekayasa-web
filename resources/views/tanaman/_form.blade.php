<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="nama_tanaman">Nama tanaman</label>
        <input type="text" id="nama_tanaman" name="nama_tanaman" class="form-control @error('nama_tanaman') is-invalid @enderror"
               value="{{ old('nama_tanaman', $tanaman->nama_tanaman ?? '') }}">
        @error('nama_tanaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="jenis">Jenis</label>
        <input type="text" id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror"
               value="{{ old('jenis', $tanaman->jenis ?? '') }}" placeholder="Contoh: Sayuran buah">
        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="umur">Umur (bulan)</label>
        <input type="number" min="0" id="umur" name="umur" class="form-control @error('umur') is-invalid @enderror"
               value="{{ old('umur', $tanaman->umur ?? '') }}">
        @error('umur') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label" for="lokasi_penanaman">Lokasi penanaman</label>
        <input type="text" id="lokasi_penanaman" name="lokasi_penanaman" class="form-control @error('lokasi_penanaman') is-invalid @enderror"
               value="{{ old('lokasi_penanaman', $tanaman->lokasi_penanaman ?? '') }}">
        @error('lokasi_penanaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="jenis_perawatan">Jenis perawatan</label>
        <input type="text" id="jenis_perawatan" name="jenis_perawatan" class="form-control @error('jenis_perawatan') is-invalid @enderror"
               value="{{ old('jenis_perawatan', $tanaman->jenis_perawatan ?? '') }}" placeholder="Contoh: Penyiraman pagi dan sore">
        @error('jenis_perawatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="gambar">Gambar @isset($tanaman) <span class="text-muted">(kosongkan jika tidak diganti)</span> @endisset</label>
        <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @isset($tanaman)
            @if ($tanaman->gambar)
                <img src="{{ asset('storage/'.$tanaman->gambar) }}" alt="" class="mt-2 rounded" style="height: 90px">
            @endif
        @endisset
    </div>
</div>
