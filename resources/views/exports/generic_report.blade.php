<table>
    <thead>
        <tr>
            @if($type === 'assets' || $type === 'disposals')
                <th>No</th><th>Kode Unit</th><th>Nama Barang</th><th>Ruangan</th><th>Sumber Dana</th><th>Tahun</th><th>Harga</th><th>Kondisi</th><th>Status</th>
            @elseif($type === 'atk_semester')
                <th>No</th><th>Tanggal</th><th>Semester</th><th>Kelas/Ruangan</th><th>Barang ATK</th><th>Sumber Dana</th><th>Jumlah</th><th>Ketahanan (Hari)</th><th>Pengambil</th><th>Petugas</th>
            @elseif($type === 'bahan_praktik')
                <th>No</th><th>Tanggal</th><th>Bengkel/Lab</th><th>Bahan Praktik</th><th>Sumber Dana</th><th>Jumlah</th><th>PIC</th><th>Petugas</th>
            @elseif($type === 'mutations')
                <th>No</th><th>No. BAST</th><th>Tanggal</th><th>Kode Unit</th><th>Barang</th><th>Sumber Dana</th><th>Dari Ruangan</th><th>Ke Ruangan</th><th>Penerima</th>
            @else
                <th>No</th><th>No. Pinjam</th><th>Kode Unit</th><th>Alat</th><th>Sumber Dana</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Batas</th><th>Status</th><th>Kondisi Kembali</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($data as $i => $row)
            <tr>
                @if($type === 'assets' || $type === 'disposals')
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->asset_code }}</td>
                    <td>{{ $row->item?->name }}</td>
                    <td>{{ $row->location?->name }}</td>
                    <td>{{ $row->fundingSource?->name ?? '-' }}</td>
                    <td>{{ $row->purchase_year }}</td>
                    <td>{{ $row->unit_price }}</td>
                    <td>{{ $row->condition }}</td>
                    <td>{{ $row->availability_status }}</td>
                @elseif($type === 'atk_semester')
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->date }}</td>
                    <td>{{ $row->semester }}</td>
                    <td>{{ $row->location?->name ?? $row->destination }}</td>
                    <td>{{ $row->item?->name }}</td>
                    <td>{{ $row->resolved_funding_source ?? 'Tidak Tercatat' }}</td>
                    <td>{{ $row->quantity }} {{ $row->item?->unit }}</td>
                    <td>{{ $row->interval_days !== null ? $row->interval_days . ' hari' : 'Pengambilan pertama' }}</td>
                    <td>{{ $row->pic }}</td>
                    <td>{{ $row->creator?->name }}</td>
                @elseif($type === 'bahan_praktik')
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->date }}</td>
                    <td>{{ $row->location?->name ?? $row->destination }}</td>
                    <td>{{ $row->item?->name }}</td>
                    <td>{{ $row->resolved_funding_source ?? 'Tidak Tercatat' }}</td>
                    <td>{{ $row->quantity }} {{ $row->item?->unit }}</td>
                    <td>{{ $row->pic }}</td>
                    <td>{{ $row->creator?->name }}</td>
                @elseif($type === 'mutations')
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->bast_number }}</td>
                    <td>{{ $row->mutation_date?->format('Y-m-d') }}</td>
                    <td>{{ $row->assetUnit?->asset_code }}</td>
                    <td>{{ $row->assetUnit?->item?->name }}</td>
                    <td>{{ $row->assetUnit?->fundingSource?->name ?? '-' }}</td>
                    <td>{{ $row->fromLocation?->name }}</td>
                    <td>{{ $row->toLocation?->name }}</td>
                    <td>{{ $row->pic_name }}</td>
                @else
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->loan_number }}</td>
                    <td>{{ $row->assetUnit?->asset_code }}</td>
                    <td>{{ $row->assetUnit?->item?->name }}</td>
                    <td>{{ $row->assetUnit?->fundingSource?->name ?? '-' }}</td>
                    <td>{{ $row->borrower_name }}</td>
                    <td>{{ $row->loan_date?->format('Y-m-d') }}</td>
                    <td>{{ $row->due_date?->format('Y-m-d') }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->condition_after ?? '-' }}</td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>

@if(isset($fundingSummary) && $fundingSummary->isNotEmpty())
    <div style="margin-top: 14px; page-break-inside: avoid; break-inside: avoid;">
        <strong style="display: block; margin-bottom: 6px; font-size: 10px;">Rekapitulasi Total per Sumber Dana</strong>
        <table style="width: 60%;">
            <thead>
                <tr>
                    <th>Sumber Dana</th>
                    <th>Jumlah Baris/Unit</th>
                    <th>Total Qty</th>
                    <th>Total Nilai (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fundingSummary as $fsRow)
                    <tr>
                        <td>{{ $fsRow['name'] }}</td>
                        <td style="text-align: center;">{{ $fsRow['rows_count'] }}</td>
                        <td style="text-align: center;">{{ $fsRow['total_qty'] }}</td>
                        <td style="text-align: right;">{{ number_format($fsRow['total_value'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
