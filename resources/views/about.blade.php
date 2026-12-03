@extends('layouts.app')

@section('title', 'About - Soope Food')

@section('content')

<div class="container py-5">

    {{-- JUDUL --}}
    <div class="text-center mb-5">

        <span class="text-danger fw-bold">
            ABOUT US
        </span>

        <h1 class="fw-bold mt-2">
            Tentang Soope Food
        </h1>

        <p class="text-secondary">
            Kenalan lebih dekat dengan Soope Food
        </p>

    </div>


    {{-- ABOUT --}}
    <div class="row align-items-center g-5">

        <div class="col-lg-6">

            <img
                src="{{ asset('images/beef-burger.jpg') }}"
                alt="Soope Food"
                class="img-fluid rounded-4 shadow"
                style="width:100%; height:380px; object-fit:cover;"
            >

        </div>


        <div class="col-lg-6">

            <h2 class="fw-bold mb-3">
                ShopeeFood, Pesan Makanan Lebih Mudah dan Hemat
            </h2>

            <p class="text-secondary">
                Sejak 2021, Shopee meluncurkan ShopeeFood sebagai layanan pesan antar makanan di Indonesia.
                ShopeeFood saat ini dapat digunakan melalui aplikasi Shopee maupun aplikasi ShopeePay.
                Dengan ratusan ribu pilihan merchant, kamu bisa memilih beragam menu favorit dari merchant dengan berbagai promo yang tersedia seperti Diskon Terus s/d 60%, Paket Voucher Gratis Ongkir Xtra, Promo Checkout Murah, Flash Sale, dan banyak promo lainnya.
                Pengguna juga berkesempatan mendapatkan berbagai hadiah dengan memesan ShopeeFood melalui program ShopeeFood Mission.
            </p>

            <p class="text-secondary">
                Kami mengutamakan rasa, kualitas bahan,
                kebersihan, serta pelayanan agar pelanggan
                mendapatkan pengalaman makan yang menyenangkan.
            </p>

            <p class="text-secondary">
                Dengan berbagai pilihan menu, Soope Food
                berusaha menjadi pilihan makanan yang praktis
                dan terjangkau.
            </p>

        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="row g-4 mt-5">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm text-center p-4">

                <h2 class="fw-bold text-danger">
                    10+
                </h2>

                <p class="mb-0 text-secondary">
                    Pilihan Menu
                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm text-center p-4">

                <h2 class="fw-bold text-danger">
                    100%
                </h2>

                <p class="mb-0 text-secondary">
                    Bahan Berkualitas
                </p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card border-0 shadow-sm text-center p-4">

                <h2 class="fw-bold text-danger">
                    24/7
                </h2>

                <p class="mb-0 text-secondary">
                    Pelayanan
                </p>

            </div>

        </div>

    </div>

</div>

@endsection