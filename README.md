# ASETRA v2.2 — Asset, Inventory & KIR Management System

**Edisi Khusus SMK Negeri 3 Palu (Offline-First Proxmox LAN & Arsip Synology Drive)**

ASETRA adalah sistem manajemen aset, persediaan bahan habis pakai (ATK & bahan praktik), audit fisik ruangan (*Stock Opname*), peminjaman alat praktik, dan generator resmi **Kartu Inventaris Ruang (KIR) ukuran F4** berbasis Laravel 13. Sistem dirancang khusus untuk beroperasi 100% di jaringan lokal intranet sekolah (**Zero External CDN**) dengan penyimpanan dokumentasi terstruktur.

---

## Arsitektur Sistem

```mermaid
flowchart TD
    UI["Blade + Tailwind CSS + Alpine.js + Chart.js (Vite Local Bundle)"]
    CAM["HTML5 Canvas Client Resize & Watermark (HTTP-LAN Safe)"]
    AUTH["Auth + RBAC (Admin / Operator / Viewer) + FormRequests & Policies"]
    SVC["Service Layer (Procurement, ItemExit, AssetMutation, AssetLoan, StockOpname)"]
    RPT["Report Services (KirReportService, ReportQueryService, SemesterArchiveService)"]
    BAK["BackupService (mysqldump / Streaming Chunked Dump + Storage ZIP)"]
    DB[("MySQL / MariaDB / SQLite")]
    NAS["Synology Drive Archive ZIP & Artisan CLI Cron"]

    UI --> CAM --> AUTH
    AUTH --> SVC --> DB
    AUTH --> RPT --> DB
    AUTH --> BAK --> DB
    RPT --> NAS
    BAK --> NAS
```

---

## Sorotan Rekayasa & Fitur Utama

1. **Offline-First Proxmox LAN (Zero External CDN)**
   - Seluruh CSS, JS, Alpine.js (`@alpinejs/persist`), dan `Chart.js` dibundel lokal via Vite.
   - QR Code di-generate 100% lokal di server menggunakan `endroid/qr-code` + GD driver tanpa API eksternal.
2. **Kamera Aman di HTTP LAN + Galeri Dokumentasi Terstruktur**
   - Menggunakan `<input type="file" capture="environment">` yang diproses di browser melalui HTML5 Canvas (maks. lebar 1280px, JPEG ~0.75) dengan *watermark* otomatis (`Tanggal & Jam | Petugas | Kode Barang/Nota`) tanpa memerlukan HTTPS `getUserMedia()`.
   - Anti-double-watermark: server GD otomatis melewatkan penambahan bar teks bila foto sudah di-watermark di klien.
   - Foto tersusun rapi ke direktori `storage/app/public/gallery/{tahun}/{kategori}/{sub_folder}/{slug_barang}/`.
3. **3 Tipe Barang Eksplisit & *Single Source of Truth***
   - `atk` & `bahan_praktik`: stok agregat habis pakai, melacak interval ketahanan ATK per kelas per semester.
   - `aset`: sumber kebenaran tunggal di tabel `asset_units` (tiap unit fisik memiliki kode register unik `SMK3-{KODE}-{TAHUN}-{SEQ}`), mendukung sumber dana berbeda dalam 1 nota pengadaan (`BOSP`, `BOSDA`, `DAK`, `HIBAH`, `Lain-Lain`), dan saldo awal aset lama (2012–2025) via form cepat atau import Excel.
4. **Generator KIR F4 Resmi & Kompresi Rentang Register**
   - Format PDF F4 Landscape (`215mm × 330mm` / `[0, 0, 609.45, 935.43]` pt) sesuai standar resmi SMKN 3 Palu dengan Kop Surat, pemisahan grup `MOBILER`, pengulangan header multi-halaman, dan blok 3 tanda tangan.
   - Unit sejenis pada ruangan yang sama otomatis teragregasi menjadi rentang ringkas (contoh: `001-010` atau `001-005, 007-010` bila ada unit bermutasi) beserta rincian kondisi `B`, `KB`, `RB`, dan `HILANG`.
5. **Stock Opname (Audit Fisik), Mutasi BAST & Peminjaman Multi-Alat**
   - Sesi audit fisik per ruangan dengan sinkronisasi otomatis kondisi unit + usulan penghapusan (`RB`/`HILANG`) dan cetak **Berita Acara Stock Opname (PDF F4)**.
   - Pencarian unit instan (`/api/asset-units/search`) untuk mutasi massal (BAST PDF) maupun peminjaman *toolkit* banyak alat dalam 1 nomor struk.
6. **RBAC 3 Peran & Paket Arsip Synology Drive**
   - **Admin:** Full kontrol termasuk Data Master, Akun Pengguna, Kop Surat KIR, Galeri Admin, Activity Log, dan Full Backup ZIP.
   - **Operator:** Operasional harian gudang & transaksi atomik (`DB::transaction` + `lockForUpdate()`).
   - **Viewer (Kepala Sekolah / Pemantau):** Akses *read-only* Dashboard, KIR F4, Laporan Semester, dan Stock Opname; terblokir (`403`) pada seluruh endpoint tulis.
   - Tombol satu klik **Unduh Paket Arsip Semester (ZIP)** & CLI `php artisan asetra:archive-semester` / `asetra:backup` untuk sinkronisasi terjadwal ke Synology Drive.

---

## Tech Stack

- **Backend:** PHP `^8.3`, Laravel `^13.8` (Service Layer, FormRequests, Policies, Queues, Artisan Commands)
- **Frontend:** Laravel Blade, Tailwind CSS, Alpine.js (`@alpinejs/persist`), Chart.js, Dark Mode Persisten
- **Dokumen & Arsip:** `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `endroid/qr-code`, `ZipArchive`
- **Database:** MySQL / MariaDB (Produksi Proxmox) & SQLite (Dev / Pengujian PHPUnit)

---

## Panduan Instalasi Lokal

```bash
git clone https://github.com/faqihafivan/asetra.git
cd asetra
composer install --no-scripts
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

> Untuk panduan deployment produksi di VM/LXC **Proxmox VE** (Nginx, PHP-FPM 8.3, MariaDB, Cron Backup & Synology Mount), lihat [DEPLOY_PROXMOX.md](DEPLOY_PROXMOX.md).

### Kredensial Akun Demo Bawaan (Seeder SMKN 3 Palu)

| Peran | Email | Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | `admin@smkn3palu.sch.id` | `admin` | `password` | Penuh (Master Data, User, Galeri, Backup) |
| **Operator** | `operator1@smkn3palu.sch.id` | `operator1` | `password` | Operasional Inventaris & Transaksi |
| **Viewer (Kepsek)** | `kepsek@smkn3palu.sch.id` | `kepsek` | `password` | Read-Only (Dashboard, KIR F4, Laporan) |

---

## Otomasi CLI (Cron Proxmox / Synology Drive)

```bash
# Generate paket arsip ZIP semester aktif ke folder target
php artisan asetra:archive-semester "Ganjil 2026/2027" --output=/mnt/synology/ASETRA

# Backup penuh database (mysqldump / chunked streaming) + foto dokumentasi
php artisan asetra:backup --output=/mnt/synology/ASETRA/Backups
```

---

## Pengujian Terotomatisasi

```bash
php vendor/bin/phpunit --testdox
```
