<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Constancia de Responsabilidad de Equipo - {{ $constancia->numero_documento }}</title>

    <style>
        @page {
            margin: 40px 40px 80px 40px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 20px;
            color: #111;
        }

        /* Estructura en tablas para evitar desajustes en DomPDF */
        .table-datos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .table-datos td {
            width: 50%;
            vertical-align: top;
            padding: 4px 10px;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        /* Tabla de Equipos */
        .table-equipos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 15px;
            
            
        }

        .table-equipos th {
            background-color: #000000;
            color: white;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border: 1px solid #000000;
            
        }

        .table-equipos td {
            padding: 6px;
            border: 1px solid #000000;
            vertical-align: top;
        }

        .hr {
            border-top: 1px solid #999;
            margin: 15px 0;
        }

        /* Sección de Firmas Estructurada */
        .table-firmas {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            text-align: center;
        }

        .table-firmas td {
            width: 33.33%;
            vertical-align: bottom;
            padding: 10px;
        }

        .signature-box {
            min-height: 80px;
            margin-bottom: 5px;
        }

        .signature-box img {
            width: 140px;
            height: 70px;
            object-fit: contain;
        }

        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            background: #17a2b8;
            color: white;
            height: 45px;
            text-align: center;
            padding-top: 8px;
            font-size: 10px;
        }
    </style>
</head>

<body>
     @if(file_exists(public_path('img/ladyleelogo.png')))
        <img src="{{ public_path('img/ladyleelogo.png') }}" width="150" style="display: block; margin: 0 auto 20px auto;">
    @else
        <h2 style="color: #17a2b8; margin: 0;">CORPORACIÓN LADY LEE</h2>
    @endif

<div style="text-align:center;">
    
   
</div>
{{--Se referencia a cada campo para poder mostrar los datos--}}

<div class="header">
    <h3>Departamento de informacion y tecnologia (IT)</h3>
    CONSTANCIA DE RESPONSABILIDAD POR ACEPTACIÓN DE EQUIPOS
</div>

<div><p>Yo <strong>{{$constancia->nombre_empleado ?? $constancia->empleado->nombre}}</strong> contratado (a) en fecha <strong>{{ $constancia->empleado->fecha_contratacion ? \Carbon\Carbon::parse($constancia->fecha_contratacion)->format('d/m/Y') : 'N/A' }}</strong>
    para laborar en el puesto de <strong>{{ $constancia->puesto }}</strong> en el departamento de <strong>{{ $constancia->ubicacion }}</strong>, por este medio HAGO CONSTAR: Que recibi de Corporacion Lady Lee las siguientes herramientas, equipos y/o accesorios a continuacion: </p>
</div>

{{--
<table class="table-datos" style="border: 1px solid #ccc; padding: 10px 0;">
    <tr>
        <td>
            <p><span class="label">N° Documento:</span> <strong style="font-size: 12px; color: #17a2b8;">{{ $constancia->numero_documento }}</strong></p>
            <p><span class="label">Fecha Emisión:</span> {{ \Carbon\Carbon::parse($constancia->fecha)->format('d/m/Y') }}</p>
            <p><span class="label">Lugar firma:</span> {{ $constancia->lugar_firma }}</p>
            <p><span class="label">Fecha firma:</span> {{ \Carbon\Carbon::parse($constancia->fecha_firma)->format('d/m/Y') }}</p>
            <p><span class="label">Observaciones:</span> {{ $constancia->observacion ?? 'Sin observaciones generales.' }}</p>
        </td>

        <td>
            <p><span class="label">Empleado:</span> {{ $constancia->nombre_empleado ?? $constancia->empleado->nombre ?? 'N/A' }}</p>
            <p><span class="label">DNI / Identidad:</span> {{ $constancia->identidad_empleado }}</p>
            <p><span class="label">Puesto:</span> {{ $constancia->puesto }}</p>
            <p><span class="label">Ubicación / Depto:</span> {{ $constancia->ubicacion }}</p>
            <p><span class="label">Fecha contratación:</span> {{ $constancia->empleado->fecha_contratacion ? \Carbon\Carbon::parse($constancia->fecha_contratacion)->format('d/m/Y') : 'N/A' }}</p>
        </td>
    </tr>
</table>
--}}

<h4 style="color: #17a2b8; margin-bottom: 5px; margin-top: 20px;">DETALLE DE EQUIPO ASIGNADO</h4>

