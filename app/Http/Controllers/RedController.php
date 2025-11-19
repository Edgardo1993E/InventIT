<?php

namespace App\Http\Controllers;

use App\Models\antivirus;
use App\Models\AntivirusInforme;
use App\Models\departamento;
use App\Models\Equipo;
use App\Models\HardwareInforme;
use App\Models\marca;
use App\Models\RedesInforme;
use App\Models\SistemaOperativo;
use App\Models\SoInforme;
use App\Models\TipoEquipo;
use Illuminate\Http\Request;

class RedController extends Controller
{
   public function index()
    {
        $equipos = Equipo::with(['user','marca','departamento','TipoEquipo'])
                        ->where('area', 'redes')
                        ->get();
 
        return view('admin.redes.index', compact('equipos'));
    }

    public function create()
    {
         $tipos = TipoEquipo::all();
         $dptos = departamento::all();
         $marcas = marca::all();
         $sistemas = SistemaOperativo::all();      
        return view('admin.redes.create', compact('tipos','dptos','marcas','sistemas'));       
    }
    public function store(Request $request)
    {
        $request->validate([
            'inventario'=>'required|unique:equipos',
            'serie'=>'required',
            'modelo'=>'required',
            'estado'=>'required',
            'observaciones'=>'required',
            'fecha_ingreso'=>'required',
            'categoria'=>'required',
            'user_id'=>'',
            'marca_id'=>'required',
            'depto_id'=>'required',
            'tipo_id'=>'required',
            'procesador'=>'required',
            'ram'=>'required',
            'almacenamiento'=>'required',
            'tipo_almacenamiento'=>'required',
            'nombre_sistema'=>'required',
            'estado_s'=>'required',



        ]);

        $equipo                  = new Equipo();
        $equipo->inventario      = $request->inventario;
        $equipo->serie           = $request->serie; 
        $equipo->modelo          = $request->modelo; 
        $equipo->estado          = $request->estado;
        $equipo->observaciones   = $request->observaciones; 
        $equipo->fecha_ingreso   = $request->fecha_ingreso; 
        $equipo->categoria       = $request->categoria; 
        $equipo->user_id         = $request->user_id; 
        $equipo->marca_id        = $request->marca_id;
        $equipo->depto_id        = $request->depto_id;
        $equipo->tipo_id         = $request->tipo_id;
        $equipo->area            = 'Redes';
        $equipo->save();
    

        $hardware                       = new HardwareInforme();
        $hardware->equipo_id            = $equipo->id; 
        $hardware->procesador           = $request->procesador;
        $hardware->ram                  = $request->ram;
        $hardware->almacenamiento       = $request->almacenamiento;
        $hardware->tipo_almacenamiento  = $request->tipo_almacenamiento;
        $hardware->save();

        $so                       = new SoInforme();
        $so->equipo_id            = $equipo->id; 
        $so->sistema_operativo    = $request->nombre_sistema;
        $so->estado               = $request->estado_s;
        $so->save();



        return redirect()->route('admin.redes.index')
        ->with('mensaje','Equipo Registrado correctamente!!')
        ->with('icono','success');
    }


    public function listadoEquipos(){
        $equipos = Equipo::with(['user','marca','departamento','TipoEquipo','RedesInforme'])->get();
//$redInforme = RedesInforme::all();
        return view('admin.redes.listadoEquipos', compact('equipos'));
        # view('admin.equipos.configuracionRed', compact('equipo','dequipo'));
    }
    public function configuracionRed($id){
        $equipo    = Equipo::with(['user','marca','departamento','TipoEquipo'])->findOrFail($id);
        
       $dequipo = HardwareInforme::with('equipo')->findOrFail($id);
       $sistema = SoInforme::with('equipo')->findOrFail($id);
       $anti = antivirus::all(); 

        return view('admin.redes.configuracionRed', compact('equipo','dequipo','sistema','anti'));
        # view('admin.equipos.configuracionRed', compact('equipo','dequipo'));
    }
     public function saveRed(Request $request, $id)
    {
        $request->validate([
            'ip'=>'required|unique:redes_informes',
            'host'=>'required|unique:redes_informes',
            'mac'=>'required|unique:redes_informes',
            'usuario'=>'required',
            'password'=>'required',
            'antivirus'=>'required',
            'estado_s'=>'required',
        ]);

        $redInfo = new RedesInforme();
        $redInfo->equipo_id = $id;
        $redInfo->ip      = $request->ip;
        $redInfo->host      = $request->host;
        $redInfo->mac     = $request->mac;
        $redInfo->usuario = $request->usuario;
        $redInfo->contrasena = $request->password;
        $redInfo->save();

        $antivirus = new AntivirusInforme();
        $antivirus->equipo_id = $id;
        $antivirus->antivirus = $request->antivirus;
        $antivirus->estado    =  $request->estado;
        $antivirus->save();


        return redirect()->route('admin.redes.index')
        ->with('mensaje','Configuracion de Red Registrada correctamente!!')
        ->with('icono','success');

    }
}
