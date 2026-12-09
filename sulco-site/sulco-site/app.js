const products = [
  { id: 1, title: 'Clube da Esquina', artist: 'Milton Nascimento & Lô Borges', genre: 'MPB', price: 189.9, year: 1972, colors: ['#f8ce74', '#ff6a00', '#9f2c00'], badge: 'Essencial', stock: 12 },
  { id: 2, title: 'Kind of Blue', artist: 'Miles Davis', genre: 'Jazz', price: 159.9, year: 1959, colors: ['#98def6', '#197aa8', '#063852'], badge: 'Importado', stock: 8 },
  { id: 3, title: 'Transa', artist: 'Caetano Veloso', genre: 'MPB', price: 139.9, year: 1972, colors: ['#ffe178', '#d89800', '#5c3f00'], stock: 16 },
  { id: 4, title: 'The Dark Side of the Moon', artist: 'Pink Floyd', genre: 'Rock', price: 219.9, year: 1973, colors: ['#cf9bff', '#7a32b7', '#2b0c42'], badge: 'Últimas unidades', stock: 3 },
  { id: 5, title: 'Sobrevivendo no Inferno', artist: 'Racionais MC’s', genre: 'Hip-hop', price: 179.9, year: 1997, colors: ['#ff8a7e', '#c23429', '#52120e'], stock: 9 },
  { id: 6, title: 'Nevermind', artist: 'Nirvana', genre: 'Grunge', price: 169.9, year: 1991, colors: ['#7ddfd3', '#147c73', '#073d38'], stock: 11 },
];

const categories = [
  { name: 'MPB', code: 'BR', count: 286, color: '#ff6a00' },
  { name: 'Jazz', code: 'JZ', count: 194, color: '#3291b4' },
  { name: 'Rock', code: 'RK', count: 431, color: '#9d5acb' },
  { name: 'Hip-hop', code: 'HH', count: 128, color: '#d8483a' },
];

const slides = [
  { title: 'CLUBE DA<br>ESQUINA', product: 1, label: 'EDIÇÃO DA SEMANA' },
  { title: 'KIND OF<br>BLUE', product: 2, label: 'CLÁSSICO ESSENCIAL' },
  { title: 'DARK SIDE<br>OF THE MOON', product: 4, label: 'PRENSAGEM ESPECIAL' },
  { title: 'SOBREVIVENDO<br>NO INFERNO', product: 5, label: 'BRASIL EM VINIL' },
];

const load = (key, fallback) => {
  try { return JSON.parse(localStorage.getItem(key)) ?? fallback; }
  catch { return fallback; }
};

const state = {
  page: 'home',
  cart: load('sulco-cart', [{ id: 1, quantity: 1 }, { id: 2, quantity: 1 }]),
  activeSlide: 0,
  category: 'Todos',
  adminTab: 'overview',
  checkoutStep: 1,
  checkout: load('sulco-checkout', {}),
  user: load('sulco-user', null),
  order: load('sulco-order', null),
};

const root = document.querySelector('#app');
const money = value => value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
const productById = id => products.find(product => product.id === Number(id));
const cartLines = () => state.cart.map(line => ({ ...line, product: productById(line.id) })).filter(line => line.product);
const cartCount = () => cartLines().reduce((sum, line) => sum + line.quantity, 0);
const subtotal = () => cartLines().reduce((sum, line) => sum + line.product.price * line.quantity, 0);
const shipping = () => subtotal() === 0 || subtotal() >= 299 ? 0 : 19.9;
const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));

function persist() {
  localStorage.setItem('sulco-cart', JSON.stringify(state.cart));
  localStorage.setItem('sulco-user', JSON.stringify(state.user));
  localStorage.setItem('sulco-order', JSON.stringify(state.order));
  localStorage.setItem('sulco-checkout', JSON.stringify(state.checkout));
}

