@extends('layouts.admin')
@section('content')
<div class="row">
    <br>
</div>
<form action="{{url('/admin/equipos/'.$equipo->id)}}" method="POST">
  @csrf
   @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-outline card-secondary">
              <div class="card-header">
                <h3 class="card-title" style="color: #2f393c"><span class="bi bi-file-text-fill">  </span>  &nbsp;&nbsp;Editar Dato de Equipo</h3>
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
                                           <input type="text" value="{{old('inventario', $equipo->inventario)}}" name="inventario" class="form-control" placeholder="Inventario" required>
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
                                           <input type="text" value="{{old('serie', $equipo->serie)}}" name="serie" class="form-control" placeholder="Serie" required>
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
                                           <input type="text" value="{{old('modelo', $equipo->modelo)}}" name="modelo" class="form-control" placeholder="Modelo" required>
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
                                                <option value="Nuevo Ingreso" {{ old('estado', $equipo->estado ?? '') == 'Nuevo Ingreso' ? 'selected' : '' }}>Nuevo Ingreso</option>
                                                <option value="Funcionando" {{ old('estado', $equipo->estado ?? '') == 'Funcionando' ? 'selected' : '' }}>Funcionando</option>
                                                <option value="Defectuoso" {{ old('estado', $equipo->estado ?? '') == 'Defectuoso' ? 'selected' : '' }}>Defectuoso</option>
                                                <option value="Descargo" {{ old('estado', $equipo->estado ?? '') == 'Descargo' ? 'selected' : '' }}>Descargo</option>
                                                <option value="En Mantenimiento" {{ old('estado', $equipo->estado ?? '') == 'En Mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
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
                                            {{$equipo->observaciones}}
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
                                           <input type="date" value="{{old('fecha_ingreso',$equipo->fecha_ingreso)}}" name="fecha_ingreso" class="form-control"  required>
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
                                                <option value="SIS" {{ old('estado', $equipo->categoria ?? '') == 'SIS' ? 'selected' : '' }}>SIS</option>
                                                <option value="HNSR" {{ old('estado', $equipo->categoria ?? '') == 'HNSR' ? 'selected' : '' }}>HNSR</option>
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
                                                     <option value="{{ $marca->id }}"{{ $marca->nombre == $equipo->marca->nombre ? 'selected' : '' }}>
                                                        {{ $marca->nombre }}
                                                     </option>   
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
                                                    <option value="{{ $dp->id }}"{{ $dp->nombre == $equipo->departamento->nombre ? 'selected' : '' }}>
                                                        {{ $dp->nombre }}
                                                     </option> 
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
                                                        <option value="{{ $tipo->id }}"{{ $tipo->tipo_equipo == $equipo->TipoEquipo->tipo_equipo ? 'selected' : '' }}>
                                                        {{ $tipo->tipo_equipo }}
                                                        </option>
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
                                           <input type="text" value="{{old('procesador',$dequipo->procesador)}}" name="procesador" class="form-control" placeholder="procesador" required>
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
                                           <input type="text" value="{{old('ram',$dequipo->ram)}}" name="ram" class="form-control" placeholder="RAM" required>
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
                                           <input type="text" value="{{old('almacenamiento',$dequipo->almacenamiento)}}" name="almacenamiento" class="form-control" placeholder="almacenamiento" required>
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
                                                 <option value="HDD" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'HDD' ? 'selected' : '' }}>HDD</option>
                                                 <option value="SSD SATA" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SSD SATA' ? 'selected' : '' }}>SSD SATA</option>
                                                 <option value="SSD M.2 SATA" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SSD M.2 SATA' ? 'selected' : '' }}>SSD M.2 SATA</option>
                                                 <option value="SSD M.2 NVME" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SSD M.2 NVME' ? 'selected' : '' }}>SSD M.2 NVME</option>
                                                 <option value="SSD PCIe" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SSD PCIe' ? 'selected' : '' }}>SSD PCIe</option>
                                                 <option value="U.2 NVMe" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'U.2 NVMe' ? 'selected' : '' }}>U.2 NVMe</option>
                                                 <option value="eMMC " {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'eMMC' ? 'selected' : '' }}>eMMC</option>
                                                 <option value="SSHD" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SSHD' ? 'selected' : '' }}>SSHD</option>
                                                 <option value="Tarjeta SD" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'Tarjeta SD' ? 'selected' : '' }}>Tarjeta SD</option>
                                                 <option value="NAS " {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'NAS ' ? 'selected' : '' }}>NAS </option>
                                                 <option value="SAN " {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'SAN ' ? 'selected' : '' }}>SAN </option>
                                                 <option value="RAID " {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'RAID ' ? 'selected' : '' }}>RAID </option>
                                                 <option value="Almacenamiento en la Nube" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'Almacenamiento en la Nube' ? 'selected' : '' }}>Almacenamiento en la Nube</option>
                                                 <option value="N/A" {{ old('tipo_almacenamiento', $dequipo->tipo_almacenamiento ?? '') == 'N/A' ? 'selected' : '' }}>N/A</option>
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
                                                    <option value="{{$sistema->nombre_sistema}}"{{ $sistema->nombre_sistema == $sistemao->sistema_operativo ? 'selected' : '' }}>
                                                        {{ $sistema->nombre_sistema }}
                                                    </option>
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
                                                 <option value="Activado" {{ old('estado_s', $sistemao->estado ?? '') == 'Activado' ? 'selected' : '' }}>Activado</option>
                                                 <option value="Desactivado" {{ old('estado_s', $sistemao->estado ?? '') == 'Desactivado' ? 'selected' : '' }}>Desactivado</option>
                                                 <option value="N/A" {{ old('estado_s', $sistemao->estado ?? '') == 'N/A' ? 'selected' : '' }}>N/A</option>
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