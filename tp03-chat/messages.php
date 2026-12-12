<?php
require 'db.php';
$N = 30;   // nombre de messages affichés

// On prend les N derniers (DESC) puis on les remet dans l'ordre chronologique
$stmt = $pdo->prepare('SELECT * FROM (SELECT * FROM messages ORDER BY id DESC LIMIT :n) t ORDER BY id ASC');
$stmt->bindValue(':n', $N, PDO::PARAM_INT);
$stmt->execute();

foreach ($stmt as $m) {
    echo '<div class="msg"><span class="date">[' . h(date('d/m H:i', strtotime($m['created_at']))) . ']</span> '
       . '<span class="pseudo">' . h($m['pseudo']) . '</span> : ' . h($m['message']) . '</div>';
}
