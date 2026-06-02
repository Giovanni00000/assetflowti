@extends('adminlte::page')

@section('title', 'Detalle del Empleado')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" style="color:#17a2b8;">Empleados</a></li>
        <li class="breadcrumb-item active">Detalles del empleado</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Información General del Empleado</b></h3>
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="far fa-credit-card"> Código de Empleado</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->codigo_empleado }}
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-user"> Nombre Completo</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->nombre }}
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-credit-card"> Identidad (DNI)</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->identidad ?? 'No registrada' }}
                        </p>
                    </div>
                </div>
                {{--$empleado->departamento-> nombre es una referencia del dato del nombre de departamento de otra tabla para poder mostrarlo en empleados--}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="fa fa-university"> Departamento</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->departamento->nombre ?? 'Sin departamento asignado' }}
                        </p>
                    </div>

                    {{--$empleado->puesto-> nombre es una referencia del dato del nombre de puesto de otra tabla para poder mostrarlo en empleados--}}
                    <div class="form-group">
                        <label class="fa fa-university"> Puesto de Trabajo</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->puesto->nombre ?? 'Sin puesto asignado' }}
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="fa fa-university"> Fecha de contratacion</label>
                        <p class="form-control-plaintext border-bottom font-weight-bold text-secondary">
                            {{ $empleado->fecha_contratacion}}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
           
            <a href="{{ route('empleados.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a la Lista
            </a>
        </div>
    </div>
</div>
@stop