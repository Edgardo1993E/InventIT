@extends('layouts.admin')
@section('content')
    <div class="row">         
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-secondary" >
              <div class="card-header">
                <h3 class="card-title">Listado de Equipos Soporte Tecnico</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/equipos/create')}}" class="btn btn-default">Registrar Nuevo</a>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
               
                <table id="example1" class="table table-striped table-bordered table-hover table-sm" style="width: 100%;">
                    <thead style="background-color: white">
                      <tr>
                        <td style="text-alingn: center"><b>No</b></td>
                        <td style="text-alingn: center"><b>Inventario</b></td>
                        <td style="text-alingn: center"><b>Serie</b></td>
                        <td style="text-alingn: center"><b>Modelo</b></td>
                        <td style="text-alingn: center"><b>Dispositivo</b></td>
                        <td style="text-alingn: center"><b>Distribucion</b></td>
                        <td style="text-alingn: center"><b>Estado</b></td>
                        <td style="text-alingn: center"><b>Departamento</b></td>
                        <td style="text-alingn: center"><b>Observaciones</b></td>
                        <td style="text-alingn: center"><b>Acciones</b></td>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($equipos as $equipo )          
                        <tr>
                            <td style="text-alingn: center"> {{$loop->iteration}} </td>
                            <td> {{$equipo->inventario}}</td>
                            <td> {{$equipo->serie}}</td>
                            <td> {{$equipo->modelo}}</td>
                            <td> {{$equipo->TipoEquipo->tipo_equipo}}</td>
                             <td style="text-align: center"> 
                             @php
                                $cate = $equipo->categoria;
                                $bg = match($cate) {
                                  'HNSR' => 'bg-success',
                                  'SIS' => 'bg-primary',
                                  default => 'bg-secondary'
                                };
                             @endphp
                              <label class="text-white {{ $bg }}" style="width: 90%; display: block; font-size: 0.9em; border-radius: 50px; ">
                                
                                {{ $cate }}
                            </label>

                            </td>
                            <td style="text-align: center"> 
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
                              <label class="text-white {{ $bg }}" style="width: 100%; display: block; font-size: 0.9em; border-radius: 50px;">
                                
                                {{ $estado }}
                            </label>

                            </td>
                            <td> {{$equipo->departamento->nombre}}</td>
                            <td> {{$equipo->observaciones}}</td>
                            <td style="text-align: center"> <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{url('/admin/equipos/show/'.$equipo->id)}}"  class="btn btn-default btn-sm">Detalle <i class="bi bi-text-left"></i></a>
                                <a href="{{url('/admin/equipos/'.$equipo->id.'/edit')}}" class="btn btn-default btn-sm">Actualizar <i class="bi bi-pencil-square"></i></a>
                                <form action="{{url('/admin/equipos/'.$equipo->id) }}" method="post" id="miFormulario{{$equipo->id}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-default btn-sm" onclick="preguntar{{$equipo->id}}(event)">
                                            Eliminar <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <script>
                                    function preguntar{{$equipo->id}}(event){
                                        event.preventDefault();

                                        Swal.fire({
                                        title: "Desea eliminar este registro?",
                                        text: "",
                                        icon: "question",
                                        showCancelButton: true,
                                        confirmButtonColor: "#a5161d",
                                        denyButtonColor: "#270a0a",
                                        confirmButtonText: "Eliminar"
                                        }).then((result) => {
                                        if (result.isConfirmed) {
                                            document.getElementById('miFormulario{{$equipo->id}}').submit();
                                        }
                                        });
                                    }
                                </script>
                              </div></td>
                        </tr>
                        @endforeach 
                    </tbody>
                  </table>
                    <!-- Page specific script -->
                    <script>
                        $(function () {
                            $("#example1").DataTable({
                                "pageLength": 10,
                                "language": {
                                    "emptyTable": "No hay información",
                                    "info": "Mostrando START a END de TOTAL Equipos",
                                    "infoEmpty": "Mostrando 0 a 0 de 0 Empleado",
                                    "infoFiltered": "(Filtrado de MAX total Equipos)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "Mostrar MENU Equipos",
                                    "loadingRecords": "Cargando...",
                                    "processing": "Procesando...",
                                    "search": "Buscador:",
                                    "zeroRecords": "Sin resultados encontrados",
                                    "paginate": {
                                        "first": "Primero",
                                        "last": "Ultimo",
                                        "next": "Siguiente",
                                        "previous": "Anterior"
                                    }
                                },
                                "responsive": true, 
                                "lengthChange": true,
                                 "autoWidth": false,
                                    buttons: [
                                        {text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-default'},
                                        {text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-danger'},
                                        {text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-info'},
                                        {text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-success'},
                                        {text: '<i class="fas fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-warning'}
                                    ]
                            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
                        });
                    </script>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>    
   

    </div> 
@endsection