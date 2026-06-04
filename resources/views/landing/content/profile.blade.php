@extends('landing.main')

@section('content')
    <section class="page-header py-5 position-relative overflow-hidden text-center">
        <div class="header-overlay"></div>

        <div class="container py-lg-4 position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="fw-extrabold display-4 mb-3 text-white tracking-tighter" data-aos="fade-down">
                        Profil <span class="">Kami</span>
                    </h1>

                    <div class="d-flex justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="100">
                        <div class="bg-white opacity-25" style="width: 40px; height: 3px; border-radius: 10px;"></div>
                    </div>

                    <p class="lead text-white fw-light mx-auto" style="max-width: 700px;" data-aos="fade-up"
                        data-aos-delay="100">
                        Mengenal lebih dekat Visi, Misi, dan Sejarah Perjalanan Kami dalam membangun lingkungan yang lebih
                        baik.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="vision-mission" class="py-5 mt-n5">
        <div class="container py-lg-4">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="card border-0 shadow-lg rounded-4 h-100 overflow-hidden">
                        <div class="card-body p-4 p-md-5 text-center">
                            {{-- <div class="icon-box-lg bg-soft-primary text-primary mx-auto mb-4">
                                <i class="bi bi-eye-fill fs-1"></i>
                            </div> --}}
                            <h2 class="fw-bold mb-3">Visi</h2>
                            <div class="separator-center bg-primary mb-4"></div>
                            <p class="fs-5 text-muted lh-base italic">
                                "{{ $profileLanding->vision ?? 'Menjadi organisasi yang unggul dalam pelayanan dan pemberdayaan masyarakat.' }}"
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="card border-0 shadow-lg rounded-4 h-100">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box-sm bg-soft-success text-success me-3">
                                    <i class="bi bi-bullseye fs-3"></i>
                                </div>
                                <h2 class="fw-bold mb-0">Misi Kami</h2>
                            </div>
                            <div class="mission-content text-muted fs-5">
                                {!! nl2br(e($profileLanding->mission ?? 'Belum ada data misi.')) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($profileLanding->history_description && $profileLanding->history_picture))
        <section id="history" class="py-5 bg-light">
            <div class="container py-lg-4">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $profileLanding->history_picture) }}" alt="History"
                                class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                        <div class="ps-lg-4">
                            <span class="text-primary fw-bold text-uppercase ls-2">Our Journey</span>
                            <h2 class="fw-bold display-5 mb-4 text-dark position-relative pb-3">
                                Sejarah Kami
                                <span class="position-absolute bottom-0 start-0 bg-primary"
                                    style="height: 4px; width: 60px;"></span>
                            </h2>

                            <div class="history-scroll-container">
                                <div class="history-text text-muted lh-base fs-6 pe-3">
                                    {!! nl2br(e($profileLanding->history_description)) !!}
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="#contact"
                                    class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">Pelajari Lebih
                                    Lanjut</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section id="bagan" class="bagan-section py-5" data-aos="fade-up">
        <div class="container py-lg-4">
            <div class="section-title text-center">
                <h2 class="fw-bold mb-2">Bagan Struktur</h2>
                <p class="text-muted"></p>
            </div>
            <div class="row gy-4">
                @foreach ($bagans as $bagan)
                    <div class="col-md-6">
                        <div class="bagan-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="bagan-picture-wrapper">
                                <img src="{{ asset('storage/' . $bagan->picture) }}" alt="{{ $bagan->title }}">

                                <div class="bagan-overlay">
                                    <h3 class="bagan-title">{{ $bagan->title }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="pengurus" class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold mb-2 text-dark-blue">Daftar Pengurus</h2>
                <div class="header-line mx-auto"></div>
            </div>

            <div class="row g-3 g-md-4 justify-content-center">
                @foreach ($boards as $board)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6" data-aos="fade-up"
                        data-aos-delay="{{ $loop->iteration * 50 }}">
                        <div class="team-card">
                            <div class="team-img-wrapper">
                                @if ($board->photo)
                                    <img src="{{ asset('storage/' . $board->photo) }}" alt="{{ $board->name }}"
                                        class="team-img">
                                @else
                                    <div class="no-img-placeholder">
                                        <i class="bi bi-person-fill text-muted opacity-25"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body">
                                <h6 class="member-name text-truncate">{{ $board->name }}</h6>
                                <p class="member-position">{{ $board->position }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        /* Typography & Custom Elements */
        .italic {
            font-style: italic;
        }

        .page-header {
            /* Gradasi biru yang lebih modern (Deep Blue) */
            background: #0d6efd;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Menambahkan tekstur halus di belakang teks */
        .header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .fw-extrabold {
            font-weight: 800;
        }

        .tracking-tighter {
            letter-spacing: -1.5px;
        }

        .separator-center {
            width: 50px;
            height: 4px;
            border-radius: 2px;
            margin: 0 auto;
        }

        /* Icon Boxes */
        .icon-box-lg {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .icon-box-sm {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .bg-soft-primary {
            background: rgba(13, 110, 253, 0.1);
        }

        .bg-soft-success {
            background: rgba(25, 135, 84, 0.1);
        }

        /* Floating Effect for Cards at the top */
        .mt-n5 {
            margin-top: -5rem !important;
            position: relative;
            z-index: 10;
        }

        /* Menentukan tinggi maksimal dan scroll */
        .history-scroll-container {
            max-height: 200px;
            /* Sesuaikan tinggi ini agar seimbang dengan gambar */
            overflow-y: auto;
            padding-right: 10px;
        }

        /* Mempercantik Scrollbar (Webkit) */
        .history-scroll-container::-webkit-scrollbar {
            width: 6px;
        }

        .history-scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .history-scroll-container::-webkit-scrollbar-thumb {
            background: #0d6efd;
            /* Warna primary Bootstrap */
            border-radius: 10px;
        }

        .history-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #0a58ca;
        }

        /* Penyesuaian Spasi Huruf */
        .ls-2 {
            letter-spacing: 2px;
        }

        /* Sejarah text styling */
        .history-text {
            text-align: justify;
        }

        .bagan-section {
            padding: 80px 0;
            background-color: #f4f7fa;
        }

        .bagan-card {
            background: #fff;
            border-radius: 20px;
            /* Lebih bulat agar elegan */
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 400px;
            /* Kamu bisa atur tinggi card di sini */
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .bagan-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(24, 41, 87, 0.15);
        }

        /* Membuat Wrapper Gambar Full */
        .bagan-picture-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .bagan-picture-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Gambar tetap penuh tanpa gepeng */
            transition: transform 0.6s ease;
        }

        .bagan-card:hover .bagan-picture-wrapper img {
            transform: scale(1.1);
        }

        /* Title Overlay Transparan */
        .bagan-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            /* Gradient hitam transparan agar teks putih terbaca jelas */
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
            padding: 30px 20px 20px;
            transition: all 0.3s ease;
        }

        .bagan-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
            /* Teks jadi putih karena background gelap */
            margin: 0;
            line-height: 1.4;
            /* Batasi 2 baris */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            /* Shadow halus pada teks */
        }

        /* --- SECTION STYLING --- */
        .text-dark-blue {
            color: #182957;
        }

        .header-line {
            width: 50px;
            height: 3px;
            background: #0d6efd;
            border-radius: 10px;
        }

        /* --- CARD STYLING --- */
        .team-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #f0f2f5;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
            /* TAMBAHKAN INI: Memastikan semua konten (termasuk gambar) patuh pada radius kartu */
            overflow: hidden;
        }

        .team-card:hover {
            transform: translateY(-5px);
            border-color: #0d6efd;
            box-shadow: 0 10px 25px rgba(24, 41, 87, 0.08);
        }

        /* --- IMAGE STYLING (PORTRAIT 3:4) --- */
        .team-img-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            /* TAMBAHKAN INI JUGA: Double check agar gambar tidak bocor */
            overflow: hidden;
            background-color: #f8f9fa;
            border-bottom: 1px solid #f0f2f5;
            /* Pastikan sudut atas wrapper juga melengkung mengikuti kartu */
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .team-img {
            display: block;
            /* Menghilangkan whitespace kecil di bawah gambar */
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.5s ease;
        }

        .no-img-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            font-size: 3rem;
        }

        .team-card:hover .team-img {
            transform: scale(1.08);
        }

        /* --- TEXT STYLING --- */
        .team-card .card-body {
            padding: 12px 8px !important;
        }

        .member-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: #182957;
            margin-bottom: 2px !important;
            letter-spacing: -0.2px;
        }

        .member-position {
            font-size: 0.7rem;
            font-weight: 600;
            color: #0d6efd;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            opacity: 0.8;
        }

        /* --- RESPONSIVE FIXES --- */
        @media (max-width: 576px) {
            .team-card {
                border-radius: 8px;
                /* Lebih kecil di mobile */
            }

            .member-name {
                font-size: 0.8rem;
            }

            .member-position {
                font-size: 0.6rem;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.2rem;
            }

            .page-header {
                padding: 40px 0 !important;
            }

            .bagan-card {
                height: 300px;
                /* Tinggi lebih pendek di mobile */
            }

            .bagan-title {
                font-size: 1.1rem;
            }

            .team-img-container {
                height: 240px;
            }
        }

        /* Responsive Fixes */
        @media (max-width: 991px) {
            .mt-n5 {
                margin-top: -2rem !important;
            }

            .page-header {
                padding: 4rem 0 !important;
            }

            .history-scroll-container {
                max-height: none;
                overflow-y: visible;
                padding-right: 0;
            }
        }
    </style>
@endsection
