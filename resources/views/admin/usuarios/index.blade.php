@extends('layouts.admin')
@section('content')

    <div class="row">
          
    </div>

    <br>

    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-info" >
              <div class="card-header">
                <h3 class="card-title">Usuarios Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/usuarios/create')}}" class="btn btn-info">Registrar Nuevo</a>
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
                        <td style="text-alingn: center"><b>Nombre</b></td>
                        <td style="text-alingn: center"><b>Email</b></td>
                        <td style="text-alingn: center"><b>Acciones</b></td>
                      </tr>
                    </thead>
                    <tbody>
                        <?php $contador = 1; ?>
                        @foreach ($usuarios as $usuario )          
                        <tr>
                            <td style="text-alingn: center"> {{$contador++}} </td>
                            <td> {{$usuario->name}} </td>
                            <td> {{$usuario->email}} </td>
                            <td style="text-align: center"> <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{url('/admin/usuarios/'.$usuario->id)}}"  class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{url('/admin/usuarios/'.$usuario->id.'/edit')}}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                <a href="{{url('/admin/usuarios/'.$usuario->id.'/confirm-delete')}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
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
                                    "info": "Mostrando START a END de TOTAL Usuarios",
                                    "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
                                    "infoFiltered": "(Filtrado de MAX total Usuarios)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "Mostrar MENU Usuarios",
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