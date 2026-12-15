<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Stiker Label KIR - {{ $assetUnit->asset_code }}</title>
    <style>
        @page { size: 80mm 40mm; margin: 0; }
        body { font-family: 'Courier New', Courier, monospace; margin: 0; padding: 12px; background: #fff; color: #000; }
        .no-print { margin-bottom: 12px; display: flex; gap: 8px; }
        .btn { padding: 7px 14px; background: #2563eb; color: #fff; border: none; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; }
        .sticker { width: 80mm; height: 40mm; border: 2px solid #000; border-radius: 6px; padding: 5px; box-sizing: border-box; display: flex; align-items: center; }
        .qr-box { width: 25mm; border-right: 1px dashed #000; padding-right: 5px; text-align: center; }
        .qr-box img { width: 64px; height: 64px; }
        .info { flex: 1; padding-left: 7px; font-size: 9px; display: flex; flex-direction: column; justify-content: space-between; height: 100%; }
        .school { font-size: 8px; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 2px; text-transform: uppercase; }
        .name { font-size: 10px; font-weight: bold; margin: 3px 0; line-height: 1.2; }
        .code { font-size: 8.5px; background: #000; color: #fff; padding: 1px 4px; display: inline-block; font-weight: bold; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak Label 80×40mm</button>
    </div>
    <div class="sticker">
        <div class="qr-box">
            <img src="{{ $qrCodeDataUri }}" alt="QR">
            <div style="font-size:8px;font-weight:bold;margin-top:2px;">ASETRA</div>
        </div>
        <div class="info">
            <div class="school">{{ $setting->school_name }}</div>
            <div class="name">{{ $assetUnit->item?->name }}</div>
            <div><span class="code">{{ $assetUnit->asset_code }}</span></div>
            <div style="font-size:8px;line-height:1.3;">
                Ruang: {{ $assetUnit->location?->name }}<br>
                Dana: {{ $assetUnit->fundingSource?->name ?? '-' }} ({{ $assetUnit->purchase_year }})
            </div>
        </div>
    </div>
</body>
</html>
