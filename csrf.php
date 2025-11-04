<?php
// csrf.php

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // 64 hex chars
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function csrf_field_html(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') . '">';
}

/**
 * Valide un token CSRF.
 * @param string|null $token
 * @param int $maxAge secondes (0 = no limit)
 * @return bool
 */
function csrf_validate(?string $token, int $maxAge = 1800): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) return false;
    if (!hash_equals((string)$_SESSION['csrf_token'], (string)$token)) return false;
    if ($maxAge > 0 && !empty($_SESSION['csrf_token_time']) && (time() - (int)$_SESSION['csrf_token_time']) > $maxAge) return false;
    return true;
}
