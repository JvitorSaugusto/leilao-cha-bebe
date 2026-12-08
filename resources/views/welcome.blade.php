@extends('layouts.app')
@section('title', 'Você foi convidado!')
@section('no-header', '1')
@section('body-class', 'page-invite')

@section('content')
<main class="invite">
    <h1 class="script-xl">Você foi convidado!</h1>
    <p class="eyebrow">Para o nosso chá de bebê</p>
    <p class="invite__text">
        Preparamos um leilão de prêmios para celebrar a chegada do bebê. Entre, cadastre os itens que você
        trouxe para o chá, junte Coins e dê seus lances — só o vencedor tem o saldo debitado.
    </p>
    <a href="{{ route('login') }}" class="btn btn--sage">Entrar</a>
</main>
@endsection