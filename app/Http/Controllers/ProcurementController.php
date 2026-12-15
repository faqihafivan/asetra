<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcurementRequest;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Models\Procurement;
use App\Models\Supplier;
use App\Services\ProcurementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Procurement::with(['supplier', 'fundingSource', 'creator', 'items.fundingSource']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhere('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $procurements = $query->latest()->paginate(10)->withQueryString();

        return view('procurements.index', compact('procurements'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $fundingSources = FundingSource::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $items = Item::orderBy('name')->get();

        return view('procurements.create', compact('suppliers', 'fundingSources', 'locations', 'items'));
    }

    public function store(StoreProcurementRequest $request, ProcurementService $service): RedirectResponse
    {
        try {
            $procurement = $service->createProcurement($request->validated(), Auth::id());

            return redirect()->route('procurements.show', $procurement)
                ->with('success', 'Transaksi pengadaan berhasil dicatat dengan nomor: ' . $procurement->number);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat pengadaan: ' . $e->getMessage());
        }
    }

    public function show(Procurement $procurement): View
    {
        $procurement->load([
            'supplier',
            'fundingSource',
            'creator',
            'items.item',
            'items.fundingSource',
            'items.initialLocation',
            'items.assetUnits',
        ]);

        return view('procurements.show', compact('procurement'));
    }
}
