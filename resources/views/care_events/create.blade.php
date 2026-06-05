<x-app-layout>
    <x-slot name="header">
        <h1>💧 Registrar Cuidado</h1>
        <p>Anota el cuidado que aplicaste hoy a tus plantas.</p>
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

        @media (max-width: 500px) {
            .form-card { padding: 1.5rem; }
        }

        /* ── ACTION TYPE SELECTOR ── */
        .action-types {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: .75rem;
            margin-bottom: 1.4rem;
        }

        .action-type-opt {
            position: relative;
        }

        .action-type-opt input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
        }

        .action-type-opt label {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .85rem 1.1rem;
            border: 1.5px solid var(--parchment);
            border-radius: 12px;
            cursor: pointer;
            transition: all .15s;
            font-size: .9rem;
        }

        .action-type-opt label .type-icon { font-size: 1.4rem; }
        .action-type-opt label .type-name { font-weight: 500; color: var(--charcoal); }

        .action-type-opt input:checked + label {
            border-color: var(--sage);
            background: var(--mist);
            color: var(--forest);
        }

        .action-type-opt label:hover {
            border-color: var(--fern);
            background: #f8fdf8;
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
    </style>

    <div class="form-wrap">
        <div class="form-card">
            <form action="{{ route('care-events.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="gn-label">Planta</label>
                    <select class="gn-select" name="plant_id" required>
                        <option value="" disabled selected>Selecciona una planta…</option>
                        @foreach($plants as $plant)
                            <option value="{{ $plant->id }}" {{ old('plant_id') == $plant->id ? 'selected' : '' }}>
                                {{ $plant->name }}
                                @if($plant->location) — {{ $plant->location }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="gn-label">Tipo de Cuidado</label>
                    <div class="action-types">
                        @foreach([
                            ['RIEGO', '💧', 'Riego'],
                            ['ABONO', '🌱', 'Abono'],
                            ['PODA', '✂️', 'Poda'],
                            ['TRATAMIENTO', '💊', 'Tratamiento'],
                        ] as [$val, $icon, $label])
                            <div class="action-type-opt">
                                <input type="radio" name="action_type" id="type_{{ $val }}" value="{{ $val }}"
                                       {{ old('action_type', 'RIEGO') == $val ? 'checked' : '' }}>
                                <label for="type_{{ $val }}">
                                    <span class="type-icon">{{ $icon }}</span>
                                    <span class="type-name">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="gn-label" for="notes">Notas (opcional)</label>
                    <textarea class="gn-textarea" id="notes" name="notes"
                              placeholder="¿Cuánto agua usaste? ¿Observaste algo especial?…">{{ old('notes') }}</textarea>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                        💾 Guardar Evento
                    </button>
                    <a href="{{ route('plants.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>