# Product Requirements Document (PRD): ASETRA v2.1
**Asset, Inventory, KIR & Documentation Management System — Edisi Khusus SMK Negeri 3 Palu**

| Atribut Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | ASETRA — Asset & Inventory Management System |
| **Instansi Pengguna** | SMK Negeri 3 Palu |
| **Versi Dokumen** | 2.1 (Final Lengkap — 11 Bab Tanpa Ringkasan) |
| **Tanggal** | 14 Desember 2026 |
| **Lingkungan Deploy** | Server Lokal Sekolah berbasis **Proxmox VE** (Intranet/LAN SMKN 3 Palu, *Offline-First*) |
| **Tech Stack Utama** | PHP 8.3+, Laravel 13.8, Blade, Tailwind CSS, Alpine.js, Chart.js, MySQL/MariaDB, DomPDF, Maatwebsite Excel, PHP GD, ZipArchive |

---

## 1. Latar Belakang & Permasalahan Operasional

Berdasarkan hasil wawancara bersama jajaran Sarana & Prasarana (Sarpras) **SMK Negeri 3 Palu** serta analisis format **Kartu Inventaris Ruang (KIR)** yang digunakan sekolah, pengelolaan barang di lingkungan SMK memiliki karakteristik khusus karena mencakup tiga kelompok barang dengan siklus hidup berbeda (**ATK**, **Bahan Praktik**, dan **Aset/Inventaris Ber-KIR**).

Permasalahan operasional utama yang diselesaikan oleh **ASETRA v2.1**:

1. **Bukti Dokumentasi Foto Tercecer di HP Pribadi Petugas:** Foto barang baru datang, nota pembelian, dan foto kerusakan aset sering tersimpan di ponsel pribadi petugas atau tenggelam di grup WhatsApp, sehingga rawan hilang saat petugas berganti perangkat atau saat pemeriksaan SPJ (BOSP/BOSDA/DAK).
2. **Perpindahan Aset Tanpa Laporan Tertulis:** Barang aset kerap dipindahkan antar-kelas, laboratorium, atau bengkel tanpa pelaporan maupun bukti serah terima, membuat pengurus barang kesulitan melacak keberadaan fisik aset.
3. **Pemantauan Kondisi & Aset Rusak Berat Belum Terstruktur:** Belum tersedia rekap otomatis untuk membedakan aset berkondisi **Baik (B)**, **Kurang Baik (KB)**, dan **Rusak Berat (RB)** secara *real-time*, serta daftar terpisah untuk usulan penghapusan aset rusak berat ke Dinas Pendidikan.
4. **Pembuatan Lembar KIR F4 Manual:** Penyusunan lembar KIR berukuran **F4** untuk seluruh bengkel, laboratorium, dan ruang kelas masih diketik manual di Excel sehingga rentan selisih data saat ada pengadaan baru atau perpindahan barang.
5. **Peminjaman Alat & Migrasi Aset Lama:** Belum ada kontrol peminjaman alat praktik sementara dan belum tersedia mekanisme input cepat untuk ratusan data aset lama sekolah (tahun 2012–2025) yang sudah ada sebelum sistem berjalan.
6. **Akuntabilitas Multi-Petugas & Evaluasi ATK Semester:** Sekolah memiliki beberapa petugas gudang dengan hak akses setara sehingga diperlukan jejak audit pelaku transaksi, sekaligus pencatatan pengambilan ATK per kelas dalam rentang **1 semester** untuk mengetahui masa pakai/ketahanan ATK di tiap kelas.

---

## 2. Tujuan Produk & Metrik Keberhasilan (KPI)

### Tujuan Utama
1. **Pencatatan Aset Berbasis Kode Unik per Unit:** Setiap fisik unit aset (misalnya 10 unit komputer) otomatis memiliki nomor kode/register individu agar pelacakan lokasi, kondisi, sumber dana, mutasi, peminjaman, dan stiker QR bekerja akurat.
2. **Dokumentasi Kamera Langsung & Galeri Terstruktur:** Menyediakan akses kamera langsung dari browser HP petugas saat pencatatan barang masuk maupun barang rusak, lengkap dengan kompresi otomatis, *watermark* waktu/petugas, dan penyimpanan folder terstruktur di panel Admin.
3. **Otomatisasi Dokumen KIR F4 & Stiker Label QR:** Menghasilkan dokumen **KIR PDF ukuran F4** secara otomatis sesuai format baku SMKN 3 Palu (Kop Surat, pemisah `MOBILER`, kolom `B/KB/RB`, total harga, dan 3 blok tanda tangan) serta stiker label QR Code.
4. **Pelacakan Penuh Mutasi (BAST), Kondisi & Peminjaman:** Menutup celah kehilangan aset melalui pencatatan mutasi ruangan beserta cetak **Bukti Serah Terima (BAST)**, pencatatan kondisi + daftar **Usulan Penghapusan Rusak Berat**, serta modul peminjaman–pengembalian alat.
5. **Migrasi Aset Lama & Kemandirian Backup Server:** Memudahkan input saldo awal aset eksisting dan mengamankan data sekolah melalui fitur **Full Backup ZIP** (Database + Galeri Foto).