function icon(name, size = 20) {
  const paths = {
    bag: '<path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>',
    user: '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    arrow: '<path d="M5 12h14"/><path d="m14 7 5 5-5 5"/>',
    left: '<path d="M19 12H5"/><path d="m10 17-5-5 5-5"/>',
    plus: '<path d="M12 5v14M5 12h14"/>',
    minus: '<path d="M5 12h14"/>',
    check: '<path d="m5 12 4 4L19 6"/>',
    close: '<path d="m6 6 12 12M18 6 6 18"/>',
    disc: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',
    box: '<path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="M4 7v10l8 4 8-4V7M12 11v10"/>',
    grid: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    tag: '<path d="M20 13 13 20 4 11V4h7l9 9Z"/><circle cx="8.5" cy="8.5" r="1"/>',
    users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    orders: '<path d="M6 3h12v18H6z"/><path d="M9 7h6M9 11h6M9 15h4"/>',
  };
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name] || paths.disc}</svg>`;
}

function vinyl(product, large = false) {
  const colors = product.colors || ['#f8ce74', '#ff6a00', '#9f2c00'];
  const grooves = Array.from({ length: 12 }, (_, index) => `<i style="inset:${9 + index * 3.4}%"></i>`).join('');
  return `<div class="vinyl-wrap ${large ? 'vinyl-large' : ''}" style="--vinyl-a:${colors[0]};--vinyl-b:${colors[1]};--vinyl-c:${colors[2]}"><div class="record-disc">${grooves}<span class="record-label"><b>SULCO</b><small>33⅓ RPM</small></span><span class="record-hole"></span></div></div>`;
}

function button(label, action, variant = 'primary', extra = '') {
  return `<button class="btn btn-${variant} ${extra}" data-action="${action}">${label}</button>`;
}

function header() {
  const active = state.page === 'home' ? '' : 'header-solid';
  return `<header class="site-header ${active}">
    <button class="brand" data-action="home" aria-label="SULCO início">SULCO<span>.</span></button>
    <nav class="nav-links" aria-label="Navegação principal">
      <button data-action="home">Início</button><button data-action="scroll" data-target="destaques">Discos</button><button data-action="scroll" data-target="categorias">Categorias</button><button data-action="tracking">Meus pedidos</button>
    </nav>
    <div class="header-actions"><button class="account-link" data-action="login">${icon('user')}<span>${state.user?.name ? escapeHtml(state.user.name.split(' ')[0]) : 'Entrar'}</span></button><button class="cart-link" data-action="cart" aria-label="Carrinho, ${cartCount()} itens">${icon('bag')}<span class="cart-count">${cartCount()}</span></button><button class="mobile-menu" data-action="menu" aria-label="Abrir menu">☰</button></div>
  </header>`;
}

function homePage() {
  const slide = slides[state.activeSlide];
  const featured = productById(slide.product);
  const filtered = state.category === 'Todos' ? products : products.filter(product => product.genre.toLowerCase() === state.category.toLowerCase());
  return `<main>
    <section class="hero">
      <div class="hero-light">
        <span class="eyebrow dark">Desde 2011 · São Paulo</span>
        <h1>SOM QUE<br>DEIXA <em>MARCA.</em></h1>
        <p>Curadoria de vinis para quem não escuta música pela metade. Clássicos, raridades e novas prensagens em um só giro.</p>
        <div class="hero-actions">${button('Explorar discos '+icon('arrow',18), 'scroll:destaques')}<button class="text-link" data-action="scroll" data-target="manifesto">Conheça a SULCO</button></div>
        <div class="hero-stats"><div><strong>2k+</strong><span>títulos no acervo</span></div><div><strong>48h</strong><span>para despacho</span></div><div><strong>4.9</strong><span>avaliação média</span></div></div>
      </div>
      <div class="hero-dark">
        <div class="hero-copy"><span>${slide.label}</span><strong>${slide.title}</strong><small>${featured.artist}</small></div>
        <div class="hero-disc" data-slide-product="${featured.id}"><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span>${vinyl(featured, true)}</div>
        <div class="hero-price"><span>A partir de</span><strong>${money(featured.price)}</strong></div>
        <button class="round-add" data-action="add" data-id="${featured.id}" aria-label="Adicionar ${featured.title}">${icon('plus', 25)}</button>
        <div class="slide-control"><button data-action="slide-prev" aria-label="Disco anterior">${icon('left',17)}</button><div class="slide-dots">${slides.map((_, i) => `<button class="slide-dot ${i === state.activeSlide ? 'selected' : ''}" data-action="slide" data-index="${i}" aria-label="Slide ${i+1}"></button>`).join('')}</div><button data-action="slide-next" aria-label="Próximo disco">${icon('arrow',17)}</button></div>
      </div>
    </section>
    <div class="trust-strip"><span>COMPRA 100% SEGURA</span><i></i><span>EMBALAGEM REFORÇADA</span><i></i><span>CURADORIA ESPECIALIZADA</span><i></i><span>ENVIO PARA TODO O BRASIL</span></div>
    <section class="section category-section" id="categorias"><div class="section-heading"><div><span class="eyebrow">Encontre seu ritmo</span><h2>POR ONDE<br>VOCÊ QUER <em>COMEÇAR?</em></h2></div><p>Dos pilares da música brasileira aos discos que mudaram o som do mundo.</p></div><div class="category-grid">${categories.map((category, index) => `<button class="category-card" style="--cat-color:${category.color}" data-action="category" data-category="${category.name}"><span class="category-index">0${index+1}</span>${vinyl(products[index])}<div><small>${category.code} / ${category.count} títulos</small><strong>${category.name}</strong></div><span class="category-arrow">${icon('arrow')}</span></button>`).join('')}</div></section>
    <section class="section dark-section" id="destaques"><div class="section-heading light"><div><span class="eyebrow">Na vitrola agora</span><h2>DISCOS EM<br><em>DESTAQUE.</em></h2></div><p>Uma seleção que atravessa décadas, gêneros e fronteiras. Escolhidos à mão pela nossa equipe.</p></div><div class="catalog-filter"><button class="filter-chip ${state.category==='Todos'?'active':''}" data-action="category" data-category="Todos">Todos</button>${categories.map(category => `<button class="filter-chip ${state.category===category.name?'active':''}" data-action="category" data-category="${category.name}">${category.name}</button>`).join('')}</div><div class="product-grid">${filtered.map(productCard).join('')}</div><div class="center-action">${button('Ver catálogo completo '+icon('arrow',18), 'catalog', 'outline')}</div></section>
    <section class="manifesto section" id="manifesto"><div class="manifesto-number">33⅓</div><div class="manifesto-copy"><span class="eyebrow">Nosso manifesto</span><h2>NÃO É SÓ<br>MÚSICA. É <em>RITUAL.</em></h2><p>Abaixar a agulha. Ouvir o chiado. Virar o lado. A SULCO existe para preservar a experiência de ouvir um álbum inteiro — como ele foi pensado.</p>${button('Nossa história '+icon('arrow',18), 'about', 'dark')}</div><div class="manifesto-art">${vinyl(products[4], true)}</div></section>
    <section class="newsletter"><div><span class="eyebrow">Fique no giro</span><h2>NOVIDADES<br>DIRETO DO <em>SULCO.</em></h2></div><form data-form="newsletter"><p>Lançamentos, reposições e histórias que merecem ser ouvidas.</p><label><span>Seu melhor e-mail</span><input name="email" type="email" placeholder="voce@email.com" required><button aria-label="Cadastrar e-mail">${icon('arrow')}</button></label></form></section>
    ${footer()}
  </main>`;
}

function productCard(product) {
  return `<article class="product-card"><div class="product-art">${product.badge ? `<span class="product-badge">${product.badge}</span>` : ''}${vinyl(product)}<span class="record-shadow"></span></div><div class="product-meta"><span>${product.genre} · ${product.year}</span><h3>${product.title}</h3><p>${product.artist}</p><div class="product-bottom"><strong>${money(product.price)}</strong><button data-action="add" data-id="${product.id}" aria-label="Adicionar ${product.title} ao carrinho">${icon('plus',18)}<span>Adicionar</span></button></div></div></article>`;
}

function footer() {
  return `<footer class="site-footer"><button class="brand inverse" data-action="home">SULCO<span>.</span></button><p>Discos que ficam. Histórias que giram.</p><div><button data-action="admin">Área administrativa</button><span>© 2026 SULCO</span></div></footer>`;
}

function pageTitle(kicker, title, count = '') {
  return `<div class="page-title"><span class="eyebrow">${kicker}</span><h1>${title}</h1>${count ? `<span class="title-count">${count}</span>` : ''}</div>`;
}

function orderSummary(actionLabel, action, compact = false) {
  return `<aside class="order-summary ${compact?'compact':''}"><span class="eyebrow">Resumo do pedido</span><div class="summary-row"><span>Subtotal</span><strong>${money(subtotal())}</strong></div><div class="summary-row"><span>Entrega</span><strong>${shipping() === 0 ? 'Grátis' : money(shipping())}</strong></div>${shipping() > 0 ? '<p class="shipping-note">Frete grátis em pedidos acima de R$ 299</p>' : ''}<div class="summary-total"><span>Total</span><strong>${money(subtotal() + shipping())}</strong></div>${actionLabel ? button(actionLabel+' '+icon('arrow',18), action, 'primary', 'full-button') : ''}<div class="secure-note">${icon('check',16)} Compra segura · embalagem reforçada</div></aside>`;
}

function cartPage() {
  const lines = cartLines();
  const quantity = cartCount().toString().padStart(2, '0');
  return `<main class="inner-page">${pageTitle('Sua seleção', 'SEU <em>CARRINHO.</em>', `${quantity} itens`)}${lines.length ? `<div class="cart-layout"><section class="cart-list"><div class="list-labels"><span>Produto</span><span>Quantidade</span><span>Total</span></div>${lines.map(({product, quantity}) => `<article class="cart-line"><div class="cart-product">${vinyl(product)}<div><small>${product.genre} · ${product.year}</small><h3>${product.title}</h3><p>${product.artist}</p><button data-action="remove" data-id="${product.id}">Remover</button></div></div><div class="quantity"><button data-action="quantity" data-id="${product.id}" data-delta="-1" aria-label="Diminuir">${icon('minus',15)}</button><span>${quantity.toString().padStart(2,'0')}</span><button data-action="quantity" data-id="${product.id}" data-delta="1" aria-label="Aumentar">${icon('plus',15)}</button></div><strong>${money(product.price*quantity)}</strong></article>`).join('')}<button class="continue-link" data-action="home">${icon('left',16)} Continuar comprando</button></section>${orderSummary('Ir para o checkout', 'checkout')}</div>` : `<section class="empty-state"><div>${icon('disc',54)}</div><h2>Seu toca-discos está esperando.</h2><p>Adicione alguns clássicos e volte para finalizar.</p>${button('Explorar discos '+icon('arrow'), 'home')}</section>`}</main>${footer()}`;
}

function authPage(register = false) {
  return `<main class="auth-page"><section class="auth-art"><button class="brand inverse" data-action="home">SULCO<span>.</span></button><div class="auth-disc">${vinyl(products[register ? 3 : 0], true)}</div><div class="auth-quote"><span>“</span><h2>A MÚSICA<br>LEMBRA QUEM<br>VOCÊ É.</h2><p>Volte para o seu acervo.</p></div></section><section class="auth-form"><button class="back-link" data-action="home">${icon('left',17)} Voltar para a loja</button><div class="form-wrap"><span class="eyebrow">${register?'Faça parte':'Que bom te ver'}</span><h1>${register?'CRIE SUA<br><em>CONTA.</em>':'BEM-VINDO<br><em>DE VOLTA.</em>'}</h1><p>${register?'Crie sua conta e comece sua coleção.':'Acesse seus pedidos, favoritos e recomendações.'}</p><form data-form="auth" data-register="${register}">${register?'<div class="field"><label for="name">Nome completo</label><input id="name" name="name" placeholder="Como podemos te chamar?" required></div>':''}<div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" placeholder="voce@email.com" required></div><div class="field"><label for="password">Senha</label><input id="password" name="password" type="password" placeholder="••••••••" minlength="6" required></div>${register?'<label class="terms"><input name="terms" type="checkbox" required> Li e aceito os termos de uso e a política de privacidade.</label>':'<div class="form-options"><label><input type="checkbox"> Lembrar de mim</label><button type="button" data-action="forgot">Esqueci minha senha</button></div>'}${button(register?'Criar minha conta '+icon('arrow',18):'Entrar na minha conta '+icon('arrow',18), 'submit', 'primary', 'full-button')}</form><div class="auth-switch">${register?'Já tem uma conta?':'Ainda não tem uma conta?'} <button data-action="${register?'login':'register'}">${register?'Entrar':'Cadastre-se'}</button></div></div></section></main>`;
}

