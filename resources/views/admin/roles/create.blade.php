@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title" style="color: #24acd0">Ingrese Nuevo Rol</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/roles/create')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Nombre del rol</label><b>*</b>
                                        <input type="text" value="{{old('name')}}" name="name" class="form-control" required>
                                        @error('name')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>  
                            <hr>
                            <br>                            
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/roles')}}" class="btn btn-default"><i class="fas fa-arrow-left"></i>Cancelar</a>
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i>Guardar</button>
                                    </div>
                                </div>
                            </div> 
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection