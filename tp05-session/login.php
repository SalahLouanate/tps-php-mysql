<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id'])) { header('Location: profil.php'); exit; }

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $mdp      = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($mdp, $user['password'])) {
        session_regenerate_id(true);          // protège contre la fixation de session
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nom']      = $user['nom'];
        header('Location: profil.php');
        exit;
    }
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Connexion</title>
<style>body{font-family:Arial;max-width:400px;margin:40px auto}input{width:100%;padding:8px;margin:5px 0 12px;box-sizing:border-box}.err{color:#c00}</style></head>
<body>
<h1>Connexion</h1>
<?php if (isset($_GET['deconnecte'])): ?><p>Vous avez été déconnecté.</p><?php endif; ?>
<?php if ($erreur): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
<form method="post">
  <label>Identifiant</label><input name="username" value="<?= h($_POST['username'] ?? '') ?>" required>
  <label>Mot de passe</label><input type="password" name="password" required>
  <button>Se connecter</button> <a href="register.php">Créer un compte</a>
</form>
</body></html>
