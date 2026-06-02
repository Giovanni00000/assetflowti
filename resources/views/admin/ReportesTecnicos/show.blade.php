@extends('adminlte::page')

@section('title', 'Reportes técnicos')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/ReportesTecnicos')}}" style="color:#17a2b8;">Reportes tecnicos</a></li>
        
        <li class="breadcrumb-item active" > Datos de Reportes técnicos</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Datos del Reporte Técnico</b></h3>
        </div>
        
       
            <div class="card-body">
                <div class="row">
                   
                   
                    <!-- Columna Izquierda -->
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="fecha_reporte" class="far fa-calendar-alt"> Fecha de reporte</label>

                            
                            <input type="date" class="form-control" id="fecha_reporte" name="fecha_reporte" value="{{ $reporteTecnico->fecha_reporte }}" readonly>
                        
                            <!--VALIDACIONES-->
                        @error('fecha_reporte')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        

                        <div class="form-group">
                            <label for="codigo_empleado" class="fa fa-address-card"> Código de empleado</label>
                            <input type="text" class="form-control" id="codigo_empleado" name="codigo_empleado"  
                            placeholder="Ingrese el código de empleado sin espacios ni guiones" value={{ $reporteTecnico->empleado->codigo_empleado }} readonly>
                                 
                            <!--VALIDACIONES-->
                        @error('codigo_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="nombre_empleado" class="fa fa-user"> Nombre de empleado</label>
                            <input type="text" class="form-control" id="nombre_empleado" name="nombre_empleado"  
                            placeholder="Ingrese el nombre completo del empleado" value="{{ $reporteTecnico->empleado->nombre }}" readonly>
                                 
                            <!--VALIDACIONES-->
                        @error('nombre_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="centro_costo" class="fa fa-university"> Puestoo</label>
                            <input type="text" class="form-control" id="centro_costo" name="centro_costo" 
                            placeholder="Ingrese el centro de costo" value="{{ $reporteTecnico->empleado->puesto->nombre }}" readonly>
                                 
                            <!--VALIDACIONES-->
                        @error('centro_costo')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="departamento" class="fa fa-university"> Departamento</label>
                            <input type="text" class="form-control" id="departamento" name="departamento" 
                            placeholder="Ingrese el departamento" value="{{ $reporteTecnico->empleado->departamento->nombre }}" readonly>
                                 
                            <!--VALIDACIONES-->
                        @error('departamento')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        
                    </div>

                    
                    <!-- Columna Derecha -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="equipo" class="fa fa-laptop"> Equipo</label>
                            <input type="text" class="form-control" id="equipo" name="equipo" 
                            placeholder="Ingrese el tipo de equipo (Ej: Laptop, Monitor, etc.)" value="{{ $reporteTecnico->equipo->tipo->nombre }}" readonly>
                            
                            <!--VALIDACIONES-->
                            @error('equipo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="marca" class="fa fa-certificate"> Marca</label>
                            <input type="text" class="form-control" id="marca" name="marca" 
                            placeholder="Ingrese la marca del equipo" value="{{ $reporteTecnico->equipo->marca }}" readonly>
                           
                            <!--VALIDACIONES-->
                            @error('marca')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="modelo" class="fa fa-laptop"> Modelo</label>
                            <input type="text" class="form-control" id="modelo" name="modelo" 
                            placeholder="Ingrese el modelo del equipo" value="{{ $reporteTecnico->equipo->modelo }}" readonly>
                            
                            <!--VALIDACIONES-->
                            @error('modelo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="serie" class="fa fa-credit-card"> Número de serie</label>
                            <input type="text" class="form-control" id="serie" name="serie" 
                            placeholder="Ingrese el número de serie del equipo" value="{{ $reporteTecnico->equipo->serie }}" readonly>
                            
                            <!--VALIDACIONES-->
                            @error('serie')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tecnico_responsable" class="fa fa-user"> Técnico responsable</label>
                            <input type="text" class="form-control" id="tecnico_responsable" name="tecnico_responsable" 
                            placeholder="Ingrese el nombre del técnico responsable" value="{{ $reporteTecnico->tecnico_responsable }}" readonly>
                            
                            <!--VALIDACIONES-->
                            @error('tecnico_responsable')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        
                    </div>
                </div>

                <hr>

                <div class="row">
   <div class="col-md-4">
    <div class="form-group">
        <label><i class="fas fa-exclamation-circle text-info"></i> ¿Requiere cambio de Equipo?</label>
        <div class="form-control-plaintext">
            @if($reporteTecnico->requiere_cambio === 'SI')
                <span class="badge badge-danger p-2" style="font-size: 11pt;">
                     SI
                </span>
            @else
                <span class="badge badge-success p-2" style="font-size: 11pt;">
                     NO
                </span>
            @endif
        </div>
    </div>
</div>
                    <div class="col-md-8">
                         <div class="form-group">
                            <label for="correlativo_ti" class="fa fa-credit-card"> Correlativo TI</label>
                            <input type="text" class="form-control" id="correlativo_ti" name="correlativo_ti" 
                            placeholder="Ingrese el numero correlativo de TI" value="{{ $reporteTecnico->equipo->correlativo_TI }}" readonly>
                            <!--VALIDACIONES-->
                            @error('correlativo_ti')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="detalle_problema" class="fa fa-exclamation-triangle"> Detalle del problema</label>
                    <textarea class="form-control" id="detalle_problema" name="detalle_problema" rows="3" 
                    placeholder="Ingrese el detalle del problema" readonly>{{ $reporteTecnico->detalle_problema }}</textarea>
                </div>

                <div class="form-group">
                    <label for="detalle_solucion" class="fa fa-check-circle"> Detalle de solución</label>
                    <textarea class="form-control" id="detalle_solucion" name="detalle_solucion" rows="3" 
                    placeholder="Ingrese el detalle de la solución" readonly>{{ $reporteTecnico->detalle_solucion }}</textarea>
                </div>
<!--FIRMA DIGITAL-->
<hr>

<div class="row">

    <div class="col-md-6 text-center">
       <i class="fas fa-pen-nib "></i> <label><b>Firma Jefe de Soporte</b></label><br>

 @if($reporteTecnico->firma_jefesoporte)

    <img src="{{ asset('storage/'.$reporteTecnico->firma_jefesoporte) }}"
         width="200"
         style="border:1px solid #ccc; padding:5px;">

@else

    <p>No hay firma</p>

@endif
       
    </div>

    <div class="col-md-6 text-center">
        <i class="fas fa-pen-nib "></i><label><b>Firma Jefe de Infraestructura</b></label><br>

        @if($reporteTecnico->firma_jefeinfraestructura)

    <img src="{{ asset('storage/'.$reporteTecnico->firma_jefeinfraestructura) }}"
         width="200"
         style="border:1px solid #ccc; padding:5px;">

@else

    <p>No hay firma</p>

@endif
    </div>

</div>

            </div>

            <div class="card-footer">
                
                <a href="{{url('/admin/ReportesTecnicos')}}" class="btn btn-info">Regresar</a>
               <!--BOTON PARA PDF-->
                <a href="{{ route('reportes.pdf', $reporteTecnico->id) }}"
   class="btn btn-danger"
   target="_blank">

    <i class="fas fa-file-pdf"></i>
    Exportar PDF
</a>
            </div>
        
    </div>
</div>
@stop


@section('js')

@stop