<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$root = __DIR__;

function sendStaticFile(string $file): void
{
    if (!is_file($file)) {
        error_log("STATIC MISS: " . $file);
        http_response_code(404);
        echo '404 static miss';
        exit;
    }

    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    $mimeTypes = [
        'css'  => 'text/css; charset=UTF-8',
        'js'   => 'application/javascript; charset=UTF-8',
        'txt'  => 'text/plain; charset=UTF-8',
        'xml'  => 'application/xml; charset=UTF-8',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg'  => 'image/svg+xml',
        'gif'  => 'image/gif',
        'ico'  => 'image/x-icon',
    ];

    if (isset($mimeTypes[$extension])) {
        header('Content-Type: ' . $mimeTypes[$extension]);
    }

    readfile($file);
    exit;
}

if ($uri === '/favicon.ico') {
    sendStaticFile($root . '/public/assets/favicons/favicon.ico');
}

function sendIfInsidePublic(string $root, string $file): void
{
    $public = realpath($root . DIRECTORY_SEPARATOR . 'public');
    $real = realpath($file);
    if ($public === false || $real === false || !is_file($real)) {
        http_response_code(404);
        echo '404 static miss';
        exit;
    }

    $publicN = rtrim(str_replace('\\', '/', $public), '/');
    $realN = str_replace('\\', '/', $real);
    if ($realN !== $publicN && !str_starts_with($realN, $publicN . '/')) {
        http_response_code(404);
        echo '404 static miss';
        exit;
    }

    $extension = strtolower(pathinfo($real, PATHINFO_EXTENSION));
    if (in_array($extension, ['php', 'phtml', 'phar'], true)) {
        http_response_code(404);
        echo '404 static miss';
        exit;
    }

    sendStaticFile($real);
}

if (str_starts_with($uri, '/assets/')) {
    $assetPath = $root . '/public' . $uri;
    error_log("ASSET MAP: {$uri} -> {$assetPath}");
    sendIfInsidePublic($root, $assetPath);
}

if (str_starts_with($uri, '/public/')) {
    $publicPath = $root . $uri;
    error_log("PUBLIC MAP: {$uri} -> {$publicPath}");
    sendIfInsidePublic($root, $publicPath);
}

if ($uri === '/sitemap.xml' || $uri === '/robots.txt') {
    sendStaticFile($root . $uri);
}

require $root . '/index.php';
