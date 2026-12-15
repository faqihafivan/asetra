<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Stiker QR Massal (F4)</title>
    <style>
        @page { margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #000; margin: 0; }
        h2 { text-align: center; margin: 0 0 10px 0; font-size: 12px; text-transform: uppercase; }
        table.grid { width: 100%; border-collapse: separate; border-spacing: 4mm; }
        td.cell { width: 48%; border: 1.5px solid #000; border-radius: 4px; padding: 5px; vertical-align: middle; page-break-inside: avoid; }
        table.inner { width: 100%; border-collapse: collapse; }
        .qr-td { width: 66px; text-align: center; border-right: 1px dashed #444; padding-right: 6px; vertical-align: middle; }
        .info-td { padding-left: 8px; vertical-align: top; }
        .school { font-size: 8px; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 2px; margin-bottom: 3px; text-transform: uppercase; }
        .item-name { font-size: 10px; font-weight: bold; margin-bottom: 3px; }
        .code { font-family: monospace; font-size: 9px; background: #000; color: #fff; padding: 1px 4px; display: inline-block; margin-bottom: 3px; }
        .meta { font-size: 8px; color: #222; line-height: 1.3; }
    </style>
</head>
<body>
    <h2>Stiker QR Inventaris Aset — {{ $setting->school_name }}</h2>
    @if($stickers->isEmpty())
        <p style="text-align:center;">Tidak ada unit aset untuk dicetak.</p>
    @else
        <table class="grid">
            @foreach($stickers->chunk(2) as $row)
                <tr>
                    @foreach($row as $sticker)
                        <td class="cell">
                            <table class="inner">
                                <tr>
                                    <td class="qr-td">
                                        <img src="{{ $sticker['qr'] }}" width="58" height="58" alt="QR">
                                        <div style="font-size:7px;font-weight:bold;">ASETRA</div>
                                    </td>
                                    <td class="info-td">
                                        <div class="school">{{ $setting->school_name }}</div>
                                        <div class="item-name">{{ $sticker['unit']->item?->name }}</div>
                                        <div><span class="code">{{ $sticker['unit']->asset_code }}</span></div>
                                        <div class="meta">
                                            Ruang: {{ $sticker['unit']->location?->name }}<br>
                                            Dana: {{ $sticker['unit']->fundingSource?->name ?? '-' }} &bull; Thn {{ $sticker['unit']->purchase_year }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    @endforeach
                    @if($row->count() === 1)
                        <td style="width:48%;"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    @endif
</body>
</html>
