<?php
declare(strict_types=1);

defined('EH_ROOT') || exit;

final class MailException extends RuntimeException
{
}

/**
 * Cliente SMTP sem dependências externas.
 * Suporta SMTPS (465), STARTTLS (587), AUTH PLAIN/LOGIN, UTF-8 e anexos.
 * Só retorna sucesso quando o servidor aceita a mensagem (código 250 após DATA).
 */
final class SmtpMailer
{
    /** @var array */
    private $cfg;
    /** @var resource|null */
    private $sock;
    /** @var string[] */
    private $log = [];

    public function __construct(array $cfg)
    {
        $this->cfg = $cfg + [
            'host' => '', 'port' => 587, 'encryption' => 'tls', 'username' => '', 'password' => '',
            'from_email' => '', 'from_name' => '', 'timeout' => 20, 'verify_peer' => true,
        ];
    }

    public static function isConfigured(array $cfg): bool
    {
        return !empty($cfg['host']) && !empty($cfg['from_email'])
            && filter_var($cfg['from_email'], FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * @param string[] $to
     * @param array{name:string,type:string,data:string}[] $attachments
     * @return string Message-ID aceito pelo servidor
     */
    public function send(array $to, string $subject, string $text, ?string $replyTo = null, ?string $replyName = null, array $attachments = []): string
    {
        if (!self::isConfigured($this->cfg)) {
            throw new MailException('SMTP não configurado.');
        }
        $to = array_values(array_filter($to, function ($a) {
            return filter_var($a, FILTER_VALIDATE_EMAIL) !== false;
        }));
        if (!$to) {
            throw new MailException('Nenhum destinatário válido configurado.');
        }
        $from = $this->cfg['from_email'];
        $domain = substr(strrchr($from, '@') ?: '@localhost', 1);
        $messageId = sprintf('<%s@%s>', bin2hex(random_bytes(12)), $domain);
        $message = $this->buildMessage($to, $subject, $text, $replyTo, $replyName, $attachments, $messageId);

        try {
            $this->connect();
            $this->cmd('MAIL FROM:<' . $from . '>', [250]);
            foreach ($to as $rcpt) {
                $this->cmd('RCPT TO:<' . $rcpt . '>', [250, 251]);
            }
            $this->cmd('DATA', [354]);
            // dot-stuffing (RFC 5321 §4.5.2)
            $data = preg_replace('/^\./m', '..', $message);
            $this->write($data . "\r\n.\r\n");
            $this->expect([250]);
            $this->quit();
        } catch (Throwable $ex) {
            $this->close();
            throw $ex instanceof MailException ? $ex : new MailException($ex->getMessage(), 0, $ex);
        }
        return $messageId;
    }

    /** Diagnóstico sem enviar mensagem: conecta, autentica e encerra. */
    public function test(): void
    {
        try {
            $this->connect();
            $this->quit();
        } catch (Throwable $ex) {
            $this->close();
            throw $ex instanceof MailException ? $ex : new MailException($ex->getMessage(), 0, $ex);
        }
    }

    public function transcript(): array
    {
        return $this->log;
    }

    /* ------------------------------------------------------------ conexão */

    private function connect(): void
    {
        $enc = strtolower((string) $this->cfg['encryption']);
        $host = (string) $this->cfg['host'];
        $port = (int) $this->cfg['port'];
        $ctx = stream_context_create(['ssl' => [
            'verify_peer' => (bool) $this->cfg['verify_peer'],
            'verify_peer_name' => (bool) $this->cfg['verify_peer'],
            'allow_self_signed' => !$this->cfg['verify_peer'],
            'SNI_enabled' => true,
            'peer_name' => $host,
        ]]);
        $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $errno = 0;
        $errstr = '';
        $sock = @stream_socket_client($remote, $errno, $errstr, (float) $this->cfg['timeout'], STREAM_CLIENT_CONNECT, $ctx);
        if (!$sock) {
            throw new MailException("Falha ao conectar em {$host}:{$port}: " . ($errstr !== '' ? $errstr : 'verifique host, porta, tipo de criptografia e certificado TLS do servidor'));
        }
        $this->sock = $sock;
        stream_set_timeout($sock, (int) $this->cfg['timeout']);
        $this->expect([220]);
        $ehloHost = preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['SERVER_NAME'] ?? '') ?: 'localhost';
        $caps = $this->cmd('EHLO ' . $ehloHost, [250]);

        if ($enc === 'tls') {
            if (stripos($caps, 'STARTTLS') === false) {
                throw new MailException('O servidor não oferece STARTTLS.');
            }
            $this->cmd('STARTTLS', [220]);
            $method = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                $method |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            }
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $method |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }
            if (!@stream_socket_enable_crypto($sock, true, $method)) {
                throw new MailException('Falha na negociação TLS.');
            }
            $caps = $this->cmd('EHLO ' . $ehloHost, [250]);
        }

