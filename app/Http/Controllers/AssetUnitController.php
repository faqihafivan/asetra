<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAssetConditionRequest;
use App\Models\AssetUnit;
use App\Models\FundingSource;
use App\Models\Location;
use App\Models\Procurement;
use App\Models\SchoolSetting;
use App\Services\AssetConditionService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssetUnitController extends Controller
{
    public function index(Request $request): View
    {
        $query = AssetUnit::with(['item.category', 'location', 'fundingSource']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('asset_code', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$search}%"));
            });
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('funding_source_id')) {
            $query->where('funding_source_id', $request->funding_source_id);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        $units = $query->latest()->paginate(20)->withQueryString();
        $locations = Location::orderBy('name')->get();
        $fundingSources = FundingSource::orderBy('name')->get();

        return view('asset_units.index', compact('units', 'locations', 'fundingSources'));
    }

    public function show(AssetUnit $assetUnit, QrCodeService $qrCodeService): View
    {
        $assetUnit->load([
            'item.category',
            'location',
            'fundingSource',
            'creator',
            'procurementItem.procurement.supplier',
            'mutations.fromLocation',
            'mutations.toLocation',
            'mutations.creator',
            'conditionLogs.creator',
            'loans.creator',
            'loans.returner',
            'mediaGalleries.capturer',
        ]);

        $qrCodeDataUri = $qrCodeService->generateBase64Png(route('asset_units.show', $assetUnit->id), 160, 4);

        return view('asset_units.show', compact('assetUnit', 'qrCodeDataUri'));
    }

    public function updateCondition(UpdateAssetConditionRequest $request, AssetUnit $assetUnit, AssetConditionService $service): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $service->updateCondition(
                $assetUnit->id,
                $validated['new_condition'],
                $validated['recorded_date'],
                Auth::id(),
                $validated['notes'] ?? null,
                $request->file('photo')
            );

            return redirect()->route('asset_units.show', $assetUnit)
                ->with('success', "Kondisi unit {$assetUnit->asset_code} berhasil diperbarui menjadi {$validated['new_condition']}.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kondisi: ' . $e->getMessage());
        }
    }

    public function searchJson(Request $request): JsonResponse
    {
        $query = AssetUnit::with(['item', 'location'])
            ->where('availability_status', 'tersedia')
            ->where('condition', '!=', 'HILANG');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function ($q) use ($term) {
                $q->where('asset_code', 'like', "%{$term}%")
                  ->orWhere('serial_number', 'like', "%{$term}%")
                  ->orWhereHas('item', function ($iq) use ($term) {
                      $iq->where('name', 'like', "%{$term}%")
                         ->orWhere('brand', 'like', "%{$term}%")
                         ->orWhere('model_type', 'like', "%{$term}%");
                  });
            });
        }

        $units = $query->orderBy('asset_code')
            ->limit(40)
            ->get()
            ->map(fn (AssetUnit $u) => [
                'id' => $u->id,
                'asset_code' => $u->asset_code,
                'item_name' => $u->item?->name ?? '-',
                'brand_model' => trim(($u->item?->brand ?? '') . ' ' . ($u->item?->model_type ?? '')),
                'location_name' => $u->location?->name ?? '-',
                'condition' => $u->condition,
            ]);

        return response()->json(['data' => $units]);
    }

    public function disposals(Request $request): View
    {
        $query = AssetUnit::with(['item.category', 'location', 'fundingSource', 'conditionLogs'])
            ->where(function ($q) {
                $q->whereIn('condition', ['RB', 'HILANG'])
                  ->orWhere('is_disposal_proposed', true);
            });

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        $units = $query->latest()->paginate(20)->withQueryString();
        $locations = Location::orderBy('name')->get();

        return view('asset_units.disposals', compact('units', 'locations'));
    }

    public function labelThermal(AssetUnit $assetUnit, QrCodeService $qrCodeService): View
    {
        $assetUnit->load(['item.category', 'location', 'fundingSource']);
        $setting = SchoolSetting::current();
        $qrCodeDataUri = $qrCodeService->generateBase64Png(route('asset_units.show', $assetUnit->id), 150, 4);

        return view('asset_units.label_thermal', compact('assetUnit', 'setting', 'qrCodeDataUri'));
    }

    public function labelsF4Pdf(Request $request, QrCodeService $qrCodeService)
    {
        $query = AssetUnit::with(['item', 'location', 'fundingSource']);

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('procurement_id')) {
            $procurement = Procurement::with('items')->findOrFail($request->procurement_id);
            $procItemIds = $procurement->items->pluck('id');
            $query->whereIn('procurement_item_id', $procItemIds);
        }
        if ($request->filled('unit_id')) {
            $query->where('id', $request->unit_id);
        }

        $units = $query->orderBy('asset_code')->get();
        $setting = SchoolSetting::current();

        $stickers = $units->map(function (AssetUnit $unit) use ($qrCodeService) {
            return [
                'unit' => $unit,
                'qr' => $qrCodeService->generateBase64Png(route('asset_units.show', $unit->id), 130, 3),
            ];
        });

        // F4 Portrait (215mm x 330mm = 609.45 x 935.43 pt)
        $pdf = Pdf::loadView('asset_units.labels_f4_pdf', compact('stickers', 'setting'))
            ->setPaper([0, 0, 609.45, 935.43], 'portrait');

        return $pdf->stream('stiker_qr_f4_' . date('YmdHis') . '.pdf');
    }
}
