@extends('adminlte::page')

@section('title', 'Reportes técnicos')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        
        <li class="breadcrumb-item active">Reportes técnicos e incidencias</li>
        
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">

  

    <div class="card card-outline card-info shadow">
        <div class="card-header">
            <h3 class="card-title"><b>Reportes tecnicos</b></h3>
            <div class="card-tools">
                <a href="{{ url('/admin/ReportesTecnicos/create') }}" class="btn btn-info btn-sm shadow-sm">
                    <i class="fas fa-plus"></i> Crear nuevo reporte técnico
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                {{--Tabla de datos con sus filas y columnas y se recorre con un for each, $reportestecnicos es una variable definida en el controller--}}
                <table id="example1" class="table table-striped table-bordered table-hover table-sm w-100">
                    <thead class="thead-dark">  
                        <tr>
                            <th>Fecha</th>
                            <th>Código Empleado</th>
                            <th>Nombre de Empleado</th>
                            <th>Puesto</th>
                            <th>Departamento</th>
                            <th>Equipo</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Serie / MAC</th>
                            
                            <th>Técnico Responsable</th>
                            <th>Correlativo TI</th>
                            
                            <th>Requiere Cambio</th>
                            <th>Detalle Problema</th>
                            <th>Detalle Solución</th>
                            <th class="text-center" style="min-width: 220px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportestecnicos as $reporte)
                        <tr>
                            <td class="align-middle small">{{ \Carbon\Carbon::parse($reporte->fecha_reporte)->format('d/m/Y') }}</td>
                            {{--Datos de empleado--}}
                            <td class="align-middle font-weight-bold"><code>{{ $reporte->empleado->codigo_empleado }}</code></td>
                            <td class="align-middle small">{{ $reporte->empleado->nombre }}</td>
                            <td class="align-middle small">{{ $reporte->empleado->puesto->nombre }}</td>
                            <td class="align-middle small">{{ $reporte->empleado->departamento->nombre }}</td>
                            {{--Datos equipo--}}
                            <td class="align-middle small">{{ $reporte->equipo->tipo->nombre }}</td>
                            <td class="align-middle small">{{ $reporte->equipo->marca }}</td>
                            <td class="align-middle small">{{ $reporte->equipo->modelo }}</td>
                            <td class="align-middle small"><code>{{ $reporte->equipo->serie }}</code></td>
                            
                            <td class="align-middle small"><span >{{ $reporte->tecnico_responsable }}</span></td>
                            <td class="align-middle small"><span ><code>{{ $reporte->equipo->correlativo_TI }}</code></span></td>
                            
                            <td class="align-middle text-center">
                                <span {{ $reporte->requiere_cambio == 'SI' ? 'danger' : 'success' }}>
                                    {{ $reporte->requiere_cambio }}
                                </span>
                            </td>
                            <td class="align-middle small text-truncate" style="max-width: 150px;" title="{{ $reporte->detalle_problema }}">
                                {{ $reporte->detalle_problema }}
                            </td>
                            <td class="align-middle small text-truncate" style="max-width: 150px;" title="{{ $reporte->detalle_solucion }}">
                                {{ $reporte->detalle_solucion }}
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group" role="group">
                                    
                                    <a href="{{ url('/admin/ReportesTecnicos/' . $reporte->id . '/show') }}" 
                                       class="btn btn-warning btn-xs" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    
                                    <a href="{{ url('/admin/ReportesTecnicos/' . $reporte->id . '/edit') }}" 
                                       class="btn btn-success btn-xs" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    
                                  {{--  <a href="{{ url('/admin/ReportesTecnicos/' . $reporte->id . '/pdf') }}" 
                                       class="btn btn-info btn-xs" target="_blank" title="Imprimir PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a> --}}

                                    
                                    <form action="{{ url('/admin/ReportesTecnicos/' . $reporte->id) }}" 
                                          id="delete-form{{ $reporte->id }}"
                                          method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-xs" 
                                                onclick="preguntar{{ $reporte->id }}(event)" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                
                                <script>
                                    function preguntar{{ $reporte->id }}(event) {
                                        event.preventDefault(); 
                                        Swal.fire({
                                            title: "¿Quieres eliminar el reporte?",
                                            text: "Esta acción destruirá el registro físico y las firmas del servidor de forma irreversible.",
                                            icon: "warning",
                                            showCancelButton: true,
                                            confirmButtonColor: "#17a2b8",
                                            cancelButtonColor: "#d33",
                                            confirmButtonText: "Sí, eliminar",
                                            cancelButtonText: "Cancelar"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                document.getElementById('delete-form{{ $reporte->id }}').submit();
                                            }
                                        });
                                    }
                                </script>
                            </td>
                        </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Alineación y espaciado de los botones superiores de DataTables */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    #example1_wrapper .dt-buttons .btn {
        color: #ffffff;
        border-radius: 4px;
        padding: 4px 12px;
        font-size: 11px;
        font-weight: bold;
    }

    /* Reducción de fuentes para despliegues masivos de hardware */
    table#example1 th {
        font-size: 15px;
        text-transform: uppercase;
        vertical-align: middle;
    }
    table#example1 td {
        font-size: 15px;
    }
    .btn-xs {
        padding: 2px 6px;
        font-size: 15px;
    }
</style>
@stop

@section('js')
<script>
$(function() {
    $("#example1").DataTable({
        "pageLength": 10,
        "order": [[0, "desc"]], // Ordenar por fecha por defecto
        "language": {
            "emptyTable": "No hay información disponible",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ reportes",
            "infoEmpty": "Mostrando 0 a 0 de 0 reportes",
            "infoFiltered": "(Filtrado de _MAX_ reportes totales)",
            "lengthMenu": "Mostrar _MENU_ registros",
            "loadingRecords": "Cargando componentes...",
            "processing": "Procesando petición...",
            "search": "Buscar:",
            "zeroRecords": "Sin resultados encontrados",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        }
    });
}); 
</script>
@stop