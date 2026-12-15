<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemExitRequest;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\ItemExitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ItemExitController extends Controller
{
    public function index(Request $request): View
    {
        $query = ItemExit::with(['item', 'location', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('destination', 'like', "%{$search}%")
                  ->orWhere('pic', 'like', "%{$search}%")
                  ->orWhere('semester', 'like', "%{$search}%")
                  ->orWhereHas('item', function ($iq) use ($search) {
                      $iq->where('name', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('item_type')) {
            $query->whereHas('item', fn ($iq) => $iq->where('item_type', $request->item_type));
        }

        $itemExits = $query->latest()->paginate(10)->withQueryString();

        return view('item_exits.index', compact('itemExits'));
    }

    public function create(): View
    {
        // Only ATK & Bahan Praktik with available stock can exit as consumables
        $items = Item::whereIn('item_type', ['atk', 'bahan_praktik'])
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();
        $locations = Location::orderBy('name')->get();
        $activeSemester = SchoolSetting::current()->active_semester;

        return view('item_exits.create', compact('items', 'locations', 'activeSemester'));
    }

    public function store(StoreItemExitRequest $request, ItemExitService $service): RedirectResponse
    {
        try {
            $service->createItemExit($request->validated(), Auth::id());

            return redirect()->route('item_exits.index')
                ->with('success', 'Transaksi distribusi barang keluar berhasil dicatat.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
