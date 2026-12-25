<?php
declare(strict_types=1);

final class Http
{
    public static function mimeTypes(): array
    {
        return [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'mjs' => 'application/javascript; charset=UTF-8',
            'txt' => 'text/plain; charset=UTF-8',
            'xml' => 'application/xml; charset=UTF-8',
            'json' => 'application/json; charset=UTF-8',
            'webmanifest' => 'application/manifest+json; charset=UTF-8',
            'html' => 'text/html; charset=UTF-8',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'svg' => 'image/svg+xml',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'otf' => 'font/otf',
        ];
    }

    public static function compressibleExtensions(): array
    {
        return ['css', 'js', 'mjs', 'txt', 'xml', 'json', 'webmanifest', 'html', 'svg'];
    }

    public static function cacheControlForExtension(string $extension): string
    {
        $extension = strtolower($extension);

        if (in_array($extension, ['html', 'htm'], true)) {
            return 'public, max-age=0, must-revalidate';
        }

        if (in_array($extension, ['txt', 'xml'], true)) {
            return 'public, max-age=3600, must-revalidate';
        }

        if (in_array($extension, ['css', 'js', 'mjs', 'json', 'webmanifest'], true)) {
            return 'public, max-age=604800, stale-while-revalidate=86400';
        }

        if (in_array($extension, ['png', 'jpg', 'jpeg', 'webp', 'avif', 'svg', 'gif', 'ico', 'woff', 'woff2', 'ttf', 'otf'], true)) {
            return 'public, max-age=31536000, immutable';
        }

        return 'public, max-age=0, must-revalidate';
    }

    public static function negotiateEncoding(): ?string
    {
        $accept = strtolower((string)($_SERVER['HTTP_ACCEPT_ENCODING'] ?? ''));

        if ($accept === '') {
            return null;
        }

        if (str_contains($accept, 'br') && function_exists('brotli_compress')) {
            return 'br';
        }

        if (str_contains($accept, 'gzip') && function_exists('gzencode')) {
            return 'gzip';
        }

        if (str_contains($accept, 'deflate') && function_exists('gzdeflate')) {
            return 'deflate';
        }

        return null;
    }

    public static function encode(string $body, string $encoding): string
    {
        if ($encoding === 'br' && function_exists('brotli_compress')) {
            $compressed = brotli_compress($body, 5);
            return is_string($compressed) ? $compressed : $body;
        }

        if ($encoding === 'gzip' && function_exists('gzencode')) {
            $compressed = gzencode($body, 6);
            return is_string($compressed) ? $compressed : $body;
        }

        if ($encoding === 'deflate' && function_exists('gzdeflate')) {
            $compressed = gzdeflate($body, 6);
            return is_string($compressed) ? $compressed : $body;
        }

        return $body;
    }

    public static function sendBody(string $body, string $contentType, string $cacheControl, bool $compressible): void
    {
        header('Content-Type: ' . $contentType);
        header('Cache-Control: ' . $cacheControl);
        header('Vary: Accept-Encoding');

        $encoding = $compressible ? self::negotiateEncoding() : null;

        if ($encoding !== null) {
            $encoded = self::encode($body, $encoding);
            if ($encoded !== $body) {
                header('Content-Encoding: ' . $encoding);
                header('Content-Length: ' . (string)strlen($encoded));
                echo $encoded;
                return;
            }
        }

        header('Content-Length: ' . (string)strlen($body));
        echo $body;
    }

    public static function sendHtml(string $html, int $status = 200): void
    {
        if (!headers_sent()) {
            http_response_code($status);
        }

        self::sendBody(
            $html,
            'text/html; charset=UTF-8',
            'public, max-age=0, must-revalidate',
            true
        );
    }
}
