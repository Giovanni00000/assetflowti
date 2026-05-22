@extends('adminlte::page')

@section('title', 'Agregar Equipo')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('/admin') }}" style="color:#17a2b8;">Home</a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ url('/admin/ResponsabilidadEquipos') }}" style="color:#17a2b8;">
                    Constancias de entrega de equipos
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ url('/admin/ReportesTecnicos') }}" style="color:#17a2b8;">
                    Reportes técnicos e incidencias
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ url('/admin/inventario') }}" style="color:#17a2b8;">
                    Inventario de equipos
                </a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Agregar Equipo
            </li>
        </ol>
    </nav>

    <hr>
@stop

@section('content')

<div class="row">
    <div class="col-md-12">

        <div class="card card-info">

            <div class="card-header">
                <h3 class="card-title">
                    <b>Ingresar los datos del equipo</b>
                </h3>
            </div>

            <div class="card-body">

                <form action="{{ url('/admin/inventario') }}" method="POST">
                    @csrf

                    <div class="row">

                        <!-- ================= COLUMNA IZQUIERDA ================= -->
                        <div class="col-md-6">

                            <!-- CIA -->
                            <div class="form-group">
                                <label for="CIA">
                                    <i class="fa fa-university"></i> CIA
                                </label>

                                <select class="form-control" id="CIA" name="CIA" required>
                                    <option value="">Seleccione la CIA</option>

                                    <option value="Almacenes Lady Lee. S.A. de C.V.">
                                        Almacenes Lady Lee. S.A. de C.V.
                                    </option>

                                    <option value="Alimentos Internacionales, S.A. de C.V.">
                                        Alimentos Internacionales, S.A. de C.V.
                                    </option>

                                    <option value="Urbanizadora Nacional, S.A. de C.V.">
                                        Urbanizadora Nacional, S.A. de C.V.
                                    </option>

                                    <option value="Inversiones Comerciales y Desarrollos, S.A. de C.V.">
                                        Inversiones Comerciales y Desarrollos, S.A. de C.V.
                                    </option>

                                    <option value="Centro Turístico Megaplaza, S.A. de C.V.">
                                        Centro Turístico Megaplaza, S.A. de C.V.
                                    </option>

                                    <option value="Inmobiliaria Americana, S.A. de C.V.">
                                        Inmobiliaria Americana, S.A. de C.V.
                                    </option>

                                    <option value="Administradora de Servicios Inmobiliarios, S.A. de C.V.">
                                        Administradora de Servicios Inmobiliarios, S.A. de C.V.
                                    </option>
                                </select>
                            </div>

                            @error('CIA')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Centro -->
                            <div class="form-group">
                                <label for="Centro">
                                    <i class="fa fa-university"></i> Centro
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Centro"
                                    name="Centro"
                                    placeholder="Ingrese el centro"
                                    required>
                            </div>

                            @error('Centro')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Área -->
                            <div class="form-group">
                                <label for="Area">
                                    <i class="fa fa-university"></i> Área
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Area"
                                    name="Area"
                                    placeholder="Ingrese el área del equipo"
                                    required>
                            </div>

                            @error('Area')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Tipo Equipo -->
                            <div class="form-group">
                                <label for="Tipo_Equipo">
                                    <i class="fa fa-laptop"></i> Tipo de Equipo
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Tipo_Equipo"
                                    name="Tipo_Equipo"
                                    placeholder="Ingrese el tipo de equipo"
                                    required>
                            </div>

                            @error('Tipo_Equipo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Marca -->
                            <div class="form-group">
                                <label for="Marca">
                                    <i class="fa fa-laptop"></i> Marca
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Marca"
                                    name="Marca"
                                    placeholder="Ingrese la marca del equipo"
                                    required>
                            </div>

                            @error('Marca')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Modelo -->
                            <div class="form-group">
                                <label for="Modelo">
                                    <i class="fa fa-laptop"></i> Modelo
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Modelo"
                                    name="Modelo"
                                    placeholder="Ingrese el modelo del equipo"
                                    required>
                            </div>

                            @error('Modelo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Serie -->
                            <div class="form-group">
                                <label for="Serie">
                                    <i class="fa fa-credit-card"></i> Serie
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Serie"
                                    name="Serie"
                                    placeholder="Ingrese la serie del equipo"
                                    required>
                            </div>

                            @error('Serie')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Correlativo -->
                            <div class="form-group">
                                <label for="Correlativo">
                                    <i class="fa fa-credit-card"></i> Correlativo
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Correlativo"
                                    name="Correlativo"
                                    placeholder="Ingrese el correlativo"
                                    required>
                            </div>

                            @error('Correlativo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror

                        </div>
                        <!-- FIN COLUMNA IZQUIERDA -->


                        <!-- ================= COLUMNA DERECHA ================= -->
                        <div class="col-md-6">

                            <!-- Activo -->
                            <div class="form-group">
                                <label for="Activo">
                                    <i class="fa fa-credit-card"></i> Activo
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Activo"
                                    name="Activo"
                                    placeholder="Ingrese el activo"
                                    required>
                            </div>

                            @error('Activo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Garantía -->
                            <div class="form-group">
                                <label for="Fin_Garantia">
                                    <i class="fa fa-calendar"></i> Fin de Garantía
                                </label>

                                <input type="date"
                                    class="form-control"
                                    id="Fin_Garantia"
                                    name="Fin_Garantia"
                                    required>
                            </div>

                            @error('Fin_Garantia')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Host Name -->
                            <div class="form-group">
                                <label for="Host_Name">
                                    <i class="fa fa-rss"></i> Host Name
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Host_Name"
                                    name="Host_Name"
                                    placeholder="Ingrese el host name del equipo"
                                    required>
                            </div>

                            @error('Host_Name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Empleado -->
                            <div class="form-group">
                                <label for="Empleado_Asignado">
                                    <i class="fa fa-user"></i> Empleado Asignado
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Empleado_Asignado"
                                    name="Empleado_Asignado"
                                    placeholder="Ingrese el empleado asignado al equipo"
                                    required>
                            </div>

                            @error('Empleado_Asignado')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Equipo Alquilado -->
                            <div class="form-group">
                                <label for="Equipo_Alquilado">
                                    <i class="fa fa-laptop"></i> Equipo Alquilado
                                </label>

                                <select class="form-control"
                                    id="Equipo_Alquilado"
                                    name="Equipo_Alquilado"
                                    required>

                                    <option value="">
                                        Seleccione una opción
                                    </option>

                                    <option value="Sí">Sí</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            @error('Equipo_Alquilado')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Estado -->
                            <div class="form-group">
                                <label for="Estado">
                                    <i class="fa fa-tags"></i> Estado
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Estado"
                                    name="Estado"
                                    placeholder="Ingrese el estado del equipo"
                                    required>
                            </div>

                            @error('Estado')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Mantenimiento -->
                            <div class="form-group">
                                <label for="Mantenimiento_Por">
                                    <i class="fa fa-wrench"></i> Mantenimiento por
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="Mantenimiento_Por"
                                    name="Mantenimiento_Por"
                                    placeholder="Ingrese quién realiza el mantenimiento"
                                    required>
                            </div>

                            @error('Mantenimiento_Por')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror


                            <!-- Fecha Mantenimiento -->
                            <div class="form-group">
                                <label for="Fecha_Mantenimiento">
                                    <i class="fa fa-calendar"></i> Fecha del Mantenimiento
                                </label>

                                <input type="date"
                                    class="form-control"
                                    id="Fecha_Mantenimiento"
                                    name="Fecha_Mantenimiento"
                                    required>
                            </div>

                            @error('Fecha_Mantenimiento')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror

                        </div>
                        <!-- FIN COLUMNA DERECHA -->

                    </div>

                    <hr>

                    <!-- BOTONES -->
                    <div class="form-group">
                        <a href="{{ url('/admin/inventario') }}"
                            class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="btn btn-info">
                            Guardar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@stop

@section('css')
@stop

@section('js')
<script>
    //
</script>
@stop