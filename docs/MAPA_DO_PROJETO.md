# 🗺️ Mapa do Projeto — Chá & Lance

Este documento funciona como o guia central de arquitetura do repositório **`leilao-cha-bebe`**. Use-o para localizar rapidamente qualquer camada do sistema, entender as regras de negócio e saber onde alterar cada funcionalidade.

---

## 1. Visão Geral e Stack

| Camada | Tecnologia / Padrão |
|---|---|
| **Backend** | PHP 8.3+ / Laravel 13 |
| **Banco de Dados** | SQLite (`database/database.sqlite`) |
| **Frontend** | Blade Templates + CSS puro (`public/css/app.css`) + JavaScript Vanilla (`public/js/app.js`) |
| **Tempo Real** | Polling HTTP a cada 2 segundos (`GET /leilao/estado`) + cronômetro sincronizado pelo servidor |
| **Autenticação** | Sessão (`auth` middleware) para Web e suporte a `auth:sanctum` para API |
| **Autorização** | Middleware customizado `is_admin` (`App\Http\Middleware\IsAdminMiddleware`) |

---

## 2. Estrutura de Pastas (Mapa de Arquivos)

```text
leilao-cha-bebe/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminPrizeController.php          # CRUD de prêmios e upload de fotos
│   │   │   ├── AdminSettingController.php        # Painel admin: rodadas, cronômetro e itens do chá
│   │   │   ├── AdminUserController.php           # CRUD de superusuários (administradores)
│   │   │   ├── AuctionController.php             # Sala do leilão, polling de estado e registro de lances
│   │   │   ├── UserGiftController.php            # Seleção de itens trazidos e cálculo de Coins
│   │   │   └── Api/
│   │   │       ├── AdminPrizeApiController.php   # API REST de prêmios
│   │   │       ├── AdminSettingApiController.php # API REST de configurações e controle de rodadas
│   │   │       ├── AdminUserApiController.php    # API REST de administradores
│   │   │       ├── AuctionApiController.php      # API REST de status e lances
│   │   │       └── UserGiftApiController.php     # API REST de itens do convidado
│   │   ├── Middleware/
│   │   │   └── IsAdminMiddleware.php             # Restringe acesso a usuários com is_admin = true
│   │   └── Requests/                             # 7 Form Requests com validação e messages() em PT-BR
│   │       ├── PlaceBidRequest.php
│   │       ├── StoreAdminUserRequest.php
│   │       ├── StoreGiftItemRequest.php
│   │       ├── StorePrizeRequest.php
│   │       ├── StoreUserGiftRequest.php
│   │       ├── UpdatePrizeRequest.php
│   │       └── UpdateSettingRequest.php
│   ├── Models/
│   │   ├── Bid.php                               # Lances efetuados em um prêmio
│   │   ├── GiftItem.php                          # Catálogo de itens físicos e valor em Coins
│   │   ├── Prize.php                             # Prêmios do leilão (ordem, status e vencedor)
│   │   ├── Setting.php                           # Chave/valor de configuração (timer_seconds, round_ends_at)
│   │   ├── User.php                              # Convidados e admins (saldo balance e flag is_admin)
│   │   └── UserGift.php                          # Relação de itens físicos trazidos por usuário
│   └── Services/
│       ├── AuctionTimerService.php               # Consolida estado da rodada e finaliza quando o tempo zera
│       └── SettingService.php                    # Inicia/encerra rodadas com DB::transaction e lockForUpdate
├── bootstrap/
│   ├── app.php                                   # Registra rotas web/api e alias do middleware is_admin
│   └── providers.php                             # Providers ativos da aplicação
├── database/
│   ├── migrations/                               # 9 migrations (tabelas padrão + 6 tabelas do domínio)
│   └── seeders/
│       └── DatabaseSeeder.php                    # Admin inicial, 4 itens do chá, 5 prêmios e settings
├── docs/
│   └── MAPA_DO_PROJETO.md                        # Este documento
├── public/
│   ├── css/app.css                               # Identidade visual (tema sálvia, creme, dourado e admin)
│   └── js/app.js                                 # Interações do envelope, stepper de itens, polling e lances
├── resources/views/
│   ├── layouts/app.blade.php                     # Layout base HTML + toast global
│   ├── partials/                                 # Header, varal SVG, mini-line e ilustração do ganso
│   ├── auth/                                     # login.blade.php e register.blade.php
│   ├── admin/
│   │   ├── prizes/                               # index, create, edit
│   │   ├── settings/                             # index (painel principal de rodadas e configurações)
│   │   └── users/                                # index, create, edit, show
│   ├── welcome.blade.php                         # Tela de convite inicial
│   ├── itens.blade.php                           # Carteira e seleção de itens do convidado
│   └── leilao.blade.php                          # Sala do leilão ao vivo
└── routes/
    ├── web.php                                   # Rotas da aplicação web (guest, auth e admin)
    └── api.php                                   # Rotas JSON protegidas por auth:sanctum
```

