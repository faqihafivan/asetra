<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Services\OpeningBalanceService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OpeningBalanceImport implements ToCollection, WithHeadingRow
{
    public int $importedCount = 0;

    public array $errors = [];

    public function __construct(
        private OpeningBalanceService $openingBalanceService,
        private int $userId,
    ) {}

    public function collection(Collection $rows): void
    {
        $defaultCategory = Category::firstOrCreate(
            ['name' => 'Peralatan Elektronik & Komputer'],
            ['description' => 'Kategori default import saldo awal']
        );

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $itemName = trim((string) ($row['nama_barang'] ?? ''));
            $roomName = trim((string) ($row['ruangan'] ?? ''));

            if ($itemName === '' || $roomName === '') {
                continue;
            }

            try {
                $location = Location::where('name', $roomName)->first();
                if (!$location) {
                    $location = Location::create([
                        'name' => $roomName,
                        'room_type' => 'bengkel',
                        'description' => 'Dibuat otomatis saat import saldo awal',
                    ]);
                }

                $itemCode = trim((string) ($row['kode_barang'] ?? ''));
                $brand = trim((string) ($row['merek'] ?? '')) ?: null;
                $modelType = trim((string) ($row['model'] ?? '')) ?: null;

                if ($itemCode !== '') {
                    $item = Item::where('code', $itemCode)->first();
                } else {
                    $itemQuery = Item::where('name', $itemName);
                    $brand !== null ? $itemQuery->where('brand', $brand) : $itemQuery->whereNull('brand');
                    $modelType !== null ? $itemQuery->where('model_type', $modelType) : $itemQuery->whereNull('model_type');
                    $item = $itemQuery->first();
                }

                if (!$item) {
                    $kirGroup = strtolower(trim((string) ($row['kelompok_kir'] ?? 'utama')));
                    $item = Item::create([
                        'code' => $itemCode !== '' ? $itemCode : Item::generateCode(),
                        'name' => $itemName,
                        'item_type' => 'aset',
                        'kir_group' => in_array($kirGroup, ['utama', 'mobiler'], true) ? $kirGroup : 'utama',
                        'category_id' => $defaultCategory->id,
                        'brand' => $brand,
                        'model_type' => $modelType,
                        'size' => trim((string) ($row['ukuran'] ?? '')) ?: null,
                        'material' => trim((string) ($row['bahan'] ?? '')) ?: null,
                        'unit' => trim((string) ($row['satuan'] ?? '')) ?: 'Unit',
                        'min_stock' => 1,
                        'location_id' => $location->id,
                        'stock' => 0,
                    ]);
                }

                $fundingName = trim((string) ($row['sumber_dana'] ?? 'BOSP'));
                $funding = FundingSource::where('name', $fundingName)->first()
                    ?? FundingSource::where('name', 'Lain-Lain')->first();

                $qty = max(1, intval($row['jumlah'] ?? 1));
                $year = intval($row['tahun_beli'] ?? date('Y'));
                $price = floatval($row['harga_satuan'] ?? 0);
                $condition = strtoupper(trim((string) ($row['kondisi'] ?? 'B')));
                if (!in_array($condition, ['B', 'KB', 'RB', 'HILANG'], true)) {
                    $condition = 'B';
                }

                $this->openingBalanceService->createOpeningBalance([
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'funding_source_id' => $funding?->id,
                    'purchase_year' => $year,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'condition' => $condition,
                    'serial_number' => trim((string) ($row['no_seri'] ?? '')) ?: null,
                    'notes' => trim((string) ($row['keterangan'] ?? '')) ?: "Import saldo awal baris {$rowNumber}",
                ], $this->userId);

                $this->importedCount += $qty;
            } catch (\Throwable $e) {
                $this->errors[] = "Baris {$rowNumber} ({$itemName}): " . $e->getMessage();
            }
        }
    }
}
