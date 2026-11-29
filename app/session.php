<?php
function startShopSession(): void
{
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
    $_SESSION['cart'] ??= [];
    $_SESSION['token'] ??= bin2hex(random_bytes(24));

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], postText('token'))) {
        http_response_code(403);
        exit('Your session has changed. Return to the page and try again.');
    }
}

function redirectTo(string $page): void
{
    header('Location: ' . $page, true, 303);
    exit;
}
function postText(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
