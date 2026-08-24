<?php
/**
 * Session bootstrap + authentication guard.
 * Include this at the very top of every protected page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * BASE_URL — the web-accessible path prefix the app is installed under.
 *
 * The app may be deployed at the server's document root (e.g. an
 * `php -S localhost:8000` server started inside the project folder, where
 * BASE_URL is "") or inside a subfolder (e.g. XAMPP's
 * htdocs/student-management-system, where BASE_URL is
 * "/student-management-system"). Every internal link and redirect in the
 * app is built from this constant instead of a hardcoded leading slash, so
 * the same codebase works at any install depth without editing anything.
 */
if (!defined('BASE_URL')) {
    $appRoot = str_replace('\\', '/', rtrim(dirname(__DIR__), '\\/'));
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '\\/')) : '';
    $base = '';
    if ($docRoot !== '' && str_starts_with($appRoot, $docRoot)) {
        $base = substr($appRoot, strlen($docRoot));
        if ($base === false) {
            $base = '';
        }
    }
    define('BASE_URL', $base);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }
}

function currentUserName(): string
{
    return $_SESSION['full_name'] ?? 'Guest';
}
