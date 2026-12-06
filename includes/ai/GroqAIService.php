<?php
declare(strict_types=1);

require_once __DIR__ . '/AIServiceInterface.php';

final class GroqAIService implements AIServiceInterface
{
    public function __construct(
        private string $apiKey,
        private string $model,
        private string $apiUrl,
        private int $timeout
    ) {}

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    public function getProviderName(): string
    {
        return 'groq';
    }

    public function chat(array $messages, array $options = []): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'not_configured'];
        }

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.2,
            'max_tokens' => (int)($options['max_output_tokens'] ?? 700),
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => $this->timeout,
        ]);

        $body = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($body === false || $curlError !== '') {
            return ['ok' => false, 'error' => 'timeout'];
        }
        if ($status === 429) {
            return ['ok' => false, 'error' => 'quota'];
        }
        if ($status < 200 || $status >= 300) {
            return ['ok' => false, 'error' => 'provider'];
        }

        $json = json_decode((string)$body, true);
        $content = $json['choices'][0]['message']['content'] ?? '';
        if (!is_string($content) || trim($content) === '') {
            return ['ok' => false, 'error' => 'provider'];
        }
        return ['ok' => true, 'content' => trim($content)];
    }
}