### Metrik Keberhasilan (KPI)

| Metrik | Target Keberhasilan | Cara Pengukuran |
| :--- | :--- | :--- |
| **Akurasi Identitas Unit Aset** | 100% pengadaan aset menghasilkan kode unik per fisik unit | Jumlah baris `asset_units` sama dengan total `quantity` pengadaan aset |
| **Otomatisasi KIR Ruangan** | 100% mutasi ruangan langsung memperbarui daftar KIR F4 ruangan asal & tujuan | Cetak PDF KIR F4 kedua ruangan pasca mutasi tanpa edit manual |
| **Kepatuhan Format KIR SMKN 3 Palu** | 100% kolom, Kop Surat, dan 3 tanda tangan sesuai standar file `KIR TEI FIX.xlsx` | Verifikasi visual hasil cetak PDF F4 oleh Pengurus Barang Pembantu |
| **Kelengkapan Dokumentasi Galeri** | 100% foto barang masuk terkompresi, ber-watermark, dan masuk folder sesuai struktur | Pemeriksaan direktori `storage/app/public/gallery/` dan tabel `media_galleries` |
| **Ketertelusuran Petugas (Audit)** | 100% transaksi masuk, keluar, mutasi, dan peminjaman mencatat `created_by` | Pemeriksaan tabel transaksi & `activity_logs` |
| **Kemandirian Offline/Intranet** | 0 kegagalan muat UI/QR Code saat server Proxmox diputus dari internet | Uji seluruh fitur & cetak PDF/QR dalam kondisi tanpa akses internet |

---

## 3. Arsitektur Infrastruktur (Proxmox VE) & Bahasa Pemrograman

### 3.1 Bahasa Pemrograman & Tech Stack
* **Backend (Server-Side):** **PHP 8.3+** dengan framework **Laravel 13.8** (arsitektur *MVC Monolith + Service Layer + Form Request Validation*).
* **Frontend (Client-Side):** **HTML5**, **CSS3 (Tailwind CSS)**, **JavaScript ES6+ (Alpine.js & Chart.js)**, dan **Laravel Blade**.
* **Basis Data:** **MySQL 8.0 / MariaDB 10.11** (direkomendasikan untuk akses bersamaan multi-petugas di jaringan sekolah) atau **SQLite**.
* **Pengolahan Media, QR & Dokumen:**
  * **PHP GD** (native) untuk *resize*, kompresi gambar, dan penulisan *watermark* pada foto kamera.
  * **`barryvdh/laravel-dompdf`** untuk render PDF ukuran F4 (`215mm × 330mm`).
  * **`maatwebsite/excel`** untuk ekspor laporan `.xlsx` dan import saldo awal aset lama.
  * **`simplesoftwareio/simple-qrcode`** (atau generator QR lokal) untuk render QR Code tanpa internet.
  * **PHP `ZipArchive`** untuk mengemas *Full Backup* (Database + Galeri Foto) dan unduh folder galeri.

### 3.2 Spesifikasi Deployment pada Server Proxmox VE Sekolah
* **Lingkungan Virtualisasi:** 1 VM atau LXC Container berbasis **Ubuntu Server 24.04 LTS** di dalam server **Proxmox VE** SMKN 3 Palu.
* **Spesifikasi Minimal VM/LXC:** 2 vCPU, 4 GB RAM, dan 60–100 GB kapasitas penyimpanan (*storage*) untuk menampung pertumbuhan galeri foto dokumentasi selama bertahun-tahun.
* **Web Server:** Nginx + PHP-FPM 8.3 dengan konfigurasi `client_max_body_size 32M` dan `post_max_size 32M` untuk mendukung unggahan multi-foto.
* **Kebijakan Jaringan (Intranet / Offline-First):**
  * Aplikasi hanya diakses melalui IP lokal / domain lokal sekolah pada jaringan LAN/Wi-Fi SMKN 3 Palu (tidak terekspos ke internet publik).
  * **Zero External CDN:** Seluruh CSS, JS, font, ikon, Chart.js, dan Alpine.js di-bundle secara lokal melalui **Vite** ke `public/build/`.
  * **Akses Kamera Tanpa Wajib HTTPS:** Menggunakan input HTML5 `<input type="file" accept="image/*" capture="environment">` agar kamera belakang HP petugas dapat langsung dibuka dari browser pada alamat IP lokal HTTP sekalipun.

---

## 4. Klasifikasi Barang & Aturan Bisnis Inti (Domain Invariants)

Seluruh barang diklasifikasikan ke dalam **3 Tipe Barang (`item_type`)** dengan aturan perilaku sistem yang ketat:

