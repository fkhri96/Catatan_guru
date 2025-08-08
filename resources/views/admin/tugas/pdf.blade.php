<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tugas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2, p {
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .info {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background-color: #eee;
        }

        td {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Data Tugas</h2>
    <p class="info">
        Tanggal: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y') }} |
        Pukul: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th width="20">No</th>
                <th width="20">Nama</th>
                <th width="20" class="text-left">Tugas</th>
                <th width="20">Tanggal Mulai</th>
                <th width="20">Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tugas as $index => $item)
            <tr>
                <td width="20">{{ $index + 1 }}</td>
                <td width="20" class="text-left">{{ $item->user->nama }}</td>
                <td width="20" class="text-left">{{ $item->tugas }}</td>
                <td width="20">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}</td>
                <td width="20">{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
