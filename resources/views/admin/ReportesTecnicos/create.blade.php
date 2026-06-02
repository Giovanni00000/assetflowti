@extends('adminlte::page')

@section('title', 'Crear Reporte Técnico')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 14pt">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/admin/ReportesTecnicos') }}" style="color:#17a2b8;">Reportes técnicos e incidencias</a></li>
        <li class="breadcrumb-item active">Nuevo reporte técnico</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-info shadow">
        <div class="card-header">
            <h3 class="card-title"><b>Llene los datos del reporte técnico / incidencia</b></h3>
        </div>
        
        <form action="{{ route('ReportesTecnicos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                {{--Si el formulario falla en validación Laravel guarda lo que el usuario escribio. old() vuelve a mostrarlo.--}}
                {{-- SECCIÓN 1: DATOS GENERALES Y EMPLEADO --}}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fecha_reporte"><i class="fa fa-calendar text-info"></i> Fecha de Reporte</label>
                            <input type="date" class="form-control @error('fecha_reporte') is-invalid @enderror" 
                                   id="fecha_reporte" name="fecha_reporte" value="{{ old('fecha_reporte', date('Y-m-d')) }}">
                            @error('fecha_reporte')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="empleado_id"><i class="fas fa-user text-info"></i> Nombre del Empleado</label>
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

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="tecnico_responsable"><i class="fas fa-tools text-info"></i> Técnico Responsable</label>
                            <input type="text" class="form-control @error('tecnico_responsable') is-invalid @enderror" 
                                   id="tecnico_responsable" name="tecnico_responsable" 
                                   value="{{ old('tecnico_responsable') }}" placeholder="Nombre del técnico encargado">
                            @error('tecnico_responsable')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="my-3">

                {{-- SECCIÓN 2: SELECCIÓN DEL EQUIPO AFECTADO --}}
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="equipo_id"><i class="fas fa-laptop text-info"></i> Equipo con la Incidencia</label>
                            <select class="form-control @error('equipo_id') is-invalid @enderror" id="equipo_id" name="equipo_id">
                                <option value="">-- Seleccione el equipo de los inventariados --</option>
                                @foreach($equipos as $eq)
                                    <option value="{{ $eq->id }}" {{ old('equipo_id') == $eq->id ? 'selected' : '' }}>
                                        {{ $eq->correlativo_TI }} - {{ $eq->tipo->nombre ?? 'Equipo' }} ({{ $eq->marca }} {{ $eq->modelo }} / S/N: {{ $eq->serie }})
                                    </option>
                                @endforeach
                            </select>
                            @error('equipo_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
    <div class="form-group">
        <label for="requiere_cambio"><i class="fas fa-exclamation-circle text-info"></i> ¿Requiere cambio de Equipo?</label>
        <select class="form-control @error('requiere_cambio') is-invalid @enderror" id="requiere_cambio" name="requiere_cambio">
            <option value="NO" {{ old('requiere_cambio') == 'NO' ? 'selected' : '' }}>NO</option>
            <option value="SI" {{ old('requiere_cambio') == 'SI' ? 'selected' : '' }}>SI</option>
        </select>
        @error('requiere_cambio')
            <small class="text-danger">{{ $message }}</small>
        @enderror 
    </div>
</div>
                </div>

                <hr class="my-3">

                {{-- SECCIÓN 3: PROBLEMAS TECNICOS --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="detalle_problema"><i class="fas fa-bug text-danger"></i> Detalle del Problema / Falla Reportada</label>
                            <textarea class="form-control @error('detalle_problema') is-invalid @enderror" 
                                      id="detalle_problema" name="detalle_problema" rows="4" 
                                      placeholder="Describa de forma detallada el comportamiento errático o daño del activo...">{{ old('detalle_problema') }}</textarea>
                            @error('detalle_problema')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="detalle_solucion"><i class="fas fa-wrench text-success"></i> Detalle de la Solución Aplicada</label>
                            <textarea class="form-control @error('detalle_solucion') is-invalid @enderror" 
                                      id="detalle_solucion" name="detalle_solucion" rows="4" 
                                      placeholder="Describa los procedimientos técnicos realizados para mitigar la incidencia...">{{ old('detalle_solucion') }}</textarea>
                            @error('detalle_solucion')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    

                    

                </div>
                <hr class="my-4">
                <div class="row">
                <div class="col-md-4 form-group">
                        <label for="firma_jefeinfraestructura"><i class="fas fa-pen-nib "></i> Firma jefe de infraestructura</label>
                        <input type="file" name="firma_jefeinfraestructura" id="firma_jefeinfraestructura" class="form-control-file border p-1 rounded" accept="image/*">
                        @error('firma_jefeinfraestructura') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>


                    
                    
                    <div class="col-md-4 form-group">
                        <label for="firma_jefesoporte "><i class="fas fa-pen-nib "></i> Firma de Jefe de soporte</label>
                        <input type="file" name="firma_jefesoporte" id="firma_jefesoporte" class="form-control-file border p-1 rounded" accept="image/*">
                        @error('firma_jefesoporte') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
            </div>

            <div class="card-footer bg-transparent border-top">
                <button type="submit" class="btn btn-info shadow"><i class="fas fa-save"></i> Guardar Reporte Técnico</button>
                <a href="{{ url('/admin/ReportesTecnicos') }}" class="btn btn-secondary shadow">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop
