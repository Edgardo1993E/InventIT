@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-7">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c">Datos Empleado</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Nombre de Empleado</label>
                                        <p>{{$empleado->nombres}} {{$empleado->apellidos}}</p>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Rol del Empelado</label>
                                        <p>{{$empleado->user->roles->pluck('name')->implode(', ')}}</p>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">DUI:</label>
                                        <p>{{$empleado->dui}}</p>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Sexo de Empleado:</label>
                                        <p>{{$empleado->sexo}}</p>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Telefono de Empleado:</label>
                                        <p>{{$empleado->telefono}}</p>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Facha de nacimiento:</label>
                                        <p>{{$empleado->fecha_nacimiento}}</p>
                                    </div>
                               </div>
                            </div>
                            <hr>
                         <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <label for="">Correo :</label>
                                        <p>{{$empleado->user->email}}</p>
                                    </div>
                               </div>
                            </div>
                             <hr>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form group">
                                        <a href="{{url('admin/empleados')}}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Regresar</a>

                                    </div>
                                </div>
                                
                            </div>
                        </div>
                </div>
          </div>
    </div>

@endsection