---

## 3. Modelagem do Banco de Dados

### Tabelas e Colunas Principais

| Tabela | Colunas Chave | Relacionamentos |
|---|---|---|
| **`users`** | `id`, `name`, `email`, `password`, `avatar_seed`, `balance` (`decimal 10,2`), `is_admin` (`boolean`) | `hasMany(Bid)`, `hasMany(UserGift)`, `hasMany(Prize, 'winner_id')` |
| **`gift_items`** | `id`, `name`, `virtual_value` (`decimal 10,2`) | `hasMany(UserGift)` |
| **`user_gifts`** | `id`, `user_id`, `gift_item_id`, `quantity` (`unsignedInteger`) | `belongsTo(User)`, `belongsTo(GiftItem)` |
| **`prizes`** | `id`, `name`, `initial_value` (`decimal 10,2`), `photo_path`, `display_order`, `status` (`pending`/`active`/`finished`), `winner_id` | `hasMany(Bid)`, `belongsTo(User, 'winner_id')` |
| **`bids`** | `id`, `prize_id`, `user_id`, `amount` (`decimal 10,2`) | `belongsTo(Prize)`, `belongsTo(User)` |
| **`settings`** | `id`, `key` (única), `value` (`text`) | Helper estático `Setting::getValue()` e `Setting::setValue()` |
| **`personal_access_tokens`** | Tokens de acesso API (Sanctum) | Relação polimórfica `tokenable` |

### Chaves armazenadas em `settings`
- **`timer_seconds`**: duração padrão de cada rodada em segundos (padrão: `60`).
- **`round_ends_at`**: timestamp Unix de encerramento da rodada ativa (ou `null` quando não há rodada em andamento).

---

## 4. Regras de Negócio Críticas

1. **Conversão de Itens em Saldo (`UserGiftController::saveGifts`)**
   - Ao ajustar as quantidades em `/meus-itens`, o front envia um `POST /meus-itens` via AJAX (debounce de 350ms).
   - O saldo é recalculado automaticamente pela fórmula:
     `balance = max(0, soma(quantity * virtual_value) - soma(prêmios já vencidos))`.

2. **Validação de Lances sem Débito Imediato (`AuctionController::placeBid`)**
   - Só aceita lances quando existe um prêmio com `status = 'active'` e o tempo (`round_ends_at`) ainda não expirou.
   - Primeiro lance precisa ser `>= initial_value`; lances seguintes precisam ser estritamente maiores (`>`) que o maior lance atual.
   - O saldo do usuário (`user->balance`) precisa ser `>= amount`.
   - **O saldo NÃO é descontado no momento do lance**, permitindo que o convidado continue disputando se for superado.

3. **Encerramento da Rodada e Débito Atômico (`SettingService::finishRound`)**
   - Disparado manualmente pelo administrador (`POST /admin/rounds/{prize}/finish`) **ou automaticamente** quando o cronômetro chega a zero no polling (`AuctionTimerService::getAuctionState`).
   - Executa dentro de `DB::transaction` com `lockForUpdate()` no prêmio e no usuário vencedor para evitar débito duplicado em acessos simultâneos.
   - Identifica o maior lance (desempate pelo menor `id`, ou seja, quem deu o lance primeiro), debita o valor do `balance` do vencedor, grava `winner_id`, altera `status` para `finished` e limpa `round_ends_at`.

