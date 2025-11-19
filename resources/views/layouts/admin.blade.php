<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>InventIT</title>
   <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="{{url('https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback')}}">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{url('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url('dist/css/adminlte.min.css?v=3.2.0')}}">
   <!-- Iconos-->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> 
  
   <!-- jQuery -->
   <script src="{{url('plugins/jquery/jquery.min.js')}}"></script>
   <!-- sweetAlert2 -->
   <script src="{{url('https://cdn.jsdelivr.net/npm/sweetalert2@11')}}"></script>
   <!-- DataTables -->
   <link rel="stylesheet" href="{{url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
   <link rel="stylesheet" href="{{url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
   <link rel="stylesheet" href="{{url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
   <!-- Select2-->
   <link rel="stylesheet" href="{{url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css')}}" />
   <!-- calendar-->
   <script src="{{url('https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js')}}"></script>
   <script src="{{url('fullcalendar/es.global.js')}}"></script>
   
  
<script src="{{url('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{url('https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css')}}" />

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{url('/admin')}}" class="nav-link">Sistema de inventarios IT</a>
      </li>
     
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
     
    </ul>
  </nav>
  <!-- /.navbar -->
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('admin/')}}" class="brand-link">
      <img src="{{url('dist/img/pc.png')}}" alt="" class="brand-image img-circle" style="height: 40px; width: 40px; object-fit: cover;">
      <span class="brand-text font-weight-light">InventIT</span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
       
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div>
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item" >
            <a href="/admin/usuarios" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon fas bi bi-people-fill"></i>
              <p>
                Usuarios
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item" >
                <a href="{{url('/admin/usuarios/create')}}" class="nav-link ">
                  <i class="bi bi-person-add"></i>
                  <p>   Nuevo Usuario        </p>
                </a>
              </li>
              <li class="nav-item" >
                <a href="{{url('/admin/usuarios')}}" class="nav-link">
                  <i class="bi bi-person-check-fill"></i>
                  <p>Listado de Usuarios</p>
                </a>
              </li>
            </ul>
          </li>
           <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-person-video2"></i>
              <p>
                Empleados
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/empleados/create" class="nav-link ">
                  <i class="bi bi-file-earmark-person-fill"></i>
                  <p>  Nuevo Empleado </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/empleados" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Listado de Empleados</p>
                </a>
              </li>

            </ul>
          </li>
                    
          <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-building-fill"></i>
              <p>
                Departamentos
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/departamentos/create" class="nav-link ">
                  <i class="bi bi-file-earmark-person-fill"></i>
                  <p>   Nuevo Depto        </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/departamentos" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Listado de Depto</p>
                </a>
              </li>

            </ul>
          </li>
            <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-upc"></i>
              <p>
                Marcas
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/marcas/create" class="nav-link ">
                  <i class="bi bi-file-earmark-person-fill"></i>
                  <p>   Nueva Marca     </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/marcas" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Listado de Marcas</p>
                </a>
              </li>

            </ul>
          </li>
           <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-gear-fill"></i>
              <p>
                Roles
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/roles/create" class="nav-link ">
                  <i class="bi bi-file-earmark-person-fill"></i>
                  <p>   Nuevo Rol     </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/roles" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Listado de Roles</p>
                </a>
              </li>

            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-pc-display"></i>
              <p>
                Equipos Informaticos
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/equipos/create" class="nav-link ">
                  <i class="bi bi-pc-display-horizontal"></i>
                  <p>Nuevo Equipo</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/equipos" class="nav-link">
                  <i class="bi bi-menu-down"></i>
                  <p>Listado de Equipos</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="/admin/equipos/reportes" class="nav-link">
                  <i class="bi bi-file-earmark-word"></i>
                  <p>Ingreso de Informacion Office</p>
                </a>
              </li>
               <li class="nav-item">
                <a href="/admin/equipos/reportes" class="nav-link">
                  <i class="bi bi-filetype-xlsx"></i>
                  <p>Generar Listado de Equipos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/equipos/programarManto" class="nav-link">
                  <i class="bi bi-menu-down"></i>
                  <p>Programar Manto</p>
                </a>
              </li>
            </ul>
            <li class="nav-item">
            <a href="#" class="nav-link active" style="background-color:#2471a3 ">
              <i class="nav-icon bi bi-building-fill"></i>
              <p>
                Equipos Redes
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="/admin/redes/create" class="nav-link ">
                  <i class="bi bi-file-earmark-person-fill"></i>
                  <p> Nuevo Equipo </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/redes" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Listado de Equipos de redes</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/redes/listadoEquipos" class="nav-link">
                  <i class="bi bi-person-vcard"></i>
                  <p>Agregar datos de redes en equipos</p>
                </a>
              </li>

            </ul>
          </li>
          </li>
            <li class="nav-item">
            <a  href="{{ route('logout') }}" class="nav-link" style="background-color: #C70039"  onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
              <i class="nav-icon fas bi bi-door-closed"></i>
              <p>
                Cerrar Sesion               
              </p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
          </form>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
      @if( (($message = Session::get('mensaje')) && ($icono = Session::get('icono'))) )
        <script>
            Swal.fire({
                icon: "{{$icono}}",
                title: "{{$message}}",
                showConfirmButton: false,
                timer: 4500
              });
      </script>
    @endif
  <div class="content-wrapper">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        @yield('content')
      </div>
    </div>
   </div>
  </div>
  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      
    </div>
    <!-- Default to the left -->
    <strong>Copyright  Ing. Edgardo Flores  &copy; 2025 </strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<script>
     function formatearCodigo(input) {
            let valor = input.value.replace(/\D/g, ''); // Elimina letras y símbolos
            valor = valor.slice(0, 9); // máximo 8 dígitos sin contar el guion
            if (valor.length > 8) {
                input.value = valor.slice(0, 8) + '-' + valor.slice(8);
            } else {
                input.value = valor;
            }
        }

       
        function soloNumeros(e) {
            const charCode = e.which ? e.which : e.keyCode;
            // Permitir solo números (0-9)
            return charCode >= 48 && charCode <= 57;
        }
        function soloNumerosTel(e) {
            const charCode = e.which ? e.which : e.keyCode;
            // Permitir solo números (0-9)
            return charCode >= 48 && charCode <= 57;
        }
</script>
    <script>
        var $sexojb = $("#sexo");
        $sexojb.select2();
         var $tipojb = $("#tipo");
        $tipojb.select2();
        var $marca = $("#marca_id");
        $marca.select2();
        var $tipo = $("#tipo_id");
        $tipo.select2();
        var $tipo = $("#depto_id");
        $tipo.select2();
    </script>

      <script>

      document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: 'dayGridMonth',
          locale: 'es',
          events: [
            {
               title: '10:00 - 12:00 - Emergencia',
              start: '2025-07-17',
              end: '2025-07-17',
              //color: 'blue'
            },
             {
               title: '10:00 - 12:00 - Cirugia',
              start: '2025-07-18',
              end: '2025-07-18',
              //color: 'blue'
            }
             
        ]          
        });
        calendar.render();
      });

    </script>

<!-- Bootstrap 4 -->
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{url('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/jszip/jszip.min.js')}}"></script>
<script src="{{url('plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{url('plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{url('dist/js/adminlte.min.js?v=3.2.0')}}"></script>

</body>
</html>
