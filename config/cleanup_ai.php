<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

$deletedConversations = 0;
$deletedUsage = 0;

try {
    $deletedConversations = $pdo->exec('DELETE FROM ai_conversations WHERE expires_at < NOW()');
} catch (Throwable $e) {
    app_log('AI conversation cleanup failed: ' . $e->getMessage());
}

try {
    $deletedUsage = $pdo->exec("DELETE FROM ai_usage WHERE created_at < NOW() - INTERVAL 90 DAY");
} catch (Throwable $e) {
    app_log('AI usage cleanup failed: ' . $e->getMessage());
}

echo json_encode([
    'deleted_conversations' => $deletedConversations,
    'deleted_usage_records' => $deletedUsage,
], JSON_UNESCAPED_UNICODE);
