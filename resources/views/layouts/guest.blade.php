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
            --sage:    #7a9e7e;
            --moss:    #4a7c59;
            --forest:  #2d5a3d;
            --fern:    #a8c5a0;
            --cream:   #f7f4ef;
            --parchment: #ede8df;
            --charcoal: #2c2c2c;
            --mist:    #e8ede9;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--cream);
        }

        /* ── LEFT PANEL ── */
        .auth-panel-left {
            background: var(--forest);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .auth-panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 80%, rgba(122,158,126,.3) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(74,124,89,.25) 0%, transparent 50%);
        }

        .auth-brand {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
        }

        .auth-brand .brand-icon {
            font-size: 5rem;
            display: block;
            margin-bottom: 1rem;
        }

        .auth-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin: 0 0 .5rem;
            color: var(--fern);
        }

        .auth-brand p {
            font-size: 1rem;
            opacity: .75;
            max-width: 280px;
            line-height: 1.6;
            margin: 0 auto;
        }

        .auth-deco {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: .6rem;
            opacity: .25;
        }

        .auth-deco span { font-size: 1.5rem; }

        /* ── RIGHT PANEL ── */
        .auth-panel-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
        }

        .auth-box {
            width: 100%;
            max-width: 400px;
        }

        .auth-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--forest);
            margin: 0 0 .5rem;
        }

        .auth-box .auth-sub {
            color: #999;
            font-size: .88rem;
            margin-bottom: 2rem;
        }

        /* FORM */
        .form-group { margin-bottom: 1.25rem; }

        .gn-label {
            display: block;
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--forest);
            margin-bottom: .4rem;
        }

        .gn-input {
            width: 100%;
            padding: .75rem 1rem;
            border: 1.5px solid var(--parchment);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            color: var(--charcoal);
            background: #fff;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .gn-input:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(122,158,126,.2);
        }

        .btn-full {
            width: 100%;
            padding: .8rem;
            background: var(--forest);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            font-weight: 500;
            cursor: pointer;
            transition: filter .15s, transform .12s;
        }

        .btn-full:hover { filter: brightness(1.1); transform: translateY(-1px); }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: .85rem;
            color: #999;
        }

        .auth-footer a { color: var(--moss); text-decoration: none; font-weight: 500; }
        .auth-footer a:hover { text-decoration: underline; }

        .input-error { color: #c0392b; font-size: .78rem; margin-top: .3rem; }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .88rem;
            color: #666;
        }

        .forgot-link {
            font-size: .82rem;
            color: var(--moss);
            text-decoration: none;
            float: right;
            margin-top: -.2rem;
        }

        .forgot-link:hover { text-decoration: underline; }

        @media (max-width: 700px) {
            body { grid-template-columns: 1fr; }
            .auth-panel-left { display: none; }
            .auth-panel-right { padding: 2rem 1.25rem; }
        }
    </style>
</head>
<body>

    {{-- LEFT PANEL --}}
    <div class="auth-panel-left">
        <div class="auth-brand">
            <span class="brand-icon">🌿</span>
            <h1>GreenNote</h1>
            <p>El diario de cuidados para tu colección de plantas</p>
        </div>
        <div class="auth-deco">
            <span>🌱</span><span>🪴</span><span>🌿</span><span>🌾</span><span>🍃</span>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="auth-panel-right">
        <div class="auth-box">
            {{ $slot }}
        </div>
    </div>

</body>
</html>