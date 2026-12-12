<?php
require 'db.php';

const TAILLE_MAX = 2 * 1024 * 1024;   // 2 Mo
const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt'];
const MIMES      = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
$dossier = __DIR__ . '/uploads/';

$messages = [];

// Messages d'erreur explicites pour chaque code d'erreur PHP
function messageErreurUpload(int $code): string {
    return match ($code) {
        UPLOAD_ERR_INI_SIZE   => 'Le fichier dépasse upload_max_filesize (php.ini).',
        UPLOAD_ERR_FORM_SIZE  => 'Le fichier dépasse MAX_FILE_SIZE du formulaire.',
        UPLOAD_ERR_PARTIAL    => "Le fichier n'a été que partiellement envoyé.",
        UPLOAD_ERR_NO_FILE    => "Aucun fichier n'a été envoyé.",
        UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant.',
        UPLOAD_ERR_CANT_WRITE => "Échec d'écriture sur le disque.",
        UPLOAD_ERR_EXTENSION  => 'Envoi bloqué par une extension PHP.',
        default               => 'Erreur inconnue.',
    };
}

// --- SUPPRESSION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('SELECT nom_stocke FROM fichiers WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    if ($f = $stmt->fetch()) {
        @unlink($dossier . $f['nom_stocke']);
        $pdo->prepare('DELETE FROM fichiers WHERE id = ?')->execute([(int)$_POST['delete_id']]);
        $messages[] = ['ok', 'Fichier supprimé.'];
    }
}

// --- UPLOAD ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $f = $_FILES['fichier'];

    if ($f['error'] !== UPLOAD_ERR_OK) {
        $messages[] = ['err', messageErreurUpload($f['error'])];
    } elseif ($f['size'] > TAILLE_MAX) {
        $messages[] = ['err', 'Fichier trop volumineux (2 Mo maximum).'];
    } else {
        $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);   // vrai type MIME, pas celui du client

        if (!in_array($ext, EXTENSIONS, true) || !in_array($mime, MIMES, true)) {
            $messages[] = ['err', 'Type de fichier non autorisé.'];
        } else {
            $nomStocke = bin2hex(random_bytes(16)) . '.' . $ext;   // nom unique
            if (move_uploaded_file($f['tmp_name'], $dossier . $nomStocke)) {
                $stmt = $pdo->prepare('INSERT INTO fichiers (nom_original, nom_stocke, type_mime, taille) VALUES (?, ?, ?, ?)');
                $stmt->execute([basename($f['name']), $nomStocke, $mime, $f['size']]);
                $messages[] = ['ok', 'Fichier envoyé avec succès.'];
            } else {
                $messages[] = ['err', "Impossible d'enregistrer le fichier sur le serveur."];
            }
        }
    }
}

$fichiers = $pdo->query('SELECT * FROM fichiers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP06 - Upload</title>
<style>
body{font-family:Arial;max-width:800px;margin:30px auto;padding:0 15px}
.ok{background:#d4edda;padding:8px;margin:5px 0}.err{background:#f8d7da;padding:8px;margin:5px 0}
.galerie{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;margin-top:20px}
.item{border:1px solid #ccc;padding:8px;border-radius:6px;text-align:center;font-size:13px}
.item img{max-width:100%;height:110px;object-fit:cover}
.doc{height:110px;display:flex;align-items:center;justify-content:center;font-size:40px}
</style></head>
<body>
<h1>Gestion de fichiers</h1>
<?php foreach ($messages as [$type, $texte]): ?><div class="<?= $type ?>"><?= h($texte) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAILLE_MAX ?>">
  <input type="file" name="fichier" required>
  <button>Téléverser</button>
  <small>(jpg, png, gif, pdf, txt — 2 Mo max)</small>
</form>

<div class="galerie">
<?php foreach ($fichiers as $f): ?>
  <div class="item">
    <?php if (str_starts_with($f['type_mime'], 'image/')): ?>
      <img src="uploads/<?= h($f['nom_stocke']) ?>" alt="<?= h($f['nom_original']) ?>">
    <?php else: ?>
      <div class="doc">📄</div>
    <?php endif; ?>
    <div><?= h($f['nom_original']) ?></div>
    <div><?= round($f['taille'] / 1024, 1) ?> Ko</div>
    <a href="uploads/<?= h($f['nom_stocke']) ?>" download="<?= h($f['nom_original']) ?>">Télécharger</a>
    <form method="post" onsubmit="return confirm('Supprimer ce fichier ?');" style="margin-top:5px">
      <input type="hidden" name="delete_id" value="<?= $f['id'] ?>">
      <button>Supprimer</button>
    </form>
  </div>
<?php endforeach; ?>
<?php if (!$fichiers): ?><p>Aucun fichier pour le moment.</p><?php endif; ?>
</div>
</body></html>
