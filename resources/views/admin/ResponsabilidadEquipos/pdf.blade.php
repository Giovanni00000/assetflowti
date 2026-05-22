<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Constancia de responsabilidad por aceptación de equipo</title>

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
    <p><span class="label">Fecha de firma de constancia:</span> {{ $constancia->fecha_firma }}</p>

<div class="card">

    <div class="header">
        CONSTANCIA DE RESPONSABILIDAD POR ACEPTACIÓN DE EQUIPO
        
    </div>

    <div class="row">
        <div class="col">
            <p><span class="label">Fecha de firma de constancia:</span> {{ $constancia->fecha_firma }}</p>
            <p><span class="label">Número de documento:</span> {{ $constancia->numero_documento }}</p>
            <p><span class="label">Equipo:</span> {{ $constancia->equipo }}</p>
            <p><span class="label">Cantidad:</span> {{ $constancia->cantidad }}</p>
            
            <p><span class="label">Marca o modelo:</span> {{ $constancia->marca_modelo }}</p>
            <p><span class="label">Serie o MAC:</span> {{ $constancia->serie_mac }}</p>
            <p><span class="label">Correlativo TI:</span> {{ $constancia->correlativo_ti }}</p>
            <p><span class="label">Observaciones:</span> {{ $constancia->observaciones }}</p>
        </div>

        <div class="col">
            <p><span class="label">Nombre del empleado:</span> {{ $constancia->nombre_empleado }}</p>
            <p><span class="label">Fecha de contratación:</span> {{ $constancia->fecha_contratacion }}</p>
            <p><span class="label">Puesto:</span> {{ $constancia->puesto }}</p>
            <p><span class="label">Ubicación de firma de constancia:</span> {{ $constancia->ubicacion }}</p>
            <p><span class="label">DNI del empleado:</span> {{ $constancia->identidad_empleado }}</p>
            <p><span class="label">Lugar de firma:</span> {{ $constancia->lugar_firma }}</p>
            
        </div>
    </div>

    

<table style="width: 100%; margin-top: 40px;">
    <tr>
        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p><b>Firma de colaborador</b></p>
        </br>
    </br>
            

         @if($constancia->firma_colaborador)

    <img src="{{ public_path('storage/'.$constancia->firma_colaborador) }}"
         width="180"
         height="80">



@endif
<p><b>___________________________</b></p>
        </td>

        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p><b>Firma de entregado IT</b></p>
            </br>
    </br>
            

         @if($constancia->firma_entregadoTI)

    <img src="{{ public_path('storage/'.$constancia->firma_entregadoTI) }}"
         width="180"
         height="80">



@endif
<p><b>___________________________</b></p>
        </td>

        <td style="width: 50%; text-align: center; vertical-align: top;">
            <p><b>Firma de autorizado</b></p>
            </br>
    </br>
            

         @if($constancia->firma_autorizado)

    <img src="{{ public_path('storage/'.$constancia->firma_autorizado) }}"
         width="180"
         height="80">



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