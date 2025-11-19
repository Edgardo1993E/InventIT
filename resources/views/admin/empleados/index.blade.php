@extends('layouts.admin')
@section('content')

    <div class="row">
          
    </div>

    <br>

    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-info" >
              <div class="card-header">
                <h3 class="card-title">Listado de Empleados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/empleados/create')}}" class="btn btn-info">Registrar Nuevo</a>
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
                        <td style="text-alingn: center"><b>Nombre Completo</b></td>
                        <td style="text-alingn: center"><b>Dui</b></td>
                        <td style="text-alingn: center"><b>Sexo</b></td>
                        <td style="text-alingn: center"><b>Telefono</b></td>
                        <td style="text-alingn: center"><b>Fecha nacimiento</b></td>
                        <td style="text-alingn: center"><b>Acciones</b></td>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($empleados as $empleado )          
                        <tr>
                            <td style="text-alingn: center"> {{$loop->iteration}} </td>
                            <td> {{$empleado->nombres}} {{$empleado->apellidos}}</td>
                            <td> {{$empleado->dui}} </td>
                            <td> {{$empleado->sexo}} </td>
                            <td> {{$empleado->telefono}} </td>
                            <td> {{$empleado->fecha_nacimiento}} </td>
                            <td style="text-align: center"> <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{url('/admin/empleados/show/'.$empleado->id)}}"  class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{url('/admin/empleados/'.$empleado->id.'/edit')}}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{url('/admin/empleados/'.$empleado->id) }}" method="post" id="miFormulario{{$empleado->id}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="preguntar{{$empleado->id}}(event)">
                                            <i class="fas fa-trash"></i>Eliminar
                                        </button>
                                    </form>
                                </div>
                                <script>
                                    function preguntar{{$empleado->id}}(event){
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
                                            document.getElementById('miFormulario{{$empleado->id}}').submit();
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
                                "pageLength": 20,
                                "language": {
                                    "emptyTable": "No hay información",
                                    "info": "Mostrando START a END de TOTAL Empleado",
                                    "infoEmpty": "Mostrando 0 a 0 de 0 Empleado",
                                    "infoFiltered": "(Filtrado de MAX total Empleados)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "Mostrar MENU Empleados",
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