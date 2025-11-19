@extends('layouts.admin')
@section('content')
    <div class="row">
         
    </div>
    <hr>
    <div class="row">
        <div class="col-md-7">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Reportes Equipos</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>               
                 </div>
                <div class="card-body">
                    <a href="{{url('/admin/equipos/pdf')}}" target="_blank"  class="btn btn-info"><i class="bi bi-printer">  Listado de equipos</i></a>
                </div> 
            </div>
        </div>
    </div>

@endsection