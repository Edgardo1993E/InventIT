@extends('layouts.admin')
@section('content')
<div class="row">
    <br>
</div>
<form action="{{url('/admin/redes/create')}}" method="POST">
 @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c"><span class="bi bi-file-text-fill">  </span>  &nbsp;&nbsp;Registro de Equipos de Redes</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                    <div class="card-body">
                        
                            <div class="row">
                               <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
                                        <label for="">Inventario:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-receipt"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('inventario')}}" name="inventario" class="form-control" placeholder="Inventario" required>
                                        </div>
                                        @error('inventario')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div> 
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Serie del Equipo:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('serie')}}" name="serie" class="form-control" placeholder="Serie" required>
                                        </div>
                                        @error('serie')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 

                            </div>
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Modelo del Equipo :</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-hdd-fill"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('modelo')}}" name="modelo" class="form-control" placeholder="Modelo" required>
                                        </div>
                                        @error('modelo')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Estado del equipo</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-exclamation-triangle"></i></span>
                                            </div>                                                                                     
                                            <select name="estado" id="estado" class="form-control" required>
                                                <option value="">Seleccione el Estado...</option>
                                                <option value="Nuevo Ingreso">Nuevo Ingreso</option> 
                                                <option value="Funcionando">Funcionando</option> 
                                                <option value="Defectuoso">Defectuoso</option> 
                                                <option value="Descargo">Descargo</option> 
                                                <option value="En Mantenimiento">En Mantenimiento</option>

                                            </select>
                                        </div>
                                        @error('estado')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
 
                            </div>
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Observaciones del Equipo :</label><b></b>
                                        <div class="input-group mb-6">
                                        <textarea name="observaciones" id="observaciones" class="form-control">

                                        </textarea>
                                        </div>
                                        @error('observaciones')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Fecha de ingreso:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                            </div>                                                                                     
                                           <input type="date" value="{{old('fecha_ingreso')}}" name="fecha_ingreso" class="form-control"  required>
                                        </div>
                                        @error('fecha_ingreso')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Categoria del equipo</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-list-ol"></i></span>
                                            </div>                                                                                     
                                            <select name="categoria" id="categoria" class="form-control" required>
                                                <option value="">Seleccione el categoria...</option>
                                                <option value="SIS">SIS</option> 
                                                <option value="HNSR">HNSR</option> 
                                            </select>
                                        </div>
                                        @error('categoria')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
                            </div>
                                <div class="row">
                                        <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Marca del Equipo</label><b>*</b>
                                            <div class="input-group mb-3">                                                                                 
                                                <select name="marca_id" id="marca_id" class="form-control" required>
                                                    <option value="">Seleccione una marca...</option>
                                                    @foreach($marcas as $marca)
                                                        <option value="{{$marca->id}}">{{$marca->nombre}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('marca_id')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div> 
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Departamento Asignado</label><b>*</b>
                                        <div class="input-group mb-3">                                                                                 
                                            <select name="depto_id" id="depto_id" class="form-control" required>
                                                <option value="">Seleccione Dpto...</option>
                                                @foreach($dptos as $dp)
                                                    <option value="{{$dp->id}}">{{$dp->nombre}} - {{$dp->tipo}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('depto_id')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                    </div> 
                                </div>
                                <div class="row">
                                        <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Tipo Dispositivo</label><b>*</b>
                                            <div class="input-group mb-3">                                                                                 
                                                <select name="tipo_id" id="tipo_id" class="form-control" required>
                                                    <option value="">Seleccione Dispositivo...</option>
                                                    @foreach($tipos as $tipo)
                                                        <option value="{{$tipo->id}}">{{$tipo->tipo_equipo}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('tipo_id')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div> 
                                </div>
                          </div>
                     </div>
                 </div>    
        <div class="col-md-6">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c"><span class="bi bi-pc-display">  </span>  &nbsp;&nbsp;Datos de Hardware</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Procesador del equipo:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-cpu"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('procesador')}}" name="procesador" class="form-control" placeholder="procesador" required>
                                        </div>
                                        @error('procesador')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div> 
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Memoria Ram del Equipo:</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-pci-card"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('ram')}}" name="ram" class="form-control" placeholder="RAM" required>
                                        </div>
                                        @error('ram')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Almacenamiento del Equipo :</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-hdd-fill"></i></span>
                                            </div>                                                                                     
                                           <input type="text" value="{{old('almacenamiento')}}" name="almacenamiento" class="form-control" placeholder="almacenamiento" required>
                                        </div>
                                        @error('almacenamiento')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div> 
                            </div>
                            
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Tipo de almacenamiento equipo</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-menu-button-wide"></i></span>
                                            </div>                                                                                     
                                            <select name="tipo_almacenamiento" id="tipo_almacenamiento" class="form-control select2" required>
                                                <option value="">Seleccione tipo almacenamiento...</option>
                                                <option value="HDD">HDD</option> 
                                                <option value="SSD SATA">SSD SATA</option> 
                                                <option value="SSD M.2 SATA">SSD M.2 SATA</option> 
                                                <option value="SSD M.2 NVME">SSD M.2 NVME</option> 
                                                <option value="SSD PCIe">SSD PCIe</option> 
                                                <option value="U.2 NVMe">U.2 NVMe</option> 
                                                <option value="eMMC">eMM</option> 
                                                <option value="SSHD">SSHD</option> 
                                                <option value="Tarjeta SD">Tarjeta SD</option> 
                                                <option value="NAS">NAS</option> 
                                                <option value="SAN">SAN</option> 
                                                <option value="RAID">RAID</option> 
                                                <option value="Almacenamiento en la Nube">Almacenamiento en la Nube</option> 
                                                <option value="N/A">N/A</option> 
                                            </select>
                                        </div>
                                        @error('tipo_almacenamiento')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
                            </div>                        
                    </div>
                </div>
            <div class="col-md-13">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c"><span class="bi bi-windows">  </span>  &nbsp;&nbsp;Datos de Sistema Operativo</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>               
                </div>
                <div class="card-body">                       
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Sistema Operativo</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-windows"></i></span>
                                            </div>                                                                                     
                                            <select name="nombre_sistema" id="nombre_sistema" class="form-control" required>
                                                    <option value="">Seleccione Sistema Operativo...</option>
                                                    @foreach($sistemas as $sistema)
                                                        <option value="{{$sistema->nombre_sistema}}">{{$sistema->nombre_sistema}}</option>
                                                    @endforeach
                                                </select>
                                        </div>
                                        @error('nombre_sistema')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Estado de la Licencia</label><b>*</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="bi bi-toggles"></i></span>
                                            </div>                                                                                     
                                            <select name="estado_s" id="estado_s" class="form-control select2" required>
                                                <option value="">Seleccione Estado...</option>
                                                <option value="Activado">Activado</option> 
                                                <option value="Desactivado">Desactivado</option> 
                                                <option value="N/A">N/A</option> 
                                            </select>
                                        </div>
                                        @error('estado_s')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>  
                            </div>
                             <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form group">
                                        <a href="{{url('admin/equipos')}}" class="btn btn-default"><i class="fas fa-arrow-left"></i> Cancelar</a>
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                                    </div>
                                </div>
                            </div>
                        
                    </div>
                </div>
        </div>
    </div>


   </div>     
    
</form>
@endsection