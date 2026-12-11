<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReporteRequest;
use App\Services\Reportes;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Carbon;

class ReporteController extends Controller
{
    public function show(ReporteRequest $request, string $tipo, Reportes $reportes)
    {
        return view('reportes.show', $this->datos($request, $tipo, $reportes));
    }

    public function pdf(ReporteRequest $request, string $tipo, Reportes $reportes)
    {
        $datos = $this->datos($request, $tipo, $reportes);
        $pdf = new Dompdf(new Options(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false]));
        $pdf->setPaper('a4');
        $pdf->loadHtml(view('reportes.pdf', $datos)->render(), 'UTF-8');
        $pdf->render();

        $pagina = $pdf->getCanvas();
        $letra = $pdf->getFontMetrics()->getFont('DejaVu Sans');
        $pagina->page_text(36, $pagina->get_height() - 25, 'WingControl', $letra, 8, [0.3, 0.3, 0.3]);
        $pagina->page_text($pagina->get_width() - 107, $pagina->get_height() - 25, '{PAGE_NUM} / {PAGE_COUNT}', $letra, 8, [0.3, 0.3, 0.3]);

        $archivo = $tipo.'-'.$datos['desde'].($datos['desde'] === $datos['hasta'] ? '' : '-'.$datos['hasta']);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$archivo.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function datos(ReporteRequest $request, string $tipo, Reportes $reportes): array
    {
        $esDiario = in_array($tipo, Reportes::DIARIOS, true);
        $hoy = today()->toDateString();
        $filtros = $request->validated();
        if ($esDiario) {
            $desde = $hasta = $filtros['fecha'] ?? $hoy;
        } else {
            $desde = $filtros['desde'] ?? $filtros['hasta'] ?? $hoy;
            $hasta = $filtros['hasta'] ?? $desde;
        }

        $inicio = Carbon::parse($desde)->format('d/m/Y');
        $fin = Carbon::parse($hasta)->format('d/m/Y');

        return $reportes->generar($tipo, $desde, $hasta) + [
            'tipo' => $tipo,
            'titulo' => Reportes::TITULOS[$tipo],
            'tipos' => Reportes::TITULOS,
            'esDiario' => $esDiario,
            'exportable' => in_array($tipo, Reportes::EXPORTABLES, true),
            'desde' => $desde,
            'hasta' => $hasta,
            'periodo' => $inicio === $fin ? $inicio : "{$inicio} al {$fin}",
        ];
    }
}
