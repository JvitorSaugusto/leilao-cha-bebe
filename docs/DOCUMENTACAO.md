# Documentação Técnica — Sistema de Leilão para Chá de Bebê

**Stack:** PHP, Laravel, Blade, Bootstrap e SQLite  
**Ambiente:** Rede Local (LAN)

---

## 1. Regras de Negócio

As regras abaixo definem o funcionamento oficial do sistema e devem ser respeitadas em todas as telas e validações do código:

1. **Cadastro de Participantes:** Os convidados criam uma conta normalmente informando nome, e-mail e senha. A foto de perfil (avatar) pode ser gerada automaticamente no front-end.
2. **Moeda Virtual Baseada em Itens Reais:** O saldo virtual de cada participante é determinado pelos itens físicos trazidos para o chá de bebê (exemplo: 1 pacote de fralda = R$ 500,00 virtuais). Logo após o cadastro, o convidado vê a tabela de itens disponíveis, seleciona o que trouxe e o sistema soma o valor correspondente à sua carteira.
3. **Validação de Saldo nos Lances:** Um participante só pode dar um lance se o valor for maior que o lance atual (ou maior/igual ao valor inicial, caso seja o primeiro lance) e se possuir saldo suficiente em sua carteira virtual.
4. **Débito do Saldo ao Arrematar:** O saldo só é descontado definitivamente da carteira quando o cronômetro zera e o participante vence o prêmio. Durante o leilão, o participante não pode ofertar um valor superior ao seu saldo atual.
5. **Exclusividade do Painel Administrativo:** Apenas usuários marcados como Super Usuário (Admin) têm acesso à aba de configurações. O Admin pode cadastrar novos Super Usuários, gerenciar prêmios, cadastrar/editar a tabela de itens do chá e controlar as configurações do leilão.
6. **Controle de Tempo e Ordem:** O Admin define o tempo padrão de duração de cada rodada do leilão e a ordem em que os prêmios serão leiloados, além de iniciar ou encerrar cada rodada.
7. **Operação em Rede Local:** Todos os dispositivos (celulares dos convidados e computador do Admin) estarão conectados ao mesmo Wi-Fi. O servidor Laravel rodará localmente acessível pelo IP da máquina hospedeira.

---

## 2. Decisões de Arquitetura para Iniciantes

- **Geração de Avatar no Front-end:** Para evitar upload de fotos pelos convidados, utilize uma biblioteca leve ou geração de SVG por semente (`seed`), como o *DiceBear* (via script local baixado na pasta `public/js`, já que a rede pode não ter internet rápida) ou iniciais coloridas em CSS/Bootstrap. Salvamos apenas o texto do nome ou um código curto (`avatar_seed`) no banco.
- **Atualização em Tempo Real:** Um pequeno trecho de JavaScript na tela do leilão consulta uma rota JSON do Laravel a cada 2 segundos para atualizar o maior lance, o nome de quem está vencendo e o tempo restante.

---

## 3. Models e Estrutura do Banco (Laravel + SQLite)

No Laravel, cada tabela do banco possui um **Model** correspondente (em `app/Models`) e uma **Migration** (em `database/migrations`). Convidados e administradores ficam unificados na tabela padrão `users`:

| Model / Tabela | Colunas Principais | Relacionamentos e Função |
| :--- | :--- | :--- |
| **User**<br>`users` | `id`, `name`, `email`, `password`, `avatar_seed`, `balance` (decimal), `is_admin` (boolean) | `hasMany(Bid)` e `hasMany(UserGift)`. Representa tanto os convidados (`is_admin = false`) quanto os Super Usuários (`is_admin = true`), guardando o saldo virtual. |
| **GiftItem**<br>`gift_items` | `id`, `name`, `virtual_value` (decimal) | Catálogo dos itens reais do chá de bebê (ex.: Fralda = 500). Alimentado pelo Admin com a tabela oficial. |
| **UserGift**<br>`user_gifts` | `id`, `user_id`, `gift_item_id`, `quantity` | `belongsTo(User)` e `belongsTo(GiftItem)`. Registra quais itens o convidado selecionou logo após o cadastro. |
| **Prize**<br>`prizes` | `id`, `name`, `initial_value`, `photo_path`, `display_order`, `status` (`pending`, `active`, `finished`), `winner_id` | `hasMany(Bid)` e `belongsTo(User, 'winner_id')`. Guarda os prêmios, a ordem de exibição e quem venceu. |
| **Bid**<br>`bids` | `id`, `prize_id`, `user_id`, `amount` (decimal), `created_at` | `belongsTo(Prize)` e `belongsTo(User)`. Histórico de todos os lances feitos no leilão. |
| **Setting**<br>`settings` | `id`, `key` (ex.: `timer_seconds`, `round_ends_at`), `value` | Armazena configurações globais do leilão definidas pelo Admin sem precisar alterar o código. |

---

## 4. Controllers e Rotas

Os Controllers devem ser separados entre **Web (Blade)**, em `app/Http/Controllers`, e **API (JSON)**, em `app/Http/Controllers/Api`.

