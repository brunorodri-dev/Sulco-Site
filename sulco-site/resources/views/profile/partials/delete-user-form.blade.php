<section>
    <header class="card-head">
        <h2>Excluir conta</h2>
        <p>Ao excluir sua conta, todos os dados associados serão removidos permanentemente.</p>
    </header>

    <details class="danger-details">
        <summary class="btn btn-outline-danger">Excluir minha conta</summary>

        <form method="post" action="{{ route('profile.destroy') }}" class="danger-form">
            @csrf
            @method('delete')

            <p>Digite sua senha para confirmar a exclusão permanente.</p>

            <div class="field">
                <label for="delete_password">Senha</label>
                <input id="delete_password" name="password" type="password" placeholder="••••••••">
                @if ($errors->userDeletion->has('password'))
                    <small class="field-error">{{ $errors->userDeletion->first('password') }}</small>
                @endif
            </div>

            <button class="btn btn-danger" type="submit">Confirmar exclusão</button>
        </form>
    </details>
</section>
