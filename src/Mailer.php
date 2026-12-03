<?php
declare(strict_types=1);

namespace Src;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * SMTP Mailer wrapper around PHPMailer for Active Solutions.
 */
class Mailer {
    private array $config;
    private string $lastError = '';

    public function __construct(?array $config = null) {
        $this->config = $config ?? (array) config('mail', []);
    }

    public function getLastError(): string {
        return $this->lastError;
    }

    /**
     * Send an email via configured SMTP server.
     */
    public function send(
        string $to,
        string $subject,
        string $htmlBody,
        string $textBody = '',
        ?string $replyToEmail = null,
        ?string $replyToName = null,
        array $cc = []
    ): bool {
        $this->lastError = '';

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = "Invalid recipient email: {$to}";
            $this->log("FAILED | To: {$to} | Subject: {$subject} | Error: {$this->lastError}");
            return false;
        }

        $host = trim((string)($this->config['host'] ?? ''));
        $username = trim((string)($this->config['username'] ?? ''));
        $password = (string)($this->config['password'] ?? '');

        if ($host === '' || $username === '' || $password === '') {
            $this->lastError = 'SMTP credentials are not configured in .env (MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD).';
            $this->log("SKIPPED | To: {$to} | Subject: {$subject} | Reason: {$this->lastError}");
            return false;
        }

        try {
            $mail = $this->buildClient();
            $mail->addAddress($to);

            foreach ($cc as $ccEmail) {
                $ccEmail = trim((string)$ccEmail);
                if (filter_var($ccEmail, FILTER_VALIDATE_EMAIL)) {
                    $mail->addCC($ccEmail);
                }
            }

            if ($replyToEmail !== null && filter_var($replyToEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($replyToEmail, $replyToName ?: $replyToEmail);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $textBody !== ''
                ? $textBody
                : trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</tr>'], "\n", $htmlBody)), ENT_QUOTES, 'UTF-8'));

            $mail->send();
            $this->log("SENT | To: {$to} | Subject: {$subject}");
            return true;
        } catch (PHPMailerException $e) {
            $this->lastError = $e->errorMessage() ?: $e->getMessage();
            $this->log("FAILED | To: {$to} | Subject: {$subject} | Error: {$this->lastError}");
            return false;
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
            $this->log("FAILED | To: {$to} | Subject: {$subject} | Exception: {$this->lastError}");
            return false;
        }
    }

    /**
     * Render an email template inside the shared branded layout.
     *
     * @return array{html: string, text: string}
     */
    public function renderTemplate(string $template, array $data = []): array {
        $viewsBase = dirname(__DIR__) . '/app/Views/emails/';
        $tplPath   = $viewsBase . ltrim($template, '/') . '.php';
        $layoutPath = $viewsBase . 'layout.php';

        $decode = static function ($value): string {
            return html_entity_decode((string)$value, ENT_QUOTES, 'UTF-8');
        };
        $esc = static function ($value) use ($decode): string {
            return htmlspecialchars($decode($value), ENT_QUOTES, 'UTF-8');
        };

        $plainText = '';
        $emailTitle = $data['emailTitle'] ?? 'Notification';
        $emailPreheader = $data['emailPreheader'] ?? '';

        ob_start();
        if (file_exists($tplPath)) {
            include $tplPath;
        }
        $bodyContent = ob_get_clean();

        ob_start();
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            echo $bodyContent;
        }
        $html = ob_get_clean();

        if ($plainText === '') {
            $plainText = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</tr>'], "\n", $bodyContent)), ENT_QUOTES, 'UTF-8'));
        }

        return [
            'html' => (string)$html,
            'text' => $plainText,
        ];
    }

    /**
     * Verify SMTP server connectivity and authentication without sending an email.
     *
     * @return array{ok: bool, message: string}
     */
    public function testConnection(): array {
        $host = trim((string)($this->config['host'] ?? ''));
        $username = trim((string)($this->config['username'] ?? ''));
        $password = (string)($this->config['password'] ?? '');

        if ($host === '' || $username === '' || $password === '') {
            return [
                'ok' => false,
                'message' => 'Missing MAIL_HOST, MAIL_USERNAME, or MAIL_PASSWORD in .env.',
            ];
        }

        try {
            $mail = $this->buildClient();
            if ($mail->smtpConnect()) {
                $mail->smtpClose();
                $this->log("SMTP_TEST_OK | Host: {$host}:{$mail->Port} ({$mail->SMTPSecure})");
                return [
                    'ok' => true,
                    'message' => "Connected and authenticated to {$host}:{$mail->Port} successfully.",
                ];
            }
            $err = $mail->ErrorInfo ?: 'Unable to connect to SMTP server.';
            $this->log("SMTP_TEST_FAILED | Host: {$host} | Error: {$err}");
            return ['ok' => false, 'message' => $err];
        } catch (\Throwable $e) {
            $this->log("SMTP_TEST_FAILED | Host: {$host} | Exception: {$e->getMessage()}");
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Build and configure a PHPMailer instance.
     */
    private function buildClient(): PHPMailer {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = (int)($this->config['timeout'] ?? 15);
        $mail->SMTPDebug = (int)($this->config['debug'] ?? 0);

        $driver = strtolower((string)($this->config['driver'] ?? 'smtp'));
        if ($driver === 'smtp') {
            $mail->isSMTP();
            $mail->Host     = (string)($this->config['host'] ?? '');
            $mail->Port     = (int)($this->config['port'] ?? 465);
            $mail->Username = (string)($this->config['username'] ?? '');
            $mail->Password = (string)($this->config['password'] ?? '');
            $mail->SMTPAuth = $mail->Username !== '';

            $enc = strtolower((string)($this->config['encryption'] ?? 'ssl'));
            if ($enc === 'ssl' || $enc === 'smtps') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($enc === 'tls' || $enc === 'starttls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            }
        }

        $fromAddress = trim((string)($this->config['from']['address'] ?? 'noreply@activelk.com'));
        $fromName    = trim((string)($this->config['from']['name'] ?? 'Active Solutions'));
        $mail->setFrom($fromAddress, $fromName);

        return $mail;
    }

    private function log(string $line): void {
        $logDir = dirname(__DIR__) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $entry = '[' . date('Y-m-d H:i:s') . '] ' . $line . "\n";
        @file_put_contents($logDir . '/mail.log', $entry, FILE_APPEND);
    }
}
