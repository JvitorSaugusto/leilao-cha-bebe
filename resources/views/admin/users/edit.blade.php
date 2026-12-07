<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar administrador</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .painel {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
        }

        h1 {
            margin-top: 0;
        }

        .subtitulo {
            color: #64748b;
            margin-bottom: 25px;
        }

        .campo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .erro {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .botao {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .salvar {
            background: #2563eb;
            color: white;
        }

        .voltar {
            background: #e2e8f0;
            color: #334155;
        }

        .acoes {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="painel">

            <h1>Editar administrador</h1>

            <p class="subtitulo">
                Atualize as informações do administrador.
            </p>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="campo">
                    <label for="name">Nome</label>

                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>

                    @error('name')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="email">E-mail</label>

                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>

                    @error('email')
                        <div class="erro">{{ $message }}</div>
                    @enderror
                </div>

                <div class="acoes">

                    <button type="submit" class="botao salvar">
                        Salvar alterações
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="botao voltar">
                        Voltar
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>