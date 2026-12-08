@extends('layouts.app')
@section('title', 'Gerenciar Prêmios')

@section('content')
<main class="container">
    <section class="hero">
        <h1 class="script-lg">Prêmios do Leilão</h1>
        <p class="muted">Cadastre os prêmios, fotos, valores iniciais e ordem de entrada no leilão.</p>
    </section>

    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif

    <div class="admin-actions" style="margin-bottom:20px">
        <a href="{{ route('admin.prizes.create') }}" class="btn btn--dark btn--sm">+ Novo Prêmio</a>
        <a href="{{ route('admin.settings.index') }}" class="btn btn--outline btn--sm">← Voltar ao Painel</a>
    </div>

    <section class="panel" style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ordem</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Lance Inicial</th>
                    <th>Status</th>
                    <th>Vencedor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prizes as $prize)
                    <tr>
                        <td>#{{ $prize->display_order }}</td>
                        <td>
                            @if ($prize->photo_path)
                                <img src="{{ asset('storage/' . $prize->photo_path) }}" class="thumb" alt="{{ $prize->name }}">
                            @else
                                🎁
                            @endif
                        </td>
                        <td><strong>{{ $prize->name }}</strong></td>
                        <td>{{ number_format((float) $prize->initial_value, 0, ',', '.') }} Coins</td>
                        <td><span class="badge">{{ $prize->status }}</span></td>
                        <td>{{ $prize->winner?->name ?? '—' }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.prizes.edit', $prize->id) }}" class="btn btn--outline btn--sm">Editar</a>
                                <form action="{{ route('admin.prizes.destroy', $prize->id) }}" method="POST" onsubmit="return confirm('Excluir este prêmio?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted">Nenhum prêmio cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>
@endsection