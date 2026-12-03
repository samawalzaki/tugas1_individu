@extends('layouts.app')

@section('title', 'Soope Food - Home')

@section('content')

{{-- HERO --}}
<section class="py-5 bg-light">

    <div class="container py-5">

        <div class="row align-items-center">

            {{-- TEKS --}}
            <div class="col-lg-6">

                <span class="badge bg-danger px-3 py-2 mb-3">
                    WELCOME TO SOOPE FOOD
                </span>

                <h1 class="display-4 fw-bold mb-4">
                    Pakai ShopeeFood dan,   
                    <span class="text-danger">
                        Nikmati Promo Makanan
                    </span>
                    Favoritmu Sekarang Juga!
                </h1>

                <p class="lead text-secondary mb-4">
                    Shopee Indonesia menyediakan berbagai layanan terbaik untuk penggunanya, termasuk layanan pesan antar makanan ShopeeFood.
                    Dengan pesan makanan di merchant populer seperti Ayam Geprek, Nasi Goreng, Mie Goreng, Ayam Bakar, dan lainnya di ShopeeFood,
                    kamu bisa nikmati beragam promo seperti Diskon Terus s/d 60%, ShopeeFood Deals, Checkout Murah, Diskon Rame-Rame, Flash Sale, dan banyak promo lainnya
                </p>

                <div class="d-flex gap-3">

                    <a href="{{ route('food') }}"
                       class="btn btn-danger btn-lg px-4">
                        Lihat Menu
                    </a>

                    <a href="{{ route('about') }}"
                       class="btn btn-outline-dark btn-lg px-4">
                        Tentang Kami
                    </a>

                </div>

            </div>


            {{-- FOTO --}}
            <div class="col-lg-6 text-center mt-5 mt-lg-0">

                <img
                    src="{{ asset('images/ayam-geprek.jpg') }}"
                    alt="Soope Food"
                    class="img-fluid rounded-4 shadow"
                    style="width: 500px; height: 400px; object-fit: cover;"
                >

            </div>

        </div>

    </div>

</section>


{{-- KEUNGGULAN --}}
<section class="py-5">

    <div class="container py-4">

        <div class="text-center mb-5">

            <span class="text-danger fw-bold">
                KENAPA SOOPE FOOD?
            </span>

            <h2 class="fw-bold mt-2">
                Kenapa Harus Pilih Kami?
            </h2>

            <p class="text-secondary">
                Kami memberikan yang terbaik untuk pelanggan.
            </p>

        </div>


        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100 text-center p-4">

                    <h4 class="fw-bold">
                        Menu Beragam
                    </h4>

                    <p class="text-secondary">
                        Tersedia berbagai pilihan makanan yang
                        dapat disesuaikan dengan selera kamu.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100 text-center p-4">

                    <h4 class="fw-bold">
                        Rasa Berkualitas
                    </h4>

                    <p class="text-secondary">
                        Kami menggunakan bahan berkualitas untuk
                        menghasilkan makanan yang lezat.
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100 text-center p-4">

                    <h4 class="fw-bold">
                        Harga Bersahabat
                    </h4>

                    <p class="text-secondary">
                        Makanan lezat tidak harus mahal.
                        Soope Food menawarkan harga yang terjangkau.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- CTA --}}
<section class="py-5 bg-danger text-white">

    <div class="container text-center py-4">

        <h2 class="fw-bold">
            Sudah Siap Mencoba?
        </h2>

        <p class="mb-4">
            Lihat berbagai menu favorit dari Soope Food.
        </p>

        <a href="{{ route('food') }}"
           class="btn btn-light btn-lg px-5">
            Lihat Semua Menu
        </a>

    </div>

</section>

@endsection