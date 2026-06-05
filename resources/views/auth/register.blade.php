<x-guest-layout>

    <h2>Crea tu cuenta</h2>
    <p class="auth-sub">Empieza a cuidar tu jardín hoy</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label class="gn-label" for="name">Nombre</label>
            <input class="gn-input" id="name" type="text" name="name"
                   value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Tu nombre">
            @error('name')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="gn-label" for="email">Correo electrónico</label>
            <input class="gn-input" id="email" type="email" name="email"
                   value="{{ old('email') }}" required autocomplete="username"
                   placeholder="tu@correo.com">
            @error('email')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="gn-label" for="password">Contraseña</label>
            <input class="gn-input" id="password" type="password" name="password"
                   required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
            @error('password')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="gn-label" for="password_confirmation">Confirmar Contraseña</label>
            <input class="gn-input" id="password_confirmation" type="password"
                   name="password_confirmation" required autocomplete="new-password"
                   placeholder="Repite tu contraseña">
            @error('password_confirmation')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-full">Crear mi jardín →</button>
    </form>

    <div class="auth-footer">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
    </div>

</x-guest-layout>