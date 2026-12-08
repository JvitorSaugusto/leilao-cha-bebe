@extends('layouts.app')
@section('title', 'Administradores')

@section('content')
<main class="container">
    <section class="hero">
        <h1 class="script-lg">Super Usuários</h1>
        <p class="muted">Gerencie os administradores que podem controlar as rodadas e configurações do leilão.</p>
    </section>

    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert-err">{{ session('error') }}</div>
    @endif

    <div class="admin-actions" style="margin-bottom:20px">
        <a href="{{ route('admin.users.create') }}" class="btn btn--dark btn--sm">+ Novo Administrador</a>
        <a href="{{ route('admin.settings.index') }}" class="btn btn--outline btn--sm">← Voltar ao Painel</a>
    </div>

    <section class="panel" style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admins as $admin)
                    <tr>
                        <td><strong>{{ $admin->name }}</strong></td>
                        <td>{{ $admin->email }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.users.show', $admin->id) }}" class="btn btn--outline btn--sm">Ver</a>
                                <a href="{{ route('admin.users.edit', $admin->id) }}" class="btn btn--outline btn--sm">Editar</a>
                                <form action="{{ route('admin.users.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Excluir este administrador?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger btn--sm">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Nenhum administrador cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>
@endsection