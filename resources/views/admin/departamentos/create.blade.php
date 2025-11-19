@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title" style="color: #24acd0">Ingrese los datos de nuevo departamento</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/departamentos/create')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Nombre Dpto. </label><b>*</b>
                                        <input type="text" value="{{old('nombre')}}" name="nombre" class="form-control" required>
                                        @error('nombre')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>  
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Tipo</label><b>*</b>
                                        <select name="tipo" id="tipo" class="form-control" >
                                            <option value="Administrativo" >Administrativo</option>
                                            <option value="Hospitalizacion" >Hospitalizacion</option>
                                         </select>
                                        @error('tipo')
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
                                        <a href="{{url('admin/departamento')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-info">Registrar dpto.</button>
                                    </div>
                                </div>
                            </div> 
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection