<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

/**
 * Formulários: definição (conteudo/formularios.php), renderização, validação e envio.
 *
 * Proteções: token CSRF de sessão, campo-isca (honeypot), carimbo de tempo assinado
 * (HMAC) com tempo mínimo/máximo, limite de envios por IP e validação no servidor.
 * O sucesso só é informado depois que o servidor SMTP aceita a mensagem.
 */
final class Forms
{
    public static function all(): array
    {
        static $forms = null;
        if ($forms === null) {
            $forms = require EH_CONTENT . '/formularios.php';
        }
        return $forms;
    }

    public static function get(string $id): ?array
    {
        $f = self::all()[$id] ?? null;
        return $f ? $f + ['id' => $id] : null;
    }

    /* ------------------------------------------------------------ tokens */

    public static function csrfToken(): string
    {
        session_start_safe();
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    private static function secret(): string
    {
        $s = (string) config('app_secret', '');
        if (strlen($s) >= 16 && strpos($s, 'COLE_AQUI') === false) {
            return $s;
        }
        // Sem segredo configurado: usa um segredo por sessão (continua impedindo falsificação).
        session_start_safe();
        if (empty($_SESSION['_secret'])) {
            $_SESSION['_secret'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_secret'];
    }

    public static function timeToken(string $form): string
    {
        $ts = (string) time();
        return $ts . '.' . hash_hmac('sha256', $ts . '|' . $form, self::secret());
    }

    /** Campos ocultos de segurança incluídos em todo formulário. */
    public static function hiddenFields(string $form): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::csrfToken()) . '">'
            . '<input type="hidden" name="_t" value="' . e(self::timeToken($form)) . '">'
            . '<div class="campo-isca" aria-hidden="true"><label for="' . e($form) . '-site">Não preencha este campo</label>'
            . '<input type="text" id="' . e($form) . '-site" name="site_url" tabindex="-1" autocomplete="off"></div>';
    }

    /* ------------------------------------------------------------ envio */

    public static function handle(string $id): void
    {
        $form = self::get($id);
        if (!$form) {
            self::fail(404, 'Formulário não encontrado.', [], $id, null);
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Allow: POST');
            self::fail(405, 'Método não permitido.', [], $id, $form);
        }

        // Corpo maior que post_max_size: o PHP descarta $_POST e $_FILES
        $postMax = self::iniBytes((string) ini_get('post_max_size'));
        if ($postMax > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $postMax) {
            self::fail(413, 'O arquivo enviado é maior do que o permitido. Envie um arquivo menor.', [], $id, $form);
        }

        session_start_safe();
        $csrf = (string) ($_POST['_csrf'] ?? '');
        if ($csrf === '' || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $csrf)) {
            self::fail(419, 'Sua sessão expirou. Recarregue a página e tente novamente.', [], $id, $form);
        }

        if (trim((string) ($_POST['site_url'] ?? '')) !== '') {
            self::log($id, 'bloqueado: honeypot');
            self::fail(422, 'Não foi possível processar o envio. Se o problema continuar, fale conosco pelo WhatsApp.', [], $id, $form);
        }

        $t = (string) ($_POST['_t'] ?? '');
        $parts = explode('.', $t, 2);
        if (count($parts) !== 2 || !ctype_digit($parts[0])
            || !hash_equals(hash_hmac('sha256', $parts[0] . '|' . $id, self::secret()), $parts[1])) {
            self::fail(419, 'Não foi possível validar o formulário. Recarregue a página e tente novamente.', [], $id, $form);
        }
        $age = time() - (int) $parts[0];
        if ($age < (int) config('forms.min_seconds', 3)) {
            self::log($id, 'bloqueado: envio rápido demais');
            self::fail(429, 'O envio foi rápido demais. Aguarde alguns segundos e tente novamente.', [], $id, $form);
        }
        if ($age > (int) config('forms.max_age_seconds', 7200)) {
            self::fail(419, 'O formulário ficou aberto por muito tempo. Recarregue a página e tente novamente.', [], $id, $form);
        }

        if (!self::rateLimit($id)) {
            self::log($id, 'bloqueado: limite de envios');
            self::fail(429, 'Recebemos muitas tentativas a partir desta conexão. Aguarde alguns minutos ou fale conosco pelo WhatsApp.', [], $id, $form);
        }

        [$values, $errors, $files] = self::validate($form);
        if ($errors) {
            self::fail(422, 'Confira os campos destacados.', $errors, $id, $form, $values);
        }

        $smtp = (array) config('smtp', []);
        $to = (array) config('mail.' . $id, []) ?: (array) config('mail.default', []);
        if (!SmtpMailer::isConfigured($smtp) || !$to) {
            self::log($id, 'falha: SMTP não configurado');
            self::fail(503, $form['mensagem_indisponivel'] ?? self::msgIndisponivel(), [], $id, $form, $values);
        }

        $replyTo = null;
        $replyName = null;
        foreach ($form['campos'] as $name => $f) {
            if (($f['tipo'] ?? '') === 'email' && !empty($values[$name])) {
                $replyTo = $values[$name];
            }
            if (!empty($f['nome_remetente']) && !empty($values[$name])) {
                $replyName = $values[$name];
            }
        }

        try {
            $mailer = new SmtpMailer($smtp);
            $mailer->send($to, self::subject($form, $values), self::body($form, $values), $replyTo, $replyName, $files);
        } catch (MailException $ex) {
            self::log($id, 'falha SMTP: ' . $ex->getMessage());
            self::fail(502, 'Não conseguimos enviar sua mensagem agora. Tente novamente em alguns minutos ou fale conosco pelo WhatsApp.', [], $id, $form, $values);
        }

        self::log($id, 'enviado');
        unset($_SESSION['_csrf']); // novo token para o próximo envio
        $msg = $form['mensagem_sucesso'];
        if (wants_json()) {
            json_response(['ok' => true, 'message' => $msg]);
        }
        flash_set('form_ok_' . $id, $msg);
        redirect(self::returnUrl($form) . '#' . $id);
    }

