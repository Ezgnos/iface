<?php
declare(strict_types=1);

// Трейт «Временные метки» (задание 3)
trait Timestampable
{
    private ?DateTimeImmutable $createdAt = null;

    public function setCreatedAt(): void
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }
}
