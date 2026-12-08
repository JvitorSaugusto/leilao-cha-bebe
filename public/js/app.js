(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const csrf = $('meta[name="csrf-token"]')?.content;
  const fmt = n => Number(n).toLocaleString('pt-BR');
  const esc = s => String(s).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));

  function toast(msg) {
    const t = $('#toast'); if (!t) return;
    t.textContent = msg; t.hidden = false;
    clearTimeout(toast._t); toast._t = setTimeout(() => (t.hidden = true), 2600);
  }

  async function api(url, method = 'GET', body) {
    const res = await fetch(url, {
      method,
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: body ? JSON.stringify(body) : undefined,
      credentials: 'same-origin',
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
      throw new Error(firstErr || data.message || 'Erro na requisição');
    }
    return data;
  }

  /* ---------- Envelope: pulsa fechado, clique abre/fecha ---------- */
  const env = $('#envelope');
  if (env) {
    env.addEventListener('click', () => {
      const open = env.classList.toggle('is-open');
      env.setAttribute('aria-expanded', open);
      env.setAttribute('aria-label', open ? 'Fechar convite' : 'Abrir convite');
    });
  }

  /* ---------- Meus Itens ---------- */
  const itensPage = $('#itens-page');
  if (itensPage) {
    const spent = Number($('.wallet').dataset.spent || 0);
    const render = () => {
      const total = $$('.item').reduce((s, li) => s + Number(li.dataset.price) * Number($('output', li).textContent), 0);
      const available = Math.max(0, total - spent);
      $('#w-total').textContent = fmt(total);
      $('#w-available').textContent = fmt(available);
      $('#w-available-big').textContent = fmt(available);
      $$('[data-wallet-balance]').forEach(el => (el.textContent = fmt(available)));
    };
    let saveTimer;
    const save = () => {
      clearTimeout(saveTimer);
      saveTimer = setTimeout(() => {
        const itens = $$('.item').map(li => ({ id: Number(li.dataset.id), qtd: Number($('output', li).textContent) }));
        api(itensPage.dataset.saveUrl, 'POST', { itens }).catch(e => toast(e.message));
      }, 350);
    };
    itensPage.addEventListener('click', e => {
      const btn = e.target.closest('[data-step]'); if (!btn) return;
      const out = $('output', btn.closest('.item'));
      out.textContent = Math.max(0, Number(out.textContent) + Number(btn.dataset.step));
      render(); save();
    });
    render();
  }

  /* ---------- Leilão ---------- */
  const page = $('#leilao-page');
  if (page) {
    const initialBal = Number(page.dataset.balance || 0);
    const state = {
      status: 'aguardando', remaining: 60, topBid: 0, topBidder: null, bids: [],
      balance: initialBal, availableBalance: initialBal, reservedBid: 0, isLeading: false,
      prize: null, prizes: [],
    };
    const el = {
      badge: $('#prize-badge'), timer: $('#timer'), top: $('#top-bid'), bidder: $('#top-bidder'),
      bids: $('#bids'), bal: $('#my-balance'), reservedNote: $('#reserved-note'),
      status: $('#round-status'), input: $('#bid-value'),
      prizeName: $('#prize-name'), prizeIcon: $('#prize-icon'), prizesList: $('#prizes'),
    };
    const mmss = s => `${String(Math.floor(s / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;

    function draw() {
      const live = state.status === 'aberta';
      el.badge.textContent = live ? 'Ao vivo' : state.status === 'encerrada' ? 'Encerrado' : 'Aguardando início';
      el.badge.classList.toggle('is-live', live);
      el.badge.classList.toggle('is-won', state.status === 'encerrada');
      el.status.textContent = live ? 'Rodada em andamento' : state.status === 'encerrada' ? 'Leilão encerrado' : 'Nenhuma rodada iniciada';
      el.timer.textContent = mmss(state.remaining);
      el.timer.parentElement.classList.toggle('is-low', live && state.remaining <= 10);
      el.top.textContent = fmt(state.topBid);
      el.bidder.textContent = state.topBidder
        ? (state.status === 'encerrada' ? `Vencedor(a): ${state.topBidder}` : `Líder: ${state.topBidder}`)
        : 'Nenhum lance ainda';

      const shownBalance = typeof state.availableBalance === 'number' ? state.availableBalance : state.balance;
      el.bal.textContent = fmt(shownBalance);
      $$('[data-wallet-balance]').forEach(w => (w.textContent = fmt(shownBalance)));

      if (el.reservedNote) {
        if (live && state.reservedBid > 0) {
          el.reservedNote.hidden = false;
          el.reservedNote.textContent = `Você está vencendo! ${fmt(state.reservedBid)} Coins reservados neste lance (voltam se alguém cobrir).`;
        } else {
          el.reservedNote.hidden = true;
          el.reservedNote.textContent = '';
        }
      }

      if (state.prize) {
        if (el.prizeName) el.prizeName.textContent = state.prize.name;
        if (el.prizeIcon) {
          el.prizeIcon.innerHTML = state.prize.photo_path
            ? `<img src="${esc(state.prize.photo_path)}" alt="${esc(state.prize.name)}">`
            : '🎁';
        }
      }

      if (Array.isArray(state.prizes) && state.prizes.length && el.prizesList) {
        el.prizesList.innerHTML = state.prizes.map(p => {
          const label = p.status === 'active' ? 'Ao vivo' : p.status === 'finished' ? (p.winner ? `Ganho: ${esc(p.winner)}` : 'Encerrado') : 'Aguardando';
          const cls = p.status === 'active' ? 'badge is-live' : p.status === 'finished' ? 'badge is-won' : 'badge';
          return `<li><span>🎁 ${esc(p.name)}</span><span class="${cls}">${label}</span></li>`;
        }).join('');
      }

      el.bids.innerHTML = state.bids.length
        ? state.bids.map(b => `<li><span>${esc(b.user)}</span><b>${fmt(b.amount)} Coins</b></li>`).join('')
        : '<li class="muted">Nenhum lance ainda.</li>';
    }

    setInterval(() => {
      if (state.status === 'aberta' && state.remaining > 0) {
        state.remaining--;
        if (state.remaining === 0) state.status = 'encerrada';
        draw();
      }
    }, 1000);

    async function poll() {
      try {
        const s = await api(page.dataset.stateUrl);
        if (s.status) Object.assign(state, s);
        draw();
      } catch (_) {}
    }
    setInterval(poll, 2000); poll();

    async function placeBid(amount) {
      amount = Math.floor(Number(amount));
      if (state.status !== 'aberta') return toast('Aguarde o administrador iniciar a rodada.');
      if (!amount || amount <= 0) return toast('Informe um valor válido.');
      if (amount > state.balance) return toast(`Saldo insuficiente. Seu limite total é ${fmt(state.balance)} Coins.`);
      try {
        const res = await api(page.dataset.bidUrl, 'POST', { amount });
        if (res.status) Object.assign(state, res);
        el.input.value = '';
        draw(); toast('Lance enviado!');
      } catch (e) { toast(e.message); }
    }

    $$('[data-inc]').forEach(b => b.addEventListener('click', () => placeBid(state.topBid + Number(b.dataset.inc))));
    $('#bid-send').addEventListener('click', () => placeBid(el.input.value));
    el.input.addEventListener('keydown', e => e.key === 'Enter' && placeBid(el.input.value));
    draw();
  }

  /* ---------- Admin: Itens do Chá sem recarregar (Criar, Editar e Excluir via AJAX) ---------- */
  const adminGiftSection = $('#admin-gift-items');
  if (adminGiftSection) {
    const form = $('#gift-item-form');
    const tbody = $('#gift-items-tbody');

    function renderGiftRow(item) {
      const tr = document.createElement('tr');
      tr.dataset.id = item.id;
      tr.dataset.name = item.name;
      tr.dataset.value = item.virtual_value;
      tr.dataset.updateUrl = item.update_url;
      tr.dataset.deleteUrl = item.delete_url;
      tr.innerHTML = `
        <td class="gi-name">${esc(item.name)}</td>
        <td class="gi-value"><b>${fmt(item.virtual_value)} Coins</b></td>
        <td>
          <div class="admin-actions">
            <button type="button" class="btn btn--outline btn--sm" data-gi-edit>Editar</button>
            <button type="button" class="btn btn--danger btn--sm" data-gi-delete>Excluir</button>
          </div>
        </td>`;
      return tr;
    }

    function restoreViewRow(tr) {
      const item = {
        id: tr.dataset.id,
        name: tr.dataset.name,
        virtual_value: Number(tr.dataset.value),
        update_url: tr.dataset.updateUrl,
        delete_url: tr.dataset.deleteUrl,
      };
      tr.replaceWith(renderGiftRow(item));
    }

    form.addEventListener('submit', async e => {
      e.preventDefault();
      const nameInput = $('#item_name');
      const valInput = $('#virtual_value');
      try {
        const res = await api(form.action, 'POST', {
          name: nameInput.value.trim(),
          virtual_value: Number(valInput.value),
        });
        tbody.appendChild(renderGiftRow(res.item));
        form.reset();
        nameInput.focus();
        toast(res.message || 'Item adicionado!');
      } catch (err) {
        toast(err.message);
      }
    });

    tbody.addEventListener('click', async e => {
      const tr = e.target.closest('tr');
      if (!tr) return;

      if (e.target.closest('[data-gi-edit]')) {
        tr.innerHTML = `
          <td><input type="text" class="inline-input" data-edit-name value="${esc(tr.dataset.name)}"></td>
          <td><input type="number" class="inline-input inline-input--sm" data-edit-value min="1" max="9999" value="${Number(tr.dataset.value)}"></td>
          <td>
            <div class="admin-actions">
              <button type="button" class="btn btn--dark btn--sm" data-gi-save>Salvar</button>
              <button type="button" class="btn btn--outline btn--sm" data-gi-cancel>Cancelar</button>
            </div>
          </td>`;
        $('[data-edit-name]', tr)?.focus();
        return;
      }

      if (e.target.closest('[data-gi-cancel]')) {
        restoreViewRow(tr);
        return;
      }

      if (e.target.closest('[data-gi-save]')) {
        const newName = $('[data-edit-name]', tr)?.value.trim();
        const newVal = Number($('[data-edit-value]', tr)?.value);
        try {
          const res = await api(tr.dataset.updateUrl, 'PUT', {
            name: newName,
            virtual_value: newVal,
          });
          tr.replaceWith(renderGiftRow(res.item));
          toast(res.message || 'Item atualizado!');
        } catch (err) {
          toast(err.message);
        }
        return;
      }

      if (e.target.closest('[data-gi-delete]')) {
        if (!confirm(`Excluir "${tr.dataset.name}" da tabela?`)) return;
        try {
          const res = await api(tr.dataset.deleteUrl, 'DELETE');
          tr.remove();
          toast(res.message || 'Item removido!');
        } catch (err) {
          toast(err.message);
        }
      }
    });
  }
})();