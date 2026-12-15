<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;

class GenericReportExport implements FromView
{
    public function __construct(
        private string $type,
        private Collection $data,
        private array $filter = [],
        private ?Collection $fundingSummary = null
    ) {}

    public function view(): View
    {
        return view('exports.generic_report', [
            'type' => $this->type,
            'data' => $this->data,
            'filter' => $this->filter,
            'fundingSummary' => $this->fundingSummary ?? collect(),
        ]);
    }
}
