<?php

namespace App\Http\Controllers;

use App\Models\{Kamar, KategoriPenilaian, NilaiPembinaan, PenempatanKamar, RekapAsrama, Santri, TahunAjaran, User};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class RaportController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('login');
    }

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_baru' => 'required|min:6|confirmed',
        ], [
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();
        $user->update(['password' => Hash::make($request->password_baru)]);

        return back()->with('success', 'Password akun Anda berhasil diperbarui.');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $ta = TahunAjaran::where('is_active', true)->first();
        $allTa = TahunAjaran::orderByDesc('id')->get();
        $jenjangFilter = $request->query('jenjang');

        $queryKamar = Kamar::with([
            'waliAsrama',
            'penempatans' => function ($q) use ($ta) {
                if ($ta) $q->where('tahun_ajaran_id', $ta->id);
            },
            'penempatans.santri',
            'penempatans.nilaiPembinaans.indikator',
        ]);

        if ($user->role !== 'admin') {
            $queryKamar->where('wali_asrama_id', $user->id);
        } elseif ($jenjangFilter) {
            $queryKamar->where('jenjang', $jenjangFilter);
        }

        $kamars = $queryKamar->get();
        $walis = User::where('role', 'wali_asrama')->get();
        $totalSantri = $kamars->sum(fn($k) => $k->penempatans->count());

        $distribusiNilai = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0];
        $earlyWarnings = [];

        foreach ($kamars as $k) {
            foreach ($k->penempatans as $p) {
                $jumlahD = 0;
                foreach ($p->nilaiPembinaans as $np) {
                    if (isset($distribusiNilai[$np->nilai])) {
                        $distribusiNilai[$np->nilai]++;
                    }
                    if ($np->nilai === 'D') $jumlahD++;
                }

                if ($jumlahD > 0) {
                    $earlyWarnings[] = [
                        'penempatan_id' => $p->id,
                        'nama' => $p->santri->nama_lengkap,
                        'kamar' => $k->nama_kamar,
                        'jenjang' => $k->jenjang,
                        'keterangan' => "$jumlahD indikator bernilai D",
                    ];
                }
            }
        }

        return view('dashboard', compact(
            'user', 'ta', 'allTa', 'kamars', 'walis', 'jenjangFilter',
            'totalSantri', 'distribusiNilai', 'earlyWarnings'
        ));
    }

    public function storeWali(Request $request)
    {
        User::updateOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'role' => 'wali_asrama',
                'password' => Hash::make($request->password ?: '12345678'),
            ]
        );
        return back()->with('success', 'Akun Musrif/Musrifah berhasil dibuat.');
    }

    public function updateWali(Request $request, User $wali)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $wali->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $wali->update($data);
        return back()->with('success', 'Akun Musrif/Musrifah ' . $wali->name . ' berhasil diperbarui.');
    }

    public function destroyWali(User $wali)
    {
        $jumlahKamar = Kamar::where('wali_asrama_id', $wali->id)->count();
        if ($jumlahKamar > 0) {
            return back()->with('error', "Akun {$wali->name} tidak dapat dihapus karena masih menjadi wali untuk $jumlahKamar kamar asrama.");
        }

        $nama = $wali->name;
        $wali->delete();
        return back()->with('success', "Akun Musrif/Musrifah $nama berhasil dihapus.");
    }

    public function storeTahunAjaran(Request $request)
    {
        TahunAjaran::query()->update(['is_active' => false]);
        TahunAjaran::create([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'tanggal_raport' => $request->tanggal_raport,
            'nama_kabid' => $request->nama_kabid,
            'is_active' => true,
        ]);
        return back()->with('success', 'Tahun Ajaran & Semester baru berhasil diaktifkan.');
    }

    public function updateTahunAjaran(Request $request, TahunAjaran $ta)
    {
        $ta->update([
            'tanggal_raport' => $request->tanggal_raport,
            'nama_kabid' => $request->nama_kabid,
        ]);
        return back()->with('success', 'Tanggal Raport dan Nama Kepala Bidang berhasil diperbarui.');
    }

    public function aktifkanTahunAjaran(TahunAjaran $ta)
    {
        TahunAjaran::query()->update(['is_active' => false]);
        $ta->update(['is_active' => true]);
        return back()->with('success', 'Semester aktif berhasil diubah.');
    }

    public function salinSantriSemester(Request $request)
    {
        $taAktif = TahunAjaran::where('is_active', true)->firstOrFail();
        $taSumberId = $request->input('sumber_ta_id');

        if (!$taSumberId || $taSumberId == $taAktif->id) {
            return back()->with('error', 'Pilih semester sumber yang berbeda dari semester aktif saat ini.');
        }

        $penempatanLama = PenempatanKamar::where('tahun_ajaran_id', $taSumberId)->get();
        $berhasil = 0;

        foreach ($penempatanLama as $lama) {
            $sudahAda = PenempatanKamar::where('santri_id', $lama->santri_id)
                ->where('tahun_ajaran_id', $taAktif->id)
                ->exists();

            if (!$sudahAda) {
                PenempatanKamar::create([
                    'santri_id' => $lama->santri_id,
                    'kamar_id' => $lama->kamar_id,
                    'tahun_ajaran_id' => $taAktif->id,
                    'peran_santri' => $lama->peran_santri,
                ]);
                $berhasil++;
            }
        }

        return back()->with('success', "Berhasil menyalin $berhasil santri ke semester aktif ({$taAktif->tahun} - {$taAktif->semester}). Arsip semester lama tetap tersimpan aman.");
    }

    public function perkembanganSantri(Santri $santri)
    {
        $riwayat = PenempatanKamar::with([
            'tahunAjaran',
            'kamar.waliAsrama',
            'nilaiPembinaans',
            'rekapAsrama',
        ])
        ->where('santri_id', $santri->id)
        ->get()
        ->sortBy('tahunAjaran.id')
        ->values();

        $labels = [];
        $dataNilaiA = [];
        $dataNilaiB = [];
        $dataNilaiCD = [];

        foreach ($riwayat as $r) {
            $labels[] = ($r->tahunAjaran->tahun ?? '-') . ' (' . ($r->tahunAjaran->semester ?? '-') . ')';
            $dataNilaiA[] = $r->nilaiPembinaans->where('nilai', 'A')->count();
            $dataNilaiB[] = $r->nilaiPembinaans->where('nilai', 'B')->count();
            $dataNilaiCD[] = $r->nilaiPembinaans->whereIn('nilai', ['C', 'D'])->count();
        }

        return view('perkembangan_santri', compact(
            'santri', 'riwayat', 'labels', 'dataNilaiA', 'dataNilaiB', 'dataNilaiCD'
        ));
    }

    public function storeKamar(Request $request)
    {
        Kamar::create($request->only('nama_kamar', 'jenjang', 'wali_asrama_id'));
        return back()->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function updateKamar(Request $request, Kamar $kamar)
    {
        $kamar->update($request->only('nama_kamar', 'jenjang', 'wali_asrama_id'));
        return back()->with('success', 'Data kamar ' . $kamar->nama_kamar . ' berhasil diperbarui.');
    }

    public function destroyKamar(Kamar $kamar)
    {
        $jumlahPenempatan = PenempatanKamar::where('kamar_id', $kamar->id)->count();
        if ($jumlahPenempatan > 0) {
            return back()->with('error', "Kamar {$kamar->nama_kamar} tidak dapat dihapus karena masih memiliki riwayat data santri.");
        }

        $nama = $kamar->nama_kamar;
        $kamar->delete();
        return back()->with('success', "Kamar $nama berhasil dihapus.");
    }

    public function storeSantri(Request $request)
    {
        $user = Auth::user();
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar = Kamar::findOrFail($request->kamar_id);

        if ($user->role !== 'admin' && $kamar->wali_asrama_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses untuk menambahkan santri ke kamar lain.');
        }

        $santri = Santri::create([
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'jenjang' => $kamar->jenjang,
        ]);

        PenempatanKamar::create([
            'santri_id' => $santri->id,
            'kamar_id' => $kamar->id,
            'tahun_ajaran_id' => $ta->id,
            'peran_santri' => $request->peran_santri,
        ]);

        return back()->with('success', 'Santri berhasil ditambahkan ke kamar ' . $kamar->nama_kamar);
    }

    public function updateSantri(Request $request, PenempatanKamar $penempatan)
    {
        $user = Auth::user();
        $kamarBaru = Kamar::findOrFail($request->kamar_id);

        if ($user->role !== 'admin' && ($penempatan->kamar->wali_asrama_id !== $user->id || $kamarBaru->wali_asrama_id !== $user->id)) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengubah data santri di kamar lain.');
        }

        $penempatan->santri->update([
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'jenjang' => $kamarBaru->jenjang,
        ]);

        $penempatan->update([
            'kamar_id' => $kamarBaru->id,
            'peran_santri' => $request->peran_santri,
        ]);

        return back()->with('success', 'Identitas santri ' . $penempatan->santri->nama_lengkap . ' berhasil diperbarui.');
    }

    public function downloadTemplateCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_santri.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['nis', 'nama_lengkap', 'kelas', 'peran_santri']);
            fputcsv($handle, ['2026001', 'Ahmad Fauzan', '7A', 'Ketua Kamar']);
            fputcsv($handle, ['2026002', 'Muhammad Zidan', '7A', 'Koordinator Ibadah']);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importSantriCsv(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'file_csv' => 'required|file|mimes:csv,txt',
        ]);

        $user = Auth::user();
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar = Kamar::findOrFail($request->kamar_id);

        if ($user->role !== 'admin' && $kamar->wali_asrama_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses mengimpor santri ke kamar lain.');
        }

        $file = fopen($request->file('file_csv')->getRealPath(), 'r');
        $baris = 0;
        $berhasil = 0;
        $delimiter = ',';

        while (($row = fgetcsv($file, 1000, $delimiter)) !== false) {
            if ($baris === 0 && count($row) === 1 && str_contains($row[0], ';')) {
                $delimiter = ';';
                rewind($file);
                continue;
            }

            if ($baris === 0) {
                $baris++;
                continue;
            }

            $nis = trim($row[0] ?? '');
            $nama = trim($row[1] ?? '');
            $kelas = trim($row[2] ?? '-');
            $peran = trim($row[3] ?? '');

            if ($nis !== '' && $nama !== '') {
                $santri = Santri::firstOrCreate(
                    ['nis' => $nis],
                    [
                        'nama_lengkap' => $nama,
                        'kelas' => $kelas,
                        'jenjang' => $kamar->jenjang,
                    ]
                );

                PenempatanKamar::firstOrCreate(
                    [
                        'santri_id' => $santri->id,
                        'tahun_ajaran_id' => $ta->id,
                    ],
                    [
                        'kamar_id' => $kamar->id,
                        'peran_santri' => $peran !== '' ? $peran : null,
                    ]
                );
                $berhasil++;
            }
            $baris++;
        }
        fclose($file);

        return back()->with('success', "Berhasil mengimpor $berhasil santri ke kamar {$kamar->nama_kamar}.");
    }

    public function destroySantri(PenempatanKamar $penempatan)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $penempatan->kamar->wali_asrama_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses menghapus santri di kamar ini.');
        }

        $penempatan->delete();
        return back()->with('success', 'Data santri berhasil dihapus dari kamar.');
    }

    public function editNilai(PenempatanKamar $penempatan)
    {
        $penempatan->load(['santri', 'kamar.waliAsrama', 'tahunAjaran', 'rekapAsrama', 'nilaiPembinaans']);
        $kategoris = KategoriPenilaian::with('indikators')->get();
        $nilaiMap = $penempatan->nilaiPembinaans->pluck('nilai', 'indikator_penilaian_id')->toArray();
        $catatanPlenoMap = $penempatan->nilaiPembinaans->pluck('catatan_pleno', 'indikator_penilaian_id')->toArray();

        return view('input_nilai', compact('penempatan', 'kategoris', 'nilaiMap', 'catatanPlenoMap'));
    }

    public function updateNilai(Request $request, PenempatanKamar $penempatan)
    {
        $penempatan->update(['peran_santri' => $request->peran_santri]);

        if ($request->filled('tanggal_raport') && $penempatan->tahunAjaran) {
            $penempatan->tahunAjaran->update(['tanggal_raport' => $request->tanggal_raport]);
        }

        if ($request->has('nilai')) {
            $catatanPleno = $request->input('catatan_pleno', []);
            foreach ($request->nilai as $indikatorId => $huruf) {
                NilaiPembinaan::updateOrCreate(
                    ['penempatan_kamar_id' => $penempatan->id, 'indikator_penilaian_id' => $indikatorId],
                    [
                        'nilai' => $huruf,
                        'catatan_pleno' => isset($catatanPleno[$indikatorId]) && trim($catatanPleno[$indikatorId]) !== ''
                            ? trim($catatanPleno[$indikatorId])
                            : null,
                    ]
                );
            }
        }

        RekapAsrama::updateOrCreate(
            ['penempatan_kamar_id' => $penempatan->id],
            [
                'sakit' => (int) $request->sakit,
                'izin' => (int) $request->izin,
                'tanpa_keterangan' => (int) $request->tanpa_keterangan,
                'catatan_wali_asrama' => $request->catatan_wali_asrama,
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Nilai E-Raport ' . $penempatan->santri->nama_lengkap . ' berhasil disimpan!');
    }

    public function cetakPdf(PenempatanKamar $penempatan)
    {
        $penempatan->load(['santri', 'kamar.waliAsrama', 'tahunAjaran', 'nilaiPembinaans', 'rekapAsrama']);
        $kategoris = KategoriPenilaian::with('indikators')->get();
        $nilaiMap = $penempatan->nilaiPembinaans->pluck('nilai', 'indikator_penilaian_id')->toArray();

        $pdf = Pdf::loadView('raport_pdf', compact('penempatan', 'kategoris', 'nilaiMap'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('Raport_' . str_replace(' ', '_', $penempatan->santri->nama_lengkap) . '.pdf');
    }

    public function cetakPdfKamar(Kamar $kamar)
    {
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar->load([
            'waliAsrama',
            'penempatans' => fn($q) => $q->where('tahun_ajaran_id', $ta->id),
            'penempatans.santri',
            'penempatans.kamar.waliAsrama',
            'penempatans.tahunAjaran',
            'penempatans.nilaiPembinaans',
            'penempatans.rekapAsrama',
        ]);
        $kategoris = KategoriPenilaian::with('indikators')->get();

        $daftarRaport = [];
        foreach ($kamar->penempatans as $p) {
            $daftarRaport[] = [
                'penempatan' => $p,
                'nilaiMap' => $p->nilaiPembinaans->pluck('nilai', 'indikator_penilaian_id')->toArray(),
            ];
        }

        $pdf = Pdf::loadView('raport_massal_pdf', compact('kamar', 'ta', 'kategoris', 'daftarRaport'))
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('Raport_Kamar_' . str_replace(' ', '_', $kamar->nama_kamar) . '.pdf');
    }

    public function verifikasiQr(PenempatanKamar $penempatan)
    {
        $penempatan->load(['santri', 'kamar.waliAsrama', 'tahunAjaran', 'nilaiPembinaans']);
        return view('verifikasi_qr', compact('penempatan'));
    }

    public function legerPleno(Kamar $kamar)
    {
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar->load([
            'waliAsrama',
            'penempatans' => fn($q) => $q->where('tahun_ajaran_id', $ta->id),
            'penempatans.santri',
            'penempatans.nilaiPembinaans.indikator',
            'penempatans.rekapAsrama',
        ]);
        $kategoris = KategoriPenilaian::with('indikators')->get();

        return view('leger_pleno', compact('kamar', 'ta', 'kategoris'));
    }

    public function exportLegerPlenoExcel(Kamar $kamar)
    {
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar->load([
            'waliAsrama',
            'penempatans' => fn($q) => $q->where('tahun_ajaran_id', $ta->id),
            'penempatans.santri',
            'penempatans.nilaiPembinaans.indikator',
            'penempatans.rekapAsrama',
        ]);
        $kategoris = KategoriPenilaian::with('indikators')->get();

        $indikators = [];
        foreach ($kategoris as $kat) {
            foreach ($kat->indikators as $ind) {
                $indikators[] = [
                    'id' => $ind->id,
                    'kategori' => $kat->nama_kategori,
                    'nama' => $ind->nama_indikator,
                ];
            }
        }

        $namaFile = 'Sidang_Pleno_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $kamar->nama_kamar) . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ];

        $callback = function () use ($kamar, $ta, $indikators) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar karakter Indonesia & spasi terbaca rapi di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LEGER SIDANG PLENO ASRAMA']);
            fputcsv($handle, ['Kamar', $kamar->nama_kamar]);
            fputcsv($handle, ['Jenjang', $kamar->jenjang]);
            fputcsv($handle, ['Wali Asrama', $kamar->waliAsrama->name ?? '-']);
            fputcsv($handle, ['Tahun Ajaran', ($ta->tahun ?? '-') . ' - ' . ($ta->semester ?? '-')]);
            fputcsv($handle, []);

            $header = ['No', 'NIS', 'Nama Santri', 'Kelas', 'Peran'];
            foreach ($indikators as $ind) {
                $header[] = $ind['kategori'] . ' - ' . $ind['nama'];
                $header[] = 'Catatan Pleno (' . $ind['nama'] . ')';
            }
            $header = array_merge($header, ['A', 'B', 'C', 'D', 'Sakit', 'Izin', 'Alpha', 'Catatan Wali Asrama']);
            fputcsv($handle, $header);

            foreach ($kamar->penempatans as $idx => $p) {
                $nilaiByInd = $p->nilaiPembinaans->keyBy('indikator_penilaian_id');
                $row = [
                    $idx + 1,
                    $p->santri->nis ?? '-',
                    $p->santri->nama_lengkap ?? '-',
                    $p->santri->kelas ?? '-',
                    $p->peran_santri ?? '-',
                ];

                $countA = $countB = $countC = $countD = 0;
                foreach ($indikators as $ind) {
                    $np = $nilaiByInd->get($ind['id']);
                    $huruf = $np->nilai ?? '-';
                    if ($huruf === 'A') $countA++;
                    elseif ($huruf === 'B') $countB++;
                    elseif ($huruf === 'C') $countC++;
                    elseif ($huruf === 'D') $countD++;

                    $row[] = $huruf;
                    $row[] = $np->catatan_pleno ?? '';
                }

                $rekap = $p->rekapAsrama;
                $row[] = $countA;
                $row[] = $countB;
                $row[] = $countC;
                $row[] = $countD;
                $row[] = $rekap->sakit ?? 0;
                $row[] = $rekap->izin ?? 0;
                $row[] = $rekap->tanpa_keterangan ?? 0;
                $row[] = $rekap->catatan_wali_asrama ?? '';

                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function legerPlenoPdf(Kamar $kamar)
    {
        $ta = TahunAjaran::where('is_active', true)->firstOrFail();
        $kamar->load([
            'waliAsrama',
            'penempatans' => fn($q) => $q->where('tahun_ajaran_id', $ta->id),
            'penempatans.santri',
            'penempatans.nilaiPembinaans.indikator',
            'penempatans.rekapAsrama',
        ]);
        $kategoris = KategoriPenilaian::with('indikators')->get();

        $pdf = Pdf::loadView('leger_pleno_pdf', compact('kamar', 'ta', 'kategoris'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('Leger_Pleno_' . str_replace(' ', '_', $kamar->nama_kamar) . '.pdf');
    }
}
