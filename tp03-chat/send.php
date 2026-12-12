<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['pseudo'])) {
    http_response_code(403);
    exit;
}
$message = trim($_POST['message'] ?? '');
if ($message !== '' && mb_strlen($message) <= 500) {
    $stmt = $pdo->prepare('INSERT INTO messages (pseudo, message) VALUES (?, ?)');
    $stmt->execute([$_SESSION['pseudo'], $message]);   // l'horodatage est automatique (created_at)
}
