<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }} | WingControl</title>
    <style>
        @page { margin: 36pt 36pt 43pt; }
        body { color: #242424; font: 9pt "DejaVu Sans", sans-serif; margin: 0; }
        .marca { color: #a64004; font-size: 10pt; font-weight: bold; margin: 0 0 5pt; }
        h1 { color: #171717; font-size: 22pt; margin: 0 0 4pt; }
        .periodo { color: #555; margin: 0 0 14pt; }
        .resumen { background: #fff2e8; margin: 0 0 12pt; padding: 8pt 10pt; page-break-inside: avoid; }
        .dato { margin: 2pt 0; }
        dt, dd { display: inline; margin: 0 7pt 0 0; }
        dd { font-weight: bold; }
        h2 { font-size: 12pt; margin: 12pt 0 5pt; page-break-after: avoid; }
        table { border-collapse: collapse; table-layout: fixed; width: 100%; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #dedbd8; padding: 5pt 6pt; text-align: left; vertical-align: top; word-wrap: break-word; }
        th { background: #292624; color: #fff; }
        tr:nth-child(even) td { background: #f8f7f6; }
        .text-muted { color: #606060; }
    </style>
</head>
<body>
    <p class="marca">WingControl</p>
    <h1>{{ $titulo }}</h1>
    <p class="periodo">{{ $periodo }}</p>
    @if($tipo === 'inventario')
        <p class="text-muted">Las fechas filtran los movimientos. El saldo mostrado corresponde a la existencia actual.</p>
    @endif
    @include('reportes.contenido')
</body>
</html>
