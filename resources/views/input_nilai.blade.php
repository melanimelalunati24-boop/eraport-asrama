<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai E-Raport — {{ $penempatan->santri->nama_lengkap }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-size: 0.9rem;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .section-header {
            background: #0f172a;
            color: #fff;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Input Nilai E-Raport Santri</h4>
            <div class="text-muted small">
                {{ $penempatan->santri->nama_lengkap }} ({{$penempatan->santri->nis ?? '-' }}) •
                Kelas {{ $penempatan->santri->kelas ?? '-' }} •
                Kamar {{ $penempatan->kamar->nama_kamar ?? '-' }} •
                TA {{ $penempatan->tahunAjaran->tahun ?? '-' }} ({{ $penempatan->tahunAjaran->semester ?? '-' }})
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
            <a href="{{ route('raport.pdf', $penempatan->id) }}" target="_blank" class="btn btn-outline-danger">Preview PDF</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as$error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('nilai.update', $penempatan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="section-header">Identitas Penempatan &amp; Tanggal Raport</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Peran Santri di Kamar</label>
                        <input type="text"
                               name="peran_santri"
                               class="form-control"
                               value="{{ old('peran_santri', $penempatan->peran_santri) }}"
                               placeholder="Contoh: Ketua Kamar / Koordinator Ibadah">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Raport</label>
                        <input type="date"
                               name="tanggal_raport"
                               class="form-control"
                               value="{{ old('tanggal_raport', optional($penempatan->tahunAjaran)->tanggal_raport) }}">
                    </div>
                </div>
            </div>
        </div>

        @foreach ($kategoris as $kategori)
            <div class="card
