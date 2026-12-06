<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian E-Raport - Pesantren Modern Khalifah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
<div class="container" style="max-width: 540px;">
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white text-center py-3">
            <h5 class="mb-0 fw-bold">PESANTREN MODERN KHALIFAH</h5>
            <small>Sistem Verifikasi Keaslian E-Raport Asrama</small>
        </div>
        <div class="card-body p-4 text-center">
            <div class="alert alert-success fw-bold mb-4">
                ✔ DOKUMEN TERVERIFIKASI SAH & ASLI
            </div>
            <table class="table table-bordered text-start small">
                <tr><th width="40%">Nama Santri</th><td><b>{{ $penempatan->santri->nama_lengkap }}</b></td></tr>
                <tr><th>NIS</th><td>{{ $penempatan->santri->nis }}</td></tr>
                <tr><th>Unit / Kelas</th><td>{{ $penempatan->kamar->jenjang }} / Kelas {{ $penempatan->santri->kelas }}</td></tr>
                <tr><th>Nama Kamar</th><td>{{ $penempatan->kamar->nama_kamar }}</td></tr>
                <tr><th>Wali Asrama</th><td>{{ $penempatan->kamar->waliAsrama->name ?? '-' }}</td></tr>
                <tr><th>Tahun Pelajaran</th><td>{{ $penempatan->tahunAjaran->tahun }} ({{ $penempatan->tahunAjaran->semester }})</td></tr>
                <tr><th>Rata-rata Imtihan</th><td><b>{{ $penempatan->nilaiImtihans->count() > 0 ? round($penempatan->nilaiImtihans->avg('nilai'), 1) : '-' }}</b></td></tr>
            </table>
            <small class="text-muted d-block mt-3">
                Diterbitkan secara digital oleh Bidang Pengasuhan Santri<br>Pesantren Modern Khalifah, Kab. Sukabumi.
            </small>
        </div>
    </div>
</div>
</body>
</html>