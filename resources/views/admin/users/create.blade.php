@extends('layouts.app')
@section('title', 'Novo Administrador')

@section('content')
<main class="container">
    <section class="panel" style="max-width:600px;margin:0 auto">
        <h1 class="script-md" style="margin-bottom:18px">Cadastrar Administrador</h1>

        @if ($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="field">
            @csrf
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>

            <div class="admin-actions" style="margin-top:16px">
                <button type="submit" class="btn btn--dark">Cadastrar</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn--outline">Voltar</a>
            </div>
        </form>
    </section>
</main>
@endsection