<?php
// helpers/functions.php

/**
 * Sanitise string for HTML output
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Format price with currency symbol
 */
function formatPrice(float $amount, string $symbol = '₹'): string {
    return $symbol . number_format($amount, 2);
}

/**
 * Generate a URL slug from a string
 */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Truncate a string with ellipsis
 */
function truncate(string $text, int $length = 100, string $append = '…'): string {
    if (strlen($text) <= $length) return $text;
    return rtrim(substr($text, 0, $length)) . $append;
}

/**
 * Return human-readable time difference
 */
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60)   . 'm ago';
    if ($diff < 86400)  return floor($diff / 3600)  . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('d M Y', strtotime($datetime));
}

/**
 * Redirect helper used outside controllers
 */
function redirectTo(string $url): void {
    if (!str_starts_with($url, 'http')) {
        $url = (defined('BASE_URL') ? BASE_URL : '') . $url;
    }
    header("Location: $url");
    exit;
}

/**
 * Generate a CSRF token (stored in session)
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output a hidden CSRF input field
 */
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

/**
 * Dump and die (debugging)
 */
function dd(mixed ...$vars): never {
    echo '<pre style="background:#1e1e2e;color:#cdd6f4;padding:1rem;border-radius:8px;overflow:auto">';
    foreach ($vars as $v) {
        var_dump($v);
    }
    echo '</pre>';
    exit;
}

/**
 * Safe JSON response helper
 */
function jsonResponse(mixed $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get current full URL
 */
function currentUrl(): string {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}
