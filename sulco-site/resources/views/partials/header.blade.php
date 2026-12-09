<header class="site-header {{ request()->routeIs('home') ? '' : 'header-solid' }}">
    <a class="brand" href="{{ route('home') }}" aria-label="SULCO início">SULCO<span>.</span></a>
    <nav class="nav-links" aria-label="Navegação principal">
        <a href="{{ route('home') }}">Início</a>
        <a href="{{ route('catalog') }}">Discos</a>
        <a href="{{ route('home') }}#categorias">Categorias</a>
        <a href="{{ auth()->check() ? route('orders.index') : route('login') }}">Meus pedidos</a>
    </nav>
    <div class="header-actions">
        @auth
            <a class="account-link" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('profile.edit') }}">
                <x-icon name="user" />
                <span>{{ explode(' ', auth()->user()->name)[0] }}</span>
            </a>
        @else
            <a class="account-link" href="{{ route('login') }}">
                <x-icon name="user" />
                <span>Entrar</span>
            </a>
        @endauth
        <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Carrinho, {{ $cartCount }} itens">
            <x-icon name="bag" />
            <span class="cart-count">{{ $cartCount }}</span>
        </a>
        <button class="mobile-menu" type="button" aria-label="Abrir menu" aria-expanded="false"><x-icon name="menu" :size="22" /></button>
    </div>
</header>
