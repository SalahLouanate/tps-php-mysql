<?php
require 'db.php';
$erreur = $succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nom      = trim($_POST['nom'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $mdp      = $_POST['password'] ?? '';

    if (!preg_match('/^\w{3,50}$/', $username) || $nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($mdp) < 6) {
        $erreur = 'Champs invalides (identifiant 3-50 caractères, mot de passe 6 minimum).';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $erreur = 'Cet identifiant existe déjà.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (username, nom, email, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$username, $nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
            $succes = 'Compte créé ! Vous pouvez vous connecter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Inscription</title>
<style>body{font-family:Arial;max-width:400px;margin:40px auto}input{width:100%;padding:8px;margin:5px 0 12px;box-sizing:border-box}.err{color:#c00}.ok{color:#080}</style></head>
<body>
<h1>Créer un compte</h1>
<?php if ($erreur): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
<?php if ($succes): ?><p class="ok"><?= h($succes) ?></p><?php endif; ?>
<form method="post">
  <label>Identifiant</label><input name="username" required>
  <label>Nom complet</label><input name="nom" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Mot de passe</label><input type="password" name="password" required>
  <button>Créer</button> <a href="login.php">Se connecter</a>
</form>
</body></html>
