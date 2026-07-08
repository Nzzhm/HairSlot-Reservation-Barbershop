<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Layanan extends Model
{
    use HasFactory;
    protected $table = 'layanan';
    protected $fillable = ['nama_layanan', 'harga', 'durasi'];

    public function antrean()
    {
        return $this->hasMany(Antrean::class, 'id_layanan');
    }
}

