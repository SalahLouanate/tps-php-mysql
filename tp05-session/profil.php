<?php
session_start();
require 'db.php';

// Protection : redirection des visiteurs non connectés
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT username, nom, email, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Mon profil</title>
<style>body{font-family:Arial;max-width:500px;margin:40px auto}.card{border:1px solid #ccc;padding:20px;border-radius:6px}</style></head>
<body>
<h1>Bienvenue, <?= h($_SESSION['nom']) ?> 👋</h1>
<div class="card">
  <p><b>Identifiant :</b> <?= h($user['username']) ?></p>
  <p><b>Nom :</b> <?= h($user['nom']) ?></p>
  <p><b>Email :</b> <?= h($user['email']) ?></p>
  <p><b>Membre depuis :</b> <?= h($user['created_at']) ?></p>
</div>
<p><a href="logout.php">Se déconnecter</a></p>
</body></html>
