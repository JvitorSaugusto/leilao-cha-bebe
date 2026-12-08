<header class="topbar">
    <div class="topbar__inner">
        @auth
            <nav class="tabs">
                <a href="{{ route('leilao') }}" class="tab {{ request()->routeIs('leilao') ? 'is-active' : '' }}">Leilão</a>
                <a href="{{ route('itens') }}" class="tab {{ request()->routeIs('itens') ? 'is-active' : '' }}">Meus Itens</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.settings.index') }}" class="tab {{ request()->routeIs('admin.*') ? 'is-active' : '' }}">Painel Admin</a>
                @endif
            </nav>
            <div class="userbox">
                <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="username">{{ auth()->user()->name }}</span>
                <span class="coins-pill"><i class="coin"></i><span data-wallet-balance>{{ number_format((float) auth()->user()->balance, 0, ',', '.') }}</span> Coins</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="link-btn">Sair</button>
                </form>
            </div>
        @else
            <a href="{{ route('home') }}" class="brand">
                <span class="brand__logo">
                    <svg viewBox="0 0 40 40" width="40" height="40"><circle cx="20" cy="20" r="20" fill="#5c7c5e"/><circle cx="20" cy="21" r="10" fill="#fff4e0"/><circle cx="16.5" cy="20" r="1.2" fill="#5c7c5e"/><circle cx="23.5" cy="20" r="1.2" fill="#5c7c5e"/><path d="M17 24q3 2.5 6 0" stroke="#d9867a" fill="none" stroke-width="1.3" stroke-linecap="round"/></svg>
                </span>
                Chá &amp; Lance
            </a>
            <a href="{{ route('login') }}" class="btn btn--sm btn--dark">Entrar</a>
        @endauth
    </div>
</header>
@include('partials.clothesline')