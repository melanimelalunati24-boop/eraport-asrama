<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenempatanKamar extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function santri() { return $this->belongsTo(Santri::class); }
    public function kamar() { return $this->belongsTo(Kamar::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function nilaiPembinaans() { return $this->hasMany(NilaiPembinaan::class); }
    public function rekapAsrama() { return $this->hasOne(RekapAsrama::class); }
}
