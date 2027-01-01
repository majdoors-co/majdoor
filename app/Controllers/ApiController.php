<?php
declare(strict_types=1);

class ApiController
{
    public function search(): void
    {
        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            Response::json(['ok' => true, 'products' => [], 'services' => []]);
        }
        $pdo = Database::getConnection();
        $like = '%' . $q . '%';

        $pStmt = $pdo->prepare('SELECT id, title, slug, brand, unit, selling_price, mrp, image_url FROM products WHERE is_active = 1 AND (title LIKE ? OR brand LIKE ? OR sku LIKE ?) LIMIT 6');
        $pStmt->execute([$like, $like, $like]);
        $products = $pStmt->fetchAll();

        $sStmt = $pdo->prepare('SELECT id, title, slug, base_price, pricing_unit FROM services WHERE is_active = 1 AND title LIKE ? LIMIT 4');
        $sStmt->execute([$like]);
        $services = $sStmt->fetchAll();

        Response::json(['ok' => true, 'products' => $products, 'services' => $services]);
    }

    public function getCart(): void
    {
        Response::json(['ok' => true, 'cart' => get_cart_summary()]);
    }

    public function addToCart(): void
    {
        CSRF::requireValid();
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $type = ($input['item_type'] ?? 'product') === 'service' ? 'service' : 'product';
        $itemId = (int)($input['item_id'] ?? 0);
        $qty = max(1, (int)($input['quantity'] ?? 1));

        if ($itemId <= 0) {
            Response::json(['ok' => false, 'message' => 'Invalid item.'], 400);
        }

        $pdo = Database::getConnection();
        $userId = Auth::id();
        $token = $userId ? null : get_session_cart_token();

        $col = $type === 'service' ? 'service_id' : 'product_id';
        if ($userId) {
            $chk = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND item_type = ? AND {$col} = ? LIMIT 1");
            $chk->execute([$userId, $type, $itemId]);
        } else {
            $chk = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE session_token = ? AND user_id IS NULL AND item_type = ? AND {$col} = ? LIMIT 1");
            $chk->execute([$token, $type, $itemId]);
        }

        if ($existing = $chk->fetch()) {
            $upd = $pdo->prepare('UPDATE cart_items SET quantity = quantity + ? WHERE id = ?');
            $upd->execute([$qty, (int)$existing['id']]);
        } else {
            $ins = $pdo->prepare("INSERT INTO cart_items (user_id, session_token, item_type, {$col}, quantity) VALUES (?, ?, ?, ?, ?)");
            $ins->execute([$userId, $token, $type, $itemId, $qty]);
        }

        Response::json(['ok' => true, 'cart' => get_cart_summary()]);
    }

    public function updateCart(): void
    {
        CSRF::requireValid();
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $type = ($input['item_type'] ?? 'product') === 'service' ? 'service' : 'product';
        $itemId = (int)($input['item_id'] ?? 0);
        $qty = (int)($input['quantity'] ?? 0);

        $pdo = Database::getConnection();
        $userId = Auth::id();
        $token = get_session_cart_token();
        $col = $type === 'service' ? 'service_id' : 'product_id';

        if ($qty <= 0) {
            if ($userId) {
                $pdo->prepare("DELETE FROM cart_items WHERE user_id = ? AND item_type = ? AND {$col} = ?")->execute([$userId, $type, $itemId]);
            } else {
                $pdo->prepare("DELETE FROM cart_items WHERE session_token = ? AND user_id IS NULL AND item_type = ? AND {$col} = ?")->execute([$token, $type, $itemId]);
            }
        } else {
            if ($userId) {
                $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND item_type = ? AND {$col} = ?")->execute([$qty, $userId, $type, $itemId]);
            } else {
                $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE session_token = ? AND user_id IS NULL AND item_type = ? AND {$col} = ?")->execute([$qty, $token, $type, $itemId]);
            }
        }

        Response::json(['ok' => true, 'cart' => get_cart_summary()]);
    }

    public function applyCoupon(): void
    {
        CSRF::requireValid();
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $code = strtoupper(trim($input['code'] ?? ''));
        if ($code === '') {
            Response::json(['ok' => false, 'message' => 'Enter a coupon code.'], 400);
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) LIMIT 1');
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();

        if (!$coupon) {
            Response::json(['ok' => false, 'message' => 'Invalid or expired coupon code.'], 400);
        }

        $cart = get_cart_summary();
        if ($cart['subtotal'] < (float)$coupon['min_order_amount']) {
            Response::json(['ok' => false, 'message' => 'Minimum order amount is ₹' . number_format((float)$coupon['min_order_amount'], 0)], 400);
        }

        $_SESSION['coupon_code'] = $code;
        Response::json(['ok' => true, 'message' => 'Coupon applied!', 'cart' => get_cart_summary()]);
    }

    public function removeCoupon(): void
    {
        CSRF::requireValid();
        unset($_SESSION['coupon_code']);
        Response::json(['ok' => true, 'cart' => get_cart_summary()]);
    }

    public function setPincode(): void
    {
        CSRF::requireValid();
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $pincode = preg_replace('/[^0-9]/', '', $input['pincode'] ?? '') ?? '';
        if (strlen($pincode) !== 6) {
            Response::json(['ok' => false, 'message' => 'Enter a valid 6-digit pincode.'], 400);
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM pincodes WHERE pincode = ? AND is_serviceable = 1 LIMIT 1');
        $stmt->execute([$pincode]);
        $row = $stmt->fetch();
        $_SESSION['pincode'] = $pincode;
        if ($row) {
            Response::json(['ok' => true, 'serviceable' => true, 'pincode' => $pincode, 'city' => $row['city'], 'eta' => $row['eta_label'], 'cart' => get_cart_summary()]);
        }
        Response::json(['ok' => true, 'serviceable' => false, 'pincode' => $pincode, 'eta' => 'Standard delivery (1-2 days)', 'cart' => get_cart_summary()]);
    }
}
