<?php
/**
 * Global Helper Functions
 * دوال مساعدة عامة
 */

/**
 * Format date/time in Arabic
 */
function formatDateAr(string $datetime, string $format = 'full'): string {
    $ts = strtotime($datetime);
    if (!$ts) return $datetime;

    $formats = [
        'full'  => 'd/m/Y H:i',
        'date'  => 'd/m/Y',
        'time'  => 'H:i',
        'short' => 'd/m H:i',
    ];

    return date($formats[$format] ?? $formats['full'], $ts);
}

/**
 * Format number with Arabic separators
 */
function formatNumber(float $num, int $decimals = 0): string {
    return number_format($num, $decimals, '.', ',');
}

/**
 * Relative time in Arabic
 */
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);

    if ($diff < 60)         return 'الآن';
    if ($diff < 3600)       return 'منذ ' . floor($diff / 60) . ' دقيقة';
    if ($diff < 86400)      return 'منذ ' . floor($diff / 3600) . ' ساعة';
    if ($diff < 2592000)    return 'منذ ' . floor($diff / 86400) . ' يوم';
    return date('d/m/Y', strtotime($datetime));
}

/**
 * Truncate text to given length
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Generate a URL-safe slug from Arabic/English text
 */
function slugify(string $text): string {
    $text = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $text);
    $text = strtolower(trim($text));
    $text = preg_replace('/[\s_-]+/', '-', $text);
    return trim($text, '-') ?: uniqid();
}

/**
 * Format file size
 */
function formatFileSize(int $bytes): string {
    if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
    if ($bytes >= 1048576)    return number_format($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024)       return number_format($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}

/**
 * Safe redirect
 */
function redirect(string $path): void {
    $url = BASE_URL . '/' . ltrim($path, '/');
    header('Location: ' . $url);
    exit;
}

/**
 * Return JSON response and exit
 */
function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Distance between two coordinates in km (Haversine formula)
 */
function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float {
    $R    = 6371;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a    = sin($dLat/2)**2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2)**2;
    return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
}

/**
 * Paginate array
 */
function paginateArray(array $items, int $perPage, int $page): array {
    $total   = count($items);
    $offset  = ($page - 1) * $perPage;
    return [
        'items'        => array_slice($items, $offset, $perPage),
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $page,
        'total_pages'  => (int) ceil($total / $perPage),
    ];
}

/**
 * Sanitize for HTML output (alias)
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Get congestion label in Arabic
 */
function congestionLabel(string $level): string {
    return match($level) {
        'empty'       => 'فارغة',
        'normal'      => 'عادي',
        'crowded'     => 'مزدحم',
        'very_crowded'=> 'مزدحم جداً',
        default       => $level
    };
}

/**
 * Get route type label in Arabic
 */
function routeTypeLabel(string $type): string {
    return match($type) {
        'bus'         => 'باص',
        'minibus'     => 'سرفيس',
        'metro'       => 'مترو',
        'tram'        => 'ترامواي',
        'shared_taxi' => 'سيارة أجرة',
        default       => $type
    };
}

/**
 * Days of week labels in Arabic
 */
function daysOfWeekAr(string $daysStr): string {
    $map = [
        'sat' => 'س', 'sun' => 'أ', 'mon' => 'ن',
        'tue' => 'ث', 'wed' => 'ر', 'thu' => 'خ', 'fri' => 'ج'
    ];
    $days = array_filter(explode(',', $daysStr));
    return implode(' ', array_map(fn($d) => $map[trim($d)] ?? $d, $days));
}
