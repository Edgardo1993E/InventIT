@extends('layouts.admin')
@section('content')

    <div class="row">
          
    </div>

    <br>

    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-info" >
              <div class="card-header">
                <h3 class="card-title">Rol Registrados</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" >
                        <a href="{{url('admin/roles/create')}}" class="btn btn-secondary">Registrar Nuevo</a>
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
                        <td style="text-alingn: center"><b>Nombre del Rol</b></td>
                        <td style="text-alingn: center"><b>Acciones</b></td>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $rol )          
                        <tr>
                            <td style="text-alingn: center"> {{$loop->iteration}} </td>
                            <td> {{$rol->name}}</td>
                            <td style="text-align: center">
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <a href="{{url('/admin/roles/'.$rol->id.'/edit')}}" class="btn btn-default btn-sm"><i class="bi bi-pencil"> Editar</i></a>
                                    <form action="{{url('/admin/roles/'.$rol->id) }}" method="post" id="miFormulario{{$rol->id}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-default btn-sm" onclick="preguntar{{$rol->id}}(event)">
                                            <i class="fas fa-trash"></i>Eliminar
                                        </button>
                                    </form>
                                </div>
                                <script>
                                    function preguntar{{$rol->id}}(event){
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
                                            document.getElementById('miFormulario{{$rol->id}}').submit();
                                        }
                                        });
                                    }
                                </script>
                            </td>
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
                                    "info": "Mostrando START a END de TOTAL Marcas",
                                    "infoEmpty": "Mostrando 0 a 0 de 0 Marca",
                                    "infoFiltered": "(Filtrado de MAX total Marcas)",
                                    "infoPostFix": "",
                                    "thousands": ",",
                                    "lengthMenu": "Mostrar MENU Marcas",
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