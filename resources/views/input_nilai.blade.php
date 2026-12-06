<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai E-Raport - {{ $penempatan->santri->nama_lengkap }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #d6e0da;
        }
        .form-control:focus, .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.14);
        }
        .btn {
            border-radius: 10px;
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
    </style>
</head>
<body>
<nav class="navbar navbar-dark topbar px-4 py-3 mb-4 shadow-sm">
    <span class="navbar-brand mb-0 h6 fw-bold">Form Input Penilaian E-Raport Asrama</span>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light fw-semibold">← Kembali ke Dashboard</a>
</nav>

<div class="container pb-5">
    <form method="POST" action="{{ route('nilai.update', $penempatan->id) }}">
        @csrf
        <!-- IDENTITAS SANTRI & TANGGAL RAPORT -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white py-3 fw-bold">Identitas Santri & Tanggal Raport</div>
            <div class="card-body p-4 row g-3 align-items-center">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nama Santri</small>
                    <h5 class="mb-0 fw-bold text-success">{{ $penempatan->santri->nama_lengkap }}</h5>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Kamar / Kelas / Jenjang</small>
                    <p class="mb-0 fw-semibold">{{ $penempatan->kamar->nama_kamar }} / {{ $penempatan->santri->kelas }} ({{ $penempatan->kamar->jenjang }})</p>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-success mb-1">Tanggal Raport (di atas TTD)</label>
                    <input type="text" name="tanggal_raport" class="form-control" value="{{ $penempatan->tahunAjaran->tanggal_raport ?? 'Sukabumi, 24 Juni 2026' }}" required>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-0 shadow-sm rounded-3 py-3 px-4 small mb-4">
            <b>Info Sidang Pleno:</b> Kolom <i>"Alasan / Bukti Penilaian (Khusus Sidang Pleno)"</i> bersifat opsional. Catatan tersebut <b>hanya tampil pada rapat sidang pleno</b> untuk menjelaskan alasan pemberian nilai dan <b>tidak ikut tercetak</b> di raport orang tua.
        </div>

        <!-- 5 ASPEK PEMBINAAN (40 INDIKATOR) -->
        @foreach($kategoris as $kat)
        <div class="card mb-4">
            <div class="card-header bg-success text-white py-3 fw-bold">
                {{ $kat->kode }}. {{ $kat->nama_kategori }}
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="35%">Aspek Penilaian</th>
                                <th width="26%" class="text-center">Nilai Pembinaan</th>
                                <th width="34%">Alasan / Bukti Penilaian (Khusus Sidang Pleno)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kat->indikators as $ind)
                            @php
                                $val = $nilaiMap[$ind->id] ?? 'A';
                                $alasan = $catatanPlenoMap[$ind->id] ?? '';
                            @endphp
                            <tr>
                                <td class="text-center fw-semibold">{{ $ind->urutan }}</td>
                                <td>{{ $ind->nama_indikator }}</td>
                                <td class="text-center">
                                    @foreach(['A', 'B', 'C', 'D'] as $huruf)
                                    <div class="form-check form-check-inline me-2">
                                        <input class="form-check-input" type="radio" name="nilai[{{ $ind->id }}]" value="{{ $huruf }}" {{ $val == $huruf ? 'checked' : '' }} required>
                                        <label class="form-check-label fw-bold">{{ $huruf }}</label>
                                    </div>
                                    @endforeach
                                </td>
                                <td>
                                    <input type="text" name="catatan_pleno[{{ $ind->id }}]" value="{{ $alasan }}" class="form-control form-control-sm" placeholder="Opsional: alasan nilai A/B/C/D untuk pleno...">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach

        <!-- NILAI IMTIHAN & KETIDAKHADIRAN -->
        <div class="row g-4 mb-4">
            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-header bg-dark text-white py-3 fw-bold">Nilai Imtihan Keasramaan (KKM: 75)</div>
                    <div class="card-body p-4">
                        @foreach($materis as $materi)
                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-7 col-form-label fw-medium">{{ $materi }}</label>
                            <div class="col-sm-5">
                                <input type="number" min="0" max="100" name="imtihan[{{ $materi }}]" class="form-control" value="{{ $imtihanMap[$materi] ?? 85 }}" required>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header bg-dark text-white py-3 fw-bold">Ketidakhadiran (Hari)</div>
                    <div class="card-body p-4">
                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-7 col-form-label fw-medium">1. Sakit</label>
                            <div class="col-sm-5"><input type="number" min="0" name="sakit" class="form-control" value="{{ $penempatan->rekapAsrama->sakit ?? 0 }}" required></div>
                        </div>
                        <div class="mb-3 row align-items-center">
                            <label class="col-sm-7 col-form-label fw-medium">2. Izin</label>
                            <div class="col-sm-5"><input type="number" min="0" name="izin" class="form-control" value="{{ $penempatan->rekapAsrama->izin ?? 0 }}" required></div>
                        </div>
                        <div class="mb-2 row align-items-center">
                            <label class="col-sm-7 col-form-label fw-medium">3. Tanpa Keterangan</label>
                            <div class="col-sm-5"><input type="number" min="0" name="tanpa_keterangan" class="form-control" value="{{ $penempatan->rekapAsrama->tanpa_keterangan ?? 0 }}" required></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PERAN KEASRAMAAN SANTRI -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white py-3 fw-bold">Peran Keasramaan Santri</div>
            <div class="card-body p-4">
                <label class="form-label small text-muted mb-2">Masukkan maksimal 3 peran santri di asrama (pisahkan dengan tanda koma jika lebih dari satu, misal: <i>Ketua Kamar, Koordinator Ibadah, Pengurus Kebersihan</i>)</label>
                <input type="text" name="peran_santri" class="form-control" value="{{ $penempatan->peran_santri }}" placeholder="Contoh: Ketua Kamar, Koordinator Ibadah">
            </div>
        </div>

        <!-- CATATAN WALI ASRAMA -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white py-3 fw-bold">Catatan Wali Asrama (Tercetak di Raport Orang Tua)</div>
            <div class="card-body p-4">
                <textarea name="catatan_wali_asrama" rows="3" class="form-control" placeholder="Tuliskan evaluasi perkembangan dan motivasi untuk santri...">{{ $penempatan->rekapAsrama->catatan_wali_asrama ?? '' }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold py-3 shadow">Simpan Seluruh Nilai E-Raport</button>
    </form>
</div>
</body>
</html>