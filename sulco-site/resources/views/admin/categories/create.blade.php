@extends('layouts.admin')

@section('title', 'Nova categoria — Painel SULCO.')
@section('heading', 'Nova categoria')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Nova categoria</h1>
        <p>Adicione um novo estilo ao catálogo.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.categories.index') }}"><x-icon name="left" :size="16" /> Voltar</a>
</div>

<div class="admin-panel">
    @include('admin.categories._form', ['category' => null])
</div>
@endsection
