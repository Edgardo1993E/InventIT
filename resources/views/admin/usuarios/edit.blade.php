@extends('layouts.admin')
@section('content')
    <div class="row">
          <h3>Modificacion de usuario: <b>{{$usuario->name}}</b></h3>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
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
                        <form action="{{url('/admin/usuarios/'.$usuario->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <label for="">Nombre del usuario</label>
                                        <input type="text" value="{{$usuario->name}}" name="name" class="form-control" required>
                                        @error('name')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <label for="">Email del usuario</label>
                                        <input type="email" value="{{$usuario->email}}" name="email"  class="form-control" required>
                                        @error('email')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <label for="">Password</label>
                                        <input type="password" value="{{old('password')}}" name="password" class="form-control" >
                                        @error('password')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <label for="">Confirmar Password</label>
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
                                        <a href="{{url('admin/usuarios')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-success">Modificar Usuario</button>
                                    </div>
                                </div>
                            </div> 
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection