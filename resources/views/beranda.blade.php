<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda | Website Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #212529;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
        }

        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: linear-gradient(
                135deg,
                #0d6efd 0%,
                #0a58ca 100%
            );
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.15rem;
            opacity: 0.9;
        }

        .hero-img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .section-description {
            color: #6c757d;
            margin-bottom: 40px;
        }

        .feature-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 30px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.07);
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 15px;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .about {
            background: white;
        }

        .about-img {
            width: 100%;
            border-radius: 20px;
        }

        .cta {
            background: #212529;
            color: white;
        }

        footer {
            background: #111827;
            color: #adb5bd;
        }

        footer a {
            color: #adb5bd;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .hero {
                text-align: center;
                padding: 80px 0;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-img {
                margin-top: 40px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-white sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                Website Saya
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">
                            Layanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            Kontak
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="#kontak" class="btn btn-primary px-4">
                            Hubungi Kami
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    {{-- HERO --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">

                    <span class="badge bg-light text-primary px-3 py-2 mb-3">
                        Selamat Datang 👋
                    </span>

                    <h1>
                        Solusi Terbaik Untuk Kebutuhan Anda
                    </h1>

                    <p class="mt-3 mb-4">
                        Kami menyediakan layanan terbaik dengan kualitas
                        dan pelayanan yang profesional untuk membantu
                        Anda mencapai tujuan.
                    </p>

                    <div>
                        <a href="#layanan" class="btn btn-light btn-lg px-4 me-2">
                            Lihat Layanan
                        </a>

                        <a href="#tentang" class="btn btn-outline-light btn-lg px-4">
                            Pelajari Kami
                        </a>
                    </div>

                </div>

                <div class="col-lg-6 text-center">
                    <img
                        src="https://placehold.co/600x400/ffffff/0d6efd?text=Website+Saya"
                        alt="Ilustrasi"
                        class="hero-img"
                    >
                </div>

            </div>
        </div>
    </section>


    {{-- LAYANAN --}}
    <section id="layanan" class="py-5">
        <div class="container py-5">

            <div class="text-center">
                <h2 class="section-title">
                    Layanan Kami
                </h2>

                <p class="section-description">
                    Beberapa layanan yang kami sediakan untuk Anda.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            🚀
                        </div>

                        <h4>Pelayanan Cepat</h4>

                        <p class="text-muted">
                            Kami memberikan pelayanan yang cepat,
                            mudah, dan efisien sesuai kebutuhan Anda.
                        </p>

                        <a href="#" class="text-primary text-decoration-none">
                            Selengkapnya →
                        </a>

                    </div>
                </div>


                <div class="col-md-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            💡
                        </div>

                        <h4>Solusi Terbaik</h4>

                        <p class="text-muted">
                            Kami membantu memberikan solusi terbaik
                            untuk berbagai kebutuhan Anda.
                        </p>

                        <a href="#" class="text-primary text-decoration-none">
                            Selengkapnya →
                        </a>

                    </div>
                </div>


                <div class="col-md-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            ⭐
                        </div>

                        <h4>Kualitas Terjamin</h4>

                        <p class="text-muted">
                            Kualitas menjadi prioritas utama dalam
                            setiap layanan yang kami berikan.
                        </p>

                        <a href="#" class="text-primary text-decoration-none">
                            Selengkapnya →
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- TENTANG --}}
    <section id="tentang" class="about py-5">
        <div class="container py-5">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <img
                        src="https://placehold.co/600x400/e7f1ff/0d6efd?text=Tentang+Kami"
                        alt="Tentang Kami"
                        class="about-img"
                    >
                </div>

                <div class="col-lg-6">

                    <span class="text-primary fw-bold">
                        TENTANG KAMI
                    </span>

                    <h2 class="section-title mt-2">
                        Kami Siap Membantu Anda
                    </h2>

                    <p class="text-muted">
                        Website ini dibuat untuk memberikan informasi,
                        layanan, dan solusi terbaik kepada masyarakat.
                    </p>

                    <p class="text-muted">
                        Dengan mengutamakan kualitas, kecepatan,
                        dan kepuasan pengguna, kami terus berusaha
                        memberikan pengalaman terbaik.
                    </p>

                    <a href="#kontak" class="btn btn-primary px-4">
                        Hubungi Kami
                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- CTA --}}
    <section id="kontak" class="cta py-5">
        <div class="container py-5 text-center">

            <h2 class="fw-bold">
                Siap Bekerja Sama Dengan Kami?
            </h2>

            <p class="text-secondary mt-3">
                Jangan ragu untuk menghubungi kami sekarang.
            </p>

            <a href="mailto:email@example.com"
               class="btn btn-primary btn-lg px-5 mt-3">
                Hubungi Kami
            </a>

        </div>
    </section>


    {{-- FOOTER --}}
    <footer class="py-4">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} Website Saya.
                        Semua hak dilindungi.
                    </p>
                </div>

                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="#" class="me-3">Instagram</a>
                    <a href="#" class="me-3">Facebook</a>
                    <a href="#">WhatsApp</a>
                </div>

            </div>

        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
