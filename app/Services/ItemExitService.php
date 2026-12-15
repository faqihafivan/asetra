<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Models\User;
use App\Notifications\LowStockAlert;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ItemExitService
{
    public function __construct(
        private ActivityLogService $activityLogService,
    ) {}

    /**
     * Create a consumable item exit transaction (ATK & Bahan Praktik only).
     */
    public function createItemExit(array $data, int $userId): ItemExit
    {
        return DB::transaction(function () use ($data, $userId) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);

            if ($item->isAsset()) {
                throw new \Exception("Barang '{$item->name}' bertipe Aset Ber-KIR. Gunakan modul Mutasi Aset atau Peminjaman Alat, bukan Barang Keluar habis pakai.");
            }

            $quantity = intval($data['quantity']);
            if ($item->stock < $quantity) {
                throw new \Exception("Stok barang '{$item->name}' tidak mencukupi. Stok saat ini: {$item->stock} {$item->unit}, jumlah dikeluarkan: {$quantity} {$item->unit}.");
            }

            $location = !empty($data['location_id']) ? Location::find($data['location_id']) : null;
            $destination = $data['destination'] ?? ($location?->name ?? '-');
            $semester = $data['semester'] ?? SchoolSetting::current()->active_semester;

            $itemExit = ItemExit::create([
                'date' => $data['date'],
                'item_id' => $item->id,
                'location_id' => $location?->id,
                'quantity' => $quantity,
                'destination' => $destination,
                'semester' => $semester,
                'pic' => $data['pic'],
                'description' => $data['description'] ?? null,
                'created_by' => $userId,
            ]);

            $item->decrement('stock', $quantity);
            $item->refresh();

            if ($item->isStockLow()) {
                $users = User::where('is_active', true)->get();
                try {
                    Notification::send($users, new LowStockAlert($item));
                } catch (\Exception $e) {
                    // Fail silently for notification errors so transaction is not blocked
                }
            }

            $this->activityLogService->log(
                'item_exit.create',
                "Mengeluarkan {$quantity} {$item->unit} {$item->name} ke {$destination} (Semester: {$semester}, PJ: {$data['pic']})",
                $itemExit,
                $userId
            );

            Cache::forget('asetra.low_stock_count');

            return $itemExit;
        });
    }
}
