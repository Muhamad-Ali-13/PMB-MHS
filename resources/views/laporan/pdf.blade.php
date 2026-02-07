<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .info {
            margin-bottom: 10px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #1e293b;
            color: white;
            padding: 6px;
            text-align: left;
        }

        td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        .total-row {
            font-weight: bold;
            background: #f1f5f9;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN PEMBAYARAN PMB</h2>
    <div class="info">
        Dicetak pada: {{ now()->format('d M Y H:i') }}
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Fakultas</th>
            <th>Nominal</th>
            <th>Status</th>
            <th>Validator</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row->nama_lengkap }}</td>
            <td>{{ $row->programStudi->nama_prodi }}</td>
            <td>{{ $row->fakultas->nama_fakultas }}</td>
            <td>
                Rp {{ number_format($row->jumlah_pembayaran, 0, ',', '.') }}
            </td>
            <td>{{ strtoupper($row->status) }}</td>
            <td>{{ $row->validator->email ?? '-' }}</td>
            <td>{{ $row->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="3">TOTAL</td>
            <td colspan="4">
                Rp {{ number_format($total, 0, ',', '.') }}
            </td>
        </tr>
    </tbody>
</table>

<div class="footer">
    © {{ date('Y') }} Sistem PMB
</div>

</body>
</html>
