<section>
    <header class="card-head">
        <h2>Alterar senha</h2>
        <p>Use uma senha longa e única para manter sua conta segura.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="field">
            <label for="update_password_current_password">Senha atual</label>
            <input id="update_password_current_password" name="current_password" type="password" placeholder="••••••••" autocomplete="current-password">
            @if ($errors->updatePassword->has('current_password'))
                <small class="field-error">{{ $errors->updatePassword->first('current_password') }}</small>
            @endif
        </div>

        <div class="field">
            <label for="update_password_password">Nova senha</label>
            <input id="update_password_password" name="password" type="password" placeholder="••••••••" autocomplete="new-password">
            @if ($errors->updatePassword->has('password'))
                <small class="field-error">{{ $errors->updatePassword->first('password') }}</small>
            @endif
        </div>

        <div class="field">
            <label for="update_password_password_confirmation">Confirme a nova senha</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" placeholder="••••••••" autocomplete="new-password">
            @if ($errors->updatePassword->has('password_confirmation'))
                <small class="field-error">{{ $errors->updatePassword->first('password_confirmation') }}</small>
            @endif
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Atualizar senha</button>
            @if (session('status') === 'password-updated')
                <span class="form-success">Senha atualizada.</span>
            @endif
        </div>
    </form>
</section>
