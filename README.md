# 🍼 Chá & Lance — Sistema de Leilão para Chá de Bebê

Aplicação web desenvolvida em **Laravel** para gerenciar um leilão interativo de prêmios em chás de bebê, projetada para funcionar tanto localmente quanto em **rede local (Wi-Fi/LAN)** com convidados acessando pelo celular.

Cada convidado cadastra os itens físicos que trouxe para o chá, converte esses itens em **Coins** (saldo virtual) e disputa prêmios em rodadas ao vivo controladas pelo administrador.

> 🗺️ Quer entender a arquitetura, tabelas, rotas e responsabilidades de cada arquivo? Leia o [**Mapa do Projeto (`docs/MAPA_DO_PROJETO.md`)**](docs/MAPA_DO_PROJETO.md).

---

## 📋 Pré-requisitos

Para rodar o projeto em casa, você só precisa ter instalado:

- **PHP 8.3+** (com extensões `pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`, `openssl`)
- **Composer**
- **Git**

> 💡 O projeto usa **SQLite** por padrão — não é necessário instalar MySQL, XAMPP ou Docker.

---

## 🚀 Como rodar o projeto em casa (Passo a passo)

### 1. Clonar o repositório
```bash
git clone https://github.com/JvitorSaugusto/leilao-cha-bebe.git
cd leilao-cha-bebe
```

### 2. Instalar as dependências do PHP
```bash
composer install
```

### 3. Configurar o arquivo `.env` e gerar a chave da aplicação
**Windows (PowerShell):**
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

**Linux / macOS / Git Bash:**
```bash
cp .env.example .env
php artisan key:generate
```

Verifique no arquivo `.env` se o banco está configurado para SQLite (padrão do Laravel):
```env
DB_CONNECTION=sqlite
```

### 4. Criar o arquivo do banco SQLite (se ainda não existir)
**Windows (PowerShell):**
```powershell
if (!(Test-Path "database/database.sqlite")) { New-Item -ItemType File -Path "database/database.sqlite" | Out-Null }
```

**Linux / macOS / Git Bash:**
```bash
touch database/database.sqlite
```

### 5. Rodar as migrations, popular os dados iniciais e linkar as imagens
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

Isso cria todas as tabelas e já insere automaticamente:
- 1 conta de administrador padrão;
- 4 itens físicos do chá (fraldas, lenço umedecido, pomada e roupinha);
- 5 prêmios prontos para o leilão;
- Tempo padrão de rodada configurado para **60 segundos**.

### 6. Iniciar o servidor
**Apenas no seu computador:**
```bash
php artisan serve
```
Acesse no navegador: `http://127.0.0.1:8000`

**Para jogar com convidados pelo celular na mesma rede Wi-Fi (LAN):**
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
1. Descubra o IP local do computador:
   - **Windows:** execute `ipconfig` e procure o **Endereço IPv4** (ex.: `192.168.0.15`).
   - **Linux/macOS:** execute `ip a` ou `ifconfig`.
2. Nos celulares conectados ao mesmo Wi-Fi, abra o navegador em:
   `http://SEU_IP_LOCAL:8000` (ex.: `http://192.168.0.15:8000`).

> ⚠️ Se o celular não carregar a página no Windows, libere a porta `8000` (ou o executável do PHP) no Firewall do Windows para redes privadas.

---

## 🔑 Acesso inicial (Dados do Seeder)

| Perfil | E-mail | Senha | Onde acessa |
|---|---|---|---|
| **Administrador** | `admin@cha.com` | `12345678` | Painel em `/admin` (controle de rodadas, prêmios, itens e admins) |
| **Convidado** | *(Criar conta em `/cadastro`)* | *(Escolhida no cadastro)* | Carteira em `/meus-itens` e sala ao vivo em `/leilao` |

---

## 🎮 Como testar o fluxo completo rapidamente

1. Abra uma aba normal e faça login como **Admin** (`admin@cha.com` / `12345678`).
2. Abra uma **aba anônima** (ou outro navegador/celular) e crie uma conta de **Convidado** em `/cadastro`.
3. Como Convidado, marque os itens que trouxe em **Meus Itens** (`/meus-itens`) e veja o saldo em **Coins** atualizar automaticamente. Depois, clique em **Ir para o leilão**.
4. Na aba do Admin (`/admin`), clique em **▶ Iniciar Rodada** no primeiro prêmio.
5. Na aba do Convidado (`/leilao`), a tela atualiza sozinha em até 2 segundos, libera os lances e inicia o cronômetro.
6. Dê lances e aguarde o cronômetro zerar (ou clique em **⏹ Encerrar & Debitar** no Admin) para ver o prêmio ser atribuído ao vencedor e o saldo ser debitado automaticamente.

---

## 🛠️ Solução de problemas comuns

- **Erro `Failed opening required '.../vendor/autoload.php'`:** rode `composer install` antes de qualquer comando `php artisan`.
- **Fotos dos prêmios não aparecem:** execute `php artisan storage:link`.
- **Erro ao testar rotas `/api/*` com Sanctum:** instale o pacote opcional com `composer require laravel/sanctum`.
- **Resetar o leilão do zero:** rode `php artisan migrate:fresh --seed` para limpar lances e restaurar o banco inicial.