| Aspek Perilaku | 1. Persediaan ATK (`atk`) | 2. Bahan Praktik (`bahan_praktik`) | 3. Aset / Inventaris (`aset`) |
| :--- | :--- | :--- | :--- |
| **Contoh Barang** | Spidol, tinta, kertas HVS, penghapus papan, buku absensi | Kabel praktik, timah solder, elektroda las, oli, bahan kayu/besi praktik | Komputer, laptop, proyektor, AC, PLC, mesin las, meja/kursi (*Mobiler*) |
| **Cara Pencatatan Stok** | Agregat numerik (`items.stock`) | Agregat numerik (`items.stock`) | **Per Unit / Per Kode Unik (`asset_units`)** (beli 10 komputer = 10 nomor register individu) |
| **Perilaku Barang Keluar** | Mengurangi stok gudang (habis pakai); **dicatat per kelas & periode semester** untuk melacak masa pakai/ketahanan ATK | Mengurangi stok gudang (habis pakai); **dicatat keluar ke bengkel/lab tujuan & PIC** | **Bukan barang habis**; keluar gudang = **penempatan/mutasi ke ruangan tujuan**, tetap dihitung sebagai aset milik sekolah |
| **Masuk Dokumen KIR F4?** | Tidak | Tidak | **Ya (Otomatis sesuai lokasi unit aktif)** |
| **Cetak Stiker QR Code?** | Tidak | Tidak | **Ya (Per kode unit aset)** |
| **Status Kondisi (B/KB/RB)?** | Tidak | Tidak | **Ya (Per unit aset)** |
| **Mutasi, BAST & Peminjaman?** | Tidak | Tidak | **Ya (Wajib terlacak penuh)** |
| **Notifikasi Stok Menipis?** | Ya (`stock ≤ min_stock`) | Ya (`stock ≤ min_stock`) | Opsional (monitoring jumlah unit berkondisi Baik) |

> **Aturan Sumber Dana Per Barang:** Pilihan Sumber Dana (**BOSP**, **BOSDA**, **DAK**, **HIBAH**, **Lain-Lain**) ditetapkan di level **per barang/unit** (`procurement_items.funding_source_id` & `asset_units.funding_source_id`), bukan hanya di header nota, sehingga satu nota pengadaan dapat memuat barang dari sumber anggaran berbeda.

---

## 5. User Persona, Role Matrix (RBAC) & Audit Trail

### Strategi Multi-User & Keamanan Akses
* **Pendaftaran Mandiri (`/register`) Dinonaktifkan:** Publik tidak dapat mendaftar sendiri. Pembuatan, penonaktifan, dan reset password akun sepenuhnya dilakukan oleh **Admin**.
* **Multi-Operator dengan Hak Akses Sama:** Beberapa staf gudang/sarpras masing-masing dibekali akun `Operator` pribadi. Hak akses operasionalnya setara, namun sistem mengunci identitas pengguna aktif pada `created_by` / `uploaded_by` dan mencatat ke `activity_logs` agar selalu terlacak siapa yang memasukkan barang, memotret dokumentasi, memindahkan aset, atau mencatat peminjaman.

### Role-Based Access Control (RBAC) Matrix

| Modul / Fitur | Admin (Wakasek Sarpras / Pengurus Barang Utama) | Operator (Staf Gudang / Petugas Sarpras) | Keterangan |
| :--- | :---: | :---: | :--- |
| **Dashboard & Notifikasi Stok** | Penuh | Penuh | Statistik aset, kondisi B/KB/RB, pinjaman aktif, stok menipis |
| **Katalog Barang & Unit Aset** | Penuh (CRUD) | Penuh (CRUD) | Kelola master barang & daftar unit aset per kode |
| **Input Saldo Awal / Import Aset Lama** | Penuh | Penuh | Migrasi data KIR lama (2012–2025) tanpa lewat nota pengadaan baru |
| **Pengadaan + Kamera Langsung** | Lihat & Buat | Lihat & Buat | Multi-item, sumber dana per barang, foto langsung via kamera HP |
| **Distribusi ATK (Semester) & Bahan Praktik** | Lihat & Buat | Lihat & Buat | Catat pengambilan per kelas/bengkel & pantau ketahanan ATK |
| **Mutasi Ruangan & Cetak BAST** | Lihat, Buat, Cetak | Lihat, Buat, Cetak | Pindah lokasi unit aset + otomatis pindah KIR + PDF BAST |
| **Update Kondisi & Usulan Penghapusan RB** | Lihat & Ubah | Lihat & Ubah | Update B/KB/RB + foto bukti kerusakan untuk usulan penghapusan |
| **Peminjaman & Pengembalian Alat** | Lihat, Buat, Selesaikan | Lihat, Buat, Selesaikan | Catat pinjam, status terlambat, kondisi kembali, & struk pinjam |
| **Cetak KIR F4 (PDF) & Stiker QR (F4/80×40mm)** | Cetak / Unduh | Cetak / Unduh | Tersedia per ruangan, cetak massal, maupun per unit aset |
| **Galeri Dokumentasi Terstruktur** | Kelola Penuh (Lihat, Filter, Unduh ZIP) | Lihat & Unggah saat Transaksi | Tersusun otomatis per Tahun / Aktivitas / Sumber Dana / Barang |
| **Laporan Multi-Filter (PDF & Excel)** | Lihat & Ekspor | Lihat & Ekspor | Filter Sumber Dana, Ruangan, Tahun, Kondisi, Tipe, Semester |
| **Data Master (Ruangan, Sumber Dana, Kategori, Supplier)** | Penuh (CRUD) | Ditolak (403) | Admin dapat menambah ruangan/kelas/bengkel baru kapan saja |
| **Pengaturan Sekolah (Kop Surat, Kepsek, Pengurus Barang)** | Penuh (Edit) | Ditolak (403) | Mengatur Kop Surat & penanda tangan baku pada cetakan KIR |
| **Manajemen Akun Pengguna & Log Aktivitas** | Penuh (CRUD & Lihat Log) | Ditolak (403) | Tambah/nonaktifkan petugas & pantau jejak audit sistem |
| **Backup Lengkap (Database + Galeri ZIP)** | Lihat & Unduh | Ditolak (403) | Unduh arsip `.zip` berisi dump DB + folder foto dokumentasi |

