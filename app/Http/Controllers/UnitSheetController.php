<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Support\UnitSheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

/**
 * Preuzimanje A4 PDF prezentacije stana.
 */
class UnitSheetController extends Controller
{
    public function __invoke(Unit $unit): Response
    {
        // dompdf ovdje drži predmemoriju fontova.
        File::ensureDirectoryExists(storage_path('fonts'));

        $sheet = new UnitSheet($unit);

        return Pdf::loadView('pdf.unit-sheet', $sheet->data())
            ->setPaper('a4', 'landscape')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isFontSubsettingEnabled' => true])
            ->download($sheet->filename());
    }
}
