<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HardwareInforme extends Model
{
    use HasFactory;

    protected $fillable = [
        'equip_id',
        'procesador',
        'ram',
        'almacenamiento',
        'tipo_almacenamiento',
    ];

    public function equipo(){
        return $this->belongsTo(Equipo::class);
    }

}
