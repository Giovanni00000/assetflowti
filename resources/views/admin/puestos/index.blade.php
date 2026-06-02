@extends('adminlte::page')
@section('title', 'Puestos de Trabajo')
@section('content_header') <h1>Gestión de Puestos</h1> @stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Nuevo Puesto</h3></div>
            <form action="{{ route('puestos.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Nombre del Puesto</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" required placeholder="Ej: Analista de TI">
                        @error('nombre') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="card-footer"><button type="submit" class="btn btn-info btn-block"><i class="fas fa-save"></i> Guardar</button></div>
            </form>
        </div>
    </div>



 <div class="col-md-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body text-center">
                    <i class="fas fa-university fa-3x text-info mb-3"></i>
                    <h5>Departamentos</h5>
                    <p class="text-muted">Volver a departamentos</p>
                    <a href="{{url('/admin/departamentos')}}" class="btn btn-info btn-sm">
                        Ir a módulo
                    </a>
                </div>
            </div>
</div>


    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table id="example1"class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr><th>ID</th><th>Nombre del Puesto (Editable)</th><th class="text-center">Acciones</th></tr>
                    </thead>
                    <tbody>
                        @foreach($puestos as $puesto)
                        <tr>
                            <td>{{ $puesto->id }}</td>
                            <td>
                                <form action="{{ route('puestos.update', $puesto->id) }}" method="POST" id="form-puesto-{{ $puesto->id }}">
            @csrf 
            @method('PUT')
            <input type="text" name="nombre" class="form-control bg-transparent border-0 font-weight-bold" value="{{ $puesto->nombre }}">
        </form>
    </td>
    <td class="text-center">
        <button type="submit" form="form-puesto-{{ $puesto->id }}" class="btn btn-sm btn-success">
            <i class="fas fa-check"></i>
        </button>
        <form action="{{ route('puestos.destroy', $puesto->id) }}" method="POST" id="delete-form-{{ $puesto->id }}" class="d-inline" style="display: inline;">
            @csrf 
            @method('DELETE')
            <button type="button" class="btn btn-sm btn-danger" onclick="confirmarEliminacionPuesto({{ $puesto->id }})">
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
    function confirmarEliminacionPuesto(id) {
        Swal.fire({
            title: "¿Quieres eliminar este puesto?",
            text: "Esta acción podría afectar a los empleados vinculados a este perfil laboral. El cambio es irreversible.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "No, cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@stop