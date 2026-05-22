@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    
    <nav aria-label="breadcrumb" style="font-size: 18pt">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;" >Home</a> </li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ReportesTecnicos')}}" style="color:#17a2b8;">Reportes tecnicos e incidencias</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
    
  </ol>
</nav>
@stop

@section('content')
    @section('content')

<div class="container-fluid">

    <!-- Título principal -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="alert alert-info shadow-sm">
                <h4 class="mb-0">
                    <i class="fas fa-tools"></i> Bienvenido al Panel de Administración de TI
                </h4>
                <small>Gestión de equipos, constancias y reportes técnicos</small>
            </div>
        </div>
    </div>

    <!-- Tarjetas de accesos rápidos -->
    <div class="row">

        <!-- Constancias -->
        <div class="col-md-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body text-center">
                    <i class="fas fa-laptop fa-3x text-info mb-3"></i>
                    <h5>Constancias de entrega</h5>
                    <p class="text-muted">Gestión de responsabilidad de equipos</p>
                    <a href="{{url('/admin/ResponsabilidadEquipos')}}" class="btn btn-info btn-sm">
                        Ir a módulo
                    </a>
                </div>
            </div>
        </div>

        <!-- Reportes técnicos -->
        <div class="col-md-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list fa-3x text-info mb-3"></i>
                    <h5>Reportes técnicos</h5>
                    <p class="text-muted">Incidencias, soporte y mantenimiento</p>
                    <a href="{{url('/admin/ReportesTecnicos')}}" class="btn btn-info btn-sm">
                        Ir a módulo
                    </a>
                </div>
            </div>
        </div>


        <div class="col-md-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list fa-3x text-info mb-3"></i>
                    <h5>Inventario</h5>
                    <p class="text-muted">Gestión del inventario de equipos</p>
                    <a href="{{url('/admin/inventario')}}" class="btn btn-info btn-sm">
                        Ir a módulo
                    </a>
                </div>
            </div>
        </div>

       

    </div>

    <!-- Sección informativa -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-info-circle"></i> Información del sistema
                </div>
                <div class="card-body">
                    <p>
                        Este sistema permite la gestión de equipos tecnológicos, constancias de entrega
                        y generación de reportes técnicos e incidencias.
                    </p>
                    <ul>
                        <li>Constancias de entrega de equipos</li>
                        <li>Registro de reportes técnicos o incidencias</li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

    
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
