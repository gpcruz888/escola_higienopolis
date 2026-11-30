<?php
/** Renderiza um formulário de conteudo/formularios.php. @var string $id  @var string $volta (rota de retorno) */
$form = Forms::get($id);
$state = Forms::state($id);
$err = $state['err'] ?: [];
$errors = $err['errors'] ?? [];
$values = $err['values'] ?? [];
$hasFile = false;
foreach ($form['campos'] as $f) {
    if (($f['tipo'] ?? '') === 'arquivo') {
        $hasFile = true;
    }
}
$maxMb = (int) config('forms.upload_max_mb', 5);
?>
<form class="form" id="<?= e($id) ?>" action="<?= e(url('enviar/' . $id)) ?>" method="post" data-form<?= $hasFile ? ' enctype="multipart/form-data"' : '' ?> aria-labelledby="<?= e($id) ?>-titulo">
  <h2 class="form__titulo" id="<?= e($id) ?>-titulo"><?= e($titulo ?? $form['titulo']) ?></h2>
  <p class="form__nota">Campos com <span aria-hidden="true">*</span><span class="sr">asterisco</span> são obrigatórios.</p>

  <div class="form__status<?= $state['ok'] ? ' is-ok' : ($err ? ' is-erro' : '') ?>" role="status" aria-live="polite" data-status tabindex="-1"><?php
    if ($state['ok']) {
        echo icon('check') . '<p>' . e($state['ok']) . '</p>';
    } elseif ($err) {
        echo '<p>' . e($err['message']) . '</p>';
    }
  ?></div>

  <?= Forms::hiddenFields($id) ?>
  <input type="hidden" name="_volta" value="<?= e($volta ?? ($form['paginas'][0] ?? '')) ?>">

  <div class="form__grade">
  <?php foreach ($form['campos'] as $name => $f):
      $fid = $id . '-' . $name;
      $tipo = $f['tipo'] ?? 'text';
      $req = !empty($f['obrigatorio']);
      $val = $values[$name] ?? ($tipo === 'checkboxes' ? [] : '');
      $erro = $errors[$name] ?? '';
      $desc = $erro ? $fid . '-erro' : '';
      $cls = 'campo campo--' . $tipo . (!empty($f['meia']) ? ' campo--meia' : '') . ($erro ? ' is-invalido' : '');
      $reqAttr = $req ? ' required aria-required="true"' : '';
      $msgAttr = ' data-erro="' . e($f['erro'] ?? '') . '"';
  ?>
    <?php if (in_array($tipo, ['radio', 'checkboxes'], true)): ?>
    <fieldset class="<?= e($cls) ?>" data-campo="<?= e($name) ?>"<?= $req ? ' data-obrigatorio' : '' ?><?= $msgAttr ?><?= $desc ? ' aria-describedby="' . e($desc) . '"' : '' ?>>
      <legend><?= e($f['rotulo']) ?><?= $req ? ' <span class="req" aria-hidden="true">*</span>' : '' ?></legend>
      <div class="opcoes">
      <?php foreach ($f['opcoes'] as $ov => $ol): $checked = $tipo === 'checkboxes' ? in_array($ov, (array) $val, true) : ((string) $val === (string) $ov); ?>
        <label class="opcao">
          <input type="<?= $tipo === 'checkboxes' ? 'checkbox' : 'radio' ?>" name="<?= e($name) ?><?= $tipo === 'checkboxes' ? '[]' : '' ?>" value="<?= e($ov) ?>"<?= $checked ? ' checked' : '' ?>>
          <span><?= e($ol) ?></span>
        </label>
      <?php endforeach ?>
      </div>
      <p class="campo__erro" id="<?= e($fid) ?>-erro" data-erro-msg><?= e($erro) ?></p>
    </fieldset>
    <?php elseif ($tipo === 'aceite'): ?>
    <div class="<?= e($cls) ?>" data-campo="<?= e($name) ?>">
      <label class="opcao opcao--aceite">
        <input type="checkbox" id="<?= e($fid) ?>" name="<?= e($name) ?>" value="1"<?= !empty($val) ? ' checked' : '' ?><?= $reqAttr ?><?= $msgAttr ?><?= $erro ? ' aria-invalid="true"' : '' ?> aria-describedby="<?= e($fid) ?>-erro">
        <span>Li e aceito a <a href="<?= e(url('politica-de-privacidade')) ?>" target="_blank">Política de Privacidade (LGPD)</a> <span class="req" aria-hidden="true">*</span></span>
      </label>
      <p class="campo__erro" id="<?= e($fid) ?>-erro" data-erro-msg><?= e($erro) ?></p>
    </div>
    <?php else: ?>
    <div class="<?= e($cls) ?>" data-campo="<?= e($name) ?>">
      <label for="<?= e($fid) ?>"><?= e($f['rotulo']) ?><?= $req ? ' <span class="req" aria-hidden="true">*</span>' : '' ?></label>
      <?php
      $common = ' id="' . e($fid) . '" name="' . e($name) . '"' . $reqAttr . $msgAttr
          . ($erro ? ' aria-invalid="true"' : '') . ' aria-describedby="' . e($fid) . '-erro"';
      if ($tipo === 'textarea'): ?>
        <textarea<?= $common ?> rows="5" maxlength="<?= (int) ($f['max'] ?? 3000) ?>"><?= e($val) ?></textarea>
      <?php elseif ($tipo === 'select'): ?>
        <div class="select"><select<?= $common ?>>
          <?php foreach ($f['opcoes'] as $ov => $ol): ?>
          <option value="<?= e($ov) ?>"<?= (string) $val === (string) $ov && $val !== '' ? ' selected' : '' ?>><?= e($ol) ?></option>
          <?php endforeach ?>
        </select><?= icon('chevron', 'icon icon--sm') ?></div>
      <?php elseif ($tipo === 'arquivo'): ?>
        <input type="file"<?= $common ?> accept="<?= e(implode(',', array_map(function ($x) { return '.' . $x; }, array_keys($f['tipos'])))) ?>" data-max-mb="<?= $maxMb ?>">
      <?php else: ?>
        <input type="<?= e($tipo) ?>"<?= $common ?> value="<?= e($val) ?>" maxlength="<?= (int) ($f['max'] ?? 150) ?>"<?= !empty($f['autocomplete']) ? ' autocomplete="' . e($f['autocomplete']) . '"' : '' ?><?= !empty($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '' ?><?= $tipo === 'tel' ? ' inputmode="tel"' : '' ?>>
      <?php endif ?>
      <p class="campo__erro" id="<?= e($fid) ?>-erro" data-erro-msg><?= e($erro) ?></p>
    </div>
    <?php endif ?>
  <?php endforeach ?>
  </div>

  <button class="btn btn--primario form__enviar" type="submit" data-enviar>
    <span class="form__rotulo"><?= e($form['botao']) ?></span>
    <span class="form__carregando" aria-hidden="true"></span>
  </button>
</form>
