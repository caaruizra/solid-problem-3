<?php
namespace Hospital\Infrastructure;

class Logger
{
    public function info(string $message): void
    {
        // Muy simple a propósito (stdout)
        error_log('[INFO] ' . $message);
    }

    public function warn(string $message): void
    {
        error_log('[WARN] ' . $message);
    }
}