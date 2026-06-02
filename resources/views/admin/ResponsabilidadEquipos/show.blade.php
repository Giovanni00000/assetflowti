@extends('adminlte::page')

@section('title', 'Detalle de Constancia')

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
                Constancia de responsabilidad por aceptacion de equipos
            </a>
        </li>
        <li class="breadcrumb-item active">Detalles de constancia</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">

    <div class="card card-outline card-info shadow">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">
                <b>Detalle de la constancia</b>
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- COLUMNA IZQUIERDA: DATOS GENERALES DEL DOCUMENTO --}}
                <div class="col-md-6">

                    <div class="form-group">
                        <label class="fa fa-address-card "> N° Documento</label>
                        <input class="form-control " value="{{ $constancia->numero_documento }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="far fa-calendar-alt "> Fecha de Emisión</label>
                        <input type="date" class="form-control" value="{{ \Carbon\Carbon::parse($constancia->fecha)->format('Y-m-d') }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-map-marker" > Lugar de firma</label>
                        <input class="form-control" value="{{ $constancia->lugar_firma }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="far fa-calendar-alt "> Fecha de firma</label>
                        <input type="date" class="form-control" value="{{ $constancia->fecha_firma }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-eye"> Observaciones de la Constancia</label>
                        <textarea class="form-control" rows="3" readonly>{{ $constancia->observacion ?? 'Sin observaciones generales.' }}</textarea>
                    </div>

                </div>

                {{-- COLUMNA DERECHA: DATOS DEL COLABORADOR --}}
                <div class="col-md-6">

                    <div class="form-group">
                        <label class="fa fa-user "> Nombre del empleado</label>
                        <input class="form-control" value="{{ $constancia->nombre_empleado ?? $constancia->empleado->nombre ?? 'N/A' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-address-card "> DNI / Identidad</label>
                        <input class="form-control" value="{{ $constancia->identidad_empleado }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-university"> Puesto</label>
                        <input class="form-control" value="{{ $constancia->puesto }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-university"> Ubicación / Departamento</label>
                        <input class="form-control" value="{{ $constancia->ubicacion }}" readonly>
                    </div>

                    <div class="form-group">
                        <label class="far fa-calendar-alt "> Fecha contratación</label>
                        <input type="date" class="form-control" value="{{ $constancia->empleado->fecha_contratacion }}" readonly>
                    </div>

                </div>
            </div>

            <hr class="my-4">

            {{-- NUEVA SECCIÓN: TABLA DE EQUIPOS ASIGNADOS --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <h5><b><i class="fas fa-laptop"></i> Equipo asignado</b></h5>
                    <div class="table-responsive shadow-sm border rounded">
                        <table class="table table-striped table-hover table-sm m-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="p-2" style="width: 15%">Correlativo TI</th>
                                    <th class="p-2" style="width: 25%">Equipo / Categoría</th>
                                    <th class="p-2" style="width: 20%">Marca / Modelo</th>
                                    <th class="p-2" style="width: 20%">N° Serie / MAC</th>
                                    <th class="p-2" style="width: 20%">Estado de Entrega</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($constancia->equipos as $eq)
                                <tr>
                                    <td class="p-2"><span><code>{{ $eq->correlativo_TI }}</code></span></td>
                                    <td class="p-2">{{ $eq->nombre ?? $eq->tipo->nombre ?? 'Equipo' }}</td>
                                    <td class="p-2">{{ $eq->marca }} / {{ $eq->modelo }}</td>
                                    <td class="p-2"><code>{{ $eq->numero_serie ?? $eq->serie ?? 'N/A' }}</code></td>
                                    <td class="p-2">
                                        {{-- Accedemos a los campos de la tabla intermedia (Pivot) --}}
                                        <span class="badge badge-info">{{ $eq->pivot->estado_entrega ?? 'Bueno' }}</span>
                                        @if(!empty($eq->pivot->observacion))
                                            <br><small class="text-muted"><b>Obs:</b> {{ $eq->pivot->observacion }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted p-3">No hay equipos vinculados a esta constancia.</td>
                                }
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- FIRMAS --}}
            <div class="row text-center mt-3">

                <div class="col-md-4">
                  <i class="fas fa-pen-nib "></i>  <label><b>Firma colaborador</b></label><br><br>
                    @if($constancia->firma_colaborador)
                        <img src="{{ asset('storage/'.$constancia->firma_colaborador) }}"
                             width="180"
                             style="border:1px solid #ccc; padding:5px; border-radius:6px; background: white;">
                    @else
                        <p class="text-muted"><i>Sin firma cargada</i></p>
                    @endif
                </div>

                <div class="col-md-4">
                   <i class="fas fa-pen-nib "></i>  <label><b>Firma entrega TI</b></label><br><br>
                    @if($constancia->firma_entregadoTI)
                        <img src="{{ asset('storage/'.$constancia->firma_entregadoTI) }}"
                             width="180"
                             style="border:1px solid #ccc; padding:5px; border-radius:6px; background: white;">
                    @else
                        <p class="text-muted"><i>Sin firma cargada</i></p>
                    @endif
                </div>

                <div class="col-md-4">
                  <i class="fas fa-pen-nib "></i>  <label><b>Firma autorizado</b></label><br><br>
                    @if($constancia->firma_autorizado)
                        <img src="{{ asset('storage/'.$constancia->firma_autorizado) }}"
                             width="180"
                             style="border:1px solid #ccc; padding:5px; border-radius:6px; background: white;">
                    @else
                        <p class="text-muted"><i>Sin firma cargada</i></p>
                    @endif
                </div>

            </div>

        </div>

        {{-- FOOTER BOTONES --}}
        <div class="card-footer d-flex justify-content-between">

            <a href="{{ url('/admin/ResponsabilidadEquipos') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Regresar al Listado
            </a>

            <div>
                {{-- Corregido el nombre de la ruta al estándar que sueles usar --}}
                <a href="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id . '/pdf') }}"
                   class="btn btn-danger"
                   target="_blank">
                    <i class="fas fa-file-pdf"></i> Exportar PDF
                </a>
            </div>

        </div>

    </div>
</div>
@stop