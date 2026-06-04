@extends('landing.main')

@section('content')
    <style>
        :root {
            --primary-blue: #2563eb;
            --secondary-blue: #3b82f6;
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --text-dark: #0f172a;
            --text-slate: #64748b;
            --card-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }

        #stats-section,
        #finance-section {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Elegant Badge Tagline */
        .section-tagline {
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: 0.7rem;
            padding: 8px 20px;
            border-radius: 50px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
        }

        /* Styling Dasar Card sesuai keinginan awal */
        .stat-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.1);
            border-color: #0d6efd;
        }

        /* Pengaturan Ukuran Angka & Rp */
        .currency-label {
            font-size: 1.5rem;
        }

        .text-data-large {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.75rem;
            /* Ukuran pas untuk desktop */
            font-weight: 800;
            letter-spacing: -1px;
        }

        .ls-1 {
            letter-spacing: 0.5px;
        }

        /* Responsif: Menyesuaikan ukuran font di layar HP */
        @media (max-width: 576px) {
            .text-data-large {
                font-size: 1.85rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .currency-label {
                font-size: 1.2rem;
            }
        }

        /* Animasi Icon Box */
        .icon-box {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            /* Mencegah ikon gepeng jika teks di sampingnya panjang */
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-card:hover .icon-box {
            transform: scale(1.1) rotate(-5deg);
        }

        .finance-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Progress Styling */
        .progress-minimal {
            height: 8px;
            background-color: #f1f5f9;
            border-radius: 10px;
            margin-top: 10px;
        }

        /* Banner Dark Strategy */
        .summary-banner {
            background: #0f172a;
            border-radius: 30px;
            padding: 3.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
        }

        /* Glass Effect for Finance Badge */
        .finance-badge {
            backdrop-filter: blur(4px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Info Alert Refinement */
        .info-alert-custom {
            background: #f8fafc;
            border-left: 5px solid var(--primary-blue);
            border-radius: 16px;
            padding: 1.5rem;
        }
    </style>

    <section id="stats-section" class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5 justify-content-center text-center" data-aos="fade-up">
                <div class="col-lg-7">
                    <span class="section-tagline bg-primary text-white mb-3">Insight Kependudukan</span>
                    <h2 class="display-title mb-3 fw-bold">Statistik Transparansi <span class="text-primary">RT 01</span></h2>
                    <p class="text-muted fs-5 px-lg-5">Satu dashboard untuk semua data warga. Real-time, transparan, dan
                        akurat.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary me-3 mb-0">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h5 class="text-slate fw-bold text-uppercase ls-1 d-block">Total Penduduk</h5>
                            </div>
                        </div>
                        <div class="text-data-large">{{ number_format($populations, 0, ',', '.') }}</div>
                        <p class="text-muted small mt-2 mb-0 border-top pt-2">Data kependudukan terbaru.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box bg-info bg-opacity-10 text-info me-3 mb-0">
                                <i class="bi bi-house-door-fill"></i>
                            </div>
                            <div>
                                <h5 class="text-slate fw-bold text-uppercase ls-1 d-block">Kepala Keluarga</h5>
                            </div>
                        </div>
                        <div class="text-data-large">{{ number_format($families, 0, ',', '.') }}</div>
                        <p class="text-muted small mt-2 mb-0 border-top pt-2">Rasio hunian tetap stabil.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card h-100">
                        <h5 class="text-slate fw-bold text-uppercase ls-1 d-block mb-4">Proporsi Gender</h5>

                        @php
                            $male_pct = $populations > 0 ? round(($male / $populations) * 100) : 0;
                            $female_pct = $populations > 0 ? round(($female / $populations) * 100) : 0;
                        @endphp

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <span class="fw-bold text-dark">Laki-laki</span>
                                <span class="text-primary h5 mb-0 fw-800">{{ $male_pct }}%</span>
                            </div>
                            <div class="progress progress-minimal">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $male_pct }}%">
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <span class="fw-bold text-dark">Perempuan</span>
                                <span class="text-info h5 mb-0 fw-800">{{ $female_pct }}%</span>
                            </div>
                            <div class="progress progress-minimal">
                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $female_pct }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="summary-banner mt-5" data-aos="zoom-in">
                <div class="row align-items-center">
                    <div class="col-lg-5 text-center text-lg-start mb-4 mb-lg-0">
                        <h3 class="fw-bold mb-2">Struktur Demografis</h3>
                        <p class="text-white-50 mb-0">Komposisi rentang usia warga berdasarkan kategori produktivitas.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-4 text-center border-start border-white border-opacity-10">
                                <h2 class="fw-extrabold mb-0">{{ $childrenPercent }}%</h2>
                                <span class="text-white-50 small">Anak-anak</span>
                            </div>
                            <div class="col-4 text-center border-start border-white border-opacity-10">
                                <h2 class="text-primary fw-extrabold mb-0">{{ $productivePercent }}%</h2>
                                <span class="text-white-50 small">Produktif</span>
                            </div>
                            <div class="col-4 text-center border-start border-white border-opacity-10">
                                <h2 class="fw-extrabold mb-0">{{ $elderlyPercent }}%</h2>
                                <span class="text-white-50 small">Lansia</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="finance-section" class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row mb-5 align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="section-tagline bg-success text-white mb-3">Laporan Keuangan</span>
                    <h2 class="display-title mb-3 fw-bold">Arus <span class="text-success">Kas RT</span></h2>
                    <p class="text-muted lead">Laporan dana warga dikelola secara terbuka dan profesional.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card border-top border-success border-5 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="icon-box bg-success bg-opacity-10 text-success mb-0">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <span class="finance-badge text-success bg-success-subtle">Total Pemasukan</span>
                        </div>

                        <div class="amount-wrapper">
                            <div class="d-flex align-items-baseline flex-wrap">
                                <span class="currency-label text-muted fw-light me-2">Rp</span>
                                <div class="text-data-large text-success lh-1">
                                    {{ number_format($totalIncome, 0, ',', '.') }}</div>
                            </div>
                            <p class="text-muted small mt-3 mb-0">Total akumulasi dana masuk periode ini</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card border-top border-danger border-5 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="icon-box bg-danger bg-opacity-10 text-danger mb-0">
                                <i class="bi bi-cart-dash"></i>
                            </div>
                            <span class="finance-badge text-danger bg-danger-subtle">Total Pengeluaran</span>
                        </div>

                        <div class="amount-wrapper">
                            <div class="d-flex align-items-baseline flex-wrap">
                                <span class="currency-label text-muted fw-light me-2">Rp</span>
                                <div class="text-data-large text-danger lh-1">
                                    {{ number_format($totalExpense, 0, ',', '.') }}</div>
                            </div>
                            <p class="text-muted small mt-3 mb-0">Total akumulasi dana keluar periode ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12" data-aos="fade-up">
                    <div class="info-alert-custom d-flex align-items-center">
                        <div class="icon-box bg-primary text-white mb-0 me-3 shadow-sm"
                            style="min-width: 45px; height: 45px;">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <p class="mb-0 text-muted small">
                            <strong>Catatan Keamanan:</strong> Data diperbarui secara otomatis melalui sistem validasi
                            bendahara.
                            Warga dapat melihat detail mutasi di kantor sekretariat RT atau aplikasi warga.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
