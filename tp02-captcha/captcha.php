<?php
// Génère l'image du captcha et stocke le code en session (nécessite l'extension GD)
session_start();

$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789'; // sans caractères ambigus (0/O, 1/l/I)
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$_SESSION['captcha'] = $code;

$img = imagecreatetruecolor(160, 50);
$fond  = imagecolorallocate($img, 240, 240, 240);
imagefill($img, 0, 0, $fond);

// Bruit : lignes aléatoires
for ($i = 0; $i < 6; $i++) {
    $c = imagecolorallocate($img, random_int(120, 200), random_int(120, 200), random_int(120, 200));
    imageline($img, random_int(0, 160), random_int(0, 50), random_int(0, 160), random_int(0, 50), $c);
}
// Caractères
for ($i = 0; $i < strlen($code); $i++) {
    $c = imagecolorallocate($img, random_int(0, 120), random_int(0, 120), random_int(0, 120));
    imagestring($img, 5, 20 + $i * 25, random_int(12, 28), $code[$i], $c);
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($img);
imagedestroy($img);
