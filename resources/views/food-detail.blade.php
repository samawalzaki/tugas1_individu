@extends('layouts.app')

@section('title', $food->nama . ' - Soope Food')

@section('content')

<div class="container py-5">

    <div class="mb-4">

        <a href="{{ route('food') }}"
           class="text-decoration-none text-danger">

            ← Kembali ke Menu

        </a>

    </div>


    <div class="row align-items-center g-5">

        {{-- GAMBAR --}}
        <div class="col-lg-6">

            <img
                src="{{ asset('images/' . $food->gambar) }}"
                alt="{{ $food->nama }}"
                class="img-fluid rounded-4 shadow"
                style="width:100%; height:430px; object-fit:cover;"
            >

        </div>


        {{-- INFORMASI --}}
        <div class="col-lg-6">

            <span class="badge bg-light text-danger mb-3 px-3 py-2">

                {{ $food->kategori }}

            </span>


            <h1 class="fw-bold mb-3">

                {{ $food->nama }}

            </h1>


            <p class="text-secondary fs-5">

                {{ $food->deskripsi }}

            </p>


            <div class="my-4">

                <small class="text-secondary">
                    Harga
                </small>

                <div class="text-danger fw-bold fs-2">

                    Rp {{ number_format($food->harga, 0, ',', '.') }}

                </div>

            </div>


            <div class="mb-4">

                @if ($food->status == 'Tersedia')

                    <span class="badge bg-success px-3 py-2">
                        ✓ Tersedia
                    </span>

                @else

                    <span class="badge bg-secondary px-3 py-2">
                        Tidak Tersedia
                    </span>

                @endif

            </div>


            <a href="{{ route('food') }}"
               class="btn btn-danger px-4 py-2">

                Lihat Menu Lainnya

            </a>

        </div>

    </div>

</div>

@endsection