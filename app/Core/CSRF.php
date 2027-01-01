<?php
/**
 * CSRF Token Protection
 */

declare(strict_types=1);

class CSRF
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token = null): bool
    {
        $sessionToken = $_SESSION['_csrf_token'] ?? '';
        $provided = $token ?? ($_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        return $sessionToken !== '' && $provided !== '' && hash_equals($sessionToken, $provided);
    }

    public static function requireValid(): void
    {
        if (!self::verify()) {
            if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
                Response::json(['ok' => false, 'message' => 'Invalid security token (CSRF). Refresh and try again.'], 419);
            }
            http_response_code(419);
            exit('Invalid CSRF token. Please go back, refresh the page, and try again.');
        }
    }
}
