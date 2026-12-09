<x-auth-shell :product="$product ?? null" quote-text="Comece a sua coleção hoje.">
    <span class="eyebrow">Faça parte</span>
    <h1>CRIE SUA<br><em>CONTA.</em></h1>
    <p>Crie sua conta e comece sua coleção.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Nome completo</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Como podemos te chamar?" required autofocus autocomplete="name">
            @error('name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required autocomplete="username">
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" placeholder="••••••••" minlength="6" required autocomplete="new-password">
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirme a senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" required autocomplete="new-password">
        </div>

        <label class="terms">
            <input name="terms" type="checkbox" required>
            Li e aceito os termos de uso e a política de privacidade.
        </label>
        @error('terms')<small class="field-error">{{ $message }}</small>@enderror

        <button class="btn btn-primary full-button" type="submit">Criar minha conta <x-icon name="arrow" :size="18" /></button>
    </form>

    <div class="auth-switch">Já tem uma conta? <a href="{{ route('login') }}">Entrar</a></div>
</x-auth-shell>
