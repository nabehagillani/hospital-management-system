<?php
/**
 * Auth
 * ----------------------------------------------------------------
 * Thin static helper around $_SESSION for authentication + RBAC
 * (role based access control). Passwords are always handled via
 * password_hash()/password_verify() — never stored in plain text.
 */
class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->firstWhere(['email' => $email]);

        if (!$user || $user['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'photo' => $user['photo'] ?? null,
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    /** Redirect a guest to the login page. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    /** Redirect to a 403 page if the current user doesn't hold one of $roles. */
    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            require ROOT_PATH . '/views/errors/403.php';
            exit;
        }
    }

    /** Where should this role land after login? */
    public static function homeFor(string $role): string
    {
        return match ($role) {
            'admin'        => 'admin/dashboard',
            'doctor'       => 'doctorPortal/dashboard',
            'receptionist' => 'receptionistPortal/dashboard',
            'nurse', 'staff' => 'staffPortal/dashboard',
            'patient'      => 'patientPortal/dashboard',
            default        => 'login',
        };
    }
}
