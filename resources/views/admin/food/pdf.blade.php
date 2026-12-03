<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Food</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .gambar {
            width: 65px;
            height: 50px;
        }

        .gambar img {
            width: 60px;
            height: 45px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA FOOD</h2>
    <p>Soope Food</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Makanan</th>
                <th>Gambar</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($foods as $food)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $food->nama }}</td>

                    <td class="gambar center">
                        @php
                            $imagePath = str_starts_with($food->gambar, 'foods/')
                                ? storage_path('app/public/'.$food->gambar)
                                : public_path('images/'.$food->gambar);
                        @endphp

                        @if(file_exists($imagePath))
                            <img src="{{ $imagePath }}">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $food->kategori }}</td>
                    <td>Rp {{ number_format($food->harga, 0, ',', '.') }}</td>
                    <td>{{ $food->deskripsi }}</td>
                    <td>{{ $food->status }}</td>
                    <td>{{ $food->created_at->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="center">
                        Belum ada data Food.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
