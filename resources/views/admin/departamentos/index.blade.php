@extends('adminlte::page')
@section('title', 'Departamentos')

@section('content_header')
    <h1>Gestión de Departamentos</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-info">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-plus"></i> Nuevo Departamento</h3></div>
            <form action="{{ route('departamentos.store') }}" method="POST"> {{--se ejecuta el metodo post y store de una sola vez, es un solo formulario--}}
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombre">Nombre del Departamento</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" required placeholder="Ej: Comayagua">
                        @error('nombre') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                    </div>
                </div>
                <div class="card-footer"><button type="submit" class="btn btn-info btn-block"><i class="fas fa-save"></i> Guardar</button></div>
            </form>
            
        </div>




        
        
    </div>



{{--Ir al apartado de puestos--}}
<div class="col-md-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list fa-3x text-info mb-3"></i>
                    <h5>Puestos</h5>
                    <p class="text-muted">Ir a puestos</p>
                    <a href="{{url('/admin/puestos')}}" class="btn btn-info btn-sm">
                        Ir a módulo
                    </a>
                </div>
            </div>
</div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            {{--<th>ID</th>--}}
                            <th>Nombre del Departamento (Editable)</th> {{--Esta tabla es editable al momento, y se ejecuta el metodo update para actualizarse--}}
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departamentos as $depto)
                        <tr>
                            {{--<td>{{ $depto->id }}</td>--}}
                            <td>
                               <form action="{{ route('departamentos.update', $depto->id) }}" method="POST" id="form-edit-{{ $depto->id }}">
            @csrf 
            @method('PUT')
            <input type="text" name="nombre" class="form-control bg-transparent border-0 font-weight-bold" value="{{ $depto->nombre }}">
        </form>
    </td>
    <td class="text-center">
        {{-- Boton para guardar la edicion inline --}}
        <button type="submit" form="form-edit-{{ $depto->id }}" class="btn btn-sm btn-success" title="Guardar cambios">
            <i class="fas fa-check"></i>
        </button>
        
        {{-- Formulario de eliminar --}}
        <form action="{{ route('departamentos.destroy', $depto->id) }}" method="POST" id="delete-form-{{ $depto->id }}" class="d-inline" style="display: inline;">
            @csrf 
            @method('DELETE')
            <button type="button" class="btn btn-sm btn-danger" title="Eliminar departamento" onclick="confirmarEliminacionDepartamento({{ $depto->id }})">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </td>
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
<script> //script de adminlte para buscador
     $(function() {
        $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ departamentos",
                "infoEmpty": "Mostrando 0 a 0 de 0 departamentos",
                "infoFiltered": "(Filtrado de _MAX_ departamentos totales)",
                "lengthMenu": "Mostrar _MENU_ departamentos",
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

    // Funcion sweetalert
    function confirmarEliminacionDepartamento(id) {
        Swal.fire({
            title: "¿Quieres eliminar este departamento?",
            text: "¡Atención! Si eliminas este departamento, los empleados que pertenezcan a él podrían quedar sin un área asignada en el sistema. Esta acción no se puede deshacer.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "No, cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                // Dispara el envío del formulario específico usando su ID único
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@stop