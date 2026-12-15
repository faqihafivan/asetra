<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BAST Mutasi - {{ $bastNumber }}</title>
    <style>
        @page { margin: 15mm 18mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; line-height: 1.45; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
        .header img { max-width: 100%; max-height: 95px; margin-bottom: 6px; }
        .title { font-size: 14px; font-weight: bold; text-decoration: underline; margin-top: 4px; }
        table.items { width: 100%; border-collapse: collapse; margin: 14px 0; font-size: 10px; }
        table.items th, table.items td { border: 1px solid #000; padding: 5px 6px; }
        table.items th { background: #f3f4f6; text-align: center; }
        table.sign { width: 100%; margin-top: 26px; text-align: center; font-size: 10.5px; }
        table.sign td { width: 33.3%; vertical-align: top; }
        .spacer { height: 55px; }
    </style>
</head>
<body>
    @php
        $letterheadSrc = null;
        if ($setting->letterhead_path) {
            $rel = str_replace('storage/', '', $setting->letterhead_path);
            $full = storage_path('app/public/' . $rel);
            if (file_exists($full)) {
                $ext = pathinfo($full, PATHINFO_EXTENSION) ?: 'png';
                $letterheadSrc = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($full));
            }
        }
    @endphp
    <div class="header">
        @if($letterheadSrc)
            <img src="{{ $letterheadSrc }}" alt="Kop Surat">
        @else
            <div style="font-size:14px;font-weight:bold;">{{ strtoupper($setting->school_name) }}</div>
        @endif
        <div class="title">BERITA ACARA SERAH TERIMA MUTASI BARANG (BAST)</div>
        <div>Nomor: <strong>{{ $bastNumber }}</strong></div>
    </div>

    <p>
        Pada hari ini, tanggal <strong>{{ $first->mutation_date?->translatedFormat('d F Y') ?? date('d F Y') }}</strong>,
        telah dilakukan serah terima / mutasi aset milik <strong>{{ $setting->school_name }}</strong>
        dari ruangan <strong>{{ $first->fromLocation?->name }}</strong> ke ruangan <strong>{{ $first->toLocation?->name }}</strong>
        dengan rincian sebagai berikut:
    </p>

    <table class="items">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="22%">Kode Unit Aset</th>
                <th width="28%">Nama Barang &amp; Merek</th>
                <th width="13%">Sumber Dana</th>
                <th width="10%">Kondisi</th>
                <th width="22%">Ruangan Asal &rarr; Tujuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mutations as $i => $m)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td style="font-family:monospace;">{{ $m->assetUnit?->asset_code }}</td>
                    <td>{{ $m->assetUnit?->item?->name }} ({{ $m->assetUnit?->item?->brand ?: '-' }})</td>
                    <td style="text-align:center;">{{ $m->assetUnit?->fundingSource?->name ?? '-' }}</td>
                    <td style="text-align:center;">{{ $m->assetUnit?->condition }}</td>
                    <td>{{ $m->fromLocation?->name }} &rarr; {{ $m->toLocation?->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($first->reason)
        <p><strong>Keterangan / Alasan:</strong> {{ $first->reason }}</p>
    @endif

    <table class="sign">
        <tr>
            <td>
                Pihak Yang Menyerahkan,<br>Petugas Sarpras / Gudang
                <div class="spacer"></div>
                <strong><u>{{ $first->creator?->name ?? '-' }}</u></strong>
            </td>
            <td>
                Mengetahui,<br>Pengurus Barang Pembantu
                <div class="spacer"></div>
                <strong><u>{{ $setting->asset_officer_name }}</u></strong><br>
                NIP. {{ $setting->asset_officer_nip ?: '-' }}
            </td>
            <td>
                {{ $setting->city }}, {{ $first->mutation_date?->format('d/m/Y') }}<br>
                Pihak Yang Menerima ({{ $first->toLocation?->name }})
                <div class="spacer"></div>
                <strong><u>{{ $first->pic_name }}</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>
