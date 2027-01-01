<?php
declare(strict_types=1);

class CartController
{
    public function checkout(): void
    {
        $cart = get_cart_summary();
        if (empty($cart['items'])) {
            flash('error', 'Your cart is empty. Add materials or services to continue.');
            redirect('/');
        }

        if (!Auth::check()) {
            flash('error', 'Please sign in or create an account to place your order.');
            redirect('/login?next=/checkout');
        }

        $pdo = Database::getConnection();
        $aStmt = $pdo->prepare('SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC');
        $aStmt->execute([Auth::id()]);
        $addresses = $aStmt->fetchAll();

        View::render('checkout/index', [
            'metaTitle' => 'Checkout — Majdoors',
            'cart' => $cart,
            'addresses' => $addresses,
        ]);
    }

    public function placeOrder(): void
    {
        Auth::requireLogin();
        CSRF::requireValid();
        $cart = get_cart_summary();
        if (empty($cart['items'])) {
            flash('error', 'Your cart is empty.');
            redirect('/');
        }

        $name = trim($_POST['delivery_name'] ?? '');
        $mobile = trim($_POST['delivery_mobile'] ?? '');
        $address = trim($_POST['delivery_address'] ?? '');
        $city = trim($_POST['delivery_city'] ?? '');
        $state = trim($_POST['delivery_state'] ?? '');
        $pincode = trim($_POST['delivery_pincode'] ?? '');
        $payment = in_array($_POST['payment_method'] ?? '', ['cod', 'upi', 'online'], true) ? $_POST['payment_method'] : 'cod';

        if ($name === '' || $mobile === '' || $address === '' || $pincode === '') {
            flash('error', 'Please complete all required delivery address fields.');
            redirect('/checkout');
        }

        $hasProduct = false;
        $hasService = false;
        $gstAmount = 0.0;
        foreach ($cart['items'] as $item) {
            if ($item['item_type'] === 'service') {
                $hasService = true;
            } else {
                $hasProduct = true;
            }
            $gstAmount += round($item['line_total'] * ($item['gst_percent'] / (100 + $item['gst_percent'])), 2);
        }
        $orderType = ($hasProduct && $hasService) ? 'mixed' : ($hasService ? 'service' : 'product');
        $orderNumber = 'MJ' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders (order_number, user_id, order_type, status, payment_method, payment_status, subtotal, discount_amount, delivery_fee, gst_amount, total_amount, coupon_code, delivery_name, delivery_mobile, delivery_address, delivery_city, delivery_state, delivery_pincode, service_date, service_slot, notes)
                 VALUES (?, ?, ?, "pending", ?, "unpaid", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $orderNumber,
                Auth::id(),
                $orderType,
                $payment,
                $cart['subtotal'],
                $cart['discount'],
                $cart['delivery_fee'],
                $gstAmount,
                $cart['total'],
                $cart['coupon_code'],
                $name,
                $mobile,
                $address,
                $city ?: 'Patna',
                $state ?: 'Bihar',
                $pincode,
                !empty($_POST['service_date']) ? $_POST['service_date'] : null,
                trim($_POST['service_slot'] ?? '') ?: null,
                trim($_POST['notes'] ?? '') ?: null,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $oiStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, item_type, product_id, service_id, title, unit, unit_price, gst_percent, quantity, line_total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($cart['items'] as $item) {
                $oiStmt->execute([
                    $orderId,
                    $item['item_type'],
                    $item['product_id'],
                    $item['service_id'],
                    $item['title'],
                    $item['unit'],
                    $item['price'],
                    $item['gst_percent'],
                    $item['quantity'],
                    $item['line_total'],
                ]);
                if ($item['item_type'] === 'product' && $item['product_id']) {
                    $pdo->prepare('UPDATE products SET stock_qty = GREATEST(0, stock_qty - ?) WHERE id = ?')
                        ->execute([$item['quantity'], $item['product_id']]);
                }
            }

            if ($cart['coupon_code']) {
                $pdo->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE code = ?')->execute([$cart['coupon_code']]);
                unset($_SESSION['coupon_code']);
            }

            $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?')->execute([Auth::id()]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('Order placement failed: ' . $e->getMessage());
            flash('error', 'Could not place order. Please try again.');
            redirect('/checkout');
        }

        redirect('/order/success/' . $orderNumber);
    }

    public function orderSuccess(array $params): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$params['order_number'] ?? '', Auth::id()]);
        $order = $stmt->fetch();
        if (!$order) {
            redirect('/account/orders');
        }
        View::render('checkout/success', [
            'metaTitle' => 'Order Confirmed — Majdoors',
            'order' => $order,
        ]);
    }
}