---

## 6. Functional Requirements per Modul

### 6.1 Modul Autentikasi, Manajemen Pengguna & Audit Log (`UserController`, `ActivityLogController`)
* **FR-USR-01:** Rute registrasi publik `/register` dimatikan. Login menggunakan email/username dan password yang dibuat oleh Admin; akun dengan `is_active = false` ditolak login.
* **FR-USR-02 (CRUD Pengguna — Khusus Admin):** Admin dapat menambah akun Operator/Admin baru, mengubah data, menonaktifkan akun petugas yang sudah tidak bertugas (tanpa menghapus riwayat transaksinya), dan mereset password.
* **FR-USR-03 (Audit Trail):** Setiap pencatatan pengadaan, saldo awal, distribusi keluar, mutasi aset, peminjaman/pengembalian, dan perubahan kondisi wajib menyimpan `user_id` (`created_by`) beserta waktu kejadian pada tabel transaksi dan `activity_logs`.

### 6.2 Modul Pengaturan Sekolah & Data Master — Khusus Admin (`SchoolSettingController`, `Master/*Controller`)
* **FR-SET-01 (Identitas & Pejabat Penanda Tangan):** Admin dapat mengunggah gambar **Kop Surat Resmi SMKN 3 Palu**, serta mengatur data default penanda tangan dokumen KIR:
  * **Kepala Sekolah** (Nama & NIP)
  * **Pengurus Barang Pembantu** (Nama & NIP)
  * **Kota Dokumen** (default: *Palu*) & **Semester Aktif** (misal: *Ganjil 2026/2027*).
* **FR-MST-01 (Manajemen Ruangan / Lab / Bengkel / Kelas):**
  * Admin dapat menambah, mengubah, dan menghapus ruangan/kelas/bengkel baru secara manual kapan saja.
  * Atribut ruangan: `name`, `room_type` (`gudang`, `bengkel`, `lab`, `kelas`, `kantor`), `pic_name` (Penanggung Jawab Ruangan), `pic_nip`, dan `description`.
  * **Data Awal (*Seeder*) SMKN 3 Palu:** Gudang Utama, Bengkel TKP, Lab Arsitek DPIB, Lab Manual DPIB, Lab GEO, Lab TAV, Lab TJKT, Bengkel TKR, Bengkel TBSM, Bengkel Mesin, Bengkel Las, Bengkel Listrik, RPS Elektronika, dan Bengkel Teknik Elektronika Industri (TEI).
* **FR-MST-02 (Manajemen Sumber Dana):** CRUD Sumber Dana dengan **Data Awal (*Seeder*)**: `BOSP`, `BOSDA`, `DAK`, `HIBAH`, dan `Lain-Lain`.
* **FR-MST-03 (Manajemen Kategori & Supplier):** CRUD Kategori dan Supplier.

### 6.3 Modul Kamera Langsung & Galeri Dokumentasi Terstruktur (`MediaGalleryController`, `ImageProcessingService`)
* **FR-MED-01 (Akses Kamera Langsung):** Pada form **Pengadaan**, **Saldo Awal**, **Update Kondisi Rusak Berat**, dan **Data Barang**, tersedia tombol **"Ambil Foto (Kamera)"** (`capture="environment"`) dan **"Pilih dari Galeri"** dengan pratinjau instan di Alpine.js.
* **FR-MED-02 (Kompresi Otomatis & Watermark Audit):** `ImageProcessingService` memproses setiap foto yang diunggah:
  1. *Resize* proporsional (maks lebar `1280px`) dan kompresi kualitas `80%` (~150–250 KB/foto) untuk menghemat ruang penyimpanan Proxmox.
  2. Membubuhkan *watermark* batang gelap tipis di pojok bawah foto berisi: **`SMKN 3 PALU | [YYYY-MM-DD HH:mm] | Petugas: [Nama User] | [Kode Barang/Nota]`**.
* **FR-MED-03 (Struktur Folder Otomatis):** File disimpan rapi di `storage/app/public/gallery/` dengan pola:
  `gallery/{Tahun}/{activity_type}/{Slug_Sumber_Dana}/{Slug_Nama_Barang}/IMG_{Timestamp}_{UserID}_{Kode}.jpg`
* **FR-MED-04 (Galeri Terpusat Admin):** Admin dapat menjelajahi foto dengan filter **Tahun**, **Petugas Pemotret**, **Sumber Dana**, **Ruangan**, **Aktivitas**, dan **Nama/Kode Barang**, melihat metadata lengkap (siapa memotret, jam berapa, path folder, transaksi terkait), serta mengunduh folder terpilih sebagai arsip **`.zip`**.

