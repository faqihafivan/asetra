<table>
    @if(!empty($semester))
        <thead>
            <tr>
                <th colspan="9" style="font-weight: bold;">Periode Semester: {{ $semester }}</th>
            </tr>
        </thead>
    @endif
    <thead>
        <tr>
            <th style="font-weight: bold; background-color: #dbeafe; text-align: center;">No</th>
            <th style="font-weight: bold; background-color: #dbeafe;">No Pengadaan</th>
            <th style="font-weight: bold; background-color: #dbeafe;">Tanggal</th>
            <th style="font-weight: bold; background-color: #dbeafe;">Supplier</th>
            <th style="font-weight: bold; background-color: #dbeafe;">No Nota / Kwitansi</th>
            <th style="font-weight: bold; background-color: #dbeafe;">Sumber Dana</th>
            <th style="font-weight: bold; background-color: #dbeafe; text-align: right;">Total Belanja (Rp)</th>
            <th style="font-weight: bold; background-color: #dbeafe;">Pencatat / Operator</th>
            <th style="font-weight: bold; background-color: #dbeafe;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($procurements as $index => $proc)
            @php
                $fundingLabels = $proc->items->pluck('fundingSource.name')->filter()->unique()->values();
                $fundingDisplay = $fundingLabels->isNotEmpty()
                    ? $fundingLabels->implode(', ')
                    : ($proc->fundingSource?->name ?? '-');
            @endphp
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $proc->number }}</td>
                <td>{{ date('Y-m-d', strtotime($proc->date)) }}</td>
                <td>{{ $proc->supplier?->name ?? '-' }}</td>
                <td>{{ $proc->invoice_number }}</td>
                <td>{{ $fundingDisplay }}</td>
                <td style="text-align: right;">{{ $proc->total_price }}</td>
                <td>{{ $proc->creator?->name ?? '-' }}</td>
                <td>{{ $proc->description ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
    @if(isset($fundingSummary) && $fundingSummary->isNotEmpty())
        <tbody>
            <tr><td colspan="9"></td></tr>
            <tr>
                <th colspan="4" style="font-weight: bold; background-color: #e2e8f0;">Rekapitulasi Total per Sumber Dana</th>
            </tr>
            <tr>
                <th style="font-weight: bold; background-color: #f1f5f9;">Sumber Dana</th>
                <th style="font-weight: bold; background-color: #f1f5f9;">Jumlah Baris</th>
                <th style="font-weight: bold; background-color: #f1f5f9;">Total Qty</th>
                <th style="font-weight: bold; background-color: #f1f5f9;">Total Nilai (Rp)</th>
            </tr>
            @foreach($fundingSummary as $fsRow)
                <tr>
                    <td>{{ $fsRow['name'] }}</td>
                    <td>{{ $fsRow['rows_count'] }}</td>
                    <td>{{ $fsRow['total_qty'] }}</td>
                    <td>{{ $fsRow['total_value'] }}</td>
                </tr>
            @endforeach
        </tbody>
    @endif
</table>
