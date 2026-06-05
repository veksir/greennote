<x-app-layout>
    @php
        $status = $plant->getStatus();
        $days   = $plant->getDaysSinceWatering();

        $badgeClass = match($status) {
            'VERDE'   => 'badge-verde',
            'NARANJA' => 'badge-naranja',
            'ROJO'    => 'badge-rojo',
            default   => 'badge-gris',
        };
    @endphp

    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <h1>{{ $plant->name }}</h1>
                <p>
                    @if($plant->species)<em>{{ $plant->species }}</em> · @endif
                    @if($plant->location)📍 {{ $plant->location }}@endif
                </p>
            </div>
            <span class="badge {{ $badgeClass }}" style="font-size:.9rem;padding:.5rem 1.1rem;">
                {{ $status }}
            </span>
        </div>
    </x-slot>

    <style>
        .show-grid {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 1.75rem;
            align-items: start;
        }

        @media (max-width: 800px) {
            .show-grid { grid-template-columns: 1fr; }
        }

        /* ── SIDEBAR ── */
        .plant-sidebar {}

        .sidebar-photo {
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 1.25rem;
            aspect-ratio: 3/4;
            background: var(--mist);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-photo .no-photo-lg {
            font-size: 5rem;
            color: #ccc;
        }

        .info-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.25rem 1.4rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            margin-bottom: 1.25rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .6rem 0;
            border-bottom: 1px solid var(--parchment);
            font-size: .88rem;
        }

        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #888; font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
        .info-row .value { font-weight: 500; color: var(--charcoal); }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: .65rem;
        }

        .action-buttons .btn { justify-content: center; }

        /* ── MAIN CONTENT ── */
        .plant-main {}

        .section-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            margin-bottom: 1.5rem;
        }

        .section-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--forest);
            margin: 0 0 1.25rem;
            padding-bottom: .85rem;
            border-bottom: 1.5px solid var(--parchment);
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        /* ── EVENTS ── */
        .event-item {
            display: flex;
            gap: 1rem;
            padding: .9rem 0;
            border-bottom: 1px solid var(--parchment);
        }

        .event-item:last-child { border-bottom: none; }

        .event-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            background: var(--mist);
        }

        .event-type-RIEGO       .event-icon { background: #dbeafe; }
        .event-type-ABONO       .event-icon { background: #dcfce7; }
        .event-type-PODA        .event-icon { background: #fef9c3; }
        .event-type-TRATAMIENTO .event-icon { background: #fce7f3; }

        .event-body {}
        .event-header { display: flex; align-items: center; gap: .75rem; margin-bottom: .25rem; }
        .event-name { font-weight: 600; font-size: .9rem; color: var(--forest); }
        .event-date { font-size: .78rem; color: #aaa; }
        .event-notes { font-size: .85rem; color: #666; line-height: 1.5; }

        /* ── PHOTOS ── */
        .photos-compare {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        .photo-frame {
            border-radius: 12px;
            overflow: hidden;
            background: var(--mist);
        }

        .photo-frame img {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            display: block;
        }

        .photo-label {
            padding: .6rem .85rem;
            font-size: .8rem;
            font-weight: 600;
            color: var(--forest);
            text-align: center;
            background: var(--mist);
        }

        .empty-section {
            text-align: center;
            padding: 2rem;
            color: #bbb;
            font-size: .9rem;
        }
    </style>

    <div class="show-grid">

        {{-- ── SIDEBAR ── --}}
        <div class="plant-sidebar">
            <div class="sidebar-photo">
                @php $latestPhoto = $plant->photos()->latest()->first(); @endphp
                @if($latestPhoto)
                    <img src="{{ asset('storage/' . $latestPhoto->photo_path) }}" alt="{{ $plant->name }}">
                @else
                    <div class="no-photo-lg">🌱</div>
                @endif
            </div>

            <div class="info-card">
                <div class="info-row">
                    <span class="label">Estado</span>
                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Sin riego</span>
                    <span class="value">{{ $days !== null ? "$days días" : 'Nunca' }}</span>
                </div>
                @if($plant->acquisition_date)
                <div class="info-row">
                    <span class="label">Adquirida</span>
                    <span class="value">{{ \Carbon\Carbon::parse($plant->acquisition_date)->format('d/m/Y') }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="label">Eventos</span>
                    <span class="value">{{ $events->count() }}</span>
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ route('care-events.create') }}" class="btn btn-primary">💧 Registrar Cuidado</a>
                <a href="{{ route('plant-photos.create') }}" class="btn btn-secondary">📷 Subir Foto</a>
                <a href="{{ route('plants.edit', $plant->id) }}" class="btn btn-ghost">✏️ Editar Planta</a>
                <a href="{{ route('plants.index') }}" class="btn btn-outline">← Mi Jungla</a>
            </div>
        </div>

        {{-- ── MAIN ── --}}
        <div class="plant-main">

            {{-- HISTORIAL DE CUIDADOS --}}
            <div class="section-card">
                <h2>📅 Historial de Cuidados</h2>

                @if($events->count() == 0)
                    <div class="empty-section">
                        No hay eventos de cuidado registrados aún.<br>
                        <a href="{{ route('care-events.create') }}" style="color:var(--sage);">Registrar el primero →</a>
                    </div>
                @else
                    @foreach($events as $event)
                        @php
                            $typeIcon = match($event->action_type) {
                                'RIEGO'       => '💧',
                                'ABONO'       => '🌱',
                                'PODA'        => '✂️',
                                'TRATAMIENTO' => '💊',
                                default       => '📝',
                            };
                        @endphp
                        <div class="event-item event-type-{{ $event->action_type }}">
                            <div class="event-icon">{{ $typeIcon }}</div>
                            <div class="event-body">
                                <div class="event-header">
                                    <span class="event-name">{{ ucfirst(strtolower($event->action_type)) }}</span>
                                    <span class="event-date">{{ \Carbon\Carbon::parse($event->created_at)->format('d M Y · H:i') }}</span>
                                </div>
                                @if($event->notes)
                                    <div class="event-notes">{{ $event->notes }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- EVOLUCIÓN FOTOGRÁFICA --}}
            <div class="section-card">
                <h2>📷 Evolución Visual</h2>

                @if($firstPhoto && $lastPhoto)
                    <div class="photos-compare">
                        <div class="photo-frame">
                            <img src="{{ asset('storage/' . $firstPhoto->photo_path) }}" alt="Primera foto">
                            <div class="photo-label">
                                📅 Primera foto · {{ \Carbon\Carbon::parse($firstPhoto->created_at)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="photo-frame">
                            <img src="{{ asset('storage/' . $lastPhoto->photo_path) }}" alt="Última foto">
                            <div class="photo-label">
                                🕐 Foto más reciente · {{ \Carbon\Carbon::parse($lastPhoto->created_at)->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="empty-section">
                        Sin fotografías aún.<br>
                        <a href="{{ route('plant-photos.create') }}" style="color:var(--sage);">Subir la primera →</a>
                    </div>
                @endif
            </div>

        </div>
    </div>

</x-app-layout>