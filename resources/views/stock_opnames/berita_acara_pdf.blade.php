<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Stock Opname - {{ $stockOpname->opname_number }}</title>
    <style>
        @page { margin: 14mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #000; line-height: 1.4; }
        .kop { text-align: center; margin-bottom: 8px; }
        .kop img { max-width: 100%; max-height: 85px; }
        .kop-text { border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 8px; text-align: center; }
        h2 { text-align: center; margin: 6px 0 2px 0; font-size: 13px; text-transform: uppercase; }
        .sub { text-align: center; font-size: 10px; margin-bottom: 10px; }
        table.meta { width: 100%; margin-bottom: 10px; font-size: 9.5px; }
        table.grid { width: 100%; border-collapse: collapse; font-size: 9px; }
        table.grid thead { display: table-header-group; }
        table.grid tr { page-break-inside: avoid; break-inside: avoid; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 4px 5px; }
        table.grid th { background: #e5e7eb; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .sign-wrapper { page-break-inside: avoid; break-inside: avoid; margin-top: 20px; }
        table.sign { width: 100%; text-align: center; font-size: 9.5px; }
        table.sign td { width: 33.33%; vertical-align: top; }
        .spacer { height: 48px; }
    </style>
</head>
<body>
    <div class="kop">
        @if($letterheadBase64)
            <img src="{{ $letterheadBase64 }}" alt="Kop Surat">
        @else
            <div class="kop-text">
                <div style="font-size:11px;font-weight:bold;">PEMERINTAH PROVINSI SULAWESI TENGAH — DINAS PENDIDIKAN</div>
                <div style="font-size:14px;font-weight:bold;">{{ strtoupper($setting->school_name) }}</div>
            </div>
        @endif
    </div>

    <h2>BERITA ACARA PEMERIKSAAN FISIK (STOCK OPNAME)</h2>
    <div class="sub">Nomor: <strong>{{ $stockOpname->opname_number }}</strong> &bull; Status: {{ strtoupper($stockOpname->status) }}</div>

    <table class="meta">
        <tr>
            <td width="18%"><strong>Ruangan / Lokasi</strong></td><td width="32%">: {{ $stockOpname->location?->name }}</td>
            <td width="18%"><strong>Tanggal Audit</strong></td><td width="32%">: {{ $stockOpname->opname_date?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Semester</strong></td><td>: {{ $stockOpname->semester }}</td>
            <td><strong>Petugas Audit</strong></td><td>: {{ $stockOpname->creator?->name ?? '-' }}</td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="22%">Kode Unit Aset</th>
                <th width="26%">Nama Barang</th>
                <th width="11%">Kondisi Awal</th>
                <th width="14%">Status Fisik</th>
                <th width="11%">Kondisi Aktual</th>
                <th width="12%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockOpname->items as $i => $line)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td style="font-family:monospace;">{{ $line->assetUnit?->asset_code }}</td>
                    <td>{{ $line->assetUnit?->item?->name }}</td>
                    <td class="text-center">{{ $line->expected_condition }}</td>
                    <td class="text-center">{{ $line->found_status === 'ada' ? 'Ada' : 'Tidak Ditemukan' }}</td>
                    <td class="text-center"><strong>{{ $line->actual_condition }}</strong></td>
                    <td>{{ $line->notes ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sign-wrapper">
        <table class="sign">
            <tr>
                <td>
                    Mengetahui,<br>Kepala Sekolah
                    <div class="spacer"></div>
                    <strong><u>{{ $setting->principal_name }}</u></strong><br>
                    NIP. {{ $setting->principal_nip ?: '-' }}
                </td>
                <td>
                    <br>Pengurus Barang Pembantu,
                    <div class="spacer"></div>
                    <strong><u>{{ $setting->asset_officer_name }}</u></strong><br>
                    NIP. {{ $setting->asset_officer_nip ?: '-' }}
                </td>
                <td>
                    {{ strtoupper($setting->city) }}, {{ $printDate }}<br>
                    Penanggung Jawab Ruangan
                    <div class="spacer"></div>
                    <strong><u>{{ $stockOpname->location?->pic_name ?: '-' }}</u></strong><br>
                    NIP. {{ $stockOpname->location?->pic_nip ?: '-' }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
