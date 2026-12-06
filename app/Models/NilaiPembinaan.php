<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiPembinaan extends Model
{
    protected $fillable = ['penempatan_kamar_id', 'indikator_penilaian_id', 'nilai', 'catatan_pleno'];

    public function indikator()
    {
        return $this->belongsTo(IndikatorPenilaian::class, 'indikator_penilaian_id');
    }
}