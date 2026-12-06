<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Sidang Pleno - Kamar {{ $kamar->nama_kamar }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 13px; }
        .table-pleno th, .table-pleno td { vertical-align: middle; white-space: nowrap; }
        .sticky-no { position: sticky; left: 0; background: #fff; z-index: 2; }
        .sticky-aspek { position: sticky; left: 45px; background: #fff; z-index: 2; min-width: 280px; white-space: normal !important; }
        thead .sticky-no, thead .sticky-aspek { background: #198754 !important; color: #fff; z-index: 3; }
        .kat-row td { background-color: #e9ecef !important; font-weight: bold; }
        .badge-A { background-color: #198754; color: #fff; }
        .badge-B { background-color: #0d6efd; color: #fff; }
        .badge-C { background-color: #ffc107; color: #000; }
        .badge-D { background-color: #dc3545; color: #fff; }
        .has-reason { cursor: pointer; border: 2px solid #212529; box-shadow: 0 0 0 1px #fff inset; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success px-4 mb-3 shadow-sm">
    <span class="navbar-brand mb-0 h6">REKAPITULASI SIDANG PLENO ASRAMA — PESANTREN MODERN KHALIFAH</span>
    <div class="d-flex gap-2">
        <a href="{{ route('kamar.pleno.pdf', $kamar->id) }}" target="_blank" class="btn btn-warning btn-sm fw-bold">🖨️ Cetak PDF Leger Pleno</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">← Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 fw-bold text-success">Kamar {{ $kamar->nama_kamar }} ({{ $kamar->jenjang }})</h5>
                <small class="text-muted">Wali Asrama: <b>{{ $kamar->waliAsrama->name ?? '-' }}</b> | Tahun Pelajaran: <b>{{ $ta->tahun }}</b> | Semester: <b>{{ $ta->semester }}</b></small>
            </div>
            <div class="small">
                <span class="badge badge-A">A: Selalu / Sangat Baik</span>
                <span class="badge badge-B">B: Sering / Baik</span>
                <span class="badge badge-C">C: Kadang / Cukup</span>
                <span class="badge badge-D">D: Tidak Pernah / Kurang</span>
                <span class="badge bg-dark ms-2">★ Klik lencana bertanda bintang untuk melihat alasan pleno</span>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="table-responsive" style="max-height: 72vh;">
            <table class="table table-bordered table-hover table-sm table-pleno mb-0">
                <thead class="table-success text-center">
                    <tr>
                        <th rowspan="2" class="sticky-no" style="width: 45px;">No</th>
                        <th rowspan="2" class="sticky-aspek">Aspek Penilaian & Rekapitulasi</th>
                        @foreach($kamar->penempatans as $p)
                            <th style="min-width: 145px;">
                                {{ $p->santri->nama_lengkap }}<br>
                                <small class="fw-normal">{{ $p->santri->kelas }} {{ $p->peran_santri ? '('.$p->peran_santri.')' : '' }}</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategoris as $kat)
                        <tr class="kat-row">
                            <td class="text-center sticky-no">{{ $kat->kode }}</td>
                            <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">{{ $kat->nama_kategori }}</td>
                        </tr>
                        @foreach($kat->indikators as $ind)
                            <tr>
                                <td class="text-center sticky-no">{{ $ind->urutan }}</td>
                                <td class="sticky-aspek">{{ $ind->nama_indikator }}</td>
                                @foreach($kamar->penempatans as $p)
                                    @php
                                        $itemNilai = $p->nilaiPembinaans->firstWhere('indikator_penilaian_id', $ind->id);
                                        $huruf = $itemNilai->nilai ?? '-';
                                        $alasan = $itemNilai->catatan_pleno ?? null;
                                    @endphp
                                    <td class="text-center">
                                        @if($huruf !== '-')
                                            @if($alasan)
                                                <span class="badge badge-{{ $huruf }} has-reason px-2"
                                                      title="Alasan Pleno: {{ $alasan }}"
                                                      onclick="tampilkanAlasan('{{ addslashes($p->santri->nama_lengkap) }}', '{{ addslashes($ind->nama_indikator) }}', '{{ $huruf }}', '{{ addslashes($alasan) }}')">
                                                    {{ $huruf }} ★
                                                </span>
                                            @else
                                                <span class="badge badge-{{ $huruf }} px-2">{{ $huruf }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach

                    <!-- IMTIHAN -->
                    <tr class="kat-row">
                        <td class="text-center sticky-no">F</td>
                        <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">Nilai Imtihan Keasramaan (KKM: 75)</td>
                    </tr>
                    @foreach($materis as $idx => $materi)
                        <tr>
                            <td class="text-center sticky-no">{{ $idx + 1 }}</td>
                            <td class="sticky-aspek">{{ $materi }}</td>
                            @foreach($kamar->penempatans as $p)
                                @php $skor = $p->nilaiImtihans->firstWhere('materi', $materi)->nilai ?? null; @endphp
                                <td class="text-center fw-bold {{ $skor !== null && $skor < 75 ? 'text-danger bg-danger-subtle' : '' }}">
                                    {{ $skor ?? '-' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    <!-- KETIDAKHADIRAN -->
                    <tr class="kat-row">
                        <td class="text-center sticky-no">G</td>
                        <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">Rekapitulasi Ketidakhadiran (Hari)</td>
                    </tr>
                    <tr>
                        <td class="text-center sticky-no">1</td>
                        <td class="sticky-aspek">Sakit / Izin / Tanpa Keterangan (S / I / A)</td>
                        @foreach($kamar->penempatans as $p)
                            @php $r = $p->rekapAsrama; @endphp
                            <td class="text-center">
                                <b>{{ $r->sakit ?? 0 }}</b> / <b>{{ $r->izin ?? 0 }}</b> / <b class="text-danger">{{ $r->tanpa_keterangan ?? 0 }}</b>
                            </td>
                        @endforeach
                    </tr>

                    <!-- KESIMPULAN OTOMATIS SIDANG PLENO -->
                    <tr class="kat-row">
                        <td class="text-center sticky-no">H</td>
                        <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">Kesimpulan & Predikat Otomatis Sidang Pleno</td>
                    </tr>
                    <tr>
                        <td class="text-center sticky-no">1</td>
                        <td class="sticky-aspek">Komposisi Nilai Pembinaan (A / B / C / D)</td>
                        @foreach($kamar->penempatans as $p)
                            @php
                                $cA = $p->nilaiPembinaans->where('nilai', 'A')->count();
                                $cB = $p->nilaiPembinaans->where('nilai', 'B')->count();
                                $cC = $p->nilaiPembinaans->where('nilai', 'C')->count();
                                $cD = $p->nilaiPembinaans->where('nilai', 'D')->count();
                            @endphp
                            <td class="text-center small">
                                <span class="text-success fw-bold">{{ $cA }}A</span> ·
                                <span class="text-primary fw-bold">{{ $cB }}B</span> ·
                                <span class="text-warning fw-bold">{{ $cC }}C</span> ·
                                <span class="text-danger fw-bold">{{ $cD }}D</span>
                            </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="text-center sticky-no">2</td>
                        <td class="sticky-aspek">Rata-rata Imtihan & Rekomendasi Pleno</td>
                        @foreach($kamar->penempatans as $p)
                            @php
                                $avgIm = $p->nilaiImtihans->count() > 0 ? round($p->nilaiImtihans->avg('nilai'), 1) : 0;
                                $cD = $p->nilaiPembinaans->where('nilai', 'D')->count();
                                $tuntas = $avgIm >= 75 && $cD === 0;
                            @endphp
                            <td class="text-center">
                                <div class="fw-bold">Rata-rata: {{ $avgIm }}</div>
                                <span class="badge {{ $tuntas ? 'bg-success' : 'bg-danger' }}">
                                    {{ $tuntas ? 'Tuntas / Layak Naik' : 'Perlu Pembinaan Khusus' }}
                                </span>
                            </td>
                        @endforeach
                    </tr>

                    <!-- CATATAN PLENO -->
                    <tr class="kat-row">
                        <td class="text-center sticky-no">I</td>
                        <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">Catatan Umum Wali Asrama</td>
                    </tr>
                    <tr>
                        <td class="text-center sticky-no">-</td>
                        <td class="sticky-aspek">Catatan Evaluasi</td>
                        @foreach($kamar->penempatans as $p)
                            <td style="white-space: normal; min-width: 170px; font-size: 11px;">
                                {{ $p->rekapAsrama->catatan_wali_asrama ?? '-' }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RINGKASAN DAFTAR JUSTIFIKASI / ALASAN NILAI KHUSUS SIDANG PLENO -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">
            📋 Lampiran Penjelasan & Bukti Penilaian Per Indikator (Khusus Sidang Pleno)
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($kamar->penempatans as $p)
                    @php
                        $catatanKhusus = $p->nilaiPembinaans->filter(fn($n) => !empty($n->catatan_pleno));
                    @endphp
                    <div class="col-md-6">
                        <div class="border rounded p-2 bg-white h-100">
                            <div class="fw-bold text-success border-bottom pb-1 mb-2">
                                {{ $p->santri->nama_lengkap }} ({{ $p->santri->kelas }})
                            </div>
                            @if($catatanKhusus->count() > 0)
                                <ul class="mb-0 ps-3 small">
                                    @foreach($catatanKhusus as $ck)
                                        <li class="mb-1">
                                            <span class="badge badge-{{ $ck->nilai }}">{{ $ck->nilai }}</span>
                                            <b>{{ $ck->indikator->nama_indikator ?? 'Indikator' }}:</b>
                                            {{ $ck->catatan_pleno }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <small class="text-muted fst-italic">Seluruh nilai mengikuti rubrik standar (tidak ada catatan pengecualian khusus).</small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- MODAL POPUP ALASAN NILAI -->
<div class="modal fade" id="modalAlasan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h6 class="modal-title fw-bold">Justifikasi Penilaian Sidang Pleno</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1 small text-muted">Nama Santri:</p>
                <h6 class="fw-bold" id="mSantri"></h6>
                <p class="mb-1 small text-muted mt-2">Indikator Penilaian:</p>
                <p class="fw-semibold mb-2" id="mIndikator"></p>
                <p class="mb-1 small text-muted">Nilai & Penjelasan Wali Asrama:</p>
                <div class="p-2 bg-light border rounded">
                    <span class="badge bg-dark me-1" id="mNilai"></span>
                    <span id="mAlasan"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function tampilkanAlasan(santri, indikator, nilai, alasan) {
    document.getElementById('mSantri').innerText = santri;
    document.getElementById('mIndikator').innerText = indikator;
    document.getElementById('mNilai').innerText = 'Nilai: ' + nilai;
    document.getElementById('mAlasan').innerText = alasan;
    new bootstrap.Modal(document.getElementById('modalAlasan')).show();
}
</script>
</body>
</html>