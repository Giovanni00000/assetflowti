@extends('adminlte::page')

@section('title', 'Reportes técnicos')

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
            <h3 class="card-title"><b>Editar Constancia de Entrega de Equipo</b></h3>
        </div>
        
        <form action="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                   
                   
                    <!-- Columna Izquierda -->
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="numero_documento" class="far fa-file"> Numero de documento</label>

                            
                            <input type="text" value="{{ $constancia->numero_documento }}" class="form-control" id="numero_documento" name="numero_documento" >
                        
                            <!--VALIDACIONES-->
                        @error('numero_documento')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        

                        <div class="form-group">
                            <label for="equipo" class="fa fa-address-card"> Equipo</label>
                            <input type="text" value="{{$constancia->equipo}}" class="form-control" id="equipo" name="equipo"  >
            
                                 
                            <!--VALIDACIONES-->
                        @error('equipo')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="cantidad" class="fa fa-user"> Cantidad</label>
                            <input type="text" value="{{$constancia->cantidad}}" class="form-control" id="cantidad" name="cantidad">  
        
                                 
                            <!--VALIDACIONES-->
                        @error('cantidad')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="marca_modelo" class="fa fa-university"> Marca o modelo</label>
                            <input type="text" value="{{$constancia->marca_modelo}}" class="form-control" id="marca_modelo" name="marca_modelo">
                                 
                            <!--VALIDACIONES-->
                        @error('marca_modelo')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="serie_mac" class="fa fa-university"> Serie o MAC</label>
                            <input type="text" value="{{$constancia->serie_mac}}" class="form-control" id="serie_mac" name="serie_mac" >
                           
                                 
                            <!--VALIDACIONES-->
                        @error('serie_mac')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="correlativo_ti" class="fa fa-credit-card"> Correlativo TI</label>
                            <input type="text" value="{{$constancia->correlativo_ti}}" class="form-control" id="correlativo_ti" name="correlativo_ti"> 
                           
                                
                            <!--VALIDACIONES-->
                        @error('correlativo_ti')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                         <div class="form-group">
                            <label for="observaciones" class="fa fa-user"> Observaciones</label>
                            <input type="text" class="form-control" id="observaciones" name="observaciones" 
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
                            <input type="text" value="{{$constancia->nombre_empleado}}" class="form-control" id="nombre_empleado" name="nombre_empleado"> 
                           
                            
                            <!--VALIDACIONES-->
                            @error('equipo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="fecha_contratacion" class="fa fa-calendar"> Fecha de contratación</label>
                            <input type="date" value="{{$constancia->fecha_contratacion}}" class="form-control" id="fecha_contratacion" name="fecha_contratacion" 
                            >
                           
                            <!--VALIDACIONES-->
                            @error('fecha_contratacion')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="puesto" class="fa fa-university"> Puesto</label>
                            <input type="text" value="{{$constancia->puesto}}" class="form-control" id="puesto" name="puesto" 
                            placeholder="Ingrese el puesto del empleado">
                            
                            <!--VALIDACIONES-->
                            @error('puesto')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="ubicacion" class="fa fa-credit-card"> Ubicacion de firma de constancia</label>
                            <input type="text" value="{{$constancia->ubicacion}}" class="form-control" id="ubicacion" name="ubicacion" 
                            placeholder="Ingrese la ubicación de firma de la constancia">
                            
                            <!--VALIDACIONES-->
                            @error('ubicacion')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="identidad_empleado" class="fa fa-user"> DNI del empleado</label>
                            <input type="text" value="{{$constancia->identidad_empleado}}" class="form-control" id="identidad_empleado" name="identidad_empleado" 
                            placeholder="Ingrese la identidad del empleado">
                            
                            <!--VALIDACIONES-->
                            @error('identidad_empleado')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lugar_firma" class="fa fa-credit-card"> Lugar de firma</label>
                            <input type="text" value="{{$constancia->lugar_firma}}" class="form-control" id="lugar_firma" name="lugar_firma" 
                            placeholder="Ingrese el lugar de firma">
                            
                            <!--VALIDACIONES-->
                            @error('lugar_firma')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                
                    <div class="col-md-8">
                         <div class="form-group">
                            <label for="fecha_firma" class="fa fa-credit-card"> Fecha de firma de constancia</label>
                            <input type="date" value="{{$constancia->fecha_firma}}" class="form-control" id="fecha_firma" name="fecha_firma">
                            <!--VALIDACIONES-->
                            @error('fecha_firma')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                </div>

                
            </div>

            <div class="row">
<!--FIRMAS-->
    <div class="col-md-4">
         <label>Firma de colaborador</label>
       @if($constancia->firma_colaborador)
    <img src="{{ asset('storage/'.$constancia->firma_colaborador) }}"
         width="150">
@endif
    <input type="file"
           name="firma_colaborador"
           class="form-control"
           accept="image/*">
    </div>

     <div class="col-md-4">
        <label>Firma de entregado TI</label>
        @if($constancia->firma_entregadoTI)
    <img src="{{ asset('storage/'.$constancia->firma_entregadoTI) }}"
         width="150">
@endif
    <input type="file"
           name="firma_entregadoTI"
           class="form-control"
           accept="image/*">
    </div>

    <div class="col-md-4">
        <label>Firma de autorizado</label>
        @if($constancia->firma_autorizado)
    <img src="{{ asset('storage/'.$constancia->firma_autorizado) }}"
         width="150">
@endif
    <input type="file"
           name="firma_autorizado"
           class="form-control"
           accept="image/*">
    </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-info">Guardar Constancia</button>
                <a href="{{url('/admin/ResponsabilidadEquipos')}}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop


@section('js')

@stop