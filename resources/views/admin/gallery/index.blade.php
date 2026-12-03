@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Gallery</h3>
            <p class="text-muted">Kelola gambar galeri Soope Food</p>
        </div>

        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
            + Tambah Gallery
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Gambar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($galleries as $gallery)
                            <tr>
                                <td>{{ $loop->iteration + ($galleries->currentPage() - 1) * $galleries->perPage() }}</td>
                                <td>{{ $gallery->judul }}</td>
                                <td>
                                    <img src="{{ asset('storage/'.$gallery->gambar) }}"
                                         width="80"
                                         alt="Gambar gallery">
                                </td>
                                <td>{{ $gallery->deskripsi }}</td>
                                <td>
                                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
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
                                <td colspan="5" class="text-center">
                                    Belum ada data Gallery.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $galleries->links() }}
        </div>
    </div>
</div>
@endsection
