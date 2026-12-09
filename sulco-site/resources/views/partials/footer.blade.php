<footer class="site-footer">
    <a class="brand inverse" href="{{ route('home') }}">SULCO<span>.</span></a>
    <p>Discos que ficam. Histórias que giram.</p>
    <div>
        <a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('login') }}">Área administrativa</a>
        <span>© {{ now()->year }} SULCO</span>
    </div>
</footer>
