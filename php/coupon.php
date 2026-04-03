<?php

session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$code     = strtoupper(sanitize($_POST['code'] ?? ''));
$subtotal = (float)($_POST['subtotal'] ?? 0);

if (!$code)
    jsonResponse(['success' => false, 'error' => 'Enter a coupon code']);

$db   = getDB();
$stmt = $db->prepare("
    SELECT * FROM coupons
    WHERE code = ?
      AND is_active = 1
      AND (valid_from IS NULL OR valid_from <= CURDATE())
      AND (valid_till IS NULL OR valid_till >= CURDATE())
      AND (uses_limit IS NULL OR uses_count < uses_limit)
");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if (!$coupon)
    jsonResponse(['success' => false, 'error' => 'Invalid or expired coupon']);

if ($subtotal < $coupon['min_order'])
    jsonResponse(['success' => false, 'error' => 'Minimum order ₹'.$coupon['min_order'].' required for this coupon']);

if ($coupon['type'] === 'percent') {
    $discount = round($subtotal * $coupon['value'] / 100, 2);
    if ($coupon['max_discount']) $discount = min($discount, (float)$coupon['max_discount']);
    $label = $coupon['value'].'% off';
} else {
    $discount = (float)$coupon['value'];
    $label    = '₹'.$coupon['value'].' off';
}

jsonResponse([
    'success'  => true,
    'discount' => $discount,
    'label'    => $label,
    'code'     => $code,
]);