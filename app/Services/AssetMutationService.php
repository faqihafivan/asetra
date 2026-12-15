<?php

namespace App\Services;

use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Location;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AssetMutationService
{
    public function __construct(
        private ActivityLogService $activityLogService,
    ) {}

    /**
     * Mutate one or multiple asset units to a destination location atomically.
     *
     * @return Collection<int, AssetMutation>
     */
    public function createMutations(array $unitIds, int $toLocationId, array $meta, int $userId): Collection
    {
        return DB::transaction(function () use ($unitIds, $toLocationId, $meta, $userId) {
            $toLocation = Location::findOrFail($toLocationId);
            $bastNumber = AssetMutation::generateBastNumber();
            $mutations = collect();

            foreach ($unitIds as $unitId) {
                $unit = AssetUnit::with('item')->lockForUpdate()->findOrFail($unitId);

                if ($unit->isBorrowed()) {
                    throw new \Exception("Unit aset {$unit->asset_code} ({$unit->item->name}) sedang dipinjam dan tidak dapat dimutasi sebelum dikembalikan.");
                }

                if ($unit->location_id === $toLocation->id) {
                    throw new \Exception("Unit aset {$unit->asset_code} sudah berada di ruangan {$toLocation->name}.");
                }

                $fromLocationId = $unit->location_id;

                $mutation = AssetMutation::create([
                    'asset_unit_id' => $unit->id,
                    'from_location_id' => $fromLocationId,
                    'to_location_id' => $toLocation->id,
                    'mutation_date' => $meta['mutation_date'],
                    'pic_name' => $meta['pic_name'],
                    'reason' => $meta['reason'] ?? null,
                    'bast_number' => $bastNumber,
                    'created_by' => $userId,
                ]);

                $unit->update(['location_id' => $toLocation->id]);
                $mutations->push($mutation);

                $this->activityLogService->log(
                    'asset.mutate',
                    "Mutasi unit {$unit->asset_code} ke {$toLocation->name} (BAST: {$bastNumber})",
                    $mutation,
                    $userId,
                    ['from_location_id' => $fromLocationId, 'to_location_id' => $toLocation->id]
                );
            }

            return $mutations;
        });
    }
}