        if ((string) $this->cfg['username'] !== '') {
            $user = (string) $this->cfg['username'];
            $pass = (string) $this->cfg['password'];
            if (preg_match('/AUTH[ =][^\n]*PLAIN/i', $caps)) {
                $this->cmd('AUTH PLAIN ' . base64_encode("\0" . $user . "\0" . $pass), [235], true);
            } else {
                $this->cmd('AUTH LOGIN', [334]);
                $this->cmd(base64_encode($user), [334], true);
                $this->cmd(base64_encode($pass), [235], true);
            }
        }
    }

    private function quit(): void
    {
        try {
            $this->cmd('QUIT', [221]);
        } catch (Throwable $ex) {
            // mensagem já aceita; ignorar falha no encerramento
        }
        $this->close();
    }

    private function close(): void
    {
        if (is_resource($this->sock)) {
            fclose($this->sock);
        }
        $this->sock = null;
    }

    private function write(string $data): void
    {
        $len = strlen($data);
        $sent = 0;
        while ($sent < $len) {
            $n = @fwrite($this->sock, substr($data, $sent));
            if ($n === false || $n === 0) {
                throw new MailException('Conexão SMTP interrompida durante o envio.');
            }
            $sent += $n;
        }
    }

    private function cmd(string $line, array $codes, bool $secret = false): string
    {
        $this->log[] = 'C: ' . ($secret ? '[credenciais ocultas]' : $line);
        $this->write($line . "\r\n");
        return $this->expect($codes);
    }

    private function expect(array $codes): string
    {
        $resp = '';
        while (true) {
            $line = fgets($this->sock, 1024);
            if ($line === false) {
                $meta = stream_get_meta_data($this->sock);
                throw new MailException(!empty($meta['timed_out']) ? 'Tempo esgotado aguardando o servidor SMTP.' : 'Conexão SMTP encerrada pelo servidor.');
            }
            $resp .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        $this->log[] = 'S: ' . trim($resp);
        $code = (int) substr($resp, 0, 3);
        if (!in_array($code, $codes, true)) {
            throw new MailException('Resposta SMTP inesperada: ' . trim($resp));
        }
        return $resp;
    }

    /* ------------------------------------------------------------ mensagem */

    private function buildMessage(array $to, string $subject, string $text, ?string $replyTo, ?string $replyName, array $attachments, string $messageId): string
    {
        $h = [];
        $h[] = 'Date: ' . date('r');
        $h[] = 'From: ' . $this->address($this->cfg['from_email'], (string) $this->cfg['from_name']);
        $h[] = 'To: ' . implode(', ', array_map(function ($a) {
            return '<' . $a . '>';
        }, $to));
        if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $h[] = 'Reply-To: ' . $this->address($replyTo, (string) $replyName);
        }
        $h[] = 'Subject: ' . $this->encodeHeader($subject);
        $h[] = 'Message-ID: ' . $messageId;
        $h[] = 'MIME-Version: 1.0';
        $h[] = 'X-Mailer: EscolaHigienopolis-Site';
        $h[] = 'Auto-Submitted: auto-generated';

        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = str_replace("\n", "\r\n", $text);
        $bodyText = quoted_printable_encode($text);

        if (!$attachments) {
            $h[] = 'Content-Type: text/plain; charset=UTF-8';
            $h[] = 'Content-Transfer-Encoding: quoted-printable';
            return implode("\r\n", $h) . "\r\n\r\n" . $bodyText;
        }

        $boundary = '=_eh_' . bin2hex(random_bytes(10));
        $h[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
        $parts = [];
        $parts[] = "--{$boundary}\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n" . $bodyText;
        foreach ($attachments as $att) {
            $name = preg_replace('/[\r\n"]/', '', $att['name']);
            $parts[] = "--{$boundary}\r\n"
                . 'Content-Type: ' . $att['type'] . '; name="' . $this->encodeHeader($name) . "\"\r\n"
                . "Content-Transfer-Encoding: base64\r\n"
                . 'Content-Disposition: attachment; filename="' . $this->encodeHeader($name) . "\"\r\n\r\n"
                . rtrim(chunk_split(base64_encode($att['data']), 76, "\r\n"));
        }
        return implode("\r\n", $h) . "\r\n\r\n" . implode("\r\n", $parts) . "\r\n--{$boundary}--";
    }

    private function address(string $email, string $name): string
    {
        $email = preg_replace('/[\r\n<>]/', '', $email);
        $name = trim(preg_replace('/[\r\n]/', ' ', $name));
        return $name !== '' ? $this->encodeHeader($name) . ' <' . $email . '>' : '<' . $email . '>';
    }

    private function encodeHeader(string $value): string
    {
        $value = preg_replace('/[\r\n]+/', ' ', $value);
        if (!preg_match('/[^\x20-\x7E]/', $value)) {
            return $value;
        }
        return mb_encode_mimeheader($value, 'UTF-8', 'B', "\r\n");
    }
}
