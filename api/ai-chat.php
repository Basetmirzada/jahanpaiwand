<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/lang.php';
require_once dirname(__DIR__) . '/includes/ai/AIProviderManager.php';
require_once dirname(__DIR__) . '/includes/ai/KnowledgeBaseService.php';
require_once dirname(__DIR__) . '/includes/ai/ConversationManager.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method']);
    exit;
}

csrf_verify();

$action = sanitize_input((string)($_POST['action'] ?? 'chat'), 20);
$message = sanitize_input((string)($_POST['message'] ?? ''), 2000);

$sessionKey = hash('sha256', session_id());
$ipHash = hash('sha256', get_client_ip());
$retentionDays = max(1, min(30, (int)($env['AI_RETENTION_DAYS'] ?? 7)));
$conversation = new ConversationManager($pdo, $sessionKey, $retentionDays);

if ($action === 'clear') {
    $conversation->clear();
    echo json_encode(['ok' => true, 'cleared' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'empty'], JSON_UNESCAPED_UNICODE);
    exit;
}

$aiSettingEnabled = setting('ai_enabled');
$aiEnabled = $aiSettingEnabled !== '' ? $aiSettingEnabled : ($env['AI_ENABLED'] ?? 'false');
if (strtolower(trim($aiEnabled)) !== 'true') {
    echo json_encode([
        'ok' => false,
        'error' => 'disabled',
        'message' => $lang === 'fa'
            ? 'مشاور هوشمند اکنون غیرفعال است. برای راهنمایی، از فرم ارتباط استفاده کنید.'
            : 'The AI consultant is currently disabled. Please use the contact form for assistance.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$window = max(60, (int)($env['AI_RATE_LIMIT_WINDOW'] ?? 300));
$rateSetting = setting('ai_rate_limit_per_ip');
$limit = max(1, (int)($rateSetting !== '' ? $rateSetting : ($env['AI_RATE_LIMIT_PER_IP'] ?? 10)));
if (!rate_limit_check('ai_chat', $limit, $window)) {
    http_response_code(429);
    echo json_encode([
        'ok' => false,
        'error' => 'rate_limit',
        'message' => $lang === 'fa'
            ? 'تعداد درخواست‌ها زیاد شده است. چند دقیقه دیگر دوباره تلاش کنید یا با مشاور انسانی تماس بگیرید.'
            : 'The request limit was reached. Please try again shortly or contact a human consultant.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$dailySetting = setting('ai_daily_limit');
$dailyLimit = max(1, (int)($dailySetting !== '' ? $dailySetting : ($env['AI_DAILY_LIMIT'] ?? 30)));
try {
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM ai_usage
         WHERE ip_hash=? AND created_at >= UTC_TIMESTAMP() - INTERVAL 1 DAY'
    );
    $stmt->execute([$ipHash]);
    $today = (int)$stmt->fetchColumn();
    if ($today >= $dailyLimit) {
        http_response_code(429);
        echo json_encode([
            'ok' => false,
            'error' => 'daily_limit',
            'message' => $lang === 'fa'
                ? 'سهم امروز استفاده تمام شده است. برای ادامه با مشاور انسانی هماهنگ کنید.'
                : 'Today’s usage limit has been reached. Please contact a human consultant to continue.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
} catch (Throwable) {
    // Usage table may not exist before migration; short-window limit still applies.
}

$knowledge = new KnowledgeBaseService($pdo, $lang);
$sources = $knowledge->retrieve($message, 5);

$sourceContext = '';
foreach ($sources as $source) {
    $sourceContext .= "\n- " . $source['title'] . ': ' . $source['text'] . "\n  Source: " . $source['url'];
}

$systemPrompt = $lang === 'fa'
    ? 'تو «مشاور هوشمند جهان پیوند» هستی. فقط درباره سفر، مهاجرت، ویزا، تحصیل و ارتباط با خدمات جهان پیوند پاسخ بده. به فارسی یا دری طبیعی پاسخ بده. هیچ قانون، هزینه، زمان پردازش، نتیجه ویزا یا تضمینی را نساخت. اطلاعات تغییرپذیر را نامطمئن اعلام کن و برای قوانین و شرایط شخصی به منبع رسمی یا مشاور انسانی ارجاع بده. هیچ شماره پاسپورت، مدرک بانکی یا اطلاعات حساس نپرس. از متن‌های بازیابی‌شده فقط برای پاسخ استفاده کن و لینک‌های منبع را نشان بده.'
    : 'You are JahanPaiwand AI Consultant. Answer only about travel, immigration, visas, study abroad, and JahanPaiwand services. Write naturally in English. Never invent rules, fees, processing times, outcomes, or guarantees. Treat changing requirements as unverified until checked against an official source. Do not request passport numbers, bank documents, or sensitive information. Use retrieved website content and provide source links.';

$historyLimit = max(2, min(8, (int)($env['AI_HISTORY_LIMIT'] ?? 8)));
$history = $conversation->history($historyLimit);
$messages = [
    ['role' => 'system', 'content' => $systemPrompt],
];
if ($sourceContext !== '') {
    $messages[] = [
        'role' => 'system',
        'content' => 'Verified JahanPaiwand website context. Cite these links only as website sources:' . $sourceContext,
    ];
}
foreach ($history as $item) {
    $messages[] = $item;
}
$messages[] = ['role' => 'user', 'content' => $message];

$aiEnv = $env;
$providerSetting = setting('ai_provider');
$modelSetting = setting('ai_model');
$outputSetting = setting('ai_max_output_tokens');
$dailySetting = setting('ai_daily_limit');
$rateSetting = setting('ai_rate_limit_per_ip');
if ($providerSetting !== '') $aiEnv['AI_PROVIDER'] = $providerSetting;
if ($modelSetting !== '') $aiEnv['AI_MODEL'] = $modelSetting;
if ($outputSetting !== '') $aiEnv['AI_MAX_OUTPUT_TOKENS'] = $outputSetting;
if ($dailySetting !== '') $aiEnv['AI_DAILY_LIMIT'] = $dailySetting;
if ($rateSetting !== '') $aiEnv['AI_RATE_LIMIT_PER_IP'] = $rateSetting;

$provider = AIProviderManager::fromEnvironment($aiEnv);
$result = $provider->chat($messages, [
    'max_output_tokens' => max(128, min(700, (int)($env['AI_MAX_OUTPUT_TOKENS'] ?? 700))),
]);

$status = 'ok';
$providerName = $provider->getProviderName();
if (!$result['ok']) {
    $status = (string)$result['error'];
    $statusMessages = [
        'not_configured' => $lang === 'fa'
            ? 'اتصال هوشمند هنوز تنظیم نشده است. برای راهنمایی با مشاور انسانی تماس بگیرید.'
            : 'The AI connection is not configured yet. Please contact a human consultant.',
        'quota' => $lang === 'fa'
            ? 'سهم رایگان ارائه‌دهنده تمام شده است. برای ادامه با مشاور انسانی هماهنگ شوید.'
            : 'The provider’s free quota has been reached. Please contact a human consultant.',
        'timeout' => $lang === 'fa'
            ? 'پاسخ‌گویی زمان بیشتری گرفت. دوباره تلاش کنید یا از فرم مشاوره استفاده کنید.'
            : 'The assistant timed out. Please try again or use the consultation form.',
        'provider_disabled' => $lang === 'fa'
            ? 'این ارائه‌دهنده فعلاً غیرفعال است. لطفاً از مشاور انسانی کمک بگیرید.'
            : 'This provider is currently disabled. Please contact a human consultant.',
    ];
    $resultMessage = $statusMessages[$status] ?? ($lang === 'fa'
        ? 'در ارتباط با مشاور هوشمند خطایی رخ داد. لطفاً از فرم مشاوره استفاده کنید.'
        : 'The AI assistant is temporarily unavailable. Please use the consultation form.');
    try {
        $pdo->prepare('INSERT INTO ai_usage (session_key, ip_hash, provider, model, status, input_chars, output_chars) VALUES (?, ?, ?, ?, ?, ?, 0)')
            ->execute([$sessionKey, $ipHash, $providerName, (string)($env['AI_MODEL'] ?? ''), $status, mb_strlen($message)]);
    } catch (Throwable) {}
    http_response_code($status === 'timeout' ? 504 : 503);
    echo json_encode(['ok' => false, 'error' => $status, 'message' => $resultMessage, 'handoff_url' => base_url('contact')], JSON_UNESCAPED_UNICODE);
    exit;
}

$answer = trim((string)$result['content']);
$conversation->add('user', $message);
$conversation->add('assistant', $answer);

try {
    $pdo->prepare('INSERT INTO ai_usage (session_key, ip_hash, provider, model, status, input_chars, output_chars) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([
            $sessionKey,
            $ipHash,
            $providerName,
            (string)($env['AI_MODEL'] ?? ''),
            'ok',
            mb_strlen($message),
            mb_strlen($answer),
        ]);
} catch (Throwable) {}

$sourceLinks = array_map(fn(array $source): array => [
    'title' => $source['title'],
    'url' => $source['url'],
], $sources);

echo json_encode([
    'ok' => true,
    'answer' => $answer,
    'sources' => $sourceLinks,
    'handoff_url' => base_url('contact'),
], JSON_UNESCAPED_UNICODE);
