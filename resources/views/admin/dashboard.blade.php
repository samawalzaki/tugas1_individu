<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Soope Food</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, Helvetica, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #222;
            color: white;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e63946;
        }

        .card {
            border: none;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar p-4">

            <h4 class="fw-bold mb-4">
                Soope Food
            </h4>

            <p class="text-white-50 small">MENU ADMIN</p>

            <a href="{{ route('admin.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('admin.food.index') }}">
                Data Food
            </a>

            <a href="{{ route('admin.articles.index') }}">
                Data Artikel
            </a>

            <a href="{{ route('admin.company-profile.index') }}">
                <i class="bi bi-building me-2"></i>
                Company Profile
            </a>

            <a href="{{ route('admin.gallery.index') }}">
                <i class="bi bi-images me-2"></i>
                Gallery
            </a>

            <hr class="border-secondary">

            <a href="{{ route('home') }}">
                Lihat Website
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    Logout
                </button>
            </form>

        </div>

        <!-- KONTEN DASHBOARD -->
        <div class="col-md-9 col-lg-10 p-4 p-md-5">

            <div class="mb-4">
                <h2 class="fw-bold">Dashboard Admin</h2>

                <p class="text-muted">
                    Selamat datang di halaman administrator Soope Food.
                </p>
            </div>

            <!-- RINGKASAN DATA -->
            <div class="row g-3 mb-4">

                <div class="col-md-6 col-xl-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-muted">Total Data Food</h6>
                            <h2 class="fw-bold text-danger">
                                {{ $totalFood }}
                            </h2>
                            <p class="text-muted mb-0">
                                Jumlah makanan terdaftar
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-muted">Total Artikel</h6>
                            <h2 class="fw-bold text-primary">
                                {{ $totalArticles }}
                            </h2>
                            <p class="text-muted mb-0">
                                Jumlah artikel terdaftar
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-muted">Company Profile</h6>
                            <h2 class="fw-bold text-success">
                                {{ $totalProfiles }}
                            </h2>
                            <p class="text-muted mb-0">
                                Jumlah profil perusahaan
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h6 class="text-muted">Total Gallery</h6>
                            <h2 class="fw-bold text-warning">
                                {{ $totalGallery }}
                            </h2>
                            <p class="text-muted mb-0">
                                Jumlah gambar galeri
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- MENU PENGELOLAAN -->
            <h4 class="fw-bold mb-3">Menu Pengelolaan</h4>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-4">

                            <h5 class="fw-bold">Data Food</h5>

                            <p class="text-muted">
                                Kelola data makanan, mulai dari menambah,
                                melihat, mengedit, dan menghapus data.
                            </p>

                            <a href="{{ route('admin.food.index') }}"
                               class="btn btn-danger">
                                Kelola Data Food
                            </a>

                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-4">

                            <h5 class="fw-bold">Website Soope Food</h5>

                            <p class="text-muted">
                                Lihat tampilan halaman utama website
                                Soope Food.
                            </p>

                            <a href="{{ route('home') }}"
                               class="btn btn-secondary">
                                Lihat Website
                            </a>

                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
