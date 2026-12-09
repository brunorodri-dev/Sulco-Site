<x-auth-shell>
    <span class="eyebrow">Recuperar acesso</span>
    <h1>ESQUECEU A<br><em>SENHA?</em></h1>
    <p>Informe seu e-mail e enviaremos um link para redefinir a senha.</p>

    @if (session('status'))
        <p class="form-success">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required autofocus autocomplete="username">
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <button class="btn btn-primary full-button" type="submit">Enviar link <x-icon name="arrow" :size="18" /></button>
    </form>

    <div class="auth-switch"><a href="{{ route('login') }}">Voltar para o login</a></div>
</x-auth-shell>
