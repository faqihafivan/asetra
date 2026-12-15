<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Inventaris Ruang (KIR) - {{ $setting->school_name }}</title>
    <style>
        @page { margin: 10mm 12mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #000; margin: 0; }
        .sheet { page-break-after: always; }
        .sheet:last-child { page-break-after: auto; }
        .kop { text-align: center; margin-bottom: 6px; }
        .kop img { max-width: 100%; max-height: 85px; }
        .kop-text { border-bottom: 2px solid #000; padding-bottom: 4px; margin-bottom: 6px; text-align: center; }
        .title { text-align: center; font-size: 12px; font-weight: bold; margin: 4px 0 2px 0; text-transform: uppercase; }
        .subtitle { font-size: 10px; font-weight: bold; margin-bottom: 6px; text-transform: uppercase; }
        table.kir { width: 100%; border-collapse: collapse; font-size: 8.5px; }
        table.kir thead { display: table-header-group; }
        table.kir tfoot { display: table-row-group; }
        table.kir tr { page-break-inside: avoid; break-inside: avoid; }
        table.kir th, table.kir td { border: 1px solid #000; padding: 3px 4px; vertical-align: middle; }
        table.kir th { background-color: #e5e7eb; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mobiler-row td { background-color: #f3f4f6; font-weight: bold; text-align: left; padding-left: 8px; letter-spacing: 0.5px; }
        .total-row td { background-color: #f9fafb; font-weight: bold; }
        .sign-wrapper { page-break-inside: avoid; break-inside: avoid; }
        table.sign { width: 100%; margin-top: 14px; font-size: 9.5px; text-align: center; page-break-inside: avoid; break-inside: avoid; }
        table.sign td { width: 33.33%; vertical-align: top; }
        .spacer { height: 48px; }
    </style>
</head>
<body>
@foreach($sheets as $sheet)
    <div class="sheet">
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

        <div class="title">KARTU INVENTARIS RUANG (KIR)</div>
        <div class="subtitle">RUANG : {{ strtoupper($sheet['location']->name) }}</div>

        <table class="kir">
            <thead>
                <tr>
                    <th rowspan="2" width="3%">NO</th>
                    <th rowspan="2" width="15%">JENIS BARANG /<br>NAMA BARANG</th>
                    <th colspan="2" width="13%">MEREK / MODEL</th>
                    <th rowspan="2" width="8%">NO. SERI /<br>PABRIK</th>
                    <th rowspan="2" width="7%">UKURAN</th>
                    <th rowspan="2" width="7%">BAHAN</th>
                    <th rowspan="2" width="5%">TAHUN<br>BELI</th>
                    <th rowspan="2" width="14%">NO. KODE BARANG</th>
                    <th colspan="2" width="8%">JUMLAH BARANG /<br>REGISTER</th>
                    <th rowspan="2" width="9%">HARGA BELI /<br>PEROLEHAN (Rp)</th>
                    <th colspan="3" width="9%">KEADAAN BARANG</th>
                    <th rowspan="2" width="10%">KET</th>
                </tr>
                <tr>
                    <th>MEREK</th>
                    <th>MODEL</th>
                    <th>JML</th>
                    <th>SAT</th>
                    <th>B</th>
                    <th>KB</th>
                    <th>RB</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sheet['utamaRows'] as $idx => $row)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $row['name'] }}</td>
                        <td>{{ $row['brand'] }}</td>
                        <td>{{ $row['model_type'] }}</td>
                        <td class="text-center">{{ $row['serial_number'] }}</td>
                        <td class="text-center">{{ $row['size'] }}</td>
                        <td class="text-center">{{ $row['material'] }}</td>
                        <td class="text-center">{{ $row['purchase_year'] }}</td>
                        <td style="font-family:monospace;font-size:7.5px;">{{ $row['asset_code'] }}</td>
                        <td class="text-center">{{ $row['quantity'] }}</td>
                        <td class="text-center">{{ $row['unit'] }}</td>
                        <td class="text-right">{{ number_format($row['total_price'], 0, ',', '.') }}</td>
                        <td class="text-center">{{ $row['count_b'] ?: '' }}</td>
                        <td class="text-center">{{ $row['count_kb'] ?: '' }}</td>
                        <td class="text-center">{{ $row['count_rb'] ?: '' }}</td>
                        <td>{{ $row['ket'] }}</td>
                    </tr>
                @empty
                    @if($sheet['mobilerRows']->isEmpty())
                        <tr>
                            <td colspan="16" class="text-center" style="padding:14px;">Belum ada data aset inventaris pada ruangan ini.</td>
                        </tr>
                    @endif
                @endforelse

                @if($sheet['mobilerRows']->isNotEmpty())
                    <tr class="mobiler-row">
                        <td colspan="16">MOBILER</td>
                    </tr>
                    @foreach($sheet['mobilerRows'] as $mIdx => $row)
                        <tr>
                            <td class="text-center">{{ $mIdx + 1 }}</td>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ $row['brand'] }}</td>
                            <td>{{ $row['model_type'] }}</td>
                            <td class="text-center">{{ $row['serial_number'] }}</td>
                            <td class="text-center">{{ $row['size'] }}</td>
                            <td class="text-center">{{ $row['material'] }}</td>
                            <td class="text-center">{{ $row['purchase_year'] }}</td>
                            <td style="font-family:monospace;font-size:7.5px;">{{ $row['asset_code'] }}</td>
                            <td class="text-center">{{ $row['quantity'] }}</td>
                            <td class="text-center">{{ $row['unit'] }}</td>
                            <td class="text-right">{{ number_format($row['total_price'], 0, ',', '.') }}</td>
                            <td class="text-center">{{ $row['count_b'] ?: '' }}</td>
                            <td class="text-center">{{ $row['count_kb'] ?: '' }}</td>
                            <td class="text-center">{{ $row['count_rb'] ?: '' }}</td>
                            <td>{{ $row['ket'] }}</td>
                        </tr>
                    @endforeach
                @endif

                <tr class="total-row">
                    <td colspan="9" class="text-right">Total</td>
                    <td class="text-center">{{ $sheet['totalQty'] }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($sheet['totalPrice'], 0, ',', '.') }}</td>
                    <td class="text-center">{{ $sheet['totalB'] }}</td>
                    <td class="text-center">{{ $sheet['totalKB'] }}</td>
                    <td class="text-center">{{ $sheet['totalRB'] }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="sign-wrapper">
        <table class="sign">
            <tr>
                <td>
                    Mengetahui,<br>
                    Kepala Sekolah
                    <div class="spacer"></div>
                    <strong><u>{{ $setting->principal_name }}</u></strong><br>
                    NIP. {{ $setting->principal_nip ?: '-' }}
                </td>
                <td>
                    <br>
                    PENGURUS BARANG PEMBANTU,
                    <div class="spacer"></div>
                    <strong><u>{{ $setting->asset_officer_name }}</u></strong><br>
                    NIP. {{ $setting->asset_officer_nip ?: '-' }}
                </td>
                <td>
                    {{ strtoupper($setting->city) }}, {{ $printDate }}<br>
                    PENANGGUNG JAWAB RUANGAN
                    <div class="spacer"></div>
                    <strong><u>{{ $sheet['location']->pic_name ?: '-' }}</u></strong><br>
                    NIP. {{ $sheet['location']->pic_nip ?: '-' }}
                </td>
            </tr>
        </table>
        </div>
    </div>
@endforeach
</body>
</html>
