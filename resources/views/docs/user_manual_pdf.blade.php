<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Panduan Penggunaan — ASETRA v2.2 ({{ $schoolName }})</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 19mm 15mm 16mm 15mm;
        }
        @page :first {
            margin: 0mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8.6pt;
            line-height: 1.44;
            color: #1E293B;
            margin: 0;
            padding: 0;
        }

        /* =================================================================
           RUNNING HEADER & FOOTER (Halaman 2+)
        ================================================================= */
        .running-header {
            position: fixed;
            top: -14mm;
            left: 0;
            right: 0;
            height: 10mm;
            border-bottom: 1px solid #CBD5E1;
            padding-bottom: 2mm;
        }
        .running-header table {
            width: 100%;
            border-collapse: collapse;
        }
        .running-header td {
            font-size: 7.4pt;
            color: #64748B;
            vertical-align: middle;
        }
        .rh-brand {
            font-weight: bold;
            color: #0B1120;
            letter-spacing: 0.6px;
        }
        .rh-accent {
            color: #0284C7;
        }

        .running-footer {
            position: fixed;
            bottom: -11.5mm;
            left: 0;
            right: 0;
            height: 8mm;
            border-top: 1px solid #E2E8F0;
            padding-top: 2mm;
        }
        .running-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .running-footer td {
            font-size: 7.2pt;
            color: #64748B;
            vertical-align: middle;
        }
        .page-num:before {
            content: "Halaman " counter(page);
        }

        /* =================================================================
           COVER PAGE (FULL BLEED A4)
        ================================================================= */
        .cover-page {
            width: 210mm;
            height: 296.5mm;
            background-color: #0B1120;
            color: #FFFFFF;
            position: relative;
            page-break-after: always;
            overflow: hidden;
        }
        .cover-top-bar {
            height: 5mm;
            width: 100%;
            background-color: #0284C7;
        }
        .cover-amber-strip {
            height: 1.6mm;
            width: 100%;
            background-color: #E5A93B;
        }
        .cover-inner {
            padding: 15mm 16mm 12mm 16mm;
        }
        .cover-brand-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14mm;
        }
        .cover-logo-box {
            width: 18mm;
            vertical-align: middle;
        }
        .cover-logo-box img {
            width: 15mm;
            height: auto;
            background-color: #FFFFFF;
            padding: 1.8mm;
            border-radius: 2.5mm;
        }
        .cover-brand-text {
            vertical-align: middle;
            padding-left: 3mm;
        }
        .cover-school-eyebrow {
            font-size: 8.2pt;
            letter-spacing: 1.3px;
            color: #94A3B8;
            text-transform: uppercase;
            margin-bottom: 1mm;
        }
        .cover-brand-title {
            font-size: 15.5pt;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 2px;
        }
        .cover-pill {
            display: inline-block;
            background-color: #0C4A6E;
            color: #7DD3FC;
            border: 1px solid #0284C7;
            font-size: 7.4pt;
            font-weight: bold;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            padding: 1.6mm 3.5mm;
            border-radius: 1.5mm;
            margin-bottom: 6mm;
        }
        .cover-title {
            font-size: 26pt;
            font-weight: bold;
            line-height: 1.16;
            color: #FFFFFF;
            margin: 0 0 3.5mm 0;
        }
        .cover-subtitle-accent {
            font-size: 13.5pt;
            font-weight: bold;
            color: #E5A93B;
            margin: 0 0 6mm 0;
            letter-spacing: 0.2px;
        }
        .cover-desc {
            font-size: 9.6pt;
            line-height: 1.6;
            color: #CBD5E1;
            width: 96%;
            margin: 0 0 9mm 0;
        }
        .cover-divider {
            width: 32mm;
            height: 1.4mm;
            background-color: #E5A93B;
            margin-bottom: 9mm;
        }

        .cover-highlights {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3mm 0;
            margin: 0 0 9mm 0;
        }
        .cover-highlight-card {
            width: 33.33%;
            background-color: #131E35;
            border: 1px solid #1E3A5F;
            border-top: 3px solid #0284C7;
            padding: 3.8mm 3.5mm;
            vertical-align: top;
        }
        .cover-highlight-card.amber {
            border-top-color: #E5A93B;
        }
        .cover-hl-num {
            font-size: 14.5pt;
            font-weight: bold;
            color: #38BDF8;
            margin-bottom: 1.2mm;
        }
        .cover-highlight-card.amber .cover-hl-num {
            color: #E5A93B;
        }
        .cover-hl-title {
            font-size: 8.2pt;
            font-weight: bold;
            color: #F8FAFC;
            margin-bottom: 1mm;
        }
        .cover-hl-desc {
            font-size: 7.2pt;
            color: #94A3B8;
            line-height: 1.38;
        }

        .cover-meta-box {
            width: 100%;
            background-color: #111A2E;
            border: 1px solid #1E293B;
            border-left: 4px solid #E5A93B;
            padding: 4mm 5mm;
            margin-top: 2mm;
        }
        .cover-meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cover-meta-table td {
            padding: 1.7mm 2mm;
            font-size: 8.3pt;
            vertical-align: top;
            border-bottom: 1px solid #1E293B;
        }
        .cover-meta-table tr:last-child td {
            border-bottom: none;
        }
        .meta-label {
            width: 34%;
            color: #94A3B8;
            font-weight: bold;
        }
        .meta-value {
            color: #F1F5F9;
        }
        .cover-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #070C17;
            border-top: 1px solid #1E293B;
            padding: 4.5mm 16mm;
        }
        .cover-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .cover-footer td {
            font-size: 7.8pt;
            color: #94A3B8;
        }

        /* =================================================================
           TYPOGRAPHY & SECTION BLOCKS
        ================================================================= */
        .toc-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-top: 3px solid #0B1120;
            padding: 5mm 6mm;
            margin-bottom: 6mm;
            page-break-inside: avoid;
        }
        .toc-title {
            font-size: 12pt;
            font-weight: bold;
            color: #0B1120;
            margin: 0 0 3.5mm 0;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .toc-table {
            width: 100%;
            border-collapse: collapse;
        }
        .toc-table td {
            padding: 1.8mm 1.5mm;
            font-size: 8.7pt;
            border-bottom: 1px dashed #CBD5E1;
            vertical-align: top;
        }
        .toc-table tr:last-child td {
            border-bottom: none;
        }
        .toc-bab {
            width: 14%;
            font-weight: bold;
            color: #0284C7;
        }
        .toc-name {
            width: 58%;
            font-weight: bold;
            color: #0F172A;
        }
        .toc-desc {
            width: 28%;
            color: #475569;
            font-size: 7.8pt;
            text-align: right;
        }

        .chapter-header {
            background-color: #0B1120;
            color: #FFFFFF;
            padding: 3.1mm 4.5mm;
            border-left: 5px solid #E5A93B;
            margin: 4.5mm 0 3mm 0;
            page-break-after: avoid;
        }
        .chapter-header.first-on-page {
            margin-top: 0;
        }
        .chapter-eyebrow {
            font-size: 6.9pt;
            font-weight: bold;
            letter-spacing: 1.3px;
            color: #7DD3FC;
            text-transform: uppercase;
            margin-bottom: 0.6mm;
        }
        .chapter-title {
            font-size: 12pt;
            font-weight: bold;
            margin: 0;
            color: #FFFFFF;
        }

        h3 {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0B1120;
            border-bottom: 1.3px solid #0284C7;
            padding-bottom: 0.8mm;
            margin: 3.6mm 0 2mm 0;
            page-break-after: avoid;
        }

        p {
            margin: 0 0 2.2mm 0;
            text-align: justify;
        }

        ul, ol {
            margin: 0 0 2.4mm 0;
            padding-left: 5mm;
        }
        li {
            margin-bottom: 1.1mm;
            line-height: 1.4;
        }

        /* =================================================================
           TABLES
        ================================================================= */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2mm 0 3.2mm 0;
            font-size: 7.8pt;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table tr {
            page-break-inside: avoid;
        }
        table.data-table th {
            background-color: #0F172A;
            color: #FFFFFF;
            font-weight: bold;
            text-align: left;
            padding: 1.9mm 2.2mm;
            border: 1px solid #0F172A;
            font-size: 7.5pt;
        }
        table.data-table td {
            padding: 1.65mm 2.2mm;
            border: 1px solid #CBD5E1;
            vertical-align: top;
            line-height: 1.34;
        }
        table.data-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 7.6pt;
            color: #0C4A6E;
        }

        /* =================================================================
           CALLOUTS, BADGES & STEP CARDS
        ================================================================= */
        .callout {
            background-color: #F0F9FF;
            border: 1px solid #BAE6FD;
            border-left: 4px solid #0284C7;
            padding: 3.2mm 4mm;
            margin: 3mm 0 4mm 0;
            font-size: 8.4pt;
            page-break-inside: avoid;
        }
        .callout.amber {
            background-color: #FFFBEB;
            border-color: #FDE68A;
            border-left-color: #D97706;
        }
        .callout.navy {
            background-color: #F1F5F9;
            border-color: #CBD5E1;
            border-left-color: #0B1120;
        }
        .callout-title {
            font-weight: bold;
            color: #0C4A6E;
            margin-bottom: 1mm;
            font-size: 8.4pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .callout.amber .callout-title {
            color: #92400E;
        }
        .callout.navy .callout-title {
            color: #0B1120;
        }

        .step-box {
            border: 1px solid #E2E8F0;
            border-left: 3.5px solid #0284C7;
            background-color: #FFFFFF;
            padding: 2.8mm 3.8mm;
            margin-bottom: 2.5mm;
            page-break-inside: avoid;
        }
        .step-title {
            font-weight: bold;
            color: #0F172A;
            font-size: 8.9pt;
            margin-bottom: 1mm;
        }
        .step-badge {
            display: inline-block;
            background-color: #0284C7;
            color: #FFFFFF;
            font-size: 7.2pt;
            font-weight: bold;
            padding: 0.4mm 1.8mm;
            border-radius: 1mm;
            margin-right: 1.5mm;
        }

        .badge {
            display: inline-block;
            padding: 0.25mm 1.5mm;
            font-size: 6.6pt;
            font-weight: bold;
            border-radius: 1mm;
            text-transform: uppercase;
            vertical-align: middle;
        }
        .badge-blue { background-color: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }
        .badge-amber { background-color: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
        .badge-green { background-color: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
        .badge-red { background-color: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
        .badge-slate { background-color: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; }

        .two-col-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 3mm 0;
            margin: 2mm -3mm 3.5mm -3mm;
            page-break-inside: avoid;
        }
        .two-col-cell {
            width: 50%;
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-top: 3px solid #0284C7;
            padding: 3mm 3.5mm;
            vertical-align: top;
            font-size: 8.3pt;
        }
        .two-col-cell.amber {
            border-top-color: #E5A93B;
        }
        .card-mini-title {
            font-weight: bold;
            color: #0B1120;
            margin-bottom: 1.5mm;
            font-size: 8.7pt;
        }

        .tree-box {
            background-color: #0F172A;
            color: #E2E8F0;
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 7.7pt;
            line-height: 1.55;
            padding: 3.5mm 4.5mm;
            border-left: 4px solid #E5A93B;
            margin: 2.5mm 0 4mm 0;
            page-break-inside: avoid;
            white-space: pre;
        }

        .page-break {
            page-break-before: always;
        }

        .sign-box {
            margin-top: 7mm;
            border-top: 1.5px solid #CBD5E1;
            padding-top: 4mm;
            page-break-inside: avoid;
        }
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 8.4pt;
        }
        .sign-table td {
            width: 50%;
            vertical-align: top;
            padding: 1mm 4mm;
        }
        .sign-spacer {
            height: 16mm;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0B1120;
        }
    </style>
</head>
<body>

    {{-- =================================================================
         HALAMAN SAMPUL (COVER PAGE)
    ================================================================= --}}
    <div class="cover-page">
        <div class="cover-top-bar"></div>
        <div class="cover-amber-strip"></div>

        <div class="cover-inner">
            <table class="cover-brand-table">
                <tr>
                    @if(!empty($logoBase64))
                        <td class="cover-logo-box">
                            <img src="{{ $logoBase64 }}" alt="Logo ASETRA">
                        </td>
                    @endif
                    <td class="cover-brand-text">
                        <div class="cover-school-eyebrow">Edisi Khusus {{ $schoolName }}</div>
                        <div class="cover-brand-title">ASETRA <span style="color:#E5A93B;">v2.2</span></div>
                    </td>
                </tr>
            </table>

            <div class="cover-pill">Dokumen Resmi Panduan Operasional</div>

            <h1 class="cover-title">BUKU PANDUAN<br>PENGGUNAAN SISTEM</h1>
            <div class="cover-subtitle-accent">Asset, Inventory &amp; KIR Management System</div>

            <div class="cover-divider"></div>

            <p class="cover-desc">
                Panduan praktis langkah demi langkah bagi <strong>Bendahara</strong>, <strong>Pengurus Barang Pembantu</strong>,
                <strong>Kepala Sekolah</strong>, dan <strong>Operator Gudang</strong> dalam mencatat pengadaan berbasis sumber dana,
                mengelola stok ATK &amp; bahan praktik, melacak aset ber-register, mencetak Kartu Inventaris Ruang (KIR) ukuran F4,
                serta menyiapkan paket arsip semester siap unggah ke Synology Drive.
            </p>

            <table class="cover-highlights">
                <tr>
                    <td class="cover-highlight-card">
                        <div class="cover-hl-num">9 Bab</div>
                        <div class="cover-hl-title">Panduan Lengkap</div>
                        <div class="cover-hl-desc">Dari Login, Pengadaan multi-dana, Mutasi BAST, hingga Backup ZIP lokal.</div>
                    </td>
                    <td class="cover-highlight-card amber">
                        <div class="cover-hl-num">11 Babak</div>
                        <div class="cover-hl-title">Video Pendamping 1080p</div>
                        <div class="cover-hl-desc">Cocok dibaca berdampingan dengan file video demo Full HD terlampir.</div>
                    </td>
                    <td class="cover-highlight-card">
                        <div class="cover-hl-num">100% LAN</div>
                        <div class="cover-hl-title">Offline-First Intranet</div>
                        <div class="cover-hl-desc">Tanpa ketergantungan internet/CDN luar; siap jalan di server Proxmox VE.</div>
                    </td>
                </tr>
            </table>

            <div class="cover-meta-box">
                <table class="cover-meta-table">
                    <tr>
                        <td class="meta-label">Instansi / Sekolah</td>
                        <td class="meta-value">{{ $schoolName }} — Kota {{ $city }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Semester Aktif Acuan</td>
                        <td class="meta-value">{{ $activeSemester }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Sasaran Pengguna</td>
                        <td class="meta-value">Bendahara, Admin Sarpras, Operator Gudang &amp; Kepala Sekolah</td>
                    </tr>
                    <tr>
                        <td class="meta-label">File Video Pendamping</td>
                        <td class="meta-value" style="font-family:'DejaVu Sans Mono',monospace;font-size:8pt;color:#7DD3FC;">02_Video_Panduan_ASETRA_1080p.mp4</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tanggal Diterbitkan</td>
                        <td class="meta-value">{{ $generatedAt }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="cover-footer">
            <table>
                <tr>
                    <td style="text-align:left;">ASETRA v2.2 &bull; Manajemen Aset, Inventaris &amp; KIR</td>
                    <td style="text-align:right;color:#E5A93B;font-weight:bold;">{{ $schoolName }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Running header & footer untuk halaman 2 ke atas --}}
    <div class="running-header">
        <table>
            <tr>
                <td style="text-align:left;">
                    <span class="rh-brand">ASETRA <span class="rh-accent">v2.2</span></span>
                    &nbsp;|&nbsp; Buku Panduan Penggunaan Sistem
                </td>
                <td style="text-align:right;">{{ $schoolName }} &bull; {{ $activeSemester }}</td>
            </tr>
        </table>
    </div>

    <div class="running-footer">
        <table>
            <tr>
                <td style="text-align:left;">Dokumen Pendamping Video Demo &bull; Offline-First LAN Intranet</td>
                <td style="text-align:right;" class="page-num"></td>
            </tr>
        </table>
    </div>

    {{-- =================================================================
         HALAMAN 2 — KATA PENGANTAR & DAFTAR ISI
    ================================================================= --}}
    <div class="callout navy" style="margin-top:0;margin-bottom:5mm;">
        <div class="callout-title">Cara Menggunakan Paket Panduan Ini</div>
        Folder paket ini berisi <strong>3 file berurutan</strong> yang dirancang agar mudah dipelajari tanpa keahlian teknis khusus:
        (1) <strong>Buku Panduan PDF ini</strong> sebagai rujukan tertulis &amp; cetak,
        (2) <strong>Video Panduan 1080p</strong> (<code>02_Video_Panduan_ASETRA_1080p.mp4</code>) yang menampilkan praktik klik demi klik langsung di aplikasi, serta
        (3) <strong>Catatan Akses &amp; Cara Putar</strong> (<code>03_Catatan_Akses_dan_Cara_Putar.txt</code>) berisi akun demo dan petunjuk memutar video.
    </div>

    <div class="toc-box">
        <div class="toc-title">Daftar Isi Buku Panduan</div>
        <table class="toc-table">
            <tr>
                <td class="toc-bab">BAB 1</td>
                <td class="toc-name">Gambaran Umum, Tipe Barang &amp; Hak Akses Peran</td>
                <td class="toc-desc">Pondasi Data &amp; Akun</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 2</td>
                <td class="toc-name">Cara Masuk (Login) &amp; Navigasi Utama</td>
                <td class="toc-desc">Dashboard &amp; Aksi Cepat</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 3</td>
                <td class="toc-name">Katalog Barang &amp; Saldo Awal Aset Lama (2012–2025)</td>
                <td class="toc-desc">Master &amp; Import Excel</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 4</td>
                <td class="toc-name">Pencatatan Pengadaan &amp; Bukti Nota (Fokus Bendahara)</td>
                <td class="toc-desc">Multi-Dana &amp; Watermark</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 5</td>
                <td class="toc-name">Operasional Harian: ATK Keluar, Mutasi BAST &amp; Peminjaman</td>
                <td class="toc-desc">Distribusi &amp; Pelacakan</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 6</td>
                <td class="toc-name">Audit Fisik (Stock Opname) &amp; Pembaruan Kondisi</td>
                <td class="toc-desc">B / KB / RB / Hilang</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 7</td>
                <td class="toc-name">Cetak KIR F4 &amp; Pelaporan Semester (Siap Synology Drive)</td>
                <td class="toc-desc">PDF F4, Excel &amp; ZIP</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 8</td>
                <td class="toc-name">Manajemen Admin, Galeri Dokumentasi &amp; Backup Proxmox</td>
                <td class="toc-desc">Keamanan &amp; Audit Trail</td>
            </tr>
            <tr>
                <td class="toc-bab">BAB 9</td>
                <td class="toc-name">Indeks 11 Babak Video Panduan &amp; Tanya Jawab (FAQ)</td>
                <td class="toc-desc">Rujukan Cepat</td>
            </tr>
        </table>
    </div>

    <div class="callout amber">
        <div class="callout-title">Ringkasan Nilai Tambah Utama untuk Bendahara &amp; Sarpras</div>
        <ul style="margin-bottom:0;padding-left:4.5mm;">
            <li><strong>Transparansi Sumber Dana per Barang:</strong> Dalam 1 nota pengadaan yang sama, setiap baris barang dapat diberi sumber dana berbeda (<code>BOSP</code>, <code>BOSDA</code>, <code>DAK</code>, <code>HIBAH</code>, atau <code>Lain-Lain</code>) dan otomatis direkapitulasi.</li>
            <li><strong>KIR F4 Otomatis &amp; Akurat:</strong> Sistem mengelompokkan unit berspesifikasi sama menjadi rentang register ringkas (contoh: <code>001-010</code>), memisahkan baris <strong>MOBILER</strong>, menjumlahkan harga perolehan, dan memasang 3 kolom tanda tangan pejabat otomatis.</li>
            <li><strong>Siap Arsip Semester Synology Drive:</strong> Cukup 1 klik tombol <em>Unduh Paket Arsip Semester (.ZIP)</em> untuk mendapatkan seluruh PDF KIR F4 semua ruangan, laporan PDF, dan laporan Excel dalam struktur folder rapi.</li>
        </ul>
    </div>

    {{-- =================================================================
         BAB 1 — GAMBARAN UMUM & HAK AKSES PERAN
    ================================================================= --}}
    <div class="page-break"></div>
    <div class="chapter-header first-on-page">
        <div class="chapter-eyebrow">Bab 1 &bull; Konsep Inti Sistem</div>
        <h2 class="chapter-title">Gambaran Umum, Tipe Barang &amp; Hak Akses Peran</h2>
    </div>

    <p>
        <strong>ASETRA v2.2</strong> adalah sistem informasi manajemen aset, inventaris gudang, dan Kartu Inventaris Ruang (KIR)
        yang dirancang khusus untuk lingkungan jaringan lokal (LAN / Proxmox VE) di <strong>{{ $schoolName }}</strong>.
        Seluruh tampilan, grafik, font, dan kode QR dijalankan secara <strong>100% lokal (offline-first)</strong> sehingga
        operasional sekolah tetap lancar meskipun koneksi internet terputus.
    </p>

    <h3>1.1 Tiga Tipe Barang Eksplisit</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:20%;">Tipe Barang</th>
                <th style="width:22%;">Cara Pencatatan Stok</th>
                <th style="width:16%;" class="text-center">Masuk KIR F4?</th>
                <th style="width:42%;">Aturan Operasional &amp; Contoh</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>ATK</strong><br><span class="badge badge-blue">Habis Pakai</span></td>
                <td>Stok agregat (jumlah total) di gudang</td>
                <td class="text-center"><span class="badge badge-slate">Tidak</span></td>
                <td>Wajib mencatat <strong>kelas/ruangan tujuan</strong> &amp; <strong>semester</strong> saat keluar agar sistem menghitung durasi ketahanan ATK per kelas. Contoh: Spidol papan tulis, kertas HVS, tinta printer.</td>
            </tr>
            <tr>
                <td><strong>Bahan Praktik</strong><br><span class="badge badge-amber">Habis Pakai</span></td>
                <td>Stok agregat di gudang</td>
                <td class="text-center"><span class="badge badge-slate">Tidak</span></td>
                <td>Keluar ke bengkel/lab tujuan beserta nama PIC. Contoh: Timah solder, kabel jumper, elektroda las, oli mesin.</td>
            </tr>
            <tr>
                <td><strong>Aset Tetap</strong><br><span class="badge badge-green">Ber-Register</span></td>
                <td>Per unit individual di tabel <code>asset_units</code></td>
                <td class="text-center"><span class="badge badge-green">Ya</span></td>
                <td>Pengadaan 10 unit otomatis menghasilkan 10 kode register unik (<code>001–010</code>). Perpindahan dilakukan melalui menu <strong>Mutasi Aset (BAST)</strong>, bukan Barang Keluar. Contoh: Laptop, Solder Station, Mesin Las, Meja &amp; Kursi.</td>
            </tr>
        </tbody>
    </table>

    <h3>1.2 Sumber Dana Resmi per Baris Barang</h3>
    <p>
        Pilihan sumber dana bawaan sistem meliputi:
        <span class="badge badge-blue">BOSP</span>
        <span class="badge badge-green">BOSDA</span>
        <span class="badge badge-amber">DAK</span>
        <span class="badge badge-slate">HIBAH</span>
        <span class="badge badge-slate">Lain-Lain</span>.
        Sumber dana dicatat <strong>di setiap baris barang</strong> (bukan hanya di kepala nota), lalu disalin otomatis ke
        setiap unit aset agar laporan keuangan per sumber dana tetap presisi untuk pemeriksaan Bendahara maupun Inspektorat.
    </p>

    <h3>1.3 Matriks Hak Akses Pengguna &amp; Akun Awal</h3>
    <p>
        Pendaftaran akun publik (<code>/register</code>) <strong>sengaja dinonaktifkan</strong> demi keamanan aset sekolah.
        Hanya <strong>Admin</strong> yang dapat membuat, menonaktifkan, atau mengatur ulang kata sandi akun petugas.
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:20%;">Peran (Role)</th>
                <th style="width:26%;">Email / Username Awal</th>
                <th style="width:14%;" class="text-center">Sandi Awal</th>
                <th style="width:40%;">Hak Akses Utama</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Admin Sarpras</strong><br><span class="badge badge-red">admin</span></td>
                <td><span class="mono">admin@smkn3palu.sch.id</span><br>User: <span class="mono">admin</span></td>
                <td class="text-center"><span class="mono">password</span></td>
                <td>Akses penuh: seluruh transaksi, cetak KIR &amp; laporan, Data Master, Akun Petugas, Pengaturan Sekolah &amp; Kop KIR, Galeri Admin, Log Aktivitas, dan Backup ZIP.</td>
            </tr>
            <tr>
                <td><strong>Operator Gudang 1</strong><br><span class="badge badge-blue">operator</span></td>
                <td><span class="mono">operator1@smkn3palu.sch.id</span><br>User: <span class="mono">operator1</span></td>
                <td class="text-center"><span class="mono">password</span></td>
                <td>Operasional harian: Katalog Barang, Saldo Awal, Pengadaan, ATK/Bahan Keluar, Mutasi, Peminjaman, Stock Opname, KIR &amp; Laporan. Tidak dapat membuka menu Admin.</td>
            </tr>
            <tr>
                <td><strong>Operator Gudang 2</strong><br><span class="badge badge-blue">operator</span></td>
                <td><span class="mono">operator2@smkn3palu.sch.id</span><br>User: <span class="mono">operator2</span></td>
                <td class="text-center"><span class="mono">password</span></td>
                <td>Hak operasional setara Operator 1. Setiap transaksi &amp; foto yang diunggah tetap mencatat identitas pelaku (<code>created_by</code> / <code>captured_by</code>) secara terpisah di audit trail.</td>
            </tr>
            <tr>
                <td><strong>Kepala Sekolah</strong><br><span class="badge badge-slate">viewer</span></td>
                <td><span class="mono">kepsek@smkn3palu.sch.id</span><br>User: <span class="mono">kepsek</span></td>
                <td class="text-center"><span class="mono">password</span></td>
                <td>Mode pemantau (<em>read-only</em>): melihat Dashboard, daftar aset, riwayat mutasi/peminjaman, mengunduh KIR F4 &amp; laporan tanpa risiko mengubah data.</td>
            </tr>
        </tbody>
    </table>

    <div class="callout amber">
        <div class="callout-title">Peringatan Keamanan Sebelum Pemakaian Produksi</div>
        Seluruh kata sandi awal di atas adalah akun demo untuk pengujian &amp; pelatihan. Setelah sistem digunakan secara resmi di
        server sekolah, <strong>segera ubah kata sandi seluruh akun</strong> melalui menu <strong>Manajemen Admin &rarr; Akun Petugas</strong>.
    </div>

    {{-- =================================================================
         BAB 2 — LOGIN & NAVIGASI UTAMA
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 2 &bull; Akses Awal &amp; Antarmuka</div>
        <h2 class="chapter-title">Cara Masuk (Login) &amp; Navigasi Utama</h2>
    </div>

    <div class="step-box">
        <div class="step-title"><span class="step-badge">1</span>Membuka Halaman Login</div>
        Akses alamat lokal server ASETRA di browser Google Chrome atau Microsoft Edge (misalnya
        <code>http://127.0.0.1:8089/login</code> pada pengujian lokal, atau alamat IP LAN server Proxmox seperti
        <code>http://192.168.1.xxx/login</code>).
    </div>
    <div class="step-box">
        <div class="step-title"><span class="step-badge">2</span>Mengisi Kredensial &amp; Verifikasi Visual</div>
        Masukkan <strong>Email atau Username</strong> serta <strong>Kata Sandi</strong>. Gunakan ikon mata di sisi kanan kolom sandi
        untuk menampilkan/menyembunyikan ketikan sebelum menekan <strong>MASUK KE SISTEM</strong>.
        Sistem membatasi <strong>maksimal 5 kali percobaan gagal</strong> berurutan untuk mencegah penyalahgunaan akun.
    </div>
    <div class="step-box">
        <div class="step-title"><span class="step-badge">3</span>Memahami Bilah Atas (Navbar) &amp; Sidebar</div>
        Setelah masuk, Anda langsung tiba di <strong>Dashboard</strong> yang menampilkan ringkasan total aset, nilai perolehan,
        kondisi B/KB/RB/Hilang, peminjaman aktif/terlambat, serta grafik pergerakan barang bulanan.
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:28%;">Elemen Antarmuka</th>
                <th style="width:72%;">Fungsi Utama bagi Pengguna</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Badge Semester Aktif</strong></td>
                <td>Menunjukkan periode berjalan (contoh: <code>Ganjil 2026/2027</code>) yang otomatis menjadi nilai bawaan pada pencatatan ATK keluar dan laporan.</td>
            </tr>
            <tr>
                <td><strong>Tombol <code>+ Aksi Cepat</code></strong></td>
                <td>Pintasan cepat dari halaman mana pun untuk mencatat <em>Pengadaan Masuk</em>, <em>ATK/Bahan Keluar</em>, <em>Mutasi Aset</em>, atau <em>Peminjaman Alat</em>.</td>
            </tr>
            <tr>
                <td><strong>Ikon Lonceng Notifikasi</strong></td>
                <td>Menampilkan peringatan merah jika terdapat stok ATK atau Bahan Praktik yang menyentuh batas minimum (<em>Stok Limit</em>).</td>
            </tr>
            <tr>
                <td><strong>Mode Terang / Gelap</strong></td>
                <td>Tombol bulan/matahari untuk kenyamanan mata petugas saat bekerja lama; pilihan otomatis tersimpan di browser.</td>
            </tr>
            <tr>
                <td><strong>Sidebar Menu (Dapat Diciutkan)</strong></td>
                <td>Navigasi utama sisi kiri yang dikelompokkan rapi menjadi menu operasional gudang, cetak KIR/laporan, dan menu khusus Admin.</td>
            </tr>
        </tbody>
    </table>

    {{-- =================================================================
         BAB 3 — KATALOG BARANG & SALDO AWAL ASET LAMA
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 3 &bull; Penataan Master Barang</div>
        <h2 class="chapter-title">Katalog Barang &amp; Saldo Awal Aset Lama (2012–2025)</h2>
    </div>

    <h3>3.1 Membedakan Barang Bernama Sama namun Beda Spesifikasi</h3>
    <p>
        Sesuai aturan Kepala Gudang {{ $schoolName }}, <strong>dua barang bernama sama diperbolehkan didata sebagai 2 entri katalog terpisah</strong>
        apabila merek, model, atau spesifikasinya berbeda. Pada seluruh dropdown transaksi, sistem menampilkan nama beserta spesifikasi ringkasnya:
    </p>
    <ul>
        <li>Contoh Entri 1: <code>Laptop — Acer Aspire 3 (RAM 8GB, SSD 512GB)</code></li>
        <li>Contoh Entri 2: <code>Laptop — Lenovo Legion 7 (Core i7, RAM 16GB)</code></li>
    </ul>
    <p>
        Untuk barang bertipe <strong>Aset</strong>, pastikan memilih <strong>Grup KIR</strong> secara tepat:
        <span class="badge badge-blue">Utama</span> untuk peralatan mesin, elektronik, komputer, dan alat praktik; atau
        <span class="badge badge-amber">Mobiler</span> untuk meja, kursi, lemari, rak, dan papan tulis agar otomatis dipisahkan
        pada bagian <strong>MOBILER</strong> di cetakan KIR F4.
    </p>

    <h3>3.2 Input Saldo Awal &amp; Import Excel Aset Lama</h3>
    <p>
        Menu <strong>Saldo Awal Lama</strong> digunakan khusus untuk memasukkan aset pengadaan tahun-tahun sebelumnya
        (misalnya <strong>2012–2025</strong>) yang sudah ada di sekolah <strong>tanpa perlu membuat nota pengadaan fiktif</strong>.
    </p>
    <table class="two-col-table">
        <tr>
            <td class="two-col-cell">
                <div class="card-mini-title">Metode A — Input Satuan / Kelompok</div>
                Pilih barang dari katalog, isi jumlah unit, tahun pembelian asli, sumber dana (<code>BOSP</code>/<code>BOSDA</code>/<code>DAK</code>/<code>HIBAH</code>),
                harga satuan, ruangan penempatan saat ini, dan kondisi fisik awal (<code>B</code>/<code>KB</code>/<code>RB</code>).
            </td>
            <td class="two-col-cell amber">
                <div class="card-mini-title">Metode B — Import Excel Massal</div>
                Unduh <strong>template Excel (.xlsx)</strong> yang disediakan, salin daftar aset lama sekolah sesuai kolom template,
                lalu unggah kembali. Sistem memvalidasi baris secara otomatis dan men-generate kode register unik untuk setiap unit.
            </td>
        </tr>
    </table>

    {{-- =================================================================
         BAB 4 — PENGADAAN & BUKTI NOTA (FOKUS BENDAHARA)
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 4 &bull; Fokus Utama Bendahara</div>
        <h2 class="chapter-title">Pencatatan Pengadaan &amp; Bukti Nota</h2>
    </div>

    <p>
        Setiap pembelian atau penerimaan barang baru dicatat melalui menu <strong>Pengadaan (Masuk) &rarr; + Catat Pengadaan</strong>
        (atau lewat tombol <code>+ Aksi Cepat</code>). Satu transaksi pengadaan dapat berisi <strong>banyak barang sekaligus dengan sumber dana yang berbeda-beda</strong>.
    </p>

    <div class="step-box">
        <div class="step-title"><span class="step-badge">1</span>Isi Informasi Nota &amp; Pemasok (Supplier)</div>
        Masukkan nomor faktur/nota (misalnya <code>INV/2026/12/0188</code>), tanggal pembelian, pemasok/rekanan, dan keterangan singkat
        tujuan pengadaan.
    </div>
    <div class="step-box">
        <div class="step-title"><span class="step-badge">2</span>Unggah / Foto Nota dengan Kompresi &amp; Watermark Otomatis</div>
        Tersedia dua tombol: <strong>Ambil Foto Langsung (Kamera)</strong> untuk HP/tablet petugas di gudang (aman berjalan di HTTP LAN tanpa perlu HTTPS),
        dan <strong>Pilih dari Galeri</strong> untuk file foto yang sudah tersimpan di komputer. Sebelum diunggah, browser otomatis:
        <ul style="margin:1.2mm 0 0 0;">
            <li>Memperkecil resolusi maksimal <strong>1280px</strong> agar penyimpanan server hemat &amp; cepat.</li>
            <li>Membubuhkan <strong>watermark permanen</strong> di sudut bawah foto: <code>DD/MM/YYYY HH:mm | Petugas: Nama User | Kode/Nota</code>.</li>
            <li>Menyimpan foto rapi ke folder <strong>Galeri Dokumentasi</strong> admin per tahun, kategori, dan ruangan/sumber dana.</li>
        </ul>
    </div>
    <div class="step-box">
        <div class="step-title"><span class="step-badge">3</span>Tambahkan Rincian Barang &amp; Sumber Dana per Baris</div>
        Untuk setiap baris barang, pilih: <strong>Barang (nama &amp; spek)</strong>, <strong>Sumber Dana</strong>
        (misal Baris 1 = <code>BOSP</code>, Baris 2 = <code>DAK</code>), <strong>Ruangan Penempatan Awal</strong>,
        <strong>Jumlah</strong>, <strong>Harga Satuan</strong>, dan awalan nomor seri (opsional untuk aset).
    </div>
    <div class="step-box">
        <div class="step-title"><span class="step-badge">4</span>Hasil Otomatis Saat Klik <em>Simpan Pengadaan</em></div>
        <ul style="margin:1mm 0 0 0;">
            <li>Jika barang bertipe <strong>ATK / Bahan Praktik</strong>: stok gudang otomatis bertambah sejumlah kuantitas beli.</li>
            <li>Jika barang bertipe <strong>Aset</strong>: sistem otomatis membuat baris unit individual sejumlah kuantitas beli dengan kode register unik
                berurutan, misalnya <code>SMK3-ELK01-2026-001</code> s.d. <code>010</code>, lalu langsung masuk ke daftar inventaris/KIR ruangan tujuan.</li>
            <li>Seluruh proses dijalankan dalam satu transaksi atomik sehingga tidak akan pernah terjadi data setengah tersimpan.</li>
        </ul>
    </div>

    <div class="callout">
        <div class="callout-title">Tips Pemeriksaan Bendahara</div>
        Setelah menekan <strong>Simpan Pengadaan</strong>, sistem membuka halaman <strong>Detail Pengadaan</strong> yang memuat total nilai nota,
        foto nota ber-watermark, rincian sumber dana per baris, serta daftar kode register unit aset yang baru saja terbentuk otomatis.
    </div>

    {{-- =================================================================
         BAB 5 — OPERASIONAL HARIAN
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 5 &bull; Transaksi Harian Gudang</div>
        <h2 class="chapter-title">ATK Keluar, Mutasi Aset (BAST) &amp; Peminjaman Alat</h2>
    </div>

    <h3>5.1 Pengeluaran ATK &amp; Bahan Praktik (Analisis Ketahanan Semester)</h3>
    <p>
        Menu <strong>ATK &amp; Bahan Keluar</strong> khusus menangani barang habis pakai. Sistem akan <strong>menolak</strong>
        jika petugas mencoba mengeluarkan barang bertipe <em>Aset</em> melalui menu ini dan mengarahkannya ke Mutasi/Peminjaman.
    </p>
    <ul>
        <li>Pilih barang (misal: <em>Spidol Papan Tulis Hitam</em>), jumlah keluar, <strong>Kelas/Ruangan tujuan</strong> (misal <code>X DPIB 1</code>), dan nama pengambil/PIC.</li>
        <li>Sistem otomatis menandai periode <strong>Semester</strong> aktif dan mencatat jarak hari dari pengambilan sebelumnya di kelas yang sama.</li>
        <li>Jika sisa stok menyentuh batas minimum, notifikasi <strong>Stok Limit</strong> otomatis muncul di lonceng navbar dan Dashboard.</li>
    </ul>

    <h3>5.2 Mutasi Aset Antar-Ruangan &amp; Cetak BAST (PDF)</h3>
    <p>
        Gunakan menu <strong>Mutasi Aset (BAST)</strong> saat memindahkan satu atau banyak unit aset secara permanen dari satu ruangan/gudang
        ke ruangan/bengkel lain (misalnya dari <em>Gudang Utama</em> ke <em>Bengkel TEI</em> atau <em>RPS Elektronika</em>).
    </p>
    <ol>
        <li>Pilih <strong>Ruangan Tujuan</strong>, isi <strong>Nama PIC Penerima</strong>, dan alasan pemindahan.</li>
        <li>Cari unit berdasarkan <strong>kode register, nama barang, merek, atau nomor seri</strong> (tanpa wajib scan QR), lalu centang unit yang dipindah.</li>
        <li>Klik <strong>Proses Mutasi</strong>. Sistem otomatis memperbarui KIR ruangan asal &amp; tujuan serta membuat nomor <strong>BAST unik</strong>.</li>
        <li>Klik tombol <strong>Cetak BAST</strong> pada tabel riwayat untuk mengunduh Berita Acara Serah Terima (PDF) resmi.</li>
    </ol>

    <div class="callout amber">
        <div class="callout-title">Aturan Pengaman Aset</div>
        Unit aset yang sedang berstatus <strong>DIPINJAM</strong> akan dikunci otomatis oleh sistem dan <strong>tidak dapat dimutasi permanen
        atau dipinjamkan ulang</strong> sebelum dikembalikan terlebih dahulu.
    </div>

    <h3>5.3 Peminjaman &amp; Pengembalian Alat Praktik</h3>
    <p>
        Menu <strong>Peminjaman Alat</strong> mencatat peminjaman sementara oleh guru, siswa, atau jurusan (misalnya untuk proyek akhir atau lomba).
    </p>
    <ul>
        <li><strong>Mencatat Pinjaman:</strong> Pilih satu/beberapa unit tersedia, isi nama peminjam, kelas/unit, keperluan, dan tanggal jatuh tempo kembali.</li>
        <li><strong>Deteksi Terlambat Otomatis:</strong> Pinjaman yang melewati jatuh tempo otomatis diberi label terlambat dan ditampilkan di Dashboard.</li>
        <li><strong>Proses Pengembalian:</strong> Klik tombol <strong>Kembalikan</strong> pada baris peminjaman, pilih kondisi fisik alat saat kembali
            (<code>B</code> / <code>KB</code> / <code>RB</code> / <code>HILANG</code>), tambahkan catatan kelengkapan, lalu klik <strong>Konfirmasi Pengembalian</strong>.
            Kondisi unit di database otomatis diperbarui sesuai pemeriksaan terakhir.</li>
        <li><strong>Bukti PDF:</strong> Tersedia cetak struk/BAST peminjaman PDF untuk arsip tanda tangan peminjam.</li>
    </ul>

    {{-- =================================================================
         BAB 6 — STOCK OPNAME & PEMBARUAN KONDISI
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 6 &bull; Pengendalian &amp; Audit Fisik</div>
        <h2 class="chapter-title">Stock Opname, Detail Unit (QR Opsional) &amp; Usulan Penghapusan</h2>
    </div>

    <h3>6.1 Detail Unit Aset &amp; Label QR Opsional</h3>
    <p>
        Melalui menu <strong>Unit Aset &amp; QR</strong>, petugas dapat melihat riwayat lengkap per unit aset: sumber dana,
        harga perolehan, riwayat mutasi antar-ruangan, riwayat peminjaman, perubahan kondisi, serta galeri foto bukti.
    </p>
    <p>
        <strong>Catatan Penting:</strong> Fitur <strong>Stiker QR Code bersifat OPSIONAL</strong> (mendukung cetak lembar F4 massal dan
        thermal 80&times;40mm). Seluruh alur kerja harian tetap 100% berjalan lancar secara manual menggunakan pencarian Nama, Spesifikasi,
        Ruangan, atau Nomor Register tanpa kewajiban pemindai QR.
    </p>

    <h3>6.2 Stock Opname (Pemeriksaan Fisik per Ruangan)</h3>
    <ol>
        <li>Buka menu <strong>Stock Opname</strong>, pilih ruangan yang akan diperiksa (contoh: <em>Lab TJKT</em> atau <em>Bengkel TKR</em>), lalu buat sesi audit baru.</li>
        <li>Periksa setiap barang di daftar checklist ruangan dan tentukan status kondisinya:
            <span class="badge badge-green">B (Baik)</span>
            <span class="badge badge-amber">KB (Kurang Baik)</span>
            <span class="badge badge-red">RB (Rusak Berat)</span>
            <span class="badge badge-slate">HILANG</span>.
        </li>
        <li>Untuk barang bermasalah (KB/RB), petugas sangat disarankan melampirkan foto bukti melalui kamera ber-watermark.</li>
        <li>Finalisasi sesi audit untuk mengunci hasil dan mencetak <strong>Berita Acara Stock Opname (PDF)</strong>.</li>
    </ol>

    <h3>6.3 Daftar Usulan Penghapusan Aset (Rusak Berat)</h3>
    <p>
        Aset yang berubah status menjadi <strong>Rusak Berat (RB)</strong> dapat ditandai untuk masuk ke <strong>Usulan Penghapusan Aset</strong>.
        Data tetap tersimpan aman (<em>Soft Delete</em> / penandaan status) sehingga Bendahara dan Tim Penghapusan dapat menarik laporan PDF/Excel
        kapan saja saat pengajuan penghapusan ke Dinas Pendidikan.
    </p>

    {{-- =================================================================
         BAB 7 — CETAK KIR F4 & LAPORAN SEMESTER
    ================================================================= --}}
    <div class="chapter-header">
        <div class="chapter-eyebrow">Bab 7 &bull; Pelaporan Resmi &amp; Arsip Synology Drive</div>
        <h2 class="chapter-title">Cetak KIR F4 &amp; Laporan Semester Multi-Filter</h2>
    </div>

    <h3>7.1 Generator KIR F4 Otomatis (Format Resmi {{ $schoolName }})</h3>
    <p>
        Buka menu <strong>Cetak KIR F4</strong> untuk memilih ruangan (tersedia filter <em>Semua</em>, <em>Gudang</em>, <em>Bengkel</em>,
        <em>Lab</em>, <em>Kelas</em>, <em>Kantor</em>). Anda dapat mencetak <strong>1 ruangan spesifik</strong> atau
        <strong>Cetak Massal Semua Ruangan</strong> dalam 1 file PDF multi-halaman ukuran resmi <strong>F4 (215 &times; 330 mm)</strong>.
    </p>
    <ul>
        <li><strong>Agregasi Cerdas Baris Register:</strong> Unit-unit dengan <em>barang, tahun beli, dan sumber dana sama</em> dalam satu ruangan
            otomatis digabung menjadi 1 baris rapi, contoh register: <code>001-010</code> (atau <code>001-005, 007-010</code> jika sebagian pindah).</li>
        <li><strong>Pemisah MOBILER Otomatis:</strong> Aset kategori <em>mobiler</em> (meja, kursi, lemari) dikelompokkan otomatis di bawah judul <strong>MOBILER</strong>.</li>
        <li><strong>Multi-Halaman Stabil:</strong> Judul kolom otomatis berulang di tiap halaman baru, baris tidak terpotong di tengah halaman, dan
            <strong>3 blok tanda tangan</strong> (Kepala Sekolah, Pengurus Barang Pembantu, Penanggung Jawab Ruangan) selalu utuh bersama.</li>
        <li><strong>Keterangan Sumber Dana:</strong> Kolom <em>KET</em> otomatis mencantumkan sumber dana (BOSP/BOSDA/DAK/HIBAH) beserta catatan hilang/rusak.</li>
    </ul>

    <h3>7.2 Jenis Laporan &amp; Rekapitulasi Sumber Dana</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:27%;">Tab Laporan</th>
                <th style="width:31%;">Filter Utama</th>
                <th style="width:42%;">Kegunaan untuk Bendahara &amp; Pimpinan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Laporan Aset &amp; Kondisi</strong></td>
                <td>Semester, Ruangan, Sumber Dana, Tahun, Kondisi</td>
                <td>Rekap total inventaris aktif, kondisi B/KB/RB/Hilang, dan nilai perolehan per sumber dana.</td>
            </tr>
            <tr>
                <td><strong>Laporan Pengadaan</strong></td>
                <td>Semester / Tanggal, Sumber Dana per barang, Supplier</td>
                <td>Menampilkan seluruh nota belanja dan tabel <strong>Rekapitulasi Total per Sumber Dana</strong> di bagian bawah.</td>
            </tr>
            <tr>
                <td><strong>Ketahanan ATK / Semester</strong></td>
                <td>Semester, Kelas/Ruangan, Nama ATK</td>
                <td>Menghitung jumlah pemakaian dan <strong>interval hari</strong> antar pengambilan ATK per kelas untuk perencanaan anggaran semester berikutnya.</td>
            </tr>
            <tr>
                <td><strong>Bahan Praktik</strong></td>
                <td>Semester, Bengkel/Lab, PIC</td>
                <td>Memantau serapan bahan habis pakai praktik kejuruan tiap jurusan.</td>
            </tr>
            <tr>
                <td><strong>Mutasi &amp; Peminjaman</strong></td>
                <td>Semester, Status, Rentang Tanggal</td>
                <td>Bukti jejak perpindahan barang dan rekap alat terlambat kembali.</td>
            </tr>
            <tr>
                <td><strong>Usulan Penghapusan (RB)</strong></td>
                <td>Ruangan, Sumber Dana, Tahun</td>
                <td>Daftar aset Rusak Berat siap diajukan penghapusannya.</td>
            </tr>
        </tbody>
    </table>

    <h3>7.3 Paket Arsip Semester (.ZIP) — Siap Upload ke Synology Drive</h3>
    <p>
        Pada halaman <strong>Laporan &amp; Ekspor</strong>, setiap laporan dapat diunduh sebagai <strong>PDF</strong> maupun
        <strong>Excel (.XLSX)</strong> dengan penamaan file bersih dan mudah diurutkan. Untuk pengarsipan akhir semester yang praktis,
        klik tombol <strong>Unduh Paket Arsip Semester (ZIP)</strong>. Satu kali unduh menghasilkan struktur folder rapi berikut:
    </p>
    <div class="tree-box">Arsip_ASETRA_Ganjil_2026-2027/
├── 01_KIR_F4_Per_Ruangan/    (PDF KIR F4 seluruh ruangan aktif)
├── 02_Laporan_PDF/           (Inventaris, Pengadaan, ATK, Bahan Praktik, Mutasi)
└── 03_Laporan_Excel/         (Excel .xlsx lengkap beserta rekap Sumber Dana)</div>

    <div class="callout navy">
        <div class="callout-title">Penamaan File Ramah Synology Drive</div>
        Contoh nama file otomatis: <code>KIR_Bengkel-TEI_Ganjil-2026-2027_20261215.pdf</code> dan
        <code>Laporan_Semester_Ganjil-2026-2027_Inventaris-dan-Sumber-Dana.xlsx</code>.
        Petugas cukup mengunggah folder hasil ekstrak langsung ke Synology Drive sekolah agar mudah dibuka kapan saja secara offline.
    </div>

    {{-- =================================================================
         BAB 8 — MANAJEMEN ADMIN, GALERI & BACKUP
    ================================================================= --}}
    <div class="page-break"></div>
    <div class="chapter-header first-on-page">
        <div class="chapter-eyebrow">Bab 8 &bull; Khusus Administrator</div>
        <h2 class="chapter-title">Manajemen Admin, Galeri Dokumentasi &amp; Backup Proxmox</h2>
    </div>

    <p>
        Menu di bawah grup <strong>Data Master &amp; Admin</strong> hanya dapat diakses oleh akun ber-role <strong>Admin</strong>.
        Akun <em>Operator</em> maupun <em>Viewer</em> otomatis diblokir oleh server (HTTP 403).
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:26%;">Menu Admin</th>
                <th style="width:74%;">Fungsi &amp; Cara Penggunaan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Akun Petugas</strong></td>
                <td>Menambah petugas baru, mengaktifkan/menonaktifkan akun pegawai mutasi, mengubah peran, dan mereset kata sandi lupa.</td>
            </tr>
            <tr>
                <td><strong>Sekolah &amp; Kop KIR</strong></td>
                <td>Mengubah nama sekolah, kota, semester aktif, nama &amp; NIP Kepala Sekolah, nama &amp; NIP Pengurus Barang Pembantu, serta mengunggah gambar <strong>Kop Surat resmi</strong> dengan pratinjau langsung.</td>
            </tr>
            <tr>
                <td><strong>Galeri Dokumentasi</strong></td>
                <td>Arsip foto bukti ber-watermark yang tersusun otomatis per <em>Tahun &rarr; Kategori &rarr; Ruangan/Barang</em>. Dilengkapi filter tanggal/petugas dan fitur klik untuk perbesar (<em>lightbox</em>).</td>
            </tr>
            <tr>
                <td><strong>Log Aktivitas (Audit Trail)</strong></td>
                <td>Rekam jejak otomatis siapa melakukan apa dan kapan (tambah barang, pengadaan, mutasi, peminjaman, cetak, ubah data, hapus).</td>
            </tr>
            <tr>
                <td><strong>Backup Sistem (.ZIP)</strong></td>
                <td>Mengunduh <strong>Full Backup ZIP</strong> (gabungan Database SQL + seluruh folder foto galeri, nota, dan kop surat) berstempel waktu, atau opsi unduh database saja.</td>
            </tr>
            <tr>
                <td><strong>Data Master</strong></td>
                <td>Mengelola daftar <em>Kategori Barang</em>, <em>Ruangan/Bengkel/Kelas</em> (beserta nama &amp; NIP penanggung jawab ruang), <em>Sumber Dana</em>, dan <em>Pemasok/Supplier</em>.</td>
            </tr>
        </tbody>
    </table>

    <div class="callout">
        <div class="callout-title">Perintah Otomasi Server Proxmox (Opsional untuk Tim IT Sekolah)</div>
        Untuk backup terjadwal (<em>cron job</em>) di server Linux Proxmox VE menuju folder mount Synology Drive, tim IT dapat menjalankan:
        <br><code>php artisan asetra:backup --output=/mnt/synology/backup-asetra</code>
        <br><code>php artisan asetra:archive-semester "Ganjil 2026/2027" --output=/mnt/synology/arsip-semester</code>
    </div>

    {{-- =================================================================
         BAB 9 — INDEKS VIDEO PANDUAN & FAQ
    ================================================================= --}}
    <div class="page-break"></div>
    <div class="chapter-header first-on-page">
        <div class="chapter-eyebrow">Bab 9 &bull; Pendamping Visual &amp; Solusi Cepat</div>
        <h2 class="chapter-title">Indeks 11 Babak Video Panduan &amp; FAQ Singkat</h2>
    </div>

    <p>
        Buku panduan ini dilengkapi video demo layar penuh <strong>1920&times;1080 (Full HD)</strong> bernama
        <code>02_Video_Panduan_ASETRA_1080p.mp4</code> yang berjalan mulus dengan kursor virtual dan penanda babak otomatis di layar:
    </p>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:10%;" class="text-center">Babak</th>
                <th style="width:36%;">Judul Babak di Video</th>
                <th style="width:54%;">Adegan / Fitur yang Dipraktikkan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center"><strong>01</strong></td>
                <td>Autentikasi Portal Sarpras</td>
                <td>Login menggunakan akun Admin, fitur tampilkan/sembunyikan kata sandi.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>02</strong></td>
                <td>Dashboard &amp; Statistik Inventaris</td>
                <td>Ringkasan KPI kondisi aset, grafik bulanan Chart.js, peringatan stok menipis.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>03</strong></td>
                <td>Tambah Katalog Barang Baru</td>
                <td>Input barang aset baru (<em>Solder Station Digital Hakko FX-888D</em>).</td>
            </tr>
            <tr>
                <td class="text-center"><strong>04</strong></td>
                <td>Transaksi Pengadaan &amp; Unit</td>
                <td>Input nota, unggah foto nota ber-watermark, auto-generate 3 kode unit baru.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>05</strong></td>
                <td>Pengeluaran ATK &amp; Semester</td>
                <td>Catat pengambilan spidol ke kelas <code>X DPIB 1</code> lengkap dengan PIC &amp; semester.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>06</strong></td>
                <td>Mutasi Aset &amp; BAST (PDF)</td>
                <td>Pindah unit antar-bengkel, pilih manual tanpa QR, verifikasi cetak BAST PDF.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>07</strong></td>
                <td>Peminjaman &amp; Pengembalian</td>
                <td>Catat pinjaman multimeter siswa dan proses pengembalian dengan cek kondisi.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>08</strong></td>
                <td>Unit Aset, QR &amp; Stock Opname</td>
                <td>Tampilan detail unit + QR Code lokal opsional dan halaman Stock Opname.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>09</strong></td>
                <td>Cetak KIR F4 &amp; Laporan</td>
                <td>Filter ruangan, verifikasi PDF KIR F4, tab Ketahanan ATK &amp; Rekap Sumber Dana.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>10</strong></td>
                <td>Manajemen Admin &amp; Pratinjau KIR</td>
                <td>Akun Petugas, Kop KIR, Galeri Lightbox, Log Aktivitas, dan Backup Sistem.</td>
            </tr>
            <tr>
                <td class="text-center"><strong>11</strong></td>
                <td>Mode Gelap &amp; Ringkasan Akhir</td>
                <td>Uji transisi Mode Gelap/Terang yang mulus tanpa kedip (zero glitch).</td>
            </tr>
        </tbody>
    </table>

    <h3>9.2 Tanya Jawab Singkat (FAQ)</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:34%;">Pertanyaan Umum</th>
                <th style="width:66%;">Jawaban / Solusi Cepat</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Bagaimana cara memutar file video <code>.mp4</code> ini?</strong></td>
                <td>File sudah menggunakan format universal <strong>MP4 (H.264)</strong> sehingga bisa langsung diputar di <strong>Windows Media Player / Movies &amp; TV</strong>, HP Android/iPhone, <strong>WhatsApp</strong>, Google Chrome/Edge, maupun VLC tanpa perlu aplikasi tambahan atau koneksi internet.</td>
            </tr>
            <tr>
                <td><strong>Petugas lupa kata sandi, apa yang harus dilakukan?</strong></td>
                <td>Hubungi Admin Sarpras sekolah. Admin membuka <strong>Akun Petugas</strong>, lalu memperbarui kata sandi akun tersebut secara langsung.</td>
            </tr>
            <tr>
                <td><strong>Mengapa aset tidak muncul di form ATK &amp; Bahan Keluar?</strong></td>
                <td>Sesuai aturan sistem, menu itu hanya untuk barang habis pakai (<code>ATK</code> &amp; <code>Bahan Praktik</code>). Untuk memindahkan aset, gunakan <strong>Mutasi Aset (BAST)</strong> atau <strong>Peminjaman Alat</strong>.</td>
            </tr>
            <tr>
                <td><strong>Mengapa unit aset tidak bisa dipilih saat Mutasi?</strong></td>
                <td>Kemungkinan besar unit tersebut sedang berstatus <strong>DIPINJAM</strong>. Selesaikan pengembalian terlebih dahulu di menu <strong>Peminjaman Alat</strong>.</td>
            </tr>
            <tr>
                <td><strong>Apakah sekolah wajib memakai Stiker QR sekarang?</strong></td>
                <td><strong>Tidak wajib.</strong> QR adalah fitur opsional untuk masa depan. Seluruh pencatatan, pencarian, mutasi, dan cetak KIR F4 berjalan penuh secara manual.</td>
            </tr>
            <tr>
                <td><strong>Bagaimana jika internet sekolah mati total?</strong></td>
                <td>ASETRA tetap berjalan 100% normal di jaringan lokal (LAN) Proxmox VE karena semua skrip, ikon, grafik, dan QR di-bundle secara lokal di server sekolah.</td>
            </tr>
        </tbody>
    </table>

    <div class="sign-box">
        <table class="sign-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    <strong>Kepala Sekolah {{ $schoolName }}</strong>
                    <div class="sign-spacer"></div>
                    <div class="sign-name">{{ $principalName }}</div>
                    <div>NIP. {{ $principalNip }}</div>
                </td>
                <td>
                    {{ $city }}, {{ $generatedAt }}<br>
                    <strong>Pengurus Barang Pembantu</strong>
                    <div class="sign-spacer"></div>
                    <div class="sign-name">{{ $assetOfficerName }}</div>
                    <div>NIP. {{ $assetOfficerNip }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
