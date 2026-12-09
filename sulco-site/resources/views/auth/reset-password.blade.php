<x-auth-shell>
    <span class="eyebrow">Nova senha</span>
    <h1>REDEFINIR<br><em>SENHA.</em></h1>
    <p>Escolha uma nova senha para voltar ao seu acervo.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password">Nova senha</label>
            <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="new-password">
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirme a nova senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary full-button" type="submit">Redefinir senha <x-icon name="arrow" :size="18" /></button>
    </form>

    <div class="auth-switch"><a href="{{ route('login') }}">Voltar para o login</a></div>
</x-auth-shell>
