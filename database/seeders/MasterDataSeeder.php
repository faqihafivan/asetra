<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Item;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Pengaturan Sekolah Default (SMKN 3 Palu)
        SchoolSetting::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'SMK Negeri 3 Palu',
                'city' => 'Palu',
                'principal_name' => 'H. Hamka, S.Pd',
                'principal_nip' => '19690427 199412 1 003',
                'asset_officer_name' => "Ahmad Syafi'i, S.Pd.I",
                'asset_officer_nip' => '19940203 201908 1 001',
                'active_semester' => 'Ganjil 2026/2027',
            ]
        );

        // 2. Sumber Dana SMKN 3 Palu
        $fundingSources = [
            ['name' => 'BOSP', 'description' => 'Bantuan Operasional Satuan Pendidikan (Pusat)'],
            ['name' => 'BOSDA', 'description' => 'Bantuan Operasional Sekolah Daerah'],
            ['name' => 'DAK', 'description' => 'Dana Alokasi Khusus Fisik / Peralatan'],
            ['name' => 'HIBAH', 'description' => 'Bantuan Hibah Pemerintah / Dunia Usaha & Industri'],
            ['name' => 'Lain-Lain', 'description' => 'Sumber anggaran sah lainnya'],
        ];
        foreach ($fundingSources as $fs) {
            FundingSource::updateOrCreate(['name' => $fs['name']], $fs);
        }

        // 3. Ruangan, Lab, Bengkel & Kelas SMKN 3 Palu
        $locations = [
            ['name' => 'Gudang Utama', 'room_type' => 'gudang', 'pic_name' => "Ahmad Syafi'i, S.Pd.I", 'pic_nip' => '19940203 201908 1 001', 'description' => 'Gudang penyimpanan pusat aset dan persediaan sekolah'],
            ['name' => 'Bengkel TKP', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel TKP', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Konstruksi dan Perumahan'],
            ['name' => 'Lab Arsitek DPIB', 'room_type' => 'lab', 'pic_name' => 'Kepala Lab Arsitek DPIB', 'pic_nip' => '-', 'description' => 'Laboratorium Desain Pemodelan dan Informasi Bangunan'],
            ['name' => 'Lab Manual DPIB', 'room_type' => 'lab', 'pic_name' => 'Kepala Lab Manual DPIB', 'pic_nip' => '-', 'description' => 'Laboratorium Gambar Manual DPIB'],
            ['name' => 'Lab GEO', 'room_type' => 'lab', 'pic_name' => 'Kepala Lab Geomatika', 'pic_nip' => '-', 'description' => 'Laboratorium Teknik Geomatika'],
            ['name' => 'Lab TAV', 'room_type' => 'lab', 'pic_name' => 'Kepala Lab TAV', 'pic_nip' => '-', 'description' => 'Laboratorium Teknik Audio Video'],
            ['name' => 'Lab TJKT', 'room_type' => 'lab', 'pic_name' => 'Kepala Lab TJKT', 'pic_nip' => '-', 'description' => 'Laboratorium Teknik Jaringan Komputer dan Telekomunikasi'],
            ['name' => 'Bengkel TKR', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel TKR', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Kendaraan Ringan'],
            ['name' => 'Bengkel TBSM', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel TBSM', 'pic_nip' => '-', 'description' => 'Bengkel Teknik dan Bisnis Sepeda Motor'],
            ['name' => 'Bengkel Mesin', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel Mesin', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Pemesinan'],
            ['name' => 'Bengkel Las', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel Las', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Pengelasan'],
            ['name' => 'Bengkel Listrik', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel Listrik', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Instalasi Tenaga Listrik'],
            ['name' => 'RPS Elektronika', 'room_type' => 'bengkel', 'pic_name' => 'Kepala RPS Elektronika', 'pic_nip' => '-', 'description' => 'Ruang Praktik Siswa Elektronika'],
            ['name' => 'Bengkel Teknik Elektronika Industri (TEI)', 'room_type' => 'bengkel', 'pic_name' => 'Kepala Bengkel TEI', 'pic_nip' => '-', 'description' => 'Bengkel Teknik Elektronika Industri'],
            ['name' => 'X DPIB 1', 'room_type' => 'kelas', 'pic_name' => 'Wali Kelas X DPIB 1', 'pic_nip' => '-', 'description' => 'Ruang Kelas X DPIB 1'],
            ['name' => 'XI TKR 1', 'room_type' => 'kelas', 'pic_name' => 'Wali Kelas XI TKR 1', 'pic_nip' => '-', 'description' => 'Ruang Kelas XI TKR 1'],
        ];
        foreach ($locations as $loc) {
            Location::updateOrCreate(['name' => $loc['name']], $loc);
        }

        // 4. Kategori Barang
        $categories = [
            ['name' => 'ATK', 'description' => 'Alat Tulis Kantor habis pakai (spidol, tinta, kertas, penghapus)'],
            ['name' => 'Bahan Praktik Bengkel & Lab', 'description' => 'Bahan habis pakai praktikum kejuruan (kabel, timah, elektroda, oli)'],
            ['name' => 'Peralatan Elektronik & Komputer', 'description' => 'Komputer, laptop, proyektor, oscilloscope, PLC, printer'],
            ['name' => 'Peralatan Mesin & Bengkel', 'description' => 'Mesin las, kompresor, bor listrik, perkakas bengkel'],
            ['name' => 'Mobiler & Furnitur', 'description' => 'Meja siswa, kursi siswa, lemari alat, papan tulis'],
        ];
        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        // 5. Supplier Contoh
        $suppliers = [
            [
                'name' => 'CV. Mitra Mandiri Palu',
                'contact_name' => 'Budi Santoso',
                'phone' => '0451-421000',
                'email' => 'mitra.palu@example.com',
                'address' => 'Jl. Tg. Santigi No. 12, Palu',
            ],
            [
                'name' => 'PT. Sulteng Teknik Solusi',
                'contact_name' => 'Hendra Wijaya',
                'phone' => '081245678900',
                'email' => 'sulteng.teknik@example.com',
                'address' => 'Jl. Tadulako No. 45, Palu',
            ],
            [
                'name' => 'UD. Karya Kayu Sulawesi',
                'contact_name' => 'Ibu Maria',
                'phone' => '082198765432',
                'email' => 'karyakayu@example.com',
                'address' => 'Jl. Trans Sulawesi Km 8, Palu',
            ],
        ];
        foreach ($suppliers as $sup) {
            Supplier::updateOrCreate(['name' => $sup['name']], $sup);
        }

        // 6. Katalog Barang Contoh (Mencakup 3 Tipe: ATK, Bahan Praktik, Aset Utama & Mobiler)
        $catAtk = Category::where('name', 'ATK')->first()->id;
        $catBahan = Category::where('name', 'Bahan Praktik Bengkel & Lab')->first()->id;
        $catElek = Category::where('name', 'Peralatan Elektronik & Komputer')->first()->id;
        $catMesin = Category::where('name', 'Peralatan Mesin & Bengkel')->first()->id;
        $catMobiler = Category::where('name', 'Mobiler & Furnitur')->first()->id;
        $gudang = Location::where('name', 'Gudang Utama')->first()->id;

        $items = [
            [
                'code' => 'AST-2026-0001',
                'name' => 'Spidol Papan Tulis Hitam',
                'item_type' => 'atk',
                'kir_group' => 'utama',
                'category_id' => $catAtk,
                'brand' => 'Snowman',
                'model_type' => 'BG-12',
                'size' => 'Standar',
                'material' => 'Plastik / Tinta',
                'specification' => 'Spidol whiteboard tinta dapat dihapus',
                'unit' => 'Pcs',
                'min_stock' => 24,
                'location_id' => $gudang,
                'stock' => 50,
                'description' => 'ATK operasional pembelajaran per kelas',
            ],
            [
                'code' => 'AST-2026-0002',
                'name' => 'Kertas HVS A4 80gr',
                'item_type' => 'atk',
                'kir_group' => 'utama',
                'category_id' => $catAtk,
                'brand' => 'PaperOne',
                'model_type' => 'A4 80gsm',
                'size' => '210 x 297 mm',
                'material' => 'Kertas',
                'specification' => 'Isi 500 lembar per rim',
                'unit' => 'Rim',
                'min_stock' => 10,
                'location_id' => $gudang,
                'stock' => 25,
                'description' => 'Kertas cetak administrasi & soal ujian',
            ],
            [
                'code' => 'AST-2026-0003',
                'name' => 'Kabel NYM 2x1.5mm',
                'item_type' => 'bahan_praktik',
                'kir_group' => 'utama',
                'category_id' => $catBahan,
                'brand' => 'Eterna',
                'model_type' => 'NYM 2x1.5',
                'size' => '50 Meter/Roll',
                'material' => 'Tembaga / PVC',
                'specification' => 'Kabel instalasi listrik untuk praktikum bengkel listrik',
                'unit' => 'Roll',
                'min_stock' => 3,
                'location_id' => $gudang,
                'stock' => 10,
                'description' => 'Bahan habis pakai praktikum instalasi listrik',
            ],
            [
                'code' => 'AST-2026-0004',
                'name' => 'Komputer PC Praktikum',
                'item_type' => 'aset',
                'kir_group' => 'utama',
                'category_id' => $catElek,
                'brand' => 'Lenovo',
                'model_type' => 'ThinkCentre M70t',
                'size' => 'Tower + Monitor 22"',
                'material' => 'Logam / Plastik',
                'specification' => 'Intel Core i5, RAM 16GB, SSD 512GB',
                'unit' => 'Unit',
                'min_stock' => 2,
                'location_id' => $gudang,
                'stock' => 0,
                'description' => 'Aset komputer laboratorium kejuruan',
            ],
            [
                'code' => 'AST-2026-0005',
                'name' => 'Bor Listrik Tangan',
                'item_type' => 'aset',
                'kir_group' => 'utama',
                'category_id' => $catMesin,
                'brand' => 'Makita',
                'model_type' => 'HP1630',
                'size' => '13 mm',
                'material' => 'Baja / Komposit',
                'specification' => 'Daya 710W, Impact Drill',
                'unit' => 'Unit',
                'min_stock' => 1,
                'location_id' => $gudang,
                'stock' => 0,
                'description' => 'Alat praktik bengkel kelistrikan & TKP',
            ],
            [
                'code' => 'AST-2026-0006',
                'name' => 'Meja Siswa Tunggal',
                'item_type' => 'aset',
                'kir_group' => 'mobiler',
                'category_id' => $catMobiler,
                'brand' => 'Lokal',
                'model_type' => 'Standar SMK',
                'size' => '70 x 50 x 75 cm',
                'material' => 'Kayu / Rangka Besi',
                'specification' => 'Meja siswa rangka besi hollow dengan papan kayu keras',
                'unit' => 'Unit',
                'min_stock' => 5,
                'location_id' => $gudang,
                'stock' => 0,
                'description' => 'Mobiler ruang kelas dan bengkel',
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
