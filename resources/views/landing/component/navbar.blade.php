<style>
    /* Global Font - Disarankan menggunakan Inter atau Montserrat */
    body {
        font-family: 'Inter', sans-serif;
    }

    .navbar-custom {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        /* Efek kaca lebih kuat */
        -webkit-backdrop-filter: blur(15px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        padding: 0.8rem 0;
        transition: all 0.4s ease;
    }

    /* Logo Styling */
    .navbar-brand img {
        height: 50px;
        /* Sedikit lebih besar agar jelas */
        transition: transform 0.3s ease;
    }

    /* Link Navigasi */
    .nav-link {
        color: #4a5568 !important;
        /* Warna abu gelap yang nyaman di mata */
        font-weight: 500;
        font-size: 1rem;
        padding: 0.5rem 1.2rem !important;
        position: relative;
        transition: all 0.3s ease !important;
    }

    /* Efek Underline Modern */
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 50%;
        width: 0;
        height: 2px;
        background-color: #0d6efd;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        transform: translateX(-50%);
    }

    .nav-link:hover {
        color: #0d6efd !important;
    }

    .nav-link.active {
        color: #0d6efd !important;
        font-weight: 700;
    }

    .nav-link:hover::after,
    .nav-link.active::after {
        width: 30px;
        /* Underline pendek elegan */
    }

    /* Tombol Emergency (Opsional - Sangat berguna untuk RT/RW) */
    .btn-emergency {
        background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
        color: white;
        border-radius: 12px;
        /* Lebih modern daripada pill bulat sempurna */
        padding: 10px 24px;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Animasi Pulse lembut agar warga tahu ini tombol penting */
    @keyframes pulse-red {
        0% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
        }
    }

    .btn-emergency:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        color: white;
    }

    @media (min-width: 992px) and (max-width: 1200px) {

        /* Mengubah tombol menjadi bulat/kotak simetris saat hanya ikon */
        .btn-emergency {
            width: 45px;
            height: 45px;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            /* Membuatnya kotak tumpul yang elegan */
        }

        .btn-emergency i {
            font-size: 1.2rem;
            margin: 0 !important;
        }
    }

    /* Mobile Menu */
    @media (max-width: 991px) and (max-width: 1200px) {
        .navbar-collapse {
            border: 1px solid rgba(0, 0, 0, 0.05);
            margin-top: 10px;
            padding: 15px !important;
        }

        .nav-item {
            width: 100%;
        }

        .nav-link {
            padding: 15px 10px !important;
            font-size: 1.1rem;
            /* Lebih mudah dibaca di HP */
        }

        /* Membuat tombol darurat full width di mobile agar mudah di-klik */
        .ms-lg-3.mt-3.mt-lg-0 {
            margin-top: 20px !important;
            width: 100%;
        }

        .btn-emergency {
            width: 100%;
            padding: 15px;
            font-size: 1rem;
            animation: pulse-red 2s infinite;
            /* Aktifkan pulse di mobile */
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            @if (isset($generalLanding->logo))
                <img src="{{ asset('storage/' . ($generalLanding->logo ?? '')) }}" alt="Logo"
                    style="height: 45px; width: auto; object-fit: contain;">
            @endif
            <div class="ms-2 ms-sm-3">
                <span class="d-block fw-bold text-dark" style="line-height: 1.1; font-size: 1.1rem;">
                    {{ $generalLanding->title ?? 'Portal Warga' }}
                </span>
                <small class="text-muted d-none d-md-block"
                    style="font-size: 0.65rem; letter-spacing: 1px; text-transform: uppercase;">
                    Sistem Informasi Terpadu
                </small>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('profil*') ? 'active' : '' }}"
                        href="{{ url('/profil') }}">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('infografis*') ? 'active' : '' }}"
                        href="{{ url('/infografis') }}">Infografis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('kegiatan*') ? 'active' : '' }}"
                        href="{{ url('/kegiatan') }}">Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dokumen*') ? 'active' : '' }}"
                        href="{{ url('/dokumen') }}">Dokumen</a>
                </li>

                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a href="#kontak" class="btn btn-emergency d-flex align-items-center justify-content-center">
                        <i class="bi bi-telephone-fill"></i>
                        <span class="d-inline d-lg-none d-xl-inline ms-2">Kontak Darurat</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navLinks = document.querySelectorAll('.nav-link');

        // 1. Smooth Scroll untuk Anchor Links
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');

                if (href.includes('#') && (window.location.pathname === '/' || window.location
                        .pathname === '/index.php')) {
                    const targetId = href.substring(href.indexOf('#'));
                    const targetElement = document.querySelector(targetId);

                    if (targetElement) {
                        e.preventDefault();
                        const offset = 80; // Sesuaikan dengan tinggi navbar
                        const elementPosition = targetElement.offsetTop;
                        const offsetPosition = elementPosition - offset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });

                        // Tutup menu mobile jika sedang terbuka
                        const bsCollapse = bootstrap.Collapse.getInstance(document
                            .getElementById('mainNavbar'));
                        if (bsCollapse) bsCollapse.hide();
                    }
                }
            });
        });

        // 2. Efek Navbar Berubah Saat Scroll (Optional)
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                nav.style.padding = "0.5rem 0";
                nav.style.backgroundColor = "rgba(255, 255, 255, 0.98)";
            } else {
                nav.style.padding = "0.8rem 0";
                nav.style.backgroundColor = "rgba(255, 255, 255, 0.9)";
            }
        });
    });
</script>
