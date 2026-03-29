<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Contabilidad</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            padding: 20px;
        }

        .page {
            page-break-after: always;
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e0e0e0;
            font-weight: bold;
            text-align: center;
        }

        td {
            height: 20px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .currency {
            text-align: right;
            font-family: 'Courier New', monospace;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-around;
            font-size: 10px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
            width: 150px;
        }

        .seal {
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
        }

        @media print {
            body {
                padding: 0;
            }
            .page {
                margin: 0;
                page-break-after: always;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>IGLESIA DE DIOS EN EL JAGUEY</h1>
            <p>DEL DISTRITO N° 5</p>
            <h2 style="font-size: 12px; margin-top: 10px;">CONTABILIDAD DE CONSEJO LOCAL</h2>
            <p>CORRESPONDIENTE AL MES DE {{ \Carbon\Carbon::createFromDate($anio, $mes, 1)->format('F') }} DEL AÑO {{ $anio }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 10%">F</th>
                    <th style="width: 50%">DETALLE</th>
                    <th style="width: 13%">DEBE</th>
                    <th style="width: 13%">HABER</th>
                    <th style="width: 14%">SALDO</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $saldo = 0;
                    $total_debe = 0;
                    $total_haber = 0;
                @endphp

                @foreach ($movimientos as $mov)
                    @php
                        $saldo += $mov['debe'] - $mov['haber'];
                        $total_debe += $mov['debe'];
                        $total_haber += $mov['haber'];
                    @endphp
                    <tr>
                        <td class="text-center">{{ $mov['fecha']->format('d') }}</td>
                        <td>{{ $mov['descripcion'] }}</td>
                        <td class="currency">${{ $mov['debe'] > 0 ? number_format($mov['debe'], 2) : '' }}</td>
                        <td class="currency">${{ $mov['haber'] > 0 ? number_format($mov['haber'], 2) : '' }}</td>
                        <td class="currency">${{ number_format($saldo, 2) }}</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="2">TOTAL</td>
                    <td class="currency">${{ number_format($total_debe, 2) }}</td>
                    <td class="currency">${{ number_format($total_haber, 2) }}</td>
                    <td class="currency">${{ number_format($saldo_final, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <div>
                <p style="margin-bottom: 30px;">_______________________________</p>
                <p>FIRMA PASTOR</p>
            </div>
            <div>
                <p style="margin-bottom: 30px;">_______________________________</p>
                <p>FIRMA TESORERO</p>
            </div>
        </div>

        <div class="seal">
            <p>SELLO</p>
        </div>
    </div>
</body>
</html>
