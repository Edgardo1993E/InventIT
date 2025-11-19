@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-4">
            <div class="card card-outline card-success">
              <div class="card-header">
                <h3 class="card-title">Editar Rol</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                         <form action="{{url('/admin/roles/'.$rol->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form group">
                                        <label for="">Nombre del Rol</label><b>*</b>
                                        <input type="text" value="{{$rol->name}}" name="name" class="form-control" required>
                                        @error('name')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>  
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/roles')}}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i>Cancelar</a>
                                        <button type="submit" class="btn btn-info"><i class="fas fa-save"></i>Actualizar</button>
                                    </div>
                                </div>
                            </div>  
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection