<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

$email = strtolower(trim($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    jsonResponse(['success' => false, 'error' => 'Invalid email address']);

$db = getDB();
try {
    $db->prepare("INSERT INTO newsletter (email) VALUES (?)")->execute([$email]);
    jsonResponse(['success' => true, 'message' => '🎉 Subscribed! Check inbox for your 10% coupon!']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        jsonResponse(['success' => false, 'error' => 'You are already subscribed!']);
    }
    jsonResponse(['success' => false, 'error' => 'Something went wrong']);
}