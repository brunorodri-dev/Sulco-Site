<x-auth-shell :product="$product ?? null">
    <span class="eyebrow">Que bom te ver</span>
    <h1>BEM-VINDO<br><em>DE VOLTA.</em></h1>
    <p>Acesse seus pedidos, favoritos e recomendações.</p>

    @if (session('status'))
        <p class="form-success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required autofocus autocomplete="username">
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password">
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-options">
            <label><input type="checkbox" name="remember"> Lembrar de mim</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Esqueci minha senha</a>
            @endif
        </div>

        <button class="btn btn-primary full-button" type="submit">Entrar na minha conta <x-icon name="arrow" :size="18" /></button>
    </form>

    <div class="auth-switch">Ainda não tem uma conta? <a href="{{ route('register') }}">Cadastre-se</a></div>
</x-auth-shell>
