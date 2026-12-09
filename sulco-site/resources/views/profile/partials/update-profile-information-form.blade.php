<section>
    <header class="card-head">
        <h2>Informações pessoais</h2>
        <p>Atualize seu nome e endereço de e-mail.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="field">
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')<small class="field-error">{{ $message }}</small>@enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="field-hint">
                    Seu e-mail ainda não foi verificado.
                    <button form="send-verification" class="text-link" type="submit">Reenviar verificação</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="form-success">Um novo link de verificação foi enviado.</p>
                @endif
            @endif
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Salvar alterações</button>
            @if (session('status') === 'profile-updated')
                <span class="form-success">Salvo.</span>
            @endif
        </div>
    </form>
</section>