### 6.4 Modul Katalog Barang, Unit Aset Per-Kode & Saldo Awal Aset Lama (`ItemController`, `AssetUnitController`, `InitialAssetController`)
* **FR-ITM-01 (Katalog Induk Barang):** Menyimpan definisi barang (`items`): kode katalog, nama, tipe barang (`atk` / `bahan_praktik` / `aset`), kelompok KIR (`utama` / `mobiler`), kategori, merek, model/tipe, ukuran, bahan, satuan, `min_stock`, foto, dan deskripsi.
* **FR-ITM-02 (Unit Aset Individual):** Khusus tipe `aset`, setiap fisik unit tercatat pada `asset_units` dengan `asset_code` (unik per unit), `serial_number`, `purchase_year`, `funding_source_id`, `unit_price`, `location_id`, `condition` (`B`/`KB`/`RB`/`HILANG`), `availability_status` (`tersedia`/`dipinjam`), dan `notes`.
* **FR-INI-01 (Input Saldo Awal / Import Excel Aset Lama):** Menyediakan form input cepat dan import Excel untuk memasukkan aset eksisting sekolah (tahun 2012–2025) langsung ke ruangan penempatan masing-masing dengan `is_initial_balance = true` tanpa merusak catatan pengadaan tahun berjalan, sekaligus men-generate kode unit unik secara otomatis.

### 6.5 Modul Pengadaan / Barang Masuk (`ProcurementController`, `ProcurementService`)
* **FR-PRC-01 (Multi-Item & Sumber Dana Per Barang):** Satu nota pengadaan mendukung banyak baris barang dengan pilihan `funding_source_id` pada masing-masing baris.
* **FR-PRC-02 (Auto-Generate Kode Unit Aset):** Jika barang bertipe `aset` dengan `quantity = N`, `ProcurementService` dalam 1 *DB Transaction* otomatis membuat $N$ record di `asset_units` dengan kode unik berurutan, kondisi awal `B`, dan lokasi awal yang dipilih. Jika `atk` atau `bahan_praktik`, langsung menambah `items.stock`.
* **FR-PRC-03 (Multi-Foto Nota & Barang):** Foto nota dan fisik barang diproses lewat `ImageProcessingService` dan otomatis masuk ke `media_galleries`.

### 6.6 Modul Distribusi Keluar: ATK (Semester) & Bahan Praktik (`ItemExitController`, `ItemExitService`)
* **FR-EXT-01 (Pengambilan ATK per Kelas & Semester):** Mencatat pengambilan ATK oleh kelas/ruangan (`location_id`) dengan label **Semester Aktif**, nama pengambil (`pic`), tanggal, dan jumlah. Sistem memvalidasi stok, memicu `LowStockAlert` jika `stock ≤ min_stock`, serta menghitung interval hari antar-pengambilan per kelas untuk mengevaluasi **masa pakai/ketahanan ATK dalam 1 semester**.
* **FR-EXT-02 (Pengeluaran Bahan Praktik):** Mencatat pengeluaran bahan praktik ke bengkel/lab tujuan dan PIC guru praktik, mengurangi `items.stock`, memicu `LowStockAlert` bila menipis, dan tidak masuk KIR.

### 6.7 Modul Mutasi Ruangan (BAST), Kondisi Aset (Usulan Penghapusan) & Peminjaman (`AssetMutationController`, `AssetConditionController`, `AssetLoanController`)
* **FR-MUT-01 (Mutasi Antar-Ruangan):** Memindahkan satu/beberapa kode unit aset dari `from_location_id` ke `to_location_id` (ditolak jika sedang `dipinjam`), memperbarui `asset_units.location_id` secara atomik sehingga otomatis berpindah antar-dokumen KIR F4.
* **FR-MUT-02 (Cetak BAST PDF):** Setiap transaksi mutasi memiliki tombol **Cetak Bukti Serah Terima (BAST PDF)** berisi rincian kode unit aset dan blok tanda tangan Pihak Menyerahkan, Pihak Penerima, dan Pengurus Barang.
* **FR-CND-01 (Riwayat Kondisi & Usulan Penghapusan RB):** Mencatat perubahan kondisi (`B`/`KB`/`RB`/`HILANG`) ke `asset_condition_logs` disertai catatan dan foto kamera bukti kerusakan. Unit berstatus `RB` atau `HILANG` otomatis terhimpun pada menu/tab **Daftar Usulan Penghapusan Aset**.
* **FR-LON-01 (Peminjaman & Pengembalian Alat):** Mencatat peminjaman unit (`tersedia` → `dipinjam`), cetak struk pinjam singkat, menyorot peminjaman melewati `due_date` sebagai **Terlambat**, serta mencatat kondisi fisik saat kembali (`condition_after`) yang otomatis memperbarui kondisi unit bila berubah.

