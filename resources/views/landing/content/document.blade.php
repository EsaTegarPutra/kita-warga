@extends('landing.main')
@section('content')
    <style>
        body {
            background-color: #f4f7fa !important;
        }

        /* Container & Card */
        .main-container {
            max-width: 1000px;
        }

        .document-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: #fff;
        }

        /* Custom Table Styling */
        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table thead th {
            background: none;
            border: none;
            color: #64748b;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 1rem;
        }

        .table tbody tr {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            border-radius: 8px;
            transition: transform 0.2s;
        }

        .table tbody tr:hover {
            transform: scale(1.01);
            background-color: #fdfdfd !important;
        }

        .table td {
            border: none;
            padding: 1rem;
        }

        /* Tombol Download Responsive */
        .btn-download {
            background-color: #0d6efd;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            white-space: nowrap;
        }

        /* --- RESPONSIVE MOBILE OPTIMIZATION --- */
        @media (max-width: 768px) {
            .table thead {
                display: none;
                /* Sembunyikan header tabel di HP */
            }

            .table tbody tr {
                display: block;
                margin-bottom: 1.5rem;
                padding: 1rem;
                border: 1px solid #eee;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            }

            .table td {
                display: block;
                text-align: left !important;
                padding: 0.5rem 0;
            }

            .table td::before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                color: #94a3b8;
                font-size: 0.75rem;
                margin-bottom: 4px;
            }

            .btn-download {
                width: 100%;
                /* Tombol jadi lebar penuh di HP */
                justify-content: center;
                margin-top: 10px;
            }
        }
    </style>

    <div class="container py-5 main-container">
        {{-- HEADER --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2" style="color: #1e293b">Dokumen Pendukung</h2>
            <p class="text-muted">Klik tombol download untuk mengunduh dokumen yang Anda butuhkan</p>
            <div class="mx-auto bg-primary mt-3" style="height: 4px; width: 50px; border-radius: 10px;"></div>
        </div>

        <div class="card document-card p-2 p-md-4">
            <div class="table-responsive" style="border: none;">
                <table id="documentTable" class="table align-middle w-100">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $index => $item)
                            <tr>
                                <td data-label="No">{{ $index + 1 }}</td>
                                <td data-label="Nama Dokumen">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-file-earmark-text text-primary fs-4 me-3 d-none d-md-block"></i>
                                        <span class="fw-semibold text-dark">{{ $item->title }}</span>
                                    </div>
                                </td>
                                <td data-label="Aksi" class="text-center">
                                    <a href="{{ asset('storage/' . $item->file_esg) }}" download
                                        class="btn btn-primary btn-download d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-download"></i>
                                        <span>Download File</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#documentTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true, // Biar warga mudah cari
                language: {
                    search: "Cari Dokumen:",
                    lengthMenu: "Tampil _MENU_",
                    info: "_START_ - _END_ dari _TOTAL_",
                    paginate: {
                        previous: "Prev",
                        next: "Next"
                    }
                }
            });
        });
    </script>
@endsection
