<?php
declare(strict_types=1);

class AccountController
{
    public function index(): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();
        $userId = Auth::id();
        $uStmt = $pdo->prepare('SELECT id, full_name, email, mobile, role, created_at FROM users WHERE id = ?');
        $uStmt->execute([$userId]);
        $user = $uStmt->fetch();

        $oCount = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
        $oCount->execute([$userId]);
        $totalOrders = (int)$oCount->fetchColumn();

        View::render('account/index', [
            'metaTitle' => 'My Profile — Majdoors',
            'profile' => $user,
            'totalOrders' => $totalOrders,
        ]);
    }

    public function updateProfile(): void
    {
        Auth::requireLogin();
        CSRF::requireValid();
        $name = trim($_POST['full_name'] ?? '');
        $mobile = preg_replace('/[^0-9]/', '', $_POST['mobile'] ?? '') ?? '';
        if ($name === '' || strlen($mobile) < 10) {
            flash('error', 'Please enter a valid name and 10-digit mobile number.');
            redirect('/account');
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, mobile = ? WHERE id = ?');
        $stmt->execute([$name, $mobile, Auth::id()]);
        $_SESSION['user']['full_name'] = $name;
        $_SESSION['user']['mobile'] = $mobile;
        flash('success', 'Profile updated.');
        redirect('/account');
    }

    public function orders(): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? AND order_type IN ('product', 'mixed') ORDER BY id DESC");
        $stmt->execute([Auth::id()]);
        $orders = $stmt->fetchAll();

        View::render('account/orders', [
            'metaTitle' => 'My Orders — Majdoors',
            'orders' => $orders,
        ]);
    }

    public function bookings(): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? AND order_type IN ('service', 'mixed') ORDER BY id DESC");
        $stmt->execute([Auth::id()]);
        $bookings = $stmt->fetchAll();

        View::render('account/bookings', [
            'metaTitle' => 'My Service Bookings — Majdoors',
            'bookings' => $bookings,
        ]);
    }

    public function addresses(): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
        $stmt->execute([Auth::id()]);
        $addresses = $stmt->fetchAll();

        View::render('account/addresses', [
            'metaTitle' => 'Saved Addresses — Majdoors',
            'addresses' => $addresses,
        ]);
    }

    public function saveAddress(): void
    {
        Auth::requireLogin();
        CSRF::requireValid();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO addresses (user_id, label, recipient_name, mobile, address_line, landmark, city, state, pincode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            Auth::id(),
            trim($_POST['label'] ?? 'Home'),
            trim($_POST['recipient_name'] ?? ''),
            trim($_POST['mobile'] ?? ''),
            trim($_POST['address_line'] ?? ''),
            trim($_POST['landmark'] ?? ''),
            trim($_POST['city'] ?? ''),
            trim($_POST['state'] ?? ''),
            trim($_POST['pincode'] ?? ''),
        ]);
        flash('success', 'Address saved.');
        redirect('/account/addresses');
    }

    public function deleteAddress(): void
    {
        Auth::requireLogin();
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $pdo = Database::getConnection();
        $pdo->prepare('DELETE FROM addresses WHERE id = ? AND user_id = ?')->execute([$id, Auth::id()]);
        flash('success', 'Address removed.');
        redirect('/account/addresses');
    }
}
