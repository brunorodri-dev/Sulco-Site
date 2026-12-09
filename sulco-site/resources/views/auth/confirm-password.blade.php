<x-auth-shell>
    <span class="eyebrow">Área segura</span>
    <h1>CONFIRME<br><em>A SENHA.</em></h1>
    <p>Por segurança, confirme sua senha para continuar.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="field">
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" placeholder="••••••••" required autofocus autocomplete="current-password">
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <button class="btn btn-primary full-button" type="submit">Confirmar <x-icon name="check" :size="18" /></button>
    </form>
</x-auth-shell>
