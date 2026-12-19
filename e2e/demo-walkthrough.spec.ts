import { expect, test } from '@playwright/test';
import path from 'node:path';
import { DemoDirector } from './helpers/demoDirector';

const INVOICE_FIXTURE = path.resolve(process.cwd(), 'e2e/fixtures/nota-pengadaan-smkn3.jpg');

test.describe('ASETRA v2.2 — Video Panduan End-to-End (1920x1080)', () => {
    test('Login -> Dashboard -> Tambah Data -> Transaksi -> Laporan & Cetak -> Admin', async ({ page, context }) => {
        const consoleErrors: string[] = [];
        const pageErrors: string[] = [];
        const failedRequests: string[] = [];

        page.on('console', (msg) => {
            if (msg.type() === 'error') {
                consoleErrors.push(msg.text());
            }
        });
        page.on('pageerror', (err) => {
            pageErrors.push(err.message);
        });
        page.on('response', (res) => {
            if (res.status() >= 400 && res.url().startsWith('http://127.0.0.1:8089')) {
                failedRequests.push(`${res.status()} ${res.url()}`);
            }
        });

        const director = new DemoDirector(page);
        await director.installOverlay();

        // ------------------------------------------------------------------
        // 1. HALAMAN LOGIN
        // ------------------------------------------------------------------
        await page.goto('/login', { waitUntil: 'load' });
        await director.setChapter('01', 'Autentikasi Portal Sarpras');
        await director.pause(1100);

        await director.typeNaturally(page.locator('#email'), 'admin@smkn3palu.sch.id');
        await director.typeNaturally(page.locator('#password'), 'password');

        // Tampilkan & sembunyikan kata sandi
        await director.moveAndClick(page.getByRole('button', { name: 'Tampilkan kata sandi' }), 450);
        await director.moveAndClick(page.getByRole('button', { name: 'Sembunyikan kata sandi' }), 350);

        await Promise.all([
            page.waitForURL('**/dashboard', { waitUntil: 'load' }),
            director.moveAndClick(page.getByRole('button', { name: 'MASUK KE SISTEM' }), 150, true),
        ]);
        await expect(page.getByRole('heading', { name: /Selamat Datang/i })).toBeVisible();

        // ------------------------------------------------------------------
        // 2. DASHBOARD & ANALITIK
        // ------------------------------------------------------------------
        await director.setChapter('02', 'Dashboard & Statistik Inventaris');
        await director.pause(1200);
        await director.smoothScroll(460);
        await director.pause(1100);
        await director.smoothScroll(980);
        await director.pause(1100);
        await director.smoothScroll(0);
        await director.pause(600);

        // ------------------------------------------------------------------
        // 3. TAMBAH DATA KATALOG BARANG
        // ------------------------------------------------------------------
        await director.setChapter('03', 'Tambah Katalog Barang Baru');
        await Promise.all([
            page.waitForURL('**/items'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Katalog Barang' }), 120, true),
        ]);
        await expect(page.getByRole('heading', { name: /Daftar Barang/i })).toBeVisible();
        await director.pause(700);

        await Promise.all([
            page.waitForURL('**/items/create'),
            director.moveAndClick(page.getByRole('link', { name: /Tambah Barang/i }), 120, true),
        ]);

        await director.typeNaturally(page.locator('#name'), 'Solder Station Digital');
        await director.selectNaturally(page.locator('#item_type'), 'aset');
        await director.selectNaturally(page.locator('#kir_group'), 'utama');
        await director.selectNaturally(page.locator('#category_id'), { label: 'Peralatan Elektronik & Komputer' });
        await director.typeNaturally(page.locator('#brand'), 'Hakko');
        await director.typeNaturally(page.locator('#model_type'), 'FX-888D');
        await director.typeNaturally(page.locator('#size'), '100 x 120 x 120 mm');
        await director.typeNaturally(page.locator('#material'), 'Logam / ABS');
        await director.typeNaturally(page.locator('#unit'), 'Unit');
        await director.typeNaturally(page.locator('#specification'), 'Daya 70W, kontrol suhu digital 200-480 derajat C');

        await Promise.all([
            page.waitForURL('**/items*'),
            director.moveAndClick(page.getByRole('button', { name: 'Simpan Barang' }), 120, true),
        ]);
        await expect(page.locator('table').getByText('Solder Station Digital').first()).toBeVisible();
        await director.pause(900);

        // ------------------------------------------------------------------
        // 4. TRANSAKSI PENGADAAN & AUTO-GENERATE KODE UNIT
        // ------------------------------------------------------------------
        await director.setChapter('04', 'Transaksi Pengadaan & Auto-Generate Unit');
        await director.moveAndClick(page.getByRole('button', { name: 'Menu Aksi Cepat' }), 350);
        await Promise.all([
            page.waitForURL('**/procurements/create'),
            director.moveAndClick(page.getByRole('link', { name: '+ Catat Pengadaan Masuk' }), 120, true),
        ]);

        await director.typeNaturally(page.locator('#invoice_number'), 'INV/2026/12/0188');
        await director.selectNaturally(page.locator('#supplier_id'), { label: 'PT. Sulteng Teknik Solusi' });
        await director.typeNaturally(
            page.locator('#description'),
            'Pengadaan solder station digital untuk praktik penyolderan kelas XII TEI.'
        );

        // Upload foto nota ke komponen camera-capture (memicu kompresi & watermark Canvas otomatis)
        const galleryFileInput = page.locator('label', { hasText: 'Pilih dari Galeri' }).locator('input[type="file"]').first();
        await galleryFileInput.setInputFiles(INVOICE_FIXTURE);
        await expect(page.locator('img[alt="Pratinjau Foto"]').first()).toBeVisible();
        await director.pause(650);

        // Isi rincian barang pengadaan
        const itemSelect = page.locator('select[name="items[0][item_id]"]');
        const solderOption = itemSelect.locator('option', { hasText: 'Solder Station Digital' }).first();
        const solderValue = await solderOption.getAttribute('value');
        if (!solderValue) throw new Error('Opsi Solder Station Digital tidak ditemukan di form pengadaan.');
        await director.selectNaturally(itemSelect, solderValue);

        await director.selectNaturally(page.locator('select[name="items[0][funding_source_id]"]'), { label: 'BOSP' });
        await director.selectNaturally(
            page.locator('select[name="items[0][initial_location_id]"]'),
            { label: 'Bengkel Teknik Elektronika Industri (TEI)' }
        );
        await director.typeNaturally(page.locator('input[name="items[0][quantity]"]'), '3');
        await director.typeNaturally(page.locator('input[name="items[0][unit_price]"]'), '1850000');
        await director.typeNaturally(page.locator('input[name="items[0][serial_number_prefix]"]'), 'HK26');
        await director.pause(550);

        await Promise.all([
            page.waitForURL(/\/procurements\/\d+$/),
            director.moveAndClick(page.getByRole('button', { name: /Simpan Pengadaan/i }), 150, true),
        ]);
        await expect(page.getByText('INV/2026/12/0188')).toBeVisible();
        await director.smoothScroll(480);
        await director.pause(1100);
        await director.smoothScroll(0);

        // ------------------------------------------------------------------
        // 5. TRANSAKSI ATK & BAHAN KELUAR
        // ------------------------------------------------------------------
        await director.setChapter('05', 'Pengeluaran ATK & Ketahanan Semester');
        await Promise.all([
            page.waitForURL('**/item_exits'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'ATK & Bahan Keluar' }), 120, true),
        ]);
        await director.pause(600);

        await Promise.all([
            page.waitForURL('**/item_exits/create'),
            director.moveAndClick(page.getByRole('link', { name: /Catat Barang Keluar/i }), 120, true),
        ]);

        const atkSelect = page.locator('#item_id');
        const spidolVal = await atkSelect.locator('option', { hasText: 'Spidol Papan Tulis Hitam' }).first().getAttribute('value');
        if (!spidolVal) throw new Error('Opsi Spidol Papan Tulis Hitam tidak ditemukan.');
        await director.selectNaturally(atkSelect, spidolVal);
        await director.typeNaturally(page.locator('#quantity'), '6');
        await director.selectNaturally(page.locator('#location_id'), { label: 'X DPIB 1' });
        await director.typeNaturally(page.locator('#pic'), 'Rina Kartika, S.Pd.');
        await director.typeNaturally(page.locator('#description'), 'Pengambilan rutin spidol whiteboard kelas X DPIB 1');

        await Promise.all([
            page.waitForURL('**/item_exits*'),
            director.moveAndClick(page.getByRole('button', { name: 'Simpan Barang Keluar' }), 150, true),
        ]);
        await expect(page.locator('table').getByText('Rina Kartika, S.Pd.').first()).toBeVisible();
        await director.pause(850);

        // ------------------------------------------------------------------
        // 6. MUTASI ASET ANTAR-RUANGAN & VERIFIKASI BAST PDF
        // ------------------------------------------------------------------
        await director.setChapter('06', 'Mutasi Aset & Berita Acara (BAST)');
        await Promise.all([
            page.waitForURL('**/asset-mutations'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Mutasi Aset (BAST)' }), 120, true),
        ]);
        await director.pause(650);

        await Promise.all([
            page.waitForURL('**/asset-mutations/create'),
            director.moveAndClick(page.getByRole('link', { name: /Mutasi Baru|Catat Mutasi|Buat Mutasi/i }).first(), 120, true),
        ]);

        await director.selectNaturally(page.locator('select[name="to_location_id"]'), { label: 'RPS Elektronika' });
        await director.typeNaturally(page.locator('input[name="pic_name"]'), 'Wahyudin, S.Pd.');

        const mutSearch = page.getByPlaceholder('Cari kode register, nama barang, merek, seri...');
        await director.typeNaturally(mutSearch, 'Solder Station');
        const mutCheckbox = page.locator('label', { hasText: 'Solder Station Digital' }).first().locator('input[type="checkbox"]');
        await expect(mutCheckbox).toBeVisible();
        await director.moveAndClick(mutCheckbox, 300);

        await director.typeNaturally(
            page.locator('textarea[name="reason"]'),
            'Pemindahan 1 unit solder station untuk meja praktik elektronika dasar.'
        );

        await Promise.all([
            page.waitForURL('**/asset-mutations*'),
            director.moveAndClick(page.getByRole('button', { name: /Proses Mutasi/i }), 150, true),
        ]);
        await expect(page.locator('table').getByText('Wahyudin, S.Pd.').first()).toBeVisible();

        // Verifikasi PDF BAST bisa di-render HTTP 200 & application/pdf
        const bastHref = await page.locator('table a[href*="/bast"]').first().getAttribute('href');
        if (bastHref) {
            const bastRes = await context.request.get(bastHref);
            expect(bastRes.status()).toBe(200);
            expect(bastRes.headers()['content-type'] || '').toContain('application/pdf');
        }
        await director.pause(850);

        // ------------------------------------------------------------------
        // 7. PEMINJAMAN & PENGEMBALIAN ALAT
        // ------------------------------------------------------------------
        await director.setChapter('07', 'Peminjaman & Pengembalian Alat');
        await Promise.all([
            page.waitForURL('**/asset-loans'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Peminjaman Alat' }), 120, true),
        ]);
        await director.pause(700);

        await Promise.all([
            page.waitForURL('**/asset-loans/create'),
            director.moveAndClick(page.getByRole('link', { name: /Catat Peminjaman/i }), 120, true),
        ]);

        const loanSearch = page.getByPlaceholder('Cari kode register, nama barang, merek, seri...');
        await director.typeNaturally(loanSearch, 'Multimeter');
        const loanCheckbox = page.locator('label', { hasText: 'Multimeter Digital' }).first().locator('input[type="checkbox"]');
        await expect(loanCheckbox).toBeVisible();
        await director.moveAndClick(loanCheckbox, 300);

        await director.typeNaturally(page.locator('input[name="borrower_name"]'), 'Arif Pratama');
        await director.typeNaturally(page.locator('input[name="borrower_unit"]'), 'XII TEI 1');
        await director.typeNaturally(page.locator('textarea[name="purpose"]'), 'Pengukuran tegangan rangkaian regulator proyek akhir');

        await Promise.all([
            page.waitForURL('**/asset-loans*'),
            director.moveAndClick(page.getByRole('button', { name: 'Simpan Peminjaman' }), 150, true),
        ]);
        await expect(page.locator('table').getByText('Arif Pratama').first()).toBeVisible();
        await director.pause(750);

        // Proses pengembalian alat untuk pinjaman Arif Pratama
        const arifRow = page.locator('tbody tr', { hasText: 'Arif Pratama' }).first();
        await director.moveAndClick(arifRow.getByRole('button', { name: 'Kembalikan' }), 350);
        const modal = page.getByRole('dialog', { name: 'Proses pengembalian alat' });
        await expect(modal).toBeVisible();
        await director.typeNaturally(modal.locator('textarea[name="notes"]'), 'Alat kembali lengkap, fungsi pengukuran normal.');
        await Promise.all([
            page.waitForURL('**/asset-loans*'),
            director.moveAndClick(modal.getByRole('button', { name: 'Konfirmasi Pengembalian' }), 150, true),
        ]);
        await expect(page.locator('tbody tr', { hasText: 'Arif Pratama' }).first()).toContainText('Kembali (B)');
        await director.pause(850);

        // ------------------------------------------------------------------
        // 8. DETAIL UNIT ASET (QR LOKAL) & STOCK OPNAME
        // ------------------------------------------------------------------
        await director.setChapter('08', 'Unit Aset, QR Lokal & Stock Opname');
        await Promise.all([
            page.waitForURL('**/asset-units'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Unit Aset & QR' }), 120, true),
        ]);
        await director.pause(700);
        await director.moveAndClick(page.locator('table tbody tr a').first(), 300);
        await expect(page.locator('img[alt="QR Unit"]')).toBeVisible();
        await director.smoothScroll(420);
        await director.pause(950);
        await director.smoothScroll(0);

        await Promise.all([
            page.waitForURL('**/stock-opnames'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Stock Opname' }), 120, true),
        ]);
        await director.pause(900);

        // ------------------------------------------------------------------
        // 9. GENERATOR KIR F4 & LAPORAN MULTI-FILTER
        // ------------------------------------------------------------------
        await director.setChapter('09', 'Cetak KIR F4 & Laporan Semester');
        await Promise.all([
            page.waitForURL('**/kir'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Cetak KIR F4' }), 120, true),
        ]);
        await director.pause(600);
        await director.moveAndClick(page.getByRole('button', { name: 'Bengkel', exact: true }), 450);
        await director.smoothScroll(420);
        await director.pause(800);
        await director.smoothScroll(0);

        // Verifikasi render PDF KIR F4
        const kirHref = await page.locator('main a[href*="/kir/room/"]').first().getAttribute('href');
        if (kirHref) {
            const kirRes = await context.request.get(kirHref);
            expect(kirRes.status()).toBe(200);
            expect(kirRes.headers()['content-type'] || '').toContain('application/pdf');
        }

        // Laporan & Ekspor Multi-Filter
        await Promise.all([
            page.waitForURL('**/reports*'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Laporan & Ekspor' }), 120, true),
        ]);
        await director.pause(650);
        await director.moveAndClick(page.locator('main').getByRole('link', { name: /Ketahanan ATK/i }), 350, true);
        await page.waitForURL('**type=atk_semester**');
        await director.smoothScroll(450);
        await director.pause(900);
        await director.smoothScroll(0);

        await director.moveAndClick(page.locator('main').getByRole('link', { name: /Laporan Pengadaan|Pengadaan/i }).first(), 350, true);
        await page.waitForURL('**type=procurement**');
        await expect(page.getByText('Rekapitulasi Total per Sumber Dana')).toBeVisible();
        await director.smoothScrollToBottom();
        await director.pause(900);
        await director.smoothScroll(0);

        // Verifikasi dropdown Ekspor Laporan (PDF & Excel HTTP 200)
        await director.moveAndClick(page.getByRole('button', { name: 'Ekspor Laporan' }), 350);
        const pdfExportHref = await page.getByRole('link', { name: 'Ekspor PDF' }).getAttribute('href');
        const xlsxExportHref = await page.getByRole('link', { name: 'Ekspor Excel (.XLSX)' }).getAttribute('href');
        if (pdfExportHref) {
            const pdfRes = await context.request.get(pdfExportHref);
            expect(pdfRes.status()).toBe(200);
        }
        if (xlsxExportHref) {
            const xlsxRes = await context.request.get(xlsxExportHref);
            expect(xlsxRes.status()).toBe(200);
        }
        await director.pause(450);

        // ------------------------------------------------------------------
        // 10. MANAJEMEN ADMIN, GALERI LIGHTBOX & DARK MODE
        // ------------------------------------------------------------------
        await director.setChapter('10', 'Manajemen Admin & Pratinjau KIR');
        await Promise.all([
            page.waitForURL('**/users'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Akun Petugas' }), 120, true),
        ]);
        await director.pause(750);

        await Promise.all([
            page.waitForURL('**/settings/school'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Sekolah & Kop KIR' }), 120, true),
        ]);
        await director.pause(950);

        await Promise.all([
            page.waitForURL('**/gallery'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Galeri Dokumentasi' }), 120, true),
        ]);
        await director.pause(700);
        const firstPhotoBtn = page.locator('button[aria-label^="Perbesar"]').first();
        if (await firstPhotoBtn.isVisible()) {
            await director.moveAndClick(firstPhotoBtn, 450);
            await director.pause(900);
            await director.moveAndClick(page.getByRole('button', { name: 'Tutup pratinjau foto' }), 350);
        }

        await Promise.all([
            page.waitForURL('**/activity-logs'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Log Aktivitas' }), 120, true),
        ]);
        await director.pause(750);

        await Promise.all([
            page.waitForURL('**/backup'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Backup Sistem' }), 120, true),
        ]);
        await director.pause(750);

        // Tutup dengan kunjungan singkat ke Dashboard Dark Mode -> kembali Light Mode
        await director.setChapter('11', 'Mode Gelap & Ringkasan Akhir');
        await Promise.all([
            page.waitForURL('**/dashboard'),
            director.moveAndClick(page.locator('#asetra-sidebar').getByRole('link', { name: 'Dashboard' }), 120, true),
        ]);
        await director.pause(600);
        await director.moveAndClick(page.getByRole('button', { name: 'Ubah mode tampilan terang atau gelap' }), 850);
        await director.moveAndClick(page.getByRole('button', { name: 'Ubah mode tampilan terang atau gelap' }), 650);
        await director.pause(800);

        // Pastikan seluruh alur berjalan bersih tanpa error
        expect(pageErrors, `Page errors: ${pageErrors.join(' | ')}`).toEqual([]);
        expect(failedRequests, `Failed requests: ${failedRequests.join(' | ')}`).toEqual([]);
        expect(consoleErrors, `Console errors: ${consoleErrors.join(' | ')}`).toEqual([]);
    });
});
