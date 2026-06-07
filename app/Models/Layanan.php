<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = ['nama_layanan', 'harga', 'durasi'];

    public function antrean()
    {
        return $this->hasMany(Antrean::class, 'id_layanan');
    }
}

