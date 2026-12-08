@extends('layouts.app')
@section('title', 'Criar conta')

@section('content')
<main class="auth">
    <section class="card card--form card--register">
        @include('partials.goose', ['class' => 'goose goose--corner'])
        <h1 class="script-lg">Baby Shower</h1>
        <h2 class="script-md">Crie sua conta</h2>
        @include('partials.mini-line')

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <label for="name">Nome</label>
            <input id="name" name="name" value="{{ old('name') }}" placeholder="Seu nome" required>

            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required>

            <label for="password">Senha</label>
            <input id="password" name="password" type="password" placeholder="Crie uma senha" required>

            <label for="password_confirmation">Confirmar senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repita a senha" required>

            @if ($errors->any())
                <p class="form-error">{{ $errors->first() }}</p>
            @endif

            <button type="submit" class="btn btn--dark btn--block">Cadastrar</button>
            <p class="alt">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
        </form>
    </section>
</main>
@endsection