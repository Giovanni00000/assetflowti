<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Técnico</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin-bottom: 100px;
        }

        .card {
            border: 1px solid #ccc;
            padding: 15px;
        }

        .header {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .row {
            width: 100%;
            display: block;
            margin-bottom: 10px;
        }

        .col {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
        }

        .section {
            margin-bottom: 10px;
        }

        .hr {
            border-top: 1px solid #999;
            margin: 10px 0;
        }
        .footer{
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;

    background: #17a2b8;
    color: white;

    height: 60px;

    padding: 15px;
}
    </style>
</head>

<body>
    <img src="{{ public_path('img/ladyleelogo.png') }}" width="150" style="display: block; margin: 0 auto 20px auto;">

<div class="card">
    {{--Se referencia a cada campo para poder mostrar los datos--}}
    <div class="header">
        <h3>Departamento de Tecnología de Información (TI)</h3>
        
    </div>
    <h3>REPORTE TÉCNICO</h3>

    <div class="row">
        <div class="col">
            <p><span class="label">Fecha:</span> {{ $reporteTecnico->fecha_reporte }}</p>
            <p><span class="label">Código de empleado:</span> {{ $reporteTecnico->empleado->codigo_empleado }}</p>
            <p><span class="label">Nombre del empleado:</span> {{ $reporteTecnico->empleado->nombre_empleado ?? $reporteTecnico->empleado->nombre }}</p>
            <p><span class="label">Puesto:</span> {{ $reporteTecnico->empleado->puesto->nombre ?? 'N/A' }}</p>
            <p><span class="label">Departamento:</span> {{ $reporteTecnico->empleado->departamento->nombre ?? 'N/A' }}</p>
            <p><span class="label">Técnico responable:</span> {{ $reporteTecnico->tecnico_responsable }}</p>
        </div>

        <div class="col">
            <p><span class="label">Equipo:</span> {{ $reporteTecnico->equipo->tipo->nombre }}</p>
            <p><span class="label">Marca:</span> {{ $reporteTecnico->equipo->marca }}</p>
            <p><span class="label">Modelo:</span> {{ $reporteTecnico->equipo->modelo }}</p>
            <p><span class="label">Serie/MAC:</span> {{ $reporteTecnico->equipo->serie }}</p>
            <p><span class="label">Activo:</span> {{ $reporteTecnico->equipo->numero_activo ?? 'N/A' }}</p>
            <p><span class="label">Correlativo TI:</span> {{ $reporteTecnico->equipo->correlativo_TI }}</p>
        </div>
    </div>

    <div class="hr"></div>

    <div class="section">
        <p><span class="label">¿Requiere cambio?: </span> {{ $reporteTecnico->requiere_cambio }}</p>
        
    </div>

    <div class="hr"></div>

    <div class="section">
        <p class="label">Detalle del problema:</p>
    
        <p>{{ $reporteTecnico->detalle_problema }}</p>
    </div>


    <div class="section">
        <p class="label">Detalle de solución:</p>
        <p>{{ $reporteTecnico->detalle_solucion }}</p>
    </div>

</div>

<table style="width: 100%; margin-top: 40px;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p><b>Firma Jefe de Soporte</b></p>
        </br>
    </br>
    @if($reporteTecnico->firma_jefesoporte)

    <img src="{{ public_path('storage/'.$reporteTecnico->firma_jefesoporte) }}"
         width="180"
         height="80">

@else

    <p>Sin firma</p>

@endif
<p><b>___________________________</b></p>
        </td>

        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p><b>Firma Jefe de Infraestructura</b></p>
            </br>
    </br>
            

         @if($reporteTecnico->firma_jefeinfraestructura)

    <img src="{{ public_path('storage/'.$reporteTecnico->firma_jefeinfraestructura) }}"
         width="180"
         height="80">

@else

    <p>Sin firma</p>

@endif
<p><b>___________________________</b></p>
        </td>
    </tr>
</table>
</div>
<div class="footer">
    <p>
        Departamento de Tecnología de Información (TI)
    </p>

    <p>
        © Corporación LadyLee. Todos los Derechos Reservados 2026
    </p>
</div>
</body>
</html>