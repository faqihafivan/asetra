<?php

namespace App\Services;

use App\Models\AssetLoan;
use App\Models\AssetUnit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AssetLoanService
{
    public function __construct(
        private AssetConditionService $assetConditionService,
        private ActivityLogService $activityLogService,
    ) {}

    public function createLoan(array $data, int $userId): AssetLoan
    {
        return $this->createLoans([(int) $data['asset_unit_id']], $data, $userId)->first();
    }

    /**
     * Create single or multi-unit toolkit loans under one shared loan_number atomically.
     *
     * @return Collection<int, AssetLoan>
     */
    public function createLoans(array $unitIds, array $data, int $userId): Collection
    {
        $uniqueIds = array_values(array_unique(array_map('intval', $unitIds)));

        return DB::transaction(function () use ($uniqueIds, $data, $userId) {
            $loanNumber = AssetLoan::generateLoanNumber();
            $loans = collect();

            foreach ($uniqueIds as $unitId) {
                $unit = AssetUnit::with('item')->lockForUpdate()->findOrFail($unitId);

                if ($unit->isBorrowed()) {
                    throw new \Exception("Unit {$unit->asset_code} ({$unit->item?->name}) sedang dipinjam.");
                }

                if ($unit->condition === 'HILANG') {
                    throw new \Exception("Unit {$unit->asset_code} berstatus HILANG dan tidak dapat dipinjamkan.");
                }

                $loan = AssetLoan::create([
                    'asset_unit_id' => $unit->id,
                    'loan_number' => $loanNumber,
                    'borrower_name' => $data['borrower_name'],
                    'borrower_unit' => $data['borrower_unit'] ?? null,
                    'purpose' => $data['purpose'] ?? null,
                    'loan_date' => $data['loan_date'],
                    'due_date' => $data['due_date'],
                    'condition_before' => $unit->condition,
                    'status' => 'dipinjam',
                    'created_by' => $userId,
                ]);

                $unit->update(['availability_status' => 'dipinjam']);
                $loans->push($loan);

                $this->activityLogService->log(
                    'asset.loan',
                    "Peminjaman unit {$unit->asset_code} oleh {$data['borrower_name']} ({$loanNumber})",
                    $loan,
                    $userId
                );
            }

            return $loans;
        });
    }

    public function returnLoan(int $loanId, string $conditionAfter, int $userId, ?string $notes = null, ?UploadedFile $photo = null): AssetLoan
    {
        return DB::transaction(function () use ($loanId, $conditionAfter, $userId, $notes, $photo) {
            $loan = AssetLoan::with('assetUnit.item')->lockForUpdate()->findOrFail($loanId);

            if ($loan->status === 'dikembalikan') {
                throw new \Exception("Peminjaman {$loan->loan_number} sudah dikembalikan sebelumnya.");
            }

            $unit = AssetUnit::lockForUpdate()->findOrFail($loan->asset_unit_id);

            $loan->update([
                'returned_at' => now(),
                'condition_after' => $conditionAfter,
                'status' => 'dikembalikan',
                'returned_by' => $userId,
            ]);

            $unit->update(['availability_status' => 'tersedia']);

            if ($conditionAfter !== $unit->condition || $photo !== null) {
                $this->assetConditionService->updateCondition(
                    $unit->id,
                    $conditionAfter,
                    date('Y-m-d'),
                    $userId,
                    $notes ?? "Kondisi saat pengembalian pinjaman {$loan->loan_number}",
                    $photo
                );
            }

            $this->activityLogService->log(
                'asset.return',
                "Pengembalian unit {$unit->asset_code} ({$loan->loan_number}) dengan kondisi {$conditionAfter}",
                $loan,
                $userId
            );

            return $loan;
        });
    }
}
