<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\ActivityLogService;
use App\Services\MediaGalleryService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::with(['category', 'location'])->withCount('assetUnits');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('specification', 'like', "%{$search}%");
            });
        }

        if ($request->filled('item_type')) {
            $query->where('item_type', $request->item_type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->boolean('low_stock')) {
            $query->whereIn('item_type', ['atk', 'bahan_praktik'])
                  ->whereColumn('stock', '<=', 'min_stock');
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'locations'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.create', compact('categories', 'locations'));
    }

    public function store(
        StoreItemRequest $request,
        MediaGalleryService $mediaGalleryService,
        ActivityLogService $logService
    ): RedirectResponse {
        $validated = $request->validated();
        $validated['code'] = Item::generateCode();
        $validated['kir_group'] = $validated['kir_group'] ?? 'utama';

        $item = DB::transaction(function () use ($validated, $request, $mediaGalleryService, $logService) {
            $item = Item::create(collect($validated)->except('photo')->toArray());

            if ($request->hasFile('photo')) {
                $media = $mediaGalleryService->storePhoto(
                    $request->file('photo'),
                    'aset',
                    "Katalog {$item->name}",
                    Auth::id(),
                    [
                        'sub_folder' => 'katalog-barang',
                        'item_name' => $item->name,
                        'watermark_label' => $item->code,
                        'mediable' => $item,
                        'item_id' => $item->id,
                        'location_id' => $item->location_id,
                    ]
                );
                $item->update(['photo_path' => $media->file_path]);
            }

            $logService->log('item.create', "Menambahkan katalog barang {$item->name} ({$item->code}) tipe {$item->item_type}", $item);

            return $item;
        });

        Cache::forget('asetra.low_stock_count');

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan dengan kode: ' . $item->code);
    }

    public function show(Item $item): View
    {
        $item->load([
            'category',
            'location',
            'procurementItems.procurement.supplier',
            'procurementItems.fundingSource',
            'itemExits.creator',
            'itemExits.location',
            'assetUnits.location',
            'assetUnits.fundingSource',
        ]);

        $purchaseHistory = $item->procurementItems()
            ->with(['procurement.supplier', 'fundingSource'])
            ->latest()
            ->paginate(5, ['*'], 'purchase_page');

        $exitHistory = $item->itemExits()
            ->with(['location', 'creator'])
            ->latest()
            ->paginate(5, ['*'], 'exit_page');

        $assetUnits = $item->assetUnits()
            ->with(['location', 'fundingSource'])
            ->orderBy('asset_code')
            ->paginate(10, ['*'], 'unit_page');

        $purchases = $item->procurementItems()->with('procurement')->get()->map(function ($pi) {
            return [
                'date' => $pi->procurement->date,
                'qty' => $pi->quantity,
                'type' => 'in',
            ];
        });

        $exits = $item->itemExits()->get()->map(function ($ie) {
            return [
                'date' => $ie->date,
                'qty' => $ie->quantity,
                'type' => 'out',
            ];
        });

        $history = $purchases->concat($exits)->sortBy('date');
        $currentStock = 0;
        $chartLabels = [];
        $chartValues = [];

        if ($history->isNotEmpty()) {
            $firstTrxDate = $history->first()['date'];
            $chartLabels[] = date('d M Y', strtotime($firstTrxDate . ' -1 day'));
            $chartValues[] = 0;
        } else {
            $chartLabels[] = date('d M Y');
            $chartValues[] = 0;
        }

        foreach ($history as $trx) {
            $currentStock += $trx['type'] === 'in' ? $trx['qty'] : -$trx['qty'];
            $chartLabels[] = date('d M Y', strtotime($trx['date']));
            $chartValues[] = $currentStock;
        }

        return view('items.show', compact('item', 'purchaseHistory', 'exitHistory', 'assetUnits', 'chartLabels', 'chartValues'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    public function update(
        StoreItemRequest $request,
        Item $item,
        MediaGalleryService $mediaGalleryService,
        ActivityLogService $logService
    ): RedirectResponse {
        $validated = $request->validated();
        $validated['kir_group'] = $validated['kir_group'] ?? 'utama';
        $oldPhotoPath = $item->photo_path;
        $hasNewPhoto = $request->hasFile('photo');

        DB::transaction(function () use ($validated, $request, $item, $hasNewPhoto, $mediaGalleryService, $logService) {
            if ($hasNewPhoto) {
                $media = $mediaGalleryService->storePhoto(
                    $request->file('photo'),
                    'aset',
                    "Katalog {$item->name}",
                    Auth::id(),
                    [
                        'sub_folder' => 'katalog-barang',
                        'item_name' => $item->name,
                        'watermark_label' => $item->code,
                        'mediable' => $item,
                        'item_id' => $item->id,
                        'location_id' => $item->location_id,
                    ]
                );
                $validated['photo_path'] = $media->file_path;
            }

            $item->update(collect($validated)->except('photo')->toArray());
            $logService->log('item.update', "Memperbarui katalog barang {$item->name} ({$item->code})", $item);
        });

        if ($hasNewPhoto && $oldPhotoPath) {
            Storage::disk('public')->delete(str_replace('storage/', '', $oldPhotoPath));
        }
        Cache::forget('asetra.low_stock_count');

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item, ActivityLogService $logService): RedirectResponse
    {
        if ($item->assetUnits()->exists()) {
            return redirect()->route('items.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki unit aset ber-KIR.');
        }

        DB::transaction(function () use ($item, $logService) {
            $item->delete();
            $logService->log('item.delete', "Menghapus katalog barang {$item->name} ({$item->code})", $item);
        });

        Cache::forget('asetra.low_stock_count');

        return redirect()->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    public function printLabel(Request $request, Item $item, QrCodeService $qrCodeService): View
    {
        $item->load(['category', 'location']);
        $quantity = max(1, intval($request->query('qty', 1)));
        $qrCodeDataUri = $qrCodeService->generateBase64Png(route('items.show', $item->id), 150, 4);

        return view('items.print-label', compact('item', 'quantity', 'qrCodeDataUri'));
    }
}
