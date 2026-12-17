<?php

namespace App\Services;

use App\Models\AssetLoan;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Procurement;
use App\Models\ProcurementItem;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class ReportQueryService
{
    public const REPORT_TYPES = [
        'assets' => 'Inventaris Aset Ber-KIR & Kondisi',
        'procurement' => 'Pengadaan Barang (Sumber Dana per Barang)',
        'atk_semester' => 'Pemakaian & Ketahanan ATK per Kelas (Semester)',
        'bahan_praktik' => 'Pengeluaran Bahan Praktik Bengkel/Lab',
        'mutations' => 'Riwayat Mutasi Ruangan (BAST)',
        'loans' => 'Riwayat Peminjaman & Pengembalian Alat',
        'disposals' => 'Usulan Penghapusan Aset (Rusak Berat / Hilang)',
        'stock' => 'Rekapitulasi Stok Katalog Barang',
    ];

    public function getFilteredData(array $params, string $type): Collection
    {
        $semester = Arr::get($params, 'semester');
        $parsedSem = SemesterArchiveService::parseSemester($semester);
        $startDate = Arr::get($params, 'start_date');
        $endDate = Arr::get($params, 'end_date');

        $effectiveStart = filled($startDate) ? $startDate : ($parsedSem['start_date'] ?? null);
        $effectiveEnd = filled($endDate) ? $endDate : ($parsedSem['end_date'] ?? null);

        if ($type === 'assets' || $type === 'disposals') {
            $query = AssetUnit::with(['item.category', 'location', 'fundingSource', 'creator']);
            if ($type === 'disposals') {
                $query->where(fn ($q) => $q->whereIn('condition', ['RB', 'HILANG'])->orWhere('is_disposal_proposed', true));
            }
            if (filled(Arr::get($params, 'location_id'))) {
                $query->where('location_id', $params['location_id']);
            }
            if (filled(Arr::get($params, 'funding_source_id'))) {
                $query->where('funding_source_id', $params['funding_source_id']);
            }
            if (filled(Arr::get($params, 'condition'))) {
                $query->where('condition', $params['condition']);
            }
            if (filled(Arr::get($params, 'purchase_year'))) {
                $query->where('purchase_year', $params['purchase_year']);
            } elseif ($parsedSem) {
                $query->where('purchase_year', '<=', $parsedSem['end_year']);
            }
            if (filled(Arr::get($params, 'category_id'))) {
                $catId = $params['category_id'];
                $query->whereHas('item', fn ($iq) => $iq->where('category_id', $catId));
            }

            return $query->orderBy('asset_code')->get();
        }

        if ($type === 'stock') {
            $query = Item::with(['category', 'location'])->withCount([
                'assetUnits as active_asset_units_count' => fn ($q) => $q->where('condition', '!=', 'HILANG'),
            ]);
            if (filled(Arr::get($params, 'category_id'))) {
                $query->where('category_id', $params['category_id']);
            }
            if (filled(Arr::get($params, 'location_id'))) {
                $query->where('location_id', $params['location_id']);
            }

            return $query->latest()->get();
        }

        if ($type === 'procurement') {
            $query = Procurement::with(['supplier', 'fundingSource', 'creator', 'items.item', 'items.fundingSource']);
            if ($effectiveStart) {
                $query->whereDate('date', '>=', $effectiveStart);
            }
            if ($effectiveEnd) {
                $query->whereDate('date', '<=', $effectiveEnd);
            }
            if (filled(Arr::get($params, 'supplier_id'))) {
                $query->where('supplier_id', $params['supplier_id']);
            }
            if (filled(Arr::get($params, 'funding_source_id'))) {
                $fsId = $params['funding_source_id'];
                $query->where(function ($q) use ($fsId) {
                    $q->where('funding_source_id', $fsId)
                      ->orWhereHas('items', fn ($iq) => $iq->where('funding_source_id', $fsId));
                });
            }
            if (filled(Arr::get($params, 'operator_id'))) {
                $query->where('created_by', $params['operator_id']);
            }

            return $query->latest()->get();
        }

        if ($type === 'atk_semester') {
            $query = ItemExit::with(['item.category', 'location', 'creator'])
                ->whereHas('item', fn ($q) => $q->where('item_type', 'atk'));

            if (filled($semester) && !filled($startDate) && !filled($endDate)) {
                if ($parsedSem) {
                    $query->where(function ($q) use ($semester, $parsedSem) {
                        $q->where('semester', $semester)
                          ->orWhereBetween('date', [$parsedSem['start_date'], $parsedSem['end_date']]);
                    });
                } else {
                    $query->where('semester', $semester);
                }
            } else {
                if (filled($startDate)) {
                    $query->whereDate('date', '>=', $startDate);
                }
                if (filled($endDate)) {
                    $query->whereDate('date', '<=', $endDate);
                }
            }

            if (filled(Arr::get($params, 'location_id'))) {
                $query->where('location_id', $params['location_id']);
            }
            if (filled(Arr::get($params, 'operator_id'))) {
                $query->where('created_by', $params['operator_id']);
            }
            if (filled(Arr::get($params, 'funding_source_id'))) {
                $fsId = $params['funding_source_id'];
                $query->whereHas('item.procurementItems', fn ($pq) => $pq->where('funding_source_id', $fsId));
            }

            $rows = $query->orderBy('location_id')->orderBy('item_id')->orderBy('date')->orderBy('id')->get();
            $lastDateByGroup = [];

            foreach ($rows as $row) {
                $groupKey = ($row->location_id ?? $row->destination) . '|' . $row->item_id . '|' . ($row->semester ?? '');
                if (isset($lastDateByGroup[$groupKey])) {
                    $row->interval_days = Carbon::parse($lastDateByGroup[$groupKey])->diffInDays(Carbon::parse($row->date));
                } else {
                    $row->interval_days = null;
                }
                $lastDateByGroup[$groupKey] = $row->date;
            }

            return $this->attachFundingSourcesToExits($rows, Arr::get($params, 'funding_source_id'));
        }

        if ($type === 'bahan_praktik' || $type === 'exit') {
            $query = ItemExit::with(['item.category', 'location', 'creator']);
            if ($type === 'bahan_praktik') {
                $query->whereHas('item', fn ($q) => $q->where('item_type', 'bahan_praktik'));
            }
            if (filled($semester) && !filled($startDate) && !filled($endDate)) {
                if ($parsedSem) {
                    $query->where(function ($q) use ($semester, $parsedSem) {
                        $q->where('semester', $semester)
                          ->orWhereBetween('date', [$parsedSem['start_date'], $parsedSem['end_date']]);
                    });
                } else {
                    $query->where('semester', $semester);
                }
            } else {
                if (filled($startDate)) {
                    $query->whereDate('date', '>=', $startDate);
                }
                if (filled($endDate)) {
                    $query->whereDate('date', '<=', $endDate);
                }
            }
            if (filled(Arr::get($params, 'location_id'))) {
                $query->where('location_id', $params['location_id']);
            }
            if (filled(Arr::get($params, 'operator_id'))) {
                $query->where('created_by', $params['operator_id']);
            }
            if (filled(Arr::get($params, 'funding_source_id'))) {
                $fsId = $params['funding_source_id'];
                $query->whereHas('item.procurementItems', fn ($pq) => $pq->where('funding_source_id', $fsId));
            }

            return $this->attachFundingSourcesToExits($query->latest('date')->get(), Arr::get($params, 'funding_source_id'));
        }

        if ($type === 'mutations') {
            $query = AssetMutation::with(['assetUnit.item', 'assetUnit.fundingSource', 'fromLocation', 'toLocation', 'creator']);
            if ($effectiveStart) {
                $query->whereDate('mutation_date', '>=', $effectiveStart);
            }
            if ($effectiveEnd) {
                $query->whereDate('mutation_date', '<=', $effectiveEnd);
            }
            if (filled(Arr::get($params, 'location_id'))) {
                $locId = $params['location_id'];
                $query->where(fn ($q) => $q->where('from_location_id', $locId)->orWhere('to_location_id', $locId));
            }
            if (filled(Arr::get($params, 'funding_source_id'))) {
                $fsId = $params['funding_source_id'];
                $query->whereHas('assetUnit', fn ($uq) => $uq->where('funding_source_id', $fsId));
            }

            return $query->latest('mutation_date')->get();
        }

        // loans
        $query = AssetLoan::with(['assetUnit.item', 'assetUnit.location', 'assetUnit.fundingSource', 'creator', 'returner']);
        if ($effectiveStart) {
            $query->whereDate('loan_date', '>=', $effectiveStart);
        }
        if ($effectiveEnd) {
            $query->whereDate('loan_date', '<=', $effectiveEnd);
        }
        if (filled(Arr::get($params, 'funding_source_id'))) {
            $fsId = $params['funding_source_id'];
            $query->whereHas('assetUnit', fn ($uq) => $uq->where('funding_source_id', $fsId));
        }

        return $query->latest('loan_date')->get();
    }

    public function buildFundingSourceSummary(string $type, Collection $data): Collection
    {
        if ($data->isEmpty() || in_array($type, ['stock', 'exit'], true)) {
            return collect();
        }

        $buckets = [];
        $pushBucket = function (string $name, int $rowsCount, int $qty, float $value) use (&$buckets): void {
            if (!isset($buckets[$name])) {
                $buckets[$name] = [
                    'name' => $name,
                    'rows_count' => 0,
                    'total_qty' => 0,
                    'total_value' => 0.0,
                ];
            }
            $buckets[$name]['rows_count'] += $rowsCount;
            $buckets[$name]['total_qty'] += $qty;
            $buckets[$name]['total_value'] += $value;
        };

        if ($type === 'assets' || $type === 'disposals') {
            foreach ($data as $unit) {
                $name = $unit->fundingSource?->name ?? 'Tanpa Sumber Dana';
                $pushBucket($name, 1, 1, (float) $unit->unit_price);
            }
        } elseif ($type === 'procurement') {
            foreach ($data as $proc) {
                if ($proc->items->isEmpty()) {
                    $name = $proc->fundingSource?->name ?? 'Tanpa Sumber Dana';
                    $pushBucket($name, 1, 1, (float) $proc->total_price);
                    continue;
                }
                foreach ($proc->items as $pi) {
                    $name = $pi->fundingSource?->name ?? $proc->fundingSource?->name ?? 'Tanpa Sumber Dana';
                    $pushBucket($name, 1, (int) $pi->quantity, (float) $pi->subtotal);
                }
            }
        } elseif ($type === 'atk_semester' || $type === 'bahan_praktik') {
            foreach ($data as $exit) {
                $name = $exit->resolved_funding_source ?? 'Tidak Tercatat';
                $pushBucket($name, 1, (int) $exit->quantity, 0.0);
            }
        } else {
            foreach ($data as $row) {
                $name = $row->assetUnit?->fundingSource?->name ?? 'Tanpa Sumber Dana';
                $pushBucket($name, 1, 1, (float) ($row->assetUnit?->unit_price ?? 0));
            }
        }

        return collect(array_values($buckets))->sortBy('name')->values();
    }

    public function renderPdfBinary(array $params, string $type): string
    {
        $data = $this->getFilteredData($params, $type);
        $fundingSummary = $this->buildFundingSourceSummary($type, $data);
        $setting = SchoolSetting::current();

        if (in_array($type, ['stock', 'procurement', 'exit'], true) && view()->exists('reports.pdf_' . $type)) {
            $pdf = Pdf::loadView('reports.pdf_' . $type, [
                'data' => $data,
                'fundingSummary' => $fundingSummary,
                'filter' => $params,
                'date' => date('d M Y'),
                'setting' => $setting,
            ])->setPaper('a4', 'landscape');
        } else {
            $pdf = Pdf::loadView('reports.pdf_v2', [
                'type' => $type,
                'title' => self::REPORT_TYPES[$type] ?? 'Laporan ASETRA',
                'data' => $data,
                'fundingSummary' => $fundingSummary,
                'filter' => $params,
                'date' => date('d M Y'),
                'setting' => $setting,
            ])->setPaper([0, 0, 609.45, 935.43], 'landscape');
        }

        return $pdf->output();
    }

    private function attachFundingSourcesToExits(Collection $rows, mixed $filterFundingSourceId = null): Collection
    {
        $itemIds = $rows->pluck('item_id')->filter()->unique()->values();
        if ($itemIds->isEmpty()) {
            return $rows;
        }

        $procItemsQuery = ProcurementItem::with(['fundingSource', 'procurement.fundingSource'])
            ->whereIn('item_id', $itemIds)
            ->orderByDesc('id');

        if ($filterFundingSourceId) {
            $procItemsQuery->where('funding_source_id', $filterFundingSourceId);
        }

        $sourceByItem = [];
        foreach ($procItemsQuery->get() as $pi) {
            if (isset($sourceByItem[$pi->item_id])) {
                continue;
            }
            $fsName = $pi->fundingSource?->name ?? $pi->procurement?->fundingSource?->name;
            if ($fsName) {
                $sourceByItem[$pi->item_id] = $fsName;
            }
        }

        foreach ($rows as $row) {
            $row->resolved_funding_source = $sourceByItem[$row->item_id] ?? 'Tidak Tercatat';
        }

        return $rows;
    }
}