### 6.8 Modul Generator KIR F4 (PDF), Stiker QR, Laporan & Backup ZIP (`KirController`, `ReportController`, `BackupController`)
* **FR-KIR-01 (KIR F4 Otomatis):** Menghasilkan PDF ukuran **F4** per ruangan maupun cetak massal semua ruangan/kelas sesuai spesifikasi presisi pada **Bab 7**.
* **FR-KIR-02 (Stiker Label QR Dual-Mode):** Mendukung cetak massal pada lembar stiker **F4 PDF** dan cetak satuan printer label **80×40mm** dengan QR Code lokal.
* **FR-RPT-01 (Laporan Multi-Filter PDF & Excel):** Menyediakan laporan Inventaris Aset & Kondisi, Pengadaan, Pemakaian ATK per Kelas (Semester), Pengeluaran Bahan Praktik, serta Riwayat Mutasi & Peminjaman dengan filter Sumber Dana, Ruangan, Tahun, Kondisi, dan Rentang Tanggal.
* **FR-BCK-01 (Full Backup ZIP — Khusus Admin):** Endpoint `/backup/download` mengemas **file dump database + seluruh folder `storage/app/public/gallery`** ke dalam satu arsip `.zip` berstempel waktu.

---

## 7. Spesifikasi Presisi Template KIR F4 PDF (Sesuai `KIR TEI FIX.xlsx`)

Cetakan **Kartu Inventaris Ruang (KIR)** yang dihasilkan DomPDF wajib mereplikasi struktur resmi SMKN 3 Palu:

* **Ukuran Kertas:** **F4 / Folio (`215mm × 330mm` / `[0, 0, 609.45, 935.43]` pt)** dengan pengulangan *table header* otomatis jika data melebihi 1 halaman.
* **Header Dokumen:**
  1. Gambar **Kop Surat Resmi SMKN 3 Palu** (dari `school_settings.letterhead_path`).
  2. Judul rata tengah tebal: **`KARTU INVENTARIS RUANG (KIR)`**.
  3. Sub-judul: **`RUANG : [NAMA RUANGAN HURUF KAPITAL]`**.
* **Struktur 12 Kelompok Kolom Tabel:**
  1. **NO** — Nomor urut otomatis (reset penomoran pada bagian `MOBILER`).
  2. **JENIS BARANG / NAMA BARANG** — Nama barang dari katalog.
  3. **MEREK / MODEL** — 2 sub-kolom (`brand` dan `model_type`).
  4. **NO. SERI / PABRIK** — `serial_number` unit aset.
  5. **UKURAN** — Ukuran fisik barang (`size`).
  6. **BAHAN** — Material fisik barang (`material`).
  7. **TAHUN PEMBELIAN** — `purchase_year`.
  8. **NO. KODE BARANG** — `asset_code` (atau rentang kode jika diagregasi untuk barang sejenis).
  9. **JUMLAH BARANG / REGISTER** — Jumlah + Satuan (`unit`, `set`, dll.).
  10. **HARGA BELI / PEROLEHAN** — Nilai rupiah, dijumlahkan otomatis pada baris **`Total`** di bagian bawah tabel.
  11. **KEADAAN BARANG** — 3 sub-kolom hitung otomatis: **BAIK `(B)`**, **KURANG BAIK `(KB)`**, **RUSAK BERAT `(RB)`**.
  12. **KET** — Otomatis memuat nama Sumber Dana (`BOSP`/`BOSDA`/`DAK`/`HIBAH`) serta catatan khusus (`HILANG` atau keterangan unit).
* **Sub-Pengelompokan `MOBILER`:** Jika ruangan memiliki barang dengan `kir_group = 'mobiler'`, sistem otomatis menyisipkan baris pemisah **`MOBILER`** sebelum daftar barang mobiler tersebut.
* **Blok Tanda Tangan (3 Kolom di Bawah Tabel):**
  * Kanan atas: **`PALU, [TANGGAL CETAK BULAN TAHUN]`**
  * **Kiri:** `Kepala Sekolah` → Nama & NIP Kepala Sekolah (dari `school_settings`).
  * **Tengah:** `PENGURUS BARANG PEMBANTU,` → Nama & NIP Pengurus Barang Pembantu (dari `school_settings`).
  * **Kanan:** `PENANGGUNG JAWAB RUANGAN` → Nama & NIP PIC Ruangan terkait (otomatis dari `locations.pic_name` & `locations.pic_nip`).

---

## 8. Non-Functional Requirements (NFR)

| Kategori | Kode | Persyaratan Teknis & Kualitas |
| :--- | :--- | :--- |
| **Offline-First & Intranet** | NFR-OFF-01 | Berjalan 100% di jaringan lokal (LAN) Proxmox VE SMKN 3 Palu tanpa ketergantungan internet luar. |
| **Zero External CDN** | NFR-OFF-02 | Seluruh CSS, JS, font, Chart.js, Alpine.js, dan generator QR Code di-bundle lokal; 0 request ke domain eksternal. |
| **Efisiensi Storage Media** | NFR-MED-01 | Setiap foto kamera otomatis di-resize (maks 1280px) dan dikompresi (~200KB) agar kapasitas disk VM Proxmox hemat dan galeri cepat dimuat. |
| **Integritas Transaksi** | NFR-REL-01 | Seluruh operasi stok, pembuatan unit, mutasi, dan peminjaman wajib menggunakan `DB::transaction()` + `lockForUpdate()`. |
| **Audit & Soft Deletes** | NFR-REL-02 | Seluruh tabel master dan transaksi menerapkan `SoftDeletes` (`deleted_at`) dan mencatat `created_by`. |
| **Keamanan Internal** | NFR-SEC-01 | Rute `/register` ditutup; otorisasi Admin ditegakkan server-side via `EnsureUserIsAdmin`; validasi ketat tipe MIME gambar. |
| **Akurasi Cetak F4** | NFR-PRT-01 | DomPDF dikonfigurasi presisi untuk kertas F4 (`215mm × 330mm`) baik untuk KIR maupun lembar stiker QR massal. |

