@extends('layouts.admin')
@section('content')

    <div class="row">
          
    </div>

    <br>

    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-secondary" >
              <div class="card-header">
                <h3 class="card-title">Deptos. Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/departamentos/create')}}" class="btn btn-default">Registrar Nuevo</a>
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
                        <td style="text-alingn: center"><b>Nombre Depto</b></td>
                        <td style="text-alingn: center"><b>Categoria</b></td>
                        <td style="text-alingn: center"><b>Acciones</b></td>
                      </tr>
                    </thead>
                    <tbody>
                        <?php $contador = 1; ?>
                        @foreach ($deptos as $dt )          
                        <tr>
                            <td style="text-alingn: center"> {{$contador++}} </td>
                            <td> {{$dt->nombre}}</td>
                            <td> {{$dt->tipo}} </td>
                            <td style="text-align: center"> <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="{{url('/admin/departamentos/'.$dt->id.'/edit')}}" class="btn btn-default btn-sm"><i class="bi bi-pencil"> Editar</i></a>
                                <a href="{{url('/admin/departamentos/'.$dt->id.'/confirm-delete')}}" class="btn btn-default btn-sm"><i class="bi bi-trash"> Eliminar</i></a>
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