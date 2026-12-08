(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const csrf = $('meta[name="csrf-token"]')?.content;
  const fmt = n => Number(n).toLocaleString('pt-BR');

  function toast(msg) {
    const t = $('#toast'); if (!t) return;
    t.textContent = msg; t.hidden = false;
    clearTimeout(toast._t); toast._t = setTimeout(() => (t.hidden = true), 2500);
  }

  async function api(url, method = 'GET', body) {
    const res = await fetch(url, {
      method,
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: body ? JSON.stringify(body) : undefined,
      credentials: 'same-origin',
    });
    if (!res.ok) throw new Error((await res.json().catch(() => ({}))).message || 'Erro na requisição');
    return res.json();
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
    const state = {
      status: 'aguardando', remaining: 60, topBid: 0, topBidder: null, bids: [],
      balance: Number(page.dataset.balance || 0), prize: null, prizes: [],
    };
    const el = {
      badge: $('#prize-badge'), timer: $('#timer'), top: $('#top-bid'), bidder: $('#top-bidder'),
      bids: $('#bids'), bal: $('#my-balance'), status: $('#round-status'), input: $('#bid-value'),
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
      el.bal.textContent = fmt(state.balance);
      $$('[data-wallet-balance]').forEach(w => (w.textContent = fmt(state.balance)));

      if (state.prize) {
        if (el.prizeName) el.prizeName.textContent = state.prize.name;
        if (el.prizeIcon) {
          el.prizeIcon.innerHTML = state.prize.photo_path
            ? `<img src="${state.prize.photo_path}" alt="${state.prize.name}">`
            : '🎁';
        }
      }

      if (Array.isArray(state.prizes) && state.prizes.length && el.prizesList) {
        el.prizesList.innerHTML = state.prizes.map(p => {
          const label = p.status === 'active' ? 'Ao vivo' : p.status === 'finished' ? (p.winner ? `Ganho: ${p.winner}` : 'Encerrado') : 'Aguardando';
          const cls = p.status === 'active' ? 'badge is-live' : p.status === 'finished' ? 'badge is-won' : 'badge';
          return `<li><span>🎁 ${p.name}</span><span class="${cls}">${label}</span></li>`;
        }).join('');
      }

      el.bids.innerHTML = state.bids.length
        ? state.bids.map(b => `<li><span>${b.user}</span><b>${fmt(b.amount)} Coins</b></li>`).join('')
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
      if (amount > state.balance) return toast('Saldo insuficiente.');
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
})();