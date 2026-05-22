@extends('adminlte::page')

@section('title', 'Reportes técnicos')

@section('content_header')
    
    <nav aria-label="breadcrumb" style="font-size: 18pt">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{url('/admin')}}" style="color:#17a2b8;">Home</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ResponsabilidadEquipos')}}" style="color:#17a2b8;">Constancias de entrega de equipos</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/ReportesTecnicos')}}"style="color:#17a2b8;">Reportes técnicos e incidencias</a></li>
    <li class="breadcrumb-item"><a href="{{url('/admin/inventario')}}" style="color:#17a2b8;">Inventario de equipos</a></li>
    
  </ol>
</nav>
@stop

@section('content')
    <p>Reportes técnicos.</p>
    
    <div class="card">
        <div class="col-md-12">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title"><b>Reportes técnicos e incidencias</b></h3>

                <div class="card-tools">
                    <a href="{{url('/admin/ReportesTecnicos/create')}}" class="btn btn-info btn-sm">Crear nuevo reporte técnico o incidencia</a>
                  
                    
                  
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                
                <div class="table-responsive">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm"> <!-- tabla creada manualmente para ver la informacion de los datos existentes -->
                  <thead>  
                  <tr>
                        
                        <th>Fecha de reporte</th>
                        <th>Codigo de empleado</th>
                        <th>Nombre de empleado</th>
                        <th>Centro costo</th>
                        <th>Departamento</th>
                        <th>Equipo</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Numero de serie</th>
                        <th>Sociedad</th>
                        <th>Tecnico responsable</th>
                        <th>Correlativo TI</th>
                        <th>Numero de activo</th>
                        <th>Requiere cambio</th>
                        <th>Detalle del problema</th>
                        <th>Detalle de solucion</th>
                        <th>Acciones</th>
                  </thead>
                  <tbody>
                    </tr>
                    @foreach($reportestecnicos as $reporte)
                    <tr>
                        
                        <td>{{ $reporte->fecha_reporte }}</td>
                        <td>{{ $reporte->codigo_empleado }}</td>
                        <td>{{ $reporte->nombre_empleado }}</td>
                        <td>{{ $reporte->centro_costo }}</td>
                        <td>{{ $reporte->departamento }}</td>
                        <td>{{ $reporte->equipo }}</td>
                        <td>{{ $reporte->marca }}</td>
                        <td>{{ $reporte->modelo }}</td>
                        <td>{{ $reporte->serie }}</td>
                        <td>{{ $reporte->sociedad }}</td>
                        <td>{{ $reporte->tecnico_responsable }}</td>
                        <td>{{ $reporte->correlativo_ti }}</td>
                        <td>{{ $reporte->numero_activo }}</td>
                        <td>{{ $reporte->requiere_cambio }}</td>
                        <td>{{ $reporte->detalle_problema }}</td>
                        <td>{{ $reporte->detalle_solucion }}</td>

                        <td>

                          <!--boton de editar-->
                            <div class="btn-group" role="group" aria-label="Basic example">
                                 <a href="{{ url('/admin/ReportesTecnicos/' . $reporte->id . '/edit') }}" 
                                  class="btn btn-success"><i class="fas fa-edit"> </i> Editar</a>


                                    <!--boton de mostrar-->
                                  <a href="{{ url('/admin/ReportesTecnicos/' . $reporte->id . '/show') }}" 
                                  class="btn btn-warning"><i class="fas fa-eye"> </i> Mostrar</a>


                                  <!--formulario de eliminar-->
                                <form action="{{ url('/admin/ReportesTecnicos/' . $reporte->id) }}" id="delete-form{{$reporte->id}}"
                                  method="POST" style="display: inline;" >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                    class="btn btn-danger"; 
                                    onclick="preguntar{{$reporte->id}}(event)"><i class="fas fa-trash"></i>Eliminar
                                  </button>

                                  
                                  
                                </form>


                                <script>
                                  function preguntar{{$reporte->id}}(event) {
                                    event.preventDefault(); 
                                  Swal.fire({
                                        title: "¿Quieres eliminar el reporte?",
                                        text: "Este cambio es irreversible",
                                        icon: "warning",
                                        showCancelButton: true,
                                        confirmButtonColor: "#17a2b8",
                                        cancelButtonColor: "#d33",
                                        confirmButtonText: "Si, eliminar",
                                        denyButtonText: "No, cancelar"
                                      }).then((result) => {
                                        if (result.isConfirmed) {
                                        //Swal.fire({
                                         // title: "Eliminado",
                                          //text: "Reporte eliminado correctamente",
                                          //icon: "success"
                                          
                                      //  });
                                             document.getElementById('delete-form{{$reporte->id}}').submit();
                                            }      // Envía el formulario para eliminar el reporte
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
   
   <script>
    
                $(function() {
            $("#example1").DataTable({
                "pageLength": 10,
                "language": {
                    "emptyTable": "No hay informaciÃ³n",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Reportes técnicos",
                    "infoEmpty": "Mostrando 0 a 0 de Reportes técnicos",
                    "infoFiltered": "(Filtrado de _MAX_ Reportes técnicos)",
                    "lengthMenu": "Mostrar _MENU_ Reportes técnicos",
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
                
                //BOTONES DE EXCEL IMPRIMIR Y PDF
                /*
                buttons: [{
                        text: '<i class="fas fa-file-excel"></i> EXCEL',
                        extend: 'excel',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15] // Exportar todas las columnas excepto la de acciones
                        },
                        className: 'btn btn-success'
                    },
                    {
                        text: '<i class="fas fa-print"></i> IMPRIMIR Y PDF',
                        extend: 'print',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15] // Exportar todas las columnas excepto la de acciones
                        },
                        className: 'btn btn-danger'
                    }
                ]
                      }).buttons().container().appendTo('#example1_wrapper .row:eq(0)'); */
        }); 
</script>
@stop
