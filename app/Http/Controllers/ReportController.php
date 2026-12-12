<?php

namespace App\Http\Controllers;

use App\Models\TrainSchedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function pdf(): Response
    {
        $schedules = TrainSchedule::query()->orderBy('departure_time')->get();
        $pdf = Pdf::loadView('reports.schedules', compact('schedules'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-jadwal-mrt.pdf');
    }
}
