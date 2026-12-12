<?php
function h(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$erreurs = [];
$valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'age' => ''];
$valide  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assainissement
    foreach ($valeurs as $k => $_) {
        $valeurs[$k] = trim($_POST[$k] ?? '');
    }
    $mdp  = $_POST['mot_de_passe'] ?? '';
    $mdp2 = $_POST['confirmation'] ?? '';

    // Nom / prénom : lettres, espaces, tirets, apostrophes
    foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom'] as $champ => $label) {
        if ($valeurs[$champ] === '') {
            $erreurs[$champ] = "$label est obligatoire.";
        } elseif (!preg_match("/^[\p{L}\s'\-]{2,50}$/u", $valeurs[$champ])) {
            $erreurs[$champ] = "$label n'est pas valide (2 à 50 lettres).";
        }
    }

    // E-mail
    if ($valeurs['email'] === '') {
        $erreurs['email'] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Format d'e-mail invalide.";
    }

    // Téléphone marocain / international (optionnel)
    if ($valeurs['telephone'] !== '' && !preg_match('/^(\+212|0)[5-7]\d{8}$/', $valeurs['telephone'])) {
        $erreurs['telephone'] = 'Format attendu : 0612345678 ou +212612345678.';
    }

    // Âge (optionnel) avec filter_var
    if ($valeurs['age'] !== '' && filter_var($valeurs['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 120]]) === false) {
        $erreurs['age'] = "L'âge doit être un entier entre 16 et 120.";
    }

    // Mot de passe robuste
    if ($mdp === '') {
        $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/', $mdp)) {
        $erreurs['mot_de_passe'] = '8 caractères minimum avec majuscule, minuscule, chiffre et symbole.';
    }
    if ($mdp2 !== $mdp) {
        $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
    }

    $valide = empty($erreurs);
}

// Petite fonction pour afficher l'erreur sous un champ
function erreur(array $erreurs, string $champ): string {
    return isset($erreurs[$champ]) ? '<span class="err">' . h($erreurs[$champ]) . '</span>' : '';
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP04 - Formulaire</title>
<style>
body{font-family:Arial;max-width:520px;margin:30px auto}
label{display:block;margin-top:12px;font-weight:bold}
input{width:100%;padding:8px;box-sizing:border-box;margin-top:4px}
.err{color:#c00;font-size:13px}
.recap{background:#e9f7ec;padding:15px;border-radius:6px}
</style></head>
<body>
<h1>Inscription</h1>

<?php if ($valide): ?>
  <div class="recap">
    <h2>Inscription validée ✔</h2>
    <ul>
      <li>Nom : <?= h($valeurs['nom']) ?></li>
      <li>Prénom : <?= h($valeurs['prenom']) ?></li>
      <li>E-mail : <?= h($valeurs['email']) ?></li>
      <li>Téléphone : <?= h($valeurs['telephone'] ?: 'non renseigné') ?></li>
      <li>Âge : <?= h($valeurs['age'] ?: 'non renseigné') ?></li>
      <li>Mot de passe : ******** (haché : <?= h(substr(password_hash($mdp, PASSWORD_DEFAULT), 0, 15)) ?>…)</li>
    </ul>
    <a href="index.php">Nouvelle inscription</a>
  </div>
<?php else: ?>
<form method="post" novalidate>
  <label>Nom *</label>
  <input name="nom" value="<?= h($valeurs['nom']) ?>"><?= erreur($erreurs, 'nom') ?>

  <label>Prénom *</label>
  <input name="prenom" value="<?= h($valeurs['prenom']) ?>"><?= erreur($erreurs, 'prenom') ?>

  <label>E-mail *</label>
  <input name="email" value="<?= h($valeurs['email']) ?>"><?= erreur($erreurs, 'email') ?>

  <label>Téléphone</label>
  <input name="telephone" value="<?= h($valeurs['telephone']) ?>"><?= erreur($erreurs, 'telephone') ?>

  <label>Âge</label>
  <input name="age" value="<?= h($valeurs['age']) ?>"><?= erreur($erreurs, 'age') ?>

  <label>Mot de passe *</label>
  <input type="password" name="mot_de_passe"><?= erreur($erreurs, 'mot_de_passe') ?>

  <label>Confirmation *</label>
  <input type="password" name="confirmation"><?= erreur($erreurs, 'confirmation') ?>

  <br><br><button>S'inscrire</button>
</form>
<?php endif; ?>
</body></html>
