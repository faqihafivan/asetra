<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetMutationRequest;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\AssetMutationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssetMutationController extends Controller
{
    public function index(Request $request): View
    {
        $query = AssetMutation::with(['assetUnit.item', 'fromLocation', 'toLocation', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bast_number', 'like', "%{$search}%")
                  ->orWhere('pic_name', 'like', "%{$search}%")
                  ->orWhereHas('assetUnit', fn ($uq) => $uq->where('asset_code', 'like', "%{$search}%"));
            });
        }

        $mutations = $query->latest('mutation_date')->latest('id')->paginate(15)->withQueryString();

        return view('asset_mutations.index', compact('mutations'));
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

        return view('asset_mutations.create', compact('locations', 'initialSelectedUnits'));
    }

    public function store(StoreAssetMutationRequest $request, AssetMutationService $service): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $mutations = $service->createMutations(
                $validated['asset_unit_ids'],
                intval($validated['to_location_id']),
                $validated,
                Auth::id()
            );

            $bast = $mutations->first()?->bast_number;

            return redirect()->route('asset_mutations.index')
                ->with('success', "Mutasi {$mutations->count()} unit aset berhasil dicatat (BAST: {$bast}) dan KIR ruangan diperbarui.");
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function bastPdf(AssetMutation $assetMutation)
    {
        $bastNumber = $assetMutation->bast_number;
        $mutations = AssetMutation::with(['assetUnit.item', 'assetUnit.fundingSource', 'fromLocation', 'toLocation', 'creator'])
            ->where('bast_number', $bastNumber)
            ->get();

        $setting = SchoolSetting::current();
        $first = $mutations->first() ?? $assetMutation;

        $pdf = Pdf::loadView('asset_mutations.bast_pdf', compact('mutations', 'first', 'setting', 'bastNumber'))
            ->setPaper([0, 0, 609.45, 935.43], 'portrait');

        return $pdf->stream("BAST_{$bastNumber}.pdf");
    }
}
