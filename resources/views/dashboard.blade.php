<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Raport Asrama - Pesantren Modern Khalifah</title>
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
        .stat-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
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
    <span class="navbar-brand mb-0 h1 d-flex align-items-center gap-2 fs-6 fs-md-5 fw-bold">
        @if(file_exists(public_path('images/logo_pesantren.png')))
            <img src="{{ asset('images/logo_pesantren.png') }}" alt="Logo" style="height: 36px;" class="bg-white rounded-circle p-1">
        @endif
        <span>E-Raport Asrama <span class="fw-normal opacity-75 d-none d-sm-inline">| Pesantren Modern Khalifah</span></span>
    </span>
    <div class="d-flex align-items-center text-white gap-2">
        <span class="me-1 small d-none d-md-inline">{{ $user->name }}</span>
        <span class="badge bg-warning text-dark">{{ $user->role === 'admin' ? 'ADMIN' : 'MUSRIF / MUSRIFAH' }}</span>
        <button type="button" class="btn btn-sm btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPassword">🔑 Password</button>
        <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf
            <button class="btn btn-sm btn-outline-light">Logout</button>
        </form>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm">
            <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <!-- INFO RINGKAS -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Tahun Pelajaran & Semester Aktif</div>
                    <h4 class="mb-0 text-success fw-bold">{{ $ta->tahun ?? '-' }} <span class="fs-6 fw-semibold text-dark">({{ $ta->semester ?? '-' }})</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Total Kamar Terkelola</div>
                    <h4 class="mb-0 fw-bold text-dark">{{ $kamars->count() }} <span class="fs-6 fw-normal text-muted">Kamar Asrama</span></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4">
                    <div class="text-muted small fw-medium mb-1">Total Santri Aktif</div>
                    <h4 class="mb-0 fw-bold text-dark">{{ $totalSantri }} <span class="fs-6 fw-normal text-muted">Santri</span></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- EXECUTIVE ANALYTICS: GRAFIK & EARLY WARNING -->
    <div class="row mb-4 g-3">
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-header bg-white py-3 fw-bold text-success">Statistik Distribusi Nilai Pembinaan</div>
                <div class="card-body d-flex justify-content-center align-items-center" style="max-height: 235px;">
                    <canvas id="chartNilai"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header bg-white py-3 fw-bold text-danger d-flex justify-content-between align-items-center">
                    <span>⚠️ Santri Perlu Pembinaan Khusus (Early Warning Pleno)</span>
                    <span class="badge bg-danger">{{ count($earlyWarnings) }} Santri</span>
                </div>
                <div class="card-body p-0" style="max-height: 235px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>Nama Santri</th>
                                <th>Kamar</th>
                                <th>Catatan Indikator / KKM</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($earlyWarnings as $ew)
                            <tr>
                                <td class="fw-semibold">{{ $ew['nama'] }}</td>
                                <td>{{ $ew['kamar'] }} ({{ $ew['jenjang'] }})</td>
                                <td class="text-danger fw-medium">{{ $ew['keterangan'] }}</td>
                                <td><a href="{{ route('nilai.edit', $ew['penempatan_id']) }}" class="btn btn-xs btn-outline-primary py-0 px-2">Tinjau</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-success py-4">Seluruh santri telah mencapai KKM & tidak memiliki nilai D.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL TAMBAH SANTRI (SATUAN & IMPORT CSV - BISA DIAKSES ADMIN & MUSRIF/MUSRIFAH) -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white py-3 fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>+ Tambah Data Santri ke Kamar</span>
            <a href="{{ route('santri.template.csv') }}" class="btn btn-sm btn-light fw-bold text-success">📥 Download Template CSV</a>
        </div>
        <div class="card-body p-4">
            <ul class="nav nav-pills mb-3 small gap-2" role="tablist">
                <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabInputSatuan">Input Santri Satuan</button></li>
                <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabImportCsv">Import Massal via File CSV / Excel</button></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabInputSatuan">
                    <form method="POST" action="{{ route('santri.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-2"><input type="text" name="nis" class="form-control" placeholder="NIS" required></div>
                        <div class="col-md-3"><input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap Santri" required></div>
                        <div class="col-md-2"><input type="text" name="kelas" class="form-control" placeholder="Kelas (mis. 7A / 10)" required></div>
                        <div class="col-md-2">
                            <select name="kamar_id" class="form-select" required>
                                @if($kamars->count() > 1)
                                    <option value="">-- Pilih Kamar --</option>
                                @endif
                                @foreach($kamars as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kamar }} ({{ $k->jenjang }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2"><input type="text" name="peran_santri" class="form-control" placeholder="Peran (Opsional)"></div>
                        <div class="col-md-1"><button class="btn btn-success w-100 fw-bold">Simpan</button></div>
                    </form>
                </div>

                <div class="tab-pane fade" id="tabImportCsv">
                    <form method="POST" action="{{ route('santri.import.csv') }}" enctype="multipart/form-data" class="row g-2 align-items-center">
                        @csrf
                        <div class="col-md-4">
                            <select name="kamar_id" class="form-select" required>
                                @if($kamars->count() > 1)
                                    <option value="">-- Pilih Kamar Tujuan Import --</option>
                                @endif
                                @foreach($kamars as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kamar }} ({{ $k->jenjang }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="file" name="file_csv" accept=".csv,.txt" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100 fw-bold">📤 Upload & Import CSV</button>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">Format kolom CSV: <code>nis, nama_lengkap, kelas, peran_santri</code> (Simpan file Excel Anda sebagai <b>CSV (Comma delimited)</b>).</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL MANAJEMEN KHUSUS ADMIN -->
    @if($user->role === 'admin')
    <div class="card mb-4">
        <div class="card-header bg-dark text-white py-3 fw-bold">Panel Manajemen Pengasuhan (Khusus Admin Pesantren)</div>
        <div class="card-body p-4">
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabKamar">Kelola Kamar Asrama</button></li>
                <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabWali">Kelola Akun Musrif / Musrifah</button></li>
                <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabTA">Pengaturan Semester & Tanggal</button></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabKamar">
                    <form method="POST" action="{{ route('kamar.store') }}" class="row g-2 mb-3 pb-3 border-bottom">
                        @csrf
                        <div class="col-md-4"><input type="text" name="nama_kamar" class="form-control" placeholder="Nama Kamar (mis. Khadijah / Umar)" required></div>
                        <div class="col-md-3">
                            <select name="jenjang" class="form-select" required>
                                <option value="SMP">Jenjang SMP</option>
                                <option value="SMA">Jenjang SMA</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="wali_asrama_id" class="form-select" required>
                                <option value="">-- Pilih Musrif/Musrifah --</option>
                                @foreach($walis as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2"><button class="btn btn-primary w-100 fw-bold">+ Tambah Kamar</button></div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Nama Kamar</th>
                                    <th width="12%" class="text-center">Jenjang</th>
                                    <th>Musrif / Musrifah</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kamars as $idxKamar => $k)
                                <tr>
                                    <td class="text-center">{{ $idxKamar + 1 }}</td>
                                    <td class="fw-semibold">{{ $k->nama_kamar }}</td>
                                    <td class="text-center"><span class="badge bg-info text-dark">{{ $k->jenjang }}</span></td>
                                    <td>{{ $k->waliAsrama->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-warning py-0 px-2"
                                            onclick="bukaEditKamar({{ $k->id }}, '{{ addslashes($k->nama_kamar) }}', '{{ $k->jenjang }}', {{ $k->wali_asrama_id ?? 'null' }})">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('kamar.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Hapus kamar {{ addslashes($k->nama_kamar) }}?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-outline-danger py-0 px-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center text-muted py-2">Belum ada kamar terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabWali">
                    <form method="POST" action="{{ route('wali.store') }}" class="row g-2 mb-3 pb-3 border-bottom">
                        @csrf
                        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Nama Lengkap Ustadz/Ustadzah" required></div>
                        <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Email Login" required></div>
                        <div class="col-md-3"><input type="text" name="password" class="form-control" placeholder="Password (Default: 12345678)"></div>
                        <div class="col-md-2"><button class="btn btn-success w-100 fw-bold">+ Buat Akun</button></div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Nama Musrif / Musrifah</th>
                                    <th>Email Login</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($walis as $idxWali => $w)
                                <tr>
                                    <td class="text-center">{{ $idxWali + 1 }}</td>
                                    <td class="fw-semibold">{{ $w->name }}</td>
                                    <td>{{ $w->email }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-warning py-0 px-2"
                                            onclick="bukaEditWali({{ $w->id }}, '{{ addslashes($w->name) }}', '{{ addslashes($w->email) }}')">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('wali.destroy', $w->id) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ addslashes($w->name) }} secara permanen?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-xs btn-outline-danger py-0 px-2">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-2">Belum ada akun Musrif / Musrifah terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabTA">
                    @if($ta)
                    <form method="POST" action="{{ route('ta.update', $ta->id) }}" class="row g-2 mb-3 pb-3 border-bottom align-items-end">
                        @csrf
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-success mb-1">Edit Tanggal Raport Semester Aktif ({{ $ta->tahun }})</label>
                            <input type="text" name="tanggal_raport" class="form-control" value="{{ $ta->tanggal_raport }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-success mb-1">Edit Nama Kepala Bidang Pengasuhan</label>
                            <input type="text" name="nama_kabid" class="form-control" value="{{ $ta->nama_kabid }}" required>
                        </div>
                        <div class="col-md-2"><button class="btn btn-success w-100">Simpan Perubahan</button></div>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('ta.store') }}" class="row g-2 mb-3">
                        @csrf
                        <div class="col-md-2"><input type="text" name="tahun" class="form-control" placeholder="2026-2027" required></div>
                        <div class="col-md-2"><input type="text" name="semester" class="form-control" placeholder="Ganjil / Genap" required></div>
                        <div class="col-md-3"><input type="text" name="tanggal_raport" class="form-control" placeholder="Sukabumi, 20 Desember 2026" required></div>
                        <div class="col-md-3"><input type="text" name="nama_kabid" class="form-control" value="Ustaz Syarif Hidayatullah, S.Pd" required></div>
                        <div class="col-md-2"><button class="btn btn-warning w-100 fw-semibold">Aktifkan Baru</button></div>
                    </form>

                    <div class="d-flex gap-2 flex-wrap mb-3 pb-3 border-bottom">
                        @foreach($allTa as $item)
                            <form method="POST" action="{{ route('ta.aktifkan', $item->id) }}">@csrf
                                <button class="btn btn-sm {{ $item->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                    {{ $item->tahun }} - {{ $item->semester }} {{ $item->is_active ? '(AKTIF)' : '' }}
                                </button>
                            </form>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('ta.salin.santri') }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-primary mb-1">Salin Daftar Santri ke Semester Aktif (Kenaikan Semester Tanpa Menghapus Arsip Lama)</label>
                            <select name="sumber_ta_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Semester Sumber Data Santri --</option>
                                @foreach($allTa as $item)
                                    @if(!$item->is_active)
                                        <option value="{{ $item->id }}">{{ $item->tahun }} - Semester {{ $item->semester }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><button class="btn btn-sm btn-primary w-100 fw-bold">Salin Santri ke Semester Aktif</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-sm {{ !$jenjangFilter ? 'btn-success fw-semibold' : 'btn-outline-success' }}">Semua Jenjang</a>
        <a href="{{ route('dashboard', ['jenjang' => 'SMP']) }}" class="btn btn-sm {{ $jenjangFilter == 'SMP' ? 'btn-success fw-semibold' : 'btn-outline-success' }}">Jenjang SMP</a>
        <a href="{{ route('dashboard', ['jenjang' => 'SMA']) }}" class="btn btn-sm {{ $jenjangFilter == 'SMA' ? 'btn-success fw-semibold' : 'btn-outline-success' }}">Jenjang SMA</a>
    </div>
    @endif

    <!-- DAFTAR KAMAR & SANTRI -->
    @foreach($kamars as $kamar)
    <div class="card mb-4">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-4 gap-2">
            <div>
                <h5 class="mb-1 text-success fw-bold">Kamar: {{ $kamar->nama_kamar }} <span class="badge bg-info text-dark ms-1">{{ $kamar->jenjang }}</span></h5>
                <small class="text-muted">Musrif/Musrifah: <b>{{ $kamar->waliAsrama->name ?? '-' }}</b> • {{ $kamar->penempatans->count() }} Santri</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('kamar.pleno', $kamar->id) }}" class="btn btn-primary btn-sm fw-semibold">
                    📊 Rekap Sidang Pleno
                </a>
                <a href="{{ route('kamar.pdf.massal', $kamar->id) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold">
                    🖨️ Cetak Semua Raport Kamar
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th width="11%">NIS</th>
                        <th>Nama Santri</th>
                        <th>Kelas</th>
                        <th>Peran Asrama</th>
                        <th>Progres Nilai</th>
                        <th width="36%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamar->penempatans as $index => $p)
                    @php $terisi = $p->nilaiPembinaans->count(); @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->santri->nis }}</td>
                        <td class="fw-semibold">{{ $p->santri->nama_lengkap }}</td>
                        <td>{{ $p->santri->kelas }}</td>
                        <td>{{ $p->peran_santri ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $terisi == 40 ? 'bg-success' : ($terisi > 0 ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                {{ $terisi }} / 40 Indikator
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('nilai.edit', $p->id) }}" class="btn btn-sm btn-primary">Input Nilai</a>
                                <a href="{{ route('santri.perkembangan', $p->santri_id) }}" class="btn btn-sm btn-info text-dark fw-semibold">📈 Riwayat</a>
                                <a href="{{ route('raport.pdf', $p->id) }}" target="_blank" class="btn btn-sm btn-danger">Cetak PDF</a>
                                <button type="button" class="btn btn-sm btn-warning"
                                    onclick="bukaEditSantri({{ $p->id }}, '{{ addslashes($p->santri->nis) }}', '{{ addslashes($p->santri->nama_lengkap) }}', '{{ addslashes($p->santri->kelas) }}', {{ $p->kamar_id }}, '{{ addslashes($p->peran_santri ?? '') }}')">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('santri.destroy', $p->id) }}" class="m-0" onsubmit="return confirm('Hapus santri dari kamar ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-secondary">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada santri di kamar ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

<!-- MODAL EDIT KAMAR ASRAMA -->
<div class="modal fade" id="modalEditKamar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formEditKamar" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header bg-warning py-2 rounded-top-4">
                <h6 class="modal-title fw-bold">Edit Kamar Asrama</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Kamar</label>
                    <input type="text" name="nama_kamar" id="editKamarNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenjang Pendidikan</label>
                    <select name="jenjang" id="editKamarJenjang" class="form-select" required>
                        <option value="SMP">Jenjang SMP</option>
                        <option value="SMA">Jenjang SMA</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Musrif / Musrifah Penanggung Jawab</label>
                    <select name="wali_asrama_id" id="editKamarWali" class="form-select" required>
                        @foreach($walis as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN MUSRIF / MUSRIFAH -->
<div class="modal fade" id="modalEditWali" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formEditWali" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header bg-warning py-2 rounded-top-4">
                <h6 class="modal-title fw-bold">Edit Akun Musrif / Musrifah</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap Ustadz / Ustadzah</label>
                    <input type="text" name="name" id="editWaliName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Login</label>
                    <input type="email" name="email" id="editWaliEmail" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span></label>
                    <input type="text" name="password" class="form-control" placeholder="Isi password baru jika ingin reset...">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Perubahan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT IDENTITAS SANTRI -->
<div class="modal fade" id="modalEditSantri" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formEditSantri" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header bg-warning py-2 rounded-top-4">
                <h6 class="modal-title fw-bold">Edit Identitas & Penempatan Santri</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">NIS</label>
                    <input type="text" name="nis" id="editNis" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kelas</label>
                    <input type="text" name="kelas" id="editKelas" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Nama Lengkap Santri</label>
                    <input type="text" name="nama_lengkap" id="editNama" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Kamar Asrama</label>
                    <select name="kamar_id" id="editKamar" class="form-select" required>
                        @foreach($kamars as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kamar }} ({{ $k->jenjang }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Peran Asrama</label>
                    <input type="text" name="peran_santri" id="editPeran" class="form-control">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL GANTI PASSWORD MANDIRI -->
<div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('profil.password') }}" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header bg-success text-white py-2 rounded-top-4">
                <h6 class="modal-title fw-bold">Ganti Password Akun ({{ $user->name }})</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password Baru (Minimal 6 karakter)</label>
                    <input type="password" name="password_baru" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Ulangi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan Password Baru</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function bukaEditKamar(id, nama, jenjang, waliId) {
    document.getElementById('formEditKamar').action = '/kamar/' + id + '/update';
    document.getElementById('editKamarNama').value = nama;
    document.getElementById('editKamarJenjang').value = jenjang;
    if (waliId) document.getElementById('editKamarWali').value = waliId;
    new bootstrap.Modal(document.getElementById('modalEditKamar')).show();
}

function bukaEditWali(id, name, email) {
    document.getElementById('formEditWali').action = '/wali-asrama/' + id + '/update';
    document.getElementById('editWaliName').value = name;
    document.getElementById('editWaliEmail').value = email;
    new bootstrap.Modal(document.getElementById('modalEditWali')).show();
}

function bukaEditSantri(id, nis, nama, kelas, kamarId, peran) {
    document.getElementById('formEditSantri').action = '/santri/' + id + '/update';
    document.getElementById('editNis').value = nis;
    document.getElementById('editNama').value = nama;
    document.getElementById('editKelas').value = kelas;
    document.getElementById('editKamar').value = kamarId;
    document.getElementById('editPeran').value = peran;
    new bootstrap.Modal(document.getElementById('modalEditSantri')).show();
}

const ctx = document.getElementById('chartNilai');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Nilai A (Sangat Baik/Selalu)', 'Nilai B (Baik/Sering)', 'Nilai C (Cukup/Kadang)', 'Nilai D (Kurang/Tidak Pernah)'],
        datasets: [{
            data: [{{ $distribusiNilai['A'] }}, {{ $distribusiNilai['B'] }}, {{ $distribusiNilai['C'] }}, {{ $distribusiNilai['D'] }}],
            backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#dc3545'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '58%',
        plugins: { legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" } } } }
    }
});
</script>
</body>
</html>