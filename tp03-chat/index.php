<?php
session_start();
require 'db.php';

// Choix / changement de pseudo
if (isset($_POST['pseudo'])) {
    $p = trim($_POST['pseudo']);
    if (preg_match('/^[\w\-]{2,30}$/u', $p)) { $_SESSION['pseudo'] = $p; }
    else { $erreur = 'Pseudo invalide (2 à 30 caractères : lettres, chiffres, _ ou -).'; }
}
if (isset($_GET['quitter'])) { unset($_SESSION['pseudo']); header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP03 - Chat</title>
<style>
body{font-family:Arial;max-width:600px;margin:30px auto}
#fil{border:1px solid #ccc;height:350px;overflow-y:auto;padding:10px;background:#fafafa}
.msg{margin-bottom:6px}.date{color:#888;font-size:12px}.pseudo{font-weight:bold;color:#007bff}
form.send{display:flex;gap:6px;margin-top:10px}form.send input{flex:1;padding:8px}
.err{color:#c00}
</style></head>
<body>
<h1>Mini Chat</h1>

<?php if (empty($_SESSION['pseudo'])): ?>
  <?php if (!empty($erreur)): ?><p class="err"><?= h($erreur) ?></p><?php endif; ?>
  <form method="post">
    <label>Choisissez un pseudo :</label>
    <input name="pseudo" required maxlength="30"> <button>Entrer dans le salon</button>
  </form>
<?php else: ?>
  <p>Connecté en tant que <b><?= h($_SESSION['pseudo']) ?></b> — <a href="?quitter=1">changer de pseudo</a></p>
  <div id="fil">Chargement...</div>
  <form class="send" id="form-envoi">
    <input id="texte" placeholder="Votre message..." maxlength="500" autocomplete="off" required>
    <button>Envoyer</button>
    <button type="button" onclick="charger()">Actualiser</button>
  </form>

<script>
const fil = document.getElementById('fil');

function charger() {
  fetch('messages.php').then(r => r.text()).then(html => {
    const enBas = fil.scrollTop + fil.clientHeight >= fil.scrollHeight - 30;
    fil.innerHTML = html;
    if (enBas) fil.scrollTop = fil.scrollHeight;
  });
}

document.getElementById('form-envoi').addEventListener('submit', e => {
  e.preventDefault();
  const champ = document.getElementById('texte');
  const data = new URLSearchParams({message: champ.value});
  fetch('send.php', {method: 'POST', body: data}).then(() => {
    champ.value = '';
    charger();
    setTimeout(() => fil.scrollTop = fil.scrollHeight, 150);
  });
});

charger();
setInterval(charger, 3000);   // actualisation automatique toutes les 3 s
</script>
<?php endif; ?>
</body></html>
