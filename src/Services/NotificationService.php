<?php
namespace Hospital\Services;

use Hospital\Infrastructure\Logger;

class NotificationService
{
    public function __construct(private Logger $logger) {}

    public function send(string $email, string $subject, string $message): void
    {
        // Selección de canal por reglas internas (simple)
        if (str_contains($email, '@hospital.local')) {
            $this->logger->info("Internal mail to {$email}: {$subject}");
            return;
        }

        if (str_ends_with($email, '.invalid')) {
            $this->logger->warn("Email rejected: {$email}");
            return;
        }

        // “Simula” enviar
        $this->logger->info("Email sent to {$email}: {$subject} | {$message}");
    }
}
