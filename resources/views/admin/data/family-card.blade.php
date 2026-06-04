@extends('admin.main-admin')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Keluarga</h4>
            <button class="btn btn-primary btn-add-family" data-bs-toggle="modal" data-bs-target="#familyCardModal">
                + Tambah Kartu Keluarga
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

        {{-- MODAL TAMBAH / EDIT --}}
        <div class="modal fade" id="familyCardModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4">
                    <form id="familyCardForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">

                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold" id="familyModalTitle">
                                <i class="bi bi-card-list me-2"></i>Tambah Kartu Keluarga
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" id="family_id">

                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nomor KK</label>
                                        <input type="number" name="kk_number" id="kk_number" class="form-control"
                                            placeholder="16 digit nomor KK">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama Kepala Keluarga</label>
                                        <input type="text" name="head_of_family" id="head_of_family" class="form-control"
                                            placeholder="Nama lengkap sesuai KTP">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                                        <textarea name="address" id="address" class="form-control" rows="2"
                                            placeholder="Nama jalan, perumahan, atau dusun"></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-semibold">RT</label>
                                            <input type="text" name="rt" id="rt" class="form-control"
                                                placeholder="001">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-semibold">RW</label>
                                            <input type="text" name="rw" id="rw" class="form-control"
                                                placeholder="002">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-semibold">Kelurahan</label>
                                            <input type="text" name="village" id="village" class="form-control">
                                        </div>
                                        <div class="col-6 mb-3">
                                            <label class="form-label fw-semibold">Kecamatan</label>
                                            <input type="text" name="district" id="district" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-8 mb-3">
                                            <label class="form-label fw-semibold">Provinsi</label>
                                            <input type="text" name="province" id="province" class="form-control">
                                        </div>
                                        <div class="col-4 mb-3">
                                            <label class="form-label fw-semibold">Kode Pos</label>
                                            <input type="number" name="postalcode" id="postalcode" class="form-control">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Tanggal Diterbitkan</label>
                                        <input type="date" name="issued_date" id="issued_date" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-5 border-start">
                                    <div class="sticky-top" style="top: 10px;">
                                        <label class="form-label fw-semibold d-block text-center">Foto Kartu
                                            Keluarga</label>
                                        <div class="text-center p-3 border rounded-3 bg-light">
                                            <img src="{{ asset('img/no-image.png') }}" id="previewFamilyCard"
                                                class="img-fluid rounded-3 mb-3 border shadow-sm"
                                                style="max-height: 200px; width: 100%; object-fit: cover;">

                                            <div class="input-group input-group-sm">
                                                <input type="file" name="kk_attachment" id="kk_attachment"
                                                    class="form-control kk_attachment-input" accept="image/*">
                                            </div>
                                            <small class="text-muted d-block mt-2 font-italic">Format: JPG, PNG (Maks
                                                2MB)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                <i class="bi bi-save me-1"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="familyCardTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Lampiran KK</th>
                            <th>Nomor KK</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Alamat</th>
                            <th>Tanggal Diterbitkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($families as $i => $family)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td class="text-center">
                                    @if ($family->kk_attachment)
                                        <img src="{{ asset('storage/' . $family->kk_attachment) }}" width="160"
                                            height="90" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>{{ $family->kk_number }}</td>
                                <td>{{ $family->head_of_family }}</td>
                                <td>{{ $family->address ?? '-' }}</td>
                                <td>{{ $family->issued_date }}</td>

                                <td class="text-center align-middle">
                                    <div class="d-flex gap-1 align-items-center justify-content-center">
                                        <button type="button" class="btn btn-outline-warning btn-edit-family"
                                            data-bs-toggle="modal" data-bs-target="#familyCardModal"
                                            data-id="{{ $family->id }}" data-kk_number="{{ $family->kk_number }}"
                                            data-head_of_family="{{ $family->head_of_family }}"
                                            data-address="{{ $family->address }}" data-rt="{{ $family->rt }}"
                                            data-rw="{{ $family->rw }}" data-village="{{ $family->village }}"
                                            data-district="{{ $family->district }}"
                                            data-province="{{ $family->province }}"
                                            data-postalcode="{{ $family->postalcode }}"
                                            data-issued_date="{{ $family->issued_date }}"
                                            data-kk_attachment="{{ $family->kk_attachment ? asset('storage/' . $family->kk_attachment) : asset('img/no-image.png') }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('admin.family.destroy', $family->id) }}"
                                            method="POST" onsubmit="return confirm('Yakin hapus Keluarga?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger"><i
                                                    class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        /* PREVIEW FOTO */
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('kk_attachment-input')) {
                const reader = new FileReader();
                reader.onload = ev => {
                    document.getElementById('previewFamilyCard').src = ev.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // MODE TAMBAH
        document.querySelector('.btn-add-family').addEventListener('click', function() {
            const form = document.getElementById('familyCardForm');
            const methodInput = document.getElementById('formMethod');

            form.action = "{{ route('admin.family.store') }}";

            methodInput.removeAttribute('name');
            methodInput.value = '';

            form.reset();

            document.getElementById('familyModalTitle').innerText = 'Tambah Kartu Keluarga';
            document.getElementById('submitBtn').innerText = 'Simpan';
            document.getElementById('previewFamilyCard').src = "{{ asset('img/no-image.png') }}";
        });


        // MODE EDIT
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-family');
            if (!btn) return;

            const methodInput = document.getElementById('formMethod');
            const form = document.getElementById('familyCardForm');

            document.getElementById('kk_number').value = btn.dataset.kk_number || '';
            document.getElementById('head_of_family').value = btn.dataset.head_of_family || '';
            document.getElementById('address').value = btn.dataset.address || '';
            document.getElementById('rt').value = btn.dataset.rt || '';
            document.getElementById('rw').value = btn.dataset.rw || '';
            document.getElementById('village').value = btn.dataset.village || '';
            document.getElementById('district').value = btn.dataset.district || '';
            document.getElementById('province').value = btn.dataset.province || '';
            document.getElementById('postalcode').value = btn.dataset.postalcode || '';
            document.getElementById('issued_date').value = btn.dataset.issued_date || '';
            document.getElementById('previewFamilyCard').src = btn.dataset.kk_attachment;

            form.action = `/admin/keluarga/update/${btn.dataset.id}`;
            methodInput.setAttribute('name', '_method');
            methodInput.value = 'PUT';

            document.getElementById('familyModalTitle').innerText = 'Edit Kartu Keluarga';
            document.getElementById('submitBtn').innerText = 'Update';
        });

        // Datatable
        document.addEventListener('DOMContentLoaded', function() {
            $('#familyCardTable').DataTable({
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
                        previous: "<",
                        next: ">"
                    }
                }
            });
        });
    </script>
@endsection
