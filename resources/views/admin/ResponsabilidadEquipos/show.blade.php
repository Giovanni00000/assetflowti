@extends('adminlte::page')

@section('title', 'Constancias de entregas de equipos')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 18pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/admin')}}"style="color:#17a2b8;">Home</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}"style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
        <li class="breadcrumb-item active">Constancias de entrega de equipos</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Llene los datos de la constancia</b></h3>
        </div>
        
        
            <div class="card-body">
                <div class="row">
                   
                   
                    <!-- Columna Izquierda -->
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="numero_documento" class="far fa-file"> Numero de documento</label>

                            
                            <input type="text" class="form-control" id="numero_documento" name="numero_documento" value={{ $constancia->numero_documento }} readonly>
                        
                            <!--VALIDACIONES-->
                        @error('numero_documento')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        

                        <div class="form-group">
                            <label for="equipo" class="fa fa-laptop"> Equipo</label>
                            <input type="text" class="form-control" id="equipo" name="equipo" value={{ $constancia->equipo }} readonly
                            placeholder="Ingrese el nombre del equipo">
                                 
                            <!--VALIDACIONES-->
                        @error('codigo_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="cantidad" class="fa fa-laptop"> Cantidad</label>
                            <input type="text" class="form-control" id="cantidad" name="cantidad" value={{ $constancia->cantidad }} readonly
                            placeholder="Ingrese la cantidad">
                                 
                            <!--VALIDACIONES-->
                        @error('cantidad')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="marca_modelo" class="fa fa-laptop"> Marca o modelo</label>
                            <input type="text" class="form-control" id="marca_modelo" name="marca_modelo" value={{ $constancia->marca_modelo }} readonly
                            placeholder="Ingrese la marca o modelo">
                                 
                            <!--VALIDACIONES-->
                        @error('marca_modelo')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="serie_mac" class="fa fa-laptop"> Serie o MAC</label>
                            <input type="text" class="form-control" id="serie_mac" name="serie_mac" value={{ $constancia->serie_mac }} readonly
                            placeholder="Ingrese la serie o dirección MAC">
                                 
                            <!--VALIDACIONES-->
                        @error('serie_mac')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="correlativo_ti" class="fa fa-credit-card"> Correlativo TI</label>
                            <input type="text" class="form-control" id="correlativo_ti" name="correlativo_ti" value={{ $constancia->correlativo_ti }} readonly
                            placeholder="Ingrese el correlativo TI">
                                
                            <!--VALIDACIONES-->
                        @error('correlativo_ti')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        <div class="form-group">
                            <label for="observaciones" class="fa fa-user"> Observaciones</label>
                            <input type="text" class="form-control" id="observaciones" name="observaciones" value={{ $constancia->observaciones }} readonly
                            placeholder="Observaciones">
                                
                            <!--VALIDACIONES-->
                        @error('observaciones')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        
                    </div>

                    
                    <!-- Columna Derecha -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nombre_empleado" class="fa fa-user"> Nombre del empleado</label>
                            <input type="text" class="form-control" id="nombre_empleado" name="nombre_empleado" value={{ $constancia->nombre_empleado }} readonly
                            placeholder="Ingrese el nombre del empleado">
                            
                            <!--VALIDACIONES-->
                            @error('nombre_empleado')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="fecha_contratacion" class="fa fa-calendar"> Fecha de contratación</label>
                            <input type="date" class="form-control" id="fecha_contratacion" name="fecha_contratacion" value={{ $constancia->fecha_contratacion }} readonly
                            placeholder="Ingrese la fecha de contratación">
                           
                            <!--VALIDACIONES-->
                            @error('fecha_contratacion')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="puesto" class="fa fa-university"> Puesto</label>
                            <input type="text" class="form-control" id="puesto" name="puesto" value={{ $constancia->puesto }} readonly
                            placeholder="Ingrese el puesto del empleado">
                            
                            <!--VALIDACIONES-->
                            @error('puesto')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="ubicacion" class="fa fa-map-marker"> Ubicacion de firma de constancia</label>
                            <input type="text" class="form-control" id="ubicacion" name="ubicacion" value={{ $constancia->ubicacion }} readonly
                            placeholder="Ingrese la ubicación de firma de constancia">
                            
                            <!--VALIDACIONES-->
                            @error('ubicacion')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="identidad_empleado" class="fa fa-user"> DNI empleado</label>
                            <input type="text" class="form-control" id="identidad_empleado" name="identidad_empleado" value={{ $constancia->identidad_empleado }} readonly
                            placeholder="Ingrese el nombre del técnico responsable">
                            
                            <!--VALIDACIONES-->
                            @error('identidad_empleado')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lugar_firma" class="fa fa-map-marker"> Lugar de firma</label>
                            <input type="text" class="form-control" id="lugar_firma" name="lugar_firma" value={{ $constancia->lugar_firma }} readonly
                            placeholder="Ingrese el lugar de firma">
                            
                            <!--VALIDACIONES-->
                            @error('lugar_firma')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="fecha_firma" class="fa fa-calendar"> Fecha de firma de constancia</label>
                            <input type="date" class="form-control" id="fecha_firma" name="fecha_firma" value={{ $constancia->fecha_firma }} readonly
                            placeholder="Ingrese la fecha de firma">
                           
                            <!--VALIDACIONES-->
                            @error('fecha_firma')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                
                    

            <div class="row">
<!--FIRMAS-->
   <!-- FIRMAS -->
<div class="col-md-4 text-center">

    <label><b>Firma colaborador</b></label><br><br>

    @if($constancia->firma_colaborador)

        <img src="{{ asset('storage/'.$constancia->firma_colaborador) }}"
             width="200"
             style="border:1px solid #ccc; padding:5px;">

    @else

        <p>No hay firma</p>

    @endif

</div>

<div class="col-md-4 text-center">

    <label><b>Firma entregado TI</b></label><br><br>

    @if($constancia->firma_entregadoTI)

        <img src="{{ asset('storage/'.$constancia->firma_entregadoTI) }}"
             width="200"
             style="border:1px solid #ccc; padding:5px;">

    @else

        <p>No hay firma</p>

    @endif

</div>

<div class="col-md-4 text-center">

    <label><b>Firma autorizado</b></label><br><br>

    @if($constancia->firma_autorizado)

        <img src="{{ asset('storage/'.$constancia->firma_autorizado) }}"
             width="200"
             style="border:1px solid #ccc; padding:5px;">

    @else

        <p>No hay firma</p>

    @endif

</div>
            
            </div>
        </br>
            <div class="card-footer">
                <a href="{{url('/admin/ResponsabilidadEquipos')}}"
   class="btn btn-info">
   Regresar
</a>
                <a href="{{url('/admin/ResponsabilidadEquipos')}}" class="btn btn-secondary">Cancelar</a>
                 <!--BOTON PARA PDF-->
                <a href="{{ route('ResponsabilidadEquipos.pdf', $constancia->id) }}"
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