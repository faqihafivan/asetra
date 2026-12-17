<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnAssetLoanRequest;
use App\Http\Requests\StoreAssetLoanRequest;
use App\Models\AssetLoan;
use App\Models\AssetUnit;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\AssetLoanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssetLoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = AssetLoan::with(['assetUnit.item', 'assetUnit.location', 'creator', 'returner']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhere('borrower_name', 'like', "%{$search}%")
                  ->orWhereHas('assetUnit', fn ($uq) => $uq->where('asset_code', 'like', "%{$search}%"));
            });
        }

        $loans = $query->latest('loan_date')->latest('id')->paginate(15)->withQueryString();

        return view('asset_loans.index', compact('loans'));
    }

    public function create(Request $request): View
    {
        $locations = Location::orderBy('name')->get();
        $selectedUnitIds = collect((array) old('asset_unit_ids', $request->query('unit_id') ? [$request->query('unit_id')] : []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $initialSelectedUnits = $selectedUnitIds->isNotEmpty()
            ? AssetUnit::with(['item', 'location'])
                ->whereIn('id', $selectedUnitIds)
                ->get()
                ->map(fn (AssetUnit $u) => [
                    'id' => $u->id,
                    'asset_code' => $u->asset_code,
                    'item_name' => $u->item?->name ?? '-',
                    'brand_model' => trim(($u->item?->brand ?? '') . ' ' . ($u->item?->model_type ?? '')),
                    'location_name' => $u->location?->name ?? '-',
                    'condition' => $u->condition,
                ])
                ->values()
            : collect();

        return view('asset_loans.create', compact('locations', 'initialSelectedUnits'));
    }

    public function store(StoreAssetLoanRequest $request, AssetLoanService $service): RedirectResponse
    {
        $validated = $request->validated();
        $unitIds = !empty($validated['asset_unit_ids'])
            ? $validated['asset_unit_ids']
            : [$validated['asset_unit_id']];

        try {
            $loans = $service->createLoans($unitIds, $validated, Auth::id());
            $loanNumber = $loans->first()?->loan_number;

            return redirect()->route('asset_loans.index')
                ->with('success', "Peminjaman {$loans->count()} alat berhasil dicatat dengan nomor: {$loanNumber}.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function returnLoan(ReturnAssetLoanRequest $request, AssetLoan $assetLoan, AssetLoanService $service): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $service->returnLoan(
                $assetLoan->id,
                $validated['condition_after'],
                Auth::id(),
                $validated['notes'] ?? null,
                $request->file('photo')
            );

            return redirect()->route('asset_loans.index')
                ->with('success', "Alat pada pinjaman {$assetLoan->loan_number} telah dikembalikan (Kondisi: {$validated['condition_after']}).");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function receiptPdf(AssetLoan $assetLoan)
    {
        $loans = AssetLoan::with(['assetUnit.item', 'assetUnit.location', 'creator', 'returner'])
            ->where('loan_number', $assetLoan->loan_number)
            ->orderBy('id')
            ->get();

        if ($loans->isEmpty()) {
            $loans = collect([$assetLoan->load(['assetUnit.item', 'assetUnit.location', 'creator', 'returner'])]);
        }

        $setting = SchoolSetting::current();

        $pdf = Pdf::loadView('asset_loans.receipt_pdf', compact('assetLoan', 'loans', 'setting'))
            ->setPaper('a5', 'portrait');

        return $pdf->stream("Struk_Pinjam_{$assetLoan->loan_number}.pdf");
    }
}
