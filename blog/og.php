<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

$slug = (string)($_GET['slug'] ?? '');
$post = false;
if (preg_match('/^[a-z0-9-]{1,96}$/', $slug)) {
    $stmt = db()->prepare("SELECT id, title, published_at FROM posts WHERE slug = ? AND status='published' LIMIT 1");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
}
if (!$post || !function_exists('imagettftext')) {
    header('Location: /img/icono.png?v=3', true, 302);
    exit;
}

$title = $post['title'];
// La fuente no tiene caracteres chinos: zh usa el título original
$lang = (string)($_GET['lang'] ?? '');
if (in_array($lang, ['es', 'de'], true)) {
    $stmt = db()->prepare("SELECT title FROM post_translations WHERE post_id = ? AND lang = ? AND title <> ''");
    $stmt->execute([$post['id'], $lang]);
    $title = $stmt->fetchColumn() ?: $title;
}

$bold    = __DIR__ . '/../assets/fonts/JetBrainsMono-Bold.ttf';
$regular = __DIR__ . '/../assets/fonts/JetBrainsMono-Regular.ttf';

$size = 48;
do {
    $lines = [''];
    foreach (preg_split('/\s+/u', trim($title)) as $word) {
        $try = ltrim(end($lines) . ' ' . $word);
        $box = imagettfbbox($size, 0, $bold, $try);
        if ($box[2] - $box[0] <= 1040 || end($lines) === '') $lines[array_key_last($lines)] = $try;
        else $lines[] = $word;
    }
    $size -= 4;
} while (count($lines) > 4 && $size > 24);
$size += 4;

$im     = imagecreatetruecolor(1200, 630);
$text   = imagecolorallocate($im, 0xf0, 0xf0, 0xee);
$muted  = imagecolorallocate($im, 0xa6, 0xa8, 0xaa);
$accent = imagecolorallocate($im, 0xa9, 0xc4, 0xdc);
imagefill($im, 0, 0, imagecolorallocate($im, 0x1e, 0x1f, 0x21));

imagettftext($im, 22, 0, 80, 112, $text, $bold, 'Yeisen Kenneth López Reyes');
$step = (int)round($size * 1.75);
$y = 500 - $step * (count($lines) - 1);
foreach ($lines as $i => $line) imagettftext($im, $size, 0, 80, $y + $i * $step - 40, $text, $bold, $line);
imagefilledrectangle($im, 80, 508, 1119, 515, $accent);
imagettftext($im, 20, 0, 80, 566, $muted, $regular, date('M j, Y', strtotime($post['published_at'])));
$box = imagettfbbox(20, 0, $regular, 'yeisen.dev');
imagettftext($im, 20, 0, 1120 - $box[2], 566, $muted, $regular, 'yeisen.dev');

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');
imagepng($im);
