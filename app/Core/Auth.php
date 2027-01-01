<?php
/**
 * Unified Authentication & Role-Based Access Control (RBAC)
 */

declare(strict_types=1);

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user']['id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && (($_SESSION['user']['role'] ?? '') === 'admin');
    }

    public static function login(array $user): void
    {
        $oldToken = $_SESSION['cart_token'] ?? null;
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'mobile' => $user['mobile'],
            'role' => $user['role'],
        ];

        // Merge any guest cart items into this user's cart
        if ($oldToken) {
            self::mergeGuestCart((int)$user['id'], $oldToken);
        }
    }

    private static function mergeGuestCart(int $userId, string $token): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('SELECT * FROM cart_items WHERE session_token = ? AND user_id IS NULL');
            $stmt->execute([$token]);
            $guestItems = $stmt->fetchAll();

            foreach ($guestItems as $item) {
                if ($item['item_type'] === 'product' && $item['product_id']) {
                    $chk = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE user_id = ? AND item_type = "product" AND product_id = ? LIMIT 1');
                    $chk->execute([$userId, $item['product_id']]);
                    if ($existing = $chk->fetch()) {
                        $upd = $pdo->prepare('UPDATE cart_items SET quantity = quantity + ? WHERE id = ?');
                        $upd->execute([(int)$item['quantity'], (int)$existing['id']]);
                        $pdo->prepare('DELETE FROM cart_items WHERE id = ?')->execute([(int)$item['id']]);
                    } else {
                        $pdo->prepare('UPDATE cart_items SET user_id = ?, session_token = NULL WHERE id = ?')->execute([$userId, (int)$item['id']]);
                    }
                } elseif ($item['item_type'] === 'service' && $item['service_id']) {
                    $chk = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE user_id = ? AND item_type = "service" AND service_id = ? LIMIT 1');
                    $chk->execute([$userId, $item['service_id']]);
                    if ($existing = $chk->fetch()) {
                        $upd = $pdo->prepare('UPDATE cart_items SET quantity = quantity + ? WHERE id = ?');
                        $upd->execute([(int)$item['quantity'], (int)$existing['id']]);
                        $pdo->prepare('DELETE FROM cart_items WHERE id = ?')->execute([(int)$item['id']]);
                    } else {
                        $pdo->prepare('UPDATE cart_items SET user_id = ?, session_token = NULL WHERE id = ?')->execute([$userId, (int)$item['id']]);
                    }
                }
            }
        } catch (Throwable $e) {
            error_log('Cart merge error: ' . $e->getMessage());
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please sign in to continue.');
            redirect('/login?next=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        }
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            flash('error', 'Please sign in with your administrator account.');
            redirect('/login?next=' . urlencode($_SERVER['REQUEST_URI'] ?? '/admin'));
        }
        if (!self::isAdmin()) {
            http_response_code(403);
            if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                Response::json(['ok' => false, 'message' => 'Forbidden: Admin access required.'], 403);
            }
            View::render('errors/404', ['code' => 403, 'title' => 'Access Denied', 'message' => 'You do not have permission to access the Admin Panel.']);
            exit;
        }
    }
}
