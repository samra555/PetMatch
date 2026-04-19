<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Mail;

use App\Auth\Application\Port\AuthMailerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class AuthMailer implements AuthMailerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly string $fromAddress = 'noreply@petmatch.app',
    ) {}

    public function sendCode(string $toEmail, string $code, string $purpose): void
    {
        $subject = match ($purpose) {
            'login'    => 'PetMatch — код для входа',
            'register' => 'PetMatch — код для регистрации',
            default    => 'PetMatch — код подтверждения',
        };

        $body = <<<HTML
        <!DOCTYPE html>
        <html lang="ru">
        <body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; padding: 40px;">
            <div style="max-width: 420px; margin: 0 auto; background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 24px rgba(0,0,0,0.08);">
                <div style="text-align: center; margin-bottom: 24px;">
                    <span style="font-size: 48px;">🐾</span>
                    <h1 style="color: #1d4ed8; margin: 8px 0 0;">PetMatch</h1>
                </div>
                <p style="color: #374151; font-size: 16px; text-align: center; margin-bottom: 8px;">Ваш код подтверждения:</p>
                <div style="background: #eff6ff; border: 2px solid #bfdbfe; border-radius: 12px; padding: 20px; text-align: center; margin: 16px 0;">
                    <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #1d4ed8;">{$code}</span>
                </div>
                <p style="color: #6b7280; font-size: 14px; text-align: center;">Код действителен 10 минут.<br>Если вы не запрашивали код — просто проигнорируйте это письмо.</p>
            </div>
        </body>
        </html>
        HTML;

        $email = (new Email())
            ->from($this->fromAddress)
            ->to($toEmail)
            ->subject($subject)
            ->html($body);

        $this->mailer->send($email);
    }
}

