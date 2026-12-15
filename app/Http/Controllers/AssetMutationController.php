<?php

namespace App\Http\Controllers;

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
        $units = AssetUnit::with(['item', 'location'])
            ->where('availability_status', 'tersedia')
            ->where('condition', '!=', 'HILANG')
            ->orderBy('asset_code')
            ->get();
        $locations = Location::orderBy('name')->get();
        $selectedUnitId = $request->query('unit_id');

        return view('asset_mutations.create', compact('units', 'locations', 'selectedUnitId'));
    }

    public function store(Request $request, AssetMutationService $service): RedirectResponse
    {
        $validated = $request->validate([
            'asset_unit_ids' => 'required|array|min:1',
            'asset_unit_ids.*' => 'required|exists:asset_units,id',
            'to_location_id' => 'required|exists:locations,id',
            'mutation_date' => 'required|date',
            'pic_name' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ], [
            'asset_unit_ids.required' => 'Pilih minimal 1 unit aset yang akan dimutasi.',
            'to_location_id.required' => 'Ruangan tujuan wajib dipilih.',
            'mutation_date.required' => 'Tanggal mutasi wajib diisi.',
            'pic_name.required' => 'Nama penerima / PIC wajib diisi.',
        ]);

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
