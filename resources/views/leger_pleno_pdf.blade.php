<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 8.5pt; }
        h3, p { margin: 2px 0; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #000; padding: 2px 4px; }
        th { background-color: #e9ecef; }
        .kat { background-color: #f4f4f4; font-weight: bold; }
        .center { text-align: center; }
        .box-pleno { border: 1px solid #000; padding: 6px; margin-top: 8px; font-size: 8pt; }
    </style>
</head>
<body>
    <h3>REKAPITULASI SIDANG PLENO PEMBINAAN ASRAMA — PESANTREN MODERN KHALIFAH</h3>
    <p>Kamar: <b>{{ $kamar->nama_kamar }} ({{ $kamar->jenjang }})</b> | Wali Asrama: <b>{{ $kamar->waliAsrama->name ?? '-' }}</b> | Tahun Pelajaran: <b>{{ $ta->tahun }} ({{ $ta->semester }})</b></p>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="25%">Aspek Penilaian & Rekapitulasi</th>
                @foreach($kamar->penempatans as $p)
                    <th>{{ $p->santri->nama_lengkap }}<br><small>({{ $p->santri->kelas }})</small></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($kategoris as $kat)
                <tr class="kat">
                    <td class="center">{{ $kat->kode }}</td>
                    <td colspan="{{ $kamar->penempatans->count() + 1 }}">{{ $kat->nama_kategori }}</td>
                </tr>
                @foreach($kat->indikators as $ind)
                    <tr>
                        <td class="center">{{ $ind->urutan }}</td>
                        <td>{{ $ind->nama_indikator }}</td>
                        @foreach($kamar->penempatans as $p)
                            @php
                                $itemNilai = $p->nilaiPembinaans->firstWhere('indikator_penilaian_id', $ind->id);
                                $huruf = $itemNilai->nilai ?? '-';
                                $adaAlasan = !empty($itemNilai->catatan_pleno);
                            @endphp
                            <td class="center"><b>{{ $huruf }}{{ $adaAlasan ? '*' : '' }}</b></td>
                        @endforeach
                    </tr>
                @endforeach
            @endforeach

            <tr class="kat">
                <td class="center">F</td>
                <td colspan="{{ $kamar->penempatans->count() + 1 }}">Nilai Imtihan Keasramaan (KKM: 75)</td>
            </tr>
            @foreach($materis as $idx => $materi)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $materi }}</td>
                    @foreach($kamar->penempatans as $p)
                        @php $skor = $p->nilaiImtihans->firstWhere('materi', $materi)->nilai ?? '-'; @endphp
                        <td class="center"><b>{{ $skor }}</b></td>
                    @endforeach
                </tr>
            @endforeach

            <tr class="kat">
                <td class="center">G</td>
                <td colspan="{{ $kamar->penempatans->count() + 1 }}">Kesimpulan & Rekomendasi Otomatis Sidang Pleno</td>
            </tr>
            <tr>
                <td class="center">1</td>
                <td>Komposisi Nilai (A / B / C / D)</td>
                @foreach($kamar->penempatans as $p)
                    @php
                        $cA = $p->nilaiPembinaans->where('nilai', 'A')->count();
                        $cB = $p->nilaiPembinaans->where('nilai', 'B')->count();
                        $cC = $p->nilaiPembinaans->where('nilai', 'C')->count();
                        $cD = $p->nilaiPembinaans->where('nilai', 'D')->count();
                    @endphp
                    <td class="center">{{ $cA }}A / {{ $cB }}B / {{ $cC }}C / {{ $cD }}D</td>
                @endforeach
            </tr>
            <tr>
                <td class="center">2</td>
                <td>Rata-rata Imtihan & Status</td>
                @foreach($kamar->penempatans as $p)
                    @php
                        $avgIm = $p->nilaiImtihans->count() > 0 ? round($p->nilaiImtihans->avg('nilai'), 1) : 0;
                        $cD = $p->nilaiPembinaans->where('nilai', 'D')->count();
                        $tuntas = $avgIm >= 75 && $cD === 0;
                    @endphp
                    <td class="center"><b>{{ $avgIm }}</b> ({{ $tuntas ? 'Tuntas' : 'Pembinaan Khusus' }})</td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <div class="box-pleno">
        <b>Lampiran Penjelasan / Justifikasi Penilaian Khusus Sidang Pleno (*):</b><br>
        @foreach($kamar->penempatans as $p)
            @php $catatanKhusus = $p->nilaiPembinaans->filter(fn($n) => !empty($n->catatan_pleno)); @endphp
            @if($catatanKhusus->count() > 0)
                <b>• {{ $p->santri->nama_lengkap }}:</b>
                @foreach($catatanKhusus as $ck)
                    [{{ $ck->indikator->nama_indikator ?? 'Indikator' }} = {{ $ck->nilai }}: <i>{{ $ck->catatan_pleno }}</i>];
                @endforeach
                <br>
            @endif
        @endforeach
    </div>
</body>
</html>