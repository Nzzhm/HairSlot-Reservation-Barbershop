<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barber extends Model
{
    protected $table = 'barbers';
    protected $fillable = ['nama', 'aktif'];

    public function antrean()
    {
        return $this->hasMany(Antrean::class, 'id_barber');
    }
}