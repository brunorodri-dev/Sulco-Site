@extends('layouts.admin')

@section('title', 'Editar categoria — Painel SULCO.')
@section('heading', 'Editar categoria')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Editar categoria</h1>
        <p>{{ $category->name }}</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.categories.index') }}"><x-icon name="left" :size="16" /> Voltar</a>
</div>

<div class="admin-panel">
    @include('admin.categories._form', ['category' => $category])
</div>
@endsection
