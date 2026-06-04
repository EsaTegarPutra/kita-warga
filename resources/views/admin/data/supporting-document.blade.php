@extends('admin.main-admin')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Dokumen Pendukung</h4>
            <button class="btn btn-primary btn-add-supporting_document" data-bs-toggle="modal"
                data-bs-target="#documentCardModal">
                + Tambah Dokumen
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
        <div class="modal fade" id="documentCardModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4">
                    <form id="documentCardForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">

                        <div class="modal-header bg-light">
                            <h5 class="modal-title fw-bold" id="documentModalTitle">
                                <i class="bi bi-card-list me-2"></i>Tambah Dokumen Pendukung
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" id="supporting_document_id">

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Judul Dokumen</label>
                                        <input type="text" name="title" id="title" class="form-control"
                                            placeholder="Surat Pengantar RT/RW">
                                    </div>
                                </div>

                                <div class="col-md-12 border-start">
                                    <div class="sticky-top" style="top: 10px;">
                                        <label class="form-label fw-semibold d-block">Lampiran Dokumen Pendukung</label>
                                        <div class="p-3 border rounded-3 bg-light">
                                            <div class="input-group input-group-sm">
                                                <input type="file" name="attachment" id="attachment"
                                                    class="form-control attachment-input">
                                            </div>
                                            <small class="text-muted d-block mt-2 font-italic">Format: PDF (Maks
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
                <table id="documentCardTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Judul Dokumen</th>
                            <th width="15%">Lampiran Dokumen</th>
                            <th width="15%"">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($supporting_documents as $i => $doc)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td>{{ $doc->title }}</td>
                                <td class="text-center">
                                    @if ($doc->attachment)
                                        <a href="{{ asset('storage/' . $doc->attachment) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center gap-2"
                                            style="width:180px;height:90px">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            <span>Lihat PDF</span>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>


                                <td class="text-center align-middle">
                                    <div class="d-flex gap-1 align-items-center justify-content-center">
                                        <button type="button" class="btn btn-outline-warning btn-edit-supporting_document"
                                            data-bs-toggle="modal" data-bs-target="#documentCardModal"
                                            data-id="{{ $doc->id }}" data-title="{{ $doc->title }}"
                                            data-attachment="{{ $doc->attachment ? asset('storage/' . $doc->attachment) : asset('img/no-image.png') }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('admin.document.destroy', $doc->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus Dokumen Pendukung?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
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
        // MODE TAMBAH
        document.querySelector('.btn-add-supporting_document').addEventListener('click', function() {
            const form = document.getElementById('documentCardForm');
            const methodInput = document.getElementById('formMethod');

            form.action = "{{ route('admin.document.store') }}";

            methodInput.removeAttribute('name');
            methodInput.value = '';

            form.reset();

            document.getElementById('documentModalTitle').innerText = 'Tambah Dokumen Pendukung';
            document.getElementById('submitBtn').innerText = 'Simpan';
            // document.getElementById('previewDocument').src = "{{ asset('img/no-image.png') }}";
        });


        // MODE EDIT
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-supporting_document');
            if (!btn) return;

            const methodInput = document.getElementById('formMethod');
            const form = document.getElementById('documentCardForm');

            document.getElementById('title').value = btn.dataset.title || '';
            document.getElementById('previewDocument').src = btn.dataset.attachment;

            form.action = `/admin/dokumen/update/${btn.dataset.id}`;
            methodInput.setAttribute('name', '_method');
            methodInput.value = 'PUT';

            document.getElementById('documentModalTitle').innerText = 'Edit Dokumen Pendukung';
            document.getElementById('submitBtn').innerText = 'Update';
        });

        // Datatable
        document.addEventListener('DOMContentLoaded', function() {
            $('#documentCardTable').DataTable({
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
