<aside id="sidebar" class="sidebar">
    <div class="sidebar-header d-flex align-items-center mb-4">
        <div class="logo d-flex align-items-center gap-2">
            <i class="bi bi-shield-check-fill text-primary fs-3"></i>
            <span class="fw-bold fs-5 logo-text" style="color: var(--blue)">ADMIN PANEL</span>
        </div>
        <i class="bi bi-list d-none d-xl-block fs-3 ms-auto toggle-icon" id="toggle-btn" onclick="toggleSidebar()"
            style="cursor: pointer; color: var(--blue)"></i>
    </div>

    <ul class="sidebar-nav list-unstyled p-0 m-0">
        <li class="nav-heading text-muted small fw-bold text-uppercase mb-2 ms-2">Menu Utama</li>

        <li class="nav-item mb-1">
            <a class="nav-link d-flex align-items-center p-3 text-decoration-none rounded" href="{{ route('admin.dashboard_page') }}"
                style="color: var(--blue); font-weight: 600;">
                <i class="bi bi-grid me-3 fs-5"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item mb-1">
            <a class="nav-link collapsed d-flex align-items-center p-3 text-decoration-none rounded"
                data-bs-toggle="collapse" data-bs-target="#menu-manajemen"
                style="color: var(--blue); font-weight: 600; cursor: pointer;">
                <i class="bi bi-menu-button-wide me-3 fs-5"></i>
                <span>Manajemen</span>
                <i class="bi bi-chevron-down ms-auto small"></i>
            </a>

            <ul id="menu-manajemen" class="collapse list-unstyled ps-5 py-2" data-bs-parent=".sidebar-nav">
                <li><a href="{{ route('admin.pengurus.board_page') }}" class="text-decoration-none d-block py-2 text-secondary small">Data Pengurus</a></li>
                <li><a href="{{ route('admin.population.population_page') }}" class="text-decoration-none d-block py-2 text-secondary small">Data Penduduk</a></li>
                <li><a href="{{ route('admin.family.family_page') }}" class="text-decoration-none d-block py-2 text-secondary small">Data Keluarga</a></li>
                <li><a href="{{ route('admin.cash.cash_page') }}" class="text-decoration-none d-block py-2 text-secondary small">Keuangan Kas</a></li>
                <li><a href="{{ route('admin.document.document_page') }}" class="text-decoration-none d-block py-2 text-secondary small">List Dokumen</a></li>
            </ul>
        </li>

        <li class="nav-heading text-muted small fw-bold text-uppercase mt-4 mb-2 ms-2">Pengaturan Aplikasi</li>

        <li class="nav-item mb-1">
            <a class="nav-link d-flex align-items-center p-3 text-decoration-none rounded" href="{{ route('admin.setting.setting_page') }}"
                style="color: var(--blue); font-weight: 600;">
                <i class="bi bi-gear me-3 fs-5"></i>
                <span>Setting</span>
            </a>
        </li>

        <li class="nav-heading text-muted small fw-bold text-uppercase mt-4 mb-2 ms-2">Akun</li>

        <li class="nav-item">
            <form action="{{ url('/admin/logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="nav-link d-flex align-items-center p-3 text-danger border-0 bg-transparent w-100 fw-bold">
                    <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</aside>
