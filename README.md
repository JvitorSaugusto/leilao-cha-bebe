# Leilão — Chá de Bebê

Sistema web simples de leilão em rede local (LAN) desenvolvido para um chá de bebê. Os convidados criam sua conta, selecionam os itens físicos que trouxeram para converter em saldo virtual e participam dos lances ao vivo pelos próprios celulares.

---

## Tecnologias Utilizadas

- **Back-end:** PHP + Laravel
- **Front-end:** Blade + Bootstrap 5
- **Banco de Dados:** SQLite

---

## Documentação

A documentação técnica completa (regras de negócio, models, controllers Web/API, form requests, middleware e telas) está disponível em:

- [`docs/DOCUMENTACAO.md`](docs/DOCUMENTACAO.md)

---

## Como Rodar o Projeto Localmente

### Pré-requisitos
- PHP 8.2+
- Composer
- Git

### Passo a Passo

```bash
# 1. Clone o repositório
git clone https://github.com/JvitorSaugusto/leilao-cha-bebe.git
cd leilao-cha-bebe

# 2. Instale as dependências
composer install

# 3. Configure o arquivo de ambiente e gere a chave da aplicação
cp .env.example .env
php artisan key:generate

# 4. Execute as migrations (cria o banco SQLite se ainda não existir)
php artisan migrate

# 5. Inicie o servidor local
php artisan serve
```

> **Acesso na rede local (Wi-Fi):** para que outros dispositivos acessem o sistema pelo IP da máquina hospedeira, rode:
> ```bash
> php artisan serve --host=0.0.0.0 --port=8000
> ```

---

## Fluxo de Branches (Git)

- `main`: versão estável do projeto.
- `develop`: branch de integração das entregas da equipe.
- `feat/front-end`: desenvolvimento das views em Blade, Bootstrap e JavaScript.
- `feat/database`: migrations, models, relacionamentos e seeders.
- `feat/routers`: rotas (`web.php` e `api.php`), controllers, form requests e middleware.

Antes de começar a trabalhar, alterne para a sua branch:

```bash
git checkout feat/nome-da-sua-branch
```