    private static function msgIndisponivel(): string
    {
        return 'O envio pelo site está temporariamente indisponível e sua mensagem NÃO foi enviada. '
            . 'Por favor, fale com a escola pelo WhatsApp ' . site('contato.telefone_exibicao') . ' ou pelo e-mail ' . site('contato.email') . '.';
    }

    /** @return never */
    private static function fail(int $status, string $message, array $errors, string $id, ?array $form, array $values = []): void
    {
        if (wants_json() || !$form) {
            json_response(['ok' => false, 'message' => $message, 'errors' => (object) $errors], $status);
        }
        flash_set('form_err_' . $id, ['message' => $message, 'errors' => $errors, 'values' => $values]);
        redirect(self::returnUrl($form) . '#' . $id);
    }

    private static function returnUrl(array $form): string
    {
        $back = (string) ($_POST['_volta'] ?? '');
        $allowed = $form['paginas'] ?? [];
        if ($back !== '' && in_array($back, $allowed, true)) {
            return url($back);
        }
        return url($allowed[0] ?? '');
    }

    /* ------------------------------------------------------------ validação */

    /** @return array{0: array, 1: array, 2: array} valores, erros, anexos */
    public static function validate(array $form): array
    {
        $values = [];
        $errors = [];
        $files = [];
        foreach ($form['campos'] as $name => $f) {
            $tipo = $f['tipo'] ?? 'text';
            $req = !empty($f['obrigatorio']);
            $label = $f['rotulo'];

            if ($tipo === 'arquivo') {
                $res = self::validateFile($name, $f, $req);
                if (is_string($res)) {
                    $errors[$name] = $res;
                } elseif (is_array($res)) {
                    $files[] = $res;
                    $values[$name] = $res['name'];
                }
                continue;
            }

            $raw = $_POST[$name] ?? ($tipo === 'checkboxes' ? [] : '');
            if ($tipo === 'checkboxes') {
                $raw = is_array($raw) ? $raw : [];
                $opts = array_keys($f['opcoes']);
                $vals = array_values(array_intersect($opts, array_map('strval', $raw)));
                $values[$name] = $vals;
                if ($req && !$vals) {
                    $errors[$name] = $f['erro'] ?? 'Selecione ao menos uma opção.';
                }
                continue;
            }
            if ($tipo === 'aceite') {
                $ok = ($raw === '1' || $raw === 'on' || $raw === 'sim');
                $values[$name] = $ok;
                if ($req && !$ok) {
                    $errors[$name] = $f['erro'] ?? 'É necessário aceitar para continuar.';
                }
                continue;
            }

            $v = is_string($raw) ? trim(str_replace("\0", '', $raw)) : '';
            if ($tipo !== 'textarea') {
                $v = preg_replace('/\s+/u', ' ', $v);
            }
            $values[$name] = $v;
            $max = (int) ($f['max'] ?? ($tipo === 'textarea' ? 3000 : 150));
            if ($v === '') {
                if ($req) {
                    $errors[$name] = $f['erro'] ?? ('Informe ' . mb_strtolower($label) . '.');
                }
                continue;
            }
            if (!mb_check_encoding($v, 'UTF-8')) {
                $errors[$name] = 'Texto inválido.';
                continue;
            }
            if (mb_strlen($v) > $max) {
                $errors[$name] = "Use no máximo {$max} caracteres.";
                continue;
            }
            switch ($tipo) {
                case 'email':
                    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) {
                        $errors[$name] = 'Informe um e-mail válido.';
                    }
                    break;
                case 'tel':
                    $digits = preg_replace('/\D/', '', $v);
                    if (strlen($digits) < 10 || strlen($digits) > 13) {
                        $errors[$name] = 'Informe um telefone com DDD.';
                    }
                    break;
                case 'select':
                case 'radio':
                    if (!array_key_exists($v, $f['opcoes'])) {
                        $errors[$name] = 'Selecione uma opção válida.';
                    }
                    break;
                case 'textarea':
                    if (preg_match_all('#https?://#i', $v) > 3) {
                        $errors[$name] = 'Sua mensagem contém links demais.';
                    }
                    break;
            }
        }
        return [$values, $errors, $files];
    }

    /** @return array|string|null anexo, mensagem de erro ou null (sem arquivo) */
    private static function validateFile(string $name, array $f, bool $req)
    {
        $file = $_FILES[$name] ?? null;
        $maxMb = (int) config('forms.upload_max_mb', 5);
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $req ? ($f['erro'] ?? 'Anexe o arquivo.') : null;
        }
        if (is_array($file['error'])) {
            return 'Envie apenas um arquivo.';
        }
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return "O arquivo deve ter no máximo {$maxMb} MB.";
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return 'Não foi possível receber o arquivo. Tente novamente.';
        }
        if ($file['size'] > $maxMb * 1024 * 1024) {
            return "O arquivo deve ter no máximo {$maxMb} MB.";
        }
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        $allowed = $f['tipos'] ?? ['pdf' => 'application/pdf'];
        if (!isset($allowed[$ext])) {
            return 'Formato não aceito. Envie ' . strtoupper(implode(', ', array_keys($allowed))) . '.';
        }
        $mime = '';
        if (function_exists('finfo_open')) {
            $fi = finfo_open(FILEINFO_MIME_TYPE);
            $mime = (string) finfo_file($fi, $file['tmp_name']);
            finfo_close($fi);
            $ok = (array) $allowed[$ext];
            // DOCX é detectado como zip por algumas versões do libmagic
            if ($ext === 'docx') {
                $ok[] = 'application/zip';
                $ok[] = 'application/octet-stream';
            }
            if (!in_array($mime, $ok, true)) {
                return 'O conteúdo do arquivo não corresponde ao formato informado.';
            }
        }
        $base = preg_replace('/[^A-Za-z0-9._\- ]/', '', sem_acentos(pathinfo((string) $file['name'], PATHINFO_FILENAME)));
        $base = trim(substr((string) $base, 0, 60)) ?: 'curriculo';
        return [
            'name' => $base . '.' . $ext,
            'type' => is_array($allowed[$ext]) ? $allowed[$ext][0] : $allowed[$ext],
            'data' => (string) file_get_contents($file['tmp_name']),
        ];
    }

    /* ------------------------------------------------------------ e-mail */

    private static function subject(array $form, array $values): string
    {
        $subject = $form['assunto'];
        foreach ($values as $k => $v) {
            if (is_string($v)) {
                $subject = str_replace('{' . $k . '}', $v, $subject);
            }
        }
        return preg_replace('/\{[a-z_]+\}/', '', $subject);
    }

    private static function body(array $form, array $values): string
    {
        $lines = [];
        $lines[] = $form['titulo_email'];
        $lines[] = str_repeat('=', mb_strlen($form['titulo_email']));
        $lines[] = '';
        foreach ($form['campos'] as $name => $f) {
            $v = $values[$name] ?? '';
            $tipo = $f['tipo'] ?? 'text';
            if ($tipo === 'aceite') {
                $v = $v ? 'Sim (' . date('d/m/Y H:i') . ')' : 'Não';
            } elseif ($tipo === 'checkboxes') {
                $v = implode(', ', array_map(function ($k) use ($f) {
                    return $f['opcoes'][$k] ?? $k;
                }, (array) $v));
            } elseif (in_array($tipo, ['select', 'radio'], true) && $v !== '') {
                $v = $f['opcoes'][$v] ?? $v;
            } elseif ($tipo === 'arquivo' && $v !== '') {
                $v = 'em anexo: ' . $v;
            }
            $v = trim((string) $v);
            if ($tipo === 'textarea' && $v !== '') {
                $lines[] = $f['rotulo'] . ':';
                $lines[] = $v;
                $lines[] = '';
            } else {
                $lines[] = $f['rotulo'] . ': ' . ($v === '' ? '—' : $v);
            }
        }
        $lines[] = '';
        $lines[] = '—';
        $lines[] = 'Enviado pelo site em ' . date('d/m/Y \à\s H:i') . ' (horário de Brasília).';
        if (!empty($form['observacao_email'])) {
            $lines[] = $form['observacao_email'];
        }
        $lines[] = 'Responda este e-mail para falar diretamente com quem preencheu o formulário.';
        return implode("\n", $lines);
    }

    /* ------------------------------------------------------------ infraestrutura */

    private static function rateLimit(string $id): bool
    {
        $dir = EH_STORAGE . '/ratelimit';
        if (!is_dir($dir) || !is_writable($dir)) {
            return true;
        }
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0');
        $key = hash('sha256', $ip . '|' . self::secretForFiles());
        $file = $dir . '/' . substr($key, 0, 40) . '.json';
        $limit = (int) config('forms.rate_limit', 5);
        $window = (int) config('forms.rate_window', 900);
        $now = time();
        $fh = @fopen($file, 'c+');
        if (!$fh) {
            return true;
        }
        flock($fh, LOCK_EX);
        $data = json_decode((string) stream_get_contents($fh), true) ?: [];
        $data = array_values(array_filter($data, function ($ts) use ($now, $window) {
            return is_int($ts) && $ts > $now - $window;
        }));
        $allowed = count($data) < $limit;
        if ($allowed) {
            $data[] = $now;
        }
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($data));
        flock($fh, LOCK_UN);
        fclose($fh);
        // limpeza ocasional de arquivos antigos
        if (random_int(1, 50) === 1) {
            foreach (glob($dir . '/*.json') ?: [] as $old) {
                if (filemtime($old) < $now - 86400) {
                    @unlink($old);
                }
            }
        }
        return $allowed;
    }

    private static function secretForFiles(): string
    {
        $s = (string) config('app_secret', '');
        return $s !== '' ? $s : 'eh';
    }

    /** Registro técnico SEM dados pessoais. */
    private static function log(string $id, string $msg): void
    {
        $dir = EH_STORAGE . '/logs';
        if (!is_dir($dir) || !is_writable($dir)) {
            return;
        }
        $line = date('c') . "\t" . $id . "\t" . str_replace(["\n", "\r", "\t"], ' ', $msg) . "\n";
        @file_put_contents($dir . '/formularios.log', $line, FILE_APPEND | LOCK_EX);
    }

    private static function iniBytes(string $v): int
    {
        $v = trim($v);
        if ($v === '') {
            return 0;
        }
        $n = (int) $v;
        switch (strtolower(substr($v, -1))) {
            case 'g':
                $n *= 1024;
                // no break
            case 'm':
                $n *= 1024;
                // no break
            case 'k':
                $n *= 1024;
        }
        return $n;
    }

    /* ------------------------------------------------------------ renderização */

    /** Estado do formulário vindo de um envio sem JavaScript (erros/sucesso). */
    public static function state(string $id): array
    {
        return [
            'ok' => flash_get('form_ok_' . $id),
            'err' => flash_get('form_err_' . $id),
        ];
    }
}
