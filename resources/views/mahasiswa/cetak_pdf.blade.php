<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mahasiswa</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            color: #333;
            margin: 30px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        p.subtitle {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px 6px;
            text-align: center;
            word-wrap: break-word;
        }

        th {
            background-color: #f7f7f7;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        tr:hover {
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <p class="subtitle">Laporan lengkap daftar mahasiswa terdaftar</p>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 150px;">Nama</th>
                <th style="width: 100px;">NIM</th>
                <th style="width: 180px;">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswa as $index => $mhs)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d F Y, H:i') }}
    </div>
</body>
</html>