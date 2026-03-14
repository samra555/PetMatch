<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Channel;

use App\Notification\Domain\Entity\Notification;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final class EmailChannel
{
    public function __construct(private readonly MailerInterface $mailer) {}

    public function send(Notification $notification, string $toEmail): void
    {
        $email = (new Email())
            ->subject('PetMatch: ' . $notification->getType())
            ->text($notification->getMessage());
        $this->mailer->send($email);
    }
}

