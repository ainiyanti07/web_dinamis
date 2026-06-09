<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /financeumkm/login.php');
        exit;
    }
}

function userId(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

function userName(): string {
    return htmlspecialchars($_SESSION['username'] ?? '');
}

// Format Rupiah
function rupiah(float $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

// Sanitize input
function clean(string $v): string {
    return htmlspecialchars(trim($v));
}

// Flash message
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $c = $f['type'] === 'success' ? '#27ae60' : ($f['type'] === 'danger' ? '#c0392b' : '#2980b9');
    return "<div style='background:{$c};color:#fff;padding:.75rem 1rem;border-radius:6px;margin-bottom:1rem;'>
                {$f['msg']}
            </div>";
}
