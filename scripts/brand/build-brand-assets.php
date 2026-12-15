<?php

declare(strict_types=1);

/**
 * Builds web-optimised brand assets from the master logo.
 *
 * Usage: php scripts/brand/build-brand-assets.php
 * Sources: resources/brand/logo.jpg (square master, >= 640px)
 *          resources/brand/login-bg.png (login showcase scene)
 * Output: public/images/brand/*
 */
$root = dirname(__DIR__, 2);
$source = $root.'/resources/brand/logo.jpg';
$out = $root.'/public/images/brand';

if (! is_file($source)) {
    fwrite(STDERR, "Missing master logo: {$source}\n");
    exit(1);
}

if (! is_dir($out)) {
    mkdir($out, 0775, true);
}

$master = imagecreatefromjpeg($source);
$size = min(imagesx($master), imagesy($master));

$resize = static function (int $px) use ($master, $size): GdImage {
    $img = imagecreatetruecolor($px, $px);
    imagecopyresampled($img, $master, 0, 0, 0, 0, $px, $px, $size, $size);

    return $img;
};

$targets = [
    ['logo.webp', 640, 'webp'],          // hero showcase (retina)
    ['logo-192.webp', 192, 'webp'],      // topbar / brand badge (retina)
    ['apple-touch-icon.png', 180, 'png'],
    ['favicon-64.png', 64, 'png'],
    ['favicon-32.png', 32, 'png'],
];

foreach ($targets as [$file, $px, $format]) {
    $img = $resize($px);
    $path = $out.'/'.$file;
    $format === 'webp' ? imagewebp($img, $path, 88) : imagepng($img, $path, 9);
    printf("%-22s %4dpx %7s bytes\n", $file, $px, number_format((int) filesize($path)));
}

// Login showcase scene (kept at its native resolution, re-encoded to WebP).
$heroSource = $root.'/resources/brand/login-bg.png';
if (is_file($heroSource)) {
    $hero = imagecreatefrompng($heroSource);
    imagepalettetotruecolor($hero);
    $path = $out.'/login-hero.webp';
    imagewebp($hero, $path, 90);
    printf("%-22s %4dx%d %7s bytes\n", 'login-hero.webp', imagesx($hero), imagesy($hero), number_format((int) filesize($path)));
}
