@extends('adminlte::page')

@section('title', 'Modificar Equipo')

@section('content_header')
    <h1>Modificar Ficha de Equipo</h1>
@stop

@section('content')
<div class="card card-warning shadow">
    <div class="card-header text-white" style="background-color: #17a2b8;">
        <h3 class="card-title"><b>Actualizar Información del Activo</b></h3>
    </div>
    
    <form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card-body">
            <div class="row">
                {{-- Correlativo TI --}}
                <div class="col-md-4 form-group">
                    <label for="correlativo_TI"><i class="fas fa-barcode"></i> Correlativo TI</label>
                    <input type="text" name="correlativo_TI" id="correlativo_TI" class="form-control @error('correlativo_TI') is-invalid @enderror" value="{{ old('correlativo_TI', $equipo->correlativo_TI) }}" required>
                    @error('correlativo_TI') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                </div>
                
                {{-- Tipo de Equipo Relacional --}}
                <div class="col-md-4 form-group">
                    <label for="tipo_equipo_id"><i class="fas fa-laptop"></i> Tipo / Categoría</label>
                    <select name="tipo_equipo_id" id="tipo_equipo_id" class="form-control" required>
                        {{--Si el formulario falla en validación Laravel guarda lo que el usuario escribio. old() vuelve a mostrarlo.--}}
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" {{ old('tipo_equipo_id', $equipo->tipo_equipo_id) == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado del Equipo --}}
                <div class="col-md-4 form-group">
                    <label for="estado"><i class="fas fa-info-circle text-info"></i> Estado en Inventario</label>
                    <select name="estado" id="estado" class="form-control" {{ $equipo->estado == 'Asignado' ? 'disabled' : '' }}>
                        <option value="Disponible" {{ old('estado', $equipo->estado) == 'Disponible' ? 'selected' : '' }}>Disponible (En Stock)</option>
                        <option value="Asignado" {{ old('estado', $equipo->estado) == 'Asignado' ? 'selected' : '' }}>Asignado (Entregado)</option>
                        <option value="Mantenimiento" {{ old('estado', $equipo->estado) == 'Mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                        <option value="Dañado" {{ old('estado', $equipo->estado) == 'Dañado' ? 'selected' : '' }}>Dañado / Inoperativo</option>
                    </select>
                    {{-- Si el equipo está asignado se manda el input oculto porque el select disabled no viaja por POST --}}
                    @if($equipo->estado == 'Asignado')
                        <input type="hidden" name="estado" value="Asignado">
                        <small class="text-muted d-block mt-1"><i class="fas fa-lock"></i> No puedes cambiar el estado directamente; está asociado a un colaborador.</small>
                    @endif
                </div>
            </div>

            <div class="row">
                {{-- Marca --}}
                <div class="col-md-4 form-group">
                    <label for="Marca"> <i class="fas fa-laptop text-info"></i> Marca</label>
                    <input type="text" name="marca" id="marca" class="form-control" value="{{ old('marca', $equipo->marca) }}" required>
                </div>
                
                {{-- Modelo --}}
                <div class="col-md-4 form-group">
                    <label for="modelo"><i class="fas fa-laptop text-info"></i> Modelo</label>
                    <input type="text" name="modelo" id="modelo" class="form-control" value="{{ old('modelo', $equipo->modelo) }}" required>
                </div>
                
                {{-- Número de Serie --}}
                <div class="col-md-4 form-group">
                    <label for="serie"><i class="fas fa-credit-card text-info"></i> Número de Serie (S/N)</label>
                    <input type="text" name="serie" id="serie" class="form-control @error('serie') is-invalid @enderror" value="{{ old('serie', $equipo->serie) }}" required>
                    @error('serie') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                </div>
            </div>

            {{-- Descripción --}}
            <div class="form-group">
                <label for="descripcion"> <i class="fas fa-info-circle text-info"></i> Descripcion / Especificaciones adicionales</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="3">{{ old('descripcion', $equipo->descripcion) }}</textarea>
            </div>
        </div>
        
        <div class="card-footer">
            <button type="submit" class="btn btn-info shadow-sm text-white"><i class="fas fa-sync-alt"></i> Actualizar Ficha</button>
            <a href="{{ route('equipos.index') }}" class="btn btn-secondary shadow-sm">Cancelar</a>
        </div>
    </form>
</div>
@stop