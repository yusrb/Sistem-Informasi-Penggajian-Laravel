<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Denda - Sistem Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .fine {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Laporan Denda Perpustakaan</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Hari Telat</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjaman as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->anggota->user->nama }}</td>
                    <td>{{ $item->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ $item->due_date->format('d M Y') }}</td>
                    <td>{{ $item->days_overdue }} hari</td>
                    <td class="fine">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada denda saat ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top: 20px; font-size: 12px; color: #666;">
        Catatan: Denda dihitung sebesar Rp {{ number_format($finePerDay, 0, ',', '.') }} per hari keterlambatan.
    </div>
</body>
</html>