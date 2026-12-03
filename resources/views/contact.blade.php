@extends('layouts.app')

@section('title', 'Contact - Soope Food')

@section('content')

<div class="container py-5">

    {{-- JUDUL --}}
    <div class="text-center mb-5">

        <span class="text-danger fw-bold">
            CONTACT
        </span>

        <h1 class="fw-bold mt-2">
            Hubungi Soope Food
        </h1>

        <p class="text-secondary">
            Kami siap membantu dan menjawab pertanyaan kamu.
        </p>

    </div>


    <div class="row g-4">

        {{-- INFORMASI --}}
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm h-100 p-4">

                <h3 class="fw-bold mb-4">
                    Informasi Kontak
                </h3>


                <div class="mb-4">

                    <h6 class="fw-bold">
                         Alamat
                    </h6>

                    <p class="text-secondary mb-0">
                        Jakarta, Indonesia
                    </p>

                </div>


                <div class="mb-4">

                    <h6 class="fw-bold">
                         Telepon
                    </h6>

                    <p class="text-secondary mb-0">
                        0896-0119-9856
                    </p>

                </div>


                <div class="mb-4">

                    <h6 class="fw-bold">
                         Email
                    </h6>

                    <p class="text-secondary mb-0">
                        shoppefood@gmail.com
                    </p>

                </div>


                <div>

                    <h6 class="fw-bold">
                         Jam Operasional
                    </h6>

                    <p class="text-secondary mb-0">
                        Senin - Minggu
                        <br>
                        08.00 - 22.00
                    </p>

                </div>

            </div>

        </div>


        {{-- FORM --}}
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm p-4">

                <h3 class="fw-bold mb-4">
                    Kirim Pesan
                </h3>

                <form>

                    <div class="mb-3">

                        <label class="form-label">
                            Nama
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Masukkan nama kamu"
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            placeholder="Masukkan email kamu"
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Pesan
                        </label>

                        <textarea
                            class="form-control"
                            rows="5"
                            placeholder="Tulis pesan kamu..."
                        ></textarea>

                    </div>


                    <button
                        type="button"
                        class="btn btn-danger px-4"
                    >
                        Kirim Pesan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection