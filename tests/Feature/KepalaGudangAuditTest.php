<?php

namespace Tests\Feature;

use App\Http\Controllers\KirController;
use App\Imports\OpeningBalanceImport;
use App\Models\AssetLoan;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Location;
use App\Models\Procurement;
use App\Models\ProcurementItem;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\MediaGalleryService;
use App\Services\OpeningBalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class KepalaGudangAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;
    private Location $labTjkt;
    private Location $gudang;
    private FundingSource $bosp;
    private FundingSource $dak;
    private Category $catKomputer;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->operator = User::factory()->create([
            'username' => 'operator_audit',
            'email' => 'operator_audit@smkn3palu.sch.id',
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

        $this->gudang = Location::create(['name' => 'Gudang Utama', 'room_type' => 'gudang', 'pic_name' => 'Ahmad Syafii']);
        $this->labTjkt = Location::create(['name' => 'Lab TJKT', 'room_type' => 'lab', 'pic_name' => 'Ka. Lab TJKT']);
        $this->bosp = FundingSource::create(['name' => 'BOSP']);
        $this->dak = FundingSource::create(['name' => 'DAK']);
        $this->catKomputer = Category::create(['name' => 'Komputer & Jaringan']);
        $this->supplier = Supplier::create(['name' => 'CV. Sinar Palu']);
    }

    public function test_cek_1_register_range_formatting_same_name_different_specs_and_kir_grouping(): void
    {
        // Format helper tests: contiguous, disjoint, single
        $contiguous = collect(range(1, 10))->map(fn ($i) => 'SMK3-AST-2026-0001-2026-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT));
        $this->assertEquals('001-010', AssetUnit::formatRegisterNumbersOnly($contiguous));
        $this->assertEquals('SMK3-AST-2026-0001-2026 (001-010)', AssetUnit::formatRegisterRange($contiguous, true));

        $disjoint = $contiguous->reject(fn ($c) => str_ends_with($c, '-006'))->values();
        $this->assertEquals('001-005, 007-010', AssetUnit::formatRegisterNumbersOnly($disjoint));
        $this->assertEquals('SMK3-AST-2026-0001-2026 (001-005, 007-010)', AssetUnit::formatRegisterRange($disjoint, true));

        $single = collect(['SMK3-AST-2026-0001-2026-001']);
        $this->assertEquals('001', AssetUnit::formatRegisterNumbersOnly($single));
        $this->assertEquals('SMK3-AST-2026-0001-2026-001', AssetUnit::formatRegisterRange($single, true));

        // Same item name "Laptop" with different specs allowed separately
        $laptopAcer = Item::create([
            'code' => 'AST-2026-0001',
            'name' => 'Laptop',
            'brand' => 'Acer',
            'model_type' => 'Aspire 3',
            'specification' => 'RAM 8GB, SSD 256GB',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catKomputer->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        $laptopLenovo = Item::create([
            'code' => 'AST-2026-0002',
            'name' => 'Laptop',
            'brand' => 'Lenovo',
            'model_type' => 'Legion 7',
            'specification' => 'RAM 32GB, SSD 1TB',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catKomputer->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 0,
        ]);

        $this->assertStringContainsString('Acer Aspire 3', $laptopAcer->display_label);
        $this->assertStringContainsString('Lenovo Legion 7', $laptopLenovo->display_label);

        // Dropdown on opening_balances displays distinct specs
        $this->actingAs($this->operator)
            ->get(route('opening_balances.index'))
            ->assertStatus(200)
            ->assertSee('Acer Aspire 3')
            ->assertSee('Lenovo Legion 7');

        // Create 10 same-spec units (8 Baik, 2 Kurang Baik)
        $units = [];
        for ($i = 1; $i <= 10; $i++) {
            $units[$i] = AssetUnit::create([
                'item_id' => $laptopAcer->id,
                'asset_code' => 'SMK3-AST-2026-0001-2026-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'purchase_year' => 2026,
                'funding_source_id' => $this->bosp->id,
                'unit_price' => 8000000,
                'location_id' => $this->labTjkt->id,
                'condition' => $i <= 8 ? 'B' : 'KB',
                'availability_status' => 'tersedia',
                'created_by' => $this->operator->id,
            ]);
        }

        // Different spec Laptop must produce separate row
        AssetUnit::create([
            'item_id' => $laptopLenovo->id,
            'asset_code' => 'SMK3-AST-2026-0002-2026-001',
            'purchase_year' => 2026,
            'funding_source_id' => $this->dak->id,
            'unit_price' => 22000000,
            'location_id' => $this->labTjkt->id,
            'condition' => 'B',
            'availability_status' => 'tersedia',
            'created_by' => $this->operator->id,
        ]);

        $kir = app(KirController::class);
        $sheet = $kir->buildRoomSheet($this->labTjkt);

        $this->assertCount(2, $sheet['utamaRows']);
        $acerRow = $sheet['utamaRows']->firstWhere('brand', 'Acer');
        $this->assertEquals(10, $acerRow['quantity']);
        $this->assertEquals(8, $acerRow['count_b']);
        $this->assertEquals(2, $acerRow['count_kb']);
        $this->assertEquals(80000000, $acerRow['total_price']);
        $this->assertEquals('001-010', $acerRow['register_range']);

        // Move unit 006 to Gudang Utama -> range becomes 001-005, 007-010
        $units[6]->update(['location_id' => $this->gudang->id]);
        $sheetAfterMove = $kir->buildRoomSheet($this->labTjkt);
        $acerRowAfter = $sheetAfterMove['utamaRows']->firstWhere('brand', 'Acer');
        $this->assertEquals(9, $acerRowAfter['quantity']);
        $this->assertEquals('001-005, 007-010', $acerRowAfter['register_range']);
    }

    public function test_cek_2_multipage_kir_f4_pdf_renders_cleanly_with_table_header_repeat_css(): void
    {
        for ($i = 1; $i <= 46; $i++) {
            $item = Item::create([
                'code' => 'AST-2026-' . str_pad((string) (100 + $i), 4, '0', STR_PAD_LEFT),
                'name' => "Alat Praktik #{$i}",
                'brand' => 'Merk Standar',
                'item_type' => 'aset',
                'kir_group' => 'utama',
                'category_id' => $this->catKomputer->id,
                'unit' => 'Unit',
                'min_stock' => 1,
                'stock' => 0,
            ]);

            AssetUnit::create([
                'item_id' => $item->id,
                'asset_code' => 'SMK3-' . $item->code . '-2026-001',
                'purchase_year' => 2026,
                'funding_source_id' => $this->bosp->id,
                'unit_price' => 500000,
                'location_id' => $this->labTjkt->id,
                'condition' => 'B',
                'availability_status' => 'tersedia',
                'created_by' => $this->operator->id,
            ]);
        }

        $kirController = app(KirController::class);
        $sheet = $kirController->buildRoomSheet($this->labTjkt);
        $html = view('kir.pdf', [
            'sheets' => collect([$sheet]),
            'setting' => SchoolSetting::current(),
            'letterheadBase64' => null,
            'printDate' => $kirController->formatIndonesianDate(),
        ])->render();

        $this->assertStringContainsString('table.kir thead { display: table-header-group; }', $html);
        $this->assertStringContainsString('page-break-inside: avoid', $html);

        $pdfResponse = $this->actingAs($this->operator)->get(route('kir.print-room', $this->labTjkt));
        $pdfResponse->assertStatus(200);
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());
        $disposition = (string) $pdfResponse->headers->get('content-disposition');
        $this->assertStringContainsString('KIR_Lab-TJKT_Ganjil-2026-2027_', $disposition);
    }

    public function test_cek_3_qr_remains_optional_secondary_cta_behind_primary_kir_button(): void
    {
        $this->actingAs($this->operator)
            ->get(route('kir.index'))
            ->assertStatus(200)
            ->assertSee('Cetak Massal KIR Semua Ruangan (F4 PDF)')
            ->assertSee('Stiker QR Massal (Opsional)')
            ->assertSee('Stiker QR (Opsional)');

        $this->actingAs($this->operator)
            ->get(route('asset_units.index'))
            ->assertStatus(200)
            ->assertSee('Cetak KIR F4 (PDF)')
            ->assertSee('Stiker QR (Opsional)');
    }

    public function test_cek_4_semester_reports_funding_summary_and_synology_zip_archive(): void
    {
        $pc = Item::create([
            'code' => 'AST-2026-0201',
            'name' => 'Komputer Server Lab',
            'brand' => 'HP',
            'model_type' => 'ProLiant',
            'item_type' => 'aset',
            'kir_group' => 'utama',
            'category_id' => $this->catKomputer->id,
            'unit' => 'Unit',
            'min_stock' => 1,
            'stock' => 2,
        ]);

        $spidol = Item::create([
            'code' => 'AST-2026-0202',
            'name' => 'Spidol Whiteboard',
            'item_type' => 'atk',
            'kir_group' => 'utama',
            'category_id' => $this->catKomputer->id,
            'unit' => 'Pcs',
            'min_stock' => 5,
            'stock' => 50,
        ]);

        // Procurement with nullable header funding_source_id (v2.1 style) and per-item funding source
        $proc = Procurement::create([
            'number' => 'PRC-2026-0001',
            'date' => '2026-08-15',
            'supplier_id' => $this->supplier->id,
            'funding_source_id' => null,
            'invoice_number' => 'INV/SMK3/2026/08',
            'total_price' => 30500000,
            'created_by' => $this->operator->id,
        ]);

        $procPc = ProcurementItem::create([
            'procurement_id' => $proc->id,
            'item_id' => $pc->id,
            'funding_source_id' => $this->dak->id,
            'initial_location_id' => $this->gudang->id,
            'quantity' => 2,
            'unit_price' => 15000000,
            'subtotal' => 30000000,
        ]);

        ProcurementItem::create([
            'procurement_id' => $proc->id,
            'item_id' => $spidol->id,
            'funding_source_id' => $this->bosp->id,
            'initial_location_id' => $this->gudang->id,
            'quantity' => 50,
            'unit_price' => 10000,
            'subtotal' => 500000,
        ]);

        $unit = AssetUnit::create([
            'item_id' => $pc->id,
            'procurement_item_id' => $procPc->id,
            'asset_code' => 'SMK3-AST-2026-0201-2026-001',
            'purchase_year' => 2026,
            'funding_source_id' => $this->dak->id,
            'unit_price' => 15000000,
            'location_id' => $this->labTjkt->id,
            'condition' => 'B',
            'availability_status' => 'tersedia',
            'created_by' => $this->operator->id,
        ]);

        ItemExit::create([
            'date' => '2026-09-01',
            'item_id' => $spidol->id,
            'location_id' => $this->labTjkt->id,
            'semester' => 'Ganjil 2026/2027',
            'quantity' => 10,
            'destination' => 'Lab TJKT',
            'pic' => 'Ketua Lab',
            'created_by' => $this->operator->id,
        ]);

        AssetMutation::create([
            'asset_unit_id' => $unit->id,
            'from_location_id' => $this->gudang->id,
            'to_location_id' => $this->labTjkt->id,
            'mutation_date' => '2026-08-20',
            'pic_name' => 'Ka. Lab TJKT',
            'bast_number' => 'BAST/2026/001',
            'created_by' => $this->operator->id,
        ]);

        // 1. Web report with semester + funding summary
        $procWeb = $this->actingAs($this->operator)->get(route('reports.index', [
            'type' => 'procurement',
            'semester' => 'Ganjil 2026/2027',
        ]));
        $procWeb->assertStatus(200)
            ->assertSee('Unduh Paket Arsip Semester (ZIP — Siap Synology Drive)')
            ->assertSee('Rekapitulasi Total per Sumber Dana')
            ->assertSee('DAK')
            ->assertSee('BOSP');

        // 2. Procurement PDF (previously crashed when header funding_source_id is null) & Synology filename
        $procPdf = $this->actingAs($this->operator)->get(route('reports.export.pdf', [
            'type' => 'procurement',
            'semester' => 'Ganjil 2026/2027',
        ]));
        $procPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF', $procPdf->getContent());
        $this->assertStringContainsString(
            'Laporan_Semester_Ganjil-2026-2027_Pengadaan-dan-Sumber-Dana_',
            (string) $procPdf->headers->get('content-disposition')
        );

        // 3. ATK report shows resolved Funding Source & summary
        $atkWeb = $this->actingAs($this->operator)->get(route('reports.index', [
            'type' => 'atk_semester',
            'semester' => 'Ganjil 2026/2027',
        ]));
        $atkWeb->assertStatus(200)
            ->assertSee('BOSP')
            ->assertSee('Rekapitulasi Total per Sumber Dana');

        // 4. Semester Archive ZIP download with 3 Synology Drive folders
        $archiveRes = $this->actingAs($this->operator)->get(route('reports.archive.semester', [
            'semester' => 'Ganjil 2026/2027',
        ]));
        $archiveRes->assertStatus(200);
        $this->assertStringContainsString(
            'Arsip_ASETRA_Ganjil_2026-2027_',
            (string) $archiveRes->headers->get('content-disposition')
        );

        $zipPath = $archiveRes->getFile()->getPathname();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($zipPath) === true);

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entries[] = $zip->getNameIndex($i);
        }
        $zip->close();

        $joined = implode("\n", $entries);
        $this->assertStringContainsString('Arsip_ASETRA_Ganjil_2026-2027/01_KIR_F4_Per_Ruangan/', $joined);
        $this->assertStringContainsString('KIR_Lab-TJKT_Ganjil-2026-2027_', $joined);
        $this->assertStringContainsString('Arsip_ASETRA_Ganjil_2026-2027/02_Laporan_PDF/Laporan_Semester_Ganjil-2026-2027_Inventaris-dan-Sumber-Dana_', $joined);
        $this->assertStringContainsString('Arsip_ASETRA_Ganjil_2026-2027/02_Laporan_PDF/Laporan_Semester_Ganjil-2026-2027_Pengadaan-dan-Sumber-Dana_', $joined);
        $this->assertStringContainsString('Arsip_ASETRA_Ganjil_2026-2027/03_Laporan_Excel/Laporan_Semester_Ganjil-2026-2027_Inventaris-dan-Sumber-Dana_', $joined);
        $this->assertStringContainsString('Arsip_ASETRA_Ganjil_2026-2027/03_Laporan_Excel/Laporan_Semester_Ganjil-2026-2027_Pengadaan-dan-Sumber-Dana_', $joined);
    }

    public function test_backend_and_frontend_audit_fixes_regression(): void
    {
        // #1: OpeningBalanceImport separates same-name items with different brand/model
        $importer = new OpeningBalanceImport(app(OpeningBalanceService::class), $this->operator->id);
        $importer->collection(collect([
            [
                'nama_barang' => 'Laptop',
                'merek' => 'Acer',
                'model' => 'Aspire 3',
                'ruangan' => 'Lab TJKT',
                'sumber_dana' => 'BOSP',
                'jumlah' => 2,
                'tahun_beli' => 2024,
                'harga_satuan' => 6000000,
                'kondisi' => 'B',
            ],
            [
                'nama_barang' => 'Laptop',
                'merek' => 'Lenovo',
                'model' => 'ThinkPad E14',
                'ruangan' => 'Lab TJKT',
                'sumber_dana' => 'DAK',
                'jumlah' => 3,
                'tahun_beli' => 2024,
                'harga_satuan' => 11000000,
                'kondisi' => 'B',
            ],
        ]));

        $this->assertEquals(5, $importer->importedCount);
        $this->assertEquals(2, Item::where('name', 'Laptop')->count());

        // #3: MediaGalleryService supports both skip_server_watermark=true and false cleanly
        $mediaService = app(MediaGalleryService::class);
        $mClientStamped = $mediaService->storePhoto(
            UploadedFile::fake()->image('client_stamped.jpg', 640, 480),
            'aset',
            'Client Stamped Test',
            $this->operator->id,
            ['skip_server_watermark' => true]
        );
        $mServerStamped = $mediaService->storePhoto(
            UploadedFile::fake()->image('server_stamped.jpg', 640, 480),
            'aset',
            'Server Stamped Test',
            $this->operator->id,
            ['skip_server_watermark' => false]
        );
        $this->assertNotEmpty($mClientStamped->file_path);
        $this->assertNotEmpty($mServerStamped->file_path);

        // #4: Returning loan as RB without photo fails validation; update-condition retains old input
        $unit = AssetUnit::first();
        $loan = AssetLoan::create([
            'asset_unit_id' => $unit->id,
            'loan_number' => 'PJM-202612-0001',
            'borrower_name' => 'Siswa Uji',
            'borrower_unit' => 'XI TJKT',
            'loan_date' => '2026-12-01',
            'due_date' => '2026-12-05',
            'condition_before' => 'B',
            'status' => 'dipinjam',
            'created_by' => $this->operator->id,
        ]);
        $unit->update(['availability_status' => 'dipinjam']);

        $this->actingAs($this->operator)
            ->post(route('asset_loans.return', $loan), [
                'condition_after' => 'RB',
                'notes' => 'Rusak saat uji',
            ])
            ->assertSessionHasErrors('photo');

        $this->actingAs($this->operator)
            ->post(route('asset_units.update-condition', $unit), [
                'new_condition' => 'INVALID',
                'recorded_date' => '2026-12-15',
                'notes' => 'Catatan tetap ada',
            ])
            ->assertSessionHasErrors('new_condition')
            ->assertSessionHasInput('notes', 'Catatan tetap ada');

        // #7: Procurement detail view aligns footer with colspan="5" and shows optional QR button
        $proc = Procurement::create([
            'number' => 'PRQ-20261215-0099',
            'date' => '2026-12-15',
            'supplier_id' => $this->supplier->id,
            'invoice_number' => 'INV/UI/01',
            'total_price' => 500000,
            'created_by' => $this->operator->id,
        ]);
        $this->actingAs($this->operator)
            ->get(route('procurements.show', $proc))
            ->assertStatus(200)
            ->assertSee('colspan="5"', false)
            ->assertSee('Stiker QR (Opsional)');
    }
}
