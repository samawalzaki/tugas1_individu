@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Artikel</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.articles.update', $article->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Artikel</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul', $article->judul) }}"
                           required>
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel</label>
                    <textarea name="isi"
                              class="form-control"
                              rows="6"
                              required>{{ old('isi', $article->isi) }}</textarea>
                    @error('isi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label><br>

                    @if($article->gambar)
                        <img src="{{ asset('storage/'.$article->gambar) }}"
                             width="120"
                             class="mb-2"
                             alt="Gambar artikel">
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">
                    @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Draft" {{ old('status', $article->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Publikasi" {{ old('status', $article->status) == 'Publikasi' ? 'selected' : '' }}>Publikasi</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection
