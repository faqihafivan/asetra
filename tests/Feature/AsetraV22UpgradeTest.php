<?php

namespace Tests\Feature;

use App\Models\AssetLoan;
use App\Models\AssetUnit;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Models\StockOpname;
use App\Models\Supplier;
use App\Models\User;
use App\Services\BackupService;
use App\Services\KirReportService;
use App\Services\ReportQueryService;
use App\Services\SemesterArchiveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class AsetraV22UpgradeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $viewer;
    private Location $gudang;
    private Location $bengkelTei;
    private FundingSource $bosp;
    private Category $catElektronik;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->create([
            'username' => 'admin_v22',
            'email' => 'admin_v22@smkn3palu.sch.id',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->operator = User::factory()->create([
            'username' => 'operator_v22',
            'email' => 'operator_v22@smkn3palu.sch.id',
            'role' => 'operator',
            'is_active' => true,
        ]);

        $this->viewer = User::factory()->create([
            'username' => 'kepsek_v22',
            'email' => 'kepsek_v22@smkn3palu.sch.id',
            'role' => 'viewer',
            'is_active' => true,
        ]);

        SchoolSetting::create([
            'school_name' => 'SMK Negeri 3 Palu',
            'city' => 'Palu',
            'principal_name' => 'H. Hamka, S.Pd',
            'principal_nip' => '19690427 199412 1 003',
            'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
            'asset_officer_nip' => '19940203 201908 1 001',
            'active_semester' => 'Ganjil 2026/2027',
        ]);

        $this->gudang = Location::create(['name' => 'Gudang Utama', 'room_type' => 'gudang', 'pic_name' => 'Petugas Gudang']);
        $this->bengkelTei = Location::create(['name' => 'Bengkel TEI', 'room_type' => 'bengkel', 'pic_name' => 'Ka. Bengkel TEI']);
        $this->bosp = FundingSource::create(['name' => 'BOSP']);
        $this->catElektronik = Category::create(['name' => 'Elektronik']);
        $this->supplier = Supplier::create(['name' => 'CV. Mitra Palu']);
    }

    public function test_viewer_role_has_read_only_access_and_is_blocked_from_write_routes(): void
    {
        $item = Item::create([
            'code' => 'AST-2026-0701',
            'name' => 'Multimeter Digital',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        // Read-only routes return 200 for Viewer (Kepala Sekolah)
        $this->actingAs($this->viewer)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($this->viewer)->get(route('items.index'))->assertStatus(200);
        $this->actingAs($this->viewer)->get(route('items.show', $item))->assertStatus(200);
        $this->actingAs($this->viewer)->get(route('kir.index'))->assertStatus(200);
        $this->actingAs($this->viewer)->get(route('reports.index'))->assertStatus(200);
        $this->actingAs($this->viewer)->get(route('stock_opnames.index'))->assertStatus(200);

        // Operational write & admin routes return 403 for Viewer
        $this->actingAs($this->viewer)->get(route('items.create'))->assertStatus(403);
        $this->actingAs($this->viewer)->post(route('items.store'), [])->assertStatus(403);
        $this->actingAs($this->viewer)->get(route('procurements.create'))->assertStatus(403);
        $this->actingAs($this->viewer)->post(route('procurements.store'), [])->assertStatus(403);
        $this->actingAs($this->viewer)->get(route('asset_mutations.create'))->assertStatus(403);
        $this->actingAs($this->viewer)->get(route('asset_loans.create'))->assertStatus(403);
        $this->actingAs($this->viewer)->get(route('opening_balances.index'))->assertStatus(403);
        $this->actingAs($this->viewer)->post(route('stock_opnames.store'), [])->assertStatus(403);
        $this->actingAs($this->viewer)->get(route('users.index'))->assertStatus(403);
    }

    public function test_aset_uses_single_source_of_truth_without_mutating_items_stock(): void
    {
        $oscilloscope = Item::create([
            'code' => 'AST-2026-0702',
            'name' => 'Oscilloscope 100MHz',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        $this->actingAs($this->operator)->post(route('procurements.store'), [
            'date' => '2026-10-01',
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV/V22/01',
            'invoice_photos' => [UploadedFile::fake()->image('nota.jpg', 600, 400)],
            'items' => [[
                'item_id' => $oscilloscope->id,
                'funding_source_id' => $this->bosp->id,
                'initial_location_id' => $this->bengkelTei->id,
                'quantity' => 4,
                'unit_price' => 4500000,
            ]],
        ])->assertRedirect();

        $this->assertEquals(4, AssetUnit::where('item_id', $oscilloscope->id)->count());
        $this->assertEquals(0, $oscilloscope->fresh()->stock);
    }

    public function test_stock_opname_workflow_updates_conditions_and_renders_berita_acara_pdf(): void
    {
        $item = Item::create([
            'code' => 'AST-2026-0703',
            'name' => 'Power Supply DC',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        $u1 = AssetUnit::create([
            'item_id' => $item->id,
            'asset_code' => 'SMK3-AST-2026-0703-2026-001',
            'purchase_year' => 2026,
            'funding_source_id' => $this->bosp->id,
            'unit_price' => 1200000,
            'location_id' => $this->bengkelTei->id,
            'condition' => 'B',
            'availability_status' => 'tersedia',
            'created_by' => $this->operator->id,
        ]);

        $u2 = AssetUnit::create([
            'item_id' => $item->id,
            'asset_code' => 'SMK3-AST-2026-0703-2026-002',
            'purchase_year' => 2026,
            'funding_source_id' => $this->bosp->id,
            'unit_price' => 1200000,
            'location_id' => $this->bengkelTei->id,
            'condition' => 'B',
            'availability_status' => 'tersedia',
            'created_by' => $this->operator->id,
        ]);

        $this->actingAs($this->operator)->post(route('stock_opnames.store'), [
            'location_id' => $this->bengkelTei->id,
            'opname_date' => '2026-12-15',
            'semester' => 'Ganjil 2026/2027',
            'notes' => 'Audit Akhir Semester Bengkel TEI',
        ])->assertRedirect();

        $opname = StockOpname::with('items')->firstOrFail();
        $this->assertCount(2, $opname->items);
        $this->assertEquals('draft', $opname->status);

        $line1 = $opname->items->firstWhere('asset_unit_id', $u1->id);
        $line2 = $opname->items->firstWhere('asset_unit_id', $u2->id);

        $this->actingAs($this->operator)->put(route('stock_opnames.update', $opname), [
            'action' => 'finalize',
            'items' => [
                $line1->id => [
                    'found_status' => 'ada',
                    'actual_condition' => 'RB',
                    'notes' => 'Trafo terbakar',
                ],
                $line2->id => [
                    'found_status' => 'tidak_ditemukan',
                    'actual_condition' => 'B',
                    'notes' => 'Tidak ada di rak',
                ],
            ],
        ])->assertRedirect(route('stock_opnames.show', $opname));

        $opname->refresh();
        $this->assertTrue($opname->isFinalized());
        $this->assertEquals('RB', $u1->fresh()->condition);
        $this->assertTrue((bool) $u1->fresh()->is_disposal_proposed);
        $this->assertEquals('HILANG', $u2->fresh()->condition);

        $pdfRes = $this->actingAs($this->viewer)->get(route('stock_opnames.berita-acara', $opname));
        $pdfRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF', $pdfRes->getContent());
    }

    public function test_multi_unit_toolkit_loan_and_searchable_unit_api(): void
    {
        $item = Item::create([
            'code' => 'AST-2026-0704',
            'name' => 'Solder Station',
            'brand' => 'Hakko',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        $unitIds = [];
        for ($i = 1; $i <= 3; $i++) {
            $unitIds[] = AssetUnit::create([
                'item_id' => $item->id,
                'asset_code' => 'SMK3-AST-2026-0704-2026-00' . $i,
                'purchase_year' => 2026,
                'funding_source_id' => $this->bosp->id,
                'unit_price' => 850000,
                'location_id' => $this->bengkelTei->id,
                'condition' => 'B',
                'availability_status' => 'tersedia',
                'created_by' => $this->operator->id,
            ])->id;
        }

        // API Search returns available units cleanly
        $this->actingAs($this->operator)
            ->getJson(route('api.asset_units.search', ['q' => 'Hakko']))
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');

        // Multi-unit toolkit borrowing under 1 shared loan_number
        $this->actingAs($this->operator)->post(route('asset_loans.store'), [
            'asset_unit_ids' => $unitIds,
            'borrower_name' => 'Kelas XI TEI 2',
            'borrower_unit' => 'TEI',
            'loan_date' => '2026-12-10',
            'due_date' => '2026-12-12',
            'purpose' => 'Praktikum merangkai PCB',
        ])->assertRedirect(route('asset_loans.index'));

        $loans = AssetLoan::all();
        $this->assertCount(3, $loans);
        $this->assertCount(1, $loans->pluck('loan_number')->unique());
        $this->assertEquals(3, AssetUnit::whereIn('id', $unitIds)->where('availability_status', 'dipinjam')->count());

        $receiptRes = $this->actingAs($this->operator)->get(route('asset_loans.receipt', $loans->first()));
        $receiptRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF', $receiptRes->getContent());
    }

    public function test_decoupled_services_and_artisan_commands_for_synology_and_backup(): void
    {
        $this->assertInstanceOf(KirReportService::class, app(KirReportService::class));
        $this->assertInstanceOf(ReportQueryService::class, app(ReportQueryService::class));
        $this->assertInstanceOf(SemesterArchiveService::class, app(SemesterArchiveService::class));
        $this->assertInstanceOf(BackupService::class, app(BackupService::class));

        $tmpOut = storage_path('app/private/test_cli_out');
        File::deleteDirectory($tmpOut);

        $this->artisan('asetra:archive-semester', [
            'semester' => 'Ganjil 2026/2027',
            '--output' => $tmpOut,
        ])->assertExitCode(0);

        $this->artisan('asetra:backup', [
            '--output' => $tmpOut,
        ])->assertExitCode(0);

        $files = File::files($tmpOut);
        $this->assertCount(2, $files);
        foreach ($files as $f) {
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($f->getPathname()) === true);
            $zip->close();
        }

        File::deleteDirectory($tmpOut);
    }

    public function test_dashboard_renders_cleanly_across_repeated_requests_with_database_cache_store(): void
    {
        config(['cache.default' => 'database']);
        Cache::setDefaultDriver('database');
        Cache::forget('asetra.school_setting');
        Cache::forget('asetra.low_stock_count');

        // First request populates the database cache store via serialize()
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Ganjil 2026/2027');

        // Second request reads & unserializes cached values from database cache store
        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Ganjil 2026/2027');
    }
}
