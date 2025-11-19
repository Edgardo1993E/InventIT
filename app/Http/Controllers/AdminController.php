<?php

namespace App\Http\Controllers;


use App\Models\departamento;
use App\Models\Empleado;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index(){
        $total_empleados = Empleado::count();
        $total_roles = Role::count();
        $total_depto = departamento::count();
        $total_equipos = Equipo::count();
        $total_sis = Equipo::where('categoria', '=','SIS')->count();
        $total_hnsr = Equipo::where('categoria', '=','HNSR')->count();
        $total_laptops = Equipo::join("tipo_equipos","equipos.tipo_id","=","tipo_equipos.id")->where('tipo_equipos.tipo_equipo','=','Laptop')->count();
        $total_pc = Equipo::join("tipo_equipos","equipos.tipo_id","=","tipo_equipos.id")->where('tipo_equipos.tipo_equipo','=','Computadora')->count();
        $total_tablets = Equipo::join("tipo_equipos","equipos.tipo_id","=","tipo_equipos.id")->where('tipo_equipos.tipo_equipo','=','Tablet')->count();
        $total_impresor = Equipo::join("tipo_equipos","equipos.tipo_id","=","tipo_equipos.id")->where('tipo_equipos.tipo_equipo','=','Impresor')->count();
        $total_ups = Equipo::join("tipo_equipos","equipos.tipo_id","=","tipo_equipos.id")->where('tipo_equipos.tipo_equipo','=','UPS')->count();
        
        return view('admin.index', data: compact('total_empleados','total_roles','total_depto','total_equipos','total_laptops','total_tablets','total_pc','total_sis','total_hnsr','total_impresor','total_ups'));
    }
    

}
