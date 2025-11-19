@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <br>
    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary" >
              <div class="card-header text-center" >
                <h3 class="card-title " style="color: #1778cd;"><b cent>Detalle del Equipo Informatico</b></h3>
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
                                        <label for="">Inventario:</label>
                                        <h4 >{{$equipo->inventario}}</h4>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Serie del Equipo:</label>
                                        <h5>{{$equipo->serie}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Modelo del Equipo:</label>
                                        <h5>{{$equipo->modelo}}</h5>
                                    </div>
                               </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Marca del Equipo:</label>
                                        <h5 >{{$equipo->marca->nombre}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Tipo de Equipo:</label>
                                        <h5>{{$equipo->TipoEquipo->tipo_equipo}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Departamento:</label>
                                        <h5 >{{$equipo->departamento->nombre}}</h5>
                                    </div>
                               </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Fecha Ingreso del Equipo:</label>
                                        <h5>{{$equipo->fecha_ingreso}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                    <div class="form group">
                                                @php
                                                    $estado = $equipo->estado;
                                                    $bg = match($estado) {
                                                    'Nuevo Ingreso' => 'bg-primary',
                                                    'Funcionando' => 'bg-success',
                                                    'Defectuoso' => 'bg-warning',
                                                    'Descargo' => 'bg-danger',
                                                    'En Mantenimiento' => 'bg-info',
                                                    default => 'bg-secondary'
                                                    };
                                                @endphp
                                                <label for="">Estado del Equipo:</label>
                                            <p class="text-white {{ $bg }}" style="width: 30%; display: block; font-size: 0.9em; text-align: center;">
                                                 {{ $estado }}
                                            </p>
                                    </div>
                               </div>
                                <div class="col-md-4">
                                        <div class="form group">
                                                    @php
                                                        $categoria = $equipo->categoria;
                                                        $bg = match($categoria) {
                                                        'SIS' => 'bg-primary',
                                                        'HNSR' => 'bg-success',
                                                        default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <label for="">Categoria:</label>
                                                <p class="text-white {{ $bg }}" style="width: 20%; display: block; font-size: 0.9em; text-align: center;">
                                                    {{ $categoria }}
                                                </p>
                                        </div>
                                 </div>
                               
                            </div>
                            <div class="row">
                                
                               <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Sistema Operativo:</label>
                                        <h5>{{$sistema->sistema_operativo}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-4">
                                     <div class="form group">
                                                    @php
                                                        $estadoSO = $sistema->estado;
                                                        $bg = match($estadoSO) {
                                                        'Activado' => 'bg-primary',
                                                        'Desactivado' => 'bg-danger',
                                                        default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <label for="">Estado del SItema Operativo:</label>
                                                <p class="text-white {{ $bg }}" style="width: 20%; display: block; font-size: 0.9em; text-align: center;">
                                                    {{ $sistema->estado }}
                                                </p>
                                        </div>
                               </div>
                            </div>
                            <br>
                                <hr>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form group">
                                            <a href="{{url('admin/equipos')}}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Regresar</a>

                                        </div>
                                    </div>                                 
                                
                                </div>
                        </div>
                </div>
        </div>
         <div class="col-md-12"> 
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title" style="color: #1778cd;"><b>Observaciones del Equipo</b></h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                        <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <label for="">Observaciones:</label>
                                        <p>{{$equipo->observaciones}}</p>
                                    </div>
                               </div>
                            </div>
                        </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <div class="col-md-12">
            <div class="card card-outline card-success" >
              <div class="card-header text-center" >
                <h3 class="card-title " style="color: #066927;"><b cent>Hardware del Equipo</b></h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Procesador:</label>
                                        <h4 >{{$dequipo->procesador}}</h4>
                                    </div>
                               </div>
                               <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Memoria RAM:</label>
                                        <h5>{{$dequipo->ram}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Modelo del Equipo:</label>
                                        <h5>{{$dequipo->almacenamiento}}</h5>
                                    </div>
                               </div>
                               <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Tipo Almacenamiento :</label>
                                        <h5>{{$dequipo->tipo_almacenamiento}}</h5>
                                    </div>
                               </div> 
                            </div>
                            <br>
                        </div>
                </div>
        </div>
    </div>

@endsection