---

## 9. User Flow Utama (End-to-End)

### 9.1 Pengadaan Barang Masuk + Kamera Langsung + Auto-Kode Unit
1. Petugas (misal Operator A) login dari HP/PC di Wi-Fi sekolah → buka **Pengadaan** → klik **Tambah Pengadaan**.
2. Isi header nota dan klik **Ambil Foto (Kamera)** untuk memotret nota pembelian langsung dari kamera belakang HP.
3. Tambahkan baris barang: pilih **Bor Listrik** (`aset`), jumlah `5`, harga satuan, pilih **Sumber Dana: `BOSP`**, lokasi awal **Gudang Utama**, lalu klik **Ambil Foto (Kamera)** untuk memotret fisik bor listrik.
4. Klik **Simpan** → `ProcurementService` menyimpan nota (`created_by = Operator A`), `ImageProcessingService` mengompresi & memberi *watermark* foto lalu menyimpannya ke `gallery/2026/pengadaan/BOSP/bor-listrik/`, dan sistem otomatis membuat **5 kode unit unik** di `asset_units`.
5. Operator langsung dapat mengklik **Cetak Stiker QR (F4 PDF)** untuk ke-5 unit tersebut, dan Admin langsung melihat foto dokumentasinya di menu **Galeri Dokumentasi**.

### 9.2 Mutasi Pindah Ruangan, Cetak BAST & Pembaruan KIR Otomatis
1. Operator membuka **Mutasi Aset** → pilih 2 unit bor listrik dari **Gudang Utama** → pilih tujuan **Bengkel Listrik** → isi PIC penerima & alasan → klik **Simpan**.
2. Sistem memindahkan `location_id` kedua unit secara atomik dan mencatat riwayat di `asset_mutations`.
3. Operator mengklik **Cetak BAST (PDF)** untuk ditandatangani penerima.
4. Saat membuka **KIR Ruangan → Bengkel Listrik → Unduh KIR (PDF F4)**, kedua bor listrik tersebut sudah otomatis tampil di kolom **Baik (B)** dengan keterangan **BOSP**.

### 9.3 Peminjaman, Pengembalian & Pencatatan Kerusakan (Usulan Penghapusan)
1. Operator mencatat peminjaman Proyektor (`PRJ-001`) oleh guru → status unit menjadi `dipinjam`.
2. Saat dikembalikan, Operator memproses pengembalian dan memilih kondisi saat kembali (misal `RB` / Rusak Berat) + memotret kerusakan lewat kamera langsung.
3. Status unit kembali `tersedia`, kondisi berubah menjadi `RB`, foto masuk ke Galeri Dokumentasi (`kondisi_rusak`), dan unit otomatis muncul pada daftar **Usulan Penghapusan Aset**.

### 9.4 Pengambilan ATK Kelas (Monitoring 1 Semester)
1. Perwakilan kelas **XI TKR 1** mengambil 3 spidol → Operator mencatat di **Barang Keluar (ATK)** dengan ruangan **XI TKR 1** dan semester **Ganjil 2026/2027**.
2. Stok gudang berkurang (memicu `LowStockAlert` bila menyentuh `min_stock`).
3. Pada **Laporan Pemakaian ATK per Semester**, Admin melihat riwayat pengambilan kelas **XI TKR 1** beserta rata-rata durasi hari ketahanan spidol di kelas tersebut.

---

## 10. Rancangan Perubahan Skema Database (Delta dari ASETRA v1.0)

