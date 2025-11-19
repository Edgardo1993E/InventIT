<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado Equipos por Departamento y Dispositivo</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 9pt;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #999;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #2471a3;
            color: #ffffff;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        h3 {
            background-color: #d9edf7;
            color: #31708f;
            padding: 6px;
            border-radius: 4px;
            font-size: 12pt;
            margin-top: 15px;
        }
        .device-title {
            background-color: #e0ebf5;
            font-weight: bold;
            text-align: left;
            padding-left: 5px;
        }
    </style>
</head>
<body>

<!-- Cabecera -->
<table style="border: none; margin-bottom: 20px;">
    <tr>
        <td style="width: 20%; border: none;">
            <img src="{{ public_path('dist/img/logosal.jpg') }}" alt="Logo SALUD" style="width: 120px;">
        </td>
        <td style="width: 60%; text-align: center; border: none;">
            <strong>HOSPITAL NACIONAL SAN RAFAEL</strong><br>
            UNIDAD DE INFORMÁTICA<br>
            INFORME DE EQUIPOS INFORMÁTICOS
        </td>
        <td style="width: 20%; border: none;">
            <img src="{{ public_path('dist/img/logohnsr.jpg') }}" alt="Logo HNSR" style="width: 120px;">
        </td>
    </tr>
</table>

@php
    $equiposGrouped = $equipos->groupBy('departamento.nombre');
@endphp

@foreach($equiposGrouped as $departamento => $equiposDepto)
    <h3>Departamento: {{ $departamento }}</h3>
    
    @php
        $equiposByDevice = $equiposDepto->groupBy('TipoEquipo.tipo_equipo');
    @endphp

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Dispositivo</th>
                <th>Inventario</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Serie</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        @foreach($equiposByDevice as $tipoEquipo => $equiposTipo)
            <tr>
                <td colspan="7" class="device-title">Dispositivo: {{ $tipoEquipo }}</td>
            </tr>
            @foreach($equiposTipo as $index => $equipo)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $equipo->TipoEquipo->tipo_equipo }}</td>
                    <td>{{ $equipo->inventario }}</td>
                    <td>{{ $equipo->marca->nombre }}</td>
                    <td>{{ $equipo->modelo }}</td>
                    <td>{{ $equipo->serie }}</td>
                    <td>{{ $equipo->estado }}</td>
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>
@endforeach

<!-- Pie de página -->
<script type="text/php">
    if (isset($pdf)) {
        $pdf->page_script(function($pageNumber, $pageCount, $pdf) {
            $pdf->text(40, 810, "Generado el: " . date('d/m/Y H:i'), null, 9);
            $pdf->text(520, 810, "Página $pageNumber de $pageCount", null, 9);
        });
    }
</script>

</body>
</html>
