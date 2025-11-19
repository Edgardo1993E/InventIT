@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c">Editar Empleado</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/empleados/'.$empleado->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Nombres de Empleado</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('nombres', $empleado->nombres)}}" name="nombres" class="form-control" placeholder="Ingrese" required>
                                        </div>
                                        @error('nombres')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Apellidos de Empleado</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('apellidos' , $empleado->apellidos)}}" name="apellidos" class="form-control" required>
                                        </div>
                                        @error('nombres')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div> 
                            <div class="row">
                                    <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Nombre del rol</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-gear-fill"></i></span>
                                            </div>                                                                                     
                                            <select name="rol" id="" class="form-control">
                                                <option value="">Seleccione un rol...</option>
                                                @foreach($roles as $rol)
                                                    <option value="{{ $rol->name }}"{{ $rol->name == $empleado->user->roles->pluck('name')->implode(', ') ? 'selected' : '' }}>
                                                        {{ $rol->name }}
                                                    </option>      
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('rol')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            <div class="row">
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Numero de DUI:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-person-vcard-fill"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('dui', $empleado->dui)}}" name="dui" class="form-control" oninput="formatearCodigo(this)" onkeypress="return soloNumeros(event)" required>
                                        </div>
                                        @error('dui')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                 
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Sexo del Empleado</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-file-earmark-person"></i></span>
                                            </div>                                                                                     
                                            <select name="sex" id="sex" class="form-control">
                                                <option value="">Seleccione el Sexo...</option>
                                            <option value="Femenino" {{ old('sex', $empleado->sexo ?? '') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                            <option value="Masculino" {{ old('sex', $empleado->sexo ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>                                       
                                            </select>
                                        </div>
                                        @error('sex')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Telefono:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('telefono', $empleado->telefono)}}" maxlength="8" onkeypress="return soloNumerosTel(event)" name="telefono" class="form-control" required>
                                        </div>
                                        @error('telefono')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                 
                            </div>
                            <div class="row">
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Fecha de Nacimiento:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>                                                                                     
                                           <input type="date" value="{{old('fecha_nacimiento',$empleado->fecha_nacimiento)}}" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" required min="1900-01-01"  max="{{ date('Y-m-d') }}">
                                        </div>
                                        @error('fecha_nacimiento')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Ingrese Correo:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-envelope-at-fill"></i></span>
                                            </div>                                                                                     
                                            <input type="email" value="{{old('email', $empleado->user->email)}}" name="email" class="form-control" required>
                                        </div>
                                        @error('email')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-md-4" >
                                    <div class="alert alert-secondary" role="alert">
                                         <i class="bi bi-exclamation-triangle-fill"></i>&nbsp;&nbsp;
                                            EL correo ingresado servira para acceder al Sistema y La contraseña es el DUI ingresado.
                                    </div>
                                </div>
                            </div>
                             <hr>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <a href="{{url('admin/empleados')}}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Cancelar</a>
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                                    </div>
                                </div>
                                
                            </div>
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection