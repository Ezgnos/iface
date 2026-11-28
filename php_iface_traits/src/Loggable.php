<?php
declare(strict_types=1);

// Трейт «Логирование» (задание 3). Используется в заданиях 3 и 4Б.
trait Loggable
{
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = '[' . date('Y-m-d H:i:s') . '] ' . $message;
    }

    public function printLogs(): void
    {
        foreach ($this->logs as $line) {
            echo $line . PHP_EOL;
        }
    }
}
