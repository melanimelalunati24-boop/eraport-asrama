<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin Pengasuhan',
            'email' => 'admin@khalifah.sch.id',
            'role' => 'admin',
            'password' => Hash::make('12345678'),
        ]);

        $waliId = DB::table('users')->insertGetId([
            'name' => 'Ustadzah Siti Nurillah',
            'email' => 'siti@khalifah.sch.id',
            'role' => 'wali_asrama',
            'password' => Hash::make('12345678'),
        ]);

        $taId = DB::table('tahun_ajarans')->insertGetId([
            'tahun' => '2025-2026',
            'semester' => 'Genap/ Dua',
            'tanggal_raport' => 'Sukabumi, 24 Juni 2026',
            'nama_kabid' => 'Ustaz Syarif Hidayatullah, S.Pd',
            'is_active' => true,
        ]);

        $kamarId = DB::table('kamars')->insertGetId([
            'nama_kamar' => 'Zainab Binti Jahsy',
            'jenjang' => 'SMA',
            'wali_asrama_id' => $waliId,
        ]);

        $santris = [
            ['Agnia Nur Ramadhani Sukarya', '5 (Imam Bonjol)', null],
            ['Ahlam Husein Balfas', '5 (Imam Bonjol)', null],
            ['Hanifah Esa Putri', '5 (Imam Bonjol)', null],
            ['Nabila Avrilia', '5 (Imam Bonjol)', null],
            ['Nurfajihan', '5 (Imam Bonjol)', null],
            ['Safira Rizkia Azzahra', '5 (Imam Bonjol)', null],
            ['Mufida Nasywa', '5 (Imam Bonjol)', 'Ketua Kamar'],
            ['Siti Nurul Hadawiyah', '5 (Imam Bonjol)', null],
        ];

        foreach ($santris as $idx => $s) {
            $santriId = DB::table('santris')->insertGetId([
                'nis' => '202500' . ($idx + 1),
                'nama_lengkap' => $s[0],
                'kelas' => $s[1],
                'jenjang' => 'SMA',
            ]);
            DB::table('penempatan_kamars')->insert([
                'santri_id' => $santriId,
                'kamar_id' => $kamarId,
                'tahun_ajaran_id' => $taId,
                'peran_santri' => $s[2],
            ]);
        }

        $aspek = [
            ['A', 'Amaliah Ibadah', 'frekuensi', [
                'Melaksanakan shalat berjamaah di masjid', 'Melaksanakan shalat sunnah rawatib',
                'Melaksanakan shalat sunnah qiyamullail', 'Melaksanakan shalat sunnah dhuha',
                'Melaksanakan shaum sunnah', 'Membaca dzikir dan doa setelah shalat',
                "Membaca Al-Ma'tsurat", 'Tilawah mandiri'
            ]],
            ['B', 'Akhlak', 'kualitas', [
                'Adab salam', 'Adab berbicara', 'Adab terhadap guru, musyrif dan karyawan',
                'Adab berpakaian', 'Adab makan dan minum', 'Adab pergaulan sesama teman',
                'Adab pergaulan lawan jenis', 'Adab ketika di masjid',
                "Adab terhadap Al-Qur'an", 'Adab menuntut ilmu'
            ]],
            ['C', 'Kedisplinan', 'kualitas', [
                'Mengikuti agenda pengasuhan dengan fokus dan serius', 'Ketepatan waktu di setiap kegiatan',
                'Ketepatan berpakaian', 'Ketepatan waktu mencuci pakaian dan sesuai ketentuan',
                'Membiasakan budaya antri', 'Menjaga ketertiban umum',
                'Perizinan keluar masuk lingkungan pesantren'
            ]],
            ['D', 'Tanggung Jawab', 'frekuensi', [
                'Belajar mandiri', 'Menjaga kesehatan', 'Melaksanakan tugas piket asrama',
                'Menjaga fasilitas umum', 'Menjaga barang/perlengkapan milik pribadi dan orang lain',
                'Menjaga kebersihan dan kerapian diri', 'Menjaga kebersihan dan kerapian di tempat umum'
            ]],
            ['E', 'Kecenderungan Pribadi', 'kualitas', [
                'Ketaatan', 'Kepemimpinan', 'Kerjasama', 'Kejujuran',
                'Kepedulian', 'Kemandirian', 'Kepercayaan diri', 'Kompetitif'
            ]],
        ];

        foreach ($aspek as $a) {
            $katId = DB::table('kategori_penilaians')->insertGetId([
                'kode' => $a[0], 'nama_kategori' => $a[1]
            ]);
            foreach ($a[3] as $i => $ind) {
                DB::table('indikator_penilaians')->insert([
                    'kategori_penilaian_id' => $katId,
                    'urutan' => $i + 1,
                    'nama_indikator' => $ind,
                    'tipe_keterangan' => $a[2],
                ]);
            }
        }
    }
}
