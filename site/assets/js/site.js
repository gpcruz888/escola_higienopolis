/* Escola Higienópolis — interações do site (sem dependências). */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var reduzMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var mobile = window.matchMedia('(max-width: 1080px)');

  /* ---------------------------------------------------- topo */
  var topo = $('[data-topo]');
  if (topo) {
    var onScroll = function () { topo.classList.toggle('is-rolado', window.scrollY > 12); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------------------------------------------------- menu mobile */
  var nav = $('[data-nav]');
  var botaoMenu = $('[data-menu]');
  function fecharMenu(devolverFoco) {
    if (!nav || !botaoMenu) return;
    nav.classList.remove('is-aberto');
    botaoMenu.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('menu-aberto');
    if (devolverFoco) botaoMenu.focus();
  }
  if (nav && botaoMenu) {
    botaoMenu.addEventListener('click', function () {
      var abrir = botaoMenu.getAttribute('aria-expanded') !== 'true';
      nav.classList.toggle('is-aberto', abrir);
      botaoMenu.setAttribute('aria-expanded', String(abrir));
      document.body.classList.toggle('menu-aberto', abrir);
      if (abrir) {
        var primeiro = $('.nav__link', nav);
        if (primeiro) primeiro.focus();
      }
    });
    mobile.addEventListener && mobile.addEventListener('change', function () { fecharMenu(false); fecharSubs(); });
  }

  /* ---------------------------------------------------- submenus */
  var gatilhos = $$('[data-sub]');
  function fecharSubs(exceto) {
    gatilhos.forEach(function (g) {
      if (g === exceto) return;
      g.setAttribute('aria-expanded', 'false');
      g.parentNode.classList.remove('is-aberto');
    });
  }
  gatilhos.forEach(function (g) {
    var item = g.parentNode;
    var timer;
    g.addEventListener('click', function () {
      var abrir = g.getAttribute('aria-expanded') !== 'true';
      fecharSubs(g);
      g.setAttribute('aria-expanded', String(abrir));
      item.classList.toggle('is-aberto', abrir);
    });
    // desktop: abre ao passar o mouse
    item.addEventListener('mouseenter', function () {
      if (mobile.matches) return;
      clearTimeout(timer);
      fecharSubs(g);
      g.setAttribute('aria-expanded', 'true');
      item.classList.add('is-aberto');
    });
    item.addEventListener('mouseleave', function () {
      if (mobile.matches) return;
      timer = setTimeout(function () {
        g.setAttribute('aria-expanded', 'false');
        item.classList.remove('is-aberto');
      }, 180);
    });
    item.addEventListener('focusout', function (ev) {
      if (mobile.matches) return;
      if (!item.contains(ev.relatedTarget)) {
        g.setAttribute('aria-expanded', 'false');
        item.classList.remove('is-aberto');
      }
    });
  });
  document.addEventListener('click', function (ev) {
    if (!mobile.matches && !ev.target.closest('.nav__item--sub')) fecharSubs();
  });
  document.addEventListener('keydown', function (ev) {
    if (ev.key !== 'Escape') return;
    var aberto = gatilhos.filter(function (g) { return g.getAttribute('aria-expanded') === 'true'; })[0];
    if (aberto && !mobile.matches) { fecharSubs(); aberto.focus(); return; }
    if (nav && nav.classList.contains('is-aberto')) fecharMenu(true);
  });
  // links de âncora dentro do menu fecham o painel
  if (nav) nav.addEventListener('click', function (ev) { if (ev.target.closest('a')) fecharMenu(false); });

  /* ---------------------------------------------------- revelação ao rolar */
  var revelar = $$('[data-reveal], .circulo-foto');
  if ('IntersectionObserver' in window && !reduzMovimento) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-visivel'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revelar.forEach(function (el) { io.observe(el); });
  } else {
    document.documentElement.classList.add('no-reveal');
    revelar.forEach(function (el) { el.classList.add('is-visivel'); });
  }

  /* ---------------------------------------------------- parallax suave dos elementos */
  var flutuantes = $$('.hero-home .deco, .hero-int .deco');
  if (flutuantes.length && !reduzMovimento) {
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        var y = Math.min(window.scrollY, 800);
        flutuantes.forEach(function (el, i) {
          el.style.transform = 'translate3d(0,' + (y * (i % 2 ? 0.08 : -0.06)).toFixed(1) + 'px,0)';
        });
        ticking = false;
      });
    }, { passive: true });
  }

  /* ---------------------------------------------------- filtros (infraestrutura) */
  $$('[data-filtro-area]').forEach(function (area) {
    var grupo = $('[data-filtros]', area);
    if (!grupo) return;
    grupo.hidden = false;
    var itens = $$('[data-grupos]', area);
    var status = $('[data-filtro-status]', area);
    grupo.addEventListener('click', function (ev) {
      var b = ev.target.closest('[data-filtro]');
      if (!b) return;
      var f = b.getAttribute('data-filtro');
      $$('[data-filtro]', grupo).forEach(function (x) {
        var on = x === b;
        x.classList.toggle('is-ativo', on);
        x.setAttribute('aria-pressed', String(on));
      });
      var n = 0;
      itens.forEach(function (it) {
        var mostra = f === 'todos' || (' ' + it.getAttribute('data-grupos') + ' ').indexOf(' ' + f + ' ') !== -1;
        it.classList.toggle('is-oculto', !mostra);
        if (mostra) { n++; it.classList.add('is-visivel'); }
      });
      if (status) status.textContent = n + (n === 1 ? ' espaço exibido' : ' espaços exibidos');
    });
  });

  /* ---------------------------------------------------- lightbox */
  var dlg = $('[data-lightbox-dialog]');
  if (dlg && typeof dlg.showModal === 'function') {
    var img = $('[data-lightbox-img]', dlg);
    var leg = $('[data-lightbox-legenda]', dlg);
    var cont = $('[data-lightbox-contador]', dlg);
    var lista = [];
    var atual = 0;
    var origem = null;
    var mostrar = function (i) {
      atual = (i + lista.length) % lista.length;
      var b = lista[atual];
      img.src = b.getAttribute('data-lightbox');
      img.alt = b.getAttribute('data-alt') || '';
      leg.textContent = b.getAttribute('data-legenda') || '';
      cont.textContent = (atual + 1) + ' / ' + lista.length;
    };
    document.addEventListener('click', function (ev) {
      var b = ev.target.closest('[data-lightbox]');
      if (!b) return;
      var galeria = b.closest('[data-galeria]');
      lista = $$('[data-lightbox]', galeria || document).filter(function (x) { return !x.closest('.is-oculto'); });
      origem = b;
      dlg.classList.toggle('lightbox--unica', lista.length < 2);
      mostrar(lista.indexOf(b));
      dlg.showModal();
    });
    $('[data-lightbox-fechar]', dlg).addEventListener('click', function () { dlg.close(); });
    $('[data-lightbox-ant]', dlg).addEventListener('click', function () { mostrar(atual - 1); });
    $('[data-lightbox-prox]', dlg).addEventListener('click', function () { mostrar(atual + 1); });
    dlg.addEventListener('click', function (ev) { if (ev.target === dlg) dlg.close(); });
    dlg.addEventListener('keydown', function (ev) {
      if (ev.key === 'ArrowLeft') mostrar(atual - 1);
      if (ev.key === 'ArrowRight') mostrar(atual + 1);
    });
    dlg.addEventListener('close', function () { img.src = ''; if (origem) origem.focus(); });
    var x0 = null;
    dlg.addEventListener('touchstart', function (ev) { x0 = ev.touches[0].clientX; }, { passive: true });
    dlg.addEventListener('touchend', function (ev) {
      if (x0 === null) return;
      var dx = ev.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 50) mostrar(atual + (dx < 0 ? 1 : -1));
      x0 = null;
    });
  } else if (dlg) {
    // navegador sem <dialog>: abre a imagem diretamente
    document.addEventListener('click', function (ev) {
      var b = ev.target.closest('[data-lightbox]');
      if (b) window.open(b.getAttribute('data-lightbox'), '_blank', 'noopener');
    });
  }

  /* ---------------------------------------------------- acordeão animado */
  if (!reduzMovimento) {
    $$('.acordeao__item').forEach(function (d) {
      var summary = $('summary', d);
      var corpo = $('.acordeao__corpo', d);
      summary.addEventListener('click', function (ev) {
        ev.preventDefault();
        if (d.open) {
          var h = corpo.offsetHeight;
          corpo.animate([{ height: h + 'px', opacity: 1 }, { height: '0px', opacity: 0 }], { duration: 280, easing: 'ease-out' })
            .onfinish = function () { d.open = false; };
        } else {
          d.open = true;
          var alvo = corpo.offsetHeight;
          corpo.animate([{ height: '0px', opacity: 0 }, { height: alvo + 'px', opacity: 1 }], { duration: 320, easing: 'ease-out' });
        }
      });
    });
  }

  /* ---------------------------------------------------- mapa sob demanda */
  $$('[data-mapa]').forEach(function (m) {
    var b = $('[data-mapa-carregar]', m);
    if (!b) return;
    b.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = m.getAttribute('data-src');
      f.title = 'Mapa: localização da Escola Higienópolis';
      f.loading = 'lazy';
      f.referrerPolicy = 'no-referrer-when-downgrade';
      f.setAttribute('allowfullscreen', '');
      m.innerHTML = '';
      m.appendChild(f);
    });
  });

  /* ---------------------------------------------------- copiar link */
  $$('[data-copiar]').forEach(function (b) {
    b.addEventListener('click', function () {
      var txt = b.getAttribute('data-copiar');
      var ok = function () { var o = b.textContent; b.textContent = 'Link copiado'; setTimeout(function () { b.textContent = o; }, 2000); };
      if (navigator.clipboard) navigator.clipboard.writeText(txt).then(ok, function () { window.prompt('Copie o link:', txt); });
      else window.prompt('Copie o link:', txt);
    });
  });

  /* ---------------------------------------------------- formulários */
  $$('[data-form]').forEach(function (form) {
    form.setAttribute('novalidate', '');
    var status = $('[data-status]', form);
    var enviar = $('[data-enviar]', form);

    function campoDe(el) { return el.closest('[data-campo]'); }
    function setErro(campo, msg) {
      if (!campo) return;
      var p = $('[data-erro-msg]', campo);
      campo.classList.toggle('is-invalido', !!msg);
      if (p) p.textContent = msg || '';
      $$('input, select, textarea', campo).forEach(function (i) {
        if (msg) i.setAttribute('aria-invalid', 'true'); else i.removeAttribute('aria-invalid');
      });
    }
    function setStatus(tipo, msg) {
      status.className = 'form__status' + (tipo ? ' is-' + tipo : '');
      status.innerHTML = '';
      if (tipo === 'ok') {
        status.insertAdjacentHTML('beforeend', '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9.5 16.2-4.2-4.2-1.4 1.4 5.6 5.6L21 7.4 19.6 6 9.5 16.2Z" fill="currentColor"/></svg>');
      }
      if (msg) {
        var p = document.createElement('p');
        p.textContent = msg;
        status.appendChild(p);
      }
    }

    function validarCampo(campo) {
      var msgPadrao = campo.getAttribute('data-erro') || '';
      var grupo = campo.tagName === 'FIELDSET';
      if (grupo) {
        if (!campo.hasAttribute('data-obrigatorio')) return '';
        return $$('input:checked', campo).length ? '' : (msgPadrao || 'Selecione uma opção.');
      }
      var el = $('input, select, textarea', campo);
      if (!el) return '';
      var msg = el.getAttribute('data-erro') || '';
      var v = el.type === 'checkbox' ? el.checked : (el.value || '').trim();
      if (el.required && !v) {
        if (el.type === 'file') return msg || 'Anexe o arquivo.';
        if (el.type === 'checkbox') return msg || 'É necessário aceitar para continuar.';
        var rot = $('label', campo);
        return msg || ('Preencha: ' + (rot ? rot.textContent.replace('*', '').trim() : 'campo obrigatório') + '.');
      }
      if (!v) return '';
      if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Informe um e-mail válido.';
      if (el.type === 'tel') {
        var d = v.replace(/\D/g, '');
        if (d.length < 10 || d.length > 13) return 'Informe um telefone com DDD.';
      }
      if (el.type === 'file' && el.files && el.files[0]) {
        var max = parseInt(el.getAttribute('data-max-mb') || '5', 10);
        if (el.files[0].size > max * 1024 * 1024) return 'O arquivo deve ter no máximo ' + max + ' MB.';
        var aceitos = (el.getAttribute('accept') || '').toLowerCase().split(',');
        var ext = '.' + el.files[0].name.split('.').pop().toLowerCase();
        if (aceitos.length && aceitos.indexOf(ext) === -1) return 'Formato não aceito. Envie ' + aceitos.join(', ').toUpperCase().replace(/\./g, '') + '.';
      }
      return '';
    }

    // máscara leve de telefone
    $$('input[type="tel"]', form).forEach(function (t) {
      t.addEventListener('input', function () {
        var d = t.value.replace(/\D/g, '').slice(0, 13);
        if (d.length > 11 && d.indexOf('55') === 0) { t.value = '+' + d; return; }
        if (d.length <= 2) t.value = d.length ? '(' + d : '';
        else if (d.length <= 6) t.value = '(' + d.slice(0, 2) + ') ' + d.slice(2);
        else if (d.length <= 10) t.value = '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6);
        else t.value = '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7, 11);
      });
    });

    // validação ao sair do campo e correção em tempo real
    $$('[data-campo]', form).forEach(function (campo) {
      campo.addEventListener('focusout', function (ev) {
        if (campo.tagName === 'FIELDSET' && campo.contains(ev.relatedTarget)) return;
        if (campo.classList.contains('is-invalido') || (ev.target.value || '').trim()) setErro(campo, validarCampo(campo));
      });
      campo.addEventListener('change', function () { if (campo.classList.contains('is-invalido')) setErro(campo, validarCampo(campo)); });
      campo.addEventListener('input', function () { if (campo.classList.contains('is-invalido')) setErro(campo, validarCampo(campo)); });
    });

    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (form.classList.contains('is-enviando')) return;
      var primeiroErro = null;
      $$('[data-campo]', form).forEach(function (campo) {
        var msg = validarCampo(campo);
        setErro(campo, msg);
        if (msg && !primeiroErro) primeiroErro = campo;
      });
      if (primeiroErro) {
        setStatus('erro', 'Confira os campos destacados.');
        var foco = $('input, select, textarea', primeiroErro);
        if (foco) foco.focus();
        return;
      }

      if (!window.fetch || !window.FormData) { form.submit(); return; }

      form.classList.add('is-enviando');
      enviar.setAttribute('aria-busy', 'true');
      setStatus('', 'Enviando…');
      status.className = 'form__status';

      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin'
      }).then(function (res) {
        return res.json().catch(function () { return { ok: false, message: 'Resposta inesperada do servidor.' }; })
          .then(function (data) { return { res: res, data: data }; });
      }).then(function (r) {
        // Sucesso SOMENTE quando o servidor confirma (HTTP 2xx e ok === true)
        if (r.res.ok && r.data && r.data.ok === true) {
          setStatus('ok', r.data.message);
          form.classList.add('is-concluido');
          form.reset();
          status.focus();
          status.scrollIntoView({ behavior: reduzMovimento ? 'auto' : 'smooth', block: 'center' });
          return;
        }
        var erros = (r.data && r.data.errors) || {};
        var primeiro = null;
        Object.keys(erros).forEach(function (nome) {
          var campo = form.querySelector('[data-campo="' + nome + '"]');
          setErro(campo, erros[nome]);
          if (!primeiro && campo) primeiro = campo;
        });
        setStatus('erro', (r.data && r.data.message) || 'Não foi possível enviar. Tente novamente.');
        if (primeiro) { var f = $('input, select, textarea', primeiro); if (f) f.focus(); } else status.focus();
      }).catch(function () {
        setStatus('erro', 'Sem conexão com o servidor. Sua mensagem NÃO foi enviada. Verifique sua internet e tente novamente.');
        status.focus();
      }).then(function () {
        form.classList.remove('is-enviando');
        enviar.removeAttribute('aria-busy');
      });
    });
  });
})();
