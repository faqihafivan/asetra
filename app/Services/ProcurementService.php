<?php

namespace App\Services;

use App\Models\AssetUnit;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Models\Procurement;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProcurementService
{
    public function __construct(
        private MediaGalleryService $mediaGalleryService,
        private ActivityLogService $activityLogService,
    ) {}

    /**
     * Create a new procurement transaction with per-item funding source,
     * auto-generation of unique AssetUnits for `aset` items, and gallery logging.
     */
    public function createProcurement(array $data, int $userId): Procurement
    {
        return DB::transaction(function () use ($data, $userId) {
            $number = Procurement::generateNumber();
            $defaultLocationId = Location::where('room_type', 'gudang')->value('id') ?? Location::value('id');
            $purchaseYear = (int) date('Y', strtotime($data['date']));

            $procurement = Procurement::create([
                'number' => $number,
                'date' => $data['date'],
                'supplier_id' => $data['supplier_id'],
                'invoice_number' => $data['invoice_number'],
                'funding_source_id' => $data['funding_source_id'] ?? null,
                'description' => $data['description'] ?? null,
                'invoice_photos' => [],
                'created_by' => $userId,
                'total_price' => 0.00,
            ]);

            // Upload Invoice Photos (Multiple) into structured gallery
            $invoicePhotoPaths = [];
            if (!empty($data['invoice_photos'])) {
                foreach ($data['invoice_photos'] as $index => $file) {
                    $media = $this->mediaGalleryService->storePhoto(
                        $file,
                        'pengadaan',
                        "Nota {$number} ({$data['invoice_number']}) #" . ($index + 1),
                        $userId,
                        [
                            'sub_folder' => 'nota-pembelian',
                            'item_name' => $number,
                            'watermark_label' => $data['invoice_number'],
                            'mediable' => $procurement,
                            'funding_source_id' => $data['funding_source_id'] ?? null,
                            'notes' => "Bukti nota pengadaan {$number}",
                        ]
                    );
                    $invoicePhotoPaths[] = $media->file_path;
                }
            }
            $procurement->update(['invoice_photos' => $invoicePhotoPaths]);

            $totalPrice = 0.00;
            $generatedUnitsCount = 0;

            foreach ($data['items'] as $itemTrx) {
                $item = Item::lockForUpdate()->findOrFail($itemTrx['item_id']);
                $quantity = intval($itemTrx['quantity']);
                $unitPrice = floatval($itemTrx['unit_price']);
                $subtotal = $quantity * $unitPrice;
                $totalPrice += $subtotal;

                $fundingSourceId = $itemTrx['funding_source_id'] ?? ($data['funding_source_id'] ?? null);
                $initialLocationId = $itemTrx['initial_location_id'] ?? ($item->location_id ?: $defaultLocationId);
                $fundingName = $fundingSourceId ? (FundingSource::find($fundingSourceId)?->name ?? 'umum') : 'umum';

                $procurementItem = $procurement->items()->create([
                    'item_id' => $item->id,
                    'funding_source_id' => $fundingSourceId,
                    'initial_location_id' => $initialLocationId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                    'photo_path' => null,
                ]);

                if (!empty($itemTrx['photo'])) {
                    $media = $this->mediaGalleryService->storePhoto(
                        $itemTrx['photo'],
                        'pengadaan',
                        "Pengadaan {$item->name} ({$number})",
                        $userId,
                        [
                            'sub_folder' => $fundingName,
                            'item_name' => $item->name,
                            'watermark_label' => $item->code,
                            'mediable' => $procurementItem,
                            'item_id' => $item->id,
                            'funding_source_id' => $fundingSourceId,
                            'location_id' => $initialLocationId,
                            'notes' => "Foto fisik barang pada nota {$data['invoice_number']}",
                            'skip_server_watermark' => false,
                        ]
                    );
                    $procurementItem->update(['photo_path' => $media->file_path]);
                    if (!$item->photo_path) {
                        $item->update(['photo_path' => $media->file_path]);
                    }
                }

                // Increment aggregate stock only for consumables (ATK & Bahan Praktik); Aset truth lives in asset_units
                if ($item->isConsumable()) {
                    $item->increment('stock', $quantity);
                }

                // Auto-generate individual asset units when item_type === 'aset'
                if ($item->isAsset()) {
                    $serialPrefix = $itemTrx['serial_number_prefix'] ?? null;
                    for ($i = 1; $i <= $quantity; $i++) {
                        $assetCode = AssetUnit::generateAssetCode($item, $purchaseYear);
                        AssetUnit::create([
                            'item_id' => $item->id,
                            'procurement_item_id' => $procurementItem->id,
                            'asset_code' => $assetCode,
                            'serial_number' => $serialPrefix ? "{$serialPrefix}-{$i}" : null,
                            'purchase_year' => $purchaseYear,
                            'funding_source_id' => $fundingSourceId,
                            'unit_price' => $unitPrice,
                            'location_id' => $initialLocationId,
                            'condition' => 'B',
                            'availability_status' => 'tersedia',
                            'is_initial_balance' => false,
                            'is_disposal_proposed' => false,
                            'notes' => "Pengadaan {$number} (Nota: {$data['invoice_number']})",
                            'created_by' => $userId,
                        ]);
                        $generatedUnitsCount++;
                    }
                }
            }

            $procurement->update(['total_price' => $totalPrice]);

            $this->activityLogService->log(
                'procurement.create',
                "Mencatat pengadaan {$number} (Nota: {$data['invoice_number']}) total Rp " . number_format($totalPrice, 0, ',', '.'),
                $procurement,
                $userId,
                ['generated_units' => $generatedUnitsCount]
            );

            Cache::forget('asetra.low_stock_count');

            return $procurement;
        });
    }
}
