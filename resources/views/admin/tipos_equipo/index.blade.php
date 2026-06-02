@extends('adminlte::page')
@section('title', 'Tipos de Equipo')
@section('content_header') <h1>Categoría o tipo de equipo</h1> @stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Nueva Categoría</h3></div>
            <form action="{{ route('tipos_equipo.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" required placeholder="Ej: Laptop, Monitor, Impresora">
                        @error('nombre') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="card-footer"><button type="submit" class="btn btn-info btn-block"><i class="fas fa-save"></i> Guardar</button></div>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr><th>ID</th><th>Tipo de equipo</th><th class="text-center">Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach($tipos as $tipo)
                        <tr>
                            <td>{{ $tipo->id }}</td>
                            <td>
                                <form action="{{ route('tipos_equipo.update', $tipo->id) }}" method="POST" id="form-tipo-{{ $tipo->id }}">
            @csrf 
            @method('PUT')
            <input type="text" name="nombre" class="form-control bg-transparent border-0 font-weight-bold" value="{{ $tipo->nombre }}">
        </form>
    </td>
    <td  class="text-center">
                        {{-- Botón para guardar la edición en línea --}}
                        <button type="submit" form="form-tipo-{{ $tipo->id }}" class="btn btn-sm btn-success" title="Guardar cambios">
                            <i class="fas fa-check"></i>
                        </button>
                        
                        {{-- Formulario de eliminación optimizado --}}
                        <form action="{{ route('tipos_equipo.destroy', $tipo->id) }}" method="POST" id="delete-form-{{ $tipo->id }}" class="d-inline" style="display: inline;">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger" title="Eliminar categoría" onclick="confirmarEliminacionTipo({{ $tipo->id }})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body text-center">
                    
                    <a href="{{url('/admin/equipos')}}" class="btn btn-info btn-sm">
                        Regresar a equipos
                    </a>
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

    // Función global optimizada para la eliminación de Tipos de Equipo
    function confirmarEliminacionTipo(id) {
        Swal.fire({
            title: "¿Quieres eliminar esta categoría?",
            text: "¡Cuidado! Si eliminas este tipo de equipo, podrías afectar los hardware del inventario asociados a él. Este cambio es irreversible.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "No, cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                // Envía el formulario de eliminación exacto de la fila
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@stop