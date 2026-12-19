<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AssetConditionLog;
use App\Models\AssetLoan;
use App\Models\AssetMutation;
use App\Models\AssetUnit;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\ItemExit;
use App\Models\Location;
use App\Models\MediaGallery;
use App\Models\Procurement;
use App\Models\ProcurementItem;
use App\Models\SchoolSetting;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RealisticDemoSeeder extends Seeder
{
    /**
     * Isi database dengan data realistis SMKN 3 Palu (tanpa 'test' / 'lorem ipsum')
     * agar seluruh grafik dashboard, tabel, galeri, KIR F4, dan laporan terisi penuh.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@smkn3palu.sch.id')->first() ?? User::first();
        $operator1 = User::where('email', 'operator1@smkn3palu.sch.id')->first() ?? $admin;
        $operator2 = User::where('email', 'operator2@smkn3palu.sch.id')->first() ?? $operator1;

        if (! $admin) {
            $this->call(UserSeeder::class);
            $admin = User::where('email', 'admin@smkn3palu.sch.id')->first();
            $operator1 = User::where('email', 'operator1@smkn3palu.sch.id')->first() ?? $admin;
            $operator2 = User::where('email', 'operator2@smkn3palu.sch.id')->first() ?? $operator1;
        }

        // 1. Pastikan media kop surat & foto dokumentasi realistis dibuat lokal via PHP GD
        $letterheadRel = 'storage/letterheads/kop-smkn3-palu.png';
        $this->generateLetterhead(storage_path('app/public/letterheads/kop-smkn3-palu.png'));

        $galleryFiles = [
            'nota_feb' => $this->generateDocCard(
                'storage/app/public/gallery/2026/pengadaan/bosp/nota-inv-0214.jpg',
                'BUKTI NOTA PENGADAAN',
                'INV/2026/02/0214 - CV. Mitra Mandiri Palu',
                ['Belanja ATK Semester Genap & Kertas Ujian', 'Sumber Dana: BOSP', 'Total: Rp 10.650.000'],
                [15, 23, 42],
                [56, 189, 248]
            ),
            'nota_apr' => $this->generateDocCard(
                'storage/app/public/gallery/2026/pengadaan/dak/nota-inv-0409.jpg',
                'BUKTI NOTA PENGADAAN',
                'INV/2026/04/0409 - PT. Sulteng Teknik Solusi',
                ['Oscilloscope Digital Rigol & Multimeter Sanwa', 'Penempatan: Bengkel TEI', 'Sumber Dana: DAK Fisik 2026'],
                [11, 17, 32],
                [229, 169, 59]
            ),
            'aset_pc' => $this->generateDocCard(
                'storage/app/public/gallery/2026/aset/lab-tjkt/komputer-pc-lenovo.jpg',
                'DOKUMENTASI ASET MASUK',
                'Komputer PC Praktikum - Lenovo ThinkCentre M70t',
                ['10 Unit Intel Core i5 / RAM 16GB / SSD 512GB', 'Lokasi: Lab TJKT', 'Status: Baik (B) - Terpasang'],
                [12, 36, 56],
                [16, 185, 129]
            ),
            'aset_las' => $this->generateDocCard(
                'storage/app/public/gallery/2026/aset/bengkel-las/mesin-las-lakoni.jpg',
                'DOKUMENTASI ASET MASUK',
                'Mesin Las Inverter Lakoni Falcon 160E',
                ['4 Unit Pengadaan BOSDA 2026', 'Lokasi: Bengkel Las', 'Uji Nyala & Kalibrasi Selesai'],
                [30, 41, 59],
                [245, 158, 11]
            ),
            'saldo_awal' => $this->generateDocCard(
                'storage/app/public/gallery/2026/saldo_awal/gudang-utama/aset-lama-2022.jpg',
                'INVENTARIS SALDO AWAL',
                'Pendataan Aset Lama Tahun 2021 - 2024',
                ['Proyektor LCD Epson, Lemari Besi & Meja Siswa', 'Dicatat tanpa nota pengadaan baru', 'Validasi Fisik: Pengurus Barang'],
                [23, 37, 84],
                [148, 163, 184]
            ),
            'rusak_berat' => $this->generateDocCard(
                'storage/app/public/gallery/2026/kondisi_rusak/bengkel-tkr/proyektor-rusak-berat.jpg',
                'BUKTI KONDISI RUSAK BERAT',
                'Proyektor LCD Epson EB-X51 (Unit Lama)',
                ['Modul mainboard terbakar & lampu proyektor mati', 'Rekomendasi: Usulan Penghapusan Aset', 'Pemeriksa: Ahmad Syafi\'i, S.Pd.I'],
                [69, 10, 10],
                [248, 113, 113]
            ),
        ];

        // Fixture nota khusus untuk upload saat demo Playwright
        $this->generateDocCard(
            'e2e/fixtures/nota-pengadaan-smkn3.jpg',
            'KWITANSI PEMBELIAN RESMI',
            'INV/2026/12/0188 - PT. Sulteng Teknik Solusi',
            ['3 Unit Solder Station Digital Hakko FX-888D', 'Harga Satuan: Rp 1.850.000 | Total: Rp 5.550.000', 'Sumber Dana: BOSP | Bengkel TEI SMKN 3 Palu'],
            [11, 17, 32],
            [56, 189, 248]
        );

        // 2. Pengaturan Sekolah
        SchoolSetting::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'SMK Negeri 3 Palu',
                'letterhead_path' => $letterheadRel,
                'city' => 'Palu',
                'principal_name' => 'H. Hamka, S.Pd',
                'principal_nip' => '19690427 199412 1 003',
                'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
                'asset_officer_nip' => '19940203 201908 1 001',
                'active_semester' => 'Ganjil 2026/2027',
            ]
        );

        // 3. Perbarui PIC Ruangan dengan nama & NIP guru kejuruan realistis
        $locationsData = [
            ['name' => 'Gudang Utama', 'room_type' => 'gudang', 'pic_name' => "Ahmad Syafi'i, S.Pd.I", 'pic_nip' => '19940203 201908 1 001', 'description' => 'Gudang penyimpanan pusat aset dan persediaan sekolah'],
            ['name' => 'Bengkel TKP', 'room_type' => 'bengkel', 'pic_name' => 'Ir. Rahmat Hidayat, M.T.', 'pic_nip' => '19760514 200501 1 008', 'description' => 'Bengkel Teknik Konstruksi dan Perumahan'],
            ['name' => 'Lab Arsitek DPIB', 'room_type' => 'lab', 'pic_name' => 'Hj. Nurlaila, S.Pd.', 'pic_nip' => '19790321 200604 2 012', 'description' => 'Laboratorium Desain Pemodelan dan Informasi Bangunan'],
            ['name' => 'Lab Manual DPIB', 'room_type' => 'lab', 'pic_name' => 'Fadli Ramadhan, S.Pd.', 'pic_nip' => '19880912 201503 1 004', 'description' => 'Laboratorium Gambar Manual DPIB'],
            ['name' => 'Lab GEO', 'room_type' => 'lab', 'pic_name' => 'Andi Kurniawan, S.Pd.', 'pic_nip' => '19860208 201402 1 007', 'description' => 'Laboratorium Teknik Geomatika'],
            ['name' => 'Lab TAV', 'room_type' => 'lab', 'pic_name' => 'Syamsul Bahri, S.Pd.', 'pic_nip' => '19810719 200801 1 011', 'description' => 'Laboratorium Teknik Audio Video'],
            ['name' => 'Lab TJKT', 'room_type' => 'lab', 'pic_name' => 'Muhammad Yusuf, S.T.', 'pic_nip' => '19851103 201101 1 006', 'description' => 'Laboratorium Teknik Jaringan Komputer dan Telekomunikasi'],
            ['name' => 'Bengkel TKR', 'room_type' => 'bengkel', 'pic_name' => 'Drs. Sudirman, M.Pd.', 'pic_nip' => '19680815 199512 1 002', 'description' => 'Bengkel Teknik Kendaraan Ringan'],
            ['name' => 'Bengkel TBSM', 'room_type' => 'bengkel', 'pic_name' => 'Hasanuddin, S.Pd.', 'pic_nip' => '19830427 200903 1 005', 'description' => 'Bengkel Teknik dan Bisnis Sepeda Motor'],
            ['name' => 'Bengkel Mesin', 'room_type' => 'bengkel', 'pic_name' => 'Zulkifli Rahman, S.T.', 'pic_nip' => '19791210 200701 1 009', 'description' => 'Bengkel Teknik Pemesinan'],
            ['name' => 'Bengkel Las', 'room_type' => 'bengkel', 'pic_name' => 'Ardiansyah, S.Pd.', 'pic_nip' => '19870618 201403 1 003', 'description' => 'Bengkel Teknik Pengelasan'],
            ['name' => 'Bengkel Listrik', 'room_type' => 'bengkel', 'pic_name' => 'Suharto, S.Pd., M.Pd.', 'pic_nip' => '19740905 200012 1 004', 'description' => 'Bengkel Teknik Instalasi Tenaga Listrik'],
            ['name' => 'RPS Elektronika', 'room_type' => 'bengkel', 'pic_name' => 'Wahyudin, S.Pd.', 'pic_nip' => '19890124 201601 1 002', 'description' => 'Ruang Praktik Siswa Elektronika'],
            ['name' => 'Bengkel Teknik Elektronika Industri (TEI)', 'room_type' => 'bengkel', 'pic_name' => 'Hendrawan Putra, S.T.', 'pic_nip' => '19840316 201001 1 013', 'description' => 'Bengkel Teknik Elektronika Industri'],
            ['name' => 'X DPIB 1', 'room_type' => 'kelas', 'pic_name' => 'Rina Kartika, S.Pd.', 'pic_nip' => '19910511 201903 2 015', 'description' => 'Ruang Kelas X DPIB 1'],
            ['name' => 'XI TKR 1', 'room_type' => 'kelas', 'pic_name' => 'Dewi Sartika, S.Pd.', 'pic_nip' => '19920829 202012 2 010', 'description' => 'Ruang Kelas XI TKR 1'],
            ['name' => 'XII TEI 1', 'room_type' => 'kelas', 'pic_name' => 'Nurhayati, S.Pd.', 'pic_nip' => '19881114 201504 2 006', 'description' => 'Ruang Kelas XII TEI 1'],
            ['name' => 'Ruang Tata Usaha', 'room_type' => 'kantor', 'pic_name' => 'Siti Aminah, S.AP.', 'pic_nip' => '19770409 200604 2 008', 'description' => 'Ruang Administrasi dan Tata Usaha Sekolah'],
        ];
        foreach ($locationsData as $loc) {
            Location::updateOrCreate(['name' => $loc['name']], $loc);
        }

        // 4. Tambah Supplier Realistis
        $suppliersData = [
            ['name' => 'CV. Mitra Mandiri Palu', 'contact_name' => 'Budi Santoso', 'phone' => '0451-421000', 'email' => 'order@mitramandiripalu.co.id', 'address' => 'Jl. Tg. Santigi No. 12, Palu'],
            ['name' => 'PT. Sulteng Teknik Solusi', 'contact_name' => 'Hendra Wijaya', 'phone' => '0812-4567-8900', 'email' => 'sales@sultengteknik.co.id', 'address' => 'Jl. Tadulako No. 45, Palu'],
            ['name' => 'UD. Karya Kayu Sulawesi', 'contact_name' => 'Maria Ulfah', 'phone' => '0821-9876-5432', 'email' => 'karyakayu@sulawesi-mebel.id', 'address' => 'Jl. Trans Sulawesi Km 8, Palu'],
            ['name' => 'CV. Cahaya Elektronika Sulteng', 'contact_name' => 'Lukman Hakim', 'phone' => '0852-4110-7788', 'email' => 'cs@cahayaelektronika.co.id', 'address' => 'Jl. Dewi Sartika No. 88, Palu'],
            ['name' => 'PT. Palu Prima Stationery', 'contact_name' => 'Nadia Kusuma', 'phone' => '0451-482190', 'email' => 'pengadaan@paluprima.co.id', 'address' => 'Jl. Sis Aljufri No. 31, Palu'],
        ];
        foreach ($suppliersData as $sup) {
            Supplier::updateOrCreate(['name' => $sup['name']], $sup);
        }

        // Ambil referensi ID
        $locMap = Location::pluck('id', 'name');
        $supMap = Supplier::pluck('id', 'name');
        $fsMap = FundingSource::pluck('id', 'name');
        $catMap = Category::pluck('id', 'name');
        $gudangId = $locMap['Gudang Utama'];

        // 5. Katalog Barang Lengkap (16 item: ATK, Bahan Praktik, Aset Utama & Mobiler)
        $catalog = [
            // ATK
            ['code' => 'AST-2026-0001', 'name' => 'Spidol Papan Tulis Hitam', 'item_type' => 'atk', 'kir_group' => 'utama', 'category' => 'ATK', 'brand' => 'Snowman', 'model_type' => 'BG-12', 'size' => 'Standar', 'material' => 'Plastik / Tinta', 'specification' => 'Spidol whiteboard tinta dapat dihapus', 'unit' => 'Pcs', 'min_stock' => 24, 'stock' => 56],
            ['code' => 'AST-2026-0002', 'name' => 'Kertas HVS A4 80gr', 'item_type' => 'atk', 'kir_group' => 'utama', 'category' => 'ATK', 'brand' => 'PaperOne', 'model_type' => 'A4 80gsm', 'size' => '210 x 297 mm', 'material' => 'Kertas', 'specification' => 'Isi 500 lembar per rim', 'unit' => 'Rim', 'min_stock' => 10, 'stock' => 32],
            ['code' => 'AST-2026-0007', 'name' => 'Tinta Spidol Refill Hitam', 'item_type' => 'atk', 'kir_group' => 'utama', 'category' => 'ATK', 'brand' => 'Snowman', 'model_type' => 'WBI-20', 'size' => '20 ml', 'material' => 'Botol Kaca / Tinta', 'specification' => 'Tinta isi ulang spidol papan tulis', 'unit' => 'Botol', 'min_stock' => 6, 'stock' => 3],
            ['code' => 'AST-2026-0008', 'name' => 'Penghapus Papan Tulis Magnetik', 'item_type' => 'atk', 'kir_group' => 'utama', 'category' => 'ATK', 'brand' => 'Joyko', 'model_type' => 'WE-2', 'size' => '11 x 5 cm', 'material' => 'Busa / Magnet', 'specification' => 'Penghapus whiteboard dengan magnet belakang', 'unit' => 'Pcs', 'min_stock' => 8, 'stock' => 14],

            // Bahan Praktik
            ['code' => 'AST-2026-0003', 'name' => 'Kabel NYM 2x1.5mm', 'item_type' => 'bahan_praktik', 'kir_group' => 'utama', 'category' => 'Bahan Praktik Bengkel & Lab', 'brand' => 'Eterna', 'model_type' => 'NYM 2x1.5', 'size' => '50 Meter/Roll', 'material' => 'Tembaga / PVC', 'specification' => 'Kabel instalasi listrik untuk praktikum bengkel listrik', 'unit' => 'Roll', 'min_stock' => 3, 'stock' => 9],
            ['code' => 'AST-2026-0009', 'name' => 'Timah Solder 0.8mm', 'item_type' => 'bahan_praktik', 'kir_group' => 'utama', 'category' => 'Bahan Praktik Bengkel & Lab', 'brand' => 'Asahi', 'model_type' => '60/40 Rosin Core', 'size' => '250 gram/Roll', 'material' => 'Timah / Timbal', 'specification' => 'Timah solder elektronika flux rosin', 'unit' => 'Roll', 'min_stock' => 5, 'stock' => 4],
            ['code' => 'AST-2026-0010', 'name' => 'Elektroda Las RB-26 2.6mm', 'item_type' => 'bahan_praktik', 'kir_group' => 'utama', 'category' => 'Bahan Praktik Bengkel & Lab', 'brand' => 'Kobe Steel', 'model_type' => 'RB-26', 'size' => '2.6 x 350 mm', 'material' => 'Baja / Fluks', 'specification' => 'Kawat las listrik isi 5 kg per kotak', 'unit' => 'Box', 'min_stock' => 4, 'stock' => 11],

            // Aset Utama (termasuk contoh nama sama beda spek!)
            ['code' => 'AST-2026-0004', 'name' => 'Komputer PC Praktikum', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Lenovo', 'model_type' => 'ThinkCentre M70t', 'size' => 'Tower + Monitor 22"', 'material' => 'Logam / Plastik', 'specification' => 'Intel Core i5, RAM 16GB, SSD 512GB', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0011', 'name' => 'Laptop Praktikum', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Acer', 'model_type' => 'Aspire 5 A514', 'size' => '14 Inch', 'material' => 'Aluminium / ABS', 'specification' => 'Intel Core i5-1235U, RAM 8GB, SSD 512GB', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0012', 'name' => 'Laptop Praktikum', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Lenovo', 'model_type' => 'ThinkPad E14 Gen 5', 'size' => '14 Inch', 'material' => 'Aluminium', 'specification' => 'Intel Core i7-1355U, RAM 16GB, SSD 1TB', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0013', 'name' => 'Oscilloscope Digital', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Rigol', 'model_type' => 'DS1054Z', 'size' => '313 x 161 x 122 mm', 'material' => 'Logam / ABS', 'specification' => '50 MHz, 4 Channel, 1 GSa/s', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0014', 'name' => 'Multimeter Digital', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Sanwa', 'model_type' => 'CD800a', 'size' => '176 x 104 x 46 mm', 'material' => 'ABS / Karet', 'specification' => 'True RMS Auto-Range AC/DC', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0005', 'name' => 'Bor Listrik Tangan', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Mesin & Bengkel', 'brand' => 'Makita', 'model_type' => 'HP1630', 'size' => '13 mm', 'material' => 'Baja / Komposit', 'specification' => 'Daya 710W, Impact Drill', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0015', 'name' => 'Mesin Las Inverter', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Mesin & Bengkel', 'brand' => 'Lakoni', 'model_type' => 'Falcon 160E', 'size' => '32 x 20 x 26 cm', 'material' => 'Baja / Tembaga', 'specification' => 'MMA 160A, 900W-1300W', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0016', 'name' => 'Proyektor LCD', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Elektronik & Komputer', 'brand' => 'Epson', 'model_type' => 'EB-X51', 'size' => '302 x 237 x 82 mm', 'material' => 'Plastik ABS', 'specification' => '3800 Lumens XGA HDMI', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0017', 'name' => 'Kompresor Angin', 'item_type' => 'aset', 'kir_group' => 'utama', 'category' => 'Peralatan Mesin & Bengkel', 'brand' => 'Krisbow', 'model_type' => 'KW1300462', 'size' => 'Tabung 50 Liter', 'material' => 'Baja', 'specification' => 'Daya 2 HP Direct Driven', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],

            // Mobiler
            ['code' => 'AST-2026-0006', 'name' => 'Meja Siswa Tunggal', 'item_type' => 'aset', 'kir_group' => 'mobiler', 'category' => 'Mobiler & Furnitur', 'brand' => 'Lokal', 'model_type' => 'Standar SMK', 'size' => '70 x 50 x 75 cm', 'material' => 'Kayu / Rangka Besi', 'specification' => 'Meja siswa rangka besi hollow dengan papan kayu keras', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
            ['code' => 'AST-2026-0018', 'name' => 'Lemari Besi Alat Bengkel', 'item_type' => 'aset', 'kir_group' => 'mobiler', 'category' => 'Mobiler & Furnitur', 'brand' => 'Lion', 'model_type' => 'L-33B', 'size' => '180 x 90 x 45 cm', 'material' => 'Plat Baja', 'specification' => 'Lemari arsip/alat 2 pintu ayun dengan kunci', 'unit' => 'Unit', 'min_stock' => 0, 'stock' => 0],
        ];

        $itemMap = [];
        foreach ($catalog as $row) {
            $item = Item::updateOrCreate(
                ['code' => $row['code']],
                [
                    'name' => $row['name'],
                    'item_type' => $row['item_type'],
                    'kir_group' => $row['kir_group'],
                    'category_id' => $catMap[$row['category']],
                    'brand' => $row['brand'],
                    'model_type' => $row['model_type'],
                    'size' => $row['size'],
                    'material' => $row['material'],
                    'specification' => $row['specification'],
                    'unit' => $row['unit'],
                    'min_stock' => $row['min_stock'],
                    'location_id' => $gudangId,
                    'stock' => $row['stock'],
                    'description' => "Inventaris resmi {$row['name']} SMK Negeri 3 Palu",
                ]
            );
            $itemMap[$row['code']] = $item;
        }

        // Hindari duplikasi transaksi demo jika seeder dijalankan ulang
        if (Procurement::count() > 0 || AssetUnit::count() > 0) {
            $this->command?->info('Data transaksi demo sudah ada. Melewati duplikasi transaksi.');
            return;
        }

        // 6. 8 Nota Pengadaan Multi-Bulan Sepanjang Tahun 2026 (agar grafik dashboard penuh)
        $procurementsPlan = [
            [
                'number' => 'PRQ-20260214-0001',
                'date' => '2026-02-14',
                'invoice_number' => 'INV/2026/02/0214',
                'supplier' => 'PT. Palu Prima Stationery',
                'description' => 'Pengadaan ATK semester genap untuk seluruh kelas dan tata usaha.',
                'photo' => $galleryFiles['nota_feb'],
                'actor' => $operator1,
                'lines' => [
                    ['code' => 'AST-2026-0001', 'funding' => 'BOSP', 'location' => 'Gudang Utama', 'qty' => 80, 'price' => 11500],
                    ['code' => 'AST-2026-0002', 'funding' => 'BOSP', 'location' => 'Gudang Utama', 'qty' => 45, 'price' => 58000],
                    ['code' => 'AST-2026-0007', 'funding' => 'BOSDA', 'location' => 'Gudang Utama', 'qty' => 20, 'price' => 24000],
                ],
            ],
            [
                'number' => 'PRQ-20260409-0001',
                'date' => '2026-04-09',
                'invoice_number' => 'INV/2026/04/0409',
                'supplier' => 'PT. Sulteng Teknik Solusi',
                'description' => 'Penguatan alat ukur laboratorium elektronika industri melalui DAK Fisik.',
                'photo' => $galleryFiles['nota_apr'],
                'actor' => $admin,
                'lines' => [
                    ['code' => 'AST-2026-0013', 'funding' => 'DAK', 'location' => 'Bengkel Teknik Elektronika Industri (TEI)', 'qty' => 4, 'price' => 7850000, 'sn_prefix' => 'RG26'],
                    ['code' => 'AST-2026-0014', 'funding' => 'BOSP', 'location' => 'Bengkel Teknik Elektronika Industri (TEI)', 'qty' => 10, 'price' => 625000, 'sn_prefix' => 'SW26'],
                ],
            ],
            [
                'number' => 'PRQ-20260618-0001',
                'date' => '2026-06-18',
                'invoice_number' => 'INV/2026/06/0618',
                'supplier' => 'CV. Cahaya Elektronika Sulteng',
                'description' => 'Peremajaan komputer praktik Laboratorium TJKT tahun ajaran 2026/2027.',
                'photo' => $galleryFiles['aset_pc'],
                'actor' => $admin,
                'lines' => [
                    ['code' => 'AST-2026-0004', 'funding' => 'DAK', 'location' => 'Lab TJKT', 'qty' => 10, 'price' => 9450000, 'sn_prefix' => 'LN26'],
                ],
            ],
            [
                'number' => 'PRQ-20260722-0001',
                'date' => '2026-07-22',
                'invoice_number' => 'INV/2026/07/0722',
                'supplier' => 'CV. Mitra Mandiri Palu',
                'description' => 'Pengadaan laptop praktik jurusan DPIB dan TJKT (dua spesifikasi berbeda).',
                'photo' => $galleryFiles['aset_pc'],
                'actor' => $operator1,
                'lines' => [
                    ['code' => 'AST-2026-0011', 'funding' => 'BOSP', 'location' => 'Lab Arsitek DPIB', 'qty' => 5, 'price' => 8250000, 'sn_prefix' => 'AC26'],
                    ['code' => 'AST-2026-0012', 'funding' => 'HIBAH', 'location' => 'Lab TJKT', 'qty' => 3, 'price' => 13900000, 'sn_prefix' => 'TP26'],
                ],
            ],
            [
                'number' => 'PRQ-20260812-0001',
                'date' => '2026-08-12',
                'invoice_number' => 'INV/2026/08/0812',
                'supplier' => 'PT. Sulteng Teknik Solusi',
                'description' => 'Pengadaan mesin las inverter, bor tangan, dan bahan praktik bengkel.',
                'photo' => $galleryFiles['aset_las'],
                'actor' => $operator2,
                'lines' => [
                    ['code' => 'AST-2026-0015', 'funding' => 'BOSDA', 'location' => 'Bengkel Las', 'qty' => 4, 'price' => 2650000, 'sn_prefix' => 'LK26'],
                    ['code' => 'AST-2026-0005', 'funding' => 'BOSP', 'location' => 'Bengkel Listrik', 'qty' => 6, 'price' => 980000, 'sn_prefix' => 'MK26'],
                    ['code' => 'AST-2026-0010', 'funding' => 'BOSDA', 'location' => 'Gudang Utama', 'qty' => 15, 'price' => 185000],
                ],
            ],
            [
                'number' => 'PRQ-20260919-0001',
                'date' => '2026-09-19',
                'invoice_number' => 'INV/2026/09/0919',
                'supplier' => 'UD. Karya Kayu Sulawesi',
                'description' => 'Pengadaan mobiler ruang kelas baru dan lemari penyimpanan alat bengkel.',
                'photo' => $galleryFiles['saldo_awal'],
                'actor' => $operator1,
                'lines' => [
                    ['code' => 'AST-2026-0006', 'funding' => 'BOSDA', 'location' => 'X DPIB 1', 'qty' => 12, 'price' => 575000],
                    ['code' => 'AST-2026-0018', 'funding' => 'BOSP', 'location' => 'Bengkel Mesin', 'qty' => 3, 'price' => 3450000, 'sn_prefix' => 'LN-M'],
                ],
            ],
            [
                'number' => 'PRQ-20261015-0001',
                'date' => '2026-10-15',
                'invoice_number' => 'INV/2026/10/1015',
                'supplier' => 'CV. Cahaya Elektronika Sulteng',
                'description' => 'Belanja bahan praktik kelistrikan & kabel instalasi semester ganjil.',
                'photo' => $galleryFiles['nota_apr'],
                'actor' => $operator2,
                'lines' => [
                    ['code' => 'AST-2026-0003', 'funding' => 'BOSP', 'location' => 'Gudang Utama', 'qty' => 12, 'price' => 465000],
                    ['code' => 'AST-2026-0009', 'funding' => 'BOSP', 'location' => 'Gudang Utama', 'qty' => 10, 'price' => 135000],
                ],
            ],
            [
                'number' => 'PRQ-20261110-0001',
                'date' => '2026-11-10',
                'invoice_number' => 'INV/2026/11/1110',
                'supplier' => 'PT. Sulteng Teknik Solusi',
                'description' => 'Pengadaan kompresor bengkel TKR dan proyektor LCD pembelajaran.',
                'photo' => $galleryFiles['aset_las'],
                'actor' => $admin,
                'lines' => [
                    ['code' => 'AST-2026-0017', 'funding' => 'HIBAH', 'location' => 'Bengkel TKR', 'qty' => 2, 'price' => 5400000, 'sn_prefix' => 'KB26'],
                    ['code' => 'AST-2026-0016', 'funding' => 'BOSP', 'location' => 'XI TKR 1', 'qty' => 3, 'price' => 6150000, 'sn_prefix' => 'EP26'],
                ],
            ],
        ];

        $generatedUnits = [];
        foreach ($procurementsPlan as $pData) {
            $totalPrice = 0;
            foreach ($pData['lines'] as $l) {
                $totalPrice += $l['qty'] * $l['price'];
            }

            $procurement = Procurement::create([
                'number' => $pData['number'],
                'date' => $pData['date'],
                'supplier_id' => $supMap[$pData['supplier']],
                'invoice_number' => $pData['invoice_number'],
                'funding_source_id' => null,
                'total_price' => $totalPrice,
                'description' => $pData['description'],
                'invoice_photos' => [$pData['photo']['rel']],
                'created_by' => $pData['actor']->id,
                'created_at' => $pData['date'] . ' 09:30:00',
                'updated_at' => $pData['date'] . ' 09:30:00',
            ]);

            MediaGallery::create([
                'title' => "Nota Pengadaan {$pData['invoice_number']}",
                'category' => 'pengadaan',
                'file_path' => $pData['photo']['rel'],
                'folder_path' => "gallery/2026/pengadaan/" . Str::slug($pData['supplier']),
                'file_size' => $pData['photo']['size'],
                'mime_type' => 'image/jpeg',
                'taken_at' => $pData['date'] . ' 09:35:00',
                'captured_by' => $pData['actor']->id,
                'mediable_type' => Procurement::class,
                'mediable_id' => $procurement->id,
                'funding_source_id' => $fsMap[$pData['lines'][0]['funding']],
                'notes' => $pData['description'],
            ]);

            foreach ($pData['lines'] as $line) {
                $item = $itemMap[$line['code']];
                $fsId = $fsMap[$line['funding']];
                $locId = $locMap[$line['location']];

                $pi = ProcurementItem::create([
                    'procurement_id' => $procurement->id,
                    'item_id' => $item->id,
                    'funding_source_id' => $fsId,
                    'initial_location_id' => $locId,
                    'quantity' => $line['qty'],
                    'unit_price' => $line['price'],
                    'subtotal' => $line['qty'] * $line['price'],
                ]);

                if ($item->isAsset()) {
                    $year = (int) substr($pData['date'], 0, 4);
                    for ($i = 1; $i <= $line['qty']; $i++) {
                        $unitCode = AssetUnit::generateAssetCode($item, $year);
                        $sn = isset($line['sn_prefix'])
                            ? $line['sn_prefix'] . '-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT)
                            : null;

                        $unit = AssetUnit::create([
                            'item_id' => $item->id,
                            'procurement_item_id' => $pi->id,
                            'asset_code' => $unitCode,
                            'serial_number' => $sn,
                            'purchase_year' => $year,
                            'funding_source_id' => $fsId,
                            'unit_price' => $line['price'],
                            'location_id' => $locId,
                            'condition' => 'B',
                            'availability_status' => 'tersedia',
                            'is_initial_balance' => false,
                            'is_disposal_proposed' => false,
                            'created_by' => $pData['actor']->id,
                        ]);

                        $generatedUnits[$line['code']][] = $unit;
                    }
                }
            }
        }

        // 7. Saldo Awal Aset Lama (2021–2024) + Variasi Kondisi (B, KB, RB, HILANG)
        $legacyRows = [
            ['code' => 'AST-2026-0016', 'year' => 2022, 'funding' => 'BOSDA', 'location' => 'Bengkel TKR', 'price' => 5400000, 'condition' => 'RB', 'disposal' => true, 'sn' => 'EP22-001', 'notes' => 'Mainboard terbakar, lampu proyektor mati'],
            ['code' => 'AST-2026-0016', 'year' => 2023, 'funding' => 'BOSP', 'location' => 'Lab TAV', 'price' => 5650000, 'condition' => 'KB', 'disposal' => false, 'sn' => 'EP23-004', 'notes' => 'Kecerahan lampu mulai redup, perlu servis'],
            ['code' => 'AST-2026-0005', 'year' => 2021, 'funding' => 'BOSP', 'location' => 'Bengkel TKP', 'price' => 750000, 'condition' => 'RB', 'disposal' => true, 'sn' => 'MK21-012', 'notes' => 'Motor dinamo korslet & chuck rusak'],
            ['code' => 'AST-2026-0014', 'year' => 2022, 'funding' => 'BOSP', 'location' => 'Bengkel Listrik', 'price' => 495000, 'condition' => 'KB', 'disposal' => false, 'sn' => 'SW22-007', 'notes' => 'Kabel probe longgar, pembacaan stabil'],
            ['code' => 'AST-2026-0014', 'year' => 2022, 'funding' => 'BOSP', 'location' => 'RPS Elektronika', 'price' => 495000, 'condition' => 'HILANG', 'disposal' => false, 'sn' => 'SW22-009', 'notes' => 'Tidak ditemukan saat audit semester lalu'],
            ['code' => 'AST-2026-0018', 'year' => 2021, 'funding' => 'HIBAH', 'location' => 'Ruang Tata Usaha', 'price' => 2850000, 'condition' => 'B', 'disposal' => false, 'sn' => 'LN21-002', 'notes' => 'Saldo awal arsip administrasi'],
            ['code' => 'AST-2026-0006', 'year' => 2023, 'funding' => 'BOSDA', 'location' => 'XI TKR 1', 'price' => 520000, 'condition' => 'B', 'disposal' => false, 'sn' => null, 'notes' => 'Saldo awal mobiler kelas'],
            ['code' => 'AST-2026-0006', 'year' => 2023, 'funding' => 'BOSDA', 'location' => 'XI TKR 1', 'price' => 520000, 'condition' => 'KB', 'disposal' => false, 'sn' => null, 'notes' => 'Kaki meja sedikit goyang, perlu pengelasan ulang'],
        ];

        $legacyUnits = [];
        foreach ($legacyRows as $leg) {
            $item = $itemMap[$leg['code']];
            $u = AssetUnit::create([
                'item_id' => $item->id,
                'procurement_item_id' => null,
                'asset_code' => AssetUnit::generateAssetCode($item, $leg['year']),
                'serial_number' => $leg['sn'],
                'purchase_year' => $leg['year'],
                'funding_source_id' => $fsMap[$leg['funding']],
                'unit_price' => $leg['price'],
                'location_id' => $locMap[$leg['location']],
                'condition' => $leg['condition'],
                'availability_status' => 'tersedia',
                'is_initial_balance' => true,
                'is_disposal_proposed' => $leg['disposal'],
                'notes' => $leg['notes'],
                'created_by' => $admin->id,
            ]);
            $legacyUnits[] = $u;

            if ($leg['condition'] !== 'B') {
                AssetConditionLog::create([
                    'asset_unit_id' => $u->id,
                    'previous_condition' => 'B',
                    'new_condition' => $leg['condition'],
                    'recorded_date' => '2026-11-28',
                    'notes' => $leg['notes'],
                    'photo_path' => $leg['condition'] === 'RB' ? $galleryFiles['rusak_berat']['rel'] : null,
                    'created_by' => $operator1->id,
                ]);
            }
        }

        // Tambah entri galeri dokumentasi aset, saldo awal, dan kondisi rusak
        MediaGallery::create([
            'title' => 'Dokumentasi Unit PC Lenovo ThinkCentre M70t',
            'category' => 'aset',
            'file_path' => $galleryFiles['aset_pc']['rel'],
            'folder_path' => 'gallery/2026/aset/lab-tjkt/komputer-pc-praktikum',
            'file_size' => $galleryFiles['aset_pc']['size'],
            'mime_type' => 'image/jpeg',
            'taken_at' => '2026-06-20 11:15:00',
            'captured_by' => $admin->id,
            'mediable_type' => AssetUnit::class,
            'mediable_id' => $generatedUnits['AST-2026-0004'][0]->id,
            'item_id' => $itemMap['AST-2026-0004']->id,
            'funding_source_id' => $fsMap['DAK'],
            'location_id' => $locMap['Lab TJKT'],
            'notes' => 'Pengecekan fisik 10 unit PC baru di Lab TJKT.',
        ]);

        MediaGallery::create([
            'title' => 'Saldo Awal Aset Lama (2021 - 2024)',
            'category' => 'saldo_awal',
            'file_path' => $galleryFiles['saldo_awal']['rel'],
            'folder_path' => 'gallery/2026/saldo_awal/gudang-utama/aset-lama',
            'file_size' => $galleryFiles['saldo_awal']['size'],
            'mime_type' => 'image/jpeg',
            'taken_at' => '2026-07-05 14:20:00',
            'captured_by' => $operator1->id,
            'mediable_type' => AssetUnit::class,
            'mediable_id' => $legacyUnits[5]->id,
            'item_id' => $itemMap['AST-2026-0018']->id,
            'funding_source_id' => $fsMap['HIBAH'],
            'location_id' => $locMap['Ruang Tata Usaha'],
            'notes' => 'Validasi fisik inventaris lama yang masih aktif digunakan.',
        ]);

        MediaGallery::create([
            'title' => 'Bukti Kerusakan Berat Proyektor Epson EB-X51',
            'category' => 'kondisi_rusak',
            'file_path' => $galleryFiles['rusak_berat']['rel'],
            'folder_path' => 'gallery/2026/kondisi_rusak/bengkel-tkr/proyektor-lcd',
            'file_size' => $galleryFiles['rusak_berat']['size'],
            'mime_type' => 'image/jpeg',
            'taken_at' => '2026-11-28 10:12:00',
            'captured_by' => $operator1->id,
            'mediable_type' => AssetUnit::class,
            'mediable_id' => $legacyUnits[0]->id,
            'item_id' => $itemMap['AST-2026-0016']->id,
            'funding_source_id' => $fsMap['BOSDA'],
            'location_id' => $locMap['Bengkel TKR'],
            'notes' => 'Diajukan dalam daftar usulan penghapusan aset semester ganjil.',
        ]);

        // 8. Transaksi Pengeluaran ATK & Bahan Praktik (16 transaksi lintas bulan 2026)
        $exitsPlan = [
            ['date' => '2026-07-16', 'code' => 'AST-2026-0001', 'loc' => 'X DPIB 1', 'qty' => 4, 'pic' => 'Rina Kartika, S.Pd.', 'desc' => 'Kebutuhan spidol awal semester'],
            ['date' => '2026-07-20', 'code' => 'AST-2026-0001', 'loc' => 'XI TKR 1', 'qty' => 5, 'pic' => 'Dewi Sartika, S.Pd.', 'desc' => 'Spidol kelas praktik teori'],
            ['date' => '2026-07-28', 'code' => 'AST-2026-0002', 'loc' => 'Ruang Tata Usaha', 'qty' => 8, 'pic' => 'Siti Aminah, S.AP.', 'desc' => 'Cetak surat dinas & jadwal mengajar'],
            ['date' => '2026-08-05', 'code' => 'AST-2026-0001', 'loc' => 'X DPIB 1', 'qty' => 4, 'pic' => 'Rina Kartika, S.Pd.', 'desc' => 'Pengambilan spidol lanjutan'],
            ['date' => '2026-08-14', 'code' => 'AST-2026-0003', 'loc' => 'Bengkel Listrik', 'qty' => 3, 'pic' => 'Suharto, S.Pd., M.Pd.', 'desc' => 'Praktikum instalasi penerangan kelas XI'],
            ['date' => '2026-08-19', 'code' => 'AST-2026-0001', 'loc' => 'XI TKR 1', 'qty' => 4, 'pic' => 'Dewi Sartika, S.Pd.', 'desc' => 'Spidol papan tulis kelas XI TKR 1'],
            ['date' => '2026-08-26', 'code' => 'AST-2026-0009', 'loc' => 'Bengkel Teknik Elektronika Industri (TEI)', 'qty' => 3, 'pic' => 'Hendrawan Putra, S.T.', 'desc' => 'Praktik penyolderan rangkaian sensor'],
            ['date' => '2026-09-02', 'code' => 'AST-2026-0001', 'loc' => 'X DPIB 1', 'qty' => 4, 'pic' => 'Rina Kartika, S.Pd.', 'desc' => 'Stok spidol bulanan kelas'],
            ['date' => '2026-09-10', 'code' => 'AST-2026-0010', 'loc' => 'Bengkel Las', 'qty' => 4, 'pic' => 'Ardiansyah, S.Pd.', 'desc' => 'Praktik sambungan pelat baja 3G'],
            ['date' => '2026-09-22', 'code' => 'AST-2026-0002', 'loc' => 'Ruang Tata Usaha', 'qty' => 10, 'pic' => 'Siti Aminah, S.AP.', 'desc' => 'Penggandaan soal UTS ganjil'],
            ['date' => '2026-10-08', 'code' => 'AST-2026-0007', 'loc' => 'XII TEI 1', 'qty' => 3, 'pic' => 'Nurhayati, S.Pd.', 'desc' => 'Refill spidol papan tulis kelas'],
            ['date' => '2026-10-18', 'code' => 'AST-2026-0003', 'loc' => 'Bengkel Listrik', 'qty' => 2, 'pic' => 'Suharto, S.Pd., M.Pd.', 'desc' => 'Latihan rangkaian sakelar tukar'],
            ['date' => '2026-11-04', 'code' => 'AST-2026-0001', 'loc' => 'XI TKR 1', 'qty' => 5, 'pic' => 'Dewi Sartika, S.Pd.', 'desc' => 'Pengambilan spidol menjelang UAS'],
            ['date' => '2026-11-16', 'code' => 'AST-2026-0009', 'loc' => 'RPS Elektronika', 'qty' => 2, 'pic' => 'Wahyudin, S.Pd.', 'desc' => 'Proyek akhir elektronika dasar'],
            ['date' => '2026-11-27', 'code' => 'AST-2026-0002', 'loc' => 'Ruang Tata Usaha', 'qty' => 12, 'pic' => 'Siti Aminah, S.AP.', 'desc' => 'Penggandaan lembar penilaian UAS'],
            ['date' => '2026-12-08', 'code' => 'AST-2026-0008', 'loc' => 'X DPIB 1', 'qty' => 2, 'pic' => 'Rina Kartika, S.Pd.', 'desc' => 'Penggantian penghapus papan tulis'],
        ];

        foreach ($exitsPlan as $idx => $ex) {
            $locName = $ex['loc'];
            ItemExit::create([
                'date' => $ex['date'],
                'item_id' => $itemMap[$ex['code']]->id,
                'location_id' => $locMap[$locName],
                'quantity' => $ex['qty'],
                'destination' => $locName,
                'semester' => 'Ganjil 2026/2027',
                'pic' => $ex['pic'],
                'description' => $ex['desc'],
                'created_by' => $idx % 2 === 0 ? $operator1->id : $operator2->id,
            ]);
        }

        // 9. Mutasi Aset Antar Ruangan (BAST)
        $mutationsPlan = [
            [
                'unit' => $generatedUnits['AST-2026-0004'][9],
                'from' => 'Lab TJKT',
                'to' => 'Lab Arsitek DPIB',
                'date' => '2026-08-25',
                'pic' => 'Hj. Nurlaila, S.Pd.',
                'reason' => 'Dukungan komputer CAD pemodelan bangunan kelas XI',
                'bast' => 'BAST-202608-0001',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0005'][4],
                'from' => 'Bengkel Listrik',
                'to' => 'Bengkel TKP',
                'date' => '2026-09-14',
                'pic' => 'Ir. Rahmat Hidayat, M.T.',
                'reason' => 'Penambahan unit bor tangan praktik konstruksi kayu',
                'bast' => 'BAST-202609-0001',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0014'][8],
                'from' => 'Bengkel Teknik Elektronika Industri (TEI)',
                'to' => 'Lab TAV',
                'date' => '2026-10-12',
                'pic' => 'Syamsul Bahri, S.Pd.',
                'reason' => 'Pemerataan alat ukur tegangan di Laboratorium TAV',
                'bast' => 'BAST-202610-0001',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0016'][2],
                'from' => 'XI TKR 1',
                'to' => 'XII TEI 1',
                'date' => '2026-11-20',
                'pic' => 'Nurhayati, S.Pd.',
                'reason' => 'Relokasi proyektor untuk presentasi uji kompetensi kejuruan',
                'bast' => 'BAST-202611-0001',
            ],
        ];

        foreach ($mutationsPlan as $mp) {
            AssetMutation::create([
                'asset_unit_id' => $mp['unit']->id,
                'from_location_id' => $locMap[$mp['from']],
                'to_location_id' => $locMap[$mp['to']],
                'mutation_date' => $mp['date'],
                'pic_name' => $mp['pic'],
                'reason' => $mp['reason'],
                'bast_number' => $mp['bast'],
                'created_by' => $admin->id,
            ]);
            $mp['unit']->update(['location_id' => $locMap[$mp['to']]]);
        }

        // 10. Peminjaman Alat (3 aktif termasuk 1 terlambat + 2 sudah dikembalikan)
        $loansPlan = [
            [
                'unit' => $generatedUnits['AST-2026-0013'][0],
                'number' => 'PJM-202612-0001',
                'borrower' => 'Bagus Saputra',
                'unit_name' => 'XII TEI 1',
                'purpose' => 'Kalibrasi gelombang PWM proyek tugas akhir',
                'loan_date' => now()->subDays(5)->toDateString(),
                'due_date' => now()->subDays(2)->toDateString(), // Terlambat 2 hari
                'status' => 'dipinjam',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0005'][0],
                'number' => 'PJM-202612-0002',
                'borrower' => 'Dedi Kurniawan',
                'unit_name' => 'XI TKR 1',
                'purpose' => 'Pemasangan braket panel praktik kelistrikan',
                'loan_date' => now()->subDays(1)->toDateString(),
                'due_date' => now()->addDays(2)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0011'][0],
                'number' => 'PJM-202612-0003',
                'borrower' => 'Rina Kartika, S.Pd.',
                'unit_name' => 'Guru DPIB',
                'purpose' => 'Presentasi gambar AutoCAD pada rapat jurusan',
                'loan_date' => now()->toDateString(),
                'due_date' => now()->addDays(3)->toDateString(),
                'status' => 'dipinjam',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0014'][0],
                'number' => 'PJM-202611-0001',
                'borrower' => 'Fajar Nugroho',
                'unit_name' => 'XII TEI 2',
                'purpose' => 'Pengukuran resistansi resistor rangkaian PCB',
                'loan_date' => '2026-11-12',
                'due_date' => '2026-11-14',
                'status' => 'dikembalikan',
                'returned_at' => '2026-11-14 14:25:00',
                'condition_after' => 'B',
            ],
            [
                'unit' => $generatedUnits['AST-2026-0015'][0],
                'number' => 'PJM-202611-0002',
                'borrower' => 'Ilham Pratama',
                'unit_name' => 'XI Las 1',
                'purpose' => 'Latihan pengelasan rangka meja bengkel',
                'loan_date' => '2026-11-18',
                'due_date' => '2026-11-20',
                'status' => 'dikembalikan',
                'returned_at' => '2026-11-20 15:10:00',
                'condition_after' => 'B',
            ],
        ];

        foreach ($loansPlan as $lp) {
            AssetLoan::create([
                'asset_unit_id' => $lp['unit']->id,
                'loan_number' => $lp['number'],
                'borrower_name' => $lp['borrower'],
                'borrower_unit' => $lp['unit_name'],
                'purpose' => $lp['purpose'],
                'loan_date' => $lp['loan_date'],
                'due_date' => $lp['due_date'],
                'returned_at' => $lp['returned_at'] ?? null,
                'condition_before' => 'B',
                'condition_after' => $lp['condition_after'] ?? null,
                'status' => $lp['status'],
                'created_by' => $operator1->id,
                'returned_by' => $lp['status'] === 'dikembalikan' ? $operator2->id : null,
            ]);

            if ($lp['status'] === 'dipinjam') {
                $lp['unit']->update(['availability_status' => 'dipinjam']);
            }
        }

        // 11. Stock Opname (1 Final di Lab TJKT, 1 Draft di Bengkel TEI)
        $tjktUnits = AssetUnit::where('location_id', $locMap['Lab TJKT'])->get();
        $soFinal = StockOpname::create([
            'opname_number' => 'SO-202612-0001',
            'location_id' => $locMap['Lab TJKT'],
            'semester' => 'Ganjil 2026/2027',
            'opname_date' => '2026-12-05',
            'status' => 'finalized',
            'notes' => 'Pemeriksaan fisik akhir semester ganjil Laboratorium TJKT.',
            'created_by' => $operator1->id,
            'finalized_by' => $admin->id,
            'finalized_at' => '2026-12-05 15:40:00',
        ]);
        foreach ($tjktUnits as $u) {
            StockOpnameItem::create([
                'stock_opname_id' => $soFinal->id,
                'asset_unit_id' => $u->id,
                'expected_condition' => $u->condition,
                'found_status' => 'ada',
                'actual_condition' => $u->condition,
                'notes' => 'Terverifikasi lengkap sesuai nomor register',
            ]);
        }

        $teiUnits = AssetUnit::where('location_id', $locMap['Bengkel Teknik Elektronika Industri (TEI)'])->get();
        $soDraft = StockOpname::create([
            'opname_number' => 'SO-202612-0002',
            'location_id' => $locMap['Bengkel Teknik Elektronika Industri (TEI)'],
            'semester' => 'Ganjil 2026/2027',
            'opname_date' => '2026-12-16',
            'status' => 'draft',
            'notes' => 'Draft audit fisik sedang berjalan oleh tim sarpras.',
            'created_by' => $operator2->id,
        ]);
        foreach ($teiUnits as $u) {
            StockOpnameItem::create([
                'stock_opname_id' => $soDraft->id,
                'asset_unit_id' => $u->id,
                'expected_condition' => $u->condition,
                'found_status' => 'ada',
                'actual_condition' => $u->condition,
                'notes' => null,
            ]);
        }

        // 12. Audit Trail / Activity Logs
        $logs = [
            [$admin, 'auth.login', 'Masuk ke sistem sebagai admin', 180],
            [$operator1, 'procurement.create', 'Mencatat pengadaan PRQ-20261110-0001 (Kompresor & Proyektor LCD)', 160],
            [$admin, 'asset_mutation.create', 'Membuat BAST-202611-0001 pemindahan Proyektor LCD ke XII TEI 1', 140],
            [$operator1, 'stock_opname.finalize', 'Menyelesaikan Stock Opname SO-202612-0001 (Lab TJKT)', 115],
            [$operator2, 'item_exit.create', 'Mengeluarkan 12 Rim Kertas HVS A4 ke Ruang Tata Usaha', 95],
            [$operator1, 'asset_loan.create', 'Mencatat peminjaman Oscilloscope Digital oleh Bagus Saputra (XII TEI 1)', 70],
            [$operator2, 'asset_loan.return', 'Menerima pengembalian Mesin Las Inverter dari Ilham Pratama', 52],
            [$operator1, 'asset_condition.update', 'Memperbarui kondisi Proyektor LCD lama menjadi Rusak Berat (RB)', 34],
            [$admin, 'school_setting.update', 'Memperbarui Kop Surat resmi & pejabat penanda tangan KIR F4', 20],
            [$operator2, 'item_exit.create', 'Mengeluarkan 2 Pcs Penghapus Papan Tulis ke X DPIB 1', 12],
        ];
        foreach ($logs as [$user, $action, $desc, $minutesAgo]) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => $action,
                'subject_type' => null,
                'subject_id' => null,
                'description' => $desc,
                'properties' => ['ip' => '192.168.10.' . random_int(11, 48)],
                'created_at' => now()->subMinutes($minutesAgo),
            ]);
        }

        $this->command?->info('RealisticDemoSeeder SMKN 3 Palu selesai: ' . AssetUnit::count() . ' unit aset, ' . Procurement::count() . ' pengadaan, ' . ItemExit::count() . ' pengeluaran, ' . MediaGallery::count() . ' foto galeri.');
    }

    private function generateLetterhead(string $fullPath): void
    {
        File::ensureDirectoryExists(dirname($fullPath));
        $w = 1400;
        $h = 220;
        $im = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($im, 255, 255, 255);
        $navy = imagecolorallocate($im, 11, 17, 32);
        $blue = imagecolorallocate($im, 2, 132, 199);
        $amber = imagecolorallocate($im, 229, 169, 59);
        $slate = imagecolorallocate($im, 71, 85, 105);

        imagefilledrectangle($im, 0, 0, $w, $h, $white);
        // Crest emblem box on left
        imagefilledrectangle($im, 55, 42, 165, 152, $navy);
        imagerectangle($im, 62, 49, 158, 145, $amber);
        imagestring($im, 5, 76, 75, 'SMKN 3', $white);
        imagestring($im, 4, 88, 104, 'PALU', $amber);

        // Header text lines
        imagestring($im, 5, 440, 32, 'PEMERINTAH PROVINSI SULAWESI TENGAH', $navy);
        imagestring($im, 5, 490, 62, 'DINAS PENDIDIKAN', $navy);
        imagestring($im, 5, 432, 96, 'SMK NEGERI 3 PALU  -  BIDANG SARANA PRASARANA', $blue);
        imagestring($im, 3, 405, 130, 'Jl. Tanjung Santigi No. 19 Palu Selatan | Kode Pos 94112 | Kota Palu', $slate);
        imagestring($im, 2, 488, 152, 'Portal Intranet ASETRA | smkn3palu.sch.id', $slate);

        // Double official divider rules
        imagefilledrectangle($im, 45, 184, $w - 45, 190, $navy);
        imagefilledrectangle($im, 45, 194, $w - 45, 197, $amber);

        imagepng($im, $fullPath);
        imagedestroy($im);
    }

    /**
     * Buat kartu gambar dokumentasi realistis lokal tanpa akses internet.
     *
     * @return array{rel: string, size: int}
     */
    private function generateDocCard(
        string $relativeFromRoot,
        string $badge,
        string $headline,
        array $lines,
        array $bgRgb,
        array $accentRgb
    ): array {
        $fullPath = base_path($relativeFromRoot);
        File::ensureDirectoryExists(dirname($fullPath));

        $w = 960;
        $h = 600;
        $im = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($im, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $panel = imagecolorallocate($im, min(255, $bgRgb[0] + 16), min(255, $bgRgb[1] + 18), min(255, $bgRgb[2] + 24));
        $accent = imagecolorallocate($im, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $white = imagecolorallocate($im, 248, 250, 252);
        $muted = imagecolorallocate($im, 203, 213, 225);
        $darkBar = imagecolorallocate($im, 7, 11, 22);

        imagefilledrectangle($im, 0, 0, $w, $h, $bg);
        // Subtle architectural grid
        $grid = imagecolorallocate($im, min(255, $bgRgb[0] + 28), min(255, $bgRgb[1] + 32), min(255, $bgRgb[2] + 40));
        for ($x = 0; $x < $w; $x += 48) {
            imageline($im, $x, 0, $x, $h, $grid);
        }
        for ($y = 0; $y < $h; $y += 48) {
            imageline($im, 0, $y, $w, $y, $grid);
        }

        // Inner card frame
        imagefilledrectangle($im, 56, 56, $w - 56, $h - 108, $panel);
        imagerectangle($im, 56, 56, $w - 56, $h - 108, $accent);
        imagefilledrectangle($im, 56, 56, $w - 56, 68, $accent);

        // Simulated document / equipment visual accent
        imagestring($im, 5, 96, 108, $badge, $accent);
        imagestring($im, 5, 96, 156, $headline, $white);
        imagefilledrectangle($im, 96, 192, 340, 195, $accent);

        $y = 236;
        foreach ($lines as $line) {
            imagestring($im, 4, 96, $y, $line, $muted);
            $y += 38;
        }

        // Stamp seal motif
        imageellipse($im, $w - 170, 340, 150, 150, $accent);
        imageellipse($im, $w - 170, 340, 134, 134, $accent);
        imagestring($im, 3, $w - 208, 326, 'TERVERIFIKASI', $accent);
        imagestring($im, 2, $w - 206, 346, 'SMKN 3 PALU', $white);

        // Bottom watermark strip matching camera-capture aesthetic
        imagefilledrectangle($im, 0, $h - 54, $w, $h, $darkBar);
        imagestring($im, 4, 28, $h - 36, 'ASETRA v2.2 | SMK Negeri 3 Palu | Arsip Intranet Sarpras', $white);

        imagejpeg($im, $fullPath, 88);
        imagedestroy($im);

        $publicRel = str_starts_with($relativeFromRoot, 'storage/app/public/')
            ? 'storage/' . substr($relativeFromRoot, strlen('storage/app/public/'))
            : $relativeFromRoot;

        return [
            'rel' => $publicRel,
            'size' => filesize($fullPath) ?: 0,
        ];
    }
}
