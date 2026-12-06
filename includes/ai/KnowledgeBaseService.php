<?php
declare(strict_types=1);

final class KnowledgeBaseService
{
    public function __construct(private PDO $pdo, private string $language) {}

    public function retrieve(string $query, int $limit = 5): array
    {
        $terms = preg_split('/[\s،,.!?؟]+/u', mb_strtolower(trim($query)), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $terms = array_values(array_filter($terms, fn(string $term): bool => mb_strlen($term) >= 3));
        if (!$terms) {
            return [];
        }

        $titleColumn = $this->language === 'fa' ? 'title_fa' : 'title_en';
        $bodyColumn = $this->language === 'fa' ? 'body_fa' : 'body_en';
        $summaryColumn = $this->language === 'fa' ? 'summary_fa' : 'summary_en';
        $results = [];

        $stmt = $this->pdo->prepare(
            "SELECT id, title_en, title_fa, summary_en, summary_fa, body_en, body_fa, created_at
             FROM news WHERE active=1
             AND (title_en LIKE :q0 OR title_fa LIKE :q1 OR summary_en LIKE :q2 OR summary_fa LIKE :q3)
             ORDER BY created_at DESC LIMIT " . (int)$limit
        );
        $like = '%' . implode(' ', $terms) . '%';
        $stmt->execute(['q0' => $like, 'q1' => $like, 'q2' => $like, 'q3' => $like]);
        foreach ($stmt->fetchAll() as $row) {
            $title = $row[$titleColumn] ?: $row['title_en'];
            $body = $row[$bodyColumn] ?: $row[$summaryColumn] ?: $row['body_en'];
            $results[] = [
                'title' => $title,
                'text' => mb_substr(trim(strip_tags((string)$body)), 0, 900),
                'url' => base_url('news.php?id=' . (int)$row['id']),
                'type' => 'website',
            ];
        }

        $serviceTitle = $this->language === 'fa' ? 'title_fa' : 'title_en';
        $serviceDescription = $this->language === 'fa' ? 'description_fa' : 'description_en';
        $stmt = $this->pdo->query("SELECT id, title_en, title_fa, description_en, description_fa FROM services WHERE active=1 ORDER BY sort_order LIMIT 20");
        foreach ($stmt->fetchAll() as $row) {
            $haystack = mb_strtolower($row['title_en'] . ' ' . $row['title_fa'] . ' ' . $row['description_en'] . ' ' . $row['description_fa']);
            $matched = false;
            foreach ($terms as $term) {
                if (mb_str_contains($haystack, mb_strtolower($term))) {
                    $matched = true;
                    break;
                }
            }
            if ($matched) {
                $results[] = [
                    'title' => $row[$serviceTitle] ?: $row['title_en'],
                    'text' => mb_substr(strip_tags((string)$row[$serviceDescription]), 0, 700),
                    'url' => base_url('services.php?id=' . (int)$row['id']),
                    'type' => 'website',
                ];
            }
        }

        $countryName = $this->language === 'fa' ? 'name_fa' : 'name_en';
        $countryInfo = $this->language === 'fa' ? 'visa_info_fa' : 'visa_info_en';
        $stmt = $this->pdo->query("SELECT id, name_en, name_fa, visa_info_en, visa_info_fa FROM countries WHERE active=1");
        foreach ($stmt->fetchAll() as $row) {
            $haystack = mb_strtolower($row['name_en'] . ' ' . $row['name_fa']);
            $matched = false;
            foreach ($terms as $term) {
                if (mb_str_contains($haystack, mb_strtolower($term))) {
                    $matched = true;
                    break;
                }
            }
            if ($matched) {
                $results[] = [
                    'title' => $row[$countryName] ?: $row['name_en'],
                    'text' => mb_substr(strip_tags((string)$row[$countryInfo]), 0, 700),
                    'url' => base_url('countries.php?id=' . (int)$row['id']),
                    'type' => 'website',
                ];
            }
        }

        return array_slice($results, 0, $limit);
    }
}
