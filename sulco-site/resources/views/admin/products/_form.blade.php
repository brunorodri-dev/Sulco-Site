@php
    $palette = $product?->palette() ?? ['#f8ce74', '#ff6a00', '#9f2c00'];
    $isEdit = (bool) $product?->exists;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      class="admin-form">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="title">Título</label>
            <input id="title" name="title" type="text" value="{{ old('title', $product?->title) }}" required>
            @error('title')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="artist">Artista</label>
            <input id="artist" name="artist" type="text" value="{{ old('artist', $product?->artist) }}" required>
            @error('artist')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="category_id">Categoria</label>
            <select id="category_id" name="category_id" required>
                <option value="">Selecione</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="genre">Gênero</label>
            <input id="genre" name="genre" type="text" placeholder="MPB, Rock, Jazz..." value="{{ old('genre', $product?->genre) }}" required>
            @error('genre')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="price">Preço (R$)</label>
            <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product?->price) }}" required>
            @error('price')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="year">Ano</label>
            <input id="year" name="year" type="number" min="1900" max="{{ now()->year }}" value="{{ old('year', $product?->year ?? now()->year) }}" required>
            @error('year')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="stock">Estoque</label>
            <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product?->stock ?? 0) }}" required>
            @error('stock')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="badge">Selo <span class="label-hint">(opcional)</span></label>
            <input id="badge" name="badge" type="text" placeholder="Novo, Raro, Últimas unidades..." value="{{ old('badge', $product?->badge) }}">
            @error('badge')<small class="field-error">{{ $message }}</small>@enderror
        </div>
    </div>

    <fieldset class="color-fieldset">
        <legend>Paleta do disco</legend>
        <p>As três cores usadas na arte gerada do vinil.</p>
        <div class="color-grid">
            @for ($i = 0; $i < 3; $i++)
                <label class="color-input">
                    <span>Cor {{ $i + 1 }}</span>
                    <input type="color" name="colors[{{ $i }}]" value="{{ old('colors.'.$i, $palette[$i]) }}">
                </label>
            @endfor
        </div>
        @error('colors')<small class="field-error">{{ $message }}</small>@enderror
        @error('colors.*')<small class="field-error">{{ $message }}</small>@enderror
    </fieldset>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Salvar alterações' : 'Cadastrar disco' }}</button>
        <a class="btn btn-outline" href="{{ route('admin.products.index') }}">Cancelar</a>
    </div>
</form>
