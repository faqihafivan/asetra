<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AssetLoan;
use App\Models\AssetUnit;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Procurement;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalItems = Item::count();
        $totalProcurements = Procurement::count();
        $totalItemExits = ItemExit::count();
        $totalSuppliers = Supplier::count();

        // Total Asset Units & Conditions
        $totalAssetUnits = AssetUnit::count();
        $conditionCounts = [
            'B' => AssetUnit::where('condition', 'B')->count(),
            'KB' => AssetUnit::where('condition', 'KB')->count(),
            'RB' => AssetUnit::where('condition', 'RB')->count(),
            'HILANG' => AssetUnit::where('condition', 'HILANG')->count(),
        ];

        // Active & Overdue Loans
        $activeLoansCount = AssetLoan::where('status', 'dipinjam')->count();
        $overdueLoansCount = AssetLoan::where('status', 'dipinjam')
            ->whereDate('due_date', '<', date('Y-m-d'))
            ->count();
        $activeLoans = AssetLoan::with(['assetUnit.item', 'assetUnit.location'])
            ->where('status', 'dipinjam')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // Total Inventory Value (AssetUnits value + Consumable stock value)
        $assetUnitsValue = (float) AssetUnit::where('condition', '!=', 'HILANG')->sum('unit_price');
        $consumableValue = 0.0;
        $consumables = Item::whereIn('item_type', ['atk', 'bahan_praktik'])
            ->with('latestProcurementItem')
            ->get();
        foreach ($consumables as $item) {
            $latestPurchase = $item->latestProcurementItem;
            $price = $latestPurchase ? (float) $latestPurchase->unit_price : 0.0;
            $consumableValue += $item->stock * $price;
        }
        $totalInventoryValue = $assetUnitsValue + $consumableValue;

        // Low Stock Consumable Items (ATK & Bahan Praktik)
        $lowStockItems = Item::with(['category', 'location'])
            ->whereIn('item_type', ['atk', 'bahan_praktik'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->take(5)
            ->get();

        // Driver-aware monthly aggregation (SQLite & MySQL/MariaDB compatible)
        $driver = DB::connection()->getDriverName();
        $year = date('Y');
        if ($driver === 'sqlite') {
            $monthExpr = "CAST(strftime('%m', date) AS INTEGER)";
            $yearWhere = "strftime('%Y', date) = ?";
        } else {
            $monthExpr = 'MONTH(date)';
            $yearWhere = 'YEAR(date) = ?';
        }

        $monthlyProcurement = DB::table('procurements')
            ->whereNull('deleted_at')
            ->selectRaw("{$monthExpr} as month, SUM(total_price) as total")
            ->whereRaw($yearWhere, [$year])
            ->groupByRaw($monthExpr)
            ->pluck('total', 'month')
            ->all();

        $procurementValues = [];
        for ($m = 1; $m <= 12; $m++) {
            $procurementValues[] = (float) ($monthlyProcurement[$m] ?? 0);
        }

        $monthlyExits = DB::table('item_exits')
            ->whereNull('deleted_at')
            ->selectRaw("{$monthExpr} as month, SUM(quantity) as total")
            ->whereRaw($yearWhere, [$year])
            ->groupByRaw($monthExpr)
            ->pluck('total', 'month')
            ->all();

        $exitValues = [];
        for ($m = 1; $m <= 12; $m++) {
            $exitValues[] = (int) ($monthlyExits[$m] ?? 0);
        }

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Recent Activities Feed (ActivityLogs first, fallback to Procurements/Exits)
        $logs = ActivityLog::with('user')->latest('created_at')->take(6)->get();
        if ($logs->isNotEmpty()) {
            $activities = $logs->map(fn ($l) => [
                'type' => str_contains($l->action, 'exit') || str_contains($l->action, 'loan') ? 'exit' : 'procurement',
                'title' => strtoupper(str_replace('.', ' ', $l->action)),
                'description' => $l->description,
                'time' => $l->created_at,
                'user' => $l->user?->name ?? 'Sistem',
            ]);
        } else {
            $recentProcurements = Procurement::with(['supplier', 'creator'])->latest()->take(4)->get()->map(fn ($p) => [
                'type' => 'procurement',
                'title' => 'Pengadaan: ' . $p->number,
                'description' => 'Pembelian dari ' . ($p->supplier?->name ?? '-') . ' senilai Rp ' . number_format($p->total_price, 0, ',', '.'),
                'time' => $p->created_at,
                'user' => $p->creator?->name ?? 'Operator',
            ]);

            $recentExits = ItemExit::with(['item', 'creator'])->latest()->take(4)->get()->map(fn ($e) => [
                'type' => 'exit',
                'title' => 'Barang Keluar: ' . ($e->item?->name ?? '-'),
                'description' => "Pengeluaran {$e->quantity} " . ($e->item?->unit ?? '') . " ke {$e->destination} (PJ: {$e->pic})",
                'time' => $e->created_at,
                'user' => $e->creator?->name ?? 'Operator',
            ]);

            $activities = $recentProcurements->concat($recentExits)->sortByDesc('time')->take(6);
        }

        $setting = SchoolSetting::current();

        return view('dashboard', compact(
            'totalItems', 'totalProcurements', 'totalItemExits', 'totalSuppliers', 'totalInventoryValue',
            'totalAssetUnits', 'conditionCounts', 'activeLoansCount', 'overdueLoansCount', 'activeLoans',
            'lowStockItems', 'procurementValues', 'exitValues', 'months', 'activities', 'setting'
        ));
    }
}
