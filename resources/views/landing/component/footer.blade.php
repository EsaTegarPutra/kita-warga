<style>
    .main-footer {
        background-color: #081c3a;
        /* Navy sangat gelap agar elegan */
        color: #ffffff;
        padding: 80px 0 0 0;
        font-size: 0.95rem;
    }

    .footer-brand-text {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #ffffff;
    }

    .footer-address {
        color: #a0aec0;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }

    .img-logo-footer {
        height: 50px;
        width: auto;
        filter: brightness(0) invert(1);
        /* Membuat logo jadi putih otomatis */
        margin-right: 15px;
    }

    .footer-title-menu {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-title-menu::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background-color: #0d6efd;
    }

    .footer-link-list {
        list-style: none;
        padding: 0;
    }

    .footer-link-list li {
        margin-bottom: 12px;
    }

    .footer-link-list a {
        color: #a0aec0;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .footer-link-list a:hover {
        color: #ffffff;
        padding-left: 8px;
    }

    .contact-link {
        color: #a0aec0;
        text-decoration: none;
        display: block;
        margin-bottom: 10px;
        transition: 0.3s;
    }

    .contact-link:hover {
        color: #0d6efd;
    }

    .social-icon-circle {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        /* Background tipis */
        display: flex;
        /* PENTING agar ikon di tengah */
        align-items: center;
        /* Tengah Vertikal */
        justify-content: center;
        /* Tengah Horizontal */
        border-radius: 50%;
        color: white !important;
        /* Warna ikon */
        margin-right: 10px;
        text-decoration: none;
        transition: 0.3s;
    }

    .social-icon-circle i {
        font-size: 1.2rem;
        /* Ukuran ikon */
    }

    .social-icon-circle:hover {
        background: #0d6efd;
        transform: translateY(-3px);
    }

    .op-hours-card {
        background: rgba(255, 255, 255, 0.05);
        border-left: 3px solid #0d6efd;
        padding: 15px;
        border-radius: 0 8px 8px 0;
    }

    /* Status ONLINE (Hijau) */
    .ops-status.online {
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .ops-status.online .dot {
        width: 6px;
        height: 6px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-green 2s infinite;
    }

    /* Status OFFLINE (Merah/Abu-abu) */
    .ops-status.offline {
        color: #f87171;
        background: rgba(248, 113, 113, 0.1);
        padding: 4px 12px;
        border-radius: 100px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .ops-status.offline .dot {
        width: 6px;
        height: 6px;
        background: #f87171;
        border-radius: 50%;
    }

    @keyframes pulse-green {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        }

        70% {
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    .footer-bottom {
        margin-top: 60px;
        padding: 25px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        color: #718096;
        font-size: 0.85rem;
    }
</style>
<footer class="main-footer">
    <div class="container">
        <div class="row gy-5">
            {{-- Kolom 1: Identitas --}}
            <div class="col-lg-5">
                {{-- <div class="mb-4">
                    @if ($generalLanding && $generalLanding->logo)
                        <img src="{{ asset('storage/' . $generalLanding->logo) }}" alt="Logo" class="img-logo-footer">
                    @else
                        <div class="text-white-50 fw-bold">LOGO PORTAL</div>
                    @endif
                </div> --}}

                {{-- Gunakan operator ?-> untuk keamanan --}}
                <h5 class="footer-brand-text">{{ $generalLanding?->title ?? 'Portal Informasi Warga' }}</h5>

                <p class="footer-address">
                    @if ($generalLanding?->address)
                        {!! nl2br(e($generalLanding->address)) !!}
                    @else
                        Alamat belum diatur dalam pengaturan.
                    @endif
                </p>

                <div class="contact-info">
                    <a href="mailto:{{ $generalLanding?->email ?? '' }}" class="contact-link">
                        <i class="bi bi-envelope-at-fill me-2 text-primary"></i>
                        {{ $generalLanding?->email ?? 'admin@email.com' }}
                    </a>
                    <a href="tel:{{ $generalLanding?->phone_number ?? '' }}" class="contact-link">
                        <i class="bi bi-whatsapp me-2 text-success"></i>
                        {{ $generalLanding?->phone_number ?? '-' }}
                    </a>
                </div>
            </div>

            {{-- Kolom 2: Tautan Cepat --}}
            <div class="col-lg-3 col-md-6 ps-lg-5">
                <h5 class="footer-title-menu">Tautan Cepat</h5>
                <ul class="footer-link-list">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/profil') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/infografis') }}">Infografis</a></li>
                    <li><a href="{{ url('/kegiatan') }}">Kegiatan Lingkungan</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Sosial Media & Jam Operasional --}}
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title-menu">Media Sosial</h5>
                <p class="text-light small mb-3">Ikuti kami untuk update kegiatan terbaru di lingkungan
                    {{ $generalLanding?->area_code ?? '' }}.</p>

                <div class="d-flex mb-4">
                    @if ($generalLanding?->facebook)
                        <a href="{{ $generalLanding->facebook }}" target="_blank" class="social-icon-circle"><i
                                class="bi bi-facebook"></i></a>
                    @endif
                    @if ($generalLanding?->instagram)
                        <a href="{{ $generalLanding->instagram }}" target="_blank" class="social-icon-circle"><i
                                class="bi bi-instagram"></i></a>
                    @endif
                    @if ($generalLanding?->youtube)
                        <a href="{{ $generalLanding->youtube }}" target="_blank" class="social-icon-circle"><i
                                class="bi bi-youtube"></i></a>
                    @endif
                    @if ($generalLanding?->tiktok)
                        <a href="{{ $generalLanding->tiktok }}" target="_blank" class="social-icon-circle"><i
                                class="bi bi-tiktok"></i></a>
                    @endif
                </div>

                <div class="op-hours-card">
                    <small class="d-block text-primary fw-bold mb-1"><i class="bi bi-clock-history me-1"></i> Jam
                        Layanan Operasional:</small>
                    <span class="d-block">
                        {{-- Cek keberadaan objek dan kolom jam operasional --}}
                        @if ($generalLanding && $generalLanding->start_time && $generalLanding->end_time)
                            @php
                                $now = \Carbon\Carbon::now('Asia/Jakarta');

                                // Mapping hari ke angka (1 = Senin, 7 = Minggu)
                                $days = [
                                    'Senin' => 1,
                                    'Selasa' => 2,
                                    'Rabu' => 3,
                                    'Kamis' => 4,
                                    'Jumat' => 5,
                                    'Sabtu' => 6,
                                    'Minggu' => 7,
                                ];

                                $startDayNum = $days[$generalLanding->start_day] ?? 1;
                                $endDayNum = $days[$generalLanding->end_day] ?? 5;
                                $currentDayNum = $now->dayOfWeek == 0 ? 7 : $now->dayOfWeek;

                                // Jam Operasional
                                $startTime = \Carbon\Carbon::createFromFormat(
                                    'H:i:s',
                                    $generalLanding->start_time,
                                    'Asia/Jakarta',
                                );
                                $endTime = \Carbon\Carbon::createFromFormat(
                                    'H:i:s',
                                    $generalLanding->end_time,
                                    'Asia/Jakarta',
                                );

                                // Cek: Apakah hari ini masuk range kerja DAN jamnya masuk range kerja?
                                $isOpen =
                                    $currentDayNum >= $startDayNum &&
                                    $currentDayNum <= $endDayNum &&
                                    $now->between($startTime, $endTime);
                            @endphp
                            <div class="ops-status {{ $isOpen ? 'online' : 'offline' }}">
                                <span class="dot"></span>
                                {{ $isOpen ? 'Customer Service Online' : 'Currently Offline' }}
                            </div><br>
                            {{ $generalLanding->start_day }} —
                            {{ $generalLanding->end_day }}:
                            {{ \Carbon\Carbon::parse($generalLanding->start_time)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($generalLanding->end_time)->format('H:i') }} WIB
                        @else
                            Jam operasional belum diatur.
                        @endif
                    </span>
                    <small class="text-white-50 mt-1 d-block" style="font-size: 0.75rem;">*Layanan administrasi di luar
                        jam ini akan diproses hari berikutnya.</small>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="footer-bottom text-center">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start mb-3 mb-md-0">
                    <p class="mb-0">&copy; {{ date('Y') }}
                        <strong>{{ $generalLanding?->title ?? 'Portal Warga' }}</strong>. Seluruh Hak Cipta Dilindungi.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small>Kode Wilayah: {{ $generalLanding?->area_code ?? '-' }} | Dibuat dengan ❤️ untuk
                        Warga</small>
                </div>
            </div>
        </div>
    </div>
</footer>
