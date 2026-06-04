@extends('landing.main')
@section('content')
    <style>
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

        /* Responsive */
        @media (max-width: 768px) {
            .event-poster-wrapper {
                height: 180px;
            }
        }
    </style>
    <div class="container py-5 bg-white">
        <div class="text-center">
            <h2 class="fw-bold mb-2" style="color: #182957">Agenda & Kegiatan</h2>
            {{-- @if (isset($generalLanding->title))
                <p class="text-muted">Ikuti berbagai kegiatan dan sosialisasi terbaru dari {{ $generalLanding->title }}</p>
            @endif --}}
            <p class="text-muted">Ikuti berbagai kegiatan dan sosialisasi terbaru</p>
        </div>
        <div class="row gy-4">
            @foreach ($events as $singleEvent)
                <div class="col-lg-4 col-md-6">
                    <div class="event-card">
                        <div class="event-poster-wrapper">
                            <img src="{{ asset('storage/' . $singleEvent->poster) }}" alt="{{ $singleEvent->title }}">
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
    </div>
@endsection
