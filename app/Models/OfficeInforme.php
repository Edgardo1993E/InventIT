<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeInforme extends Model
{
    use HasFactory;
       protected $fillable = [
        'equip_id',
        'office',
        'licencia',
        'estado',
    ];

    public function equipo(){
        return $this->belongsTo(Equipo::class);
    }
}