function checkoutPage() {
  const steps = ['Endereço', 'Pagamento', 'Revisão'];
  const active = state.checkoutStep;
  const content = active === 1 ? `<div class="checkout-fields"><label>Nome completo<input name="name" autocomplete="name" required value="${escapeHtml(state.checkout.name || state.user?.name || '')}"></label><label>CEP<input name="zip" inputmode="numeric" placeholder="00000-000" required value="${escapeHtml(state.checkout.zip || '')}"></label><label>Endereço<input name="address" autocomplete="street-address" placeholder="Rua, número e complemento" required value="${escapeHtml(state.checkout.address || '')}"></label><div class="split-fields"><label>Cidade<input name="city" required value="${escapeHtml(state.checkout.city || '')}"></label><label>Estado<input name="region" maxlength="2" required value="${escapeHtml(state.checkout.region || '')}"></label></div></div>` : active === 2 ? `<div class="payment-options"><label><input type="radio" name="payment" value="credit" ${!state.checkout.payment || state.checkout.payment==='credit'?'checked':''}><span><strong>Cartão de crédito</strong><small>Até 3x sem juros</small></span></label><label><input type="radio" name="payment" value="pix" ${state.checkout.payment==='pix'?'checked':''}><span><strong>Pix</strong><small>Confirmação imediata</small></span></label><label><input type="radio" name="payment" value="boleto" ${state.checkout.payment==='boleto'?'checked':''}><span><strong>Boleto bancário</strong><small>Vencimento em 2 dias úteis</small></span></label></div>` : `<div class="review-card"><h3>Seus discos</h3>${cartLines().map(({product, quantity})=>`<div class="review-line"><span>${quantity} × ${product.title}</span><strong>${money(quantity*product.price)}</strong></div>`).join('')}<div class="review-address"><strong>Entrega</strong><p>${escapeHtml(state.checkout.name || state.user?.name || 'Cliente')}, ${escapeHtml(state.checkout.address || 'endereço informado')}, ${escapeHtml(state.checkout.city || '')} / ${escapeHtml(state.checkout.region || '')} · CEP ${escapeHtml(state.checkout.zip || '')}</p></div><div class="review-address"><strong>Pagamento</strong><p>${({credit:'Cartão de crédito',pix:'Pix',boleto:'Boleto bancário'})[state.checkout.payment] || 'Cartão de crédito'}</p></div></div>`;
  return `<main class="inner-page checkout-page">${pageTitle('Quase lá', 'FINALIZAR <em>COMPRA.</em>')}<div class="checkout-layout"><section class="checkout-main"><div class="checkout-steps">${steps.map((step,i)=>`<div class="checkout-step ${active===i+1?'active':''} ${active>i+1?'done':''}"><span>${active>i+1?icon('check',15):'0'+(i+1)}</span><b>${step}</b></div>`).join('')}</div><form data-form="checkout"><h2>${steps[active-1]}</h2>${content}<div class="checkout-actions">${active>1?'<button type="button" class="back-link" data-action="checkout-back">'+icon('left',16)+' Voltar</button>':''}${button(active===3?'Confirmar pedido '+icon('check',18):'Continuar '+icon('arrow',18), 'submit', 'primary')}</div></form></section>${orderSummary('', '')}</div></main>${footer()}`;
}

