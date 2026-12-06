<?php
declare(strict_types=1);

require_once __DIR__ . '/GroqAIService.php';

final class AIProviderManager
{
    public static function fromEnvironment(array $env): AIServiceInterface
    {
        $provider = strtolower((string)($env['AI_PROVIDER'] ?? 'groq'));
        $timeout = max(5, min(30, (int)($env['AI_REQUEST_TIMEOUT'] ?? 15)));

        if ($provider === 'groq') {
            return new GroqAIService(
                (string)($env['GROQ_API_KEY'] ?? ''),
                (string)($env['AI_MODEL'] ?? 'llama-3.3-70b-versatile'),
                (string)($env['GROQ_API_URL'] ?? 'https://api.groq.com/openai/v1/chat/completions'),
                $timeout
            );
        }

        // Unknown providers intentionally fail closed instead of silently switching providers.
        return new class implements AIServiceInterface {
            public function chat(array $messages, array $options = []): array
            {
                return ['ok' => false, 'error' => 'provider_disabled'];
            }
            public function isConfigured(): bool
            {
                return false;
            }
            public function getProviderName(): string
            {
                return 'disabled';
            }
        };
    }
}
