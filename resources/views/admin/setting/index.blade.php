@extends('admin.main-admin')
@section('content')
    <div class="container mt-5">
        <h3 class="mb-4 fw-semibold">Landing Setting</h3>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-4 shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i>
                Terjadi kesalahan, silakan cek kembali form.
            </div>
        @endif


        {{-- MENU TAB --}}
        <ul class="nav nav-tabs mb-4" id="landingSettingTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab', 'general') == 'general' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#general">
                    <i class="bi bi-info-circle me-1"></i> Informasi Umum
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'banner' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#banner">
                    <i class="bi bi-image me-1"></i> Banner
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'profile' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#profile">
                    <i class="bi bi-person-circle me-1"></i> Profil
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'gallery' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#gallery">
                    <i class="bi bi-images me-1"></i> Galeri
                </button>
            </li>
            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'faq' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#faq">
                    <i class="bi bi-question-circle me-1"></i> FAQ
                </button>
            </li> --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'event' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#event">
                    <i class="bi bi-calendar2-event me-1"></i> Event
                </button>
            </li>
            {{-- <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium text-dark {{ request('tab') == 'esg' ? 'active' : '' }}"
                    data-bs-toggle="tab" data-bs-target="#esg">
                    <i class="bi bi-file-pdf me-1"></i> ESG
                </button>
            </li> --}}
        </ul>

        {{-- TAB CONTENT --}}
        <div class="tab-content">
            {{-- ===================== GENERAL LANDING SETTINGS ===================== --}}
            <div class="tab-pane fade {{ request('tab', 'general') == 'general' ? 'show active' : '' }}" id="general">
                <form action="{{ route('admin.setting.general-landing.update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- KOLOM KIRI: IDENTITAS & KONTAK --}}
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h5 class="fw-bold mb-0">Identitas & Kontak Utama</h5>
                                    <p class="text-muted small">Informasi dasar yang akan muncul di header, footer, dan
                                        kontak website.</p>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    <div class="row g-3">
                                        {{-- Title / Nama RT RW --}}
                                        <div class="col-md-8">
                                            <label class="form-label fw-semibold">Nama Instansi / Judul Website</label>
                                            <input type="text" name="title" class="form-control form-control-lg"
                                                placeholder="Contoh: Paguyuban Warga RW 05 Desa Wika"
                                                value="{{ $generalLanding->title ?? '' }}">
                                        </div>

                                        {{-- Kode Wilayah / Area Code --}}
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Kode Wilayah</label>
                                            <input type="text" name="area_code" class="form-control form-control-lg"
                                                placeholder="Contoh: 3201.05"
                                                value="{{ $generalLanding->area_code ?? '' }}">
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Email Resmi</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i
                                                        class="bi bi-envelope"></i></span>
                                                <input type="email" name="email" class="form-control border-start-0"
                                                    value="{{ $generalLanding->email ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- Phone Number --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Nomor Telepon/WhatsApp</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i
                                                        class="bi bi-whatsapp"></i></span>
                                                <input type="text" name="phone_number"
                                                    class="form-control border-start-0"
                                                    value="{{ $generalLanding->phone_number ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- Address --}}
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                                            <textarea name="address" rows="3" class="form-control" placeholder="Jl. Merpati No. 123, Kelurahan... ">{{ $generalLanding->address ?? '' }}</textarea>
                                        </div>

                                        {{-- Latitude --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Latitude</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i
                                                        class="bi bi-geo-alt"></i></span>
                                                <input type="text" name="latitude" class="form-control border-start-0"
                                                    placeholder="Contoh: -6.208763"
                                                    value="{{ $generalLanding->latitude ?? '' }}">
                                            </div>
                                        </div>

                                        {{-- Longitude --}}
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Longitude</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i
                                                        class="bi bi-geo-alt"></i></span>
                                                <input type="text" name="longitude"
                                                    class="form-control border-start-0" placeholder="Contoh: 106.845599"
                                                    value="{{ $generalLanding->longitude ?? '' }}">
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-3 border-top">
                                            <h6 class="fw-bold mb-3">
                                                <i class="bi bi-person-badge-fill me-2 text-primary"></i>
                                                Kepala / Ketua Kepengurusan
                                            </h6>

                                            <div class="row align-items-center g-4">
                                                {{-- FOTO KETUA --}}
                                                <div class="col-md-4 text-center">
                                                    <div class="border rounded-4 p-3 bg-light">
                                                        @if (!empty($generalLanding?->leader_photo))
                                                            <img src="{{ asset('storage/' . $generalLanding->leader_photo) }}"
                                                                class="img-fluid rounded-3 mb-3"
                                                                style="max-height: 180px;" id="previewLeaderPhoto">
                                                        @else
                                                            <img src="{{ asset('img/no-image.png') }}"
                                                                class="img-fluid rounded-3 mb-3"
                                                                style="max-height: 180px;" id="previewLeaderPhoto">
                                                        @endif

                                                        <label class="form-label small fw-semibold">Foto Ketua</label>
                                                        <input type="file" name="leader_photo"
                                                            class="form-control form-control-sm"
                                                            onchange="previewLeader(this)">
                                                        <small class="text-muted d-block mt-1">
                                                            PNG / JPG, max 2MB
                                                        </small>
                                                    </div>
                                                </div>

                                                {{-- IDENTITAS KETUA --}}
                                                <div class="col-md-8">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Nama Lengkap</label>
                                                            <input type="text" name="leader_name" class="form-control"
                                                                placeholder="Contoh: Budi Santoso"
                                                                value="{{ $generalLanding->leader_name ?? '' }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Jabatan</label>
                                                            <input type="text" name="leader_position"
                                                                class="form-control" placeholder="Contoh: Ketua RW 05"
                                                                value="{{ $generalLanding->leader_position ?? '' }}">
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label fw-semibold">Sambutan Singkat</label>
                                                            <textarea name="leader_greeting" rows="4" class="form-control"
                                                                placeholder="Tulis sambutan singkat dari Ketua untuk warga...">{{ $generalLanding->leader_greeting ?? '' }}</textarea>
                                                            <small class="text-muted">
                                                                Ditampilkan di halaman utama website
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-3 border-top">
                                            <h6 class="fw-bold mb-3"><i class="bi bi-clock me-2 text-primary"></i>Jam
                                                Operasional Layanan</h6>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-semibold">Hari Mulai</label>
                                                    <select name="start_day" class="form-select border-primary-subtle">
                                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                                            <option value="{{ $hari }}"
                                                                {{ ($generalLanding->start_day ?? '') == $hari ? 'selected' : '' }}>
                                                                {{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-semibold">Hari Sampai</label>
                                                    <select name="end_day" class="form-select border-primary-subtle">
                                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                                                            <option value="{{ $hari }}"
                                                                {{ ($generalLanding->end_day ?? 'Jumat') == $hari ? 'selected' : '' }}>
                                                                {{ $hari }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                {{-- Jam Mulai --}}
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-semibold">Jam Buka
                                                        (Mulai)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light"><i
                                                                class="bi bi-play-circle text-success"></i></span>
                                                        <input type="time" name="start_time" class="form-control"
                                                            value="{{ $generalLanding?->start_time ? \Carbon\Carbon::parse($generalLanding->start_time)->format('H:i') : '' }}">
                                                    </div>
                                                    <small class="text-muted" style="font-size: 0.7rem;">Contoh:
                                                        08:00</small>
                                                </div>

                                                {{-- Jam Selesai --}}
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label small fw-semibold">Jam Tutup
                                                        (Selesai)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light"><i
                                                                class="bi bi-stop-circle text-danger"></i></span>
                                                        <input type="time" name="end_time" class="form-control"
                                                            value="{{ $generalLanding?->end_time ? \Carbon\Carbon::parse($generalLanding->end_time)->format('H:i') : '' }}">
                                                    </div>
                                                    <small class="text-muted" style="font-size: 0.7rem;">Contoh:
                                                        17:00</small>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            {{-- MEDIA SOSIAL CARD --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h5 class="fw-bold mb-0">Link Media Sosial</h5>
                                    <p class="text-muted small">Masukkan URL lengkap (termasuk https://)</p>
                                </div>
                                <div class="card-body px-4 pb-4">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="small fw-bold">Facebook</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white"><i
                                                        class="bi bi-facebook"></i></span>
                                                <input type="text" name="facebook" class="form-control"
                                                    value="{{ $generalLanding->facebook ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold">Instagram</label>
                                            <div class="input-group">
                                                <span class="input-group-text text-white"
                                                    style="background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); border:none;"><i
                                                        class="bi bi-instagram"></i></span>
                                                <input type="text" name="instagram" class="form-control"
                                                    value="{{ $generalLanding->instagram ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold">YouTube Channel</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-danger text-white"><i
                                                        class="bi bi-youtube"></i></span>
                                                <input type="text" name="youtube" class="form-control"
                                                    value="{{ $generalLanding->youtube ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold">TikTok</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark text-white"><i
                                                        class="bi bi-tiktok"></i></span>
                                                <input type="text" name="tiktok" class="form-control"
                                                    value="{{ $generalLanding->tiktok ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold">Twitter / X</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-black text-white"><i
                                                        class="bi bi-twitter-x"></i></span>
                                                <input type="text" name="twitter" class="form-control"
                                                    value="{{ $generalLanding->twitter ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: LOGO --}}
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <h5 class="fw-bold mb-0">Logo Website</h5>
                                </div>
                                <div class="card-body px-4 pb-4 text-center">
                                    <div class="mb-3">
                                        @if (!empty($generalLanding->logo))
                                            <img src="{{ asset('storage/' . $generalLanding->logo) }}" id="previewLogo"
                                                class="img-fluid rounded-3 mb-3 p-3 border"
                                                style="max-height: 150px; background: #f8f9fa;">
                                        @else
                                            <img src="{{ asset('img/no-image.png') }}" id="previewLogo"
                                                class="img-fluid rounded-3 mb-3 p-3 border"
                                                style="max-height: 150px; background: #f8f9fa;">
                                        @endif
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label small fw-bold">Ganti Logo</label>
                                        <input type="file" name="logo" class="form-control"
                                            onchange="previewImage(this)">
                                        <small class="text-muted d-block mt-1">Format: PNG, JPG (Max 2MB). Gunakan latar
                                            belakang transparan untuk hasil terbaik.</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Button --}}
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <div class="form-check form-switch mb-3 mt-3">
                                        <input class="form-check-input" type="checkbox" name="maintenance_mode"
                                            id="maintenance"
                                            {{ $generalLanding->maintenance_mode ?? false ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-danger" for="maintenance">Maintenance
                                            Mode</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 shadow-sm">
                                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Semua Perubahan
                                    </button>
                                    <a href="{{ url('/') }}" target="_blank"
                                        class="btn btn-outline-secondary w-100 mt-2 py-2 rounded-3">
                                        <i class="bi bi-eye me-1"></i> Lihat Live Website
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== PROFILE LANDING SETTINGS ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'profile' ? 'show active' : '' }}" id="profile">

                <div class="row">
                    <div class="col-lg-6">
                        <form action="{{ route('admin.setting.profile-landing.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card">
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Visi</label>
                                        <textarea name="vision" class="form-control" rows="3">{{ $profileLanding->vision ?? '' }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Misi</label>
                                        <textarea name="mission" class="form-control" rows="3">{{ $profileLanding->mission ?? '' }}</textarea>
                                    </div>

                                    <h5 class="fw-bold">Sejarah</h5>
                                    <div class="mb-3">
                                        @if (!empty($profileLanding?->history_picture))
                                            <img src="{{ asset('storage/' . $profileLanding->history_picture) }}"
                                                class="img-fluid rounded-3 mb-3" style="max-height: 180px;"
                                                id="previewHistoryPhoto">
                                        @else
                                            <img src="{{ asset('img/no-image.png') }}" class="img-fluid rounded-3 mb-3"
                                                style="max-height: 180px;" id="previewHistoryPhoto">
                                        @endif
                                        <label class="form-label small fw-semibold">Foto Sejarah</label>
                                        <input type="file" name="history_picture" class="form-control form-control-sm"
                                            onchange="previewHistory(this)">
                                        <small class="text-muted d-block mt-1">
                                            PNG / JPG, max 2MB
                                        </small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Deskripsi <span
                                                class="text-muted">(Opsional)</span></label>
                                        <textarea name="history_description" class="form-control" rows="4">{{ $profileLanding->history_description ?? '' }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                    </button>

                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 rounded-4 mb-4">
                            <div
                                class="card-header bg-white border-0 py-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 fw-semibold">{{ isset($bagan) ? 'Edit Bagan' : 'Tambah Bagan' }}
                                    </h5>
                                    <small class="text-muted">Atur judul dan gambar bagan landing page</small>
                                </div>
                                <span class="badge bg-light text-primary border">Landing Page</span>
                            </div>

                            <div class="card-body">
                                <form
                                    action="{{ isset($bagan) ? route('admin.setting.bagan.update', $bagan->id) : route('admin.setting.bagan.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @isset($bagan)
                                        @method('PUT')
                                    @endisset

                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Bagan Title</label>
                                            <input type="text" name="title" class="form-control form-control-lg"
                                                value="{{ old('title', $bagan->title ?? '') }}"
                                                placeholder="Contoh: WIKA Integrated Smart E-Procurement">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Bagan Image</label>
                                            <input type="file" name="picture" class="form-control form-control-lg"
                                                accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                            <small class="text-muted mt-1 d-block"><i
                                                    class="bi bi-info-circle me-1"></i>JPG / PNG
                                                · Maks 2MB</small>
                                            @error('picture')
                                                <small class="text-danger d-block mt-1"><i
                                                        class="bi bi-x-circle me-1"></i>{{ $message }}</small>
                                            @enderror
                                        </div>

                                        @isset($bagan)
                                            <div class="col-12">
                                                <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
                                                    <img src="{{ asset('storage/' . $bagan->picture) }}"
                                                        class="rounded-3 border"
                                                        style="width:180px;height:90px;object-fit:cover">
                                                    <div>
                                                        <div class="fw-medium mb-1">Gambar Bagan Saat Ini</div>
                                                        <small class="text-muted">Gambar ini akan diganti jika Anda mengupload
                                                            gambar
                                                            baru</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endisset
                                    </div>

                                    <div class="mt-4 d-flex justify-content-end gap-2">
                                        @isset($bagan)
                                            <a href="{{ route('admin.setting.setting_page', ['tab' => 'profile']) }}"
                                                class="btn btn-outline-secondary px-4">Batal</a>
                                        @endisset
                                        <button class="btn btn-primary px-4">
                                            <i class="bi bi-save me-1"></i>
                                            {{ isset($bagan) ? 'Update Bagan' : 'Simpan Bagan' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card shadow-sm border-0 rounded-4 mb-4">
                            <div
                                class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-semibold">List Bagan</h5>
                                <span class="text-muted small">Total: {{ count($bagans) }} bagan</span>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="baganTable" class="table align-middle table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="60">No</th>
                                                <th>Judul</th>
                                                <th width="180">Gambar</th>
                                                <th width="140" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($bagans as $item => $b)
                                                {{-- Ganti $bagan ke $b agar tidak konflik dengan variabel edit --}}
                                                <tr>
                                                    <td>{{ $item + 1 }}</td>
                                                    <td>
                                                        <div class="fw-medium">{{ $b->title }}</div>
                                                        <small class="text-muted">Bagan Landing Page</small>
                                                    </td>
                                                    <td>
                                                        <img src="{{ asset('storage/' . $b->picture) }}"
                                                            class="rounded-3 border"
                                                            style="width: 140px; height: 70px; object-fit: cover;">
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('admin.setting.setting_page', ['edit_bagan' => $b->id, 'tab' => 'profile']) }}"
                                                                class="btn btn-outline-primary"><i
                                                                    class="bi bi-pencil"></i></a>
                                                            <form
                                                                action="{{ route('admin.setting.bagan.destroy', $b->id) }}"
                                                                method="POST" onsubmit="return confirm('Yakin hapus?')">
                                                                @csrf @method('DELETE')
                                                                <button class="btn btn-outline-danger"><i
                                                                        class="bi bi-trash"></i></button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-4">Belum ada
                                                        bagan</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`

            {{-- ===================== BANNER ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'banner' ? 'show active' : '' }}" id="banner">
                <div class="row">
                    <div class="col-md-12">
                        {{-- FORM ADD/EDIT BANNER HEADER --}}
                        <div class="card shadow-sm border-0 rounded-4 mb-4">
                            <div
                                class="card-header bg-white border-0 py-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 fw-semibold">{{ isset($banner) ? 'Edit Banner' : 'Tambah Banner' }}
                                    </h5>
                                    <small class="text-muted">Atur judul dan gambar banner landing page</small>
                                </div>
                                <span class="badge bg-light text-primary border">Landing Page</span>
                            </div>

                            <div class="card-body">
                                <form
                                    action="{{ isset($banner) ? route('admin.setting.banner.update', $banner->id) : route('admin.setting.banner.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @isset($banner)
                                        @method('PUT')
                                    @endisset

                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Banner Title</label>
                                            <input type="text" name="title" class="form-control form-control-lg"
                                                value="{{ old('title', $banner->title ?? '') }}"
                                                placeholder="Contoh: WIKA Integrated Smart E-Procurement">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Banner Image</label>
                                            <input type="file" name="picture" class="form-control form-control-lg"
                                                accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                            <small class="text-muted mt-1 d-block"><i
                                                    class="bi bi-info-circle me-1"></i>JPG / PNG
                                                · Maks 2MB</small>
                                            @error('picture')
                                                <small class="text-danger d-block mt-1"><i
                                                        class="bi bi-x-circle me-1"></i>{{ $message }}</small>
                                            @enderror
                                        </div>

                                        @isset($banner)
                                            <div class="col-12">
                                                <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
                                                    <img src="{{ asset('storage/' . $banner->picture) }}"
                                                        class="rounded-3 border"
                                                        style="width:180px;height:90px;object-fit:cover">
                                                    <div>
                                                        <div class="fw-medium mb-1">Gambar Banner Saat Ini</div>
                                                        <small class="text-muted">Gambar ini akan diganti jika Anda mengupload
                                                            gambar
                                                            baru</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endisset
                                    </div>

                                    <div class="mt-4 d-flex justify-content-end gap-2">
                                        @isset($banner)
                                            <a href="{{ route('admin.setting.setting_page', ['tab' => 'banner']) }}"
                                                class="btn btn-outline-secondary px-4">Batal</a>
                                        @endisset
                                        <button class="btn btn-primary px-4">
                                            <i class="bi bi-save me-1"></i>
                                            {{ isset($banner) ? 'Update Banner' : 'Simpan Banner' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LIST BANNER --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">List Banner</h5>
                        <span class="text-muted small">Total: {{ count($banners) }} banner</span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="bannerTable" class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Judul</th>
                                        <th width="180">Gambar</th>
                                        <th width="140" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($banners as $item => $b)
                                        {{-- Ganti $banner ke $b agar tidak konflik dengan variabel edit --}}
                                        <tr>
                                            <td>{{ $item + 1 }}</td>
                                            <td>
                                                <div class="fw-medium">{{ $b->title }}</div>
                                                <small class="text-muted">Banner Landing Page</small>
                                            </td>
                                            <td>
                                                <img src="{{ asset('storage/' . $b->picture) }}" class="rounded-3 border"
                                                    style="width: 140px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.setting.setting_page', ['edit_banner' => $b->id, 'tab' => 'banner']) }}"
                                                        class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                                    <form action="{{ route('admin.setting.banner.destroy', $b->id) }}"
                                                        method="POST" onsubmit="return confirm('Yakin hapus?')">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-outline-danger"><i
                                                                class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada banner</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== GALERI ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'gallery' ? 'show active' : '' }}" id="gallery">
                {{-- FORM GALLERY --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 fw-semibold">{{ isset($gallery) ? 'Edit Gallery' : 'Tambah Gallery' }}</h5>
                            <small class="text-muted">Atur judul dan gambar gallery landing page</small>
                        </div>
                        <span class="badge bg-light text-primary border">
                            Landing Page
                        </span>
                    </div>

                    <div class="card-body pt-4">
                        <form
                            action="{{ isset($gallery) ? route('admin.setting.gallery.update', $gallery->id) : route('admin.setting.gallery.store') }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf
                            @isset($gallery)
                                @method('PUT')
                            @endisset

                            <div class="row g-4">

                                {{-- TITLE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gallery Title</label>
                                    <input type="text" name="title" class="form-control form-control-lg"
                                        value="{{ old('title', $gallery->title ?? '') }}"
                                        placeholder="Contoh: WIKA Integrated Smart E-Procurement">
                                </div>

                                {{-- IMAGE UPLOAD --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Gallery Image</label>
                                    <input type="file" name="picture" class="form-control form-control-lg"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                    <small class="text-muted mt-1 d-block">
                                        <i class="bi bi-info-circle me-1"></i>
                                        JPG / PNG · Maks 2MB
                                    </small>

                                    @error('picture')
                                        <small class="text-danger d-block mt-1">
                                            <i class="bi bi-x-circle me-1"></i>{{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- PREVIEW IMAGE --}}
                                @isset($gallery)
                                    <div class="col-12">
                                        <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
                                            <img src="{{ asset('storage/' . $gallery->picture) }}" class="rounded-3 border"
                                                style="width:180px;height:90px;object-fit:cover">
                                            <div>
                                                <div class="fw-medium mb-1">Gambar Gallery Saat Ini</div>
                                                <small class="text-muted">
                                                    Gambar ini akan diganti jika Anda mengupload gambar baru
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endisset
                            </div>

                            {{-- ACTION BUTTON --}}
                            <div class="mt-4 d-flex justify-content-end gap-2">
                                @isset($gallery)
                                    <a href="{{ route('admin.setting.setting_page', ['tab' => 'gallery']) }}"
                                        class="btn btn-outline-secondary px-4">
                                        Batal
                                    </a>
                                @endisset

                                <button class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>
                                    {{ isset($gallery) ? 'Update Gallery' : 'Simpan Gallery' }}
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

                {{-- LIST GALLERY --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">List Gallery</h5>
                        <span class="text-muted small">
                            Total: {{ count($galleries) }} gallery
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="galleryTable" class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Judul</th>
                                        <th width="180">Gambar</th>
                                        <th width="140" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($galleries as $item => $gallery)
                                        <tr>
                                            <td>{{ $item + 1 }}</td>
                                            <td>
                                                <div class="fw-medium">
                                                    {{ $gallery->title }}
                                                </div>
                                                <small class="text-muted">
                                                    Gallery Landing Page
                                                </small>
                                            </td>
                                            <td>
                                                <img src="{{ asset('storage/' . $gallery->picture) }}"
                                                    class="rounded-3 border"
                                                    style="width: 140px; height: 70px; object-fit: cover;"
                                                    alt="Gallery Image">
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.setting.setting_page', [
                                                        'edit_gallery' => $gallery->id,
                                                        'tab' => 'gallery',
                                                    ]) }}"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form
                                                        action="{{ route('admin.setting.gallery.destroy', $gallery->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin hapus gallery ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <i class="bi bi-image fs-3 d-block mb-2"></i>
                                                Belum ada gallery
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== EVENT ===================== --}}
            <div class="tab-pane fade {{ request('tab') == 'event' ? 'show active' : '' }}" id="event">
                {{-- FORM EVENT --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 fw-semibold">{{ isset($event) ? 'Edit Event' : 'Tambah Event' }}</h5>
                            <small class="text-muted">Atur informasi event landing page</small>
                        </div>
                        <span class="badge bg-light text-primary border">
                            Landing Page
                        </span>
                    </div>

                    <div class="card-body pt-4">
                        <form
                            action="{{ isset($event) ? route('admin.setting.event.update', $event->id) : route('admin.setting.event.store') }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf
                            @isset($event)
                                @method('PUT')
                            @endisset

                            <div class="row g-4">

                                {{-- TITLE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Title</label>
                                    <input type="text" name="title" class="form-control form-control-lg"
                                        value="{{ old('title', $event->title ?? '') }}"
                                        placeholder="Contoh: Seminar Digital Procurement" required>
                                </div>

                                {{-- DATE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Date</label>
                                    <input type="date" name="date" class="form-control form-control-lg"
                                        value="{{ old('date', $event->date ?? '') }}" required>
                                </div>

                                {{-- POSTER --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Event Poster</label>
                                    <input type="file" name="poster" class="form-control form-control-lg"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                                    <small class="text-muted mt-1 d-block">
                                        <i class="bi bi-info-circle me-1"></i>
                                        JPG / PNG · Maks 2MB · Rasio disarankan 16:9
                                    </small>

                                    @error('poster')
                                        <small class="text-danger d-block mt-1">
                                            <i class="bi bi-x-circle me-1"></i>{{ $message }}
                                        </small>
                                    @enderror
                                </div>

                                {{-- POSTER PREVIEW --}}
                                @isset($event)
                                    <div class="col-md-6">
                                        <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
                                            <img src="{{ asset('storage/' . $event->poster) }}" class="rounded-3 border"
                                                style="width:200px;height:110px;object-fit:cover">

                                            <div>
                                                <div class="fw-medium mb-1">
                                                    Poster Event Saat Ini
                                                </div>
                                                <small class="text-muted">
                                                    Poster akan diganti jika Anda mengupload gambar baru
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endisset

                                {{-- DESCRIPTION --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Event Description</label>
                                    <textarea name="description" id="editor" class="form-control" rows="5"
                                        placeholder="Masukkan deskripsi kegiatan di sini...">{{ old('description', $event->description ?? '') }}</textarea>
                                    <div class="form-text">
                                        Tips: Saat ini fitur teks tebal/miring dinonaktifkan.
                                    </div>
                                </div>
                            </div>

                            {{-- ACTION --}}
                            <div class="mt-4 d-flex justify-content-end gap-2">
                                @isset($event)
                                    <a href="{{ route('admin.setting.setting_page', ['tab' => 'event']) }}"
                                        class="btn btn-outline-secondary px-4">
                                        Batal
                                    </a>
                                @endisset

                                <button class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>
                                    {{ isset($event) ? 'Update Event' : 'Simpan Event' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- LIST EVENT --}}
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">List Event</h5>
                        <span class="text-muted small">
                            Total: {{ count($events) }} event
                        </span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="eventTable" class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Event</th>
                                        <th width="140">Tanggal</th>
                                        <th width="180">Poster</th>
                                        <th width="140" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($events as $item => $event)
                                        <tr>
                                            <td>{{ $item + 1 }}</td>

                                            <td>
                                                <div class="fw-medium">{{ $event->title }}</div>
                                                <small class="text-muted">
                                                    {{ Str::limit($event->description, 60) }}
                                                </small>
                                            </td>

                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                                                </span>
                                            </td>

                                            <td>
                                                <img src="{{ asset('storage/' . $event->poster) }}"
                                                    class="rounded-3 border"
                                                    style="width:150px;height:80px;object-fit:cover">
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.setting.setting_page', [
                                                        'edit_event' => $event->id,
                                                        'tab' => 'event',
                                                    ]) }}"
                                                        class="btn btn-outline-primary">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.setting.event.destroy', $event->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin hapus event ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="bi bi-calendar-event fs-3 d-block mb-2"></i>
                                                Belum ada event
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        // Script untuk menjaga tab tetap aktif setelah refresh
        const tabLinks = document.querySelectorAll('button[data-bs-toggle="tab"]');
        tabLinks.forEach(el => {
            el.addEventListener('shown.bs.tab', function(event) {
                // Ambil ID dari target tab (misal: #profile menjadi profile)
                const tabId = event.target.getAttribute('data-bs-target').replace('#', '');

                // Update URL tanpa refresh halaman
                const url = new URL(window.location);
                url.searchParams.set('tab', tabId);
                window.history.pushState({}, '', url);
            });
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewLogo').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewLeader(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewLeaderPhoto').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewHistory(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewHistoryPhoto').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Datatable
        document.addEventListener('DOMContentLoaded', function() {
            $('#bannerTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
            $('#baganTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
            $('#eventTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
        });

        // const map = L.map('map').setView([-6.208763, 106.845599], 14);

        // L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        //     attribution: '&copy; OpenStreetMap contributors'
        // }).addTo(map);

        // let marker;

        // /* typing effect */
        // function typeValue(el, value, speed = 40) {
        //     el.value = '';
        //     let i = 0;
        //     const text = value.toString();

        //     const interval = setInterval(() => {
        //         if (i < text.length) {
        //             el.value += text.charAt(i);
        //             i++;
        //         } else {
        //             clearInterval(interval);
        //         }
        //     }, speed);
        // }

        // map.on('click', function(e) {
        //     const lat = e.latlng.lat.toFixed(7);
        //     const lng = e.latlng.lng.toFixed(7);

        //     if (marker) {
        //         marker.setLatLng(e.latlng);
        //     } else {
        //         marker = L.marker(e.latlng).addTo(map);
        //     }

        //     typeValue(document.getElementById('latitude'), lat);
        //     typeValue(document.getElementById('longitude'), lng);
        // });
    </script>
@endsection
