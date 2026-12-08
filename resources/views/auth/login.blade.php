@extends('layouts.app')
@section('title', 'Entrar')

@section('content')
<main class="auth auth--login">
    <div class="auth__title">
        <svg class="balloon--login" viewBox="0 0 60 110" width="64" aria-hidden="true">
            <path d="M30 4C12 4 3 20 6 36c3 14 14 26 24 30 10-4 21-16 24-30C57 20 48 4 30 4z" fill="#a8c3a0" stroke="#5c7c5e" stroke-width="2"/>
            <path d="M30 4C22 14 22 52 30 66 38 52 38 14 30 4z" fill="#c9dcc3" stroke="#5c7c5e" stroke-width="1.5"/>
            <circle cx="30" cy="30" r="5" fill="#fffbef"/><circle cx="30" cy="30" r="2" fill="#c79a3b"/>
            <path d="M24 68l-4 18M36 68l4 18" stroke="#5c7c5e" stroke-width="1.5"/>
            <rect x="21" y="86" width="18" height="14" rx="3" fill="#c79a3b" stroke="#8a6a22" stroke-width="1.5"/>
        </svg>
        <h1 class="script-lg">Baby Shower</h1>
        <p class="serif-sub">Bem-vindo ao leilão</p>
    </div>

    <div class="auth__row">
        <button type="button" id="envelope" class="envelope" aria-label="Abrir convite" aria-expanded="false">
            <span class="envelope__back"></span>
            <span class="envelope__card">
                <em class="envelope__small">Chá de Bebê</em>
                <em class="envelope__script">Você é nosso convidado!</em>
                <strong class="envelope__tag">Leilão de Prêmios</strong>
            </span>
            <span class="envelope__front"></span>
            <span class="envelope__flap"></span>
            <span class="envelope__seal"></span>
        </button>

        <form class="card card--form" method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required>

            <label for="password">Senha</label>
            <input id="password" name="password" type="password" placeholder="Sua senha" required>

            @error('email') <p class="form-error">{{ $message }}</p> @enderror

            <button type="submit" class="btn btn--dark btn--block">Entrar</button>
            <p class="alt">Ainda não tem conta? <a href="{{ route('register') }}">Cadastre-se</a></p>
        </form>
    </div>

    <p class="script-md waiting">Esperamos você!</p>
</main>
@endsection