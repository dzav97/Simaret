<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequestDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    //
    public function index(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = MaterialRequestDetail::with(['material', 'materialRequest.project']);

        if ($start && $end) {
            $query->whereHas('materialRequest', function ($q) use ($start, $end) {
                $q->whereBetween('tanggal_pengajuan', [$start, $end]);
            });
        }

        $details = $query->get();

        // Group by project_id dari relasi materialRequest
        $grouped = $details->groupBy(fn ($item) => $item->materialRequest->project_id ?? 'tanpa_proyek');

        return view('rekap.index', [
            'materials' => $grouped,
            'start' => $start,
            'end' => $end
        ]);
    }

    public function exportPdf(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $query = MaterialRequestDetail::with(['materialRequest.project', 'material'])
            ->whereHas('materialRequest', function ($q) use ($start, $end) {
                if ($start) $q->whereDate('tanggal_pengajuan', '>=', $start);
                if ($end) $q->whereDate('tanggal_pengajuan', '<=', $end);
            });

        $materials = $query->get()
            ->groupBy(fn($item) => $item->materialRequest->project_id);

        $pdf = Pdf::loadView('rekap.export', compact('materials'))->setPaper('a4', 'portrait');

        return $pdf->stream('rekap-material.pdf');
    }

}
