@extends('layouts.admin')
@section('content')

    <div class="row">
          
    </div>

    <br>

    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-info" >
              <div class="card-header">
                <h3 class="card-title">Admin Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/administradores/create')}}" class="btn btn-info">Registrar Nuevo</a>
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
                        <?php $contador = 1; ?>
                        @foreach ($administradores as $admin )          
                        <tr>
                            <td style="text-alingn: center"> {{$contador++}} </td>
                            <td> {{$admin->nombres}} {{$admin->apellidos}}</td>
                            <td> {{$admin->dui}} </td>
                            <td> {{$admin->sexo}} </td>
                            <td> {{$admin->telefono}} </td>
                            <td> {{$admin->fecha_nacimiento}} </td>
                            <td style="text-align: center"> <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{url('/admin/administradores/'.$admin->id)}}"  class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{url('/admin/administradores/'.$admin->id.'/edit')}}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                <a href="{{url('/admin/administradores/'.$admin->id.'/confirm-delete')}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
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
                                    "info": "Mostrando START a END de TOTAL Administradores",
                                    "infoEmpty": "Mostrando 0 a 0 de 0 Administradores",
                                    "infoFiltered": "(Filtrado de MAX total Administradores)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "Mostrar MENU Administradores",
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
                                "responsive": true, "lengthChange": true, "autoWidth": false,
                                buttons: [{
                                    extend: 'collection',
                                    text: 'Reportes',
                                    orientation: 'landscape',
                                    buttons: [{
                                        text: 'Copiar',
                                        extend: 'copy',
                                    }, {
                                        extend: 'pdf'
                                    },{
                                        extend: 'csv'
                                    },{
                                        extend: 'excel'
                                    },{
                                        text: 'Imprimir',
                                        extend: 'print'
                                    }
                                    ]
                                },
                                    {
                                        extend: 'colvis',
                                        text: 'Visor de columnas',
                                        collectionLayout: 'fixed three-column'
                                    }
                                ],
                            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                        });
                    </script>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>    
   

    </div> 
@endsection