function successPage() {
  const order = state.order || { code: 'SLC-2026-001', total: subtotal() + shipping() };
  return `<main class="inner-page success-page"><section class="success-card"><div class="success-icon">${icon('check',34)}</div><span class="eyebrow">Seu pedido está confirmado</span><h1>AGULHA NO<br><em>DISCO.</em></h1><p>Obrigado por escolher a SULCO. Seu próximo ritual já está sendo preparado.</p><div class="order-code"><small>NÚMERO DO PEDIDO</small><strong>${escapeHtml(order.code)}</strong></div><div class="success-actions">${button('Acompanhar pedido '+icon('arrow',18),'tracking')}${button('Voltar para a loja','home','outline')}</div></section>${footer()}</main>`;
}

function trackingPage() {
  const order = state.order;
  return `<main class="inner-page tracking-page">${pageTitle('O caminho dos seus discos', 'ACOMPANHE <em>SEU PEDIDO.</em>')}${order ? `<section class="tracking-card"><div class="tracking-head"><div><span class="eyebrow">Pedido confirmado</span><h2>${escapeHtml(order.code)}</h2></div><span class="status-pill">Em preparação</span></div><p>Estamos preparando sua embalagem para que seus discos cheguem em perfeito estado.</p><div class="tracking-timeline"><div class="timeline-item done"><span>${icon('check',16)}</span><div><strong>Pedido confirmado</strong><small>Pagamento aprovado</small></div></div><div class="timeline-item active"><span>02</span><div><strong>Preparando seu pedido</strong><small>Embalagem reforçada em andamento</small></div></div><div class="timeline-item"><span>03</span><div><strong>Em trânsito</strong><small>Você receberá o código de rastreio</small></div></div><div class="timeline-item"><span>04</span><div><strong>Entregue</strong><small>Hora de girar o lado A</small></div></div></div></section>`:`<section class="empty-state"><div>${icon('box',54)}</div><h2>Nenhum pedido por aqui ainda.</h2><p>Quando sua coleção começar a girar, você poderá acompanhar tudo nesta página.</p>${button('Explorar discos '+icon('arrow'), 'home')}</section>`}</main>${footer()}`;
}

