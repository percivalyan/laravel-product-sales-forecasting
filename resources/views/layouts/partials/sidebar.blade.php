<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">

        <div class="sb-sidenav-menu">
            <div class="nav">

                {{-- ================= BRAND ================= --}}
                <div class="sb-sidenav-menu-heading">
                    SMART
                </div>

                {{-- ================= DASHBOARD ================= --}}
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    Dashboard
                </a>

                {{-- ================= ADMIN ONLY ================= --}}
                @if (Auth::check() && Auth::user()->role === 'admin')
                    <div class="sb-sidenav-menu-heading">
                        Administrator
                    </div>

                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        Manajemen User
                    </a>
                @endif

                {{-- ================= ADMIN & GURU ================= --}}
                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'guru']))
                    <div class="sb-sidenav-menu-heading">
                        Master Data
                    </div>

                    {{-- PRODUK --}}
                    <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}"
                        href="{{ route('produk.index') }}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        Produk
                    </a>

                    {{-- PENJUALAN --}}
                    <a class="nav-link {{ request()->routeIs('penjualan.index') || request()->routeIs('penjualan.create') || request()->routeIs('penjualan.edit') ? 'active' : '' }}"
                        href="{{ route('penjualan.index') }}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        Penjualan
                    </a>

                    {{-- DATASET --}}
                    <a class="nav-link {{ request()->routeIs('penjualan.dataset') ? 'active' : '' }}"
                        href="{{ route('penjualan.dataset') }}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        Dataset Penjualan
                    </a>

                    {{-- ================= PREDIKSI ================= --}}
                    <div class="sb-sidenav-menu-heading">
                        Prediksi
                    </div>

                    <a class="nav-link {{ request()->routeIs('penjualan.prediksi*') ? 'active' : '' }}"
                        href="{{ route('penjualan.prediksi') }}">
                        <div class="sb-nav-link-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Prediksi Penjualan
                    </a>
                @endif

            </div>
        </div>

        {{-- ================= FOOTER ================= --}}
        <div class="sb-sidenav-footer">
            <div class="small">Login sebagai:</div>
            {{ Auth::user()->name ?? 'Guest' }}
        </div>
    </nav>
</div>
