@extends('layouts.app')
@section('title', 'Painel Administrativo')

@section('content')
<main class="container">
    <section class="hero">
        <h1 class="script-lg">Painel Administrativo</h1>
        <h2 class="script-md">Controle do Leilão e Configurações</h2>
        <p class="muted">Inicie ou encerre rodadas ao vivo, ajuste o cronômetro e gerencie prêmios, itens do chá e administradores.</p>
    </section>

    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-err">{{ $errors->first() }}</div>
    @endif

    <div class="admin-actions" style="margin-bottom:20px">
        <a href="{{ route('admin.prizes.index') }}" class="btn btn--dark btn--sm">🏆 Gerenciar Prêmios</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn--outline btn--sm">👑 Administradores</a>
    </div>

    {{-- Controle de Rodadas --}}
    <section class="panel" style="margin-bottom:20px">
        <h3 class="panel__title">⏱️ Controle de Rodadas (Prêmios do Leilão)</h3>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Ordem</th>
                        <th>Prêmio</th>
                        <th>Lance Inicial</th>
                        <th>Status</th>
                        <th>Vencedor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prizes as $prize)
                        <tr>
                            <td><strong>#{{ $prize->display_order }}</strong></td>
                            <td>{{ $prize->name }}</td>
                            <td>{{ number_format((float) $prize->initial_value, 0, ',', '.') }} Coins</td>
                            <td>
                                <span class="badge {{ $prize->status === 'active' ? 'is-live' : ($prize->status === 'finished' ? 'is-won' : '') }}">
                                    {{ $prize->status === 'active' ? 'Ao vivo' : ($prize->status === 'finished' ? 'Finalizado' : 'Pendente') }}
                                </span>
                            </td>
                            <td>{{ $prize->winner?->name ?? '—' }}</td>
                            <td>
                                <div class="admin-actions">
                                    @if ($prize->status !== 'active')
                                        <form method="POST" action="{{ route('admin.rounds.start', $prize->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn--dark btn--sm">▶ Iniciar</button>
                                        </form>
                                    @endif
                                    @if ($prize->status === 'active')
                                        <form method="POST" action="{{ route('admin.rounds.finish', $prize->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn--gold btn--sm">⏹ Encerrar</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.prizes.edit', $prize->id) }}" class="btn btn--outline btn--sm">Editar</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="muted">Nenhum prêmio cadastrado ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid grid--2">
        {{-- Tempo do Cronômetro --}}
        <section class="panel">
            <h3 class="panel__title">⏳ Tempo Padrão da Rodada</h3>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="field">
                @csrf
                <label for="timer_seconds">Duração em segundos (ex.: 60 = 1 minuto)</label>
                <input type="number" id="timer_seconds" name="timer_seconds" value="{{ old('timer_seconds', $timerSeconds) }}" min="10" max="3600" required>
                <button type="submit" class="btn btn--dark btn--block">Salvar Tempo</button>
            </form>
        </section>

        {{-- Tabela de Itens do Chá (AJAX sem reload + edição inline) --}}
        <section class="panel" id="admin-gift-items">
            <h3 class="panel__title">🧺 Itens do Chá de Bebê (Coins)</h3>
            <form method="POST" action="{{ route('admin.gift-items.store') }}" class="field" id="gift-item-form" style="margin-bottom:20px">
                @csrf
                <label for="item_name">Nome do item físico</label>
                <input type="text" id="item_name" name="name" placeholder="Ex.: Pacote de Fraldas" required>

                <label for="virtual_value">Valor em Coins</label>
                <input type="number" id="virtual_value" name="virtual_value" min="1" max="9999" placeholder="Ex.: 500" required>

                <button type="submit" class="btn btn--gold btn--block">+ Adicionar Item</button>
            </form>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="gift-items-tbody">
                    @foreach ($giftItems as $item)
                        <tr data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-value="{{ (float) $item->virtual_value }}"
                            data-update-url="{{ route('admin.gift-items.update', $item->id) }}"
                            data-delete-url="{{ route('admin.gift-items.destroy', $item->id) }}">
                            <td class="gi-name">{{ $item->name }}</td>
                            <td class="gi-value"><b>{{ number_format((float) $item->virtual_value, 0, ',', '.') }} Coins</b></td>
                            <td>
                                <div class="admin-actions">
                                    <button type="button" class="btn btn--outline btn--sm" data-gi-edit>Editar</button>
                                    <button type="button" class="btn btn--danger btn--sm" data-gi-delete>Excluir</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
</main>
@endsection