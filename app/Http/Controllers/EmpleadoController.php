<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;


class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::with('user')->get();
        return view('admin.empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.empleados.create', compact('roles'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombres'=>'required',
            'apellidos'=>'required',
            'dui'=>'required|unique:empleados',
            'sex'=>'required',
            'telefono'=>'required',
            'fecha_nacimiento'=>'required',
            'email'=>'required|max:100|unique:users',
            'rol'=>'required',
        ]);

        $user             = new User();
        $user->name       = $request->nombres.' '.$request->apellidos;
        $user->email      = $request->email;
        $user->password   = Hash::make($request['dui']);
        $user->save();

        $user->assignRole($request->rol);

        $empleado                   = new Empleado();
        $empleado->user_id          = $user->id;
        $empleado->nombres          = $request->nombres; 
        $empleado->apellidos        = $request->apellidos; 
        $empleado->dui              = $request->dui;
        $empleado->sexo             = $request->sex; 
        $empleado->telefono         = $request->telefono; 
        $empleado->fecha_nacimiento = $request->fecha_nacimiento; 
        $empleado->save();

        return redirect()->route('admin.empleados.index')
        ->with('mensaje','Empleado Registrado correctamente!!')
        ->with('icono','success');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $empleado = Empleado::with('user')->findOrFail($id);
        return view('admin.empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $empleado = Empleado::with('user')->findOrFail($id);
         $roles = Role::all();

        return view('admin/empleados/edit', compact('empleado','roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $empleado = Empleado::find($id);
         $request->validate([
            'nombres'=>'required',
            'apellidos'=>'required',
            'dui'=>'required|unique:empleados,dui,'.$empleado->id,
            'sex'=>'required',
            'telefono'=>'required',
            'fecha_nacimiento'=>'required',
            'email'=>'required|max:100|unique:users,email,'.$empleado->user->id,
            'rol'=>'required',
        ]);

        $user             = User::find($empleado->user->id);
        $user->name       = $request->nombres.' '.$request->apellidos;
        $user->email      = $request->email;
        $user->password   = Hash::make($request['dui']);
        $user->save();

        $user->syncRoles($request->rol);

       
        $empleado->nombres          = $request->nombres; 
        $empleado->apellidos        = $request->apellidos; 
        $empleado->dui              = $request->dui;
        $empleado->sexo             = $request->sex; 
        $empleado->telefono         = $request->telefono; 
        $empleado->fecha_nacimiento = $request->fecha_nacimiento; 
        $empleado->save();

        return redirect()->route('admin.empleados.index')
        ->with('mensaje','Empleado Actualizado correctamente!!')
        ->with('icono','success');

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $empleado = Empleado::findOrFail($id);
         $empleado->delete();

        return redirect()->route('admin.empleados.index')
        ->with('mensaje','Empleado. Se ha eliminado correctamente!!')
        ->with('icono','success');
    
    }
}
