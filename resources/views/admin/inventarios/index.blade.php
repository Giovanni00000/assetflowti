@extends('adminlte::page')

@section('title', 'Inventario')

@section('content_header')
    {{-- Función para mostrar el encabezado del contenido --}} 
    <nav aria-label="breadcrumb" style="font-size: 18pt">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;">Home</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ReportesTecnicos')}}" style="color:#17a2b8;">Reportes técnicos  e incidencias</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
        </ol>
    </nav>
    <hr>
@stop

@section('content')
    {{-- Tabla de datos --}}
    <div class="row">
        <div class="col-md-13">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><b>Lista de Inventario</b></h3>

                    {{-- Botones para las funciones de bodega --}}
                    <div class="card-tools">
                        <a class="btn btn-info" href="{{ route('inventarios.create') }}">Agregar Equipo</a>

                        <button type="button" class="btn btn-warning" id="mostrarBodega">
                            <i class="fas fa-eye"></i> Mostrar Todo
                        </button>

                        <button type="button" class="btn btn-warning" id="ocultarBodega">
                            <i class="fas fa-eye-slash"></i> Ocultar Bodega
                        </button>

                        <button type="button" class="btn btn-info" id="soloBodega">
                            <i class="fas fa-warehouse"></i> Mostrar Solo Bodega
                        </button>
                    </div>
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                    <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                        <thead>
                            <tr>
                                <th>CIA</th>
                                <th>Centro</th>
                                <th>Area</th>
                                <th>Tipo de Equipo</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Serie</th>
                                <th>Correlativo</th>
                                <th>Activo</th>
                                <th>Fin Garantia</th>
                                <th>Host Name</th>
                                <th>Emplado Asignado</th>
                                <th>Equipo Aquilado</th>
                                <th>Estado</th>
                                <th>Mantenimiento por:</th>
                                <th>Fecha del Mantenimiento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Filas de la tabla --}}
                            @foreach ($inventarios as $inventario)
                                <tr data-area="{{ $inventario->Area }}">
                                    <td>{{ $inventario->CIA }}</td>
                                    <td>{{ $inventario->Centro }}</td>
                                    <td>{{ $inventario->Area }}</td>
                                    <td>{{ $inventario->Tipo_Equipo }}</td>
                                    <td>{{ $inventario->Marca }}</td>
                                    <td>{{ $inventario->Modelo }}</td>
                                    <td>{{ $inventario->Serie }}</td>
                                    <td>{{ $inventario->Correlativo }}</td>
                                    <td>{{ $inventario->Activo }}</td>
                                    <td>{{ $inventario->Fin_Garantia }}</td>
                                    <td>{{ $inventario->Host_Name }}</td>
                                    <td>{{ $inventario->Empleado_Asignado }}</td>
                                    <td>{{ $inventario->Equipo_Alquilado }}</td>
                                    <td>{{ $inventario->Estado }}</td>
                                    <td>{{ $inventario->Mantenimiento_Por }}</td>
                                    <td>{{ $inventario->Fecha_Mantenimiento }}</td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="{{ url('/admin/inventarios/' . $inventario->id . '/edit') }}"
                                                class="btn btn-success"><i class="fas fa-edit"></i> Editar</a>
                                            <form action="{{ url('/admin/inventarios/' . $inventario->id) }}"
                                                method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este equipo?')"><i
                                                        class="fas fa-trash"></i>Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@stop

@section('css')
    <style>
        /* Fondo transparente y sin borde en el contenedor */
        body {
            background-color: #f4f6f9;
        }

        #example1_wrapper .dt-buttons {
            backgrounfd-color: transparent;
            box-shadow: none;
            border: none;
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        /* Estilos de los botones */
        #example1_wrapper .btn {
            color: #fff;
            border-radius: 4px;
            padding: 5px 15px;
            font-size: 14px;
        }

        /* Colores de los botones */
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
            border: none;
        }



         @page { margin: 10px; } /* Reduce los márgenes de la página */
    table {
        width: 100%;
        table-layout: auto; /* Ayuda a controlar el ancho de columnas */
        word-wrap: break-word;
    }
    th, td {
        font-size: 10px; /* Reduce el tamaño de fuente si es necesario */
        padding: 5px;
    }
    </style>

