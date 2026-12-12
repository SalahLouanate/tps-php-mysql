<?php
require 'db.php';

// --- DELETE (via POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    header('Location: index.php?msg=Enregistrement+supprimé');
    exit;
}

// --- READ avec recherche et tri ---
$q = trim($_GET['q'] ?? '');
$colonnes = ['id', 'nom', 'email', 'filiere'];           // liste blanche pour ORDER BY
$tri = in_array($_GET['tri'] ?? '', $colonnes, true) ? $_GET['tri'] : 'id';
$sql = "SELECT * FROM etudiants WHERE nom LIKE :q OR email LIKE :q OR filiere LIKE :q ORDER BY $tri";
$stmt = $pdo->prepare($sql);
$stmt->execute([':q' => "%$q%"]);
$etudiants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>TP01 - CRUD</title>
<style>
body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 15px}
table{border-collapse:collapse;width:100%;margin-top:15px}
th,td{border:1px solid #ccc;padding:8px;text-align:left}
th{background:#f0f0f0} th a{text-decoration:none;color:#000}
.msg{background:#d4edda;padding:10px;margin-bottom:10px;border-radius:4px}
.btn{padding:5px 10px;border:0;border-radius:4px;color:#fff;text-decoration:none;cursor:pointer;font-size:14px}
.add{background:#28a745}.edit{background:#007bff}.del{background:#dc3545}
</style>
</head>
<body>
<h1>Gestion des étudiants</h1>
<?php if (!empty($_GET['msg'])): ?><div class="msg"><?= h($_GET['msg']) ?></div><?php endif; ?>

<form method="get">
  <input type="text" name="q" placeholder="Rechercher..." value="<?= h($q) ?>">
  <button>Rechercher</button>
  <a class="btn add" href="add.php">+ Ajouter</a>
</form>

<table>
<tr>
  <?php foreach ($colonnes as $c): ?>
    <th><a href="?tri=<?= $c ?>&q=<?= urlencode($q) ?>"><?= ucfirst($c) ?> ↕</a></th>
  <?php endforeach; ?>
  <th>Actions</th>
</tr>
<?php foreach ($etudiants as $e): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= h($e['nom']) ?></td>
  <td><?= h($e['email']) ?></td>
  <td><?= h($e['filiere']) ?></td>
  <td>
    <a class="btn edit" href="edit.php?id=<?= $e['id'] ?>">Modifier</a>
    <form method="post" style="display:inline" onsubmit="return confirm('Supprimer cet enregistrement ?');">
      <input type="hidden" name="delete_id" value="<?= $e['id'] ?>">
      <button class="btn del">Supprimer</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
<?php if (!$etudiants): ?><tr><td colspan="5">Aucun résultat.</td></tr><?php endif; ?>
</table>
</body>
</html>
