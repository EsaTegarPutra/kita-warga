@extends('landing.main')

@section('content')
    <section id="hero" class="hero-section">
        <div class="swiper heroSwiper hero-background-slider">
            <div class="swiper-wrapper">
                @if (isset($banners) && count($banners) > 0)
                    @foreach ($banners as $item)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $item->picture) }}" alt="{{ $item->title }}">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide">
                        <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?q=80&w=2070" alt="Default">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <div class="hero-overlay">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-xl-7">
                        <div class="hero-content" data-aos="fade-right" data-aos-duration="1200">
                            <div class="hero-tagline-wrapper">
                                <span class="hero-tagline">Official Portal</span>
                            </div>
                            <h1 class="hero-title">
                                Selamat Datang di <br>
                                <span class="title-highlight">Website Resmi</span> <br>
                                <span class="text-primary-gradient">{{ $generalLanding->title }}</span>
                            </h1>
                            <p class="hero-description">
                                Menjalin kerukunan dan transparansi informasi bagi seluruh warga. Dapatkan update berita,
                                kegiatan, dan layanan administrasi dalam satu pintu.
                            </p>
                            <div class="hero-actions">
                                <a href="#informasi" class="btn-hero btn-hero-primary">Jelajahi Informasi</a>
                                <a href="#kontak" class="btn-hero btn-hero-outline">Hubungi Pengurus</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="informasi" class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="explore-text-wrapper">
                        <span class="text-primary fw-bold text-uppercase tracking-wider small d-block mb-2">Navigasi
                            Utama</span>
                        <h2 class="display-5 fw-bold mb-3 text-dark">Jelajahi <span class="text-primary">Website</span></h2>
                        <p class="text-muted mb-4 fs-5">
                            Temukan informasi penting seputar lingkungan, administrasi, dan kegiatan masyarakat dengan cepat
                            dan mudah melalui akses menu di samping.
                        </p>
                        <div class="d-none d-lg-block">
                            <hr class="w-25 border-primary border-2 opacity-100">
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/profil') }}" class="explore-card">
                                <div class="explore-card-body">
                                    <div class="icon-circle bg-soft-primary">
                                        <i class="bi bi-person-badge"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">Profil</h5>
                                        <p class="text-muted small mb-0">Tentang pengurus & struktur organisasi.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ url('/infografis') }}" class="explore-card">
                                <div class="explore-card-body">
                                    <div class="icon-circle bg-soft-success">
                                        <i class="bi bi-bar-chart-line"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">Infografis</h5>
                                        <p class="text-muted small mb-0">Data statistik kependudukan terkini.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="300">
                            <a href="{{ url('/kegiatan') }}" class="explore-card">
                                <div class="explore-card-body">
                                    <div class="icon-circle bg-soft-warning">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">Kegiatan</h5>
                                        <p class="text-muted small mb-0">Agenda dan berita warga terbaru.</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="400">
                            <a href="{{ url('/dokumen') }}" class="explore-card">
                                <div class="explore-card-body">
                                    <div class="icon-circle bg-soft-info">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">Dokumen</h5>
                                        <p class="text-muted small mb-0">Template surat & berkas administrasi.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="leader" class="py-5 bg-light">
        <div class="container py-2 py-md-5">
            <div class="row justify-content-center">
                <div class="col-xl-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up">
                        <div class="row g-0">

                            <div class="col-lg-4 col-md-5">
                                <div class="leader-image-container">
                                    @if (!empty($generalLanding?->leader_photo))
                                        <img src="{{ asset('storage/' . $generalLanding->leader_photo) }}"
                                            alt="{{ $generalLanding->leader_name }}" class="leader-img">
                                    @else
                                        <img src="{{ asset('img/no-image.png') }}" class="leader-img">
                                    @endif

                                    <div class="leader-info-overlay d-block d-md-none text-white p-3">
                                        <h5 class="mb-0 fw-bold">{{ $generalLanding->leader_name ?? 'Nama Ketua' }}</h5>
                                        <small
                                            class="opacity-75">{{ $generalLanding->leader_position ?? 'Ketua Pengurus' }}</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-8 col-md-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5">
                                    <div class="mb-3 mb-md-4">
                                        <span class="badge bg-primary mb-2 px-3 py-2 rounded-pill">Sambutan Ketua</span>
                                        <h2 class="fw-bold text-dark display-6 d-none d-md-block">Salam Sapa Warga</h2>
                                    </div>

                                    <div class="leader-quote position-relative mb-4">
                                        <div
                                            class="ps-3 ps-md-4 border-start border-primary border-3 content-scroll-wrapper">
                                            <div class="leader-text-content">
                                                <p class="fs-5 text-muted lh-base mb-0 font-italic"
                                                    style="text-align: justify">
                                                    {{ $generalLanding->leader_greeting ?? 'Selamat datang di portal informasi resmi kami...' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="text-fade-indicator"></div>
                                    </div>

                                    <div class="d-none d-md-block mt-4 pt-3 border-top">
                                        <h5 class="fw-bold mb-0 text-dark">
                                            {{ $generalLanding->leader_name ?? 'Nama Ketua' }}</h5>
                                        <p class="text-primary fw-semibold mb-0">
                                            {{ $generalLanding->leader_position ?? 'Ketua Pengurus' }}</p>
                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ Request::is('/profil') ? '#pengurus' : url('/profil/#pengurus') }}" class="btn btn-primary rounded-pill px-4 shadow-sm w-100 w-md-auto">
                                            Lihat Kepengurusan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="lokasi" class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="card border-0 bg-primary text-white h-100 rounded-4 shadow-sm">
                        <div class="card-body p-4 p-md-5 d-flex flex-column">
                            <div class="mb-4">
                                <i class="bi bi-geo-alt-fill fs-1 text-white-50"></i>
                                <h3 class="fw-bold mt-3">Lokasi Kami</h3>
                                <p class="text-white-50">Kunjungi sekretariat kami atau hubungi kami melalui alamat di
                                    bawah ini.</p>
                            </div>

                            <div class="mt-auto">
                                <div class="d-flex mb-3">
                                    <i class="bi bi-map me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Alamat Lengkap</h6>
                                        <p class="small mb-0 opacity-75">
                                            {{ $generalLanding->address ?? 'Alamat belum diatur.' }}</p>
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <i class="bi bi-compass me-3 fs-4"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Koordinat</h6>
                                        <p class="small mb-0 opacity-75">{{ $generalLanding->latitude }},
                                            {{ $generalLanding->longitude }}</p>
                                    </div>
                                </div>

                                <a href="https://www.google.com/maps/search/?api=1&query={{ $generalLanding->latitude }},{{ $generalLanding->longitude }}"
                                    target="_blank" class="btn btn-light rounded-pill w-100 fw-bold">
                                    <i class="bi bi-cursor-fill me-2"></i> Petunjuk Arah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
                    <div class="map-container shadow-sm rounded-4 overflow-hidden h-100">
                        @if (!empty($generalLanding->latitude) && !empty($generalLanding->longitude))
                            <iframe width="100%" height="100%" style="border:0; min-height: 400px;"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q={{ $generalLanding->latitude }},{{ $generalLanding->longitude }}&hl=es;z=14&output=embed">
                            </iframe>
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center bg-light">
                                <div class="text-center">
                                    <i class="bi bi-map-fill text-muted display-1"></i>
                                    <p class="text-muted mt-3">Koordinat peta belum tersedia.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="event" class="event-section" data-aos="fade-up">
        <div class="container section-title text-center">
            <h2 class="fw-bold mb-2" style="color: #182957">Agenda & Kegiatan</h2>
            {{-- @if (isset($generalLanding->title))
                <p class="text-muted">Ikuti berbagai kegiatan dan sosialisasi terbaru dari {{ $generalLanding->title }}
                </p>
            @endif --}}
            <p class="text-muted">Ikuti berbagai kegiatan dan sosialisasi terbaru</p>
        </div>

        <div class="container">
            <div class="row gy-4">
                @foreach ($events as $singleEvent)
                    <div class="col-lg-4 col-md-6">
                        <div class="event-card" data-aos="fade-up" data-aos-delay="200">
                            <div class="event-poster-wrapper">
                                <img src="{{ asset('storage/' . $singleEvent->poster) }}"
                                    alt="{{ $singleEvent->title }}">
                                <div class="event-date-badge">
                                    <span style="font-size: 1.2rem;">{{ date('d', strtotime($singleEvent->date)) }}</span>
                                    <span
                                        style="font-size: 0.7rem; text-transform: uppercase;">{{ date('M', strtotime($singleEvent->date)) }}</span>
                                </div>
                            </div>

                            <div class="event-body">
                                <h3 class="event-title">{{ $singleEvent->title }}</h3>
                                <p class="event-description">{{ $singleEvent->description }}</p>

                                <div class="event-footer">
                                    <a href="{{ url('event/' . $singleEvent->id) }}" class="btn-event-detail">
                                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('event_page') }}" class="btn btn-primary"
                    style="padding: 12px 40px; border-radius: 50px; font-weight: 600;">
                    Lihat Semua Event <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <style>
        /* Import Font jika belum ada di layout main */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        .hero-section {
            position: relative;
            height: 90vh;
            /* Sedikit lebih tinggi untuk kesan megah */
            width: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Background Slider */
        .hero-background-slider {
            position: absolute !important;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-background-slider .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.45);
            /* Sedikit lebih gelap agar teks 'pop out' */
            transform: scale(1.1);
            /* Untuk animasi zoom nantinya */
            transition: transform 6s ease;
        }

        /* Efek Zoom saat Slide Aktif */
        .swiper-slide-active img {
            transform: scale(1) !important;
        }

        /* Overlay Elegan */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 5;
            display: flex;
            align-items: center;
            /* Gradien dari kiri (gelap) ke kanan (transparan) */
            background: linear-gradient(75deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.4) 50%, rgba(15, 23, 42, 0) 100%);
        }

        /* Tipografi & Content */
        .hero-tagline-wrapper {
            margin-bottom: 1.2rem;
        }

        .hero-tagline {
            background: rgba(13, 110, 253, 0.15);
            color: #60a5fa;
            padding: 8px 20px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: 1px solid rgba(13, 110, 253, 0.3);
            backdrop-filter: blur(4px);
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            /* Responsive font size */
            font-weight: 800;
            line-height: 1.1;
            color: #ffffff;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }

        .text-primary-gradient {
            background: linear-gradient(to right, #60a5fa, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            font-size: 1.1rem;
            color: rgba(248, 250, 252, 0.8);
            margin-bottom: 2.5rem;
            line-height: 1.8;
            max-width: 600px;
        }

        /* Tombol Modern */
        .btn-hero {
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            text-decoration: none;
            display: inline-block;
            font-size: 0.95rem;
        }

        .btn-hero-primary {
            background: #0d6efd;
            color: white;
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.4);
            border: none;
        }

        .btn-hero-primary:hover {
            background: #0b5ed7;
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(13, 110, 253, 0.5);
            color: white;
        }

        .btn-hero-outline {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            margin-left: 1rem;
            backdrop-filter: blur(5px);
        }

        .btn-hero-outline:hover {
            background: white;
            border-color: white;
            color: #0f172a;
            transform: translateY(-5px);
        }

        /* Custom Swiper Pagination */
        .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.5) !important;
            opacity: 1;
            width: 12px;
            height: 6px;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .swiper-pagination-bullet-active {
            background: #0d6efd !important;
            width: 30px;
        }

        /* Section Jelajah informasi */
        /* Tracking untuk subtitle */
        .tracking-wider {
            letter-spacing: 0.15rem;
        }

        /* Card Menu Styling */
        .explore-card {
            text-decoration: none;
            color: inherit;
            display: block;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }

        .explore-card-body {
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .explore-card:hover {
            background: #ffffff;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border-color: #0d6efd;
        }

        /* Icon Styling */
        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        /* BG Soft Colors */
        .bg-soft-primary {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .bg-soft-success {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .bg-soft-warning {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .bg-soft-info {
            background: rgba(13, 202, 240, 0.1);
            color: #0dcaf0;
        }

        /* Section Jelajah informasi */
        .event-section {
            padding: 80px 0;
            background-color: #f4f7fa;
            /* Abu-abu sangat muda agar kartu putih terlihat kontras */
        }

        /* Card Styling */
        .event-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(24, 41, 87, 0.12);
        }

        /* Image Styling */
        .event-poster-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .event-poster-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Poster akan memenuhi area tanpa gepeng */
            transition: transform 0.5s ease;
        }

        .event-card:hover .event-poster-wrapper img {
            transform: scale(1.1);
        }

        /* Date Badge Overlay */
        .event-date-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            padding: 8px 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 2;
        }

        .event-date-badge span {
            display: block;
            color: #182957;
            font-weight: 800;
            line-height: 1;
        }

        /* Content Styling */
        .event-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .event-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0d2137;
            margin-bottom: 12px;
            line-height: 1.4;
            /* Batasi title maksimal 2 baris */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-description {
            color: #5a6b7d;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
            text-align: justify;
            /* Batasi deskripsi maksimal 3 baris agar tinggi kartu konsisten */
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Footer / Button */
        .event-footer {
            margin-top: auto;
        }

        .btn-event-detail {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            background: #f0f4f8;
            color: #182957;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .event-card:hover .btn-event-detail {
            background: #182957;
            color: #fff;
        }

        /* leader section */
        /* Kunci Responsivitas Foto */
        .leader-image-container {
            position: relative;
            height: 100%;
            min-height: 100px;
            /* Default mobile height */
            overflow: hidden;
        }

        .leader-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        /* Overlay Mobile yang Elegan */
        .leader-info-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
        }

        .font-italic {
            font-style: italic;
        }

        /* Batasi tinggi area teks */
        .content-scroll-wrapper {
            max-height: 350px;
            /* Atur tinggi maksimal sesuai keinginan (misal: setara 6-8 baris) */
            overflow-y: auto;
            position: relative;
            padding-bottom: 20px;
            /* Ruang agar teks paling bawah tidak tertutup fade */
            scrollbar-width: thin;
            /* Untuk Firefox */
            scrollbar-color: #0d6efd #f8fafc;
        }

        /* Kustomisasi scrollbar untuk Chrome/Edge/Safari */
        .content-scroll-wrapper::-webkit-scrollbar {
            width: 4px;
        }

        .content-scroll-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .content-scroll-wrapper::-webkit-scrollbar-thumb {
            background: #0d6efd;
            border-radius: 10px;
        }

        /* Efek Fade-out di bagian bawah agar elegan */
        .leader-quote {
            position: relative;
        }

        .text-fade-indicator {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(to top, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
            /* Agar tidak menghalangi klik/scroll */
            z-index: 2;
        }

        /* Memastikan teks menjaga spasi dari baris baru (cerpen style) */
        .leader-text-content p {
            /* white-space: pre-line; */
            padding-right: 10px;
            /* Spasi agar teks tidak mepet ke scrollbar */
        }

        /* Section lokasi */
        /* Mengatur Map agar mengisi penuh tinggi kolom di desktop */
        .map-container {
            position: relative;
            min-height: 400px;
        }

        /* Penyesuaian shadow dan radius untuk kesan elegan */
        .rounded-4 {
            border-radius: 1.25rem !important;
        }

        /* Memastikan iframe Google Maps tidak memiliki border sisa */
        iframe {
            filter: grayscale(0.2) contrast(1.1);
            /* Sedikit gaya elegan agar tidak terlalu terang */
        }

        /* Hover effect pada card alamat */
        .bg-primary {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
            transition: transform 0.3s ease;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .hero-section {
                height: 100vh;
            }

            .hero-overlay {
                background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 20%, rgba(15, 23, 42, 0.6) 100%);
                text-align: center;
                justify-content: center;
            }

            .hero-description {
                margin-inline: auto;
            }

            .btn-hero {
                width: 100%;
                margin: 0.5rem 0 !important;
            }

            .explore-text-wrapper {
                text-align: center;
                margin-bottom: 1rem;
            }

            .leader-image-container {
                height: 100%;
                /* Mengikuti tinggi kolom konten */
                min-height: 450px;
            }
        }

        @media (min-width: 992px) {
            .map-container {
                height: 100%;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var swiper = new Swiper(".heroSwiper", {
                loop: true,
                speed: 1500,
                /* Transisi lebih lambat agar elegan */
                autoplay: {
                    delay: 6000,
                    disableOnInteraction: false,
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        });
    </script>
@endsection