const adminTabs = [['overview','Visão geral','grid'],['products','Produtos','disc'],['categories','Categorias','tag'],['orders','Pedidos','orders'],['users','Clientes','users']];
function adminPage() {
  const nav = adminTabs.map(([id,label,ico])=>`<button class="admin-nav-item ${state.adminTab===id?'active':''}" data-action="admin-tab" data-tab="${id}">${icon(ico,18)}${label}</button>`).join('');
  const body = state.adminTab === 'overview' ? `<div class="admin-metrics"><article><span>Faturamento no mês</span><strong>R$ 24.890</strong><small class="positive">↑ 12,8% vs. mês passado</small></article><article><span>Pedidos</span><strong>${12+ (state.order ? 1:0)}</strong><small>Pedidos neste mês</small></article><article><span>Produtos ativos</span><strong>${products.length}</strong><small>Em 4 categorias</small></article><article><span>Clientes</span><strong>284</strong><small class="positive">↑ 8 novos esta semana</small></article></div><div class="admin-panel"><div class="admin-panel-head"><h2>Pedidos recentes</h2><button data-action="admin-tab" data-tab="orders">Ver todos ${icon('arrow',16)}</button></div>${ordersTable()}</div>` : state.adminTab === 'products' ? `<div class="admin-panel"><div class="admin-panel-head"><h2>Catálogo</h2><button class="btn btn-primary" data-action="add-product">+ Novo produto</button></div>${productsTable()}</div>` : state.adminTab === 'categories' ? `<div class="admin-panel"><div class="admin-panel-head"><h2>Categorias</h2><button class="btn btn-primary" data-action="add-category">+ Nova categoria</button></div><div class="admin-category-grid">${categories.map(category=>`<article><span style="color:${category.color}">${icon('tag',22)}</span><strong>${category.name}</strong><small>${category.count} títulos</small></article>`).join('')}</div></div>` : state.adminTab === 'orders' ? `<div class="admin-panel"><div class="admin-panel-head"><h2>Pedidos</h2><span class="status-pill">${12+(state.order?1:0)} no mês</span></div>${ordersTable()}</div>` : `<div class="admin-panel"><div class="admin-panel-head"><h2>Clientes</h2><input class="admin-search" placeholder="Buscar cliente"></div><div class="customer-row"><span>LM</span><div><strong>Luiza Martins</strong><small>luiza@email.com · 8 pedidos</small></div><b>Cliente fiel</b></div><div class="customer-row"><span>CA</span><div><strong>Caio Almeida</strong><small>caio@email.com · 3 pedidos</small></div><b>Cliente</b></div><div class="customer-row"><span>RF</span><div><strong>Renata Freire</strong><small>renata@email.com · 2 pedidos</small></div><b>Cliente</b></div></div>`;
  return `<main class="admin-shell"><aside class="admin-sidebar"><button class="brand inverse" data-action="home">SULCO<span>.</span></button><span class="eyebrow">Painel de controle</span>${nav}<button class="admin-back" data-action="home">${icon('left',16)} Voltar à loja</button></aside><section class="admin-content"><div class="admin-top"><div><span class="eyebrow">SULCO / ADMIN</span><h1>${adminTabs.find(tab=>tab[0]===state.adminTab)[1]}</h1></div><button class="account-link" data-action="home">${icon('user')} Loja</button></div>${body}</section></main>`;
}

