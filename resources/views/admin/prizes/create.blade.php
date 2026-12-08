@extends('layouts.app')
@section('title', 'Novo Prêmio')

@section('content')
<main class="container">
    <section class="panel" style="max-width:620px;margin:0 auto">
        <h1 class="script-md" style="margin-bottom:18px">Cadastrar Novo Prêmio</h1>

        @if ($errors->any())
            <div class="alert-err">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.prizes.store') }}" method="POST" enctype="multipart/form-data" class="field">
            @csrf
            <label for="name">Nome do Prêmio</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>

            <label for="initial_value">Valor Inicial (Coins)</label>
            <input type="number" id="initial_value" name="initial_value" value="{{ old('initial_value', 50) }}" min="0" step="1" required>

            <label for="display_order">Ordem de Exibição</label>
            <input type="number" id="display_order" name="display_order" value="{{ old('display_order', 1) }}" min="1" required>

            <label for="photo_path">Foto do Prêmio (opcional)</label>
            <input type="file" id="photo_path" name="photo_path" accept="image/*">

            <div class="admin-actions" style="margin-top:16px">
                <button type="submit" class="btn btn--dark">Salvar Prêmio</button>
                <a href="{{ route('admin.prizes.index') }}" class="btn btn--outline">Cancelar</a>
            </div>
        </form>
    </section>
</main>
@endsection