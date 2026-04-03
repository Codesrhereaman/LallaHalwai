<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_POST['action'] ?? '';

switch ($action) {

    case 'get':
        if (isLoggedIn()) {
            $uid  = currentUser()['id'];
            $stmt = getDB()->prepare("
                SELECT p.id, p.name, p.cat, p.emoji, p.price, p.weight, ci.qty
                FROM cart_items ci
                JOIN products p ON p.id = ci.product_id AND p.is_active = 1
                WHERE ci.user_id = ?
            ");
            $stmt->execute([$uid]);
            $dbCart = $stmt->fetchAll();
            foreach ($dbCart as $item) {
                $found = false;
                foreach ($_SESSION['cart'] as &$s) {
                    if ($s['id'] == $item['id']) { $s['qty'] = $item['qty']; $found = true; break; }
                }
                if (!$found) $_SESSION['cart'][] = $item;
            }
        }
        // ADD THIS before: echo json_encode(array_values($_SESSION['cart']));
$_SESSION['cart'] = array_map(function($item) {
    $item['id']    = (int)$item['id'];
    $item['qty']   = (int)$item['qty'];
    $item['price'] = (float)$item['price'];
    return $item;
}, $_SESSION['cart']);
        echo json_encode(array_values($_SESSION['cart']));
        break;

    case 'add':
    $product = json_decode($_POST['product'] ?? '{}', true);
    if (!$product || !isset($product['id'])) {
        echo json_encode(array_values($_SESSION['cart'])); break;
    }
    $pid = (int)$product['id'];

    // Validate product exists in DB
    $stmt = getDB()->prepare("SELECT id,name,cat,emoji,price,weight FROM products WHERE id=? AND is_active=1");
    $stmt->execute([$pid]);
    $dbProd = $stmt->fetch();
    if (!$dbProd) { echo json_encode(array_values($_SESSION['cart'])); break; }

    $exists = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $pid) { $item['qty']++; $exists = true; break; }
    }
    if (!$exists) {
        $dbProd['id']    = (int)$dbProd['id'];       // ← ADDED
        $dbProd['price'] = (float)$dbProd['price'];  // ← ADDED
        $dbProd['qty']   = 1;                         // was: $dbProd['qty'] = 1;
        $_SESSION['cart'][] = $dbProd;
    }

    if (isLoggedIn()) {
        $uid = currentUser()['id'];
        getDB()->prepare("
            INSERT INTO cart_items (user_id,product_id,qty) VALUES (?,?,1)
            ON DUPLICATE KEY UPDATE qty = qty + 1
        ")->execute([$uid, $pid]);
    }
    echo json_encode(array_values($_SESSION['cart']));
    break;

case 'update':
    $pid = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['qty']        ?? 0);

    foreach ($_SESSION['cart'] as $key => &$item) {
        if ($item['id'] == $pid) {
            if ($qty <= 0) array_splice($_SESSION['cart'], $key, 1);
            else           $item['qty'] = (int)$qty;  // ← CHANGED: added (int) cast
            break;
        }
    }
        if (isLoggedIn()) {
            $uid = currentUser()['id'];
            $db  = getDB();
            if ($qty <= 0) {
                $db->prepare("DELETE FROM cart_items WHERE user_id=? AND product_id=?")
                   ->execute([$uid, $pid]);
            } else {
                $db->prepare("INSERT INTO cart_items (user_id,product_id,qty) VALUES (?,?,?)
                               ON DUPLICATE KEY UPDATE qty=?")
                   ->execute([$uid, $pid, $qty, $qty]);
            }
        }
        echo json_encode(array_values($_SESSION['cart']));
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        if (isLoggedIn()) {
            getDB()->prepare("DELETE FROM cart_items WHERE user_id=?")
                   ->execute([currentUser()['id']]);
        }
        echo json_encode([]);
        break;

    default:
        echo json_encode(array_values($_SESSION['cart']));
}