<?php

const FRESHOPIA_COOKIE_CART = 'freshopia_panier';
const FRESHOPIA_COOKIE_LAST_EMAIL = 'freshopia_last_email';
const FRESHOPIA_COOKIE_CONSENT = 'freshopia_cookie_consent';

function freshopia_cookie_options(int $days): array
{
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    return [
        'expires' => time() + ($days * 86400),
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}

function freshopia_save_cart_cookie(array $panier): bool
{
    if (!freshopia_has_cookie_consent()) {
        return false;
    }

    $payload = json_encode($panier, JSON_UNESCAPED_UNICODE);
    if ($payload === false) {
        return false;
    }

    return setcookie(FRESHOPIA_COOKIE_CART, $payload, freshopia_cookie_options(30));
}

function freshopia_clear_cart_cookie(): bool
{
    return setcookie(FRESHOPIA_COOKIE_CART, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function freshopia_load_cart_cookie(): array
{
    if (!freshopia_has_cookie_consent()) {
        return [];
    }

    if (empty($_COOKIE[FRESHOPIA_COOKIE_CART])) {
        return [];
    }

    $decoded = json_decode($_COOKIE[FRESHOPIA_COOKIE_CART], true);
    if (!is_array($decoded)) {
        return [];
    }

    $clean = [];
    foreach ($decoded as $item) {
        if (!is_array($item)) {
            continue;
        }

        $id = isset($item['id']) ? (int) $item['id'] : 0;
        $nom = isset($item['nom']) ? trim((string) $item['nom']) : '';
        $prix = isset($item['prix']) ? (float) $item['prix'] : 0;
        $quantite = isset($item['quantite']) ? (int) $item['quantite'] : 0;

        if ($id <= 0 || $nom === '' || $prix <= 0 || $quantite <= 0) {
            continue;
        }

        $clean[$id] = [
            'id' => $id,
            'nom' => mb_substr($nom, 0, 120),
            'prix' => $prix,
            'quantite' => $quantite
        ];
    }

    return $clean;
}

function freshopia_save_last_email_cookie(string $email): bool
{
    if (!freshopia_has_cookie_consent()) {
        return false;
    }

    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return setcookie(FRESHOPIA_COOKIE_LAST_EMAIL, $email, freshopia_cookie_options(30));
}

function freshopia_get_last_email_cookie(): string
{
    if (!freshopia_has_cookie_consent()) {
        return '';
    }

    $email = trim((string) ($_COOKIE[FRESHOPIA_COOKIE_LAST_EMAIL] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return '';
    }

    return $email;
}

function freshopia_get_cookie_consent_status(): string
{
    $status = (string) ($_COOKIE[FRESHOPIA_COOKIE_CONSENT] ?? '');
    if ($status === 'accepted' || $status === 'rejected') {
        return $status;
    }

    return '';
}

function freshopia_has_cookie_consent(): bool
{
    return freshopia_get_cookie_consent_status() === 'accepted';
}

function freshopia_set_cookie_consent(bool $accepted): bool
{
    $value = $accepted ? 'accepted' : 'rejected';
    return setcookie(FRESHOPIA_COOKIE_CONSENT, $value, freshopia_cookie_options(180));
}

function freshopia_clear_last_email_cookie(): bool
{
    return setcookie(FRESHOPIA_COOKIE_LAST_EMAIL, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function freshopia_clear_optional_cookies(): void
{
    freshopia_clear_cart_cookie();
    freshopia_clear_last_email_cookie();
}
