<dialog class="lightbox" data-lightbox-dialog aria-label="Foto ampliada">
  <figure class="lightbox__figura">
    <img src="" alt="" data-lightbox-img>
    <figcaption data-lightbox-legenda></figcaption>
  </figure>
  <button class="lightbox__btn lightbox__fechar" type="button" data-lightbox-fechar aria-label="Fechar"><?= icon('close') ?></button>
  <button class="lightbox__btn lightbox__ant" type="button" data-lightbox-ant aria-label="Foto anterior"><?= icon('arrow') ?></button>
  <button class="lightbox__btn lightbox__prox" type="button" data-lightbox-prox aria-label="Próxima foto"><?= icon('arrow') ?></button>
  <p class="lightbox__contador" data-lightbox-contador aria-live="polite"></p>
</dialog>
