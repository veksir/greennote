<x-app-layout>
    <x-slot name="header">
        <h1>📷 Subir Fotografía</h1>
        <p>Documenta la evolución visual de tu planta.</p>
    </x-slot>

    <style>
        .form-wrap {
            max-width: 640px;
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

        /* ── DROP ZONE ── */
        .drop-zone {
            border: 2.5px dashed var(--fern);
            border-radius: 16px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: background .18s, border-color .18s;
            position: relative;
            background: #fafdf9;
        }

        .drop-zone:hover,
        .drop-zone.drag-over {
            background: var(--mist);
            border-color: var(--sage);
        }

        .drop-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .drop-icon {
            font-size: 3rem;
            margin-bottom: .75rem;
            display: block;
        }

        .drop-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--forest);
            margin-bottom: .35rem;
        }

        .drop-sub {
            font-size: .8rem;
            color: #aaa;
        }

        /* ── PREVIEW ── */
        .preview-wrap {
            display: none;
            margin-top: 1.25rem;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            background: var(--mist);
        }

        .preview-wrap.show { display: block; }

        .preview-wrap img {
            width: 100%;
            max-height: 340px;
            object-fit: cover;
            display: block;
        }

        .preview-overlay {
            position: absolute;
            top: .75rem;
            right: .75rem;
        }

        .btn-remove-photo {
            background: rgba(0,0,0,.55);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: .4rem .8rem;
            font-size: .78rem;
            cursor: pointer;
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        .preview-filename {
            padding: .65rem 1rem;
            font-size: .8rem;
            color: var(--forest);
            font-weight: 500;
            background: var(--mist);
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        /* FORM */
        .form-footer {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1.5px solid var(--parchment);
            flex-wrap: wrap;
        }

        .upload-progress {
            display: none;
            margin-top: 1rem;
        }

        .progress-bar-wrap {
            background: var(--parchment);
            border-radius: 20px;
            height: 6px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--sage), var(--forest));
            border-radius: 20px;
            width: 0%;
            transition: width .2s;
            animation: indeterminate 1.4s ease infinite;
        }

        @keyframes indeterminate {
            0%   { transform: translateX(-100%) scaleX(.5); }
            100% { transform: translateX(200%) scaleX(.5); }
        }

        .progress-label {
            font-size: .78rem;
            color: var(--sage);
            margin-top: .5rem;
            text-align: center;
        }
    </style>

    <div class="form-wrap">

        @if(session('success'))
            <div class="gn-flash gn-flash-success">✅ {{ session('success') }}</div>
        @endif

        <div class="form-card">
            <form
                action="{{ route('plant-photos.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="photo-form">
                @csrf

                {{-- PLANT SELECT --}}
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
                    @error('plant_id')
                        <div style="color:var(--ember);font-size:.8rem;margin-top:.3rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- DROP ZONE --}}
                <div class="form-group">
                    <label class="gn-label">Fotografía</label>

                    <div class="drop-zone" id="drop-zone">
                        <input type="file" name="photo" id="photo-input"
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               required>
                        <span class="drop-icon">📸</span>
                        <div class="drop-title">Arrastra tu foto aquí o haz clic para seleccionar</div>
                        <div class="drop-sub">JPG, PNG, WEBP · Máx. 5 MB</div>
                    </div>

                    {{-- PREVIEW --}}
                    <div class="preview-wrap" id="preview-wrap">
                        <img id="preview-img" src="" alt="Vista previa">
                        <div class="preview-overlay">
                            <button type="button" class="btn-remove-photo" id="remove-photo">
                                ✕ Cambiar foto
                            </button>
                        </div>
                        <div class="preview-filename" id="preview-filename">
                            <span>📎</span><span id="fname"></span>
                        </div>
                    </div>

                    @error('photo')
                        <div style="color:var(--ember);font-size:.8rem;margin-top:.4rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PROGRESS (shown on submit) --}}
                <div class="upload-progress" id="upload-progress">
                    <div class="progress-bar-wrap">
                        <div class="progress-bar" id="progress-bar"></div>
                    </div>
                    <div class="progress-label">Subiendo imagen…</div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;" id="submit-btn">
                        📤 Subir Fotografía
                    </button>
                    <a href="{{ route('plants.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const input      = document.getElementById('photo-input');
        const dropZone   = document.getElementById('drop-zone');
        const previewWrap= document.getElementById('preview-wrap');
        const previewImg = document.getElementById('preview-img');
        const fnameEl    = document.getElementById('fname');
        const removeBtn  = document.getElementById('remove-photo');
        const form       = document.getElementById('photo-form');
        const submitBtn  = document.getElementById('submit-btn');
        const progress   = document.getElementById('upload-progress');

        function showPreview(file) {
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewWrap.classList.add('show');
                fnameEl.textContent = file.name;
                dropZone.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        input.addEventListener('change', () => {
            if (input.files[0]) showPreview(input.files[0]);
        });

        // Drag & drop
        ['dragenter','dragover'].forEach(evt => {
            dropZone.addEventListener(evt, e => {
                e.preventDefault();
                dropZone.classList.add('drag-over');
            });
        });

        ['dragleave','drop'].forEach(evt => {
            dropZone.addEventListener(evt, e => {
                e.preventDefault();
                dropZone.classList.remove('drag-over');
            });
        });

        dropZone.addEventListener('drop', e => {
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                showPreview(file);
            }
        });

        // Remove/change photo
        removeBtn.addEventListener('click', () => {
            input.value = '';
            previewWrap.classList.remove('show');
            dropZone.style.display = '';
            previewImg.src = '';
        });

        // Progress on submit
        form.addEventListener('submit', () => {
            if (input.files[0]) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Subiendo…';
                progress.style.display = 'block';
            }
        });
    </script>

</x-app-layout>