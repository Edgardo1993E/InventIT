@extends('layouts.admin')
@section('content')
    <div class="row">
          <h3>Modificacion de Departamento: <b>{{$depto->nombre}}</b></h3>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-11">
            <div class="card card-outline card-success">
              <div class="card-header">
                <h3 class="card-title">Modificacion</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        <form action="{{url('/admin/departamentos/'.$depto->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Nombre</label><b>*</b>
                                        <input type="text" value="{{$depto->nombre}}" name="nombre" class="form-control" required>
                                        @error('nombre')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>  
                             <div class="row">
                                <div class="col-md-3">
                                    <div class="form group">
                                        <label for="">Sexo</label><b>*</b>
                                        <select name="tipo" id="tipo" class="form-control" >
                                            <option value="Administrativo" {{ old('tipo', $depto->tipo ?? '') == 'Administrativo' ? 'selected' : '' }}>Administrativo</option>
                                            <option value="Hospitalizacion" {{ old('tipo', $depto->tipo ?? '') == 'Hospitalizacion' ? 'selected' : '' }}>Hospitalizacion</option>
                                        </select>
                                        @error('sexo')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>    
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form group">
                                        <a href="{{url('admin/departamentos')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-info">Registrar Depto</button>
                                    </div>
                                </div>
                            </div>  
                        </form>
                    </div>
                </div>
          </div>
    </div>

@endsection