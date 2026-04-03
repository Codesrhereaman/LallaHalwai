<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
    $db   = getDB();
    $stmt = $db->query("
        SELECT id, name, cat, emoji,
               price, old_price AS oldPrice,
               rating, reviews, weight, badge,
               description AS `desc`
        FROM products
        WHERE is_active = 1
        ORDER BY id ASC
    ");
    $rows = $stmt->fetchAll();

    // Image mapping
    $imageMap = [
        'Kaju Katli' => 'images/Kaju-Katli-Sweets.webp',
        'Besan Laddu' => 'images/attaLaddu.jpeg',
        'Milk Burfi' => 'images/rosepetalbarfi.webp',
        'Kaju Pista Roll' => 'images/kajuKhoyaRoll.jpeg',
        'Boondi Laddu' => 'images/Boondi-Laddu-H2.webp',
        'Chocolate Burfi' => 'images/rosepetalbarfi.webp',
        'Namkeen Mix' => 'images/NamkeenMix.jpg',
        'Atta Laddu' => 'images/attaLaddu.jpeg',
        'Soan Papdi' => 'images/soanPapdi.jpeg',
        'Mathri' => 'images/mathri-recipe-2.webp',
        'Nankhatai Cookies' => 'images/Nankathai.jpeg',
        'Coconut Laddu' => 'images/coconut-ladoo.webp',
    ];

    foreach ($rows as &$r) {
        $r['id']       = (int)$r['id'];
        $r['price']    = (float)$r['price'];
        $r['oldPrice'] = $r['oldPrice'] !== null ? (float)$r['oldPrice'] : null;
        $r['rating']   = (int)$r['rating'];
        $r['reviews']  = (int)$r['reviews'];
        // Add image path
        $r['image']    = isset($imageMap[$r['name']]) ? $imageMap[$r['name']] : null;
    }

    echo json_encode($rows);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}