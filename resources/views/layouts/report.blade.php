<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reporte') - Iglesia El Jaguey</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: white;
            color: #333;
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 20mm;
            background: white;
        }

        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .container {
                max-width: none;
                margin: 0;
                padding: 10mm;
            }

            .no-print {
                display: none !important;
            }

            a {
                color: #000;
                text-decoration: none;
            }

            button {
                display: none !important;
            }
        }

        @page {
            size: A4;
            margin: 0.5cm;
        }

        .header-controls {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: flex-end;
        }

        .header-controls a,
        .header-controls button {
            padding: 10px 20px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .header-controls button {
            background: #10b981;
        }

        .header-controls a:hover {
            background: #2563eb;
        }

        .header-controls button:hover {
            background: #059669;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container">
        {{-- Botones de control (solo en pantalla, no en impresión) --}}
        <div class="header-controls no-print">
            @yield('controls')
        </div>

        {{-- Contenido del reporte --}}
        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
