<?php
require_once __DIR__ . '/config.php';

function h(?string $text): string { return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function db(): PDO { global $pdo; return $pdo; }
function rows(string $sql, array $params = []): array { $st = db()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
function one(string $sql, array $params = []): array|false { $st = db()->prepare($sql); $st->execute($params); return $st->fetch(); }
function execute_sql(string $sql, array $params = []): int { $st = db()->prepare($sql); $st->execute($params); return $st->rowCount(); }
function money(float|string $price): string { return '$' . number_format((float)$price, 2); }
function date_fmt(string $date): string { return date('D, M j, Y', strtotime($date)); }
function time_fmt(string $date): string { return date('g:i A', strtotime($date)); }
function current_user(): array|false { return $_SESSION['user'] ?? false; }
function logged_in(): bool { return (bool)current_user(); }
function is_admin(): bool { return logged_in() && current_user()['role'] === 'admin'; }
function require_login(): void { if (!logged_in()) { flash('warning', 'Please log in first.'); redirect('login.php'); } }
function require_admin(): void { if (!is_admin()) { http_response_code(403); exit('403 - Admin access only.'); } }
function csrf(): string { if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); } return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h(csrf()) . '">'; }
function verify_csrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Security token expired. Go back, refresh, and try again.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'][] = compact('type', 'message'); }
function flashes(): array { $messages = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $messages; }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function post_only(): void { if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST required'); } verify_csrf(); }
function text_length(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s); }
function form_string(string $key, int $max = 255): string { $s = trim((string)($_POST[$key] ?? '')); return function_exists('mb_substr') ? mb_substr($s, 0, $max) : substr($s, 0, $max); }
function valid_email(string $email): bool { return (bool)filter_var($email, FILTER_VALIDATE_EMAIL); }
function active_membership(int $user_id): array|false { return one("SELECT m.*, p.name AS plan_name, p.allows_classes FROM memberships m JOIN plans p ON p.id=m.plan_id WHERE m.user_id=? AND m.status='active' AND m.end_date >= CURDATE() ORDER BY m.id DESC LIMIT 1", [$user_id]); }
function asset_image(string $filename): string { return 'assets/img/' . rawurlencode(basename($filename)); }
function class_photo(string $category): string {
    $map = ['Strength' => 'strength-photo.jpg', 'Cardio' => 'cardio-photo.jpg', 'Boxing' => 'boxing-photo.jpg', 'Mobility' => 'mobility-photo.jpg', 'HIIT' => 'hiit-photo.jpg'];
    return 'assets/img/' . ($map[$category] ?? 'strength-photo.jpg');
}
