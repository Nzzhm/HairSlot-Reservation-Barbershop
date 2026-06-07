<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrean extends Model
{
    protected $table = 'antrean';
    protected $fillable = ['nomor_antrean', 'nama_pelanggan', 'id_layanan', 'id_barber', 'status'];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }

    public function barber()
    {
        return $this->belongsTo(Barber::class, 'id_barber');
    }
}