<x-auth-shell>
    <span class="eyebrow">Verificação</span>
    <h1>VERIFIQUE<br><em>SEU E-MAIL.</em></h1>
    <p>Enviamos um link de verificação para o seu e-mail. Se ainda não recebeu, podemos enviar outro.</p>

    @if (session('status') === 'verification-link-sent')
        <p class="form-success">Um novo link de verificação foi enviado para o seu e-mail.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary full-button" type="submit">Reenviar e-mail <x-icon name="arrow" :size="18" /></button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="auth-switch">
        @csrf
        <button class="text-link" type="submit">Sair</button>
    </form>
</x-auth-shell>
