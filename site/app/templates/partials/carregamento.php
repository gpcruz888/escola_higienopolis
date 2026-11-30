<?php
/** Tela de carregamento: borboleta da marca batendo asas, anéis e pontos nas cores da marca.
 *  Aparece uma vez por sessão; sem JS nunca é exibida (só existe com html.js). */
?>
<div class="carregamento" id="carregamento" aria-hidden="true">
  <div class="carregamento__palco">
    <img class="carregamento__borboleta" src="<?= e(url('assets/img/elementos/borboleta-amarela.webp')) ?>" alt="" width="120" height="127">
  </div>
  <span class="carregamento__barra"><i></i></span>
</div>
<script>
(function () {
  var el = document.getElementById('carregamento'), raiz = document.documentElement;
  var visto = false;
  try { visto = sessionStorage.getItem('eh-carregou') === '1'; } catch (e) {}
  if (visto) { el.parentNode.removeChild(el); return; }
  raiz.classList.add('carregando');
  var inicio = Date.now(), MIN = 1900, MAX = 5000, feito = false;
  function sair() {
    if (feito) return; feito = true;
    try { sessionStorage.setItem('eh-carregou', '1'); } catch (e) {}
    var espera = Math.max(0, MIN - (Date.now() - inicio));
    setTimeout(function () {
      el.classList.add('is-saindo');
      raiz.classList.remove('carregando');
      setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 1100);
    }, espera);
  }
  if (document.readyState === 'complete') sair(); else window.addEventListener('load', sair);
  setTimeout(sair, MAX);
})();
</script>
