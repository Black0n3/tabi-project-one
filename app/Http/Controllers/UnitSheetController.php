<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Support\PortalProject;
use App\Support\UnitSheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

/**
 * A4 PDF prezentacija stana, otvara se u pregledniku. S portalom se ranije podijeljene poveznice
 * preusmjeravaju na prezentaciju koju izrađuje portal, s tekućom cijenom.
 */
class UnitSheetController extends Controller
{
    public function __invoke(Unit $unit, PortalProject $portal): Response
    {
        if ($project = $portal->data()) {
            $url = $portal->units($project)->firstWhere('code', $unit->code)['sheet'] ?? null;

            abort_unless($url !== null, 404);

            return redirect()->away($url);
        }

        // dompdf ovdje drži predmemoriju fontova.
        File::ensureDirectoryExists(storage_path('fonts'));

        $sheet = new UnitSheet($unit);

        return Pdf::loadView('pdf.unit-sheet', $sheet->data())
            ->setPaper('a4', 'landscape')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isFontSubsettingEnabled' => true])
            ->stream($sheet->filename());
    }
}
