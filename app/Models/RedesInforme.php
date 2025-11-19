<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RedesInforme extends Model
{
    use HasFactory;
       protected $fillable = [
        'equip_id',
        'ip',
        'host',
        'mac',
    ];

    public function equipo(){
        return $this->belongsTo(Equipo::class);
    }
}
