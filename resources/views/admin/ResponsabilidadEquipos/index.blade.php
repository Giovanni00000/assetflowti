@extends('adminlte::page')

@section('title', 'Responsabilidad de equipos')

@section('content_header')
    
    <nav aria-label="breadcrumb" style="font-size: 18pt">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;">Home</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ReportesTecnicos')}}" style="color:#17a2b8;">Reportes técnicos  e incidencias</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
    
  </ol>
</nav>
@stop

@section('content')
    <p>Constancia de responsabilidad de asignación de equipos.</p>
    <div class="card">
        <div class="col-md-12">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title"><b>Constancias</b></h3>

                <div class="card-tools">
                  <a href="{{url('/admin/ResponsabilidadEquipos/create')}}" class="btn btn-info btn-sm">Crear nueva constancia de entrega de equipo</a>
                    
                  
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                 <div class="table-responsive">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                  <thead>
                  <tr>
                    <th>Numero de documento</th>
                    <th>Equipo</th>
                    <th>Cantidad</th>
                    <th>Marca/Modelo</th>
                    <th> Serie MAC</th>
                    <th>Correlativo TI</th>
                    
                    <th>Nombre de empleado</th>
                    <th>Fecha de contratación</th>
                    <th>Puesto</th>
                    <th> Ubicacion</th>
                    <th>DNI de empleado</th>
                    <th>Lugar de firma</th>
                    <th>Fecha de firma</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                  </thead>
                  <tbody>
                    
                  
                </tr>
                @foreach ($constancias as $constancia)
                <tr>
                    <td>{{$constancia->numero_documento}}</td>
                    <td>{{$constancia->equipo}}</td>
                    <td>{{$constancia->cantidad}}</td>
                    <td>{{$constancia->marca_modelo}}</td>
                    <td>{{$constancia->serie_mac}}</td>
                    <td>{{$constancia->correlativo_ti}}</td>
                    <td>{{$constancia->nombre_empleado}}</td>
                    <td>{{$constancia->fecha_contratacion}}</td>
                    <td>{{$constancia->puesto}}</td>
                    <td>{{$constancia->ubicacion}}</td>
                    <td>{{$constancia->identidad_empleado}}</td>
                    <td>{{$constancia->lugar_firma}}</td>
                    <td>{{$constancia->fecha_firma}}</td>
                    <td>{{$constancia->observaciones}}</td>

                     <td>

                          <!--boton de editar-->
                            <div class="btn-group" role="group" aria-label="Basic example">
                                 <a href="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id . '/edit') }}" 
                                  class="btn btn-success"><i class="fas fa-edit"> </i> Editar</a>


                                    <!--boton de mostrar-->
                                  <a href="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id . '/show') }}" 
                                  class="btn btn-warning"><i class="fas fa-eye"> </i> Mostrar</a>


                                  <!--formulario de eliminar-->
                                <form action="{{ url('/admin/ResponsabilidadEquipos/' . $constancia->id) }}" id="delete-form{{$constancia->id}}"
                                  method="POST" style="display: inline;" >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                    class="btn btn-danger"; 
                                    onclick="preguntar{{$constancia->id}}(event)"><i class="fas fa-trash"></i>Eliminar
                                  </button>
                                </form>

                                <script>
                                  function preguntar{{$constancia->id}}(event) {
                                    event.preventDefault(); 
                                  Swal.fire({
                                        title: "¿Quieres eliminar la constancia?",
                                        text: "Este cambio es irreversible",
                                        icon: "warning",
                                        showCancelButton: true,
                                        confirmButtonColor: "#3085d6",
                                        cancelButtonColor: "#d33",
                                        confirmButtonText: "Si, eliminar",
                                        denyButtonText: "No, cancelar"
                                      }).then((result) => {
                                        if (result.isConfirmed) {
                                        //Swal.fire({
                                         // title: "Eliminado",
                                          //text: "Constancia eliminada correctamente",
                                          //icon: "success"
                                          
                                      //  });
                                             document.getElementById('delete-form{{$constancia->id}}').submit();
                                            }      // Envía el formulario para eliminar la constancia
                                      });
                                  
                                  }// Evita que el formulario se envíe inmediatamente
                                  
                                </script>
                            </div>
                          </td>

                    </tr>
                  
                @endforeach
                              </tbody>

                </table>






              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
    
@stop

@section('css')
   <style>
    /* Fondo transparente y sin borde en el contenedor */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: center; /* Centrar los botones */
        gap: 10px; /* Espaciado entre botones */
        margin-bottom: 15px; /* Separar botones de la tabla */
    }

    /* Estilo personalizado para los botones */
    #example1_wrapper .btn {
        color: #ffffff; /* Color del texto en blanco */
        border-radius: 4px; /* Bordes redondeados */
        padding: 5px 15px; /* Espaciado interno */
        font-size: 10px; /* TamaÃ±o de fuente */
    }

    /* Colores por tipo de botÃ³n */
    .btn-danger { background-color: #dc3545; border: none; }
    .btn-success { background-color: #28a745; border: none; }
    .btn-info { background-color: #17a2b8; border: none; }
    .btn-warning { background-color: #ffd207; color: #212529; border: none; }
    .btn-default { background-color: #6e7176; color: #212529; border: none; }



     @page { margin: 10px; } /* Reduce los márgenes de la página */
    table {
        width: 100%;
        table-layout: auto; /* Ayuda a controlar el ancho de columnas */
        word-wrap: break-word;
    }
    th, td {
        font-size: 10px; /* Reduce el tamaño de fuente si es necesario */
        padding: 5px;
    }
    </style>
@stop

@section('js')
    @section('js')
   
   <script>
    
                $(function() {
            $("#example1").DataTable({
                "pageLength": 10,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Constancias de entrega de equipos",
                    "infoEmpty": "Mostrando 0 a 0 de Constancias de entrega de equipos",
                    "infoFiltered": "(Filtrado de _MAX_ Constancias de entrega de equipos)",
                    "lengthMenu": "Mostrar _MENU_ Constancias de entrega de equipos",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscar:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Ãšltimo",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                "responsive": true,
                "lengthChange": true,
                "autoWidth": true,

            })
                
                
        }); 
</script>
@stop

