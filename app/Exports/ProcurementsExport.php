<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProcurementsExport implements FromView, ShouldAutoSize
{
    protected $procurements;
    protected ?Collection $fundingSummary;
    protected ?string $semester;

    public function __construct($procurements, ?Collection $fundingSummary = null, ?string $semester = null)
    {
        $this->procurements = $procurements;
        $this->fundingSummary = $fundingSummary ?? collect();
        $this->semester = $semester;
    }

    public function view(): View
    {
        return view('exports.procurements_excel', [
            'procurements' => $this->procurements,
            'fundingSummary' => $this->fundingSummary,
            'semester' => $this->semester,
        ]);
    }
}
