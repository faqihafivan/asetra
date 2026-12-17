<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Peminjaman - {{ $assetLoan->loan_number }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10.5px; color: #000; }
        .box { border: 1.5px solid #000; padding: 14px; }
        h2 { margin: 0 0 4px 0; font-size: 14px; text-align: center; text-transform: uppercase; }
        .sub { text-align: center; font-size: 10px; margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 6px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.info td { padding: 3px 2px; vertical-align: top; }
        table.tools { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 9.5px; }
        table.tools th, table.tools td { border: 1px solid #000; padding: 4px 5px; }
        table.tools th { background: #e5e7eb; text-align: center; font-weight: bold; }
        table.sign { width: 100%; margin-top: 22px; text-align: center; page-break-inside: avoid; }
        table.sign td { width: 50%; }
    </style>
</head>
<body>
    <div class="box">
        <h2>{{ $setting->school_name }}</h2>
        <div class="sub">BUKTI PEMINJAMAN ALAT / INVENTARIS &bull; NO: <strong>{{ $assetLoan->loan_number }}</strong></div>

        <table class="info">
            <tr><td width="35%"><strong>Peminjam</strong></td><td>: {{ $assetLoan->borrower_name }} ({{ $assetLoan->borrower_unit ?: '-' }})</td></tr>
            <tr><td><strong>Tanggal Pinjam</strong></td><td>: {{ $assetLoan->loan_date?->format('d/m/Y') }}</td></tr>
            <tr><td><strong>Batas Pengembalian</strong></td><td>: {{ $assetLoan->due_date?->format('d/m/Y') }}</td></tr>
            <tr><td><strong>Keperluan</strong></td><td>: {{ $assetLoan->purpose ?: '-' }}</td></tr>
        </table>

        <table class="tools">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="30%">Kode Unit Aset</th>
                    <th width="32%">Nama Alat</th>
                    <th width="20%">Lokasi Asal</th>
                    <th width="12%">Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @foreach(($loans ?? collect([$assetLoan])) as $idx => $itemLoan)
                    <tr>
                        <td style="text-align:center;">{{ $idx + 1 }}</td>
                        <td style="font-family:monospace;">{{ $itemLoan->assetUnit?->asset_code }}</td>
                        <td>{{ $itemLoan->assetUnit?->item?->name }} ({{ $itemLoan->assetUnit?->item?->brand ?: '-' }})</td>
                        <td>{{ $itemLoan->assetUnit?->location?->name }}</td>
                        <td style="text-align:center;">{{ $itemLoan->condition_before }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="sign">
            <tr>
                <td>
                    Petugas Sarpras,<br><br><br><br>
                    <strong><u>{{ $assetLoan->creator?->name ?? '-' }}</u></strong>
                </td>
                <td>
                    Peminjam,<br><br><br><br>
                    <strong><u>{{ $assetLoan->borrower_name }}</u></strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
