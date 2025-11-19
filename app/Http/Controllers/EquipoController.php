<?php

namespace App\Http\Controllers;

use App\Models\antivirus;
use App\Models\departamento;
use App\Models\Equipo;
use App\Models\HardwareInforme;
use App\Models\marca;
use App\Models\RedesInforme;
use App\Models\sistemaOpeartivo;
use App\Models\SistemaOperativo;
use App\Models\SoInforme;
use App\Models\TipoEquipo;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $equipos = Equipo::all();
    return view('admin.equipos.index', compact('equipos'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $tipos = TipoEquipo::all();
         $dptos = departamento::all();
         $marcas = marca::all();
         $sistemas = SistemaOperativo::all();      
        return view('admin.equipos.create', compact('tipos','dptos','marcas','sistemas'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'inventario'=>'required|unique:equipos',
            'serie'=>'required',
            'modelo'=>'required',
            'estado'=>'required',
            'observaciones'=>'',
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
        //$equipo->area            = 'Soporte';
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



        return redirect()->route('admin.equipos.index')
        ->with('mensaje','Equipo Registrado correctamente!!')
        ->with('icono','success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       /*
       alternativa uso de where 
        $equipo = Equipo::with(['user', 'marca', 'departamento', 'TipoEquipo'])
               ->where('id', $id)
               ->firstOrFail();
        */
       $equipo = Equipo::with(['user','marca','departamento','TipoEquipo'])->findOrFail($id);
       $dequipo = HardwareInforme::with('equipo')->findOrFail($id);
       $sistema = SoInforme::with('equipo')->findOrFail($id);
        

        return view('admin.equipos.show', compact('equipo','dequipo','sistema'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $equipo = Equipo::with(['user','marca','departamento','TipoEquipo'])->findOrFail($id);
       $dequipo = HardwareInforme::with('equipo')->findOrFail($id);
       $sistemao = SoInforme::with('equipo')->findOrFail($id);
        $tipos = TipoEquipo::all();
         $dptos = departamento::all();
         $marcas = marca::all();
         $sistemas = SistemaOperativo::all(); 

        return view('admin.equipos.edit', compact('equipo','dequipo','sistemao','tipos','dptos','marcas','sistemas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $equipo                  = Equipo::find($id);
        $request->validate([
            'inventario'=>'required|unique:equipos,inventario,'.$equipo->id,
            'serie'=>'required',
            'modelo'=>'required',
            'estado'=>'required',
            'observaciones'=>'',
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
        $equipo->save();
    

        $hardware                       = HardwareInforme::find($id);
        $hardware->equipo_id            = $equipo->id; 
        $hardware->procesador           = $request->procesador;
        $hardware->ram                  = $request->ram;
        $hardware->almacenamiento       = $request->almacenamiento;
        $hardware->tipo_almacenamiento  = $request->tipo_almacenamiento;
        $hardware->save();

        $so                       = SoInforme::find($id);
        $so->equipo_id            = $equipo->id; 
        $so->sistema_operativo    = $request->nombre_sistema;
        $so->estado               = $request->estado_s;
        $so->save();

         return redirect()->route('admin.equipos.index')
        ->with('mensaje','Equipo Actualizado correctamente!!')
        ->with('icono','success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $equipo = Equipo::findOrFail($id);
         $equipo->delete();

        return redirect()->route('admin.equipos.index')
        ->with('mensaje','El Equipo. Se ha eliminado correctamente!!')
        ->with('icono','success');
    }
    public function reportes(){
        return view('admin.equipos.reportes');

    }
    public function pdf(){
        $equipos = Equipo::with(['user','marca','departamento','TipoEquipo','departamento'])
                        ->where('area', 'Soporte')                          // Para agrupar por departamento
                        ->orderBy('tipo_id')                // Para ordenar por tipo de equipo dentro del departamento
                        ->get();

       $pdf = Pdf::loadView('admin.equipos.pdf', compact('equipos'))
       ->setPaper('letter', 'portrait');
       return $pdf->stream('ListadoEquipos.pdf');
    }

    public function programarManto(){
        return view('admin.equipos.programarManto');

    }
    
    
    
}
