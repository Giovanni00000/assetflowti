@extends('adminlte::page')

@section('title', 'Empleados')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 15pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;"><i class="fas fa-home"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('empleados.index') }}" style="color:#17a2b8;">Empleados</a></li>
       <li class="breadcrumb-item active">Registrar empleados</li>
       
        
    </ol>
</nav>
@stop

@section('content')
<div class="container-fluid">
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><b>Llene los datos del empleado</b></h3>
        </div>
        {{--se ejecuta el metodo store para guardar los datos y el metodo post--}}
        <form action="{{ route('empleados.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                   
                   
                    <!-- Columna Izquierda -->
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="codigo_empleado"><i class="far fa-credit-card text-info"></i> Codigo de empleado</label>

                            
                            <input type="text" class="form-control" id="codigo_empleado" name="codigo_empleado" >
                        
                            <!--VALIDACIONES-->
                        @error('codigo_empleado')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        
                        

                        <div class="form-group">
                            <label for="nombre"><i class="fa fa-user text-info"></i> Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"  
                            placeholder="Ingrese el nombre del empleado">
                                 
                            <!--VALIDACIONES-->
                        @error('nombre')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                        <div class="form-group">
                            <label for="identidad"><i class="fa fa-credit-card text-info"></i> Identidad</label>
                            <input type="text" class="form-control" id="identidad" name="identidad"  
                            placeholder="Ingrese la identidad">
                                 
                            <!--VALIDACIONES-->
                        @error('identidad')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>

                       

                        <div class="form-group">

                        <label for="departamento_id"><i class="fa fa-university text-info"></i> Departamento </label>

                        <select
                        name="departamento_id"
                        class="form-control">

                        @foreach($departamentos as $departamento)

                        <option
                        value="{{$departamento->id}}">

                        {{$departamento->nombre}}

                        </option>

                        @endforeach

                        </select>

                        </div>

                        <div class="form-group">

                        <label for="puesto_id"><i class="fa fa-university text-info"></i> Puesto </label>

                        <select
                        name="puesto_id"
                        class="form-control">

                        @foreach($puestos as $puesto)

                        <option
                        value="{{$puesto->id}}">

                        {{$puesto->nombre}}

                        </option>

                        @endforeach

                        </select>

                        </div>

                         <div class="form-group">
                            <label for="fecha_contratacion"><i class="fa fa-calendar text-info"></i> Fecha de contratacion</label>
                            <input type="date" class="form-control" id="nombre" name="fecha_contratacion"  
                            >
                                 
                            <!--VALIDACIONES-->
                        @error('fecha_contratacion')
                          <small style="color: red;"> {{ $message }} </small>
                        @enderror
                        </div>
                        

                        
    
                   
                    </div>
                </div>

                <hr>

                
                    

            <div class="row">


            
            </div>
        </br>
            <div class="card-footer">
                <button type="submit" class="btn btn-info">Guardar</button>
                <a href="{{url('/admin/empleados')}}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@stop


@section('js')

@stop