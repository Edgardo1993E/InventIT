<?php

namespace App\Http\Controllers;

use App\Models\departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deptos = departamento::all();
        return view('admin.departamentos.index',compact('deptos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view('admin.departamentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nombre'=>'required|unique:departamentos',
            'tipo'=>'required',
        ]);

        departamento::create($request->all());

         return redirect()->route('admin.departamentos.index')
        ->with('mensaje','Depto. registrado correctamente en DB!!')
        ->with('icono','success');

    }

    /**
     * Display the specified resource.
     */
    public function show(departamento $departamento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $depto = departamento::findOrFail($id);
        return view('admin/departamentos/edit', compact('depto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $depto = departamento::find($id);
        $request->validate([
            'nombre'=>'required|unique:departamentos,nombre,'.$depto->id,
            'tipo'=>'required',          
        ]);
        $depto->update($request->all());

        //retornamos a index 
        return redirect()->route('admin.departamentos.index')
        ->with('mensaje','Departamento Actualizado correctamente!!')
        ->with('icono','success');

    }

 /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id){
        $depto = departamento::find($id);
        return view('admin.departamentos.delete', compact('depto'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $depto = departamento::find($id);
        //eliminar usuario asociado
        //                        pasamos el modelo user
        $depto->delete();

        return redirect()->route('admin.departamentos.index')
        ->with('mensaje','Depto Eliminada correctamente!!')
        ->with('icono','success');
    }
}
