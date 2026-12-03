@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Artikel</h3>
            <p class="text-muted">Kelola artikel Soope Food</p>
        </div>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            + Tambah Artikel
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
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $article)
                            <tr>
                                <td>{{ $loop->iteration + ($articles->currentPage() - 1) * $articles->perPage() }}</td>
                                <td>{{ $article->judul }}</td>
                                <td>
                                    @if($article->gambar)
                                        <img src="{{ asset('storage/'.$article->gambar) }}"
                                             width="70" alt="Gambar artikel">
                                    @else
                                        Tidak ada gambar
                                    @endif
                                </td>
                                <td>{{ $article->status }}</td>
                                <td>{{ $article->created_at->format('d-m-Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.articles.edit', $article->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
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
                                <td colspan="6" class="text-center">
                                    Belum ada data artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection
