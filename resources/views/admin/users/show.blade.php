<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar administrador</title>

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

        .informacao {
            padding: 16px;
            margin-bottom: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .informacao span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .informacao strong {
            font-size: 16px;
        }

        .botao {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .editar {
            background: #fef3c7;
            color: #92400e;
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

            <h1>Administrador</h1>

            <p class="subtitulo">
                Informações do administrador selecionado.
            </p>

            <div class="informacao">
                <span>ID</span>
                <strong>{{ $user->id }}</strong>
            </div>

            <div class="informacao">
                <span>Nome</span>
                <strong>{{ $user->name }}</strong>
            </div>

            <div class="informacao">
                <span>E-mail</span>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="acoes">

                <a href="{{ route('admin.users.edit', $user->id) }}" class="botao editar">
                    Editar
                </a>

                <a href="{{ route('admin.users.index') }}" class="botao voltar">
                    Voltar
                </a>

            </div>

        </div>

    </div>

</body>

</html>