function ordersTable() {
  const orderRow = state.order ? `<tr><td>${escapeHtml(state.order.code)}</td><td>${escapeHtml(state.user?.name || 'Cliente SULCO')}</td><td>${new Date().toLocaleDateString('pt-BR')}</td><td><span class="status-pill">Em preparação</span></td><td>${money(state.order.total)}</td></tr>` : '';
  return `<div class="table-scroll"><table><thead><tr><th>Pedido</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr></thead><tbody>${orderRow}<tr><td>#SLC-2026-084</td><td>Luiza Martins</td><td>04/12/2026</td><td><span class="status-pill">Enviado</span></td><td>R$ 349,80</td></tr><tr><td>#SLC-2026-083</td><td>Caio Almeida</td><td>03/12/2026</td><td><span class="status-pill delivered">Entregue</span></td><td>R$ 159,90</td></tr><tr><td>#SLC-2026-082</td><td>Renata Freire</td><td>02/12/2026</td><td><span class="status-pill delivered">Entregue</span></td><td>R$ 289,80</td></tr></tbody></table></div>`;
}

function productsTable() {
  return `<div class="table-scroll"><table><thead><tr><th>Disco</th><th>Gênero</th><th>Estoque</th><th>Preço</th><th></th></tr></thead><tbody>${products.map(product=>`<tr><td><div class="table-product">${vinyl(product)}<span><strong>${product.title}</strong><small>${product.artist}</small></span></div></td><td>${product.genre}</td><td>${product.stock} un.</td><td>${money(product.price)}</td><td><button class="table-action" data-action="edit-product" data-id="${product.id}">Editar</button></td></tr>`).join('')}</tbody></table></div>`;
}

