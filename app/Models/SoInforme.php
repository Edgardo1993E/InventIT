<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoInforme extends Model
{
    use HasFactory;
       protected $fillable = [
        'equip_id',
        'sistema_operativos',
        'estado',
    ];

    public function equipo(){
        return $this->belongsTo(Equipo::class);
    }
}
