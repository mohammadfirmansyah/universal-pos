<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Universal POS')</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- TomSelect --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        /* ============================================
           DESIGN SYSTEM — UniversalPOS
           ============================================ */
        :root {
            --sidebar-w: 260px;
            --navbar-h: 64px;
            --c-sidebar: #0f172a;   /* Dark Navy / Slate-900 */
            --c-sidebar-hover: rgba(255,255,255,.08);
            --c-sidebar-active: rgba(99,102,241,.35);
            --c-accent: #6366f1;    /* Indigo-500 */
            --c-body: #f3f4f6;      /* Gray-100 */
            --radius: .75rem;
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: var(--c-body); }

        /* Hide native number input spinners */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] { -moz-appearance: textfield; }

        /* ---------- EQUAL-HEIGHT CARDS ---------- */
        .row > [class*="col-"] { display: flex; flex-direction: column; }
        .row > [class*="col-"] > .card { width: 100%; flex: 1; }

        /* ---------- TEXT WRAPPING ---------- */
        .text-break-cell { word-break: break-word; overflow-wrap: anywhere; max-width: 220px; }

        /* ---------- BI-DIRECTIONAL SCROLL SHADOWS ---------- */
        /* ---------- SCROLL SHADOWS (WRAPPER - SMOOTH) ---------- */
        .table-scroll-container {
            position: relative;
            z-index: 0;
        }
        /* Left Shadow (Default Hidden) */
        .table-scroll-container::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 20px;
            background: linear-gradient(to right, rgba(0,0,0,0.1), transparent);
            pointer-events: none; z-index: 10;
            opacity: 0; transition: opacity 0.3s ease-in-out;
        }
        .table-scroll-container.is-scrolling-left::before { opacity: 1; }

        /* Right Shadow (Default Hidden) */
        .table-scroll-container::after {
            content: ''; position: absolute; right: 0; top: 0; bottom: 0; width: 20px;
            background: linear-gradient(to left, rgba(0,0,0,0.1), transparent);
            pointer-events: none; z-index: 10;
            opacity: 0; transition: opacity 0.3s ease-in-out;
        }
        .table-scroll-container.is-scrolling-right::after { opacity: 1; }
        .table-responsive {
            overflow-x: auto;
            overflow-y: visible;
        }
        /* Rows background default white */
        .table-responsive > .table tbody tr { background-color: #fff; }

        /* ---------- DROPDOWN IN TABLE ---------- */
        .table td .dropstart { position: static; }
        .table td .dropstart .dropdown-menu { z-index: 1050; }

        /* ---------- SIDEBAR ---------- */
        .app-sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--c-sidebar);
            color: #cbd5e1;
            display: flex; flex-direction: column;
            z-index: 1045;
            transition: transform .3s ease;
        }
        .sidebar-brand {
            height: var(--navbar-h);
            display: flex; align-items: center;
            padding: 0 1.25rem; gap: .75rem;
            font-weight: 800; font-size: 1.15rem; color: #fff;
            letter-spacing: -.025em;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-brand i { font-size: 1.5rem; color: var(--c-accent); }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 1rem 0; }
        .sidebar-heading {
            padding: .5rem 1.25rem; margin-top: .75rem;
            font-size: .65rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: #64748b;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .7rem 1.25rem;
            color: #94a3b8; text-decoration: none;
            font-size: .875rem; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .15s ease;
        }
        .sidebar-link:hover {
            color: #e2e8f0;
            background: var(--c-sidebar-hover);
        }
        .sidebar-link.active {
            color: #fff;
            background: var(--c-sidebar-active);
            border-left-color: var(--c-accent);
        }
        .sidebar-link i { font-size: 1.15rem; width: 22px; text-align: center; }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.06);
            font-size: .75rem; color: #475569;
        }

        /* ---------- MAIN AREA ---------- */
        .app-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
            transition: margin .3s ease;
        }

        /* ---------- TOP NAVBAR ---------- */
        .app-navbar {
            height: var(--navbar-h);
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky; top: 0; z-index: 1030;
        }

        /* ---------- CONTENT ---------- */
        .app-content { padding: 1.5rem; flex: 1; }

        /* ---------- CARDS ---------- */
        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 1px 3px rgba(0,0,0,.05), 0 1px 2px rgba(0,0,0,.03);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 600; font-size: .9rem;
            padding: 1rem 1.25rem;
        }

        /* ---------- TABLES ---------- */
        .table thead th {
            background: #f8fafc;
            font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .05em;
            color: #64748b; border-bottom: 1px solid #e2e8f0;
            padding: .85rem 1rem;
            vertical-align: bottom;
            white-space: nowrap;
        }
        .table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            font-size: .875rem;
            color: #334155;
        }
        .table tbody tr { transition: background .1s; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ---------- STAT CARD ---------- */
        .stat-card {
            display: flex; align-items: center; gap: 1rem;
            padding: 1.25rem;
            flex: 1;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .stat-value { font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
        .stat-label { font-size: .78rem; color: #64748b; font-weight: 500; }

        /* ---------- BADGE STOCK ---------- */
        .badge-low  { background: #fee2e2; color: #dc2626; }
        .badge-warn { background: #fef3c7; color: #d97706; }
        .badge-ok   { background: #dcfce7; color: #16a34a; }

        /* ---------- BTN UTIL ---------- */
        .btn { border-radius: 8px; font-weight: 500; font-size: .875rem; }
        .btn-primary { background: var(--c-accent); border-color: var(--c-accent); }
        .btn-primary:hover { background: #4f46e5; border-color: #4f46e5; }

        /* ---------- TOMSELECT FIX ---------- */
        .ts-wrapper .ts-control {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: .5rem .75rem;
            min-height: 42px;
            box-shadow: none;
        }
        .ts-wrapper.focus .ts-control {
            border-color: var(--c-accent);
            box-shadow: 0 0 0 .2rem rgba(99,102,241,.25);
        }
        .ts-wrapper .ts-control input::placeholder { color: #94a3b8; }
        /* Prevent placeholder overlap when item selected */
        .ts-wrapper.has-items .ts-control > input { width: 0; min-width: 0; }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 991.98px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-sidebar.show { transform: translateX(0); }
            .app-main { margin-left: 0; }
        }

        /* ---------- SIDEBAR OVERLAY ---------- */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 1040;
        }
        .sidebar-overlay.show { display: block; }

        /* ---------- PRINT ---------- */
        @media print {
            body * { visibility: hidden; }
            #receipt-area, #receipt-area * { visibility: visible; }
            .app-sidebar, .app-navbar, .no-print { display: none !important; }
            .app-main { margin: 0 !important; }
            .app-content { padding: 0 !important; }
            #receipt-area {
                position: absolute; left: 0; top: 0;
                width: 100%; max-width: none !important;
                box-shadow: none !important;
            }
            @page { margin: 2mm; }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Sidebar Overlay (Mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    {{-- Main Wrapper --}}
    <div class="app-main">
        {{-- Navbar --}}
        @include('layouts.partials.navbar')

        {{-- Content --}}
        <main class="app-content">
            @yield('content')
        </main>
    </div>

    {{-- === JS Libraries === --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        // ── Sidebar Toggle (Mobile) ───────────────────────
        const sidebar  = document.getElementById('appSidebar');
        const overlay  = document.getElementById('sidebarOverlay');
        const toggler  = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }
        if (toggler) toggler.addEventListener('click', toggleSidebar);
        if (overlay) overlay.addEventListener('click', toggleSidebar);

        // ── Scroll Shadows Logic (Wrapper) ────────────────
        function initScrollShadows() {
            document.querySelectorAll('.table-responsive').forEach(el => {
                // 1. Auto-Wrap if needed
                let wrapper = el.parentElement;
                if (!wrapper.classList.contains('table-scroll-container')) {
                    wrapper = document.createElement('div');
                    wrapper.className = 'table-scroll-container';
                    el.parentNode.insertBefore(wrapper, el);
                    wrapper.appendChild(el);
                    
                    // Attach listener once
                    el.addEventListener('scroll', () => requestAnimationFrame(() => checkShadows(el, wrapper)));
                }
                // 2. Initial Check
                checkShadows(el, wrapper);
            });
        }

        function checkShadows(el, wrapper) {
            const isScrollable = el.scrollWidth > el.clientWidth;
            if (!isScrollable) {
                wrapper.classList.remove('is-scrolling-left', 'is-scrolling-right');
                return;
            }

            // Left: Tolerance > 5px -> fade in
            if (el.scrollLeft > 5) wrapper.classList.add('is-scrolling-left');
            else wrapper.classList.remove('is-scrolling-left');

            // Right: Calc remaining scroll with tolerance
            const maxScroll = el.scrollWidth - el.clientWidth;
            // If current scroll < max - 5px -> show right shadow
            if (Math.ceil(el.scrollLeft) < maxScroll - 5) {
                wrapper.classList.add('is-scrolling-right');
            } else {
                wrapper.classList.remove('is-scrolling-right');
            }
        }

        // Init
        document.addEventListener('DOMContentLoaded', initScrollShadows);
        window.addEventListener('resize', initScrollShadows);
        window.initScrollShadows = initScrollShadows; // Global expose for AJAX support

        // ── Long Press Utility ────────────────────────────
        // ── Long Press Utility ────────────────────────────
        window.setupLongPress = function(target, action) {
            const btn = (typeof target === 'string') ? document.getElementById(target) : target;
            if (!btn) return;

            let pressTimer, intervalTimer;

            const start = () => {
                action(); // Trigger once immediately
                pressTimer = setTimeout(() => {
                    intervalTimer = setInterval(action, 100); // Rapid fire
                }, 400); // Wait before rapid fire
            };

            const stop = () => {
                clearTimeout(pressTimer);
                clearInterval(intervalTimer);
            };

            btn.addEventListener('mousedown', start);
            btn.addEventListener('touchstart', (e) => { e.preventDefault(); start(); }); // Mobile support
            
            btn.addEventListener('mouseup', stop);
            btn.addEventListener('mouseleave', stop);
            btn.addEventListener('touchend', stop);
        };

        // ── Universal Stepper (Class-Based) ────────────────
        function initUniversalSteppers() {
            // Helper to find sibling input
            const findInput = (btn) => btn.parentElement.querySelector('.input-number');

            // Decrease Buttons
            document.querySelectorAll('.btn-step-decrease').forEach(btn => {
                if (btn.dataset.stepperBound) return;
                btn.dataset.stepperBound = "true";

                window.setupLongPress(btn, () => {
                    const input = findInput(btn);
                    if (!input) return;
                    
                    let val = parseInt(input.value || 0);
                    let min = parseInt(input.getAttribute('min') || 0);
                    if (val > min) {
                        input.value = val - 1;
                        input.dispatchEvent(new Event('change'));
                        input.dispatchEvent(new Event('input'));
                    }
                });
            });

            // Increase Buttons
            document.querySelectorAll('.btn-step-increase').forEach(btn => {
                if (btn.dataset.stepperBound) return;
                btn.dataset.stepperBound = "true";

                window.setupLongPress(btn, () => {
                    const input = findInput(btn);
                    if (!input) return;

                    let val = parseInt(input.value || 0);
                    input.value = val + 1;
                    input.dispatchEvent(new Event('change'));
                    input.dispatchEvent(new Event('input'));
                });
            });
        }
        
        // Update setupLongPress to handle Element object
        const originalSetup = window.setupLongPress;
        window.setupLongPress = function(target, action) {
            const btn = (typeof target === 'string') ? document.getElementById(target) : target;
            if (!btn) return;

            let pressTimer, intervalTimer;
            const start = () => {
                action();
                pressTimer = setTimeout(() => {
                    intervalTimer = setInterval(action, 100);
                }, 400);
            };
            const stop = () => {
                clearTimeout(pressTimer);
                clearInterval(intervalTimer);
            };

            btn.addEventListener('mousedown', start);
            btn.addEventListener('touchstart', (e) => { e.preventDefault(); start(); });
            btn.addEventListener('mouseup', stop);
            btn.addEventListener('mouseleave', stop);
            btn.addEventListener('touchend', stop);
        }

        // Init
        document.addEventListener('DOMContentLoaded', initUniversalSteppers);
        // Expose for dynamic content
        window.initUniversalSteppers = initUniversalSteppers;

        // ── SweetAlert Flash Messages ─────────────────────
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                timer: 2500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                timer: 3000,
                showConfirmButton: true,
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>
