<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockOpnameRequest;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Models\StockOpname;
use App\Services\KirReportService;
use App\Services\SemesterArchiveService;
use App\Services\StockOpnameService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockOpname::with(['location', 'creator', 'finalizer'])->withCount('items');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $opnames = $query->latest('opname_date')->latest('id')->paginate(15)->withQueryString();
        $locations = Location::orderBy('name')->get();
        $activeSemester = SchoolSetting::current()->active_semester;

        return view('stock_opnames.index', compact('opnames', 'locations', 'activeSemester'));
    }

    public function store(StoreStockOpnameRequest $request, StockOpnameService $service): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $opname = $service->startSession(
                intval($validated['location_id']),
                $validated['opname_date'],
                $validated['semester'],
                $validated['notes'] ?? null,
                Auth::id()
            );

            return redirect()->route('stock_opnames.show', $opname)
                ->with('success', "Sesi Stock Opname {$opname->opname_number} siap diisi.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['location', 'creator', 'finalizer', 'items.assetUnit.item', 'items.assetUnit.fundingSource']);

        return view('stock_opnames.show', compact('stockOpname'));
    }

    public function update(Request $request, StockOpname $stockOpname, StockOpnameService $service): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:draft,finalize',
            'items' => 'required|array|min:1',
            'items.*.found_status' => 'required|in:ada,tidak_ditemukan',
            'items.*.actual_condition' => 'required|in:B,KB,RB,HILANG',
            'items.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            $finalize = $validated['action'] === 'finalize';
            $updated = $service->saveChecklist($stockOpname, $validated['items'], $finalize, Auth::id());

            $msg = $finalize
                ? "Stock Opname {$updated->opname_number} berhasil difinalisasi dan kondisi unit aset telah disinkronkan."
                : "Draft Stock Opname {$updated->opname_number} berhasil disimpan.";

            return redirect()->route('stock_opnames.show', $updated)->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function beritaAcaraPdf(StockOpname $stockOpname, KirReportService $kirReportService)
    {
        $stockOpname->load(['location', 'creator', 'finalizer', 'items.assetUnit.item', 'items.assetUnit.fundingSource']);
        $setting = SchoolSetting::current();
        $letterheadBase64 = $kirReportService->getLetterheadBase64($setting);
        $printDate = $kirReportService->formatIndonesianDate();

        $pdf = Pdf::loadView('stock_opnames.berita_acara_pdf', compact('stockOpname', 'setting', 'letterheadBase64', 'printDate'))
            ->setPaper([0, 0, 609.45, 935.43], 'portrait');

        $roomSlug = SemesterArchiveService::sanitizeSegment($stockOpname->location?->name ?? 'Ruangan');

        return $pdf->stream("Berita_Acara_Stock_Opname_{$stockOpname->opname_number}_{$roomSlug}.pdf");
    }
}
