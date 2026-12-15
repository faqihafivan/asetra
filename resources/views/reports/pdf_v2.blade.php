<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 12mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5px; color: #000; }
        h2 { margin: 0 0 4px 0; text-align: center; text-transform: uppercase; font-size: 13px; }
        .sub { text-align: center; font-size: 10px; margin-bottom: 12px; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; break-inside: avoid; }
        th, td { border: 1px solid #000; padding: 4px 6px; }
        th { background: #e5e7eb; text-align: center; font-weight: bold; }
        .sign { margin-top: 22px; text-align: right; font-size: 10px; page-break-inside: avoid; break-inside: avoid; }
    </style>
</head>
<body>
    <h2>{{ $title }}</h2>
    <div class="sub">
        {{ $setting->school_name }}
        @if(!empty($filter['semester']))
            &bull; Semester: {{ $filter['semester'] }}
        @endif
        &bull; Dicetak tanggal: {{ $date }}
    </div>

    @include('exports.generic_report', [
        'type' => $type,
        'data' => $data,
        'filter' => $filter,
        'fundingSummary' => $fundingSummary ?? collect(),
    ])

    <div class="sign">
        {{ $setting->city }}, {{ $date }}<br>
        Pengurus Barang Pembantu,<br><br><br><br>
        <strong><u>{{ $setting->asset_officer_name }}</u></strong><br>
        NIP. {{ $setting->asset_officer_nip ?: '-' }}
    </div>
</body>
</html>
