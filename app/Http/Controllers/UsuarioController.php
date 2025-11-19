<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(){
       //COnsulta para trea datos de usuarios y listarlos ahora utilizamos eloquent
        $usuarios = User::all();
        //return view('admin.usuarios.index',['usuarios'=>$usuarios]);
        return view('admin.usuarios.index',compact('usuarios'));
    }
    public function create(){
        return view('admin.usuarios.create');
    }
     public function store(Request $request){
        //desde web enviamos los datos a la funcio store leemos los datos por request y vamos almacenar todo en una consulta 
        //creamos una variable de datos sera el request que tengamos en el formulario le decimos que nos traiga todo y retorne response en cadena json
        //validamos datos
        //enviaremos validacion des de aqui a la vista usamdo @error
        $request->validate([
            'name'=>'required|max:100|unique:users',
            'email'=>'required|max:100|unique:users',
            'password'=>'required|max:100|confirmed',
        ]);

        $usuario = new User(); //realizamos una instancia de la clase  User del modelo
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request['password']); //encriptamos la contraeña
        $usuario->save(); //guardamos en la base de datos

        return redirect()->route('admin.usuarios.index')
        ->with('mensaje','Usuario registrado correctamente en DB!!')
        ->with('icono','success');

    }
       public function show($id){
        //creamos la variable $usuario llamamos al modelo User luego utilisamos find y le pasamos el id que ya recibimos  de la vista al controlado 
        $usuario = User::findOrFail($id);
        //retornamos a la vista show utilizamos compact para pasar la variable usuario
        return view('admin/usuarios/show',compact('usuario'));
    }
    public function edit($id){
        $usuario = User::findOrFail($id);
        return view('admin/usuarios/edit',compact('usuario'));
    }
     public function update(Request $request, $id){
        $usuario =User::find($id);//buscamos y solo se actualizara lo que vamos a actualizar
        $request->validate([
            'name'=>'required|max:100|unique:users,name,'.$usuario->id,
            'email'=>'required|max:100|unique:users,email,'.$usuario->id,
            'password'=>'nullable|max:100|confirmed',
        ]);
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        //validar si el password no es nulo en caso contrario se obviara
        if($request->filled('password')){
            $usuario->password = Hash::make($request['password']);
        }
        $usuario->save();
        //debemos retornar a index usuarios
        return redirect()->route('admin.usuarios.index')
        ->with('mensaje','Usuario Actualizado correctamente!!')
        ->with('icono','success');
    }
    public function confirmDelete($id){
        $usuario = User::findOrFail($id);
        return view('admin.usuarios.delete', compact('usuario'));
    }
    public function destroy($id){
        User::destroy($id);

        return redirect()->route('admin.usuarios.index')
        ->with('mensaje','Usuario Eliminado correctamente!!')
        ->with('icono','success');
    }




    
}
