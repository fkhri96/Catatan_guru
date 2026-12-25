<?php

namespace App\Exports;

use App\Services\RekapAbsensi;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapAbsensiExport implements FromView, ShouldAutoSize
{
    public function __construct(private RekapAbsensi $rekap)
    {
    }

    public function view(): View
    {
        return view('guru.absensi.rekap-excel', ['rekap' => $this->rekap]);
    }
}
