<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - {{ $generalLanding->title }}</title>
    <link rel="icon" type="image/png" href="/favicon.png">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-bg: #ffffff;
            --sidebar-width: 280px;
            --sidebar-mini-width: 85px;
            --blue: #182957;
            --primary: #0d6efd;
            --text-muted: #899bbd;
            --hover-bg: #f6f9ff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }

        /* --- SIDEBAR BASE --- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            z-index: 1050;
            transition: all 0.3s ease-in-out;
            background: var(--sidebar-bg);
            border-right: 1px solid #ebeef5;
            padding: 20px;
            overflow-y: auto;
        }

        /* --- MAIN CONTENT BASE --- */
        .main {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease-in-out;
            padding: 30px;
            min-height: 100vh;
        }

        /* --- MOBILE HEADER (Hanya muncul di HP) --- */
        .mobile-nav {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 65px;
            background: #fff;
            padding: 0 20px;
            z-index: 1000;
            border-bottom: 1px solid #ebeef5;
            align-items: center;
            justify-content: space-between;
        }

        /* --- OVERLAY (Gelap saat sidebar buka di HP) --- */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
            backdrop-filter: blur(2px);
        }

        /* --- RESPONSIVE LOGIC --- */

        /* Desktop Mode (Layar Besar) */
        @media (min-width: 1200px) {

            /* Saat Sidebar Mengecil */
            body.toggle-sidebar .sidebar {
                width: var(--sidebar-mini-width);
                padding: 20px 0;
                /* Reset padding kiri kanan jadi 0 */
            }

            body.toggle-sidebar .main {
                margin-left: var(--sidebar-mini-width);
            }

            body.toggle-sidebar .sidebar {
                width: var(--sidebar-mini-width);
                padding: 20px 0;
            }

            /* Paksa semua isi header jadi ke tengah */
            body.toggle-sidebar .sidebar-header {
                justify-content: center !important;
                padding: 0 !important;
                margin-bottom: 20px !important;
            }

            /* Sembunyikan Logo & Margin Otomatis pada Icon List */
            body.toggle-sidebar .logo-text,
            body.toggle-sidebar .nav-heading {
                display: none !important;
            }

            body.toggle-sidebar .toggle-icon {
                margin: 0 auto !important;
                /* Paksa icon list ke tengah */
            }

            /* PERBAIKAN IKON MENU: Menghilangkan miring */
            body.toggle-sidebar .sidebar-nav .nav-link {
                justify-content: center !important;
                padding: 12px 0 !important;
                /* Simetris atas bawah */
                margin: 0 !important;
                border-radius: 0;
            }

            body.toggle-sidebar .sidebar-nav .nav-link i {
                margin: 0 !important;
                /* Hapus me-3 atau margin kanan manapun */
                padding: 0 !important;
                font-size: 24px;
            }

            body.toggle-sidebar .sidebar-nav .nav-link span,
            body.toggle-sidebar .sidebar-nav .nav-link .bi-chevron-down {
                display: none !important;
            }
        }

        /* Mobile Mode (Layar Kecil) */
        @media (max-width: 1199px) {
            .mobile-nav {
                display: flex;
            }

            .sidebar {
                left: -100%;
            }

            /* Sembunyi ke kiri */
            .main {
                margin-left: 0;
                padding-top: 85px;
            }

            body.toggle-sidebar .sidebar {
                left: 0;
            }

            body.toggle-sidebar .sidebar-overlay {
                display: block;
            }
        }

        /* --- LOADER STYLE --- */
        #loader {
            position: fixed;
            inset: 0;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: 0.5s;
        }

        .loader-hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-line {
            width: 100px;
            height: 3px;
            background: #eee;
            position: relative;
            overflow: hidden;
        }

        .loader-line::after {
            content: '';
            position: absolute;
            left: -50%;
            height: 100%;
            width: 50%;
            background: var(--blue);
            animation: line-move 1s infinite linear;
        }

        @keyframes line-move {
            0% {
                left: -50%;
            }

            100% {
                left: 100%;
            }
        }
    </style>
</head>

<body>

    <div id="loader">
        <div class="loader-line"></div>
    </div>

    <header class="mobile-nav shadow-sm">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-shield-check-fill text-primary fs-3"></i>
            <span class="fw-bold">ADMIN</span>
        </div>
        <i class="bi bi-list fs-2" onclick="toggleSidebar()" style="cursor:pointer"></i>
    </header>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    @include('admin.component.sidebar')

    <main class="main">
        @yield('content')
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Fungsi Utama Toggle
        function toggleSidebar() {
            document.body.classList.toggle('toggle-sidebar');
        }

        // Loader
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            setTimeout(() => loader.classList.add('loader-hidden'), 500);
        });
    </script>
</body>

</html>
