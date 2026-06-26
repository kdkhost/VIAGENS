<?php

namespace App\Services;

use App\Models\NotificationTemplate;
use PHPMailer\PHPMailer\PHPMailer;

class TemplateMailer
{
    /** @param array<string, string|int|float|null> $variables */
    public function render(NotificationTemplate $template, array $variables): string
    {
        $body = $template->body;

        foreach ($variables as $key => $value) {
            $body = str_replace('{{'.$key.'}}', (string) $value, $body);
        }

        return $body;
    }

    /** @param array<string, string|int|float|null> $variables */
    public function send(NotificationTemplate $template, string $toEmail, ?string $toName, array $variables = []): void
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = (string) config('mail.mailers.smtp.host', env('MAIL_HOST'));
        $mail->Port = (int) config('mail.mailers.smtp.port', env('MAIL_PORT', 587));
        $mail->SMTPAuth = filled(env('MAIL_USERNAME'));
        $mail->Username = (string) env('MAIL_USERNAME');
        $mail->Password = (string) env('MAIL_PASSWORD');
        $mail->SMTPSecure = (string) env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom((string) env('MAIL_FROM_ADDRESS'), (string) env('MAIL_FROM_NAME', config('app.name')));
        $mail->addAddress($toEmail, $toName ?? '');
        $mail->isHTML();
        $mail->Subject = $template->subject ?: $template->name;
        $mail->Body = $this->render($template, $variables);
        $mail->AltBody = strip_tags($mail->Body);
        $mail->send();
    }
}
