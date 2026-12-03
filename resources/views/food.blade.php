@extends('layouts.app')

@section('title', 'Menu Food - Soope Food')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="text-center mb-5">

        <span class="badge bg-danger px-3 py-2 mb-3">
            SOOPE FOOD
        </span>

        <h1 class="fw-bold">
            Menu Pilihan Kami
        </h1>

        <p class="text-secondary">
            Nikmati berbagai makanan lezat dengan kualitas terbaik.
        </p>

    </div>


    {{-- Daftar makanan --}}
    <div class="row g-4">

        @foreach ($foods as $food)

    <div class="col-lg-4 col-md-6">

           <a href="{{ route('food.detail', $food->id) }}"
            class="text-decoration-none text-dark">

            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">

                {{-- Gambar --}}
                <img
                    src="{{ asset('images/' . $food->gambar) }}"
                    class="card-img-top"
                    alt="{{ $food->nama }}"
                    style="height: 230px; object-fit: cover;"
                >

                <div class="card-body p-4">

                    {{-- Kategori --}}
                    <span class="badge bg-light text-danger mb-2">
                        {{ $food->kategori }}
                    </span>

                    {{-- Nama --}}
                    <h4 class="fw-bold">
                        {{ $food->nama }}
                    </h4>

                    {{-- Deskripsi --}}
                    <p class="text-secondary small">
                        {{ $food->deskripsi }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        {{-- Harga --}}
                        <div>
                            <small class="text-secondary">
                                Harga
                            </small>

                            <div class="fw-bold text-danger fs-5">
                                Rp {{ number_format($food->harga, 0, ',', '.') }}
                            </div>
                        </div>

                        {{-- Status --}}
                        <span class="badge bg-success">
                            {{ $food->status }}
                        </span>

                    </div>

                </div>

            </div>
        </a>
    </div>

        @endforeach

    </div>

         {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-5 flex-wrap gap-3">

        {{-- Informasi jumlah data --}}
        <div class="text-secondary">
            Showing
            <strong>{{ $foods->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $foods->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $foods->total() }}</strong>
            results
        </div>

        {{-- Tombol halaman --}}
        <div>
            {{ $foods->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection