<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 10pt; line-height: 1.25; }
        .page-break { page-break-after: always; }
        table.kop { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 8px; }
        table.kop h2, table.kop h3 { margin: 0; }
        table.kop p { margin: 2px 0 0; font-size: 9pt; }
        .judul { text-align: center; font-weight: bold; font-size: 11.5pt; margin: 6px 0; text-decoration: underline; }
        table.info { width: 100%; margin-bottom: 6px; }
        table.nilai { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.nilai th, table.nilai td { border: 1px solid #000; padding: 2.5px 5px; }
        table.nilai th { background-color: #e9ecef; }
        .sub-judul { font-weight: bold; margin: 5px 0 2px; }
        .kat { background-color: #f4f4f4; font-weight: bold; }
        .center { text-align: center; }
        .box-catatan { border: 1px solid #000; padding: 5px; min-height: 36px; margin-bottom: 6px; }
        table.ttd { width: 100%; margin-top: 8px; text-align: center; }
    </style>
</head>
<body>
@foreach($daftarRaport as $idxRaport => $item)
    @php
        $penempatan = $item['penempatan'];
        $nilaiMap = $item['nilaiMap'];
        $qrBase64 = $item['qrBase64'];
        $isSmp = strtoupper($penempatan->kamar->jenjang) === 'SMP';
        $logoUnit = $isSmp ? 'images/logo_smp.png' : 'images/logo_sma.png';
        $daftarPeran = $penempatan->peran_santri
            ? array_values(array_filter(array_map('trim', explode(',', $penempatan->peran_santri))))
            : [];
    @endphp

    <div class="{{ !$loop->last ? 'page-break' : '' }}">
        <table class="kop">
            <tr>
                <td width="15%" class="center">
                    @if(file_exists(public_path('images/logo_pesantren.png')))
                        <img src="{{ public_path('images/logo_pesantren.png') }}" style="width: 58px; height: auto;">
                    @endif
                </td>
                <td width="70%" class="center">
                    <h2>PESANTREN MODERN KHALIFAH</h2>
                    <h3>{{ strtoupper($penempatan->kamar->jenjang) }} KHALIFAH BOARDING SCHOOL</h3>
                    <p>Kp. Selakopi RT 001/011, Desa Cijengkol Kec. Caringin Kab. Sukabumi Jawa Barat</p>
                </td>
                <td width="15%" class="center">
                    @if(file_exists(public_path($logoUnit)))
                        <img src="{{ public_path($logoUnit) }}" style="width: 58px; height: auto;">
                    @endif
                </td>
            </tr>
        </table>

        <div class="judul">LAPORAN HASIL PEMBINAAN ASRAMA</div>

        <table class="info">
            <tr>
                <td width="18%">Nama Santri</td><td width="38%">: <b>{{ $penempatan->santri->nama_lengkap }}</b></td>
                <td width="18%">Semester</td><td width="26%">: {{ $penempatan->tahunAjaran->semester }}</td>
            </tr>
            <tr>
                <td>Nama Kamar</td><td>: {{ $penempatan->kamar->nama_kamar }}</td>
                <td>Tahun Pelajaran</td><td>: {{ $penempatan->tahunAjaran->tahun }}</td>
            </tr>
            <tr>
                <td>Kelas</td><td>: {{ $penempatan->santri->kelas }}</td>
                <td></td><td></td>
            </tr>
        </table>

        <table class="nilai">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th>Aspek Penilaian</th>
                    <th width="10%">Nilai</th>
                    <th width="22%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategoris as $kat)
                    <tr class="kat">
                        <td class="center">{{ $kat->kode }}</td>
                        <td colspan="3">{{ $kat->nama_kategori }}</td>
                    </tr>
                    @foreach($kat->indikators as $ind)
                        @php
                            $n = $nilaiMap[$ind->id] ?? '-';
                            $ket = '-';
                            if ($ind->tipe_keterangan == 'frekuensi') {
                                $ket = match($n) { 'A' => 'Selalu', 'B' => 'Sering', 'C' => 'Kadang-Kadang', 'D' => 'Tidak Pernah', default => '-' };
                            } else {
                                $ket = match($n) { 'A' => 'Sangat Baik', 'B' => 'Baik', 'C' => 'Cukup', 'D' => 'Kurang', default => '-' };
                            }
                        @endphp
                        <tr>
                            <td class="center">{{ $ind->urutan }}</td>
                            <td>{{ $ind->nama_indikator }}</td>
                            <td class="center"><b>{{ $n }}</b></td>
                            <td class="center">{{ $ket }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        <div class="sub-judul">Nilai Imtihan Keasramaan</div>
        <table class="nilai">
            <thead>
                <tr>
                    <th width="6%">No.</th>
                    <th>Materi</th>
                    <th width="12%">KKM</th>
                    <th width="12%">Nilai</th>
                    <th width="22%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penempatan->nilaiImtihans as $idx => $im)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $im->materi }}</td>
                    <td class="center">{{ $im->kkm }}</td>
                    <td class="center"><b>{{ $im->nilai }}</b></td>
                    <td class="center">{{ $im->nilai >= $im->kkm ? 'Tuntas' : 'Belum Tuntas' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sub-judul">Ketidakhadiran</div>
        <table class="nilai">
            <thead>
                <tr>
                    <th width="6%">No.</th>
                    <th>Alasan Ketidakhadiran</th>
                    <th width="34%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr><td class="center">1</td><td>Sakit</td><td class="center">{{ $penempatan->rekapAsrama->sakit ?? 0 }} hari</td></tr>
                <tr><td class="center">2</td><td>Izin</td><td class="center">{{ $penempatan->rekapAsrama->izin ?? 0 }} hari</td></tr>
                <tr><td class="center">3</td><td>Tanpa Keterangan</td><td class="center">{{ $penempatan->rekapAsrama->tanpa_keterangan ?? 0 }} hari</td></tr>
            </tbody>
        </table>

        <div class="sub-judul">Peran Keasramaan</div>
        <table class="nilai" style="width: 66%;">
            <thead>
                <tr><th width="9%">No.</th><th>Peran Santri</th></tr>
            </thead>
            <tbody>
                @for($i = 0; $i < 3; $i++)
                <tr><td class="center">{{ $i + 1 }}</td><td class="center">{{ $daftarPeran[$i] ?? '-' }}</td></tr>
                @endfor
            </tbody>
        </table>

        <div class="sub-judul">Catatan Wali Asrama :</div>
        <div class="box-catatan">{{ $penempatan->rekapAsrama->catatan_wali_asrama ?? '-' }}</div>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td width="55%" style="vertical-align: top;">
                    <div class="sub-judul">Keterangan :</div>
                    <table class="nilai" style="width: 90%;">
                        <thead>
                            <tr><th width="12%">No</th><th width="30%">Kriteria Nilai</th><th>Keterangan</th></tr>
                        </thead>
                        <tbody>
                            <tr><td class="center">1</td><td class="center">A</td><td>Sangat Baik / Selalu</td></tr>
                            <tr><td class="center">2</td><td class="center">B</td><td>Baik / Sering</td></tr>
                            <tr><td class="center">3</td><td class="center">C</td><td>Cukup / Kadang-Kadang</td></tr>
                            <tr><td class="center">4</td><td class="center">D</td><td>Kurang / Tidak Pernah</td></tr>
                        </tbody>
                    </table>
                </td>
                <td width="45%" style="vertical-align: middle; text-align: right;">
                    <div style="display: inline-block; text-align: center; border: 1px solid #999; padding: 4px;">
                        <img src="data:image/svg+xml;base64,{{ $qrBase64 }}" style="width: 58px; height: 58px;"><br>
                        <span style="font-size: 7pt;">Scan Verifikasi Dokumen</span>
                    </div>
                </td>
            </tr>
        </table>

        <table class="ttd">
            <tr>
                <td width="33%"><br>Mengetahui,<br>Orang Tua/Wali Santri<br><br><br><br>( .................................... )</td>
                <td width="34%"><br>Mengetahui,<br>Kepala Bidang Pengasuhan Santri<br><br><br><br><b>{{ $penempatan->tahunAjaran->nama_kabid }}</b></td>
                <td width="33%">{{ $penempatan->tahunAjaran->tanggal_raport }}<br><br>Wali Asrama<br><br><br><br><b>{{ $penempatan->kamar->waliAsrama->name ?? '-' }}</b></td>
            </tr>
        </table>
    </div>
@endforeach
</body>
</html>