<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Food - Admin Soope Food</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Food</h2>
            <p>Kelola data makanan Soope Food.</p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('admin.food.create') }}" class="btn btn-primary">
                Tambah Makanan
            </a>

            <a href="{{ route('admin.food.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Cetak PDF
            </a>

            <a href="{{ route('admin.food.create') }}" class="btn btn-primary">
                Tambah Food
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Makanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($foods as $food)
                            <tr>
                                <td>{{ $loop->iteration + $foods->firstItem() - 1 }}</td>

                                <td>
                                    @if(str_starts_with($food->gambar, 'foods/'))
                                        <img src="{{ asset('storage/'.$food->gambar) }}"
                                             width="70" height="60"
                                             style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('images/'.$food->gambar) }}"
                                             width="70" height="60"
                                             style="object-fit: cover;">
                                    @endif
                                </td>

                                <td>{{ $food->nama }}</td>
                                <td>{{ $food->kategori }}</td>
                                <td>Rp {{ number_format($food->harga, 0, ',', '.') }}</td>
                                <td>{{ $food->status }}</td>

                                <td>
                                    <a href="{{ route('admin.food.edit', $food->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.food.destroy', $food->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus makanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data makanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $foods->links() }}

        </div>
    </div>

</div>

</body>
</html>
