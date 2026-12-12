<?php
session_start();
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisi    = trim($_POST['captcha'] ?? '');
    $attendu  = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']);   // un code = un seul essai (le formulaire affichera un nouveau code)

    // Comparaison stricte, sensible à la casse
    if ($attendu === '' || !hash_equals($attendu, $saisi)) {
        $erreur = 'Code incorrect, un nouveau code a été généré.';
    } else {
        $nom = trim($_POST['nom'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $succes = 'Message envoyé avec succès. Merci ' . h($nom) . ' !';
        // Ici : traitement réel (enregistrement en BDD, envoi d'e-mail...)
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP02 - CAPTCHA</title>
<style>
body{font-family:Arial;max-width:500px;margin:30px auto}
input,textarea{width:100%;padding:8px;margin:5px 0 12px;box-sizing:border-box}
.err{color:#c00}.ok{color:#080}
.captcha{display:flex;align-items:center;gap:10px}
.captcha input{width:auto;flex:1;margin:0}
</style></head>
<body>
<h1>Formulaire de contact</h1>
<?php if ($erreur): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
<?php if ($succes): ?><p class="ok"><?= $succes ?></p><?php endif; ?>

<form method="post">
  <label>Nom</label><input name="nom" value="<?= h($_POST['nom'] ?? '') ?>" required>
  <label>Message</label><textarea name="message" rows="4" required><?= h($_POST['message'] ?? '') ?></textarea>

  <label>Recopiez le code (majuscules/minuscules respectées)</label>
  <div class="captcha">
    <img id="captcha-img" src="captcha.php?t=<?= time() ?>" alt="captcha">
    <button type="button" onclick="document.getElementById('captcha-img').src='captcha.php?t='+Date.now()">↻</button>
    <input name="captcha" autocomplete="off" required>
  </div>
  <br><button>Envoyer</button>
</form>
</body></html>
