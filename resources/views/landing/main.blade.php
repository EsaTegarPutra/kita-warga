<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $generalLanding->title }}</title>
    <link rel="icon" type="image/png" href="/favicon.png">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-381084367"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-381084367');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* JARAK SCROLL (Agar tidak tertutup Navbar) */
        section {
            scroll-margin-top: 50px;
            /* Jarak pas saat klik menu */
        }

        /* Global Optimization */
        :root {
            --blue: #182957;
            --primary: #0d6efd;
        }

        .section-title h2 {
            font-weight: 500;
            color: var(--blue);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        /* FLOATING BUTTONS CSS */
        /* Container Utama */
        .floating-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-end;
            pointer-events: none;
        }

        /* Base Style untuk semua Tombol */
        .float-btn {
            pointer-events: auto;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border-radius: 50%;
            /* Membuat semua tombol bulat agar seragam */
            width: 55px;
            height: 55px;
        }

        /* Label Hover */
        .btn-label {
            position: absolute;
            right: 65px;
            background: rgba(13, 33, 55, 0.95);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .float-btn:hover .btn-label {
            opacity: 1;
            visibility: visible;
            right: 75px;
        }

        /* FAQ Button - Background Putih */
        .faq-btn {
            background-color: #ffffff;
            border: 1px solid #f0f0f0;
            padding: 12px;
        }

        .faq-btn img {
            width: 100%;
            height: auto;
        }

        /* WhatsApp Button */
        .wa-btn {
            background-color: #25d366;
            color: white;
            font-size: 28px;
            animation: pulse-wa 2s infinite;
        }

        /* Scroll Top - Disesuaikan ukurannya agar proporsional */
        .scroll-btn {
            width: 50px;
            height: 50px;
            background-color: #0d3b66;
            color: white;
            font-size: 28px;
            border-radius: 12px;
            /* Kotak membulat khas UI modern */
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }

        .scroll-btn.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Hover Effects */
        .float-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
        }

        /* Styling Khusus Counter Melayang */
        .visitor-float {
            background: white;
            border: 1px solid #e9ecef;
            color: var(--blue);
            line-height: 1;
            cursor: default;
            pointer-events: auto;
        }

        .visitor-float i {
            font-size: 14px;
            color: var(--primary);
            margin-bottom: 2px;
        }

        .visitor-count {
            font-size: 11px;
            font-weight: 700;
            color: #333;
        }

        /* Penyesuaian Label untuk Visitor */
        .visitor-float:hover .btn-label {
            opacity: 1;
            visibility: visible;
            right: 75px;
        }

        /* Animasi WhatsApp */
        @keyframes pulse-wa {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.6);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .visitor-float {
                width: 45px;
                /* Sedikit lebih kecil di HP */
                height: 45px;
            }

            .visitor-float i {
                font-size: 12px;
            }

            .visitor-count {
                font-size: 9px;
            }

            .floating-container {
                bottom: 15px;
                right: 15px;
                gap: 8px;
            }

            .float-btn {
                width: 48px;
                height: 48px;
            }

            .scroll-btn {
                width: 40px;
                height: 40px;
            }

            .btn-label {
                display: none;
            }

            /* Label ganggu di layar kecil */
        }

        /* Style Preloader */
        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            /* Warna background saat loading */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            /* Harus lebih tinggi dari navbar & floating button */
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loader-content {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .loader-logo {
            width: 120px;
            /* Sesuaikan ukuran logo */
            height: auto;
            animation: pulse-logo 1.5s infinite ease-in-out;
        }

        /* Animasi Garis Loading di bawah logo */
        .loader-line {
            width: 100px;
            height: 3px;
            background: #eeeeee;
            position: relative;
            overflow: hidden;
            border-radius: 5px;
        }

        .loader-line::after {
            content: '';
            position: absolute;
            left: -50%;
            height: 100%;
            width: 50%;
            background: #0d3b66;
            animation: line-move 1s infinite linear;
        }

        /* Keyframes Animasi */
        @keyframes pulse-logo {
            0% {
                transform: scale(0.95);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.05);
                opacity: 1;
            }

            100% {
                transform: scale(0.95);
                opacity: 0.7;
            }
        }

        @keyframes line-move {
            0% {
                left: -50%;
            }

            100% {
                left: 100%;
            }
        }

        /* Class untuk menyembunyikan loader */
        .loader-hidden {
            opacity: 0;
            visibility: hidden;
        }

        .scroll-fade {
            opacity: 0;
            transform: translateY(30px);
            /* Kurangi dari 50px agar tidak terlalu jauh */
            will-change: opacity, transform;
            /* Optimalisasi untuk mobile */
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .scroll-fade.show {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }

        /* KHUSUS MOBILE: Jika ragu, matikan animasi di layar sangat kecil agar pasti muncul */
        @media (max-width: 380px) {
            .scroll-fade {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div id="loader">
        <div class="loader-content">
            {{-- <img src="{{ asset('img/WIKA_Logo.png') }}" alt="Logo WIKA" class="loader-logo"> --}}
            <div class="loader-line"></div>
        </div>
    </div>
    @include('landing.component.navbar')

    <main class="main">
        @yield('content')
    </main>

    @include('landing.component.footer')

    <div class="floating-container">
        {{-- <a href="/#faq" class="float-btn faq-btn shadow-sm" title="Tanya Jawab (FAQ)">
            <img src="{{ asset('/img/FAQ.png') }}" alt="FAQ">
            <span class="btn-label">FAQ</span>
        </a>

        <a href="https://wa.me/6281280084100?text=Halo%20Admin,%20Saya%20ingin%20bertanya%20seputar%20Vms.com!"
            class="float-btn wa-btn shadow" target="_blank" title="Chat WhatsApp">
            <i class="bi bi-whatsapp"></i>
            <span class="btn-label">Bantuan</span>
        </a> --}}

        <div class="float-btn visitor-float shadow-sm d-flex flex-column align-items-center justify-content-center">
            <i class="bi bi-eye-fill"></i>
            <span class="visitor-count">{{ number_format($totalVisitors) }}</span>
            <span class="btn-label">Total Kunjungan</span>
        </div>

        <a href="#" id="scroll-top" class="float-btn scroll-btn d-flex align-items-center justify-content-center">
            <i class="bi bi-arrow-up-short"></i>
        </a>
    </div>

    <!-- Preloader -->
    {{-- <div id="preloader"></div> --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('show');
                        }, 120);
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.20,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.scroll-fade').forEach(el => {
                observer.observe(el);
            });

            // --- LOGIKA SCROLL TO TOP ---
            const scrollTop = document.querySelector('#scroll-top');

            const toggleScrollTop = function() {
                if (scrollTop) {
                    window.scrollY > 100 ?
                        scrollTop.classList.add('active') :
                        scrollTop.classList.remove('active');
                }
            };

            window.addEventListener('load', toggleScrollTop);
            document.addEventListener('scroll', toggleScrollTop);

            if (scrollTop) {
                scrollTop.addEventListener('click', (e) => {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // --- LOADER ---
            const preloader = document.getElementById('loader');
            if (preloader) {
                window.addEventListener('load', function() {
                    setTimeout(() => {
                        preloader.classList.add('loader-hidden');
                    }, 500);
                });
            }
        });

        // let map, marker, geocoder;

        // function initMap() {
        //     geocoder = new google.maps.Geocoder();

        //     const defaultLocation = {
        //         lat: -6.2088,
        //         lng: 106.8456
        //     }; // Jakarta

        //     map = new google.maps.Map(document.getElementById("map"), {
        //         zoom: 14,
        //         center: defaultLocation,
        //     });

        //     marker = new google.maps.Marker({
        //         map: map,
        //         position: defaultLocation,
        //         draggable: true,
        //     });

        //     // Marker digeser → update input
        //     marker.addListener("dragend", function() {
        //         document.getElementById("latitude").value = marker.getPosition().lat();
        //         document.getElementById("longitude").value = marker.getPosition().lng();
        //     });
        // }

        // document.getElementById("address").addEventListener("change", function() {
        //     const address = this.value;

        //     geocoder.geocode({
        //         address: address
        //     }, function(results, status) {
        //         if (status === "OK") {
        //             map.setCenter(results[0].geometry.location);
        //             marker.setPosition(results[0].geometry.location);

        //             document.getElementById("latitude").value =
        //                 results[0].geometry.location.lat();
        //             document.getElementById("longitude").value =
        //                 results[0].geometry.location.lng();
        //         } else {
        //             alert("Alamat tidak ditemukan");
        //         }
        //     });
        // });

        // window.onload = initMap;
    </script>
</body>

</html>
