<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, full_name, email, role, phone, created_at FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch();

    return $user ?: null;
}

function requireAuth(array $roles = []): array
{
    $user = currentUser();

    if (!$user) {
        header('Location: login.php');
        exit;
    }

    if ($roles !== [] && !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('ليس لديك صلاحية الوصول إلى هذه الصفحة.');
    }

    return $user;
}

function loginUser(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);

    $user = $stmt->fetch();
    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['user_id'] = $user['id'];

    return true;
}

function roleDashboard(string $role): string
{
    return match ($role) {
        'admin' => 'admin.php',
        'worker' => 'worker.php',
        'designer' => 'designer.php',
        default => 'client.php',
    };
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $f;
}
