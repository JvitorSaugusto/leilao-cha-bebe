@extends('layouts.app')
@section('title', 'Meus Itens')

@section('content')
<main class="container" id="itens-page" data-save-url="{{ route('itens.salvar') }}">
    <section class="hero">
        @include('partials.goose', ['class' => 'goose goose--hero'])
        <h1 class="script-lg">Meus itens</h1>
        <h2 class="script-md">O que você trouxe para o chá</h2>
        <p class="muted">Marque os itens que você trouxe. Cada item soma Coins na sua carteira para usar nos lances do leilão.</p>
        @include('partials.mini-line')
    </section>

    <div class="grid grid--3">
        <section class="panel">
            <h3 class="panel__title">🧺 Itens do chá</h3>
            <ul class="items">
                @foreach ($itens as $item)
                    <li class="item" data-id="{{ $item['id'] }}" data-price="{{ $item['preco'] }}">
                        <div>
                            <strong>{{ $item['icone'] }} {{ $item['nome'] }}</strong>
                            <small>{{ number_format($item['preco'], 0, ',', '.') }} Coins cada</small>
                        </div>
                        <div class="stepper">
                            <button type="button" class="round" data-step="-1" aria-label="Diminuir">−</button>
                            <output>{{ $item['qtd'] ?? 0 }}</output>
                            <button type="button" class="round" data-step="1" aria-label="Aumentar">+</button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="wallet" data-spent="{{ $gastos ?? 0 }}">
            <h3 class="script-md gold">Minha carteira</h3>
            <p class="eyebrow eyebrow--light">Saldo na carteira</p>
            <p class="wallet__big"><span id="w-available-big">{{ number_format((float) auth()->user()->balance, 0, ',', '.') }}</span> Coins</p>
            <dl>
                <div><dt>Total dos itens</dt><dd id="w-total">0</dd></div>
                <div><dt>Prêmios arrematados</dt><dd>− <span id="w-spent">{{ number_format((float) ($gastos ?? 0), 0, ',', '.') }}</span></dd></div>
                <div><dt>Saldo disponível</dt><dd id="w-available">{{ number_format((float) auth()->user()->balance, 0, ',', '.') }}</dd></div>
            </dl>
        </section>

        <section class="panel">
            <h3 class="panel__title">Como funciona</h3>
            <p class="muted">O saldo é creditado na hora, conforme os itens marcados. Nos lances, nada é descontado enquanto a rodada está aberta — o débito só acontece quando o cronômetro zera e você é o vencedor do prêmio.</p>
            <a href="{{ route('leilao') }}" class="btn btn--gold btn--block">Ir para o leilão →</a>
        </section>
    </div>
</main>
<div class="toast toast--bottom" id="welcome-toast">Bem-vindo(a) ao leilão!</div>
@endsection