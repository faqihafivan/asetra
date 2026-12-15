<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class OpeningBalanceTemplateExport implements FromView
{
    public function view(): View
    {
        return view('exports.opening_balance_template');
    }
}
