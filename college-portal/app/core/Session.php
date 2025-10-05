<?php
namespace App\Core;

declare(strict_types=1);

class Session
{
    public static function init(array $options = []): self
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!empty($options['name'])) {
                session_name($options['name']);
            }
            session_set_cookie_params([
                'lifetime' => (int)($options['cookie_lifetime'] ?? 0),
                'path' => '/',
                'domain' => '',
                'secure' => (bool)($options['cookie_secure'] ?? false),
                'httponly' => (bool)($options['cookie_httponly'] ?? true),
                'samesite' => $options['cookie_samesite'] ?? 'Lax',
            ]);
            session_start();
        }
        return new self();
    }

    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
    }
}