@stop

@section('js')
    <script>
        /* Funcion para ocultar equipos de bodegas */
        document.getElementById('ocultarBodega').addEventListener('click', function() {

            let filas = document.querySelectorAll('#example1 tbody tr');

            filas.forEach(function(fila) {

                let area = fila.getAttribute('data-area');

                if (area && area.toLowerCase() === 'bodega') {
                    fila.style.display = 'none';
                }

            });

        });

        /* Funcion para mostrar solo equipos de bodegas */
        document.getElementById('soloBodega').addEventListener('click', function() {

            let filas = document.querySelectorAll('#example1 tbody tr');

            filas.forEach(function(fila) {

                let area = fila.getAttribute('data-area');

                if (area && area.toLowerCase() === 'bodega') {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }

            });

        });

        /* Funcion para mostrar todos los equipos */
        document.getElementById('mostrarBodega').addEventListener('click', function() {

            let filas = document.querySelectorAll('#example1 tbody tr');

            filas.forEach(function(fila) {
                fila.style.display = '';
            });

        });

        $(function() {

            /* Botones para mostrar equipos */
            $("#example1").DataTable({
                "pageLength": 10,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Equipos",
                    "infoEmpty": "Mostrando 0 a 0 de 0 Equipos",
                    "infoFiltered": "(Filtrado de _MAX_ total de Equipos)",
                    "lengthMenu": "Mostrar _MENU_ Equipos",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                "responsive": true,
                "lengthChange": true,
                "autoWidth": true,

                /* Botones para expotar los equipos */
                buttons: [{
                        /* Expotarcion a excel */
                        text: '<i class="fas fa-file-excel"></i> EXCEL',
                        extend: 'excel',
                        className: 'btn btn-success',

                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    },

                    {
                        /* Exportación a impresión y PDF */
                        text: '<i class="fas fa-print"></i> IMPRIMIR Y PDF',
                        extend: 'print',
                        className: 'btn btn-danger',

                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        },

                        customize: function (win) {

    $(win.document.head).append(`
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                color: #333;
            }

            /* HEADER tipo PDF */
            .report-header {
                text-align: center;
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #17a2b8;
            }

            .report-header h2 {
                margin: 0;
                font-size: 20px;
                color: #17a2b8;
                font-weight: bold;
            }

            .report-header h3 {
                margin: 5px 0 0 0;
                font-size: 16px;
                font-weight: normal;
            }

            /* TABLA estilo corporativo */
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            table thead th {
                background: #17a2b8;
                color: white;
                padding: 8px;
                font-size: 11px;
                text-align: center;
                border: 1px solid #ddd;
            }

            table tbody td {
                border: 1px solid #ddd;
                padding: 6px;
                font-size: 10px;
                text-align: center;
            }

            table tbody tr:nth-child(even) {
                background: #f4f6f9;
            }

            /* Footer tipo PDF */
            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #17a2b8;
                color: white;
                text-align: center;
                padding: 10px;
                font-size: 11px;
            }

            @page {
                margin: 20px;
            }
        </style>
    `);

    $(win.document.body)
        .prepend(`
            <div class="report-header">
                <h2>Corporación Ladylee</h2>
                <h3>Reporte de Inventario</h3>
                <img src="{{ asset('img/ladyleelogo3.png') }}" style="width:90px; margin-top:10px;">
            </div>
        `);

    $(win.document.body)
        .append(`
            <div class="footer">
                Departamento de Tecnología de Información (TI) - © Corporación Ladylee 2026
            </div>
        `);

    $(win.document.body).find('table')
        .addClass('compact')
        .css('font-size', '11px');
}
                    }
                ]

            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');

        });
    </script>
@stop
