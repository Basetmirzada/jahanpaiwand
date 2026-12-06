<?php
declare(strict_types=1);

interface AIServiceInterface
{
    public function chat(array $messages, array $options = []): array;
    public function isConfigured(): bool;
    public function getProviderName(): string;
}
