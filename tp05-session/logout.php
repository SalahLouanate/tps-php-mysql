<?php
session_start();
session_unset();      // vide les variables de session
session_destroy();    // détruit la session côté serveur

// Supprime aussi le cookie de session
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
header('Location: login.php?deconnecte=1');
exit;
