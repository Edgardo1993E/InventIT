@extends('layouts.admin')
@section('content')
    <div class="row">
                       
    </div>
    <hr>
    
    <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title" style="color: #108637">Programar Mantenimiento</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                     <div id='calendar' ></div>
              </div>
          <!-- /.card-body -->
    </div>

            
@endsection