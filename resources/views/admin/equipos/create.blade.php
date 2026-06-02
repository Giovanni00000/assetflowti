@extends('adminlte::page')
@section('title', 'Nuevo Activo')

@section('content_header')
    <h1>Ingresar Equipo </h1>
@stop

@section('content')
<div class="card card-info">
    <div class="card-header"><h3 class="card-title">Detalles del equipo</h3></div>
    <form action="{{route('equipos.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row">
                {{--Si el formulario falla en validación Laravel guarda lo que el usuario escribio. old() vuelve a mostrarlo.--}}
                <div class="col-md-4 form-group">
                    <label for="Correlativo TI"><i class="fas fa-credit-card text-info"></i> Correlativo TI</label>
                    <input type="text" name="correlativo_TI" class="form-control @error('correlativo_TI') is-invalid @enderror" value="{{ old('correlativo_TI') }}" placeholder="Ej: ACT-0092" required>
                    @error('correlativo_TI') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                </div>
                
                <div class="col-md-4 form-group">
                    <label for="Tipo de equipo"><i class="fas fa-laptop text-info"></i> Tipo de equipo</label>
                    <select name="tipo_equipo_id" class="form-control" required>
                        <option value="">-- Seleccionar --</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 form-group">
                    <label for="Estado Operativo"><i class="fas fa-wrench text-info" ></i> Estado Operativo</label>
                    <select name="estado" class="form-control">
                        <option value="Disponible">Disponible (En Stock)</option>
                        <option value="Mantenimiento">En Mantenimiento</option>
                        <option value="Dañado">Dañado / Inoperativo</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="Marca"> <i class="fas fa-laptop text-info"></i> Marca</label>
                    <input type="text" name="marca" class="form-control" placeholder="Ej: Dell, HP" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="Modelo"> <i class="fas fa-laptop text-info"></i> Modelo</label>
                    <input type="text" name="modelo" class="form-control" placeholder="Ej: Latitude 3420" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="Numero de Serie / MAC"><i class="fas fa-credit-card text-info"> </i> Número de Serie / MAC</label>
                    <input type="text" name="serie" class="form-control @error('serie') is-invalid @enderror" placeholder="S/N Único" required>
                    @error('serie') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion"> <i class="fas fa-info-circle text-info"> </i> Descripcion / Especificaciones adicionales</label>
                <textarea name="descripcion" class="form-control" rows="3" placeholder="Ej: Core i5, 16GB RAM, 512GB SSD..."></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-info"><i class="fas fa-save"></i> Registrar Equipo</button>
            <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@stop