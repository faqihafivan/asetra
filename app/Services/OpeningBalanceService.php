<?php

namespace App\Services;

use App\Models\AssetUnit;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OpeningBalanceService
{
    public function __construct(
        private MediaGalleryService $mediaGalleryService,
        private ActivityLogService $activityLogService,
    ) {}

    /**
     * Create opening balance asset units for existing school inventory (2012-2025).
     *
     * @return Collection<int, AssetUnit>
     */
    public function createOpeningBalance(array $data, int $userId, ?UploadedFile $photo = null): Collection
    {
        return DB::transaction(function () use ($data, $userId, $photo) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);
            if (!$item->isAsset()) {
                throw new \Exception("Saldo Awal Unit Aset hanya berlaku untuk barang bertipe Aset Ber-KIR.");
            }

            $location = Location::findOrFail($data['location_id']);
            $fundingSource = !empty($data['funding_source_id']) ? FundingSource::find($data['funding_source_id']) : null;

            $quantity = intval($data['quantity']);
            $purchaseYear = intval($data['purchase_year']);
            $unitPrice = floatval($data['unit_price'] ?? 0);
            $condition = $data['condition'] ?? 'B';

            $units = collect();
            for ($i = 1; $i <= $quantity; $i++) {
                $assetCode = AssetUnit::generateAssetCode($item, $purchaseYear);
                $unit = AssetUnit::create([
                    'item_id' => $item->id,
                    'procurement_item_id' => null,
                    'asset_code' => $assetCode,
                    'serial_number' => !empty($data['serial_number']) ? ($quantity > 1 ? "{$data['serial_number']}-{$i}" : $data['serial_number']) : null,
                    'purchase_year' => $purchaseYear,
                    'funding_source_id' => $fundingSource?->id,
                    'unit_price' => $unitPrice,
                    'location_id' => $location->id,
                    'condition' => $condition,
                    'availability_status' => 'tersedia',
                    'is_initial_balance' => true,
                    'is_disposal_proposed' => in_array($condition, ['RB', 'HILANG'], true),
                    'notes' => $data['notes'] ?? "Saldo awal aset eksisting tahun {$purchaseYear}",
                    'created_by' => $userId,
                ]);
                $units->push($unit);
            }

            $item->increment('stock', $quantity);

            if ($photo) {
                $this->mediaGalleryService->storePhoto(
                    $photo,
                    'saldo_awal',
                    "Saldo Awal {$item->name} ({$location->name})",
                    $userId,
                    [
                        'sub_folder' => $location->name,
                        'item_name' => $item->name,
                        'watermark_label' => "SALDO AWAL {$item->code}",
                        'mediable' => $units->first(),
                        'item_id' => $item->id,
                        'funding_source_id' => $fundingSource?->id,
                        'location_id' => $location->id,
                        'notes' => "Foto saldo awal {$quantity} unit di {$location->name}",
                    ]
                );
            }

            $this->activityLogService->log(
                'asset.opening_balance',
                "Input saldo awal {$quantity} unit {$item->name} (Tahun {$purchaseYear}) di {$location->name}",
                $item,
                $userId,
                ['quantity' => $quantity, 'location_id' => $location->id]
            );

            return $units;
        });
    }
}