### Controllers Web (Blade — `routes/web.php`)

| Controller | Acesso | Principais Métodos e Responsabilidades |
| :--- | :--- | :--- |
| `UserGiftController` | Usuário logado (`auth`) | `showGiftsForm()`: exibe a tabela de itens do chá logo após o cadastro.<br>`saveGifts()`: registra os itens trazidos e soma o valor correspondente na carteira do usuário. |
| `AuctionController` | Usuário logado (`auth`) | `index()`: exibe a tela principal do leilão (prêmio atual, foto, cronômetro e botão de lance).<br>`status()`: retorna JSON para atualizar a tela a cada 2 segundos.<br>`placeBid()`: valida o saldo e registra o novo lance. |
| `AdminPrizeController` | Apenas Admin (`auth` + `is_admin`) | CRUD completo (`index`, `create`, `store`, `edit`, `update`, `destroy`) para cadastrar prêmios com nome, valor inicial, upload da foto e ordem de exibição. |
| `AdminSettingController` | Apenas Admin (`auth` + `is_admin`) | `index()` e `update()`: altera tempo do cronômetro e cadastra a tabela de `GiftItem`.<br>`startRound($prizeId)` e `finishRound($prizeId)`: inicia a contagem regressiva, encerra o prêmio e desconta o saldo do vencedor. |
| `AdminUserController` | Apenas Admin (`auth` + `is_admin`) | `index()`, `create()`, `store()`: permite que o Super Usuário crie outros Super Usuários (`is_admin = true`) com e-mail e senha. |

### Controllers de API (JSON — `routes/api.php`)

Devem retornar respostas estruturadas em JSON (com os respectivos códigos de status HTTP) para consumo via JavaScript, testes ou integrações externas:

| Controller (`Api\`) | Acesso | Principais Métodos e Responsabilidades |
| :--- | :--- | :--- |
| `UserGiftApiController` | Usuário logado (`auth`) | `index()`: lista os itens do chá disponíveis e os já selecionados pelo usuário em JSON.<br>`store()`: registra os itens trazidos e retorna o novo saldo atualizado. |
| `AuctionApiController` | Usuário logado (`auth`) | `status()`: retorna o estado atual do leilão (prêmio ativo, maior lance, líder atual e tempo restante).<br>`placeBid()`: valida o saldo e registra um novo lance retornando JSON. |
| `AdminPrizeApiController` | Apenas Admin (`auth` + `is_admin`) | API Resource (`index`, `show`, `store`, `update`, `destroy`) para gerenciar prêmios via JSON. |
| `AdminSettingApiController` | Apenas Admin (`auth` + `is_admin`) | `index()` e `update()`: consulta e atualiza configurações globais e itens do chá.<br>`startRound($prizeId)` e `finishRound($prizeId)`: inicia e encerra rodadas via API. |
| `AdminUserApiController` | Apenas Admin (`auth` + `is_admin`) | `index()` e `store()`: lista e cria novos Super Usuários retornando JSON. |

---

## 5. Form Requests e Middleware

Devem ser criados os seguintes Form Requests em `app/Http/Requests` (**todos devem implementar o método `messages()`**):

- `StoreUserGiftRequest`
- `PlaceBidRequest`
- `StorePrizeRequest`
- `UpdatePrizeRequest`
- `UpdateSettingRequest`
- `StoreGiftItemRequest`
- `StoreAdminUserRequest`

Deve ser criado o seguinte Middleware em `app/Http/Middleware` para restringir o acesso às rotas administrativas:

- `IsAdminMiddleware`

---

## 6. Telas (Blade + Bootstrap) e Fluxo do Usuário

Utilize o **Bootstrap 5** (baixado localmente em `public/css/bootstrap.min.css`) para garantir que as telas fiquem responsivas nos celulares dos convidados sem esforço extra de CSS.

- **Tela 1 — Cadastro e Login (`/register` e `/login`):** Telas padrão de autenticação do Laravel para o convidado criar sua conta com nome, e-mail e senha (com prévia do avatar gerado automaticamente).
- **Tela 2 — Seleção de Itens do Chá (`/meus-itens`):** Lista com checkboxes ou campos de quantidade para os itens da tabela oficial (ex.: Fralda — R$ 500). Ao confirmar, exibe o saldo total e redireciona para a sala do leilão.
- **Tela 3 — Sala do Leilão (`/leilao`):** Cabeçalho com avatar e saldo atual do convidado. No centro, foto e nome do prêmio da vez, cronômetro regressivo, valor do maior lance atual e botões rápidos de lance (ex.: +R$ 10, +R$ 50 ou valor livre).
- **Tela 4 — Painel Admin (`/admin`):** Acessível apenas para usuários com `is_admin = true`. Contém abas em Bootstrap para: *Controle ao Vivo* (botões Iniciar/Encerrar rodada), *Prêmios*, *Itens do Chá*, *Configurações* e *Super Usuários*.