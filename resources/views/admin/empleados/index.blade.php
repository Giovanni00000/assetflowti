@extends('adminlte::page')

@section('title', 'Empleados')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
       
        
        <li class="breadcrumb-item active">Empleados</li>

    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Empleados existentes</b></h3>
            <div class="card-tools">
                <a href="{{ route('empleados.create') }}" class="btn btn-info btn-sm"> <i class="fas fa-plus"></i> Agregar nuevo empleado</a>
            </div>
        </div>
        
        <div class="card-body">
           
{{--Tabla de datos con sus filas y columnas y se recorre con un for each, $empleados es una variable definida en el controller--}}
            <div class="table-responsive">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>Código empleado</th>
                            <th>Nombre</th>
                            <th>Identidad (DNI)</th>
                            <th>Puesto</th>
                            <th>Departamento</th>
                            <th class="text-center" style="width: 250px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($empleados as $empleado)
                        <tr>
                            <td>{{ $empleado->codigo_empleado }}</td>
                            <td>{{ $empleado->nombre }}</td>
                            <td>{{ $empleado->identidad ?? 'N/A' }}</td>
                            {{-- Se accede a los objetos relacionados para evitar mostrar solo IDs --}}
                            <td>{{ $empleado->puesto->nombre ?? 'Sin puesto' }}</td>
                            <td>{{ $empleado->departamento->nombre ?? 'Sin departamento' }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group" aria-label="Acciones del empleado">
                                    {{-- Botón de editar <a href="{{ route('empleados.edit', $empleado) }}" 
                                       class="btn btn-success btn-xs" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>--}}

                                    {{-- Botón de mostrar --}}
                                    <a href="{{ route('empleados.show', $empleado) }}" class="btn btn-warning btn-xs" title="Ver Detalles">
                                        <i class="fas fa-eye"></i> 
                                    </a>

                                    <a href="{{ route('empleados.edit', $empleado) }}" 
                                       class="btn btn-success btn-xs" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    

                                    {{-- Formulario y botón de eliminar --}}
                                    <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" id="delete-form-{{ $empleado->id }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion({{ $empleado->id }})">
                                            <i class="fas fa-trash"></i> 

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

    #example1_wrapper .btn {
        color: #ffffff;
        border-radius: 4px;
        padding: 5px 15px;
        font-size: 11px;
    }

    .btn-danger { background-color: #dc3545; border: none; }
    .btn-success { background-color: #28a745; border: none; }
    .btn-info { background-color: #17a2b8; border: none; }
    .btn-warning { background-color: #ffd207; color: #212529; border: none; }
    .btn-default { background-color: #6e7176; color: #212529; border: none; }

    @page { margin: 10px; }
    table {
        width: 100%;
        table-layout: auto;
        word-wrap: break-word;
    }
    th, td {
        font-size: 12px;
        padding: 6px;
    }
</style>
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

    
    function confirmarEliminacion(id) {
        Swal.fire({
            title: "¿Quieres eliminar este empleado?",
            text: "Este cambio es irreversible",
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