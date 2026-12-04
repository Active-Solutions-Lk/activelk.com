<?php
declare(strict_types=1);

namespace App\Models;

class CareerPost extends Model {
    protected static string $table = 'career_posts';

    public const EMPLOYMENT_TYPES = [
        'full_time'  => 'Full-Time',
        'part_time'  => 'Part-Time',
        'contract'   => 'Contract',
        'internship' => 'Internship',
    ];

    public const WORK_MODES = [
        'onsite' => 'Onsite',
        'hybrid' => 'Hybrid',
        'remote' => 'Remote',
    ];

    private static function decodeRow(array $row): array {
        foreach (['responsibilities', 'requirements', 'benefits'] as $col) {
            if (isset($row[$col]) && is_string($row[$col])) {
                $decoded = json_decode($row[$col], true);
                $row[$col] = is_array($decoded) ? $decoded : [];
            } elseif (!isset($row[$col]) || !is_array($row[$col])) {
                $row[$col] = [];
            }
        }
        return $row;
    }

    /**
     * Get active, non-expired career posts for the public Careers page.
     */
    public static function getActive(string $department = 'all', string $type = 'all', string $q = ''): array {
        try {
            $db = static::getDb();
            $sql = "SELECT * FROM career_posts
                    WHERE is_active = 1
                      AND (application_deadline IS NULL OR application_deadline >= CURDATE())";
            $params = [];

            if ($department !== '' && strtolower($department) !== 'all') {
                $sql .= " AND LOWER(department) = :department";
                $params['department'] = strtolower(trim($department));
            }
            if ($type !== '' && strtolower($type) !== 'all' && array_key_exists($type, self::EMPLOYMENT_TYPES)) {
                $sql .= " AND employment_type = :employment_type";
                $params['employment_type'] = $type;
            }
            if (trim($q) !== '') {
                $sql .= " AND (title LIKE :q1 OR department LIKE :q2 OR location LIKE :q3 OR summary LIKE :q4)";
                $like = '%' . trim($q) . '%';
                $params['q1'] = $like;
                $params['q2'] = $like;
                $params['q3'] = $like;
                $params['q4'] = $like;
            }

            $sql .= " ORDER BY is_featured DESC, sort_order ASC, id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return array_map([self::class, 'decodeRow'], $stmt->fetchAll());
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Distinct active departments for filter chips.
     */
    public static function getDepartments(): array {
        try {
            $db = static::getDb();
            $stmt = $db->query(
                "SELECT DISTINCT department FROM career_posts
                 WHERE is_active = 1
                   AND (application_deadline IS NULL OR application_deadline >= CURDATE())
                   AND department <> ''
                 ORDER BY department ASC"
            );
            return $stmt->fetchAll(\PDO::FETCH_COLUMN) ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Find an active career post by slug for the public detail page.
     */
    public static function findBySlugActive(string $slug): ?array {
        try {
            $db = static::getDb();
            $stmt = $db->prepare("SELECT * FROM career_posts WHERE slug = :slug AND is_active = 1 LIMIT 1");
            $stmt->execute(['slug' => $slug]);
            $row = $stmt->fetch();
            return $row ? self::decodeRow($row) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get all career posts (including drafts and expired) for admin management.
     */
    public static function getAllForAdmin(string $status = 'all', string $department = 'all', string $q = ''): array {
        try {
            $db = static::getDb();
            $sql = "SELECT * FROM career_posts WHERE 1=1";
            $params = [];

            if ($status === 'active') {
                $sql .= " AND is_active = 1";
            } elseif ($status === 'draft') {
                $sql .= " AND is_active = 0";
            }

            if ($department !== '' && strtolower($department) !== 'all') {
                $sql .= " AND LOWER(department) = :department";
                $params['department'] = strtolower(trim($department));
            }

            if (trim($q) !== '') {
                $sql .= " AND (title LIKE :q1 OR department LIKE :q2 OR location LIKE :q3 OR slug LIKE :q4)";
                $like = '%' . trim($q) . '%';
                $params['q1'] = $like;
                $params['q2'] = $like;
                $params['q3'] = $like;
                $params['q4'] = $like;
            }

            $sql .= " ORDER BY sort_order ASC, id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return array_map([self::class, 'decodeRow'], $stmt->fetchAll());
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * All distinct departments across all posts (for admin filter).
     */
    public static function getAllDepartments(): array {
        try {
            $db = static::getDb();
            $stmt = $db->query("SELECT DISTINCT department FROM career_posts WHERE department <> '' ORDER BY department ASC");
            return $stmt->fetchAll(\PDO::FETCH_COLUMN) ?: [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function findById(int $id): ?array {
        try {
            $row = parent::find($id);
            return $row ? self::decodeRow($row) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string {
        $base = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
        if ($base === '') {
            $base = 'career-post';
        }

        $db = static::getDb();
        $slug = $base;
        $suffix = 2;

        while (true) {
            if ($ignoreId !== null) {
                $stmt = $db->prepare("SELECT id FROM career_posts WHERE slug = :slug AND id <> :id LIMIT 1");
                $stmt->execute(['slug' => $slug, 'id' => $ignoreId]);
            } else {
                $stmt = $db->prepare("SELECT id FROM career_posts WHERE slug = :slug LIMIT 1");
                $stmt->execute(['slug' => $slug]);
            }
            if (!$stmt->fetch()) {
                return $slug;
            }
            $slug = $base . '-' . $suffix;
            $suffix++;
        }
    }

    public static function createPost(array $data): int {
        $payload = self::encodeJsonFields($data);
        return parent::create($payload);
    }

    public static function updatePost(int $id, array $data): bool {
        $db = static::getDb();
        $payload = self::encodeJsonFields($data);
        $sets = implode(', ', array_map(fn($col) => "`{$col}` = :{$col}", array_keys($payload)));
        $payload['id'] = $id;
        $stmt = $db->prepare("UPDATE career_posts SET {$sets} WHERE id = :id");
        return $stmt->execute($payload);
    }

    public static function toggleActive(int $id): bool {
        $db = static::getDb();
        $stmt = $db->prepare("UPDATE career_posts SET is_active = IF(is_active = 1, 0, 1) WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function deletePost(int $id): bool {
        $db = static::getDb();
        $stmt = $db->prepare("DELETE FROM career_posts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public static function reorder(array $orderMap): void {
        $db = static::getDb();
        $stmt = $db->prepare("UPDATE career_posts SET sort_order = :sort_order WHERE id = :id");
        foreach ($orderMap as $id => $sortOrder) {
            $stmt->execute([
                'id'         => (int) $id,
                'sort_order' => max(0, (int) $sortOrder),
            ]);
        }
    }

    private static function encodeJsonFields(array $data): array {
        foreach (['responsibilities', 'requirements', 'benefits'] as $col) {
            if (array_key_exists($col, $data) && is_array($data[$col])) {
                $data[$col] = !empty($data[$col])
                    ? json_encode(array_values($data[$col]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                    : null;
            }
        }
        return $data;
    }
}