function render() {
  persist();
  const content = ({
    home: homePage,
    cart: cartPage,
    login: () => authPage(false),
    register: () => authPage(true),
    checkout: checkoutPage,
    success: successPage,
    tracking: trackingPage,
    admin: adminPage,
  }[state.page] || homePage)();
  root.innerHTML = `${state.page === 'admin' ? '' : header()}${content}<div class="toast" role="status" aria-live="polite"></div>`;
}

function navigate(page) {
  state.page = page;
  state.checkoutStep = 1;
  window.scrollTo({ top: 0, behavior: 'smooth' });
  render();
}

function toast(message) {
  const node = document.querySelector('.toast');
  if (!node) return;
  node.textContent = message;
  node.classList.add('show');
  window.clearTimeout(toast.timer);
  toast.timer = window.setTimeout(() => node.classList.remove('show'), 2400);
}

function addToCart(id) {
  const line = state.cart.find(item => item.id === Number(id));
  if (line) line.quantity += 1;
  else state.cart.push({ id: Number(id), quantity: 1 });
  render();
  toast(`${productById(id).title} adicionado ao carrinho`);
}

function moveSlide(delta) {
  state.activeSlide = (state.activeSlide + delta + slides.length) % slides.length;
  render();
}

root.addEventListener('click', event => {
  const button = event.target.closest('[data-action]');
  if (!button) return;
  const action = button.dataset.action;
  if (action.startsWith('scroll:')) {
    document.getElementById(action.split(':')[1])?.scrollIntoView({ behavior: 'smooth' });
  } else if (action === 'scroll') {
    if (state.page !== 'home') navigate('home');
    requestAnimationFrame(() => document.getElementById(button.dataset.target)?.scrollIntoView({ behavior: 'smooth' }));
  } else if (['home','cart','login','register','checkout','success','tracking','admin'].includes(action)) {
    if (action === 'checkout' && !state.cart.length) { toast('Seu carrinho está vazio'); return; }
    navigate(action);
  } else if (action === 'add') addToCart(button.dataset.id);
  else if (action === 'quantity') {
    const line = state.cart.find(item => item.id === Number(button.dataset.id));
    if (line) line.quantity += Number(button.dataset.delta);
    state.cart = state.cart.filter(item => item.quantity > 0);
    render();
  } else if (action === 'remove') {
    state.cart = state.cart.filter(item => item.id !== Number(button.dataset.id));
    render(); toast('Disco removido do carrinho');
  } else if (action === 'slide-next') moveSlide(1);
  else if (action === 'slide-prev') moveSlide(-1);
  else if (action === 'slide') { state.activeSlide = Number(button.dataset.index); render(); }
  else if (action === 'category') {
    state.category = button.dataset.category;
    render();
    if (state.page === 'home' && button.closest('#categorias')) requestAnimationFrame(() => document.querySelector('#destaques')?.scrollIntoView({ behavior: 'smooth' }));
  } else if (action === 'catalog') { state.category = 'Todos'; render(); document.querySelector('#destaques')?.scrollIntoView({ behavior: 'smooth' }); }
  else if (action === 'admin-tab') { state.adminTab = button.dataset.tab; render(); }
  else if (action === 'checkout-back') { state.checkoutStep = Math.max(1, state.checkoutStep - 1); render(); }
  else if (action === 'forgot') toast('Enviaremos um link de recuperação para seu e-mail.');
  else if (action === 'about') toast('A SULCO existe para quem ouve cada lado até o fim.');
  else if (action === 'menu') document.querySelector('.nav-links')?.classList.toggle('menu-open');
  else if (action === 'add-product') toast('Cadastro de produto disponível no painel demonstrativo.');
  else if (action === 'add-category') toast('Nova categoria adicionada ao painel demonstrativo.');
  else if (action === 'edit-product') toast(`Produto ${productById(button.dataset.id)?.title} pronto para edição.`);
});

