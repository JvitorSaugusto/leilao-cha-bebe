@extends('layouts.app')
@section('title', 'Detalhes do Administrador')

@section('content')
<main class="container">
    <section class="panel" style="max-width:600px;margin:0 auto">
        <h1 class="script-md" style="margin-bottom:18px">Administrador</h1>
        <p style="margin-bottom:10px"><strong>ID:</strong> {{ $user->id }}</p>
        <p style="margin-bottom:10px"><strong>Nome:</strong> {{ $user->name }}</p>
        <p style="margin-bottom:20px"><strong>E-mail:</strong> {{ $user->email }}</p>

        <div class="admin-actions">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn--dark btn--sm">Editar</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn--outline btn--sm">Voltar</a>
        </div>
    </section>
</main>
@endsection