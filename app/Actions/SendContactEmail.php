<?php
declare(strict_types=1);

namespace App\Actions;

use Src\Mailer;

class SendContactEmail {
    private string $lastError = '';

    public function getLastError(): string {
        return $this->lastError;
    }

    public function handle(array $data): bool {
        // 1. Always append audit log to storage/logs/leads.log
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/leads.log';
        $entry = sprintf(
            "[%s] New Lead: %s <%s> | Phone: %s | Reason: %s | Interest: %s | Message: %s\n",
            date('Y-m-d H:i:s'),
            $data['name'] ?? '',
            $data['email'] ?? '',
            $data['phone'] ?? '',
            $data['reason'] ?? '',
            $data['interest'] ?? '',
            str_replace(["\r", "\n"], ' ', $data['message'] ?? '')
        );
        @file_put_contents($logFile, $entry, FILE_APPEND);

        // 2. Detect Product Inquiry vs General Contact Message
        $productName = trim((string)($data['product_name'] ?? ''));
        $rawMessage  = (string)($data['message'] ?? '');
        $sourcePage  = (string)($data['source_page'] ?? '/contact');

        $isProductInquiry = $productName !== ''
            || stripos($rawMessage, '[Product Inquiry:') === 0
            || str_starts_with($sourcePage, '/products');

        $mailer = new Mailer();
        $senderName  = html_entity_decode((string)($data['name'] ?? 'Visitor'), ENT_QUOTES, 'UTF-8');
        $senderEmail = trim((string)($data['email'] ?? ''));
        $submittedAt = date('Y-m-d H:i:s');

        if ($isProductInquiry) {
            $productLabel = $productName !== ''
                ? html_entity_decode($productName, ENT_QUOTES, 'UTF-8')
                : html_entity_decode((string)($data['interest'] ?? 'Product'), ENT_QUOTES, 'UTF-8');

            $to      = (string) config('mail.to.inquiry', 'sales@activelk.com');
            $subject = "[Product Inquiry] {$productLabel} - {$senderName}";
            $rendered = $mailer->renderTemplate('inquiry-admin', array_merge($data, [
                'emailTitle'     => 'New Product Inquiry',
                'emailPreheader' => "Product inquiry for {$productLabel} from {$senderName}",
                'product_name'   => $productLabel,
                'submitted_at'   => $submittedAt,
            ]));
        } else {
            $reasonLabel = ucfirst((string)($data['reason'] ?? 'sales'));
            $to      = (string) config('mail.to.contact', 'sales@activelk.com');
            $subject = "[Contact - {$reasonLabel}] New Message from {$senderName}";
            $rendered = $mailer->renderTemplate('contact-admin', array_merge($data, [
                'emailTitle'     => "New Contact Message ({$reasonLabel})",
                'emailPreheader' => "Contact message from {$senderName}",
                'submitted_at'   => $submittedAt,
            ]));
        }

        $sent = $mailer->send(
            $to,
            $subject,
            $rendered['html'],
            $rendered['text'],
            $senderEmail !== '' ? $senderEmail : null,
            $senderName
        );
        $this->lastError = $mailer->getLastError();

        // 3. Optional customer auto-reply confirmation
        if ($sent && config('mail.auto_reply', true) && filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            $summaryTitle = $isProductInquiry
                ? "your inquiry about {$productLabel}"
                : 'your message to Active Solutions';

            $replyRendered = $mailer->renderTemplate('auto-reply', [
                'emailTitle'     => 'We Received Your Message',
                'emailPreheader' => 'Thank you for contacting Active Solutions.',
                'name'           => $senderName,
                'summary_title'  => $summaryTitle,
                'summary_note'   => 'Our technology consultants have received your request and will get back to you shortly.',
            ]);

            $mailer->send(
                $senderEmail,
                'Thank you for contacting Active Solutions',
                $replyRendered['html'],
                $replyRendered['text'],
                $to,
                (string) config('mail.from.name', 'Active Solutions')
            );
        }

        return $sent;
    }
}
