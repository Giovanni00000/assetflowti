@extends('adminlte::page')

@section('title', 'Editar Empleado')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" style="color:#17a2b8;">Empleados</a></li>
        <li class="breadcrumb-item active">Editar Empleado</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Modifique los datos del empleado</b></h3>
        </div>
        
        <form action="{{ route('empleados.update', $empleado) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Requerido por Laravel para procesar actualizaciones --}}
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        
                        {{--Si el formulario falla en validación Laravel guarda lo que el usuario escribio. old() vuelve a mostrarlo.--}}
                        <div class="form-group">
                            <label for="codigo_empleado" class="far fa-credit-card"> Código de empleado</label>
                            <input type="text" 
                                   class="form-control @error('codigo_empleado') is-invalid @enderror" 
                                   id="codigo_empleado" 
                                   name="codigo_empleado" 
                                   value="{{ old('codigo_empleado', $empleado->codigo_empleado) }}">
                            @error('codigo_empleado')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="form-group">
                            <label for="nombre" class="fa fa-user"> Nombre</label>
                            <input type="text" 
                                   class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" 
                                   name="nombre" 
                                   placeholder="Ingrese el nombre del empleado" 
                                   value="{{ old('nombre', $empleado->nombre) }}">
                            @error('nombre')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Identidad --}}
                        <div class="form-group">
                            <label for="identidad" class="fa fa-credit-card"> Identidad</label>
                            <input type="text" 
                                   class="form-control @error('identidad') is-invalid @enderror" 
                                   id="identidad" 
                                   name="identidad" 
                                   placeholder="Ingrese la identidad" 
                                   value="{{ old('identidad', $empleado->identidad) }}">
                            @error('identidad')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Departamento --}}
                        <div class="form-group">
                            <label for="departamento_id" class="fa fa-university"> Departamento </label>
                            <select name="departamento_id" class="form-control @error('departamento_id') is-invalid @enderror">
                                <option value="">-- Seleccione un departamento --</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}" 
                                        {{ old('departamento_id', $empleado->departamento_id) == $departamento->id ? 'selected' : '' }}>
                                        {{ $departamento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departamento_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        {{-- Puesto --}}
                        <div class="form-group">
                            <label for="puesto_id" class="fa fa-university"> Puesto </label>
                            <select name="puesto_id" class="form-control @error('puesto_id') is-invalid @enderror">
                                <option value="">-- Seleccione un puesto --</option>
                                @foreach($puestos as $puesto)
                                    <option value="{{ $puesto->id }}" 
                                        {{ old('puesto_id', $empleado->puesto_id) == $puesto->id ? 'selected' : '' }}>
                                        {{ $puesto->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('puesto_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>




                          <div class="form-group">
                            <label for="fecha_contratacion"><i class="fa fa-calendar text-info"></i> Fecha de contratacion</label>
                            <input type="date" class="form-control" id="nombre" name="fecha_contratacion"value="{{ old('fecha_contratacion', $empleado->fecha_contratacion) }}"  
                            >
                                 
                            <!--VALIDACIONES-->
                        @error('fecha_contratacion')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-save"></i> Guardar Cambios
                </button>
                <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop