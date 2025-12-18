<!DOCTYPE html>
<html lang="ca">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <title>@yield('títol', config('app.name', 'Laravel'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Estils personalitzats -->
        <style>
            /* Theme variables (Professional - azul clásico) */
            :root {
                --bg-page: #F6F7F9; /* page background */
                --card-bg: #FFFFFF; /* container / card background */
                --text-color: #0F1724; /* primary text color (dark gray / near-black) */
                --btn-bg-primary: #2563EB; /* primary blue */
                --btn-text-primary: #FFFFFF; /* white text for primary buttons */
                --btn-bg-default: #FFFFFF; /* default button background (white) */
                --btn-text-default: #0F1724; /* default button text (dark) */
                --select-bg: #F2F4F7; /* select / input background */
                --muted-border: rgba(15,23,36,0.06);
                --muted-shadow: rgba(15,23,36,0.04);

                /* Accent & gradient palette */
                --grad-primary-1: #a78bfa;
                --grad-primary-2: #60a5fa;
                --grad-primary-08: rgba(167,139,250,0.08);
                --grad-primary-10: rgba(167,139,250,0.1);
                --grad-primary-12: rgba(167,139,250,0.12);
                --grad-primary-16: rgba(167,139,250,0.16);
                --grad-primary-20: rgba(167,139,250,0.2);

                --grad-alt-1: #8b5cf6;
                --grad-alt-2: #3b82f6;
                --accent-yellow: #ffc107;
                --warning-orange: #fb923c;
                --danger: #ef4444;
                --danger-20: rgba(239, 68, 68, 0.2);
                --success: #22c55e;

                /* Menu and icon colors */
                --menu-bg-dark: rgba(15,15,20,0.95); /* dark dropdowns */
                --menu-text-on-dark: #FFFFFF; /* text on dark dropdowns */
                --icon-color: #0F1724; /* default icon / three-dots color (dark/gray) */
            }

            /* Page background and base text color */
            body {
                background: var(--bg-page) !important;
                min-height: 100vh;
                margin: 0;
                color: var(--text-color);
            }

            .bg-gray-100 {
                background: transparent !important;
            }

            /* Header fixat a la part superior (card-like white background) */
            nav {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 9999 !important;
                width: 100% !important;
                background: var(--card-bg) !important;
                border-bottom: 1px solid var(--muted-border);
                color: var(--text-color) !important;
            }

            .min-h-screen {
                padding-top: 60px;
            }

            /* Millores responsive globals */
            @media (max-width: 640px) {
                body { font-size: 14px; }

                .container { padding-left: 16px; padding-right: 16px; }

                /* Assegurar que els botons són fàcils de tocar */
                button, .btn, a.btn { min-height: 44px; min-width: 44px; }

                /* Espaiat més compacte en mòbil */
                .py-4 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            }

            /* Millores per tablets */
            @media (max-width: 768px) { .d-flex { flex-wrap: wrap; } }

            /* Global page title to ensure consistent sizes across pages */
            .page-title {
                font-size: 42px;
                font-weight: 700;
                margin: 0 0 18px 0;
                color: var(--text-color);
                display: block;
            }
            @media (max-width: 768px) { .page-title { font-size: 28px; } }

            /* UNIFIED BUTTON PADDING + color system */
            .btn,
            .btn-top,
            .btn-main,
            .btn-top-main,
            .btn-top-secondary,
            .btn-primary,
            .btn-danger,
            .btn-secondary,
            .btn-outline-primary,
            .btn-outline-secondary,
            .btn-outline-warning,
            .fab-add,
            .btn-ghost {
                padding: 12px 20px !important;
                box-sizing: border-box;
                min-height: 44px;
                background: var(--btn-bg-default);
                color: var(--btn-text-default);
                border: 1px solid var(--muted-border);
            }

            /* Primary (blue) buttons: blue bg, white text */
            .btn-primary, .btn-main, .btn-top-main { background: var(--btn-bg-primary); color: var(--btn-text-primary); border: none; }

            /* Ghost/outline defaults */
            .btn-ghost { background: transparent; border: 1px solid var(--muted-border); color: var(--text-color); }

            /* Small button variant stays compact */
            .btn-sm { padding: 6px 10px !important; min-height: 32px !important; }

            /* Ensure FAB uses same vertical rhythm but keeps rounded shape */
            .fab-add { padding-left: 16px !important; padding-right: 16px !important; background: var(--btn-bg-primary); color: var(--btn-text-primary); border: none; border-radius: 8px; }

            /* Make sure forms and small inline buttons respect the same sizing rules */
            button, input[type="submit"], a.btn { box-sizing: border-box; }

            /* Responsive tweak: slightly smaller buttons on narrow screens */
            @media (max-width: 480px) { .btn, .btn-top, .btn-main, .fab-add { padding: 10px 16px !important; min-height: 44px; } .btn-sm { padding: 6px 8px !important; } }

            /* Icon styling */
            .icon-basket { display: inline-flex; align-items: center; color: var(--btn-bg-primary); }
            .icon-basket svg { width: 28px; height: 28px; vertical-align: middle; margin-right: 10px; }
            @media (max-width: 640px) { .icon-basket svg { width: 22px; height: 22px; margin-right: 8px; } }

            /* Inputs and selects: selects should be beige while card backgrounds stay white */
            input, .form-control, textarea, select, .form-select { background: var(--select-bg); color: var(--text-color); border: 1px solid rgba(2,2,2,0.08); }
            .form-select option, select option { background-color: var(--select-bg); color: var(--text-color); }

            /* Card containers in white */
            .card, .form-card { background: var(--card-bg); color: var(--text-color); border: 1px solid var(--muted-border); box-shadow: 0 6px 18px var(--muted-shadow); }

            /* Dropdown / menu buttons (desktop & mobile) */
            .menu-btn-categoria, .header-menu-btn, .menu-btn {
                background: transparent;
                border: none;
                color: var(--icon-color);
                font-size: 20px;
                cursor: pointer;
                padding: 4px 8px;
                transition: all 0.18s ease;
            }
            .menu-btn-categoria:hover, .header-menu-btn:hover, .menu-btn:hover {
                background: rgba(0,0,0,0.03);
                color: var(--icon-color);
            }

            /* Dropdown container styles */
            .header-menu-list, .dropdown-menu, .categoria-menu, .menu-desplegable {
                background: var(--menu-bg-dark);
                color: var(--menu-text-on-dark);
                border: 1px solid rgba(255,255,255,0.06);
                border-radius: 8px;
                padding: 6px 0;
                box-shadow: 0 8px 20px rgba(0,0,0,0.35);
            }
            .header-menu-list a, .dropdown-menu a, .categoria-menu a, .categoria-menu button {
                color: var(--menu-text-on-dark);
                display: block;
                padding: 10px 14px;
                text-decoration: none;
            }
            .header-menu-list a:hover, .dropdown-menu a:hover, .categoria-menu a:hover, .categoria-menu button:hover {
                background: rgba(255,255,255,0.03);
            }

            /* Responsive nav links in mobile menu */
            .responsive-link { color: var(--menu-text-on-dark); }
            .responsive-link:hover { background: rgba(255,255,255,0.03); }

            /* Dropdown link helper (for x-dropdown) */
            .dropdown-link { color: var(--menu-text-on-dark); }
            .dropdown-link:hover { background: rgba(255,255,255,0.03); }

            /* Alerts */
            .alert { border-radius: 8px; border: 1px solid var(--muted-border); color: var(--text-color); background: rgba(0,0,0,0.03); }
            .alert-success { background: rgba(34,197,94,0.08); border-color: rgba(34,197,94,0.18); }
            .alert-danger { background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.18); }

            /* Form select appearance tweaks */
            select { -webkit-appearance: none; -moz-appearance: none; appearance: none; }
            select::-ms-expand { display: none; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Capçalera de la pàgina -->
            @hasSection('header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            <!-- Contingut de la pàgina -->
            <main>
                @yield('content')
            </main>
        </div>
    </body>
</html>