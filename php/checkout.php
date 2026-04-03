<?php
session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ─── CREATE RAZORPAY ORDER ──────────────────────────────────
    case 'create_razorpay_order':
        $amount = (int)($_POST['amount'] ?? 0); // in paise
        if ($amount < 100)
            jsonResponse(['success' => false, 'error' => 'Invalid amount']);

        $data = ['receipt' => 'LH_'.time(), 'amount' => $amount, 'currency' => 'INR'];
        $ch   = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200)
            jsonResponse(['success' => false, 'error' => 'Payment gateway error']);

        $order = json_decode($response, true);
        jsonResponse(['success' => true, 'razorpay_order_id' => $order['id'],
                      'amount' => $amount, 'key' => RAZORPAY_KEY_ID]);
        break;

    // ─── PLACE ORDER ───────────────────────────────────────────
    case 'place_order':
        $raw  = file_get_contents('php://input');
        $body = json_decode($raw, true);
        if (!$body) {
            // Fallback: try POST
            $body = $_POST;
        }

        $name    = sanitize($body['name']    ?? '');
        $phone   = sanitize($body['phone']   ?? '');
        $email   = sanitize($body['email']   ?? '');
        $address = sanitize($body['address'] ?? '');
        $city    = sanitize($body['city']    ?? '');
        $pincode = sanitize($body['pincode'] ?? '');
        $items   = is_string($body['items'] ?? null)
                     ? json_decode($body['items'], true)
                     : ($body['items'] ?? []);
        $method  = in_array($body['payment_method'] ?? 'cod', ['razorpay','cod'])
                     ? $body['payment_method'] : 'cod';
        $coupon       = strtoupper(sanitize($body['coupon'] ?? ''));
        $rzpOrderId   = sanitize($body['razorpay_order_id']   ?? '');
        $rzpPaymentId = sanitize($body['razorpay_payment_id'] ?? '');
        $rzpSignature = $body['razorpay_signature'] ?? '';

        if (!$name || !$phone || !$address || empty($items))
            jsonResponse(['success' => false, 'error' => 'Name, phone, address and items are required']);

        if (!preg_match('/^[6-9]\d{9}$/', preg_replace('/\D/', '', $phone)))
            jsonResponse(['success' => false, 'error' => 'Invalid phone number']);

        // ── Verify Razorpay signature ──────────────────────────
        if ($method === 'razorpay') {
            if (!$rzpOrderId || !$rzpPaymentId || !$rzpSignature)
                jsonResponse(['success' => false, 'error' => 'Payment verification data missing']);
            $expected = hash_hmac('sha256', $rzpOrderId.'|'.$rzpPaymentId, RAZORPAY_KEY_SECRET);
            if (!hash_equals($expected, $rzpSignature))
                jsonResponse(['success' => false, 'error' => 'Payment signature invalid']);
        }

        // ── Recalculate totals server-side from DB ─────────────
        $db = getDB();
        $ids = array_map('intval', array_column($items, 'id'));
        if (empty($ids)) jsonResponse(['success' => false, 'error' => 'No valid items']);

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $db->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active=1");
        $stmt->execute($ids);
        $productMap = [];
        foreach ($stmt->fetchAll() as $p) $productMap[$p['id']] = $p;

        $subtotal   = 0;
        $validItems = [];
        foreach ($items as $item) {
            $pid = (int)($item['id'] ?? 0);
            $qty = max(1, (int)($item['qty'] ?? 1));
            if (!isset($productMap[$pid])) continue;
            $p = $productMap[$pid];
            // Check stock
            if ($p['stock'] < $qty)
                jsonResponse(['success' => false, 'error' => $p['name'].' has only '.$p['stock'].' units in stock']);
            $subtotal += $p['price'] * $qty;
            $validItems[] = [
                'id'    => $pid,
                'name'  => $p['name'],
                'price' => (float)$p['price'],
                'qty'   => $qty,
                'emoji' => $p['emoji'],
            ];
        }
        if (empty($validItems)) jsonResponse(['success' => false, 'error' => 'No valid items in cart']);

        // ── Apply coupon ───────────────────────────────────────
        $discount   = 0;
        $couponUsed = null;
        if ($coupon) {
            $stmt = $db->prepare("
                SELECT * FROM coupons
                WHERE code=? AND is_active=1
                  AND (valid_from IS NULL OR valid_from <= CURDATE())
                  AND (valid_till IS NULL OR valid_till >= CURDATE())
                  AND (uses_limit IS NULL OR uses_count < uses_limit)
            ");
            $stmt->execute([$coupon]);
            $c = $stmt->fetch();
            if ($c && $subtotal >= $c['min_order']) {
                if ($c['type'] === 'percent') {
                    $discount = round($subtotal * $c['value'] / 100, 2);
                    if ($c['max_discount']) $discount = min($discount, $c['max_discount']);
                } else {
                    $discount = (float)$c['value'];
                }
                $couponUsed = $coupon;
            }
        }

        $delivery = ($subtotal - $discount) >= FREE_DELIVERY_ABOVE ? 0 : 40;
        $total    = max(0, $subtotal - $discount + $delivery);

        // ── Begin transaction ──────────────────────────────────
        $db->beginTransaction();
        try {
            $orderNumber = 'LH'.strtoupper(substr(uniqid(), -6)).rand(10, 99);
            $userId      = currentUser()['id'] ?? null;
            $payStatus   = ($method === 'razorpay') ? 'paid' : 'pending';

            $stmt = $db->prepare("
                INSERT INTO orders
                  (order_number,user_id,customer_name,customer_phone,customer_email,
                   address,city,pincode,items,subtotal,discount,delivery,total,
                   coupon_code,payment_method,payment_status,
                   razorpay_order_id,razorpay_payment_id,status)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'placed')
            ");
            $stmt->execute([
                $orderNumber, $userId, $name, $phone, $email,
                $address, $city, $pincode, json_encode($validItems),
                $subtotal, $discount, $delivery, $total,
                $couponUsed, $method, $payStatus,
                $rzpOrderId ?: null, $rzpPaymentId ?: null,
            ]);
            $orderId = $db->lastInsertId();

            // Insert order_items rows
            $iStmt = $db->prepare("
                INSERT INTO order_items (order_id,product_id,name,emoji,price,qty,subtotal)
                VALUES (?,?,?,?,?,?,?)
            ");
            foreach ($validItems as $vi) {
                $iStmt->execute([$orderId, $vi['id'], $vi['name'], $vi['emoji'],
                                  $vi['price'], $vi['qty'],
                                  round($vi['price'] * $vi['qty'], 2)]);
            }

            // Decrement stock
            foreach ($validItems as $vi) {
                $db->prepare("UPDATE products SET stock = stock - ? WHERE id=? AND stock >= ?")
                   ->execute([$vi['qty'], $vi['id'], $vi['qty']]);
            }

            // Increment coupon usage
            if ($couponUsed) {
                $db->prepare("UPDATE coupons SET uses_count=uses_count+1 WHERE code=?")
                   ->execute([$couponUsed]);
            }

            // Clear DB cart for logged-in users
            if ($userId) {
                $db->prepare("DELETE FROM cart_items WHERE user_id=?")->execute([$userId]);
            }

            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            jsonResponse(['success' => false, 'error' => 'Order could not be placed. Please try again.']);
        }

        $_SESSION['cart'] = [];
        jsonResponse([
            'success'      => true,
            'order_id'     => $orderId,
            'order_number' => $orderNumber,
            'total'        => $total,
        ]);
        break;

    // ─── GET USER ORDERS ───────────────────────────────────────
    case 'my_orders':
    case 'getUserOrders':
        requireLogin();
        $uid  = currentUser()['id'];
        $stmt = getDB()->prepare("
            SELECT id,order_number,items,total,status,payment_method,payment_status,created_at,customer_name,address
            FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 20
        ");
        $stmt->execute([$uid]);
        $orders = $stmt->fetchAll();
        
        // Add computed fields
        $orders = array_map(function($order) {
            $items = json_decode($order['items'], true) ?: [];
            return [
                'id' => $order['id'],
                'order_number' => $order['order_number'],
                'items' => $items,
                'item_count' => count($items),
                'total' => $order['total'],
                'status' => $order['status'],
                'payment_method' => $order['payment_method'],
                'payment_status' => $order['payment_status'],
                'created_at' => $order['created_at'],
                'customer_name' => $order['customer_name'],
                'address_short' => substr($order['address'], 0, 30) . '...'
            ];
        }, $orders);
        
        jsonResponse(['success' => true, 'orders' => $orders]);
        break;

    // ─── TRACK ORDER ───────────────────────────────────────────
    case 'track':
        $num = sanitize($_GET['order_number'] ?? '');
        $ph  = sanitize($_GET['phone']        ?? '');
        if (!$num || !$ph)
            jsonResponse(['success' => false, 'error' => 'Order number and phone required']);

        $stmt = getDB()->prepare("
            SELECT order_number,status,payment_status,total,created_at
            FROM orders WHERE order_number=? AND customer_phone=?
        ");
        $stmt->execute([$num, $ph]);
        $order = $stmt->fetch();
        if (!$order) jsonResponse(['success' => false, 'error' => 'Order not found']);
        jsonResponse(['success' => true, 'order' => $order]);
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Invalid action'], 400);
}