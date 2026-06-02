@extends('adminlte::page')

@section('title', 'Crear Constancia de Entrega')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de responsabilidad por aceptacion de equipos</a></li>
        
        <li class="breadcrumb-item active">Nueva Constancia</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Llene los datos de la constancia</b></h3>
        </div>
        
        {{-- Nota: La acción apunta a la ruta de almacenamiento 'store' mediante POST --}}
        <form action="{{ route('ResponsabilidadEquipos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="numero_documento"> <i class="far fa-file text-info"></i> Número de documento</label>
                            <input type="text" class="form-control @error('numero_documento') is-invalid @enderror" 
                            {{--Si el formulario falla en validación Laravel guarda lo que el usuario escribio. old() vuelve a mostrarlo.--}}
                                   id="numero_documento" name="numero_documento" value="{{ old('numero_documento') }}" 
                                   placeholder="Ej: CE-2026-001">
                            @error('numero_documento')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="fecha"> <i class="fa fa-calendar text-info"></i> Fecha de entrega y firma</label>
                            <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                                   id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}">
                            @error('fecha')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="empleado_id"><i class="fa fa-user text-info "></i> Empleado Responsable</label>
                            <select class="form-control @error('empleado_id') is-invalid @enderror" id="empleado_id" name="empleado_id">
                                <option value="">-- Seleccione el empleado --</option>
                                @foreach($empleados as $empleado)
                                    <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                        [{{ $empleado->codigo_empleado }}] {{ $empleado->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('empleado_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        


                    </div>

                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-12">
                        <h4 class="text-secondary mb-3"><b>Asignar Equipos</b></h4>
                        
                        <div class="row align-items-end bg-light p-3 rounded border mb-4">
                            <div class="col-md-5 form-group">
                                <label for="select-equipo">Equipo Disponible en Stock</label>
                                <select id="select-equipo" class="form-control">
                                    <option value="">-- Seleccione el equipo --</option>
                                    @foreach($equipos as $eq)
                                        <option value="{{ $eq->id }}" 
                                                data-tipo="{{ $eq->tipo->nombre ?? 'Equipo' }}" 
                                                data-marca="{{ $eq->marca }}" 
                                                data-modelo="{{ $eq->modelo }}" 
                                                data-serie="{{ $eq->serie }}" 
                                                data-activo="{{ $eq->correlativo_TI }}">
                                            {{ $eq->correlativo_TI }} - {{ $eq->tipo->nombre ?? 'N/A' }} ({{ $eq->marca }} {{ $eq->modelo }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="estado-equipo">Estado de Entrega</label>
                                <select id="estado-equipo" class="form-control">
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Excelente">Excelente</option>
                                    <option value="Bueno" selected>Bueno</option>
                                    <option value="Regular">Regular</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="obs-equipo">Observación / Componentes</label>
                                <div class="input-group">
                                    <input type="text" id="obs-equipo" class="form-control" placeholder="Ej: Incluye cargador y mochila">
                                    <div class="input-group-append">
                                        <button type="button" id="btn-agregar-equipo" class="btn btn-info">
                                            <i class="fas fa-plus"></i> Añadir
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tabla de datos --}}
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="tabla-detalles">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Correlativo TI</th>
                                        <th>Tipo de Equipo</th>
                                        <th>Marca / Modelo</th>
                                        <th>N° de Serie</th>
                                        <th>Estado de Entrega</th>
                                        <th>Observaciones</th>
                                        <th class="text-center" style="width: 50px;">Quitar</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-detalles">
                                    <tr id="fila-vacia">
                                        <td colspan="7" class="text-center text-muted">No se han anexado equipos a esta constancia.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        @error('equipos')
                            <div class="alert alert-danger mt-2">Debe agregar al menos un equipo a la tabla.</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="firma_colaborador"><i class="fas fa-pen-nib "></i> Firma de colaborador</label>
                        <input type="file" name="firma_colaborador" id="firma_colaborador" class="form-control-file border p-1 rounded" accept="image/*">
                        @error('firma_colaborador') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="firma_entregadoTI"><i class="fas fa-pen-nib "></i> Firma de entregado TI</label>
                        <input type="file" name="firma_entregadoTI" id="firma_entregadoTI" class="form-control-file border p-1 rounded" accept="image/*">
                        @error('firma_entregadoTI') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="firma_autorizado"><i class="fas fa-pen-nib "></i> Firma de autorizado</label>
                        <input type="file" name="firma_autorizado" id="firma_autorizado" class="form-control-file border p-1 rounded" accept="image/*">
                        @error('firma_autorizado') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-info shadow"><i class="fas fa-save"></i> Guardar Constancia</button>
                <a href="{{ url('/admin/ResponsabilidadEquipos') }}" class="btn btn-secondary shadow">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let filaIndex = 0;

    $('#btn-agregar-equipo').click(function() {
        let selectedOption = $('#select-equipo option:selected');
        let id = selectedOption.val();
        let activo = selectedOption.data('activo');
        let tipo = selectedOption.data('tipo');
        let marca = selectedOption.data('marca');
        let modelo = selectedOption.data('modelo');
        let serie = selectedOption.data('serie');
        
        let estado = $('#estado-equipo').val();
        let obs = $('#obs-equipo').val();

        if (!id) {
            Swal.fire('Atención', 'Por favor, seleccione un equipo válido.', 'warning');
            return;
        }

        // Validación para evitar duplicados en la tabla temporal
        if ($(`#fila-hardware-${id}`).length > 0) {
            Swal.fire('Duplicado', 'Este equipo ya se encuentra agregado en la lista actual.', 'error');
            return;
        }

        // Quitar leyenda de tabla vacía
        $('#fila-vacia').hide();

        // Construir fila interactiva e inyectar sub-arreglos que leerá el controlador
        let filaHtml = `
            <tr id="fila-hardware-${id}">
                <td>
                    <input type="hidden" name="equipos[${filaIndex}][id]" value="${id}">
                    <input type="hidden" name="equipos[${filaIndex}][estado]" value="${estado}">
                    <input type="hidden" name="equipos[${filaIndex}][obs]" value="${obs}">
                    <strong>${activo}</strong>
                </td>
                <td>${tipo}</td>
                <td>${marca} - ${modelo}</td>
                <td><code>${serie}</code></td>
                <td><span class="badge badge-info">${estado}</span></td>
                <td>${obs ? obs : '<span class="text-muted">Sin anotaciones</span>'}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="eliminarFilaLista(${id})">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#tbody-detalles').append(filaHtml);
        filaIndex++;

        // Limpiar campos auxiliares
        $('#select-equipo').val('');
        $('#obs-equipo').val('');
    });

    function eliminarFilaLista(id) {
        $(`#fila-hardware-${id}`).remove();
        
        // Si no quedan elementos, restatutir el mensaje inicial
        if ($('#tbody-detalles tr').length === 1) {
            $('#fila-vacia').show();
        }
    }
</script>
@stop