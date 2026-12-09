@extends('layouts.admin')

@section('title', 'Novo disco — Painel SULCO.')
@section('heading', 'Novo disco')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Novo disco</h1>
        <p>Cadastre um título no acervo.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.products.index') }}"><x-icon name="left" :size="16" /> Voltar</a>
</div>

<div class="admin-panel">
    @include('admin.products._form', ['product' => null])
</div>
@endsection
