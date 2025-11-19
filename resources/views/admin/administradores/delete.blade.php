@extends('layouts.admin')
@section('content')
    <div class="row">
          <h4>Admin: {{$admin->nombres}} {{$admin->apellidos}}</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-8">
            <div class="card card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Esta seguro de eliminar el Admin?</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/administradores',$admin->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Nombre medico</label><b></b>
                                        <p>{{$admin->nombres}} {{$admin->apellidos}}</p>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">DUI</label><b></b>
                                        <p>{{$admin->dui}}</p>
                                    </div>
                                </div>                         
                            </div>    
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Sexo</label><b></b>
                                        <p>{{$admin->sexo}}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Telefono</label><b></b>
                                        <p>{{$admin->telefono}}</p>
                                    </div>
                                </div>                       
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Fecha Nacimiento</label><b></b>
                                        <p>{{$admin->fecha_nacimiento}}</p>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/administradores')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-danger">Eliminar Medico</button>
                                    </div>
                                </div>
                            </div> 
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection