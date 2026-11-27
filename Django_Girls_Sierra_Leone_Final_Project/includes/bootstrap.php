<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Lax']);
    session_start();
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { $sent=$_POST['csrf_token'] ?? ''; if (!$sent || !hash_equals($_SESSION['csrf'] ?? '', $sent)) { http_response_code(419); exit('Your form session expired. Please go back and try again.'); } }
function flash(string $type,string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function user(): ?array { return $_SESSION['user'] ?? null; }
function logged_in(): bool { return user() !== null; }
function require_login(): void { if (!logged_in()) { flash('warning','Please sign in to continue.'); header('Location: index.php?page=login'); exit; } }
function require_role(string ...$roles): void { require_login(); if (!in_array(user()['role'] ?? 'member',$roles,true)) { http_response_code(403); exit('You do not have permission to access this page.'); } }
function go(string $page): never { header('Location: index.php?page=' . urlencode($page)); exit; }
function setting(string $key,string $fallback=''): string { $s=db()->prepare('SELECT setting_value FROM settings WHERE setting_key=?'); $s->execute([$key]); return (string)($s->fetchColumn() ?: $fallback); }
