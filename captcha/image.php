<?php
declare(strict_types=1);

require_once __DIR__ . '/challenge.php';
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate');
$code = newChallenge();
$_SESSION['captcha'] = $code;
$_SESSION['issued'] = time();
session_write_close();

$img = imagecreatefromjpeg(__DIR__ . '/noise.jpg');
$font = __DIR__ . '/DejaVuSans-Bold.ttf';
for ($i = 0; $i < 5; $i++) {
    $color = imagecolorallocate($img, random_int(10, 50), random_int(20, 55), random_int(60, 95));
    $x = 12 + 40 * $i;
    if (function_exists('imagettftext')) {
        imagettftext($img, random_int(18, 21), random_int(-11, 11), $x, 30, $color, $font, $code[$i]);
    } else {
        imagestring($img, 5, $x + 5, 12, $code[$i], $color);
    }
}
header('Content-Type: image/png');
imagepng($img);
