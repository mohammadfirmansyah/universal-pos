{{-- Top Navbar (Clean — no admin dropdown) --}}
<header class="app-navbar">
    <div class="d-flex align-items-center gap-2">
        {{-- Hamburger (Mobile Only) --}}
        <button class="btn btn-light d-lg-none p-1 px-2 d-flex align-items-center justify-content-center" type="button" id="sidebarToggle" style="width:36px;height:36px;">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-1" style="line-height:1.3;">@yield('page-title', 'Dashboard')</h5>
            <small class="text-muted d-none d-md-block" style="font-size:.72rem;">@yield('page-subtitle')</small>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        {{-- Page Actions Slot --}}
        @yield('page-actions')
    </div>
</header>