<table class="table-equipos">
    <thead>
        <tr>
            <th style="width: 5%;">No.</th>
            <th style="width: 15%;">Herramienta/Equipo</th>
            <th style="width: 30%;">Marca/Modelo</th>
            <th style="width: 25%;">Serie/MAC</th>
            <th style="width: 25%;">CORRELATIVO TI </th>
        </tr>
    </thead>
    <tbody>
        @forelse($constancia->equipos as $eq)
            <tr>
                <td><strong>{{$eq->id}}</strong></td>
                
                <td>{{ $eq->nombre ?? $eq->tipo->nombre ?? 'Equipo' }}</td>
                <td>{{ $eq->marca }} / {{ $eq->modelo }}</td>
                <td><code>{{ $eq->numero_serie ?? $eq->serie ?? 'N/A' }}</code></td>
                <td><strong>{{ $eq->correlativo_TI }}</strong></td>
            </tr>
            {{-- Si el equipo tiene una observación particular en la entrega, se le añade una fila delgada abajo --}}
            @if(!empty($eq->pivot->observacion) || !empty($eq->pivot->estado_entrega))
                <tr>
                    <td colspan="5" style="background-color: #f8f9fa; font-size: 10px; color: #000000; padding: 4px 8px; border-top: none;">
                        <strong>Estado entrega:</strong> {{ $eq->pivot->estado_entrega ?? 'Bueno' }} 
                        @if(!empty($eq->pivot->observacion))
                            | <strong>Observacion adicional:</strong> {{ $eq->pivot->observacion }}
                        @endif
                    </td>
                </tr>
            @endif
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777;">No hay registros de hardware en este documento.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="hr"></div>

<div><p>De igual manera, por este acto autorizo a la Corporacion Lady Lee para que en caso de extravio, perdida o uso inadecuado de dichas herramientas, equipos y accesiorios que
    deterioren los mismos de tal forma que no puedan utilizarse para los fines que han sido destinados, me sean deducidos de mis salarios o prestaciones. Es entendido que esta autorizacion no aplica para casos de deterioro por el uso normal de los
    equipos, herramientas y accesorios. </p>
</br>
<p>Para constancia, firmo en el departamento de <strong>{{$constancia->ubicacion}}</strong> en fecha <strong>{{ \Carbon\Carbon::parse($constancia->fecha_firma)->format('d/m/Y') }}</strong></p>
</div>

<table class="table-firmas">
    <tr>

<td>
            <div class="signature-box">
               
            </div>
            {{ $constancia->identidad_empleado }} 
            <p style="margin: 0;">_____________________</p>
            <p style="margin: 2px 0 0 0; font-weight: bold;">No.Identidad</p>
        
        </td>





        <td>
            <div class="signature-box">
                @if($constancia->firma_colaborador && file_exists(public_path('storage/'.$constancia->firma_colaborador)))
                    <img src="{{ public_path('storage/'.$constancia->firma_colaborador) }}">
                @else
                    <div style="height: 70px;"></div>
                @endif
            </div>
            <p style="margin: 0;">_____________________</p>
            <p style="margin: 2px 0 0 0; font-weight: bold;">Colaborador</p>
        </td>

        <td>
            <div class="signature-box">
                @if($constancia->firma_entregadoTI && file_exists(public_path('storage/'.$constancia->firma_entregadoTI)))
                    <img src="{{ public_path('storage/'.$constancia->firma_entregadoTI) }}">
                @else
                    <div style="height: 70px;"></div>
                @endif
            </div>
            <p style="margin: 0;">_____________________</p>
            <p style="margin: 2px 0 0 0; font-weight: bold;">Entregado TI</p>
        </td>

        <td>
            <div class="signature-box">
                @if($constancia->firma_autorizado && file_exists(public_path('storage/'.$constancia->firma_autorizado)))
                    <img src="{{ public_path('storage/'.$constancia->firma_autorizado) }}">
                @else
                    <div style="height: 70px;"></div>
                @endif
            </div>
            <p style="margin: 0;">_____________________</p>
            <p style="margin: 2px 0 0 0; font-weight: bold;">Autorizado</p>
        </td>
    </tr>
</table>

<div class="footer">
    Departamento de Tecnología de Información (TI)<br>
    © Corporación LadyLee - 2026
</div>

</body>
</html>