| Tabel | Status | Rincian Kolom Inti |
| :--- | :---: | :--- |
| **`users`** | **Diubah** | Tambah `username` (unik, nullable), `is_active` (boolean, default `true`) |
| **`school_settings`** | **Baru** | `school_name`, `letterhead_path`, `city`, `principal_name`, `principal_nip`, `asset_officer_name`, `asset_officer_nip`, `active_semester` |
| **`locations`** | **Diubah** | Tambah `room_type` (`gudang`/`bengkel`/`lab`/`kelas`/`kantor`), `pic_name`, `pic_nip` |
| **`items`** | **Diubah** | Tambah `item_type` (`atk`/`bahan_praktik`/`aset`), `kir_group` (`utama`/`mobiler`), `model_type`, `size`, `material`; `location_id` menjadi `nullable` |
| **`asset_units`** | **Baru** | `id`, `item_id`, `procurement_item_id`, `asset_code` (unik), `serial_number`, `purchase_year`, `funding_source_id`, `unit_price`, `location_id`, `condition` (`B`/`KB`/`RB`/`HILANG`), `availability_status` (`tersedia`/`dipinjam`), `is_initial_balance`, `notes`, `created_by`, `deleted_at` |
| **`procurement_items`** | **Diubah** | Tambah `funding_source_id` (sumber dana per barang), `initial_location_id` |
| **`procurements`** | **Diubah** | Jadikan `funding_source_id` `nullable` |
| **`item_exits`** | **Diubah** | Tambah `location_id` (kelas/bengkel tujuan), `semester` (untuk analisis ketahanan ATK) |
| **`asset_mutations`** | **Baru** | `id`, `asset_unit_id`, `from_location_id`, `to_location_id`, `mutation_date`, `pic_name`, `reason`, `created_by`, `deleted_at` |
| **`asset_condition_logs`** | **Baru** | `id`, `asset_unit_id`, `previous_condition`, `new_condition`, `recorded_date`, `notes`, `created_by` |
| **`asset_loans`** | **Baru** | `id`, `asset_unit_id`, `borrower_name`, `borrower_unit`, `purpose`, `loan_date`, `due_date`, `returned_at`, `condition_before`, `condition_after`, `status` (`dipinjam`/`dikembalikan`), `created_by`, `returned_by`, `deleted_at` |
| **`media_galleries`** | **Baru** | `id`, `title`, `file_path`, `folder_path`, `file_size`, `mime_type`, `activity_type` (`pengadaan`/`saldo_awal`/`kondisi_rusak`/`katalog`), `mediable_type`, `mediable_id`, `item_id`, `funding_source_id`, `location_id`, `captured_at`, `uploaded_by`, `deleted_at` |
| **`activity_logs`** | **Baru** | `id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `properties` (JSON), `created_at` |

---

## 11. Acceptance Criteria (AC)

* **AC-01 (Kamera Langsung & Galeri Ber-Watermark):** *Given* petugas membuka form pengadaan melalui browser HP di Wi-Fi lokal sekolah dan memotret bor listrik via kamera, *When* disimpan, *Then* foto otomatis dikompresi, diberi watermark timestamp + nama petugas, tersimpan di `gallery/{Tahun}/pengadaan/{SumberDana}/{Barang}/`, dan muncul pada Galeri Admin dengan filter petugas, tahun, dan barang.
* **AC-02 (Auto-Kode Unit & Sumber Dana Per Barang):** *Given* 1 nota pengadaan berisi 10 unit Komputer (`aset`, sumber dana `DAK`) dan 20 rim Kertas HVS (`atk`, sumber dana `BOSP`), *When* disimpan, *Then* tercipta 10 baris `asset_units` berkode unik bersumber dana `DAK`, stok Kertas HVS bertambah 20, dan filter laporan `DAK` hanya menampilkan komputer.
* **AC-03 (Saldo Awal Aset Lama):** *Given* petugas menginput saldo awal 32 unit "Meja Siswa" tahun 2024 di "Bengkel TEI", *When* disimpan, *Then* 32 kode unit unik tercipta dengan `is_initial_balance = true`, langsung muncul di KIR F4 Bengkel TEI, dan tidak muncul di laporan pengadaan tahun berjalan.
* **AC-04 (Mutasi Aset, BAST & Sinkronisasi KIR F4):** *Given* unit aset berpindah dari `Gudang Utama` ke `Bengkel Las`, *When* disimpan, *Then* BAST PDF dapat dicetak, unit hilang dari KIR F4 Gudang Utama, dan langsung tampil di KIR F4 Bengkel Las lengkap dengan Kop Surat, pemisah `MOBILER`, hitungan `B/KB/RB`, total harga, dan 3 tanda tangan pejabat.
* **AC-05 (Peminjaman & Usulan Penghapusan RB):** *Given* unit `PRJ-001` sedang `dipinjam`, *When* dicoba dipinjam/dimutasi lagi, *Then* sistem menolak; dan *When* dikembalikan dengan kondisi `RB` disertai foto kerusakan, *Then* status kembali `tersedia`, kondisi berubah `RB`, foto masuk galeri, dan unit tampil di Daftar Usulan Penghapusan Aset.
* **AC-06 (Ketahanan ATK per Semester):** *Given* kelas `X DPIB 1` mengambil Spidol pada 10 Juli dan 24 Juli dalam semester `Ganjil 2026/2027`, *When* laporan ATK semester dibuka, *Then* tampil interval ketahanan 14 hari dan Spidol tidak masuk ke KIR `X DPIB 1`.
* **AC-07 (RBAC, Audit & Full Backup ZIP):** *Given* rute `/register` mati dan hanya Admin yang dapat mengakses `/backup/download`, *When* Admin mengunduh backup, *Then* terunduh satu file `.zip` utuh yang berisi dump database serta seluruh folder foto `gallery/`.
* **AC-08 (Kemandirian Offline Proxmox):** *Given* server Proxmox SMKN 3 Palu diputus dari internet, *When* pengguna mengakses Dashboard, Galeri, Cetak KIR F4, dan Cetak Stiker QR, *Then* seluruh tampilan dan cetakan berjalan normal tanpa error jaringan.