<?php
/**
 * Clean Helpers for Majdoors.com
 */

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(float|int|string $amount): string
{
    return '₹' . number_format((float)$amount, 0);
}

function money_exact(float|int|string $amount): string
{
    return '₹' . number_format((float)$amount, 2);
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function get_setting(string $key, string $default = ''): string
{
    static $settings = null;
    if ($settings === null) {
        try {
            $pdo = Database::getConnection();
            $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['setting_key']] = (string)$row['setting_value'];
            }
        } catch (Throwable) {
            $settings = [];
        }
    }
    return $settings[$key] ?? $default;
}

function get_nav_categories(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        $pdo = Database::getConnection();
        $cats = $pdo->query('SELECT * FROM categories WHERE is_active = 1 ORDER BY type ASC, sort_order ASC, id ASC')->fetchAll();
        $subs = $pdo->query('SELECT * FROM subcategories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
        $subMap = [];
        foreach ($subs as $s) {
            $subMap[$s['category_id']][] = $s;
        }
        $products = [];
        $services = [];
        foreach ($cats as $c) {
            $c['subcategories'] = $subMap[$c['id']] ?? [];
            if ($c['type'] === 'service') {
                $services[] = $c;
            } else {
                $products[] = $c;
            }
        }
        $cache = ['products' => $products, 'services' => $services, 'all' => $cats];
    } catch (Throwable) {
        $cache = ['products' => [], 'services' => [], 'all' => []];
    }
    return $cache;
}

function get_session_cart_token(): string
{
    if (empty($_SESSION['cart_token'])) {
        $_SESSION['cart_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cart_token'];
}

function get_cart_summary(): array
{
    try {
        $pdo = Database::getConnection();
        $userId = Auth::id();
        $token = get_session_cart_token();

        if ($userId) {
            $stmt = $pdo->prepare(
                'SELECT ci.*, 
                        p.title AS p_title, p.selling_price AS p_price, p.mrp AS p_mrp, p.unit AS p_unit, p.image_url AS p_image, p.gst_percent AS p_gst, p.slug AS p_slug,
                        s.title AS s_title, s.base_price AS s_price, s.pricing_unit AS s_unit, s.image_url AS s_image, s.slug AS s_slug
                 FROM cart_items ci
                 LEFT JOIN products p ON ci.product_id = p.id
                 LEFT JOIN services s ON ci.service_id = s.id
                 WHERE ci.user_id = ?
                 ORDER BY ci.id DESC'
            );
            $stmt->execute([$userId]);
        } else {
            $stmt = $pdo->prepare(
                'SELECT ci.*, 
                        p.title AS p_title, p.selling_price AS p_price, p.mrp AS p_mrp, p.unit AS p_unit, p.image_url AS p_image, p.gst_percent AS p_gst, p.slug AS p_slug,
                        s.title AS s_title, s.base_price AS s_price, s.pricing_unit AS s_unit, s.image_url AS s_image, s.slug AS s_slug
                 FROM cart_items ci
                 LEFT JOIN products p ON ci.product_id = p.id
                 LEFT JOIN services s ON ci.service_id = s.id
                 WHERE ci.session_token = ? AND ci.user_id IS NULL
                 ORDER BY ci.id DESC'
            );
            $stmt->execute([$token]);
        }

        $rows = $stmt->fetchAll();
        $items = [];
        $subtotal = 0.0;
        $mrpTotal = 0.0;
        $count = 0;

        foreach ($rows as $row) {
            $isService = $row['item_type'] === 'service';
            $title = $isService ? $row['s_title'] : $row['p_title'];
            if (!$title) {
                continue;
            }
            $price = (float)($isService ? $row['s_price'] : $row['p_price']);
            $mrp = (float)($isService ? $row['s_price'] : ($row['p_mrp'] ?: $price));
            $qty = (int)$row['quantity'];
            $lineTotal = $price * $qty;
            $subtotal += $lineTotal;
            $mrpTotal += $mrp * $qty;
            $count += $qty;

            $items[] = [
                'id' => (int)$row['id'],
                'item_type' => $row['item_type'],
                'product_id' => $row['product_id'] ? (int)$row['product_id'] : null,
                'service_id' => $row['service_id'] ? (int)$row['service_id'] : null,
                'title' => $title,
                'slug' => $isService ? $row['s_slug'] : $row['p_slug'],
                'unit' => $isService ? $row['s_unit'] : $row['p_unit'],
                'price' => $price,
                'mrp' => $mrp,
                'gst_percent' => $isService ? 18.0 : (float)$row['p_gst'],
                'quantity' => $qty,
                'line_total' => $lineTotal,
                'image_url' => ($isService ? $row['s_image'] : $row['p_image']) ?: '',
            ];
        }

        $pincode = $_SESSION['pincode'] ?? '';
        $pFee = 49.0;
        $freeAbove = 999.0;
        $eta = $pincode !== '' ? 'Delivery in 2 hours' : 'Set location';
        $serviceable = $pincode === '' ? true : false;

        if ($pincode !== '') {
            $pStmt = $pdo->prepare('SELECT * FROM pincodes WHERE pincode = ? AND is_serviceable = 1 LIMIT 1');
            $pStmt->execute([$pincode]);
            if ($pinRow = $pStmt->fetch()) {
                $pFee = (float)$pinRow['delivery_fee'];
                $freeAbove = (float)$pinRow['free_above'];
                $eta = $pinRow['eta_label'];
                $serviceable = true;
            }
        }

        $deliveryFee = ($subtotal <= 0 || $subtotal >= $freeAbove) ? 0.0 : $pFee;
        $discount = 0.0;
        $couponCode = $_SESSION['coupon_code'] ?? null;

        if ($couponCode && $subtotal > 0) {
            $cStmt = $pdo->prepare('SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) LIMIT 1');
            $cStmt->execute([$couponCode]);
            if ($c = $cStmt->fetch()) {
                if ($subtotal >= (float)$c['min_order_amount']) {
                    if ($c['type'] === 'percent') {
                        $discount = round($subtotal * ((float)$c['value'] / 100), 2);
                        if (!empty($c['max_discount'])) {
                            $discount = min($discount, (float)$c['max_discount']);
                        }
                    } else {
                        $discount = (float)$c['value'];
                    }
                    $discount = min($discount, $subtotal);
                } else {
                    unset($_SESSION['coupon_code']);
                    $couponCode = null;
                }
            }
        }

        $total = max(0, $subtotal - $discount + $deliveryFee);

        return [
            'items' => $items,
            'count' => $count,
            'subtotal' => $subtotal,
            'mrp_total' => $mrpTotal,
            'savings' => max(0, $mrpTotal - $subtotal) + $discount,
            'delivery_fee' => $deliveryFee,
            'free_above' => $freeAbove,
            'eta' => $eta,
            'pincode' => $pincode,
            'serviceable' => $serviceable,
            'coupon_code' => $couponCode,
            'discount' => $discount,
            'total' => $total,
        ];
    } catch (Throwable) {
        return [
            'items' => [], 'count' => 0, 'subtotal' => 0, 'mrp_total' => 0,
            'savings' => 0, 'delivery_fee' => 0, 'free_above' => 999,
            'eta' => 'Delivery in 2 hours', 'pincode' => $_SESSION['pincode'] ?? '800001',
            'coupon_code' => null, 'discount' => 0, 'total' => 0,
        ];
    }
}
