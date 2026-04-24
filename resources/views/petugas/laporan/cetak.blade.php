<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        h2 { text-align: center; text-transform: uppercase; margin-bottom: 5px; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <h2>Laporan Peminjaman Alat</h2>
    <p class="text-center">Tanggal Cetak: {{ date('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Denda</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @php $totalDenda = 0; @endphp
            @foreach($laporan as $row)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $row->user->username ?? '-' }}</td>
                <td>{{ $row->alat->nama_alat ?? '-' }}</td>
                <td>Rp{{ number_format($row->denda, 0, ',', '.') }}</td>
                <td class="text-center">{{ $row->updated_at->format('d/m/Y') }}</td>
            </tr>
            @php $totalDenda += $row->denda; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">Total Pendapatan Denda :</th>
                <th colspan="2">Rp{{ number_format($totalDenda, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->username ?? 'Petugas' }}</p>
    </div>

    <script>
        window.onafterprint = function () {
            window.history.back();
        };
    </script>
</body>
</html>
