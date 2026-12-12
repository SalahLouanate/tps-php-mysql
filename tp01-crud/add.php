<?php
require 'db.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');

    if ($nom === '' || $filiere === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez remplir correctement tous les champs.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO etudiants (nom, email, filiere) VALUES (?, ?, ?)');
        $stmt->execute([$nom, $email, $filiere]);
        header('Location: index.php?msg=Étudiant+ajouté+avec+succès');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Ajouter</title>
<style>body{font-family:Arial;max-width:500px;margin:30px auto}input{width:100%;padding:8px;margin:5px 0 12px;box-sizing:border-box}.err{color:#c00}</style></head>
<body>
<h1>Ajouter un étudiant</h1>
<?php if ($erreur): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
<form method="post">
  <label>Nom</label><input name="nom" value="<?= h($_POST['nom'] ?? '') ?>" required>
  <label>Email</label><input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" required>
  <label>Filière</label><input name="filiere" value="<?= h($_POST['filiere'] ?? '') ?>" required>
  <button>Enregistrer</button> <a href="index.php">Annuler</a>
</form>
</body></html>
