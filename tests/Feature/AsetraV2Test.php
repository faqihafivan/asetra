<?php

namespace Tests\Feature;

use App\Models\AssetLoan;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Models\MediaGallery;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\ItemExitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class AsetraV2Test extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private Location $gudang;
    private Location $bengkelLas;
    private Location $kelasDpib;
    private FundingSource $bosp;
    private FundingSource $dak;
    private Supplier $supplier;
    private Category $catElektronik;
    private Category $catAtk;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->admin = User::factory()->create([
            'username' => 'admin_test',
            'email' => 'admin@smkn3palu.sch.id',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->operator = User::factory()->create([
            'username' => 'operator1_test',
            'email' => 'operator1@smkn3palu.sch.id',
            'role' => 'operator',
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

        $this->gudang = Location::create(['name' => 'Gudang Utama', 'room_type' => 'gudang', 'pic_name' => 'Pengurus Gudang']);
        $this->bengkelLas = Location::create(['name' => 'Bengkel Las', 'room_type' => 'bengkel', 'pic_name' => 'Ka. Bengkel Las']);
        $this->kelasDpib = Location::create(['name' => 'X DPIB 1', 'room_type' => 'kelas', 'pic_name' => 'Wali Kelas']);

        $this->bosp = FundingSource::create(['name' => 'BOSP']);
        $this->dak = FundingSource::create(['name' => 'DAK']);

        $this->supplier = Supplier::create(['name' => 'CV. Mitra Mandiri Palu']);
        $this->catElektronik = Category::create(['name' => 'Elektronik']);
        $this->catAtk = Category::create(['name' => 'ATK']);
    }

    public function test_procurement_auto_generates_10_unique_asset_units_and_supports_mixed_funding_sources(): void
    {
        $computer = Item::create([
            'code' => 'AST-2026-0001',
            'name' => 'Komputer PC',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'location_id' => $this->gudang->id,
            'stock' => 0,
        ]);

        $paper = Item::create([
            'code' => 'AST-2026-0002',
            'name' => 'Kertas HVS A4',
            'item_type' => 'atk',
            'kir_group' => 'utama',
            'category_id' => $this->catAtk->id,
            'unit' => 'Rim',
            'min_stock' => 5,
            'location_id' => $this->gudang->id,
            'stock' => 0,
        ]);

        $response = $this->actingAs($this->operator)->post(route('procurements.store'), [
            'date' => '2026-08-01',
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV/2026/001',
            'invoice_photos' => [UploadedFile::fake()->image('nota.jpg', 800, 600)],
            'items' => [
                [
                    'item_id' => $computer->id,
                    'funding_source_id' => $this->dak->id,
                    'initial_location_id' => $this->gudang->id,
                    'quantity' => 10,
                    'unit_price' => 7500000,
                    'photo' => UploadedFile::fake()->image('pc.jpg', 800, 600),
                ],
                [
                    'item_id' => $paper->id,
                    'funding_source_id' => $this->bosp->id,
                    'initial_location_id' => $this->gudang->id,
                    'quantity' => 20,
                    'unit_price' => 55000,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertEquals(10, AssetUnit::where('item_id', $computer->id)->count());
        $this->assertEquals(10, AssetUnit::where('funding_source_id', $this->dak->id)->count());
        $this->assertEquals(0, AssetUnit::where('item_id', $paper->id)->count());
        $this->assertEquals(20, $paper->fresh()->stock);
        $this->assertGreaterThanOrEqual(2, MediaGallery::count());
    }

    public function test_asset_mutation_updates_kir_locations_and_blocks_borrowed_unit_and_renders_bast_pdf(): void
    {
        $drill = Item::create([
            'code' => 'AST-2026-0003',
            'name' => 'Mesin Bor Listrik',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'location_id' => $this->gudang->id,
            'stock' => 2,
        ]);

        $unit1 = AssetUnit::create([
            'item_id' => $drill->id,
            'asset_code' => 'SMK3-AST-2026-0003-2026-001',
            'purchase_year' => 2026,
            'funding_source_id' => $this->bosp->id,
            'unit_price' => 1200000,
            'location_id' => $this->gudang->id,
            'condition' => 'B',
            'availability_status' => 'tersedia',
            'created_by' => $this->operator->id,
        ]);

        // Loan unit1
        $this->actingAs($this->operator)->post(route('asset_loans.store'), [
            'asset_unit_id' => $unit1->id,
            'borrower_name' => 'Pak Budi',
            'borrower_unit' => 'XII Las',
            'loan_date' => '2026-08-05',
            'due_date' => '2026-08-08',
        ])->assertRedirect(route('asset_loans.index'));

        $this->assertEquals('dipinjam', $unit1->fresh()->availability_status);

        // Mutating while borrowed must fail
        $this->actingAs($this->operator)->post(route('asset_mutations.store'), [
            'asset_unit_ids' => [$unit1->id],
            'to_location_id' => $this->bengkelLas->id,
            'mutation_date' => '2026-08-06',
            'pic_name' => 'Ka. Bengkel Las',
        ])->assertSessionHas('error');

        $this->assertEquals($this->gudang->id, $unit1->fresh()->location_id);

        // Return loan with RB condition + photo
        $loan = AssetLoan::first();
        $this->actingAs($this->operator)->post(route('asset_loans.return', $loan), [
            'condition_after' => 'RB',
            'notes' => 'Motor terbakar saat praktik',
            'photo' => UploadedFile::fake()->image('rusak.jpg', 640, 480),
        ])->assertRedirect(route('asset_loans.index'));

        $unit1->refresh();
        $this->assertEquals('tersedia', $unit1->availability_status);
        $this->assertEquals('RB', $unit1->condition);
        $this->assertTrue($unit1->is_disposal_proposed);

        // Now mutate to Bengkel Las
        $this->actingAs($this->operator)->post(route('asset_mutations.store'), [
            'asset_unit_ids' => [$unit1->id],
            'to_location_id' => $this->bengkelLas->id,
            'mutation_date' => '2026-08-09',
            'pic_name' => 'Ka. Bengkel Las',
            'reason' => 'Pemindahan ke Bengkel Las',
        ])->assertRedirect(route('asset_mutations.index'));

        $this->assertEquals($this->bengkelLas->id, $unit1->fresh()->location_id);
        $mutation = AssetMutation::first();

        $this->actingAs($this->operator)->get(route('asset_mutations.bast', $mutation))->assertStatus(200);
        $this->actingAs($this->operator)->get(route('kir.print-room', $this->bengkelLas))->assertStatus(200);
        $this->actingAs($this->operator)->get(route('asset_units.labels-f4', ['location_id' => $this->bengkelLas->id]))->assertStatus(200);
    }

    public function test_atk_exit_tracks_semester_endurance_and_rejects_asset_exit(): void
    {
        $spidol = Item::create([
            'code' => 'AST-2026-0004',
            'name' => 'Spidol Hitam',
            'item_type' => 'atk',
            'kir_group' => 'utama',
            'category_id' => $this->catAtk->id,
            'unit' => 'Pcs',
            'min_stock' => 5,
            'location_id' => $this->gudang->id,
            'stock' => 20,
        ]);

        $aset = Item::create([
            'code' => 'AST-2026-0005',
            'name' => 'Proyektor',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'location_id' => $this->gudang->id,
            'stock' => 5,
        ]);

        // Two exits for same class within semester -> 14 days interval
        $this->actingAs($this->operator)->post(route('item_exits.store'), [
            'date' => '2026-07-10',
            'item_id' => $spidol->id,
            'location_id' => $this->kelasDpib->id,
            'quantity' => 3,
            'semester' => 'Ganjil 2026/2027',
            'pic' => 'Ketua Kelas X DPIB 1',
        ])->assertRedirect(route('item_exits.index'));

        $this->actingAs($this->operator)->post(route('item_exits.store'), [
            'date' => '2026-07-24',
            'item_id' => $spidol->id,
            'location_id' => $this->kelasDpib->id,
            'quantity' => 3,
            'semester' => 'Ganjil 2026/2027',
            'pic' => 'Ketua Kelas X DPIB 1',
        ])->assertRedirect(route('item_exits.index'));

        $this->assertEquals(14, $spidol->fresh()->stock);

        $report = $this->actingAs($this->operator)->get(route('reports.index', [
            'type' => 'atk_semester',
            'semester' => 'Ganjil 2026/2027',
            'location_id' => $this->kelasDpib->id,
        ]));
        $report->assertStatus(200);
        $report->assertSee('14 hari');

        // Asset item cannot exit via ItemExitService
        $this->expectException(\Exception::class);
        app(ItemExitService::class)->createItemExit([
            'date' => '2026-07-25',
            'item_id' => $aset->id,
            'location_id' => $this->kelasDpib->id,
            'quantity' => 1,
            'semester' => 'Ganjil 2026/2027',
            'pic' => 'Guru',
        ], $this->operator->id);
    }

    public function test_opening_balance_creates_units_without_procurement(): void
    {
        $meja = Item::create([
            'code' => 'AST-2026-0006',
            'name' => 'Meja Siswa',
            'item_type' => 'aset',
            'kir_group' => 'mobiler',
            'category_id' => $this->catElektronik->id,
            'unit' => 'Unit',
            'min_stock' => 2,
            'location_id' => $this->gudang->id,
            'stock' => 0,
        ]);

        $this->actingAs($this->operator)->post(route('opening_balances.store'), [
            'item_id' => $meja->id,
            'location_id' => $this->bengkelLas->id,
            'funding_source_id' => $this->bosp->id,
            'purchase_year' => 2024,
            'quantity' => 5,
            'unit_price' => 450000,
            'condition' => 'B',
        ])->assertRedirect(route('opening_balances.index'));

        $this->assertEquals(5, AssetUnit::where('item_id', $meja->id)->where('is_initial_balance', true)->count());
        $this->assertDatabaseCount('procurements', 0);
    }

    public function test_rbac_inactive_user_and_full_backup_zip(): void
    {
        $inactive = User::factory()->create([
            'username' => 'nonaktif',
            'email' => 'nonaktif@smkn3palu.sch.id',
            'role' => 'operator',
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'nonaktif',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        // Operator blocked (403) from Admin-only endpoints
        $this->actingAs($this->operator)->get(route('categories.index'))->assertStatus(403);
        $this->actingAs($this->operator)->get(route('users.index'))->assertStatus(403);
        $this->actingAs($this->operator)->get(route('settings.school.edit'))->assertStatus(403);
        $this->actingAs($this->operator)->get(route('gallery.index'))->assertStatus(403);
        $this->actingAs($this->operator)->get(route('activity_logs.index'))->assertStatus(403);
        $this->actingAs($this->operator)->get(route('backup.download'))->assertStatus(403);

        // Admin can download Full Backup ZIP
        $backupResponse = $this->actingAs($this->admin)->get(route('backup.download'));
        $backupResponse->assertStatus(200);
        $file = $backupResponse->getFile()->getPathname();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file) === true);
        $this->assertNotFalse($zip->locateName('README_BACKUP.txt'));
        $zip->close();
    }
}
