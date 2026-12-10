<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Albarán #{{ $albaran->numero }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            color: #111;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
        }
        .empresa-nombre {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .empresa-marca {
            color: #26443f;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .empresa-info {
            font-size: 11px;
            color: #000;
        }
        .linea-punteada {
            border-top: 1px dotted #000;
            margin: 12px 0;
            width: 100%;
        }
        .datos-albaran {
            margin: 14px 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0;
        }
        th {
            text-align: left;
            font-weight: bold;
            border-bottom: 1px solid #000;
            padding: 6px 4px;
        }
        td {
            padding: 6px 4px;
            border-bottom: 1px solid #ddd;
        }
        .cantidad {
            width: 11%;
            text-align: right;
        }
        .descripcion {
            width: 45%;
            text-align: left;
        }
        .precio {
            width: 20%;
            text-align: right;
        }
        .total-linea {
            width: 24%;
            text-align: right;
        }
        .totales {
            margin: 18px 0 0 auto;
            width: 60%;
            text-align: right;
            font-size: 11px;
        }
        .totales div {
            margin: 5px 0;
        }
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="empresa-marca">TINTORERIA 7'S PRO-ECOLOGICA</div>
        <div class="empresa-nombre">
            MAXIMO AMBROSSIO
        </div>
        <div class="empresa-info">
            40510501Y<br>
            Gravina, 35 TEL: 972152202
        </div>
    </div>

    <div class="linea-punteada"></div>

    <div class="datos-albaran">
        Fecha: {{ date('d/m/Y') }}    REF: {{ $albaran->numero }}<br>
        CLIENTE: {{ $albaran->cliente->nombre }}<br>
        @if($albaran->cliente->direccion)
        DIR: {{ $albaran->cliente->direccion }}<br>
        @endif
        @if($albaran->cliente->telefono)
        TEL: {{ $albaran->cliente->telefono }}
        @endif
    </div>

    <div class="linea-punteada"></div>

    <table>
        <thead>
            <tr>
                <th class="cantidad">Cant</th>
                <th class="descripcion">Descripción</th>
                <th class="precio">P.Unit<br>(IVA incl.)</th>
                <th class="total-linea">Importe<br>(IVA incl.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($albaran->productos as $producto)
            <tr>
                <td class="cantidad">{{ number_format($producto->pivot->cantidad, 2) }}</td>
                <td class="descripcion">{{ strtolower($producto->nombre) }}</td>
                <td class="precio">{{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                <td class="total-linea">{{ number_format($producto->pivot->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="linea-punteada"></div>

    <div class="totales">
        <div style="margin-top: 5px; font-weight: bold;">
            Total albarán (IVA incluido): {{ number_format($albaran->total, 2) }} €
        </div>
    </div>

    <div class="linea-punteada"></div>

    <div class="footer">
        Total piezas: {{ $albaran->productos->sum('pivot.cantidad') }}<br>
        {{ date('d/m/Y H:i') }}
    </div>
</body>
</html> 