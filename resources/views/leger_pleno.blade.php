<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leger Sidang Pleno - {{ $kamar->nama_kamar }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-size: 0.875rem;
        }
        .table-wrap {
            max-height: 75vh;
            overflow: auto;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
        }
        table {
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 0;
            min-width: 900px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 0.45rem 0.6rem;
            vertical-align: middle;
            white-space: nowrap;
        }
        thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            background: #1e293b;
            color: #fff;
        }
        .sticky-no {
            position: sticky;
            left: 0;
            z-index: 2;
            background: #fff;
            min-width: 48px;
        }
        .sticky-aspek {
            position: sticky;
            left: 48px;
            z-index: 2;
            background: #fff;
            min-width: 260px;
        }
        thead .sticky-no,
        thead .sticky-aspek {
            z-index: 4;
            background: #0f172a;
        }
        .kat-row td {
            background: #e2e8f0;
            font-weight: 700;
            color: #0f172a;
        }
        .kat-row .sticky-no,
        .kat-row .sticky-aspek {
            background: #cbd5e1;
        }
        @media print {
            .no-print { display: none !important; }
            .table-wrap { max-height: none; overflow: visible; border: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
<div class="container-fluid py-3 px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
        <div>
            <h4 class="mb-0 fw-bold">Leger Sidang Pleno — {{ $kamar->nama_kamar }}</h4>
            <div class="text-muted small">
                Jenjang: {{ $kamar->jenjang }} | Wali Asrama: {{ $kamar->waliAsrama->name ?? '-' }} |
                TA: {{ $ta->tahun ?? '-' }} ({{ $ta->semester ?? '-' }})
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            <a href="{{ route('kamar.pleno.excel', $kamar->id) }}" class="btn btn-success btn-sm">Export Excel</a>
            <a href="{{ route('kamar.pleno.pdf', $kamar->id) }}" target="_blank" class="btn btn-danger btn-sm">Cetak PDF</a>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">Print</button>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th class="text-center sticky-no">No</th>
                    <th class="sticky-aspek">Aspek / Indikator Penilaian</th>
                    @foreach($kamar->penempatans as $p)
                        <th class="text-center">
                            <div>{{ $p->santri->nama_lengkap ?? '-' }}</div>
                            <small class="fw-normal text-light-emphasis">{{ $p->santri->kelas ?? '-' }}</small>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center sticky-no">-</td>
                    <td class="sticky-aspek fw-semibold">NIS / Peran Kamar</td>
                    @foreach($kamar->penempatans as $p)
                        <td class="text-center small">
                            <div>{{ $p->santri->nis ?? '-' }}</div>
                            <span class="text-muted">{{ $p->peran_santri ?? 'Anggota' }}</span>
                        </td>
                    @endforeach
                </tr>

                @php $noKat = 1; @endphp
                @foreach($kategoris as $kat)
                    <tr class="kat-row">
                        <td class="text-center sticky-no">{{ chr(64 + $noKat) }}</td>
                        <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">
                            {{ $kat->nama_kategori }}
                        </td>
                    </tr>
                    @php $noKat++; @endphp

                    @foreach($kat->indikators as $idx => $ind)
                        <tr>
                            <td class="text-center sticky-no">{{ $idx + 1 }}</td>
                            <td class="sticky-aspek">{{ $ind->nama_indikator }}</td>
                            @foreach($kamar->penempatans as $p)
                                @php
                                    $np = $p->nilaiPembinaans->firstWhere('indikator_penilaian_id', $ind->id);
                                    $nilai = $np->nilai ?? '-';
                                    $badgeClass = match ($nilai) {
                                        'A' => 'bg-success',
                                        'B' => 'bg-primary',
                                        'C' => 'bg-warning text-dark',
                                        'D' => 'bg-danger',
                                        default => 'bg-light text-muted border',
                                    };
                                @endphp
                                <td class="text-center">
                                    <span class="badge {{ $badgeClass }}">{{ $nilai }}</span>
                                    @if(!empty($np?->catatan_pleno))
                                        <div class="small text-muted mt-1">{{ $np->catatan_pleno }}</div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endforeach

                <!-- KETIDAKHADIRAN -->
                <tr class="kat-row">
                    <td class="text-center sticky-no">{{ chr(64 + $noKat) }}</td>
                    <td colspan="{{ $kamar->penempatans->count() + 1 }}" class="sticky-aspek">
                        Rekapitulasi Kehadiran &amp; Rekomendasi Pleno
                    </td>
                </tr>
                <tr>
                    <td class="text-center sticky-no">1</td>
                    <td class="sticky-aspek">Sakit / Izin / Tanpa Keterangan (S / I / A)</td>
                    @foreach($kamar->penempatans as $p)
                        @php $r = $p->rekapAsrama; @endphp
                        <td class="text-center small">
                            {{ $r->sakit ?? 0 }} / {{ $r->izin ?? 0 }} / {{ $r->tanpa_keterangan ?? 0 }}
                        </td>
                    @endforeach
                </tr>
                <tr>
                    <td class="text-center sticky-no">2</td>
                    <td class="sticky-aspek">Rekomendasi Pleno</td>
                    @foreach($kamar->penempatans as $p)
                        @php
                            $cD = $p->nilaiPembinaans->where('nilai', 'D')->count();
                            $tuntas = $cD === 0;
                        @endphp
                        <td class="text-center">
                            <div class="small text-muted mb-1">Indikator D: {{ $cD }}</div>
                            <span class="badge {{ $tuntas ? 'bg-success' : 'bg-danger' }}">
                                {{ $tuntas ? 'Tuntas / Layak Naik' : 'Perlu Pembinaan Khusus' }}
                            </span>
                        </td>
                    @endforeach
                </tr>
                <tr>
                    <td class="text-center sticky-no">3</td>
                    <td class="sticky-aspek">Catatan Wali Asrama</td>
                    @foreach($kamar->penempatans as $p)
                        <td class="small">{{ $p->rekapAsrama->catatan_wali_asrama ?? '-' }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
