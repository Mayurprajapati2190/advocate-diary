<?php

declare(strict_types=1);

function hex(int $r, int $g, int $b, int $a = 0): int
{
    return ($a << 24) | ($r << 16) | ($g << 8) | $b;
}

function renderLogo(int $size, bool $round = false): GdImage
{
    $im = imagecreatetruecolor($size, $size);
    imagealphablending($im, false);
    imagesavealpha($im, true);
    $transparent = imagecolorallocatealpha($im, 0, 0, 0, 127);
    imagefilledrectangle($im, 0, 0, $size, $size, $transparent);
    imagealphablending($im, true);

    $navy = imagecolorallocate($im, 11, 31, 58);
    $gold = imagecolorallocate($im, 201, 162, 39);
    $goldLight = imagecolorallocate($im, 232, 212, 139);
    $cream = imagecolorallocate($im, 247, 241, 227);
    $paper = imagecolorallocate($im, 255, 251, 244);

    $s = $size / 64;
    $radius = (int) round(($round ? 32 : 16) * $s);

    imagefilledrectangle($im, $radius, 0, $size - $radius, $size, $navy);
    imagefilledrectangle($im, 0, $radius, $size, $size - $radius, $navy);
    imagefilledellipse($im, $radius, $radius, $radius * 2, $radius * 2, $navy);
    imagefilledellipse($im, $size - $radius, $radius, $radius * 2, $radius * 2, $navy);
    imagefilledellipse($im, $radius, $size - $radius, $radius * 2, $radius * 2, $navy);
    imagefilledellipse($im, $size - $radius, $size - $radius, $radius * 2, $radius * 2, $navy);

    $cx = (int) round(32 * $s);
    $cy = (int) round(32 * $s);
    $ring = (int) round(49 * $s);
    imagesetthickness($im, max(1, (int) round(2 * $s)));
    imageellipse($im, $cx, $cy, $ring, $ring, $gold);

    imagefilledellipse($im, $cx, (int) round(15.5 * $s), (int) round(5.2 * $s), (int) round(5.2 * $s), $goldLight);
    imagefilledrectangle($im, (int) round(30.6 * $s), (int) round(17.5 * $s), (int) round(33.4 * $s), (int) round(41.5 * $s), $gold);
    imagefilledrectangle($im, (int) round(13 * $s), (int) round(20.2 * $s), (int) round(51 * $s), (int) round(23 * $s), $gold);

    imagesetthickness($im, max(1, (int) round(1.5 * $s)));
    imageline($im, (int) round(18 * $s), (int) round(23.2 * $s), (int) round(13.8 * $s), (int) round(33.4 * $s), $goldLight);
    imageline($im, (int) round(18 * $s), (int) round(23.2 * $s), (int) round(22.2 * $s), (int) round(33.4 * $s), $goldLight);
    imagefilledellipse($im, (int) round(18 * $s), (int) round(35.2 * $s), (int) round(12 * $s), (int) round(7 * $s), $gold);

    imageline($im, (int) round(46 * $s), (int) round(23.2 * $s), (int) round(41.8 * $s), (int) round(33.4 * $s), $goldLight);
    imageline($im, (int) round(46 * $s), (int) round(23.2 * $s), (int) round(50.2 * $s), (int) round(33.4 * $s), $goldLight);
    imagefilledellipse($im, (int) round(46 * $s), (int) round(35.2 * $s), (int) round(12 * $s), (int) round(7 * $s), $gold);

    imagefilledrectangle($im, (int) round(24.5 * $s), (int) round(41.2 * $s), (int) round(39.5 * $s), (int) round(43.6 * $s), $gold);
    imagefilledrectangle($im, (int) round(18.5 * $s), (int) round(46.2 * $s), (int) round(32.1 * $s), (int) round(54.8 * $s), $cream);
    imagefilledrectangle($im, (int) round(31.9 * $s), (int) round(46.2 * $s), (int) round(45.5 * $s), (int) round(54.8 * $s), $paper);
    imagefilledrectangle($im, (int) round(31.3 * $s), (int) round(47.6 * $s), (int) round(32.7 * $s), (int) round(54.8 * $s), $gold);

    return $im;
}

function savePng(GdImage $im, string $path): void
{
    $dir = dirname($path);
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    imagepng($im, $path);
    imagedestroy($im);
}

function pngBytes(GdImage $im): string
{
    ob_start();
    imagepng($im);
    imagedestroy($im);

    return (string) ob_get_clean();
}

function saveIco(string $path, array $pngs): void
{
    $count = count($pngs);
    $offset = 6 + (16 * $count);
    $dir = pack('vvv', 0, 1, $count);
    $entries = '';
    $data = '';

    foreach ($pngs as $size => $bytes) {
        $w = $size >= 256 ? 0 : $size;
        $entries .= pack('CCCCvvVV', $w, $w, 0, 0, 1, 32, strlen($bytes), $offset);
        $data .= $bytes;
        $offset += strlen($bytes);
    }

    file_put_contents($path, $dir.$entries.$data);
}

$root = dirname(__DIR__);
$androidRes = 'C:\\Users\\Suresh Prajapati\\AndroidStudioProjects\\advocate-diary\\app\\src\\main\\res';

savePng(renderLogo(512), $root.'/public/logo.png');
savePng(renderLogo(180), $root.'/public/apple-touch-icon.png');
savePng(renderLogo(32), $root.'/public/favicon-32.png');

saveIco($root.'/public/favicon.ico', [
    16 => pngBytes(renderLogo(16)),
    32 => pngBytes(renderLogo(32)),
    48 => pngBytes(renderLogo(48)),
]);

$densities = [
    'mipmap-mdpi' => 48,
    'mipmap-hdpi' => 72,
    'mipmap-xhdpi' => 96,
    'mipmap-xxhdpi' => 144,
    'mipmap-xxxhdpi' => 192,
];

foreach ($densities as $folder => $size) {
    savePng(renderLogo($size), $androidRes.'\\'.$folder.'\\ic_launcher.png');
    savePng(renderLogo($size, true), $androidRes.'\\'.$folder.'\\ic_launcher_round.png');
}

echo "Logo assets rendered.\n";
