@extends('adminlte::page')

@section('title', 'Responsabilidad de Equipos')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item active">Constancias de responsabilidad por aceptacion de equipos</li>
        
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
  

    <div class="card card-outline card-info shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><b>Constancias de responsabilidad por aceptacion de equipos</b></h3>
            <div class="card-tools ml-auto">
                <a href="{{ url('/admin/ResponsabilidadEquipos/create') }}" class="btn btn-info btn-sm shadow-sm">
                    <i class="fas fa-plus"></i> Crear Nueva Constancia
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>N° Documento</th>
                            <th>Correlativo TI</th>
                            <th>Equipo</th>
                            <th>Marca/Modelo</th>
                            <th>N° Serie</th>
                            <th>Colaborador</th>
                            <th>DNI / Identidad</th>
                            <th>Puesto</th>
                            <th>Ubicación</th>
                            <th>Fecha Firma</th>
                            <th>Observaciones</th>
                            <th class="text-center" style="width: 220px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($constancias as $constancia)
                            <tr>
                                <td><strong>{{ $constancia->numero_documento }}</strong></td>
                                
                                <td>
                                    @foreach($constancia->equipos as $eq)
                                        <code>{{ $eq->correlativo_TI }}</code><br>
                                    @endforeach
                                </td>
                                
                                <td>
                                    @foreach($constancia->equipos as $eq)
                                         {{ $eq->nombre ?? $eq->tipo->nombre ?? 'Equipo' }}<br>
                                    @endforeach
                                </td>
                                
                                <td>
                                    @foreach($constancia->equipos as $eq)
                                        {{ $eq->marca }} / {{ $eq->modelo }}<br>
                                    @endforeach
                                </td>
                                
                                <td>
                                    @foreach($constancia->equipos as $eq)
                                        <code>{{ $eq->numero_serie ?? $eq->serie ?? 'N/A' }}</code><br>
                                    @endforeach
                                </td>
                            <td>{{ $constancia->nombre_empleado ?? $constancia->empleado->nombre ?? 'N/A' }}</td>
                            <td>{{ $constancia->identidad_empleado }}</td>
                            <td>{{ $constancia->puesto }}</td>
                            <td>{{ $constancia->ubicacion }}</td>
                            <td>{{ \Carbon\Carbon::parse($constancia->fecha_firma)->format('d/m/Y') }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ Str::limit($constancia->observacion, 40, '...') ?? 'Sin observaciones' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id . '/show') }}" class="btn btn-warning btn-sm text-dark" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id . '/edit') }}" class="btn btn-success btn-sm" title="Editar Registro">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id) }}" method="POST" id="delete-form-{{ $constancia->id }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" title="Eliminar Constancia" onclick="confirmarEliminacion({{ $constancia->id }})">
                                            <i class="fas fa-trash-alt"></i>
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
    </div>
</div>
@stop

@section('css')
<style>
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 15px;
    }
    th, td {
        font-size: 15px !important;
        vertical-align: middle !important;
    }
    .btn-group .btn {
        padding: .25rem .5rem;
        font-size: .875rem;
    }
</style>
@stop

@section('js')
<script>
    $(function() {
        $("#example1").DataTable({
            "pageLength": 10,
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "language": {
                "emptyTable": "No hay información disponible",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ constancias",
                "infoEmpty": "Mostrando 0 a 0 de 0 constancias",
                "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                "lengthMenu": "Mostrar _MENU_ registros",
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
            }
        });
    });

    // Función unificada para SweetAlert2 (Evita duplicar código JS en el bucle)
    function confirmarEliminacion(id) {
        Swal.fire({
            title: "¿Seguro que deseas eliminar esta constancia?",
            text: "Esta acción devolverá el equipo al inventario como 'Disponible' y es irreversible.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@stop