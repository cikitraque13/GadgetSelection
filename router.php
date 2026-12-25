<?php

require_once __DIR__ . '/app/system/Http.php';

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$root = __DIR__;
$GLOBALS['gs_html_response'] = false;

function sendStaticFile(string $file): void
{
    if (!is_file($file)) {
        error_log("STATIC MISS: " . $file);
        http_response_code(404);
        echo '404 static miss';
        exit;
    }

    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimeTypes = Http::mimeTypes();
    $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
    $body = file_get_contents($file);

    if ($body === false) {
        http_response_code(500);
        echo '500 static read error';
        exit;
    }

    $mtime = filemtime($file);
    if ($mtime !== false) {
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
        header('ETag: "' . sha1($file . '|' . $mtime . '|' . strlen($body)) . '"');
    }

    Http::sendBody(
        $body,
        $contentType,
        Http::cacheControlForExtension($extension),
        in_array($extension, Http::compressibleExtensions(), true)
    );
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

$GLOBALS['gs_html_response'] = true;
ob_start();

register_shutdown_function(static function (): void {
    if (empty($GLOBALS['gs_html_response'])) {
        return;
    }

    $html = '';
    while (ob_get_level() > 0) {
        $html = (string)ob_get_clean() . $html;
    }

    $status = http_response_code();
    if (!is_int($status) || $status < 100) {
        $status = 200;
    }

    Http::sendHtml($html, $status);
});

require $root . '/index.php';
