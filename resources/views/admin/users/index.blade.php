<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administradores</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .cabecalho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .subtitulo {
            color: #64748b;
            margin-top: 8px;
        }

        .botao {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .botao-novo {
            background-color: #2563eb;
            color: white;
        }

        .botao-ver {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .botao-editar {
            background-color: #fef3c7;
            color: #92400e;
        }

        .botao-excluir {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .painel {
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 14px;
            background-color: #f8fafc;
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .acoes {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .vazio {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        @media (max-width: 600px) {
            .cabecalho {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="cabecalho">
            <div>
                <h1>Administradores</h1>
                <p class="subtitulo">Gerencie os administradores do sistema.</p>
            </div>

            <a href="{{ route('admin.users.create') }}" class="botao botao-novo">
                + Novo administrador
            </a>
        </div>

        <div class="painel">

            <table>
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
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>

                            <td>
                                <div class="acoes">

                                    <a href="{{ route('admin.users.show', $admin->id) }}" class="botao botao-ver">
                                        Ver
                                    </a>

                                    <a href="{{ route('admin.users.edit', $admin->id) }}" class="botao botao-editar">
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $admin->id) }}" method="POST"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este administrador?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="botao botao-excluir">
                                            Excluir
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="vazio">
                                Nenhum administrador cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>