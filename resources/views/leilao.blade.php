@extends('layouts.app')
@section('title', 'Leilão')

@section('content')
<main class="container" id="leilao-page"
      data-state-url="{{ route('leilao.estado') }}"
      data-bid-url="{{ route('leilao.lance') }}"
      data-balance="{{ (float) auth()->user()->balance }}">
    <section class="hero">
        <svg class="balloon--hero" viewBox="0 0 60 110" width="64" aria-hidden="true">
            <path d="M30 4C12 4 3 20 6 36c3 14 14 26 24 30 10-4 21-16 24-30C57 20 48 4 30 4z" fill="#a8c3a0" stroke="#5c7c5e" stroke-width="2"/>
            <path d="M30 4C22 14 22 52 30 66 38 52 38 14 30 4z" fill="#c9dcc3" stroke="#5c7c5e" stroke-width="1.5"/>
            <circle cx="30" cy="30" r="5" fill="#fffbef"/><circle cx="30" cy="30" r="2" fill="#c79a3b"/>
            <path d="M24 68l-4 18M36 68l4 18" stroke="#5c7c5e" stroke-width="1.5"/>
            <rect x="21" y="86" width="18" height="14" rx="3" fill="#c79a3b" stroke="#8a6a22" stroke-width="1.5"/>
        </svg>
        <h1 class="script-lg">Sala do leilão</h1>
        <h2 class="script-md">Leilão ao vivo</h2>
        <p class="muted"><span id="round-status">Nenhuma rodada iniciada</span> • Atualiza automaticamente a cada 2 segundos.</p>
        @include('partials.mini-line')
    </section>

    <div class="grid grid--3">
        {{-- Prêmio da vez --}}
        <section class="panel panel--prize">
            <div class="prize__top">
                <span class="badge" id="prize-badge">Aguardando início</span>
                <span class="prize__balance">Disponível: <b><span id="my-balance">{{ number_format((float) auth()->user()->balance, 0, ',', '.') }}</span> Coins</b></span>
            </div>
            <p class="reserved-note" id="reserved-note" hidden></p>

            <div class="prize__img gingham" id="prize-icon">
                @if (!empty($premioAtual?->photo_path))
                    <img src="{{ asset('storage/' . $premioAtual->photo_path) }}" alt="{{ $premioAtual->name }}">
                @else
                    🎁
                @endif
            </div>
            <p class="eyebrow eyebrow--center">Prêmio da vez</p>
            <h3 class="script-md center" id="prize-name">{{ $premioAtual->name ?? 'Aguardando prêmio' }}</h3>

            <div class="timer"><span class="timer__icon">🕐</span><span id="timer">01:00</span></div>

            <p class="eyebrow eyebrow--center muted">Maior lance atual</p>
            <p class="top-bid"><span id="top-bid">{{ number_format((float) ($premioAtual->initial_value ?? 0), 0, ',', '.') }}</span> Coins</p>
            <p class="muted center" id="top-bidder">Nenhum lance ainda</p>

            <div class="bid-quick">
                <button type="button" class="btn btn--outline" data-inc="10">+10</button>
                <button type="button" class="btn btn--outline" data-inc="50">+50</button>
                <button type="button" class="btn btn--outline" data-inc="100">+100</button>
            </div>
            <div class="bid-custom">
                <input type="number" id="bid-value" min="1" placeholder="Outro valor de lance">
                <button type="button" id="bid-send" class="btn btn--gold">Dar lance</button>
            </div>
        </section>

        {{-- Lances --}}
        <section class="panel">
            <h3 class="panel__title">📋 Lances da rodada</h3>
            <ul class="bids" id="bids"><li class="muted">Nenhum lance ainda.</li></ul>
        </section>

        {{-- Prêmios --}}
        <section class="panel">
            <h3 class="panel__title">🏆 Prêmios</h3>
            <ul class="prizes" id="prizes">
                @foreach ($premios as $p)
                    <li data-id="{{ $p['id'] }}">
                        <span>{{ $p['icone'] }} {{ $p['nome'] }}</span>
                        <span class="badge {{ $p['status'] === 'active' ? 'is-live' : ($p['status'] === 'finished' ? 'is-won' : '') }}">
                            {{ $p['status'] === 'active' ? 'Ao vivo' : ($p['status'] === 'finished' ? 'Encerrado' : 'Aguardando') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</main>
@endsection