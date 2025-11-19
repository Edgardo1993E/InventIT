@extends('layouts.admin')
@section('content')
    <div class="row">
          <h1>Registro de Administrador</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title">Datos de Administrador</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Nombres</label><b>*</b>
                                        <p>{{$admin->nombres}}</p>
                                    </div>
                                </div> 
                            </div>  
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Apellidos</label><b>*</b>
                                        <p>{{$admin->apellidos}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Dui</label><b>*</b>
                                        <p>{{$admin->dui}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Telefono</label><b>*</b>
                                       <p>{{$admin->telefono}}</p>
                                    </div>
                                </div>      
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Sexo</label><b>*</b>
                                        <p>{{$admin->sexo}}</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/administradores')}}" class="btn btn-secondary">Cancelar</a>
                                    </div>
                                </div>
                            </div> 
                        </div>
                </div>
          </div>
    </div>

@endsection