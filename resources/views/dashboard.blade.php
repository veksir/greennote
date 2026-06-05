<x-app-layout>
    <x-slot name="header">
        <h1>🌿 Mi Jardín</h1>
        <p>Bienvenido de vuelta, {{ Auth::user()->name }}. Aquí está el resumen de tus plantas.</p>
    </x-slot>

    <style>
        /* ── STATS GRID ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 1.1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            border-left: 5px solid transparent;
            transition: transform .2s, box-shadow .2s;
            text-decoration: none;
            color: inherit;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,.1);
        }

        .stat-card.total  { border-color: var(--sage); }
        .stat-card.verde  { border-color: var(--leaf); }
        .stat-card.naranja{ border-color: var(--amber); }
        .stat-card.rojo   { border-color: var(--ember); }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .stat-card.total  .stat-icon { background: rgba(122,158,126,.15); }
        .stat-card.verde  .stat-icon { background: rgba(39,174,96,.12); }
        .stat-card.naranja .stat-icon { background: rgba(214,137,16,.12); }
        .stat-card.rojo   .stat-icon { background: rgba(192,57,43,.12); }

        .stat-label {
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #888;
            margin-bottom: .2rem;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
            color: var(--charcoal);
        }

        /* ── QUICK ACTIONS ── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--forest);
            margin: 0 0 1.25rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1.5px;
            background: var(--parchment);
            margin-left: .75rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.1rem;
            margin-bottom: 2.5rem;
        }

        .action-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: .7rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            text-decoration: none;
            color: inherit;
            transition: transform .2s, box-shadow .2s;
            border: 1.5px solid var(--parchment);
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,.1);
            border-color: var(--fern);
        }

        .action-emoji {
            font-size: 2rem;
        }

        .action-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--forest);
        }

        .action-desc {
            font-size: .82rem;
            color: #888;
            line-height: 1.5;
        }

        /* ── ALERT ── */
        .alert-section {
            background: #fff8f0;
            border: 1.5px solid #f0c07a;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
        }

        .alert-section p {
            margin: .25rem 0;
            font-size: .9rem;
            color: #7a5c00;
        }
    </style>

    {{-- STATS --}}
    <div class="stats-grid">
        <a class="stat-card total" href="{{ route('plants.index') }}">
            <div class="stat-icon">🪴</div>
            <div>
                <div class="stat-label">Total Plantas</div>
                <div class="stat-value">{{ $totalPlants }}</div>
            </div>
        </a>

        <div class="stat-card verde">
            <div class="stat-icon">🟢</div>
            <div>
                <div class="stat-label">Estado Verde</div>
                <div class="stat-value">{{ $greenPlants }}</div>
            </div>
        </div>

        <div class="stat-card naranja">
            <div class="stat-icon">🟡</div>
            <div>
                <div class="stat-label">Requieren atención</div>
                <div class="stat-value">{{ $orangePlants }}</div>
            </div>
        </div>

        <div class="stat-card rojo">
            <div class="stat-icon">🔴</div>
            <div>
                <div class="stat-label">Urgentes</div>
                <div class="stat-value">{{ $redPlants }}</div>
            </div>
        </div>
    </div>

    {{-- ALERTA ROJO --}}
    @if($redPlants > 0)
    <div class="alert-section" style="margin-bottom:2.5rem;">
        <div style="font-weight:700;font-size:.95rem;color:#c0392b;margin-bottom:.4rem;">
            ⚠️ {{ $redPlants }} {{ $redPlants == 1 ? 'planta necesita' : 'plantas necesitan' }} riego urgente
        </div>
        <p>Visita tu jungla para identificar cuáles requieren cuidado inmediato.</p>
        <a href="{{ route('plants.index') }}" class="btn btn-danger" style="margin-top:.75rem;">
            Ver plantas urgentes →
        </a>
    </div>
    @endif

    {{-- ACCIONES RÁPIDAS --}}
    <div class="section-title">Acciones rápidas</div>
    <div class="actions-grid">
        <a class="action-card" href="{{ route('plants.index') }}">
            <div class="action-emoji">🌿</div>
            <div class="action-title">Mi Jungla</div>
            <div class="action-desc">Visualiza todas tus plantas, su estado de salud y últimos cuidados.</div>
        </a>

        <a class="action-card" href="{{ route('plants.create') }}">
            <div class="action-emoji">➕</div>
            <div class="action-title">Registrar Planta</div>
            <div class="action-desc">Añade una nueva planta a tu colección con su nombre, especie y ubicación.</div>
        </a>

        <a class="action-card" href="{{ route('care-events.create') }}">
            <div class="action-emoji">💧</div>
            <div class="action-title">Registrar Cuidado</div>
            <div class="action-desc">Anota un riego, abono, poda o tratamiento aplicado hoy.</div>
        </a>

        <a class="action-card" href="{{ route('plant-photos.create') }}">
            <div class="action-emoji">📷</div>
            <div class="action-title">Subir Foto</div>
            <div class="action-desc">Documenta la evolución visual de tus plantas con fotografías.</div>
        </a>
    </div>

</x-app-layout>