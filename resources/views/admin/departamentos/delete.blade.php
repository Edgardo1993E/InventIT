@extends('layouts.admin')
@section('content')
    <div class="row">
          <h4>Admin: {{$depto->nombre}}</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-8">
            <div class="card card-danger">
              <div class="card-header">
                <h3 class="card-title">¿Esta seguro de eliminar el Tecnico?</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/departamentos',$depto->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Nombre Dpto</label><b></b>
                                        <p>{{$depto->nombre}}</p>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Tipo</label><b></b>
                                        <p>{{$depto->tipo}}</p>
                                    </div>
                                </div>                         
                            </div>                               
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/departamentos')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-danger">Eliminar Dpto</button>
                                    </div>
                                </div>
                            </div> 
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection