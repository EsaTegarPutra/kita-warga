@extends('admin.main-admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Pengurus</h4>
            <button class="btn btn-primary btn-add-board" data-bs-toggle="modal" data-bs-target="#boardModal">
                + Tambah Pengurus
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
        <div class="modal fade" id="boardModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4">
                    <form id="boardForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="boardModalTitle">Tambah Pengurus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="board_id">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="name" id="name" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Jabatan</label>
                                        <input type="text" name="position" id="position" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">NIK</label>
                                        <input type="text" name="identity_number" id="identity_number"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea name="address" id="address" class="form-control" rows="3"></textarea>
                                    </div>

                                    {{-- FOTO --}}
                                    <div class="mb-3 text-center">
                                        <img src="{{ asset('img/no-image.png') }}" id="previewBoardPhoto"
                                            class="img-fluid rounded-3 mb-2" style="max-height:180px">

                                        <input type="file" name="photo"
                                            class="form-control form-control-sm photo-input" accept="image/*">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="boardTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>NIK</th>
                            <th>Alamat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($boards as $i => $board)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td class="text-center">
                                    @if ($board->photo)
                                        <img src="{{ asset('storage/' . $board->photo) }}" class="rounded-circle"
                                            width="45" height="45" style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>{{ $board->name }}</td>
                                <td>{{ $board->position }}</td>
                                <td>{{ $board->identity_number ?? '-' }}</td>
                                <td>{{ $board->address ?? '-' }}</td>

                                <td class="text-center d-flex gap-1">
                                    <button type="button" class="btn btn-outline-warning btn-edit-board"
                                        data-bs-toggle="modal" data-bs-target="#boardModal"
                                        data-id="{{ $board->id }}" data-name="{{ $board->name }}"
                                        data-position="{{ $board->position }}"
                                        data-identity_number="{{ $board->identity_number }}"
                                        data-address="{{ $board->address }}"
                                        data-photo="{{ $board->photo ? asset('storage/' . $board->photo) : asset('img/no-image.png') }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('admin.pengurus.destroy', $board->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus Pengurus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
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
        /* PREVIEW FOTO */
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('photo-input')) {
                const reader = new FileReader();
                reader.onload = ev => {
                    document.getElementById('previewBoardPhoto').src = ev.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        /* MODE TAMBAH */
        document.querySelector('.btn-add-board').addEventListener('click', function() {
            const form = document.getElementById('boardForm');
            const methodInput = document.getElementById('formMethod');

            form.action = "{{ route('admin.pengurus.store') }}";

            methodInput.removeAttribute('name');
            methodInput.value = '';

            form.reset();

            document.getElementById('boardModalTitle').innerText = 'Tambah Pengurus';
            document.getElementById('submitBtn').innerText = 'Simpan';
            document.getElementById('previewBoardPhoto').src = "{{ asset('img/no-image.png') }}";
        });

        /* MODE EDIT */
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-board');
            if (!btn) return;

            const methodInput = document.getElementById('formMethod');
            const form = document.getElementById('boardForm');

            document.getElementById('name').value = btn.dataset.name;
            document.getElementById('position').value = btn.dataset.position;
            document.getElementById('identity_number').value = btn.dataset.identity_number || '';
            document.getElementById('address').value = btn.dataset.address || '';
            document.getElementById('previewBoardPhoto').src = btn.dataset.photo;

            form.action = `/admin/pengurus/update/${btn.dataset.id}`;
            methodInput.setAttribute('name', '_method');
            methodInput.value = 'PUT';

            document.getElementById('boardModalTitle').innerText = 'Edit Pengurus';
            document.getElementById('submitBtn').innerText = 'Update';
        });


        document.addEventListener('DOMContentLoaded', function() {
            $('#boardTable').DataTable({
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
        });
    </script>
@endsection
