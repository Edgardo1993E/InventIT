@extends('layouts.admin')
@section('content')
    <div class="row">
          <h3>Modificacion de Admin: <b>{{$admin->nombres}} {{$admin->apellidos}}</b></h3>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-11">
            <div class="card card-outline card-success">
              <div class="card-header">
                <h3 class="card-title">Modificacion</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/administradores/'.$admin->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Nombre</label><b>*</b>
                                        <input type="text" value="{{$admin->nombres}}" name="nombres" class="form-control" required>
                                        @error('nombres')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>  
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Apellidos</label><b>*</b>
                                        <input type="text" value="{{$admin->apellidos}}" name="apellidos" class="form-control" required>
                                        @error('apellidos')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Dui</label><b>*</b>
                                        <input type="text" value="{{$admin->dui}}" name="dui" class="form-control" required maxlength="10"  oninput="formatearCodigo(this)" onkeypress="return soloNumeros(event)" >
                                        @error('dui')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                             <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Sexo</label><b>*</b>
                                        <select name="sexo" id="sexo" class="form-control" >
                                            <option value="Masculino" {{ old('sexo', $admin->sexo ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                            <option value="Femenino" {{ old('sexo', $admin->sexo ?? '') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                        </select>
                                        @error('sexo')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Telefono</label><b>*</b>
                                        <input type="text"  value="{{$admin->telefono}}" name="telefono" class="form-control" maxlength="8" required onkeypress="return soloNumerosTel(event)">
                                        @error('telefono')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                 </div>      
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form group">
                                        <label for="">Fecha nacimiento</label><b>*</b>
                                        <input type="date" value="{{$admin->fecha_nacimiento}}" name="fecha_nacimiento" class="form-control" required>
                                        @error('fecha_nacimiento')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                           
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Email</label><b>*</b>
                                        <input type="email" value="{{old('email')}}" name="email" class="form-control" >
                                        @error('email')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Password</label><b>*</b>
                                        <input type="password" value="{{old('password')}}" name="password" class="form-control" >
                                        @error('password')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Confirmar Password</label><b>*</b>
                                        <input type="password" value="{{old('password_confirmation')}}" name="password_confirmation" class="form-control" >
                                        @error('password_confirmation')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>                           
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/administradores')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-info">Registrar Admin</button>
                                    </div>
                                </div>
                            </div>  
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection