<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Peminjaman - {{ $assetLoan->loan_number }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; }
        .box { border: 1.5px solid #000; padding: 14px; }
        h2 { margin: 0 0 4px 0; font-size: 14px; text-align: center; text-transform: uppercase; }
        .sub { text-align: center; font-size: 10px; margin-bottom: 12px; border-bottom: 1px solid #000; padding-bottom: 6px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.info td { padding: 4px 2px; vertical-align: top; }
        table.sign { width: 100%; margin-top: 28px; text-align: center; }
        table.sign td { width: 50%; }
    </style>
</head>
<body>
    <div class="box">
        <h2>{{ $setting->school_name }}</h2>
        <div class="sub">BUKTI PEMINJAMAN ALAT / INVENTARIS &bull; NO: <strong>{{ $assetLoan->loan_number }}</strong></div>

        <table class="info">
            <tr><td width="35%"><strong>Kode Unit Aset</strong></td><td>: {{ $assetLoan->assetUnit?->asset_code }}</td></tr>
            <tr><td><strong>Nama Alat</strong></td><td>: {{ $assetLoan->assetUnit?->item?->name }} ({{ $assetLoan->assetUnit?->item?->brand ?: '-' }})</td></tr>
            <tr><td><strong>Lokasi Asal</strong></td><td>: {{ $assetLoan->assetUnit?->location?->name }}</td></tr>
            <tr><td><strong>Peminjam</strong></td><td>: {{ $assetLoan->borrower_name }} ({{ $assetLoan->borrower_unit ?: '-' }})</td></tr>
            <tr><td><strong>Tanggal Pinjam</strong></td><td>: {{ $assetLoan->loan_date?->format('d/m/Y') }}</td></tr>
            <tr><td><strong>Batas Pengembalian</strong></td><td>: {{ $assetLoan->due_date?->format('d/m/Y') }}</td></tr>
            <tr><td><strong>Kondisi Awal</strong></td><td>: {{ $assetLoan->condition_before }}</td></tr>
            <tr><td><strong>Keperluan</strong></td><td>: {{ $assetLoan->purpose ?: '-' }}</td></tr>
            <tr><td><strong>Status Saat Ini</strong></td><td>: {{ strtoupper($assetLoan->status) }}</td></tr>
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
