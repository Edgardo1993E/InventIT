@extends('layouts.admin')
@section('content')
    <div class="row">
                     <h5 style="color: #24acd0">Bienvenido: {{ Auth::user()->name }}</h5>    
    </div>
    <hr>
    
    <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title" style="color: #108637">Equipos En Inventario</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
 
                          <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-info">
                              <div class="inner">
                                <h3>{{$total_equipos}}</h3>

                                <p>Total de Equipos Registrados</p>
                              </div>
                              <div class="icon" style="color: aliceblue">
                                <i class="bi bi-pc"></i>
                              </div>
                              <a href="{{url('admin/equipos')}}" class="small-box-footer">Mas info. <i class="bi bi-pc"></i></a>
                            </div>
                          </div>
                          <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-secondary">
                          <div class="inner">
                            <h3>{{$total_pc}}</h3>

                            <p>Total Computadora</p>
                          </div>
                          <div class="icon" style="color: aliceblue">
                            <i class="bi bi-pc-display"></i>
                          </div>
                          <a href="{{url('admin/equipos?tipo=Computadora')}}" class="small-box-footer">Mas info. <i class="bi bi-pc-display"></i></a>
                        </div>
                      </div>
                          <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-secondary">
                              <div class="inner">
                                <h3>{{$total_laptops}}</h3>

                                <p>Total de Laptops</p>
                              </div>
                              <div class="icon" style="color: aliceblue">
                                <i class="bi bi-laptop"></i>
                              </div>
                              <a href="{{url('admin/equipos?tipo=Laptop')}}" class="small-box-footer">Mas info. <i class="bi bi-laptop"></i></a>
                            </div>
                          </div>
  
                          <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-secondary">
                              <div class="inner">
                                <h3>{{$total_tablets}}</h3>

                                <p>Total Tablets</p>
                              </div>
                              <div class="icon" style="color: aliceblue">
                                <i class="bi bi-tablet" href="{{url('admin/equipos?tipo=Tablet')}}"></i>
                              </div>
                              <a href="{{url('admin/equipos?tipo=Tablet')}}" class="small-box-footer">Mas info. <i class="bi bi-tablet"></i></a>
                            </div>
                          </div>
              
                      
                      <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-secondary">
                          <div class="inner">
                            <h3>{{$total_impresor}}</h3>

                            <p>Total Impresores</p>
                          </div>
                          <div class="icon" style="color: aliceblue">
                            <i class="bi bi-printer-fill"></i>
                          </div>
                          <a href="{{url('admin/equipos?tipo=Impresor')}}" class="small-box-footer">Mas info. <i class="bi bi-pc-display"></i></a>
                        </div>
                      </div>
                      <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-secondary">
                          <div class="inner">
                            <h3>{{$total_ups}}</h3>

                            <p>Total UPS</p>
                          </div>
                          <div class="icon" style="color: aliceblue">
                            <i class="bi bi-battery-charging"></i>
                          </div>
                          <a href="{{url('admin/equipos?tipo=UPS')}}" class="small-box-footer">Mas info. <i class="bi bi-pc-display"></i></a>
                        </div>
                      </div>
                    
                    </div>

              </div>
              <!-- /.card-body -->
    </div>
    <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title" style="color: #1e10bf">Existencias SIS/HNSR</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                    <div class="row">
 
                          <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-primary">
                              <div class="inner">
                                <h3>{{$total_sis}}</h3>

                                <p>Total de equipos SIS</p>
                              </div>
                              <div class="icon" style="color: aliceblue">
                                <i class="bi bi-asterisk"></i>
                              </div>
                              <a href="{{url('admin/equipos')}}" class="small-box-footer">Mas info. <i class="bi bi-asterisk"></i></a>
                            </div>
                          </div>
  
                          <div class="col-lg-3 col-6">
                            <!-- small box -->
                            <div class="small-box bg-success">
                              <div class="inner">
                                <h3>{{$total_hnsr}}</h3>

                                <p>Total Equipos HNSR</p>
                              </div>
                              <div class="icon" >
                                <i class="bi bi-h-circle"></i>
                              </div>
                              <a href="{{url('admin/equipos')}}" class="small-box-footer">Mas info. <i class="bi bi-h-circle"></i></a>
                            </div>
                          </div>                    
                    </div>

              </div>
              <!-- /.card-body -->
    </div>
            
@endsection