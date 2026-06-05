<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <h1>🌿 Mi Jungla</h1>
                <p>{{ $plants->count() }} {{ $plants->count() == 1 ? 'planta registrada' : 'plantas registradas' }}</p>
            </div>
            <a href="{{ route('plants.create') }}" class="btn btn-secondary" style="color:#fff;">
                ➕ Nueva Planta
            </a>
        </div>
    </x-slot>

    <style>
        /* ── FILTER BAR ── */
        .filter-bar {
            display: flex;
            gap: .75rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-chip {
            padding: .4rem 1rem;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            border: 1.5px solid var(--parchment);
            background: #fff;
            color: #888;
            transition: all .15s;
            letter-spacing: .04em;
        }

        .filter-chip.active,
        .filter-chip:hover { border-color: var(--sage); color: var(--forest); background: var(--mist); }

        /* ── PLANT GRID ── */
        .plant-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        /* ── PLANT CARD ── */
        .plant-card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 2px 14px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            border: 1.5px solid var(--parchment);
            display: flex;
            flex-direction: column;
        }

        .plant-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,.11);
        }

        .plant-card-img {
            position: relative;
            height: 210px;
            overflow: hidden;
            background: var(--mist);
        }

        .plant-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .3s;
        }

        .plant-card:hover .plant-card-img img { transform: scale(1.04); }

        .plant-card-img .no-photo {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            color: #b0bcb2;
            font-size: .82rem;
        }

        .plant-card-img .no-photo span { font-size: 3rem; }

        .plant-status-badge {
            position: absolute;
            top: .75rem;
            right: .75rem;
        }

        .plant-card-body {
            padding: 1.25rem 1.4rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: .6rem;
        }

        .plant-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--forest);
            margin: 0;
        }

        .plant-meta {
            display: flex;
            flex-direction: column;
            gap: .3rem;
        }

        .plant-meta-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .82rem;
            color: #777;
        }

        .plant-meta-row .icon { width: 16px; text-align: center; }

        .plant-watering {
            font-size: .82rem;
            padding: .4rem .85rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .watering-ok   { background: #d4edda; color: #155724; }
        .watering-warn { background: #fff3cd; color: #856404; }
        .watering-bad  { background: #f8d7da; color: #721c24; }
        .watering-none { background: var(--mist); color: #666; }

        .plant-card-actions {
            padding: 1rem 1.4rem;
            border-top: 1.5px solid var(--parchment);
            display: flex;
            gap: .65rem;
            flex-wrap: wrap;
        }

        .plant-card-actions .btn {
            flex: 1;
            min-width: 80px;
            justify-content: center;
            font-size: .8rem;
            padding: .5rem .85rem;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            color: #aaa;
        }

        .empty-state .empty-icon { font-size: 4rem; margin-bottom: 1rem; }

        .empty-state h2 {
            font-family: 'Playfair Display', serif;
            color: var(--forest);
            font-size: 1.5rem;
            margin-bottom: .5rem;
        }

        .empty-state p { font-size: .9rem; margin-bottom: 1.5rem; }
    </style>

    @if(session('success'))
        <div class="gn-flash gn-flash-success">✅ {{ session('success') }}</div>
    @endif

    @if($plants->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🪴</div>
            <h2>Tu jungla está vacía</h2>
            <p>¡Registra tu primera planta y empieza a hacer seguimiento!</p>
            <a href="{{ route('plants.create') }}" class="btn btn-primary">➕ Registrar mi primera planta</a>
        </div>
    @else
        <div class="plant-grid">
            @foreach($plants as $plant)
                @php
                    $photo   = $plant->photos()->latest()->first();
                    $status  = $plant->getStatus();
                    $days    = $plant->getDaysSinceWatering();

                    $badgeClass = match($status) {
                        'VERDE'   => 'badge-verde',
                        'NARANJA' => 'badge-naranja',
                        'ROJO'    => 'badge-rojo',
                        default   => 'badge-gris',
                    };

                    $waterClass = match(true) {
                        $days === null        => 'watering-none',
                        $status === 'VERDE'   => 'watering-ok',
                        $status === 'NARANJA' => 'watering-warn',
                        $status === 'ROJO'    => 'watering-bad',
                        default               => 'watering-none',
                    };
                @endphp

                <div class="plant-card">
                    <div class="plant-card-img">
                        @if($photo)
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $plant->name }}">
                        @else
                            <div class="no-photo">
                                <span>🌱</span>
                                Sin fotografía aún
                            </div>
                        @endif
                        <div class="plant-status-badge">
                            <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                        </div>
                    </div>

                    <div class="plant-card-body">
                        <h3 class="plant-name">{{ $plant->name }}</h3>

                        <div class="plant-meta">
                            @if($plant->species)
                                <div class="plant-meta-row">
                                    <span class="icon">🔬</span>
                                    <em>{{ $plant->species }}</em>
                                </div>
                            @endif
                            @if($plant->location)
                                <div class="plant-meta-row">
                                    <span class="icon">📍</span>
                                    {{ $plant->location }}
                                </div>
                            @endif
                        </div>

                        <div class="plant-watering {{ $waterClass }}">
                            💧 {{ $days !== null ? "Hace $days día(s) sin riego" : 'Nunca regada' }}
                        </div>
                    </div>

                    <div class="plant-card-actions">
                        <a href="{{ route('plants.show', $plant->id) }}" class="btn btn-ghost">
                            👁 Ver
                        </a>
                        <a href="{{ route('plants.edit', $plant->id) }}" class="btn btn-outline">
                            ✏️ Editar
                        </a>
                        <form action="{{ route('plants.destroy', $plant->id) }}" method="POST" style="flex:1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="width:100%;"
                                onclick="return confirm('¿Eliminar {{ addslashes($plant->name) }}?')">
                                🗑
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-app-layout>