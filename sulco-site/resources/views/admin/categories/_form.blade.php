@php($isEdit = (bool) $category?->exists)

<form method="POST"
      action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      class="admin-form">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name', $category?->name) }}" required>
            @error('name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="code">Código</label>
            <input id="code" name="code" type="text" maxlength="8" placeholder="MPB, JAZZ..." value="{{ old('code', $category?->code) }}" required>
            @error('code')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="color">Cor</label>
            <input id="color" name="color" type="color" value="{{ old('color', $category?->color ?? '#ff6a00') }}" required>
            @error('color')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="sort_order">Ordem</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category?->sort_order ?? 0) }}" required>
            @error('sort_order')<small class="field-error">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Salvar alterações' : 'Cadastrar categoria' }}</button>
        <a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Cancelar</a>
    </div>
</form>
