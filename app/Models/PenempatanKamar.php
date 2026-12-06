<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenempatanKamar extends Model
{
    protected $fillable = ['santri_id', 'kamar_id', 'tahun_ajaran_id', 'peran_santri'];

    public function santri() { return $this->belongsTo(Santri::class); }
    public function kamar() { return $this->belongsTo(Kamar::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function nilaiPembinaans() { return $this->hasMany(NilaiPembinaan::class); }
    public function nilaiImtihans() { return $this->hasMany(NilaiImtihan::class); }
    public function rekapAsrama() { return $this->hasOne(RekapAsrama::class); }
}