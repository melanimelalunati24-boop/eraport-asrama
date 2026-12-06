<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Jejak Perkembangan - {{ $santri->nama_lengkap }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f6f4;
            color: #1e293b;
        }
        .topbar {
            background: linear-gradient(90deg, #0f5132 0%, #198754 100%);
        }
        .card {
            border: 1px solid #e6ece8;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        }
        .card-header {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            border-bottom: 1px solid #eef2f0;
        }
        .btn {
            border-radius: 9px;
        }
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background-color: #f8faf9;
        }
        .table tbody tr:hover {
            background-color: #f7fbf9;
        }
        .badge {
            font-weight: 600;
            border-radius: 7px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark topbar px-4 py-3 mb-4 shadow-sm">
    <span class="navbar-brand mb-0 h6 fw-bold">REKAM JEJAK PERKEMBANGAN SANTRI ANTAR-SEMESTER</span>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light fw-semibold">← Kembali ke Dashboard</a>
</nav>

<div class="container pb-5">
    <!-- PROFIL SANTRI -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <small class="text-muted">Nama Lengkap Santri</small>
                <h4 class="mb-1 fw-bold text-success">{{ $santri->nama_lengkap }}</h4>
                <span class="text-muted small">NIS: <b>{{ $santri->nis }}</b> • Kelas Saat Ini: <b>{{ $santri->kelas }}</b> ({{ $santri->jenjang }})</span>
            </div>
            <div class="text-end">
                <span class="badge bg-primary fs-6 px-3 py-2">Tercatat pada {{ $riwayat->count() }} Semester</span>
            </div>
        </div>
    </div>

    <!-- GRAFIK PERKEMBANGAN -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 fw-bold text-success">Tren Rata-Rata Nilai Imtihan Keasramaan</div>
                <div class="card-body p-4" style="height: 270px;">
                    <canvas id="chartImtihan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3 fw-bold text-primary">Tren Komposisi Sikap & Pembinaan (40 Indikator)</div>
                <div class="card-body p-4" style="height: 270px;">
                    <canvas id="chartSikap"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL ARSIP LINTAS SEMESTER -->
    <div class="card">
        <div class="card-header bg-dark text-white py-3 fw-bold">Arsip Raport Pembinaan Asrama per Semester</div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="text-center">
                    <tr>
                        <th>Tahun Pelajaran</th>
                        <th>Semester</th>
                        <th>Kamar & Wali Asrama</th>
                        <th>Komposisi Nilai (A / B / C / D)</th>
                        <th>Rata-rata Imtihan</th>
                        <th>Absensi (S/I/A)</th>
                        <th>Catatan Wali Asrama</th>
                        <th>Dokumen Arsip</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayat as $r)
                    @php
                        $cA = $r->nilaiPembinaans->where('nilai', 'A')->count();
                        $cB = $r->nilaiPembinaans->where('nilai', 'B')->count();
                        $cC = $r->nilaiPembinaans->where('nilai', 'C')->count();
                        $cD = $r->nilaiPembinaans->where('nilai', 'D')->count();
                        $avg = $r->nilaiImtihans->count() > 0 ? round($r->nilaiImtihans->avg('nilai'), 1) : '-';
                    @endphp
                    <tr>
                        <td class="text-center fw-bold">{{ $r->tahunAjaran->tahun ?? '-' }}</td>
                        <td class="text-center">{{ $r->tahunAjaran->semester ?? '-' }}</td>
                        <td>
                            <b>{{ $r->kamar->nama_kamar ?? '-' }}</b><br>
                            <small class="text-muted">{{ $r->kamar->waliAsrama->name ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success">{{ $cA }} A</span>
                            <span class="badge bg-primary">{{ $cB }} B</span>
                            <span class="badge bg-warning text-dark">{{ $cC }} C</span>
                            <span class="badge bg-danger">{{ $cD }} D</span>
                        </td>
                        <td class="text-center fw-bold fs-6">{{ $avg }}</td>
                        <td class="text-center small">
                            {{ $r->rekapAsrama->sakit ?? 0 }} / {{ $r->rekapAsrama->izin ?? 0 }} / {{ $r->rekapAsrama->tanpa_keterangan ?? 0 }}
                        </td>
                        <td class="small">{{ $r->rekapAsrama->catatan_wali_asrama ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('raport.pdf', $r->id) }}" target="_blank" class="btn btn-sm btn-danger">Cetak PDF Arsip</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const labels = {!! json_encode($labels) !!};

new Chart(document.getElementById('chartImtihan'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Rata-rata Nilai Imtihan',
            data: {!! json_encode($dataImtihan) !!},
            borderColor: '#198754',
            backgroundColor: 'rgba(25, 135, 84, 0.15)',
            tension: 0.3,
            fill: true,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { font: { family: "'Plus Jakarta Sans', sans-serif" } } } },
        scales: { y: { min: 0, max: 100 } }
    }
});

new Chart(document.getElementById('chartSikap'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            { label: 'Predikat A (Sangat Baik)', data: {!! json_encode($dataNilaiA) !!}, backgroundColor: '#198754', borderRadius: 6 },
            { label: 'Predikat B (Baik)', data: {!! json_encode($dataNilaiB) !!}, backgroundColor: '#0d6efd', borderRadius: 6 },
            { label: 'Predikat C & D (Perlu Perhatian)', data: {!! json_encode($dataNilaiCD) !!}, backgroundColor: '#dc3545', borderRadius: 6 }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { font: { family: "'Plus Jakarta Sans', sans-serif" } } } },
        scales: { y: { beginAtZero: true, max: 40 } }
    }
});
</script>
</body>
</html>