4. **Proteção Administrativa (`IsAdminMiddleware`)**
   - Apenas usuários autenticados com `is_admin = true` acessam `/admin/*` e `/api/admin/*`.
   - Retorna HTTP `403` em JSON para requisições de API (`expectsJson()`) ou página de erro `403` na Web.
   - O administrador não pode excluir a própria conta em `AdminUserController::destroy`.

---

## 5. Mapa de Rotas

### Rotas Web (`routes/web.php`)

| Método | URL | Nome da Rota | Middleware | Ação / Controller |
|---|---|---|---|---|
| `GET` | `/` | `home` | público | View `welcome` (convite inicial) |
| `GET` / `POST` | `/entrar` | `login` / `login.post` | `guest` | Login (redireciona Admin → `/admin`, Convidado → `/meus-itens`) |
| `GET` / `POST` | `/cadastro` | `register` / `register.post` | `guest` | Cadastro de novo convidado |
| `POST` | `/sair` | `logout` | `auth` | Encerra sessão |
| `GET` / `POST` | `/meus-itens` | `itens` / `itens.salvar` | `auth` | `UserGiftController@showGiftsForm` / `@saveGifts` |
| `GET` | `/leilao` | `leilao` | `auth` | `AuctionController@index` |
| `GET` | `/leilao/estado` | `leilao.estado` | `auth` | `AuctionController@status` (polling JSON a cada 2s) |
| `POST` | `/leilao/lance` | `leilao.lance` | `auth` | `AuctionController@placeBid` |
| `GET` | `/admin` | `admin.settings.index` | `auth`, `is_admin` | `AdminSettingController@index` |
| `POST` | `/admin/settings` | `admin.settings.update` | `auth`, `is_admin` | Atualiza `timer_seconds` |
| `POST` / `DELETE` | `/admin/gift-items` | `admin.gift-items.*` | `auth`, `is_admin` | Cria/remove itens físicos do chá |
| `POST` | `/admin/rounds/{prize}/start` | `admin.rounds.start` | `auth`, `is_admin` | Inicia rodada e cronômetro |
| `POST` | `/admin/rounds/{prize}/finish` | `admin.rounds.finish` | `auth`, `is_admin` | Encerra rodada e debita vencedor |
| `RESOURCE` | `/admin/prizes` | `admin.prizes.*` | `auth`, `is_admin` | `AdminPrizeController` (exceto `show`) |
| `RESOURCE` | `/admin/users` | `admin.users.*` | `auth`, `is_admin` | `AdminUserController` (CRUD completo de admins) |

### Rotas API (`routes/api.php` — Prefixo `/api`, Middleware `auth:sanctum`)

| Método | Endpoint | Permissão | Controller |
|---|---|---|---|
| `GET` / `POST` | `/api/meus-itens` | Autenticado | `Api\UserGiftApiController` |
| `GET` / `POST` | `/api/leilao/estado` e `/api/leilao/lance` | Autenticado | `Api\AuctionApiController` |
| `API RESOURCE` | `/api/admin/prizes` | `is_admin` | `Api\AdminPrizeApiController` |
| `GET` / `POST` | `/api/admin/settings` | `is_admin` | `Api\AdminSettingApiController` |
| `POST` | `/api/admin/rounds/{prize}/start` e `/finish` | `is_admin` | `Api\AdminSettingApiController` |
| `GET` / `POST` | `/api/admin/users` | `is_admin` | `Api\AdminUserApiController` |

---

## 6. Contrato JSON do Leilão (`GET /leilao/estado`)

O front-end (`public/js/app.js`) consome o JSON abaixo a cada 2 segundos para atualizar o placar, cronômetro, saldo e fila de prêmios sem recarregar a página:

```json
{
  "status": "aberta",
  "is_running": true,
  "remaining": 42,
  "prize": {
    "id": 1,
    "name": "Kit Banho do Bebê",
    "photo_path": "http://127.0.0.1:8000/storage/prizes/foto.jpg",
    "initial_value": 50
  },
  "topBid": 150,
  "topBidder": "Maria Silva",
  "bids": [
    { "user": "Maria Silva", "amount": 150 },
    { "user": "João Souza", "amount": 100 }
  ],
  "balance": 500,
  "prizes": [
    { "id": 1, "name": "Kit Banho do Bebê", "status": "active", "winner": null }
  ]
}
```