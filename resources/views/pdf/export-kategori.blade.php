<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Kategori</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
        .tgl {
            text-align: right;
            font-size: 12px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <h2>Laporan Daftar Kategori</h2>
    <div class="tgl">Dicetak pada: {{ date('d-m-Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%">No</th>
                <th>Nama</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $item)
                <tr>
                    <td style="text-align: center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>