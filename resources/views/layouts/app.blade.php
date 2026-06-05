<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GreenNote') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sage:       #7a9e7e;
            --moss:       #4a7c59;
            --forest:     #2d5a3d;
            --fern:       #a8c5a0;
            --cream:      #f7f4ef;
            --parchment:  #ede8df;
            --bark:       #8b6f47;
            --charcoal:   #2c2c2c;
            --mist:       #e8ede9;
            --ember:      #c0392b;
            --amber:      #d68910;
            --leaf:       #27ae60;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            color: var(--charcoal);
            min-height: 100vh;
        }

        /* ════════════════════════════════
           NAV
        ════════════════════════════════ */
        .gn-nav {
            background: var(--forest);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(45,90,61,.35);
        }

        .gn-nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .gn-brand {
            display: flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
            color: var(--fern);
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            letter-spacing: .03em;
        }

        .gn-brand .leaf-icon {
            width: 32px;
            height: 32px;
            background: var(--sage);
            border-radius: 50% 0 50% 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .gn-nav-center {
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        .gn-nav-link {
            color: rgba(168,197,160,.8);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            letter-spacing: .02em;
            padding: .45rem .85rem;
            border-radius: 8px;
            transition: background .15s, color .15s;
            white-space: nowrap;
        }

        .gn-nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .gn-nav-link.active {
            background: rgba(168,197,160,.18);
            color: #fff;
        }

        /* ── USER DROPDOWN (click-based, not hover) ── */
        .gn-user-area {
            position: relative;
        }

        .gn-avatar-btn {
            display: flex;
            align-items: center;
            gap: .65rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: .4rem .7rem;
            border-radius: 10px;
            transition: background .15s;
        }

        .gn-avatar-btn:hover { background: rgba(255,255,255,.08); }

        .gn-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--sage);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--forest);
            font-size: .85rem;
            flex-shrink: 0;
        }

        .gn-user-name {
            color: var(--fern);
            font-size: .85rem;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .gn-chevron {
            color: var(--fern);
            font-size: .65rem;
            transition: transform .2s;
        }

        .gn-user-area.open .gn-chevron { transform: rotate(180deg); }

        /* DROPDOWN PANEL */
        .gn-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + .6rem);
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,.16);
            min-width: 185px;
            overflow: hidden;
            z-index: 200;

            /* hidden by default */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: opacity .18s, transform .18s, visibility .18s;
        }

        .gn-user-area.open .gn-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .gn-dropdown-header {
            padding: .85rem 1.1rem .6rem;
            border-bottom: 1px solid var(--parchment);
        }

        .gn-dropdown-header .dd-name {
            font-weight: 600;
            font-size: .88rem;
            color: var(--charcoal);
        }

        .gn-dropdown-header .dd-email {
            font-size: .75rem;
            color: #aaa;
            margin-top: .15rem;
        }

        .gn-dropdown-item {
            display: flex;
            align-items: center;
            gap: .6rem;
            width: 100%;
            padding: .7rem 1.1rem;
            font-size: .86rem;
            color: var(--charcoal);
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            text-align: left;
            transition: background .12s;
        }

        .gn-dropdown-item:hover { background: var(--mist); }

        .gn-dropdown-item.danger { color: var(--ember); }
        .gn-dropdown-item.danger:hover { background: #fff5f5; }

        /* ── MOBILE NAV TOGGLE ── */
        .gn-mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--fern);
            font-size: 1.4rem;
            cursor: pointer;
            padding: .35rem;
        }

        .gn-mobile-menu {
            display: none;
            background: rgba(0,0,0,.25);
            padding: .75rem 1.5rem 1.25rem;
            flex-direction: column;
            gap: .25rem;
        }

        .gn-mobile-menu .gn-nav-link {
            padding: .65rem 1rem;
        }

        @media (max-width: 700px) {
            .gn-nav-center { display: none; }
            .gn-mobile-toggle { display: block; }
            .gn-user-name { display: none; }
            .gn-mobile-menu.show { display: flex; }
        }

        /* ════════════════════════════════
           PAGE HEADER
        ════════════════════════════════ */
        .gn-page-header {
            background: linear-gradient(135deg, var(--forest) 0%, var(--moss) 100%);
            color: #fff;
            padding: 2.5rem 1.5rem 2rem;
        }

        .gn-page-header-inner { max-width: 1200px; margin: 0 auto; }

        .gn-page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 0 .25rem;
        }

        .gn-page-header p { margin: 0; opacity: .75; font-size: .9rem; }

        /* ════════════════════════════════
           MAIN
        ════════════════════════════════ */
        .gn-main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* ════════════════════════════════
           SHARED COMPONENTS
        ════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .6rem 1.2rem;
            border-radius: 8px;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: transform .12s, box-shadow .12s, filter .12s;
        }

        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,0,0,.12); }
        .btn:active { transform: translateY(0); }

        .btn-primary   { background: var(--forest); color: #fff; }
        .btn-secondary { background: var(--sage);   color: #fff; }
        .btn-warning   { background: var(--amber);  color: #fff; }
        .btn-danger    { background: var(--ember);  color: #fff; }
        .btn-outline   { background: transparent; border: 1.5px solid var(--forest); color: var(--forest); }
        .btn-ghost     { background: var(--mist); color: var(--forest); }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .3rem .8rem;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .badge-verde   { background: #d4edda; color: #155724; }
        .badge-naranja { background: #fff3cd; color: #856404; }
        .badge-rojo    { background: #f8d7da; color: #721c24; }
        .badge-gris    { background: #e2e3e5; color: #383d41; }

        .gn-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--forest);
            margin-bottom: .4rem;
        }

        .gn-input, .gn-select, .gn-textarea {
            width: 100%;
            padding: .7rem 1rem;
            border: 1.5px solid var(--parchment);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            color: var(--charcoal);
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }

        .gn-input:focus, .gn-select:focus, .gn-textarea:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(122,158,126,.2);
        }

        .gn-textarea { min-height: 110px; resize: vertical; }
        .form-group { margin-bottom: 1.4rem; }

        .gn-flash {
            padding: .85rem 1.2rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .gn-flash-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid var(--leaf);
        }

        @media (max-width: 640px) {
            .gn-page-header h1 { font-size: 1.5rem; }
            .gn-main { padding: 1.5rem 1rem; }
        }
    </style>
</head>
<body>

    <nav class="gn-nav">
        <div class="gn-nav-inner">

            {{-- BRAND --}}
            <a href="{{ route('dashboard') }}" class="gn-brand">
                <div class="leaf-icon">🌿</div>
                GreenNote
            </a>

            {{-- DESKTOP LINKS --}}
            <div class="gn-nav-center">
                <a href="{{ route('dashboard') }}"
                   class="gn-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('plants.index') }}"
                   class="gn-nav-link {{ request()->routeIs('plants.*') ? 'active' : '' }}">
                    Mi Jungla
                </a>
                <a href="{{ route('care-events.create') }}"
                   class="gn-nav-link {{ request()->routeIs('care-events.*') ? 'active' : '' }}">
                    Cuidados
                </a>
                <a href="{{ route('plant-photos.create') }}"
                   class="gn-nav-link {{ request()->routeIs('plant-photos.*') ? 'active' : '' }}">
                    Fotos
                </a>
            </div>

            <div style="display:flex;align-items:center;gap:.75rem;">
                {{-- MOBILE TOGGLE --}}
                <button class="gn-mobile-toggle" id="mobile-toggle" aria-label="Menú">☰</button>

                {{-- USER DROPDOWN (click-based) --}}
                <div class="gn-user-area" id="user-area">
                    <button class="gn-avatar-btn" id="avatar-btn" aria-haspopup="true" aria-expanded="false">
                        <div class="gn-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="gn-user-name">{{ Auth::user()->name }}</span>
                        <span class="gn-chevron">▼</span>
                    </button>

                    <div class="gn-dropdown" id="user-dropdown" role="menu">
                        <div class="gn-dropdown-header">
                            <div class="dd-name">{{ Auth::user()->name }}</div>
                            <div class="dd-email">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="gn-dropdown-item">
                            ⚙️ Mi Perfil
                        </a>

                        {{-- LOGOUT via form submit, NOT link --}}
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="submit" class="gn-dropdown-item danger">
                                🚪 Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div class="gn-mobile-menu" id="mobile-menu">
            <a href="{{ route('dashboard') }}" class="gn-nav-link">Dashboard</a>
            <a href="{{ route('plants.index') }}" class="gn-nav-link">🌿 Mi Jungla</a>
            <a href="{{ route('care-events.create') }}" class="gn-nav-link">💧 Cuidados</a>
            <a href="{{ route('plant-photos.create') }}" class="gn-nav-link">📷 Fotos</a>
            <a href="{{ route('profile.edit') }}" class="gn-nav-link">⚙️ Perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="gn-nav-link" style="background:none;border:none;cursor:pointer;color:rgba(168,197,160,.8);font-size:.875rem;padding:.65rem 1rem;width:100%;text-align:left;">
                    🚪 Cerrar sesión
                </button>
            </form>
        </div>
    </nav>

    @isset($header)
        <div class="gn-page-header">
            <div class="gn-page-header-inner">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="gn-main">
        {{ $slot }}
    </main>

    <script>
        // ── USER DROPDOWN ──
        const userArea  = document.getElementById('user-area');
        const avatarBtn = document.getElementById('avatar-btn');

        avatarBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = userArea.classList.toggle('open');
            avatarBtn.setAttribute('aria-expanded', isOpen);
        });

        // Close when clicking anywhere outside
        document.addEventListener('click', (e) => {
            if (!userArea.contains(e.target)) {
                userArea.classList.remove('open');
                avatarBtn.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                userArea.classList.remove('open');
                avatarBtn.setAttribute('aria-expanded', 'false');
            }
        });

        // ── MOBILE MENU ──
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileMenu   = document.getElementById('mobile-menu');

        mobileToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('show');
        });
    </script>
</body>
</html>