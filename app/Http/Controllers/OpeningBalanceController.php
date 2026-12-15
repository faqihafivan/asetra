<?php

namespace App\Http\Controllers;

use App\Exports\OpeningBalanceTemplateExport;
use App\Imports\OpeningBalanceImport;
use App\Models\AssetUnit;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Services\OpeningBalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class OpeningBalanceController extends Controller
{
    public function index(): View
    {
        $items = Item::where('item_type', 'aset')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $fundingSources = FundingSource::orderBy('name')->get();
        $recentInitialUnits = AssetUnit::with(['item', 'location', 'fundingSource', 'creator'])
            ->where('is_initial_balance', true)
            ->latest()
            ->paginate(15);

        return view('opening_balances.index', compact('items', 'locations', 'fundingSources', 'recentInitialUnits'));
    }

    public function store(Request $request, OpeningBalanceService $service): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'funding_source_id' => 'nullable|exists:funding_sources,id',
            'purchase_year' => 'required|integer|min:1990|max:' . date('Y'),
            'quantity' => 'required|integer|min:1|max:500',
            'unit_price' => 'nullable|numeric|min:0',
            'condition' => 'required|in:B,KB,RB,HILANG',
            'serial_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|mimetypes:image/jpeg,image/png,image/webp|max:5120',
        ], [
            'item_id.required' => 'Barang aset wajib dipilih.',
            'location_id.required' => 'Ruangan penempatan wajib dipilih.',
            'purchase_year.required' => 'Tahun perolehan wajib diisi.',
            'quantity.required' => 'Jumlah unit wajib diisi.',
        ]);

        try {
            $units = $service->createOpeningBalance($validated, Auth::id(), $request->file('photo'));

            return redirect()->route('opening_balances.index')
                ->with('success', "Berhasil mencatat {$units->count()} unit saldo awal aset lama ke KIR ruangan.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new OpeningBalanceTemplateExport(), 'template_saldo_awal_aset_smkn3palu.xlsx');
    }

    public function importExcel(Request $request, OpeningBalanceService $service): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|mimetypes:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/zip,text/csv,text/plain,application/csv|max:5120',
        ], [
            'file.required' => 'File Excel wajib dipilih.',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
        ]);

        try {
            $import = new OpeningBalanceImport($service, Auth::id());
            Excel::import($import, $request->file('file'));

            $msg = "Import selesai: {$import->importedCount} unit aset lama berhasil ditambahkan.";
            if (!empty($import->errors)) {
                $msg .= ' Beberapa baris dilewati: ' . implode(' | ', array_slice($import->errors, 0, 3));
            }

            return redirect()->route('opening_balances.index')->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor Excel: ' . $e->getMessage());
        }
    }
}
