<!DOCTYPE html>
<html>
<head>
    <title>Laporan Donasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .total-row { background-color: #e6e6e6; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN PEMASUKAN DONASI</h1>
        <p>Periode: {{ $startDate }} s/d {{ $endDate }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Donatur</th>
                <th>Campaign</th>
                <th>Bank</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($donations as $donasi)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $donasi->created_at->format('d/m/Y') }}</td>
                <td>{{ $donasi->donor_name }}</td>
                <td>{{ Str::limit($donasi->campaign->title ?? 'Donasi Umum', 30) }}</td>
                <td>{{ $donasi->bank_name }}</td>
                <td class="text-right">Rp {{ number_format($donasi->amount, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data.</td>
            </tr>
            @endforelse
            
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PEMASUKAN</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>