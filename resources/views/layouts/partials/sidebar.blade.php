{{-- Sidebar Navigation — UniversalPOS --}}
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <i class="bi bi-shop"></i>
        <span>Universal<span style="color:#818cf8;">POS</span></span>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-heading">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <a href="{{ route('products.index') }}"
           class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Produk
        </a>

        <div class="sidebar-heading">Penjualan</div>

        <a href="{{ route('transactions.create') }}"
           class="sidebar-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
            <i class="bi bi-cart-plus-fill"></i> Transaksi Baru
        </a>

        <a href="{{ route('transactions.index') }}"
           class="sidebar-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>

        <div class="sidebar-heading">Analitik</div>

        <a href="{{ route('reports.index') }}"
           class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Laporan
        </a>

        <div class="sidebar-heading">Akun</div>

        <a href="{{ route('profile.edit') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profil
        </a>

        <a href="{{ route('settings.index') }}"
           class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i> Pengaturan
        </a>
    </nav>

    {{-- Logout Button --}}
    <div style="padding: 0 1rem .75rem;">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius:8px;font-size:.8rem;padding:.5rem;">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>

    <div class="sidebar-footer">
        <i class="bi bi-clock me-1"></i>
        <span id="sidebar-clock"></span>
        <script>
            function _sc(){const e=document.getElementById('sidebar-clock');if(e)e.textContent=new Date().toLocaleString('id-ID',{day:'numeric',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'});}setInterval(_sc,1000);_sc();
        </script>
    </div>
</aside>
