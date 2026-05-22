@extends('adminlte::page')

@section('title', 'Reportes técnicos')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 18pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;">Home</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
        <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
        <li class="breadcrumb-item active" style="color:#17a2b8;">Reportes técnicos e incidencias</li>
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Editar Reporte Técnico</b></h3>
        </div>
        
        <form action="{{ url('/admin/ReportesTecnicos/' . $reporteTecnico->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                   
                   
                    <!-- Columna Izquierda -->
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="fecha_reporte" class="far fa-calendar-alt"> Fecha de reporte</label>

                            
                            <input type="date" value="{{ $reporteTecnico->fecha_reporte }}" class="form-control" id="fecha_reporte" name="fecha_reporte" >
                        
                            <!--VALIDACIONES-->
                        @error('fecha_reporte')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        

                        <div class="form-group">
                            <label for="codigo_empleado" class="fa fa-address-card"> Código de empleado</label>
                            <input type="text" value="{{$reporteTecnico->codigo_empleado}}" class="form-control" id="codigo_empleado" name="codigo_empleado"  
                            placeholder="Ingrese el código de empleado sin espacios ni guiones">
                                 
                            <!--VALIDACIONES-->
                        @error('codigo_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="nombre_empleado" class="fa fa-user"> Nombre de empleado</label>
                            <input type="text" value="{{$reporteTecnico->nombre_empleado}}" class="form-control" id="nombre_empleado" name="nombre_empleado"  
                            placeholder="Ingrese el nombre completo del empleado">
                                 
                            <!--VALIDACIONES-->
                        @error('nombre_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="centro_costo" class="fa fa-university"> Centro de costo</label>
                            <input type="text" value="{{$reporteTecnico->centro_costo}}" class="form-control" id="centro_costo" name="centro_costo" 
                            placeholder="Ingrese el centro de costo">
                                 
                            <!--VALIDACIONES-->
                        @error('centro_costo')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="departamento" class="fa fa-university"> Departamento</label>
                            <input type="text" value="{{$reporteTecnico->departamento}}" class="form-control" id="departamento" name="departamento" 
                            placeholder="Ingrese el departamento">
                                 
                            <!--VALIDACIONES-->
                        @error('departamento')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="sociedad" class="fa fa-university"> Sociedad</label>
                            <input type="text" value="{{$reporteTecnico->sociedad}}" class="form-control" id="sociedad" name="sociedad" 
                            placeholder="Ingrese la sociedad">
                                
                            <!--VALIDACIONES-->
                        @error('sociedad')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                    </div>

                    
                    <!-- Columna Derecha -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="equipo" class="fa fa-laptop"> Equipo</label>
                            <input type="text" value="{{$reporteTecnico->equipo}}" class="form-control" id="equipo" name="equipo" 
                            placeholder="Ingrese el tipo de equipo (Ej: Laptop, Monitor, etc.)">
                            
                            <!--VALIDACIONES-->
                            @error('equipo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="marca" class="fa fa-certificate"> Marca</label>
                            <input type="text" value="{{$reporteTecnico->marca}}" class="form-control" id="marca" name="marca" 
                            placeholder="Ingrese la marca del equipo">
                           
                            <!--VALIDACIONES-->
                            @error('marca')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="modelo" class="fa fa-laptop"> Modelo</label>
                            <input type="text" value="{{$reporteTecnico->modelo}}" class="form-control" id="modelo" name="modelo" 
                            placeholder="Ingrese el modelo del equipo">
                            
                            <!--VALIDACIONES-->
                            @error('modelo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="serie" class="fa fa-credit-card"> Número de serie</label>
                            <input type="text" value="{{$reporteTecnico->serie}}" class="form-control" id="serie" name="serie" 
                            placeholder="Ingrese el número de serie del equipo">
                            
                            <!--VALIDACIONES-->
                            @error('serie')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tecnico_responsable" class="fa fa-user"> Técnico responsable</label>
                            <input type="text" value="{{$reporteTecnico->tecnico_responsable}}" class="form-control" id="tecnico_responsable" name="tecnico_responsable" 
                            placeholder="Ingrese el nombre del técnico responsable">
                            
                            <!--VALIDACIONES-->
                            @error('tecnico_responsable')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="numero_activo" class="fa fa-credit-card"> Número de activo</label>
                            <input type="text" value="{{$reporteTecnico->numero_activo}}" class="form-control" id="numero_activo" name="numero_activo" 
                            placeholder="Ingrese el número de activo">
                            
                            <!--VALIDACIONES-->
                            @error('numero_activo')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="requiere_cambio" class="fa fa-exclamation-triangle" > ¿Requiere cambio?</label>
                             <select class="form-control" id="requiere_cambio" name="requiere_cambio">
                <option value="">Seleccione una opción</option>

                <option value="Sí"
                    {{ $reporteTecnico->requiere_cambio == 'Sí' ? 'selected' : '' }}>
                    Sí
                </option>

                <option value="No"
                    {{ $reporteTecnico->requiere_cambio == 'No' ? 'selected' : '' }}>
                    No
                </option>
           </select>
                            <!--VALIDACIONES-->
                            @error('requiere_cambio')
                                <small style="color: red;"> {{ $message }} </small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-8">
                         <div class="form-group">
                            <label for="correlativo_ti" class="fa fa-credit-card"> Correlativo TI</label>
                            <input type="text" value="{{$reporteTecnico->correlativo_ti}}" class="form-control" id="correlativo_ti" name="correlativo_ti" 
                            placeholder="Ingrese el numero correlativo de TI">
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
                    placeholder="Ingrese el detalle del problema">{{$reporteTecnico->detalle_problema}}</textarea>
                </div>

                <div class="form-group">
                    <label for="detalle_solucion" class="fa fa-check-circle"> Detalle de solución</label>
                    <textarea class="form-control" id="detalle_solucion" name="detalle_solucion" rows="3" 
                    placeholder="Ingrese el detalle de la solución">{{$reporteTecnico->detalle_solucion}}</textarea>
                </div>
            </div>

            <div class="row">
<!--FIRMAS-->
    <div class="col-md-4">
         <label>Firma jefe de soporte</label>
       @if($reporteTecnico->firma_jefesoporte)
    <img src="{{ asset('storage/'.$reporteTecnico->firma_jefesoporte) }}"
         width="150">
@endif
    <input type="file"
           name="firma_jefesoporte"
           class="form-control"
           accept="image/*">
    </div>

     <div class="col-md-4">
        <label>Firma jefe de infraestructura</label>
        @if($reporteTecnico->firma_jefeinfraestructura)
    <img src="{{ asset('storage/'.$reporteTecnico->firma_jefeinfraestructura) }}"
         width="150">
@endif
    <input type="file"
           name="firma_jefeinfraestructura"
           class="form-control"
           accept="image/*">
    </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-info">Guardar Reporte</button>
                <a href="{{url('/admin/ReportesTecnicos')}}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop


@section('js')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    // Variables globales
    var padSoporte, padInfra;

    window.onload = function() {
        const canvasSoporte = document.getElementById('firma_jefesoporte');
        const canvasInfra = document.getElementById('firma_jefeinfraestructura');

        padSoporte = new SignaturePad(canvasSoporte);
        padInfra = new SignaturePad(canvasInfra);

        function resize() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            [canvasSoporte, canvasInfra].forEach(c => {
                c.width = c.offsetWidth * ratio;
                c.height = c.offsetHeight * ratio;
                c.getContext("2d").scale(ratio, ratio);
            });
            padSoporte.clear();
            padInfra.clear();
        }

        window.onresize = resize;
        resize();

        // CAPTURA DEL FORMULARIO
        const form = document.querySelector("form");
        form.onsubmit = function(e) {
            // Extraer la firma de Soporte
            if (!padSoporte.isEmpty()) {
                const val = padSoporte.toDataURL("image/png");
                document.getElementById("firma_jefesoporte_input").value = val;
            }

            // Extraer la firma de Infraestructura
            if (!padInfra.isEmpty()) {
                const val = padInfra.toDataURL("image/png");
                document.getElementById("firma_jefeinfraestructura_input").value = val;
            }

            // VALIDACIÓN: Si después de intentar asignar siguen vacíos
            let f1 = document.getElementById("firma_jefesoporte_input").value;
            let f2 = document.getElementById("firma_jefeinfraestructura_input").value;

            if (f1 === "" && f2 === "") {
                e.preventDefault();
                alert("Error: Las firmas no se han capturado. Por favor, firme de nuevo.");
                return false;
            }
            
            // Si llegamos aquí, el formulario se envía con datos
            return true;
        };
    };

    function limpiarJefeSoporte() { padSoporte.clear(); document.getElementById("firma_jefesoporte_input").value = ""; }
    function limpiarJefeInfraestructura() { padInfra.clear(); document.getElementById("firma_jefeinfraestructura_input").value = ""; }
</script>
@stop