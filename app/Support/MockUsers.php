<?php

namespace App\Support;

/**
 * Mock authentication (mirrors petshop/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (vet@petshop.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'vet@petshop.com';
    public const DEMO_PASSWORD = 'demo123';

    /** @return array<string,mixed>|null */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Usuário';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Usuário';
        $name = $isDemo ? 'Dra. Marina Vet' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Veterinária',
            'phone' => '+55 11 98800-3001',
            'business' => 'Pet Vida — Loja & Clínica',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Veterinária',
            'phone' => '',
            'business' => 'Meu pet shop',
        ];
    }
}
