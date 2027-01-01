<?php
declare(strict_types=1);

class AuthController
{
    private function createAndSendOtp(string $email, string $purpose): void
    {
        $pdo = Database::getConnection();
        $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $otpHash = password_hash($otp, PASSWORD_BCRYPT);
        $expiresAt = date('Y-m-d H:i:s', time() + 600); // 10 minutes

        $pdo->prepare('DELETE FROM email_otps WHERE email = ? AND purpose = ?')->execute([$email, $purpose]);
        $pdo->prepare('INSERT INTO email_otps (email, otp_hash, purpose, expires_at) VALUES (?, ?, ?, ?)')
            ->execute([$email, $otpHash, $purpose, $expiresAt]);

        $label = $purpose === 'reset' ? 'Password Reset' : 'Email Verification';
        Mailer::sendOtp($email, $otp, $label);
    }

    private function verifyOtpCode(string $email, string $otp, string $purpose): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM email_otps WHERE email = ? AND purpose = ? AND expires_at >= NOW() ORDER BY id DESC LIMIT 1');
        $stmt->execute([$email, $purpose]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        if (!password_verify($otp, $row['otp_hash'])) {
            return false;
        }
        $pdo->prepare('DELETE FROM email_otps WHERE email = ? AND purpose = ?')->execute([$email, $purpose]);
        return true;
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect(Auth::isAdmin() ? '/admin' : '/account');
        }
        View::render('auth/login', [
            'metaTitle' => 'Sign In — Majdoors',
            'next' => $_GET['next'] ?? '',
        ]);
    }

    public function handleLogin(): void
    {
        CSRF::requireValid();
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $next = trim($_POST['next'] ?? '');

        if ($email === '' || $password === '') {
            flash('error', 'Please enter both email and password.');
            redirect('/login');
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }

        if (!empty($user['is_blocked'])) {
            flash('error', 'Your account has been suspended. Please contact support.');
            redirect('/login');
        }

        Auth::login($user);
        flash('success', 'Welcome back, ' . $user['full_name'] . '!');

        if ($next !== '' && str_starts_with($next, '/') && !str_starts_with($next, '//')) {
            redirect($next);
        }

        redirect($user['role'] === 'admin' ? '/admin' : '/account');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('/account');
        }
        View::render('auth/register', [
            'metaTitle' => 'Create Account — Majdoors',
        ]);
    }

    public function handleRegister(): void
    {
        CSRF::requireValid();
        $name = trim($_POST['full_name'] ?? '');
        $mobile = preg_replace('/[^0-9]/', '', $_POST['mobile'] ?? '') ?? '';
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($name === '' || strlen($mobile) < 10 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            flash('error', 'Please fill all fields correctly (password min 6 chars, valid 10-digit mobile).');
            redirect('/register');
        }

        $pdo = Database::getConnection();
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $chk->execute([$email]);
        if ($chk->fetch()) {
            flash('error', 'An account with this email already exists. Please sign in.');
            redirect('/login');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, mobile, password_hash, role, is_email_verified) VALUES (?, ?, ?, ?, 'customer', 0)");
        $stmt->execute([$name, $email, $mobile, $hash]);

        $this->createAndSendOtp($email, 'register');
        $_SESSION['pending_verify_email'] = $email;

        flash('success', 'OTP sent to your email. Please verify to activate your account.');
        redirect('/verify-otp');
    }

    public function showVerifyOtp(): void
    {
        $email = $_SESSION['pending_verify_email'] ?? ($_GET['email'] ?? '');
        if ($email === '') {
            redirect('/login');
        }
        View::render('auth/verify_otp', [
            'metaTitle' => 'Verify Email OTP — Majdoors',
            'email' => $email,
        ]);
    }

    public function handleVerifyOtp(): void
    {
        CSRF::requireValid();
        $email = strtolower(trim($_POST['email'] ?? ''));
        $otp = trim($_POST['otp'] ?? '');

        if (!$this->verifyOtpCode($email, $otp, 'register')) {
            flash('error', 'Invalid or expired OTP. Please try again.');
            redirect('/verify-otp?email=' . urlencode($email));
        }

        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE users SET is_email_verified = 1 WHERE email = ?')->execute([$email]);
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($user = $stmt->fetch()) {
            unset($_SESSION['pending_verify_email']);
            Auth::login($user);
            flash('success', 'Email verified! Welcome to Majdoors.');
            redirect('/account');
        }
        redirect('/login');
    }

    public function showForgotPassword(): void
    {
        View::render('auth/forgot_password', [
            'metaTitle' => 'Forgot Password — Majdoors',
        ]);
    }

    public function handleForgotPassword(): void
    {
        CSRF::requireValid();
        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/forgot-password');
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $this->createAndSendOtp($email, 'reset');
        }

        $_SESSION['pending_reset_email'] = $email;
        flash('success', 'If that email is registered, a 6-digit reset OTP has been sent.');
        redirect('/reset-password');
    }

    public function showResetPassword(): void
    {
        $email = $_SESSION['pending_reset_email'] ?? ($_GET['email'] ?? '');
        if ($email === '') {
            redirect('/forgot-password');
        }
        View::render('auth/reset_password', [
            'metaTitle' => 'Reset Password — Majdoors',
            'email' => $email,
        ]);
    }

    public function handleResetPassword(): void
    {
        CSRF::requireValid();
        $email = strtolower(trim($_POST['email'] ?? ''));
        $otp = trim($_POST['otp'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (strlen($password) < 6) {
            flash('error', 'Password must be at least 6 characters.');
            redirect('/reset-password?email=' . urlencode($email));
        }

        if (!$this->verifyOtpCode($email, $otp, 'reset')) {
            flash('error', 'Invalid or expired OTP.');
            redirect('/reset-password?email=' . urlencode($email));
        }

        $pdo = Database::getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET password_hash = ?, is_email_verified = 1 WHERE email = ?')->execute([$hash, $email]);

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($user = $stmt->fetch()) {
            unset($_SESSION['pending_reset_email']);
            Auth::login($user);
            flash('success', 'Password updated successfully!');
            redirect($user['role'] === 'admin' ? '/admin' : '/account');
        }
        redirect('/login');
    }

    public function resendOtp(): void
    {
        CSRF::requireValid();
        $email = strtolower(trim($_POST['email'] ?? ''));
        $purpose = ($_POST['purpose'] ?? 'register') === 'reset' ? 'reset' : 'register';
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->createAndSendOtp($email, $purpose);
            flash('success', 'A new OTP has been sent to ' . $email);
        }
        redirect($purpose === 'reset' ? '/reset-password' : '/verify-otp');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/');
    }
}
