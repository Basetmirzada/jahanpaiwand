<?php
declare(strict_types=1);

final class ConversationManager
{
    public function __construct(private PDO $pdo, private string $sessionKey, private int $retentionDays) {}

    public function add(string $role, string $message): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO ai_conversations (session_key, role, message, expires_at)
                 VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? DAY))'
            );
            $stmt->execute([$this->sessionKey, $role, mb_substr($message, 0, 4000), $this->retentionDays]);
        } catch (Throwable) {
            // The chat remains usable even before the optional migration is installed.
        }
    }

    public function history(int $limit): array
    {
        try {
            $stmt = $this->pdo->prepare(
                'SELECT role, message FROM ai_conversations
                 WHERE session_key=? AND expires_at > NOW()
                 ORDER BY id DESC LIMIT ?'
            );
            $stmt->bindValue(1, $this->sessionKey);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            $rows = array_reverse($stmt->fetchAll());
            return array_map(fn(array $row): array => [
                'role' => $row['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => mb_substr((string)$row['message'], 0, 4000),
            ], $rows);
        } catch (Throwable) {
            return [];
        }
    }

    public function clear(): void
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM ai_conversations WHERE session_key=?');
            $stmt->execute([$this->sessionKey]);
        } catch (Throwable) {}
    }
}
