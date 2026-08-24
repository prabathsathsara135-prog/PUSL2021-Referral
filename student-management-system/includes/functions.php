<?php
/**
 * Shared helper functions.
 */

/** Escape output to prevent XSS when echoing user-supplied data. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Set a one-time flash message shown on the next page load. */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Retrieve and clear the flash message, if any. */
function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Basic redirect helper. $path is an app-relative path starting with "/". */
function redirect(string $path): void
{
    header("Location: " . BASE_URL . $path);
    exit;
}
