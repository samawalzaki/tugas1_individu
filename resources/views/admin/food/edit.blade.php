<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Makanan - Soope Food</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-2">Edit Makanan</h2>
            <p class="text-muted">Ubah data makanan Soope Food.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.food.update', $food->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Makanan</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama', $food->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control"
                           value="{{ old('kategori', $food->kategori) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control"
                           value="{{ old('harga', $food->harga) }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="4" required>{{ old('deskripsi', $food->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div class="mb-2">
                        @if(str_starts_with($food->gambar, 'foods/'))
                            <img src="{{ asset('storage/'.$food->gambar) }}"
                                 width="120" height="100"
                                 style="object-fit: cover;">
                        @else
                            <img src="{{ asset('images/'.$food->gambar) }}"
                                 width="120" height="100"
                                 style="object-fit: cover;">
                        @endif
                    </div>

                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia"
                            {{ old('status', $food->status) == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="Habis"
                            {{ old('status', $food->status) == 'Habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.food.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
