<?php

namespace App\Services;

use App\Models\AssetConditionLog;
use App\Models\AssetUnit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class AssetConditionService
{
    public function __construct(
        private MediaGalleryService $mediaGalleryService,
        private ActivityLogService $activityLogService,
    ) {}

    public function updateCondition(
        int $assetUnitId,
        string $newCondition,
        string $recordedDate,
        int $userId,
        ?string $notes = null,
        ?UploadedFile $photo = null
    ): AssetConditionLog {
        return DB::transaction(function () use ($assetUnitId, $newCondition, $recordedDate, $userId, $notes, $photo) {
            $unit = AssetUnit::with(['item', 'location', 'fundingSource'])->lockForUpdate()->findOrFail($assetUnitId);
            $previousCondition = $unit->condition;

            $photoPath = null;
            if ($photo) {
                $media = $this->mediaGalleryService->storePhoto(
                    $photo,
                    'kondisi_rusak',
                    "Kondisi {$newCondition} - {$unit->asset_code}",
                    $userId,
                    [
                        'sub_folder' => $unit->location?->name ?? 'ruangan',
                        'item_name' => $unit->item?->name ?? $unit->asset_code,
                        'watermark_label' => "{$unit->asset_code} ({$newCondition})",
                        'mediable' => $unit,
                        'item_id' => $unit->item_id,
                        'funding_source_id' => $unit->funding_source_id,
                        'location_id' => $unit->location_id,
                        'notes' => $notes ?? "Perubahan kondisi dari {$previousCondition} ke {$newCondition}",
                    ]
                );
                $photoPath = $media->file_path;
            }

            $log = AssetConditionLog::create([
                'asset_unit_id' => $unit->id,
                'previous_condition' => $previousCondition,
                'new_condition' => $newCondition,
                'recorded_date' => $recordedDate,
                'notes' => $notes,
                'photo_path' => $photoPath,
                'created_by' => $userId,
            ]);

            $unit->update([
                'condition' => $newCondition,
                'is_disposal_proposed' => in_array($newCondition, ['RB', 'HILANG'], true),
            ]);

            $this->activityLogService->log(
                'asset.condition_update',
                "Ubah kondisi {$unit->asset_code} dari {$previousCondition} menjadi {$newCondition}",
                $unit,
                $userId,
                ['notes' => $notes]
            );

            return $log;
        });
    }
}
