<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barber extends Model
{
    use HasFactory;
    protected $table = 'barbers';
    protected $fillable = ['nama', 'aktif'];

    public function antrean()
    {
        return $this->hasMany(Antrean::class, 'id_barber');
    }
}