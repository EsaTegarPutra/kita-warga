@extends('admin.main-admin')

@section('content')
    <style>
        /* Mengatur scrollbar hanya pada body modal agar header & footer tetap diam (fixed) */
        .modal-body {
            max-height: calc(100vh - 200px);
            /* Menghitung tinggi layar dikurangi header/footer modal */
            overflow-y: auto;
        }

        .upload-box {
            transition: all 0.2s ease;
            border: 2px dashed #dee2e6 !important;
        }

        .upload-box:hover {
            border-color: #0d6efd !important;
            background-color: #f8f9fa !important;
        }

        /* Custom Scrollbar untuk Modal Body */
        .modal-body::-webkit-scrollbar {
            width: 4px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #ced4da;
            border-radius: 10px;
        }
    </style>
    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Warga</h4>
                <p class="text-muted small">Kelola informasi penduduk dan dokumen pendukung</p>
            </div>
            <button class="btn btn-primary btn-add-population" data-bs-toggle="modal" data-bs-target="#populationModal"
                id="btnAdd">
                Tambah Warga
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MODAL TAMBAH / EDIT PENDUDUK --}}
        <div class="modal fade" id="populationModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content rounded-4 shadow border-0">
                    <form id="populationForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">
                        <input type="hidden" id="population_id" name="id">

                        <div class="modal-header border-bottom-0 bg-primary text-white p-4">
                            <h5 class="modal-title fw-bold" id="populationModalTitle">
                                <i class="bi bi-person-plus-fill me-2"></i>Tambah Data Penduduk
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="row g-4">
                                {{-- KOLOM KIRI: DATA PERSONAL --}}
                                <div class="col-lg-8">
                                    <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Informasi Identitas</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Nomor KK <span
                                                    class="text-danger">*</span></label>
                                            <select name="kk_number" id="kk_number" class="form-select bg-light">
                                                <option value="">-- Pilih Nomor KK --</option>
                                                @foreach ($kkNumbers as $kk)
                                                    <option value="{{ $kk }}">{{ $kk }}</option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted" style="font-size: 11px">Pilih dari data KK yang sudah
                                                terdaftar</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">NIK <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="nik" id="nik"
                                                class="form-control bg-light" placeholder="Masukkan 16 digit NIK">
                                            <small class="text-muted" style="font-size: 11px">Jika belum memiliki NIK, Tidak
                                                perlu diisi</small>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold">Nama Lengkap <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="Nama sesuai KTP">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Tempat Lahir</label>
                                            <input type="text" name="birth_place" id="birth_place" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                                            <input type="date" name="birth_date" id="birth_date" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                                            <select name="gender" id="gender" class="form-select">
                                                <option value="">Pilih...</option>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Agama</label>
                                            <select name="religion" id="religion" class="form-select">
                                                <option value="islam">Islam</option>
                                                <option value="kristen">Kristen</option>
                                                <option value="katolik">Katolik</option>
                                                <option value="hindu">Hindu</option>
                                                <option value="budha">Budha</option>
                                                <option value="konghucu">Konghucu</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">Gol. Darah</label>
                                            <select name="blood_type" id="blood_type" class="form-select">
                                                <option value="">-</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="AB">AB</option>
                                                <option value="O">O</option>
                                            </select>
                                        </div>
                                    </div>

                                    <h6 class="fw-bold mt-4 mb-3 text-primary border-bottom pb-2">Pendidikan & Pekerjaan
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Pendidikan Terakhir</label>
                                            <select name="education_level" id="education_level" class="form-select">
                                                <option value="tidak_sekolah">Tidak/Belum Sekolah</option>
                                                <option value="sd">SD/Sederajat</option>
                                                <option value="smp">SMP/Sederajat</option>
                                                <option value="sma">SMA/Sederajat</option>
                                                <option value="d3">D3</option>
                                                <option value="s1">S1/D4</option>
                                                <option value="s2">S2</option>
                                                <option value="s3">S3</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Pekerjaan</label>
                                            <input type="text" name="occupation" id="occupation" class="form-control"
                                                placeholder="Contoh: Karyawan Swasta">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Status Pekerjaan</label>
                                            <select class="form-select" name="is_employed" id="is_employed">
                                                <option value="">-- Pilih Status --</option>
                                                <option value="bekerja">Bekerja</option>
                                                <option value="belum_bekerja">Belum Bekerja</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Status Perkawinan</label>
                                            <select name="marital_status" id="marital_status" class="form-select">
                                                <option value="belum_menikah">Belum Kawin</option>
                                                <option value="kawin">Kawin</option>
                                                <option value="cerai_hidup">Cerai Hidup</option>
                                                <option value="cerai_mati">Cerai Mati</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- KOLOM KANAN: ALAMAT & DOKUMEN --}}
                                <div class="col-lg-4 border-start">
                                    <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">Domisili & Keluarga</h6>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Hubungan Keluarga</label>
                                        <select name="family_role" id="family_role" class="form-select border-primary">
                                            <option value="kepala_keluarga">Kepala Keluarga</option>
                                            <option value="istri">Istri</option>
                                            <option value="anak">Anak</option>
                                            <option value="orang_tua">Orang Tua</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                                        <textarea name="address" id="address" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">RT</label>
                                            <input type="text" name="rt" id="rt"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">RW</label>
                                            <input type="text" name="rw" id="rw"
                                                class="form-control form-control-sm">
                                        </div>
                                    </div>

                                    {{-- FIELD BARU --}}
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">Desa/Kelurahan <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="village" id="village"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">Kecamatan <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="district" id="district"
                                                class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">Provinsi <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="province" id="province"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-semibold text-muted small">Kode Pos <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="postalcode" id="postalcode"
                                                class="form-control form-control-sm">
                                        </div>
                                    </div>

                                    <div class="p-3 bg-light rounded-3 border mb-3">
                                        <label class="form-label fw-bold d-block text-center mb-3">Upload KTP</label>
                                        <div class="text-center">
                                            <img src="{{ asset('img/no-image.png') }}" id="previewKtp"
                                                class="img-fluid rounded-3 mb-2 border shadow-sm"
                                                style="max-height: 120px; width: 100%; object-fit: cover;">
                                            <input type="file" name="ktp_attachment" id="ktp_attachment"
                                                class="form-control form-control-sm" accept="image/*">
                                            <small class="text-muted mt-1 d-block" style="font-size: 10px;">JPG/PNG, Max
                                                2MB</small>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kewarganegaraan</label>
                                        <input type="text" name="nationality" id="nationality" class="form-control"
                                            value="WNI">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light p-3">
                            <button type="button" class="btn btn-outline-secondary px-4"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" id="submitBtn">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Simpan Data Penduduk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="populationTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="8%">Nomor KK</th>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>JK</th>
                            <th>TTL</th>
                            <th>Gol. Darah</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($populations as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                {{-- FOTO KTP --}}
                                {{-- <td class="text-center">
                                    @if ($p->ktp_attachment)
                                        <img src="{{ asset('storage/' . $p->ktp_attachment) }}" class="rounded"
                                            width="45" height="45" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td> --}}

                                <td>{{ $p->kk_number }}</td>
                                <td>{{ $p->name }}</td>
                                <td>{{ $p->nik }}</td>
                                <td>{{ $p->gender == 'L' ? 'L' : 'P' }}</td>
                                <td>
                                    {{ $p->birth_place }},
                                    {{ \Carbon\Carbon::parse($p->birth_date)->format('d-m-Y') }}
                                </td>
                                <td>{{ $p->blood_type ?? '-' }}</td>

                                {{-- AKSI --}}
                                <td class="text-center d-flex gap-1 justify-content-center">

                                    {{-- EDIT --}}
                                    <button type="button" class="btn btn-outline-warning btn-edit-population"
                                        data-bs-toggle="modal" data-bs-target="#populationModal"
                                        data-id="{{ $p->id }}" data-name="{{ $p->name }}"
                                        data-nik="{{ $p->nik }}" data-birth_place="{{ $p->birth_place }}"
                                        data-birth_date="{{ $p->birth_date }}" data-gender="{{ $p->gender }}"
                                        data-blood="{{ $p->blood_type }}" data-kk_type="{{ $p->kk_type }}"
                                        data-kk_number="{{ $p->kk_number }}"
                                        data-family_role="{{ $p->family_role }}"
                                        data-ktp="{{ $p->ktp_attachment ? asset('storage/' . $p->ktp_attachment) : asset('img/no-image.png') }}"
                                        data-religion="{{ $p->religion }}" data-nationality="{{ $p->nationality }}"
                                        data-address="{{ $p->address }}" data-rt="{{ $p->rt }}"
                                        data-rw="{{ $p->rw }}" data-village="{{ $p->village }}"
                                        data-district="{{ $p->district }}" data-province="{{ $p->province }}"
                                        data-marital_status="{{ $p->marital_status }}"
                                        data-is_employed="{{ $p->is_employed }}"
                                        data-postalcode="{{ $p->postalcode }}"
                                        data-occupation="{{ $p->occupation }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.population.destroy', $p->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data warga ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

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
            $('#ktp_attachment').change(function() {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        $('#previewKtp').attr('src', event.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            $('#populationTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                responsive: true,
                scrollY: '50vh',
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                }
            });

            const form = document.getElementById('populationForm');
            const modalTitle = document.getElementById('populationModalTitle');
            const submitBtn = document.getElementById('submitBtn');
            const methodInput = document.getElementById('formMethod');

            // --- 1. LOGIKA TOMBOL TAMBAH ---
            document.querySelector('.btn-add-population').addEventListener('click', function() {
                form.reset(); // Kosongkan semua input
                form.action = "{{ route('admin.population.store') }}";
                methodInput.value = 'POST';

                modalTitle.innerHTML = '<i class="bi bi-person-plus-fill me-2"></i>Tambah Data Penduduk';
                submitBtn.innerText = 'Simpan Data Warga';

                // Reset Preview Gambar
                document.getElementById('previewKtp').src = "{{ asset('img/no-image.png') }}";
            });

            // --- 2. LOGIKA TOMBOL EDIT ---
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-edit-population');
                if (!btn) return;

                // Isi data ke dalam input modal berdasarkan data-attributes di button
                document.getElementById('population_id').value = btn.dataset.id;
                document.getElementById('kk_number').value = btn.dataset.kk_number;
                document.getElementById('nik').value = btn.dataset.nik;
                document.getElementById('name').value = btn.dataset.name;
                document.getElementById('birth_place').value = btn.dataset.birth_place;
                document.getElementById('birth_date').value = btn.dataset.birth_date;
                document.getElementById('gender').value = btn.dataset.gender;
                document.getElementById('blood_type').value = btn.dataset.blood;
                document.getElementById('family_role').value = btn.dataset.family_role;
                document.getElementById('religion').value = btn.dataset.religion;
                document.getElementById('occupation').value = btn.dataset.occupation;
                document.getElementById('is_employed').value = btn.dataset.is_employed;
                document.getElementById('marital_status').value = btn.dataset.marital_status;
                document.getElementById('nationality').value = btn.dataset.nationality;
                document.getElementById('address').value = btn.dataset.address;
                document.getElementById('rt').value = btn.dataset.rt;
                document.getElementById('rw').value = btn.dataset.rw;
                document.getElementById('village').value = btn.dataset.village;
                document.getElementById('district').value = btn.dataset.district;
                document.getElementById('province').value = btn.dataset.province;
                document.getElementById('postalcode').value = btn.dataset.postalcode;
                document.getElementById('previewKtp').src = btn.dataset.ktp;

                // Ubah action form ke route update (sesuaikan URL-nya)
                form.action = `/admin/penduduk/update/${btn.dataset.id}`;
                methodInput.value = 'PUT'; // Laravel butuh ini untuk update

                modalTitle.innerHTML = '<i class="bi bi-pencil-square me-2"></i>Edit Data Penduduk';
                submitBtn.innerText = 'Update Data';
            });

            // --- 3. PROSES SIMPAN VIA AJAX ---
            // form.addEventListener('submit', function(e) {
            //     e.preventDefault(); // Mencegah halaman reload

            //     // Ambil URL action dari form
            //     const url = form.action;
            //     // Gunakan FormData karena ada upload file (KTP)
            //     const formData = new FormData(form);

            //     // Beri feedback ke user (loading)
            //     submitBtn.disabled = true;
            //     submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

            //     fetch(url, {
            //             method: 'POST', // Tetap POST, Laravel baca method PUT dari field _method
            //             body: formData,
            //             headers: {
            //                 'X-Requested-With': 'XMLHttpRequest',
            //                 'X-CSRF-TOKEN': document.querySelector('input[name="_csrf"]').value
            //             }
            //         })
            //         .then(response => response.json())
            //         .then(data => {
            //             if (data.success) {
            //                 alert('Berhasil!');
            //                 location.reload(); // Segarkan halaman untuk melihat perubahan
            //             } else {
            //                 alert('Gagal: ' + (data.message || 'Periksa kembali inputan Anda'));
            //                 submitBtn.disabled = false;
            //                 submitBtn.innerText = 'Simpan Data';
            //             }
            //         })
            //         .catch(error => {
            //             console.error('Error:', error);
            //             alert('Terjadi kesalahan server.');
            //             submitBtn.disabled = false;
            //             submitBtn.innerText = 'Simpan Data';
            //         });
            // });
        });

        // MODE TAMBAH
        // document.querySelector('.btn-add-population').addEventListener('click', function() {
        //     const form = document.getElementById('populationForm');
        //     const methodInput = document.getElementById('formMethod');

        //     form.action = "{{ route('admin.population.store') }}";

        //     methodInput.removeAttribute('name');
        //     methodInput.value = '';

        //     form.reset();

        //     document.getElementById('modalTitle').innerText = 'Tambah Data Penduduk';
        //     document.getElementById('submitBtn').innerText = 'Simpan Data Warga';

        //     document.getElementById('ktp_preview').src = "{{ asset('img/no-image.png') }}";
        //     document.getElementById('kk_preview').src = "{{ asset('img/no-image.png') }}";
        // });


        // MODE EDIT
        // document.addEventListener('click', function(e) {
        //     const btn = e.target.closest('.btn-edit-population');
        //     if (!btn) return;

        //     const methodInput = document.getElementById('formMethod');
        //     const form = document.getElementById('populationForm');

        //     document.getElementById('kk_number').value = btn.dataset.kk_number || '';
        //     document.getElementById('head_of_family').value = btn.dataset.head_of_family || '';
        //     document.getElementById('address').value = btn.dataset.address || '';
        //     document.getElementById('rt').value = btn.dataset.rt || '';
        //     document.getElementById('rw').value = btn.dataset.rw || '';
        //     document.getElementById('village').value = btn.dataset.village || '';
        //     document.getElementById('district').value = btn.dataset.district || '';
        //     document.getElementById('province').value = btn.dataset.province || '';
        //     document.getElementById('postalcode').value = btn.dataset.postalcode || '';
        //     document.getElementById('issued_date').value = btn.dataset.issued_date || '';
        //     document.getElementById('previewFamilyCard').src = btn.dataset.kk_attachment;

        //     form.action = `/admin/family/update/${btn.dataset.id}`;
        //     methodInput.setAttribute('name', '_method');
        //     methodInput.value = 'PUT';

        //     document.getElementById('familyModalTitle').innerText = 'Edit Kartu Keluarga';
        //     document.getElementById('submitBtn').innerText = 'Update';
        // });
    </script>
@endsection
