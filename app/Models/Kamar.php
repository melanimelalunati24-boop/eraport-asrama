<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $guarded = [];
    public function waliAsrama() { return $this->belongsTo(User::class, 'wali_asrama_id'); }
    public function penempatans() { return $this->hasMany(PenempatanKamar::class); }
}
