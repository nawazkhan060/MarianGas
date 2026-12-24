<?php
/**
 * Minimal SMTP client (Gmail-compatible: SSL on 465 or STARTTLS on 587, AUTH LOGIN).
 * Avoids needing Composer/PHPMailer on shared hosting.
 */
require_once __DIR__ . '/bootstrap.php';

function smtp_send(string $to, string $subject, string $text, string $html): void
{
    if (preg_match('/[\r\n]/', $to . $subject)) {
        throw new InvalidArgumentException('Invalid mail header.');
    }
    $c = config('smtp');
    $port = (int) $c['port'];
    $remote = ($port === 465 ? 'ssl://' : 'tcp://') . $c['host'] . ':' . $port;
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
    $fp = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        throw new RuntimeException("Could not connect to mail server: $errstr ($errno)");
    }
    stream_set_timeout($fp, 20);

    $read = static function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $cmd = static function (?string $command, $expect) use ($fp, $read): string {
        if ($command !== null) {
            fwrite($fp, $command . "\r\n");
        }
        $reply = $read();
        if (!in_array((int) substr($reply, 0, 3), (array) $expect, true)) {
            throw new RuntimeException('Mail server error: ' . trim($reply));
        }
        return $reply;
    };

    $helo = preg_replace('/[^A-Za-z0-9.\-]/', '', $_SERVER['SERVER_NAME'] ?? '') ?: 'localhost';
    try {
        $cmd(null, 220);
        $cmd("EHLO $helo", 250);
        if ($port === 587) {
            $cmd('STARTTLS', 220);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('Could not start TLS with mail server.');
            }
            $cmd("EHLO $helo", 250);
        }
        $cmd('AUTH LOGIN', 334);
        $cmd(base64_encode($c['user']), 334);
        $cmd(base64_encode(str_replace(' ', '', $c['pass'])), 235);
        $cmd('MAIL FROM:<' . $c['user'] . '>', 250);
        $cmd("RCPT TO:<$to>", [250, 251]);
        $cmd('DATA', 354);

        $boundary = 'mg' . bin2hex(random_bytes(8));
        $encode = static fn(string $s): string => '=?UTF-8?B?' . base64_encode($s) . '?=';
        $headers = [
            'Date: ' . date('r'),
            'From: ' . $encode($c['from_name'] ?? 'Website') . ' <' . $c['user'] . '>',
            "To: <$to>",
            'Subject: ' . $encode($subject),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $helo . '>',
            'MIME-Version: 1.0',
            "Content-Type: multipart/alternative; boundary=\"$boundary\"",
        ];
        $body = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($text))
            . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($html))
            . "--$boundary--";
        fwrite($fp, implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.\r\n");
        $cmd(null, 250);
        try {
            $cmd('QUIT', 221);
        } catch (Throwable $ignored) {
        }
    } finally {
        fclose($fp);
    }
}
