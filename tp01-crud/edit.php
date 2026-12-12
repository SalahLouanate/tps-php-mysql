<?php
require 'db.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ?');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();
if (!$etudiant) { header('Location: index.php?msg=Enregistrement+introuvable'); exit; }

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');

    if ($nom === '' || $filiere === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez remplir correctement tous les champs.';
        $etudiant = ['id' => $id, 'nom' => $nom, 'email' => $email, 'filiere' => $filiere];
    } else {
        $stmt = $pdo->prepare('UPDATE etudiants SET nom = ?, email = ?, filiere = ? WHERE id = ?');
        $stmt->execute([$nom, $email, $filiere, $id]);
        header('Location: index.php?msg=Étudiant+modifié+avec+succès');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Modifier</title>
<style>body{font-family:Arial;max-width:500px;margin:30px auto}input{width:100%;padding:8px;margin:5px 0 12px;box-sizing:border-box}.err{color:#c00}</style></head>
<body>
<h1>Modifier l'étudiant #<?= $etudiant['id'] ?></h1>
<?php if ($erreur): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
<form method="post">
  <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">
  <label>Nom</label><input name="nom" value="<?= h($etudiant['nom']) ?>" required>
  <label>Email</label><input type="email" name="email" value="<?= h($etudiant['email']) ?>" required>
  <label>Filière</label><input name="filiere" value="<?= h($etudiant['filiere']) ?>" required>
  <button>Mettre à jour</button> <a href="index.php">Annuler</a>
</form>
</body></html>
