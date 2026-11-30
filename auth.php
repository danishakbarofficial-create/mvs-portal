<?php
// MVS ICT & Telecom - Authentication & Role-Based Access Control

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

class Auth {
    public static function normalizeRole(?string $role, ?string $username = null): string {
        $r = strtolower(trim((string)$role));
        $aliasMap = [
            'admin' => 'admin',
            'super admin' => 'admin',
            'superadmin' => 'admin',
            'super_admin' => 'admin',
            'administrator' => 'admin',
            'system admin' => 'admin',
            'executive' => 'executive',
            'exec' => 'executive',
            'management' => 'executive',
            'ceo' => 'executive',
            'gm' => 'executive',
            'director' => 'executive',
            'pm' => 'pm',
            'project manager' => 'pm',
            'project_manager' => 'pm',
            'sales' => 'sales',
            'sales rep' => 'sales',
            'sales_rep' => 'sales',
            'salesperson' => 'sales'
        ];
        if (isset($aliasMap[$r])) {
            return $aliasMap[$r];
        }
        if ($r === '' && strtolower(trim((string)$username)) === 'admin') {
            return 'admin';
        }
        return $r;
    }

    public static function getCurrentUser(): ?array {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        $username = $_SESSION['username'] ?? '';
        return [
            'id' => $_SESSION['user_id'],
            'username' => $username,
            'name' => $_SESSION['name'] ?? '',
            'email' => $_SESSION['email'] ?? '',
            'phone' => $_SESSION['phone'] ?? '',
            'role' => self::normalizeRole($_SESSION['role'] ?? '', $username)
        ];
    }

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    public static function getRole(): ?string {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        return self::normalizeRole($_SESSION['role'] ?? '', $_SESSION['username'] ?? '');
    }

    public static function isExecutive(): bool {
        return self::getRole() === 'executive';
    }

    public static function isSales(): bool {
        return self::getRole() === 'sales';
    }

    public static function isPM(): bool {
        return self::getRole() === 'pm';
    }

    public static function isAdmin(): bool {
        return self::getRole() === 'admin';
    }

    public static function login(string $username, string $password): array {
        $pdo = Database::getConnection();
        $username = trim($username);
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (LOWER(TRIM(username)) = LOWER(?) OR LOWER(TRIM(email)) = LOWER(?)) AND (status = 'active' OR status IS NULL OR status = '') LIMIT 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'User not found or inactive'];
        }

        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid password'];
        }

        $normalizedRole = self::normalizeRole($user['role'] ?? '', $user['username'] ?? '');

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'] ?? '';
        $_SESSION['role'] = $normalizedRole;

        return [
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'name' => $user['name'],
                'role' => $normalizedRole
            ]
        ];
    }

    public static function logout(): void {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }

    public static function requireLogin(array $allowedRoles = []): array {
        $user = self::getCurrentUser();
        $isCli = (php_sapi_name() === 'cli');
        $isApi = $isCli || (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
              || (!empty($_SERVER['REQUEST_URI']) && str_contains($_SERVER['REQUEST_URI'], '/api/'));

        if (!$user) {
            if ($isApi) {
                if (!headers_sent()) {
                    header('Content-Type: application/json');
                    http_response_code(401);
                }
                echo json_encode(['error' => 'Authentication required', 'redirect' => 'login.php']);
                exit;
            }
            if (!headers_sent()) {
                header('Location: login.php');
            }
            exit;
        }

        if (!empty($allowedRoles)) {
            $role = self::normalizeRole($user['role'] ?? '', $user['username'] ?? '');
            $isAdminUser = ($role === 'admin' || strtolower(trim((string)($user['username'] ?? ''))) === 'admin');
            $allowedNormalized = array_map(fn($r) => strtolower(trim((string)$r)), $allowedRoles);
            $isAllowed = in_array($role, $allowedNormalized, true) || $isAdminUser;
            if (!$isAllowed) {
                if ($isApi) {
                    if (!headers_sent()) {
                        header('Content-Type: application/json');
                        http_response_code(403);
                    }
                    echo json_encode(['error' => 'Forbidden: Access denied for role ' . $role]);
                    exit;
                }
                if (!headers_sent()) {
                    if ($role === 'sales') {
                        header('Location: sales_portal.php');
                        exit;
                    } elseif ($role === 'pm') {
                        header('Location: pm_portal.php');
                        exit;
                    } elseif ($role === 'executive') {
                        header('Location: executive_portal.php');
                        exit;
                    } elseif ($role === 'admin') {
                        header('Location: admin.php');
                        exit;
                    }
                }
                http_response_code(403);
                die('Access Denied: You do not have permission to view this section.');
            }
        }

        return $user;
    }
}
