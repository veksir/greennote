<x-app-layout>
    <x-slot name="header">
        <h1>✏️ Editar Planta</h1>
        <p>Actualizando: <strong>{{ $plant->name }}</strong></p>
    </x-slot>

    <style>
        .form-wrap {
            max-width: 620px;
            margin: 0 auto;
        }

        .form-card {
            background: #fff;
            border-radius: 18px;
            padding: 2.25rem 2.5rem;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 1.25rem;
        }

        @media (max-width: 500px) {
            .form-grid-2 { grid-template-columns: 1fr; }
            .form-card { padding: 1.5rem; }
        }

        .form-footer {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1.5px solid var(--parchment);
            flex-wrap: wrap;
        }

        .hint {
            font-size: .78rem;
            color: #aaa;
            margin-top: .3rem;
        }
    </style>

    <div class="form-wrap">
        <div class="form-card">
            <form method="POST" action="{{ route('plants.update', $plant->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="gn-label" for="name">Nombre de la Planta *</label>
                    <input class="gn-input" type="text" id="name" name="name"
                           value="{{ old('name', $plant->name) }}" required autofocus>
                    @error('name')
                        <div style="color:var(--ember);font-size:.8rem;margin-top:.3rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="gn-label" for="species">Especie</label>
                    <input class="gn-input" type="text" id="species" name="species"
                           value="{{ old('species', $plant->species) }}" placeholder="ej. Monstera deliciosa">
                    <div class="hint">Nombre científico o común de la especie.</div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="gn-label" for="location">Ubicación</label>
                        <input class="gn-input" type="text" id="location" name="location"
                               value="{{ old('location', $plant->location) }}" placeholder="ej. Sala, Balcón">
                    </div>

                    <div class="form-group">
                        <label class="gn-label" for="acquisition_date">Fecha de Adquisición</label>
                        <input class="gn-input" type="date" id="acquisition_date" name="acquisition_date"
                               value="{{ old('acquisition_date', $plant->acquisition_date) }}">
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        💾 Actualizar Planta
                    </button>
                    <a href="{{ route('plants.show', $plant->id) }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>