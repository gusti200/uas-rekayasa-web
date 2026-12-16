<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Tanaman Kebun</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px; }
        .tgl { margin-bottom: 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #888; padding: 5px 6px; text-align: left; vertical-align: middle; }
        th { background: #2f4a36; color: #fff; }
        img { width: 48px; height: 48px; }
    </style>
</head>
<body>
    <h2>Laporan Data Tanaman Kebun</h2>
    <div class="tgl">Dicetak: {{ now()->format('d-m-Y H:i') }} &middot; Total: {{ $tanaman->count() }} data</div>
    <table>
        <thead>
            <tr><th>ID</th><th>Gambar</th><th>Nama Tanaman</th><th>Jenis</th><th>Umur</th><th>Lokasi Penanaman</th><th>Jenis Perawatan</th></tr>
        </thead>
        <tbody>
            @foreach ($tanaman as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>
                    @if ($t->gambar_data)
                        <img src="data:{{ $t->gambar_mime }};base64,{{ $t->gambar_data }}">
                    @elseif ($t->gambar && file_exists(public_path('storage/'.$t->gambar)))
                        <img src="{{ public_path('storage/'.$t->gambar) }}">
                    @else - @endif
                    </td>
                    <td>{{ $t->nama_tanaman }}</td>
                    <td>{{ $t->jenis }}</td>
                    <td>{{ $t->umur }} bulan</td>
                    <td>{{ $t->lokasi_penanaman }}</td>
                    <td>{{ $t->jenis_perawatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
