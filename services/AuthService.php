<?php

namespace services;
use repositories\AuthRepository;
class AuthService
{
    private $authRepository;

    public function __construct()
    {
        $this->authRepository = new AuthRepository();
    }

    public function login(string $username, string $password): ?array
    {
        $user = $this->authRepository->findByUsername(trim($username));

        if ($user === null || !$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        $this->authRepository->updateLastLogin((int)$user['id']);
        unset($user['password_hash']);
        return $user;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // Redirects to /login when the logged-in user does not have one of the given roles
    public function requireRole(string ...$roles): void
    {
        $role = $_SESSION['user']['role'] ?? null;

        if (!in_array($role, $roles, true)) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }
    }
}
