<?php
namespace App\Core;

declare(strict_types=1);

class CSRF
{
    private string $tokenKey;
    private Session $session;

    public function __construct(string $tokenKey, Session $session)
    {
        $this->tokenKey = $tokenKey;
        $this->session = $session;

        if (!$this->session->get($this->tokenKey)) {
            $this->regenerateToken();
        }
    }

    public function token(): string
    {
        return (string)$this->session->get($this->tokenKey);
    }

    public function regenerateToken(): void
    {
        $this->session->set($this->tokenKey, bin2hex(random_bytes(32)));
    }

    public function validate(string $token): bool
    {
        return hash_equals($this->token(), $token);
    }
}
