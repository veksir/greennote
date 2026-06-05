<x-guest-layout>

    <h2>Bienvenido de vuelta</h2>
    <p class="auth-sub">Ingresa a tu jardín personal</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="gn-label" for="email">Correo electrónico</label>
            <input class="gn-input" id="email" type="email" name="email"
                   value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="tu@correo.com">
            @error('email')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="gn-label" for="password">
                Contraseña
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                @endif
            </label>
            <input class="gn-input" id="password" type="password" name="password"
                   required autocomplete="current-password" placeholder="••••••••">
            @error('password')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group checkbox-row">
            <input type="checkbox" id="remember_me" name="remember">
            <label for="remember_me">Recordarme</label>
        </div>

        <button type="submit" class="btn-full">Entrar a mi jardín →</button>
    </form>

    @if (Route::has('register'))
        <div class="auth-footer">
            ¿Aún no tienes cuenta? <a href="{{ route('register') }}">Regístrate gratis</a>
        </div>
    @endif

</x-guest-layout>