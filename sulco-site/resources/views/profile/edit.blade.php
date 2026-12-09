@extends('layouts.app')

@section('title', 'SULCO. — Minha conta')

@section('content')
<main class="inner-page">
    <x-page-title kicker="Minha conta" title="SEU <em>PERFIL.</em>" />

    <div class="profile-grid">
        <section class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="profile-card">
            @include('profile.partials.update-password-form')
        </section>

        <section class="profile-card danger-zone">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</main>
@endsection
