@extends('admin.main-admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Manajemen Kas</h4>
                <p class="text-muted small mb-0">Kelola arus kas masuk dan keluar secara real-time</p>
            </div>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm btn-add-cash" data-bs-toggle="modal"
                data-bs-target="#cashModal">
                <i class="bi bi-plus-lg me-2"></i>Tambah Transaksi
            </button>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                    <div class="small opacity-75">Total Saldo</div>
                    <h3 class="fw-bold mb-0">
                        Rp {{ number_format($totalBalance, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="small text-muted">Total Pemasukan</div>
                    <h3 class="fw-bold mb-0 text-success">
                        + Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="small text-muted">Total Pengeluaran</div>
                    <h3 class="fw-bold mb-0 text-danger">
                        - Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </h3>
                </div>
            </div>

        </div>


        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3">{{ session('success') }}</div>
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

        {{-- MODAL TAMBAH / EDIT KAS --}}
        <div class="modal fade" id="cashModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <form id="cashTransactionForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">
                        <input type="hidden" name="cash_id" id="cash_id">

                        <div class="modal-header border-0 pb-0">
                            <h5 class="fw-bold text-dark pt-3 px-2" id="cashModalTitle">Detail Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4">
                            <div class="row g-3">

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Jenis
                                        Transaksi</label>
                                    <select name="type" id="type" class="form-select" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="income">Pemasukan</option>
                                        <option value="expense">Pengeluaran</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Tanggal</label>
                                    <input type="date" name="transaction_date" id="transaction_date"
                                        class="form-control bg-light border-0 py-2" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Nominal (Rp)</label>
                                    <input type="number" name="amount" id="amount"
                                        class="form-control bg-light border-0 py-2" placeholder="0" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Keterangan</label>
                                    <textarea name="description" id="description" class="form-control bg-light border-0" rows="3"></textarea>
                                </div>

                                <div class="col-md-12 border-start">
                                    <div class="sticky-top" style="top: 10px;">
                                        <label class="form-label fw-semibold d-block text-center">Bukti Lampiran</label>
                                        <div class="text-center p-3 border rounded-3 bg-light">
                                            <img src="{{ asset('img/no-image.png') }}" id="previewCashAttachment"
                                                class="img-fluid rounded-3 mb-3 border shadow-sm"
                                                style="max-height: 200px; width: 100%; object-fit: cover;">

                                            <div class="input-group input-group-sm">
                                                <input type="file" name="attachment" id="attachment"
                                                    class="form-control attachment-input" accept="image/*">
                                            </div>
                                            <small class="text-muted d-block mt-2 font-italic">Format: JPG, PNG (Maks
                                                2MB)</small>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer border-0 p-4 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <table id="cashTable" class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 border-0 text-muted small text-uppercase" width="5%">No</th>
                            <th class="py-3 border-0 text-muted small text-uppercase">Tanggal</th>
                            <th class="py-3 border-0 text-muted small text-uppercase">Keterangan</th>
                            <th class="py-3 border-0 text-muted small text-uppercase">Jenis</th>
                            <th class="py-3 border-0 text-muted small text-uppercase text-end">Nominal</th>
                            <th class="px-4 py-3 border-0 text-muted small text-uppercase text-center" width="15%">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cashTransactions as $i => $cash)
                            <tr>
                                <td class="px-4 text-muted">{{ $i + 1 }}</td>
                                <td class="fw-medium text-dark">
                                    {{ \Carbon\Carbon::parse($cash->transaction_date)->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($cash->attachment)
                                            <i class="bi bi-file-earmark-image me-2 text-primary"
                                                title="Ada Lampiran"></i>
                                        @endif
                                        <span>{{ $cash->description }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($cash->type == 'income')
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">Pemasukan</span>
                                    @else
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">Pengeluaran</span>
                                    @endif
                                </td>
                                <td
                                    class="text-end fw-bold {{ $cash->type == 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $cash->type == 'income' ? '+' : '-' }} Rp
                                    {{ number_format($cash->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 text-center">
                                    <div class="btn-group">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-secondary border-0 rounded-circle btn-edit-cash"
                                            data-bs-toggle="modal" data-bs-target="#cashModal" title="Edit"
                                            data-id="{{ $cash->id }}" data-type="{{ $cash->type }}"
                                            data-amount="{{ $cash->amount }}"
                                            data-transaction_date="{{ $cash->transaction_date }}"
                                            data-description="{{ $cash->description }}"
                                            data-attachment="{{ $cash->attachment ? asset('storage/' . $cash->attachment) : asset('img/no-image.png') }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('admin.cash.destroy', $cash->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger border-0 rounded-circle"
                                                onclick="return confirm('Hapus data?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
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
            if (e.target.classList.contains('attachment-input')) {
                const reader = new FileReader();
                reader.onload = ev => {
                    document.getElementById('previewCashAttachment').src = ev.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // MODE TAMBAH
        document.querySelector('.btn-add-cash').addEventListener('click', function() {
            const form = document.getElementById('cashTransactionForm');
            const methodInput = document.getElementById('formMethod');

            form.action = "{{ route('admin.cash.store') }}";

            methodInput.removeAttribute('name');
            methodInput.value = '';

            form.reset();

            document.getElementById('cashModalTitle').innerText = 'Tambah Kas';
            document.getElementById('submitBtn').innerText = 'Simpan';
            document.getElementById('previewCashAttachment').src = "{{ asset('img/no-image.png') }}";
        });


        // MODE EDIT
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-cash');
            if (!btn) return;

            const methodInput = document.getElementById('formMethod');
            const form = document.getElementById('cashTransactionForm');

            document.getElementById('type').value = btn.dataset.type;
            document.getElementById('amount').value = btn.dataset.amount;
            document.getElementById('transaction_date').value = btn.dataset.transaction_date;
            document.getElementById('description').value = btn.dataset.description ?? '';
            document.getElementById('previewCashAttachment').src = btn.dataset.attachment;

            form.action = `/admin/keuangan/update/${btn.dataset.id}`;
            methodInput.setAttribute('name', '_method');
            methodInput.value = 'PUT';

            document.getElementById('cashModalTitle').innerText = 'Edit Kas';
            document.getElementById('submitBtn').innerText = 'Update';
        });

        // Datatable
        document.addEventListener('DOMContentLoaded', function() {
            $('#cashTable').DataTable({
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
