<?php
declare(strict_types=1);

namespace App\Actions;

use Src\Mailer;

class SendResellerEmail {
    private string $lastError = '';

    public function getLastError(): string {
        return $this->lastError;
    }

    public function handle(array $data): bool {
        $mailer       = new Mailer();
        $companyName  = html_entity_decode((string)($data['company_name'] ?? 'Partner'), ENT_QUOTES, 'UTF-8');
        $contactName  = html_entity_decode((string)($data['contact_name'] ?? 'Applicant'), ENT_QUOTES, 'UTF-8');
        $senderEmail  = trim((string)($data['email'] ?? ''));
        $to           = (string) config('mail.to.reseller', 'sales@activelk.com');
        $subject      = "[Re-Seller Application] {$companyName} ({$contactName})";

        $rendered = $mailer->renderTemplate('reseller-admin', array_merge($data, [
            'emailTitle'     => 'New Re-Seller Application',
            'emailPreheader' => "Partner application from {$companyName}",
            'submitted_at'   => date('Y-m-d H:i:s'),
        ]));

        $sent = $mailer->send(
            $to,
            $subject,
            $rendered['html'],
            $rendered['text'],
            $senderEmail !== '' ? $senderEmail : null,
            $contactName
        );
        $this->lastError = $mailer->getLastError();

        // Optional applicant confirmation email
        if ($sent && config('mail.auto_reply', true) && filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            $replyRendered = $mailer->renderTemplate('auto-reply', [
                'emailTitle'     => 'Re-Seller Application Received',
                'emailPreheader' => 'Thank you for applying to the Active Solutions Partner Program.',
                'name'           => $contactName,
                'summary_title'  => "your Authorized Re-Seller application for {$companyName}",
                'summary_note'   => 'Our partner onboarding team is reviewing your details and will contact you shortly.',
            ]);

            $mailer->send(
                $senderEmail,
                'Re-Seller Application Received - Active Solutions',
                $replyRendered['html'],
                $replyRendered['text'],
                $to,
                (string) config('mail.from.name', 'Active Solutions')
            );
        }

        return $sent;
    }
}
