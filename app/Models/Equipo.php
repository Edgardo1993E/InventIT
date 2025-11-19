<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;
     protected $fillable = [
        'inventario',
        'serie',
        'modelo',
        'estado',
        'observaciones',
        'fecha_ingreso',
        'categoria',
        'user_id',
        'marca_id',
        'depto_id',
        'tipo_id',
      ];
      public function departamento(){
        return $this->belongsTo(departamento::class, 'depto_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function marca(){
        return $this->belongsTo(marca::class);
    }
    public function tipoEquipo(){
        return $this->belongsTo(TipoEquipo::class, 'tipo_id');
    }

    


    public function hardwareInforme(){
        return $this->hasOne(HardwareInforme::class);
    }
    public function antivirusInforme(){
        return $this->hasOne(AntivirusInforme::class);
    }
    public function officeInforme(){
        return $this->hasOne(OfficeInforme::class);
    }
    public function redesInforme(){
        return $this->hasOne(RedesInforme::class);
    }
    public function soInforme(){
        return $this->hasOne(SoInforme::class);
    }
}
