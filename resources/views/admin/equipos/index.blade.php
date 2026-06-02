@extends('adminlte::page')

@section('title', 'Inventario de Equipos')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1>Equipos registrados</h1>
    </div>
    <div class="col-sm-6 text-right">
        <a href="{{ url('/admin/equipos/create') }}" class="btn btn-info shadow">
            <i class="fas fa-plus"></i> Registrar Nuevo Equipo
        </a>
        <a href="{{ route('tipos_equipo.index') }}" class="btn btn-info shadow">
            <i></i> Tipos de equipo
        </a>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    

    <div class="card card-outline card-info shadow">
        <div class="card-header">
            <h3 class="card-title"><b>Equipo registrado en el sistema</b></h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{--Tabla de datos con sus filas y columnas y se recorre con un for each, $equipos es una variable definida en el controller--}}
                <table id="example1" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Correlativo TI</th>
                            <th>Categoría</th>
                            <th>Marca / Modelo</th>
                            <th>N° Serie / MAC</th>
                            <th>Estado</th>
                            <th>Descripción / Specs</th>
                            <th class="text-center" style="width: 150px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipos as $equipo)
                        <tr>
                            <td><strong>{{ $equipo->correlativo_TI }}</strong></td>
                            <td>{{ $equipo->tipo->nombre ?? 'Sin tipo' }}</td>
                            <td>{{ $equipo->marca }} - {{ $equipo->modelo }}</td>
                            <td><code>{{ $equipo->serie }}</code></td>
                            <td>
                                {{-- Cambia el color del Badge según el estado del hardware --}}
                                @if($equipo->estado == 'Disponible')
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-warehouse"></i> En Stock</span>
                                @elseif($equipo->estado == 'Asignado')
                                    <span class="badge badge-info px-2 py-1"><i class="fas fa-user-tag"></i> Asignado</span>
                                @elseif($equipo->estado == 'Mantenimiento')
                                    <span class="badge badge-warning px-2 py-1 text-white"><i class="fas fa-tools"></i> En Taller</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle"></i> Dañado</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ Str::limit($equipo->descripcion, 50, '...') ?? 'Sin descripción' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn btn-success btn-xs" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- Formulario y botón de eliminar  --}}
                                <form action="{{ route('equipos.destroy', $equipo->id) }}" method="POST" id="delete-form-{{ $equipo->id }}" style="display: inline;">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            title="Eliminar" 
                                            onclick="confirmarEliminacionEquipo({{ $equipo->id }})"
                                            {{ $equipo->estado == 'Asignado' ? 'disabled' : '' }}>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-laptop-medical fa-2x mb-2"></i><br>
                                No hay equipos registrados en el inventario todavía.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
@section('js')
<script>
   $(function() {
        $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ empleados",
                "infoEmpty": "Mostrando 0 a 0 de 0 empleados",
                "infoFiltered": "(Filtrado de _MAX_ empleados totales)",
                "lengthMenu": "Mostrar _MENU_ empleados",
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
            "autoWidth": false
        });
    });

    // Función global optimizada para la eliminación de Equipos con SweetAlert2
    function confirmarEliminacionEquipo(id) {
        Swal.fire({
            title: "¿Quieres eliminar este equipo?",
            text: "¿Está seguro de que desea eliminar este equipo del inventario? Este cambio es irreversible.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "No, cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                // Envía de forma reactiva el formulario 
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@stop