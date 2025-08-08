<?php

namespace App\Http\Controllers;

use App\Exports\TugasExport;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TugasExportController extends Controller
{


public function exportExcel()
{
    $tanggal = Carbon::now()->format('Ymd_His');
    $fileName = 'data_tugas_' . $tanggal . '.xlsx';

    return Excel::download(new TugasExport, $fileName);
}

public function exportPdf()
{
    $tugas = Tugas::with('user')->get();
    $tanggal = Carbon::now()->format('d-m-Y');
    $jam     = Carbon::now()->format('H:i');

    $pdf = Pdf::loadView('tugas.pdf', compact('tugas', 'tanggal', 'jam'))
        ->setPaper('a4', 'landscape');

    $fileName = 'data_tugas_' . Carbon::now()->format('Ymd_His') . '.pdf';
    return $pdf->download($fileName);
}

}
