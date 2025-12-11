<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Berita</title>
    <style>
        body { font-family: sans-serif; }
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
            font-size: 12px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        h2 { text-align: center; margin-bottom: 5px; }
        .meta { text-align: center; font-size: 12px; margin-bottom: 20px; }
        .tgl { text-align: right; font-size: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>Laporan Daftar Berita</h2>
    <div class="meta">Portal Berita Sekolah/Instansi</div>
    <div class="tgl">Dicetak pada: {{ date('d-m-Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 40%">Judul Berita</th>
                <th style="width: 25%">Kategori</th>
                <th style="width: 30%">Tanggal Publikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($berita as $item)
                <tr>
                    <td style="text-align: center">{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategori->nama ?? 'Tanpa Kategori' }}</td>
                    <td style="text-align: center">{{ $item->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>