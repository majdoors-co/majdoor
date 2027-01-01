<?php
declare(strict_types=1);

class AdminController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function dashboard(): void
    {
        $pdo = Database::getConnection();
        $revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
        $todayOrders = (int)$pdo->query('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()')->fetchColumn();
        $activeBookings = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_type IN ('service', 'mixed') AND status IN ('pending','confirmed','packed','out_for_delivery')")->fetchColumn();
        $totalCustomers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
        $lowStock = $pdo->query('SELECT * FROM products WHERE is_active = 1 AND stock_qty <= 40 ORDER BY stock_qty ASC LIMIT 6')->fetchAll();
        $recentOrders = $pdo->query('SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 10')->fetchAll();

        View::render('admin/dashboard', [
            'metaTitle' => 'Admin Dashboard — Majdoors',
            'activeNav' => 'dashboard',
            'revenue' => $revenue,
            'todayOrders' => $todayOrders,
            'activeBookings' => $activeBookings,
            'totalCustomers' => $totalCustomers,
            'lowStock' => $lowStock,
            'recentOrders' => $recentOrders,
        ], 'layouts/admin');
    }

    public function categories(): void
    {
        $pdo = Database::getConnection();
        $categories = $pdo->query('SELECT * FROM categories ORDER BY type ASC, sort_order ASC, id ASC')->fetchAll();
        $subcategories = $pdo->query('SELECT s.*, c.name AS category_name FROM subcategories s JOIN categories c ON s.category_id = c.id ORDER BY c.id ASC, s.sort_order ASC')->fetchAll();

        View::render('admin/categories', [
            'metaTitle' => 'Categories & Subcategories — Admin',
            'activeNav' => 'categories',
            'categories' => $categories,
            'subcategories' => $subcategories,
        ], 'layouts/admin');
    }

    public function saveCategory(): void
    {
        CSRF::requireValid();
        $pdo = Database::getConnection();
        $name = trim($_POST['name'] ?? '');
        $type = ($_POST['type'] ?? 'product') === 'service' ? 'service' : 'product';
        $sort = (int)($_POST['sort_order'] ?? 0);
        if ($name === '') {
            flash('error', 'Category name is required.');
            redirect('/admin/categories');
        }
        $slug = slugify($name);
        $stmt = $pdo->prepare('INSERT INTO categories (type, name, slug, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->execute([$type, $name, $slug, trim($_POST['description'] ?? ''), $sort]);
        flash('success', 'Category added.');
        redirect('/admin/categories');
    }

    public function deleteCategory(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $pdo = Database::getConnection();
        try {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
            flash('success', 'Category deleted.');
        } catch (Throwable) {
            flash('error', 'Cannot delete category that has linked products/services.');
        }
        redirect('/admin/categories');
    }

    public function saveSubcategory(): void
    {
        CSRF::requireValid();
        $catId = (int)($_POST['category_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($catId <= 0 || $name === '') {
            flash('error', 'Category and subcategory name are required.');
            redirect('/admin/categories');
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO subcategories (category_id, name, slug, sort_order, is_active) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$catId, $name, slugify($name), (int)($_POST['sort_order'] ?? 0)]);
        flash('success', 'Subcategory added.');
        redirect('/admin/categories');
    }

    public function deleteSubcategory(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        Database::getConnection()->prepare('DELETE FROM subcategories WHERE id = ?')->execute([$id]);
        flash('success', 'Subcategory deleted.');
        redirect('/admin/categories');
    }

    public function products(): void
    {
        $pdo = Database::getConnection();
        $products = $pdo->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC')->fetchAll();
        $categories = $pdo->query("SELECT * FROM categories WHERE type = 'product' ORDER BY sort_order ASC")->fetchAll();
        $subcategories = $pdo->query('SELECT * FROM subcategories ORDER BY sort_order ASC')->fetchAll();

        View::render('admin/products', [
            'metaTitle' => 'Products — Admin',
            'activeNav' => 'products',
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
        ], 'layouts/admin');
    }

    public function saveProduct(): void
    {
        CSRF::requireValid();
        $title = trim($_POST['title'] ?? '');
        $sku = trim($_POST['sku'] ?? '') ?: 'MAJ-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $catId = (int)($_POST['category_id'] ?? 0);
        $subId = !empty($_POST['subcategory_id']) ? (int)$_POST['subcategory_id'] : null;
        $mrp = (float)($_POST['mrp'] ?? 0);
        $price = (float)($_POST['selling_price'] ?? 0);
        if ($title === '' || $catId <= 0 || $price <= 0) {
            flash('error', 'Title, category, and selling price are required.');
            redirect('/admin/products');
        }

        $imageUrl = trim($_POST['image_url'] ?? '') ?: null;
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO products (sku, category_id, subcategory_id, title, slug, brand, unit, mrp, selling_price, gst_percent, stock_qty, short_description, image_url, is_featured, is_bestseller, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $stmt->execute([
            $sku, $catId, $subId, $title, slugify($title) . '-' . rand(10, 99),
            trim($_POST['brand'] ?? ''), trim($_POST['unit'] ?? 'Piece'),
            $mrp ?: $price, $price, (float)($_POST['gst_percent'] ?? 18),
            (int)($_POST['stock_qty'] ?? 50), trim($_POST['short_description'] ?? ''),
            $imageUrl, !empty($_POST['is_featured']) ? 1 : 0, !empty($_POST['is_bestseller']) ? 1 : 0,
        ]);
        flash('success', 'Product created.');
        redirect('/admin/products');
    }

    public function deleteProduct(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        Database::getConnection()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
        flash('success', 'Product deleted.');
        redirect('/admin/products');
    }

    public function services(): void
    {
        $pdo = Database::getConnection();
        $services = $pdo->query('SELECT s.*, c.name AS category_name FROM services s JOIN categories c ON s.category_id = c.id ORDER BY s.id DESC')->fetchAll();
        $categories = $pdo->query("SELECT * FROM categories WHERE type = 'service' ORDER BY sort_order ASC")->fetchAll();

        View::render('admin/services', [
            'metaTitle' => 'Services — Admin',
            'activeNav' => 'services',
            'services' => $services,
            'categories' => $categories,
        ], 'layouts/admin');
    }

    public function saveService(): void
    {
        CSRF::requireValid();
        $title = trim($_POST['title'] ?? '');
        $catId = (int)($_POST['category_id'] ?? 0);
        $price = (float)($_POST['base_price'] ?? 0);
        if ($title === '' || $catId <= 0 || $price <= 0) {
            flash('error', 'Title, category, and base price are required.');
            redirect('/admin/services');
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO services (category_id, title, slug, base_price, pricing_unit, duration, inclusions_text, is_featured, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)');
        $stmt->execute([
            $catId, $title, slugify($title) . '-' . rand(10, 99), $price,
            trim($_POST['pricing_unit'] ?? 'Per Day'), trim($_POST['duration'] ?? '1 Day'),
            trim($_POST['inclusions_text'] ?? ''), !empty($_POST['is_featured']) ? 1 : 0,
        ]);
        flash('success', 'Service added.');
        redirect('/admin/services');
    }

    public function deleteService(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        Database::getConnection()->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
        flash('success', 'Service deleted.');
        redirect('/admin/services');
    }

    public function orders(): void
    {
        $pdo = Database::getConnection();
        $orders = $pdo->query('SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC')->fetchAll();
        View::render('admin/orders', [
            'metaTitle' => 'Orders & Bookings — Admin',
            'activeNav' => 'orders',
            'orders' => $orders,
        ], 'layouts/admin');
    }

    public function orderDetail(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? LIMIT 1');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) {
            redirect('/admin/orders');
        }
        $iStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $iStmt->execute([$id]);
        $items = $iStmt->fetchAll();

        View::render('admin/order_detail', [
            'metaTitle' => 'Order ' . $order['order_number'] . ' — Admin',
            'activeNav' => 'orders',
            'order' => $order,
            'items' => $items,
        ], 'layouts/admin');
    }

    public function updateOrderStatus(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        $allowed = ['pending', 'confirmed', 'packed', 'out_for_delivery', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            $status = 'pending';
        }
        Database::getConnection()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $id]);
        flash('success', 'Order status updated to ' . ucfirst(str_replace('_', ' ', $status)) . '.');
        redirect('/admin/orders/' . $id);
    }

    public function coupons(): void
    {
        $coupons = Database::getConnection()->query('SELECT * FROM coupons ORDER BY id DESC')->fetchAll();
        View::render('admin/coupons', [
            'metaTitle' => 'Coupons — Admin',
            'activeNav' => 'coupons',
            'coupons' => $coupons,
        ], 'layouts/admin');
    }

    public function saveCoupon(): void
    {
        CSRF::requireValid();
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $type = ($_POST['type'] ?? 'flat') === 'percent' ? 'percent' : 'flat';
        $val = (float)($_POST['value'] ?? 0);
        if ($code === '' || $val <= 0) {
            flash('error', 'Valid code and discount value are required.');
            redirect('/admin/coupons');
        }
        $stmt = Database::getConnection()->prepare('INSERT INTO coupons (code, type, value, min_order_amount, max_discount, expires_at, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)');
        $stmt->execute([
            $code, $type, $val, (float)($_POST['min_order_amount'] ?? 0),
            !empty($_POST['max_discount']) ? (float)$_POST['max_discount'] : null,
            !empty($_POST['expires_at']) ? $_POST['expires_at'] : null,
        ]);
        flash('success', 'Coupon created.');
        redirect('/admin/coupons');
    }

    public function deleteCoupon(): void
    {
        CSRF::requireValid();
        Database::getConnection()->prepare('DELETE FROM coupons WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Coupon deleted.');
        redirect('/admin/coupons');
    }

    public function pincodes(): void
    {
        $pincodes = Database::getConnection()->query('SELECT * FROM pincodes ORDER BY id DESC')->fetchAll();
        View::render('admin/pincodes', [
            'metaTitle' => 'Pincodes — Admin',
            'activeNav' => 'pincodes',
            'pincodes' => $pincodes,
        ], 'layouts/admin');
    }

    public function savePincode(): void
    {
        CSRF::requireValid();
        $pin = preg_replace('/[^0-9]/', '', $_POST['pincode'] ?? '') ?? '';
        if (strlen($pin) !== 6) {
            flash('error', 'Enter a valid 6-digit pincode.');
            redirect('/admin/pincodes');
        }
        $stmt = Database::getConnection()->prepare('INSERT INTO pincodes (pincode, city, state, eta_label, delivery_fee, free_above, is_serviceable) VALUES (?, ?, ?, ?, ?, ?, 1)');
        $stmt->execute([
            $pin, trim($_POST['city'] ?? 'Patna'), trim($_POST['state'] ?? 'Bihar'),
            trim($_POST['eta_label'] ?? 'Delivery in 2 hours'),
            (float)($_POST['delivery_fee'] ?? 49), (float)($_POST['free_above'] ?? 999),
        ]);
        flash('success', 'Pincode added.');
        redirect('/admin/pincodes');
    }

    public function deletePincode(): void
    {
        CSRF::requireValid();
        Database::getConnection()->prepare('DELETE FROM pincodes WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        flash('success', 'Pincode deleted.');
        redirect('/admin/pincodes');
    }

    public function users(): void
    {
        $users = Database::getConnection()->query('SELECT id, full_name, email, mobile, role, is_blocked, created_at FROM users ORDER BY id DESC')->fetchAll();
        View::render('admin/users', [
            'metaTitle' => 'Users — Admin',
            'activeNav' => 'users',
            'users' => $users,
        ], 'layouts/admin');
    }

    public function toggleBlockUser(): void
    {
        CSRF::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === Auth::id()) {
            flash('error', 'You cannot block your own admin account.');
            redirect('/admin/users');
        }
        Database::getConnection()->prepare('UPDATE users SET is_blocked = IF(is_blocked = 1, 0, 1) WHERE id = ?')->execute([$id]);
        flash('success', 'User status updated.');
        redirect('/admin/users');
    }

    public function settings(): void
    {
        $rows = Database::getConnection()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }
        View::render('admin/settings', [
            'metaTitle' => 'Site Settings — Admin',
            'activeNav' => 'settings',
            'settings' => $settings,
        ], 'layouts/admin');
    }

    public function saveSettings(): void
    {
        CSRF::requireValid();
        $pdo = Database::getConnection();
        $keys = ['brand_name', 'tagline', 'support_phone', 'support_email', 'whatsapp_number', 'business_address', 'gstin', 'meta_title', 'meta_description'];
        $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $stmt->execute([$k, trim((string)$_POST[$k])]);
            }
        }
        flash('success', 'Settings saved.');
        redirect('/admin/settings');
    }
}
