@extends('layouts.admin')

@section('title', 'Editar disco — Painel SULCO.')
@section('heading', 'Editar disco')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Editar disco</h1>
        <p>{{ $product->title }} — {{ $product->artist }}</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.products.index') }}"><x-icon name="left" :size="16" /> Voltar</a>
</div>

<div class="admin-panel">
    @include('admin.products._form', ['product' => $product])
</div>
@endsection
