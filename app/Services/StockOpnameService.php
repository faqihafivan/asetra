<?php

namespace App\Services;

use App\Models\AssetUnit;
use App\Models\Location;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use Illuminate\Support\Facades\DB;

class StockOpnameService
{
    public function __construct(
        private AssetConditionService $assetConditionService,
        private ActivityLogService $activityLogService,
    ) {}

    public function startSession(
        int $locationId,
        string $opnameDate,
        string $semester,
        ?string $notes,
        int $userId
    ): StockOpname {
        return DB::transaction(function () use ($locationId, $opnameDate, $semester, $notes, $userId) {
            $location = Location::findOrFail($locationId);
            $units = AssetUnit::where('location_id', $location->id)
                ->orderBy('asset_code')
                ->lockForUpdate()
                ->get();

            if ($units->isEmpty()) {
                throw new \Exception("Ruangan {$location->name} belum memiliki unit aset untuk diaudit.");
            }

            $opname = StockOpname::create([
                'opname_number' => StockOpname::generateNumber(),
                'location_id' => $location->id,
                'semester' => $semester,
                'opname_date' => $opnameDate,
                'status' => 'draft',
                'notes' => $notes,
                'created_by' => $userId,
            ]);

            foreach ($units as $unit) {
                $opname->items()->create([
                    'asset_unit_id' => $unit->id,
                    'expected_condition' => $unit->condition,
                    'found_status' => $unit->condition === 'HILANG' ? 'tidak_ditemukan' : 'ada',
                    'actual_condition' => $unit->condition,
                    'notes' => null,
                ]);
            }

            $this->activityLogService->log(
                'stock_opname.start',
                "Memulai sesi Stock Opname {$opname->opname_number} di {$location->name} ({$units->count()} unit)",
                $opname,
                $userId
            );

            return $opname;
        });
    }

    public function saveChecklist(StockOpname $opname, array $itemsData, bool $finalize, int $userId): StockOpname
    {
        return DB::transaction(function () use ($opname, $itemsData, $finalize, $userId) {
            $lockedOpname = StockOpname::with('location')->lockForUpdate()->findOrFail($opname->id);
            if ($lockedOpname->isFinalized()) {
                throw new \Exception("Stock Opname {$lockedOpname->opname_number} sudah difinalisasi dan tidak dapat diubah.");
            }

            $updatedCount = 0;
            $conditionChangedCount = 0;

            foreach ($itemsData as $itemId => $row) {
                /** @var StockOpnameItem|null $line */
                $line = StockOpnameItem::with('assetUnit')
                    ->where('stock_opname_id', $lockedOpname->id)
                    ->where('id', $itemId)
                    ->lockForUpdate()
                    ->first();

                if (!$line) {
                    continue;
                }

                $foundStatus = ($row['found_status'] ?? 'ada') === 'tidak_ditemukan' ? 'tidak_ditemukan' : 'ada';
                $actualCondition = $foundStatus === 'tidak_ditemukan'
                    ? 'HILANG'
                    : ($row['actual_condition'] ?? $line->actual_condition);

                $line->update([
                    'found_status' => $foundStatus,
                    'actual_condition' => $actualCondition,
                    'notes' => $row['notes'] ?? null,
                ]);
                $updatedCount++;

                if ($finalize && $line->assetUnit && $line->assetUnit->condition !== $actualCondition) {
                    $this->assetConditionService->updateCondition(
                        $line->asset_unit_id,
                        $actualCondition,
                        $lockedOpname->opname_date->format('Y-m-d'),
                        $userId,
                        $row['notes'] ?? "Hasil Stock Opname {$lockedOpname->opname_number}"
                    );
                    $conditionChangedCount++;
                }
            }

            if ($finalize) {
                $lockedOpname->update([
                    'status' => 'finalized',
                    'finalized_by' => $userId,
                    'finalized_at' => now(),
                ]);

                $this->activityLogService->log(
                    'stock_opname.finalize',
                    "Finalisasi Stock Opname {$lockedOpname->opname_number} di {$lockedOpname->location?->name} ({$conditionChangedCount} kondisi diperbarui)",
                    $lockedOpname,
                    $userId,
                    ['updated_items' => $updatedCount, 'condition_changes' => $conditionChangedCount]
                );
            } else {
                $this->activityLogService->log(
                    'stock_opname.save_draft',
                    "Menyimpan draft Stock Opname {$lockedOpname->opname_number}",
                    $lockedOpname,
                    $userId
                );
            }

            return $lockedOpname->fresh(['items.assetUnit.item', 'location', 'creator', 'finalizer']);
        });
    }
}