root.addEventListener('submit', event => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) return;
  event.preventDefault();
  const data = new FormData(form);
  if (form.dataset.form === 'newsletter') {
    toast('Você entrou para o giro. Até logo!'); form.reset();
  } else if (form.dataset.form === 'auth') {
    const name = String(data.get('name') || data.get('email')?.toString().split('@')[0] || 'Cliente SULCO');
    state.user = { name, email: String(data.get('email')) };
    persist(); toast('Bem-vindo à SULCO!'); navigate('home');
  } else if (form.dataset.form === 'checkout') {
    if (state.checkoutStep < 3) {
      if (state.checkoutStep === 1) {
        state.checkout = Object.fromEntries(['name','zip','address','city','region'].map(key => [key, String(data.get(key) || '')]));
        state.user = { ...(state.user || {}), name: state.checkout.name };
      } else state.checkout.payment = String(data.get('payment') || 'credit');
      state.checkoutStep += 1; render();
    } else {
      state.order = { code: `SLC-${new Date().getFullYear()}-${String(Date.now()).slice(-5)}`, total: subtotal() + shipping(), items: cartLines() };
      state.cart = []; state.checkoutStep = 1; persist(); navigate('success');
    }
  }
});

render();
window.setInterval(() => {
  if (state.page === 'home') { state.activeSlide = (state.activeSlide + 1) % slides.length; render(); }
}, 6000);
