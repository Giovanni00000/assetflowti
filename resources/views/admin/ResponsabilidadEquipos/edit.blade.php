@extends('adminlte::page')

@section('title', 'Editar Constancia')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item">
            <a href="{{ url('/admin') }}" style="color:#17a2b8;">
                <i class="fas fa-home"></i> Home
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ url('/admin/ResponsabilidadEquipos') }}" style="color:#17a2b8;">
                Constancias de responsabilidad por aceptacion de equipos
            </a>
        </li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">

    <div class="card card-outline card-info shadow">

        <div class="card-header">
            <h3 class="card-title">
                <b>Editar Constancia de Entrega de Equipo</b>
            </h3>
        </div>

        <form action="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- ERRORES DE VALIDACIÓN --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <h5><i class="icon fas fa-ban"></i> Error:</h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row">

                    {{-- COLUMNA IZQUIERDA: DATOS GENERALES --}}
                    <div class="col-md-6">

                        <div class="form-group">
                            <label for="numero_documento"><i class="fa fa-address-card text-info "></i> N° Documento</label>
                            <input type="text" name="numero_documento" id="numero_documento"
                                   class="form-control @error('numero_documento') is-invalid @enderror"
                                   value="{{ old('numero_documento', $constancia->numero_documento) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="fecha"><i class="fa fa-calendar text-info"></i> Fecha Emisión</label>
                            <input type="date" name="fecha" id="fecha"
                                   class="form-control @error('fecha') is-invalid @enderror"
                                   value="{{ old('fecha', \Carbon\Carbon::parse($constancia->fecha)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="lugar_firma"><i class="fa fa-map-marker text-info"  ></i> Lugar de firma</label>
                            <input type="text" name="lugar_firma" id="lugar_firma"
                                   class="form-control"
                                   value="{{ old('lugar_firma', $constancia->lugar_firma) }}">
                        </div>

                        <div class="form-group">
                            <label for="fecha_firma"> <i class="fa fa-calendar text-info"></i> Fecha de firma</label>
                            <input type="date" name="fecha_firma" id="fecha_firma"
                                   class="form-control"
                                   value="{{ old('fecha_firma', $constancia->fecha_firma) }}">
                        </div>

                        <div class="form-group">
                            <label for="observacion"><i class="fa fa-eye"></i> Observaciones Generales</label>
                            <textarea name="observacion" id="observacion" class="form-control" rows="3">{{ old('observacion', $constancia->observacion) }}</textarea>
                        </div>

                    </div>

                    {{-- COLUMNA DERECHA: DATOS INMUTABLES DEL EMPLEADO (CONGELADOS) --}}
                    <div class="col-md-6">

                        <div class="form-group">
                            <label class="fa fa-user "> Nombre del empleado</label>
                            <input type="text" class="form-control bg-light" 
                                   value="{{ $constancia->nombre_empleado ?? $constancia->empleado->nombre ?? 'N/A' }}" readonly>
                        </div>

                        <div class="form-group">
                            <label class="fa fa-address-card "> DNI / Identidad</label>
                            <input type="text" class="form-control bg-light" value="{{ $constancia->identidad_empleado }}" readonly>
                        </div>

                        <div class="form-group">
                            <label class="fa fa-university "> Puesto</label>
                            <input type="text" class="form-control bg-light" value="{{ $constancia->puesto }}" readonly>
                        </div>

                        <div class="form-group">
                            <label class="fa fa-university"> Ubicación / Depto</label>
                            <input type="text" class="form-control bg-light" value="{{ $constancia->ubicacion }}" readonly>
                        </div>

                        <div class="form-group">
                            <label class="far fa-calendar-alt "> Fecha contratación</label>
                            <input type="date" class="form-control bg-light" value="{{ $constancia->empleado->fecha_contratacion ?? $constancia->empleados->fecha_contratacion ?? 'N/A'}}" readonly>
                        </div>

                    </div>
                </div>

                <hr class="my-4">

                {{-- SECCIÓN: EDICIÓN DE TABLA INTERMEDIA (PIVOT) --}}
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="text-info mb-3"><b><i class="fas fa-laptop"></i> Equipo asignado</b></h5>
                        <div class="table-responsive shadow-sm border rounded">
                            <table class="table table-striped table-hover table-sm m-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="p-2" style="width: 15%">Correlativo TI</th>
                                        <th class="p-2" style="width: 25%">Equipo / Categoría</th>
                                        <th class="p-2" style="width: 20%">Marca / Modelo</th>
                                        <th class="p-2" style="width: 15%">Estado Entrega</th>
                                        <th class="p-2" style="width: 25%">Observación Particular</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($constancia->equipos as $index => $eq)
                                    <tr>
                                        <td class="p-2 align-middle">
                                            <span ><code>{{ $eq->correlativo_TI }}</code></span>
                                            {{-- Input oculto para enviar el ID del equipo al controlador --}}
                                            <input type="hidden" name="equipos[{{ $index }}][id]" value="{{ $eq->id }}">
                                        </td>
                                        <td class="p-2 align-middle">{{ $eq->nombre ?? $eq->tipo->nombre ?? 'Equipo' }}</td>
                                        <td class="p-2 align-middle">{{ $eq->marca }} / {{ $eq->modelo }}</td>
                                        
                                        {{-- Selector del Estado de tabla pivote --}}
                                        <td class="p-2 align-middle">
                                            <select name="equipos[{{ $index }}][estado]" class="form-control form-control-sm">
                                                <option value="Bueno" {{ (old("equipos.$index.estado", $eq->pivot->estado_entrega) == 'Bueno') ? 'selected' : '' }}>Bueno</option>
                                                <option value="Regular" {{ (old("equipos.$index.estado", $eq->pivot->estado_entrega) == 'Regular') ? 'selected' : '' }}>Regular</option>
                                                <option value="Malo" {{ (old("equipos.$index.estado", $eq->pivot->estado_entrega) == 'Malo') ? 'selected' : '' }}>Malo</option>
                                                <option value="Nuevo" {{ (old("equipos.$index.estado", $eq->pivot->estado_entrega) == 'Nuevo') ? 'selected' : '' }}>Nuevo</option>
                                            </select>
                                        </td>

                                        {{-- Campo de Observación Pivot --}}
                                        <td class="p-2 align-middle">
                                            <input type="text" name="equipos[{{ $index }}][obs]" 
                                                   class="form-control form-control-sm" 
                                                   value="{{ old("equipos.$index.obs", $eq->pivot->observacion) }}" 
                                                   placeholder="Opcional">
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted p-3">No existen equipos vinculados.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- FIRMAS: VISTA PREVIA Y CARGA --}}
                <div class="row text-center">

                    <div class="col-md-4">
                        <label><b>Firma colaborador</b></label><br>
                        <div class="mb-2" style="height: 90px; display: flex; align-items: center; justify-content: center;">
                            @if($constancia->firma_colaborador)
                                <img src="{{ asset('storage/'.$constancia->firma_colaborador) }}" width="140" style="border:1px solid #ccc; padding:3px; border-radius:4px; background: white;">
                            @else
                                <span class="text-muted small"><i>Sin firma registrada</i></span>
                            @endif
                        </div>
                        <input type="file" name="firma_colaborador" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label><b>Firma entrega TI</b></label><br>
                        <div class="mb-2" style="height: 90px; display: flex; align-items: center; justify-content: center;">
                            @if($constancia->firma_entregadoTI)
                                <img src="{{ asset('storage/'.$constancia->firma_entregadoTI) }}" width="140" style="border:1px solid #ccc; padding:3px; border-radius:4px; background: white;">
                            @else
                                <span class="text-muted small"><i>Sin firma registrada</i></span>
                            @endif
                        </div>
                        <input type="file" name="firma_entregadoTI" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <div class="col-md-4">
                        <label><b>Firma autorizado</b></label><br>
                        <div class="mb-2" style="height: 90px; display: flex; align-items: center; justify-content: center;">
                            @if($constancia->firma_autorizado)
                                <img src="{{ asset('storage/'.$constancia->firma_autorizado) }}" width="140" style="border:1px solid #ccc; padding:3px; border-radius:4px; background: white;">
                            @else
                                <span class="text-muted small"><i>Sin firma registrada</i></span>
                            @endif
                        </div>
                        <input type="file" name="firma_autorizado" class="form-control form-control-sm" accept="image/*">
                    </div>

                </div>

            </div>

            {{-- FOOTER CON BOTONES --}}
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ url('/admin/ResponsabilidadEquipos') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-info shadow-sm">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
            </div>

        </form>

    </div>
</div>
@stop