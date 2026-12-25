<?php
declare(strict_types=1);

final class SeoSupport
{
    public const SITE_URL = 'https://gadgetselection.com';
    public const BRAND = 'GadgetSelection';
    public const REVIEW_DATE = '2026-12-25';
    public const REVIEW_DATE_LABEL = '25 de diciembre de 2026';

    public static function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public static function absoluteUrl(string $path): string
    {
        if ($path === '') {
            return self::SITE_URL . '/';
        }

        if (str_starts_with($path, 'https://') || str_starts_with($path, 'http://')) {
            return $path;
        }

        return self::SITE_URL . '/' . ltrim($path, '/');
    }

    public static function publicFile(string $webPath): ?string
    {
        $path = parse_url($webPath, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return null;
        }

        $root = dirname(__DIR__, 2);
        $relative = ltrim($path, '/');

        if (str_starts_with($relative, 'public/')) {
            $file = $root . '/' . $relative;
        } elseif (str_starts_with($relative, 'assets/')) {
            $file = $root . '/public/' . $relative;
        } else {
            $file = $root . '/' . $relative;
        }

        $real = realpath($file);
        $public = realpath($root . '/public');

        if ($real === false || $public === false || !is_file($real)) {
            return null;
        }

        $publicN = rtrim(str_replace('\\', '/', $public), '/');
        $realN = str_replace('\\', '/', $real);

        if ($realN !== $publicN && !str_starts_with($realN, $publicN . '/')) {
            return null;
        }

        return $real;
    }

    public static function imageSize(string $webPath): array
    {
        $file = self::publicFile($webPath);
        if ($file === null) {
            return [null, null];
        }

        $info = @getimagesize($file);
        if (!is_array($info)) {
            return [null, null];
        }

        return [(int)$info[0], (int)$info[1]];
    }

    public static function imgAttrs(string $webPath, array $extra = []): string
    {
        [$width, $height] = self::imageSize($webPath);
        $attrs = [];

        if ($width && $height) {
            $attrs[] = 'width="' . $width . '"';
            $attrs[] = 'height="' . $height . '"';
        }

        foreach ($extra as $name => $value) {
            if ($value === null || $value === false) {
                continue;
            }
            if ($value === true) {
                $attrs[] = self::h((string)$name);
                continue;
            }
            $attrs[] = self::h((string)$name) . '="' . self::h((string)$value) . '"';
        }

        return implode(' ', $attrs);
    }

    public static function assetUrl(string $webPath): string
    {
        $file = self::publicFile($webPath);
        if ($file === null) {
            return $webPath;
        }

        $mtime = @filemtime($file);
        if ($mtime === false) {
            return $webPath;
        }

        $separator = str_contains($webPath, '?') ? '&' : '?';
        return $webPath . $separator . 'v=' . $mtime;
    }

    public static function wordCount(string $text): int
    {
        $normalized = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if ($normalized === '') {
            return 0;
        }

        return count(preg_split('/\s+/u', $normalized) ?: []);
    }

    public static function stylesheetTags(string $template): string
    {
        $sheets = [
            '/public/assets/base.css',
            '/public/assets/header-footer.css',
            '/public/assets/styles.css',
        ];

        $home = ['pages/home/home'];
        $world = ['pages/world', 'pages/ia-robotica', 'pages/ia-robotica-entry'];
        $need = ['pages/need', 'pages/hogar-activo', 'pages/robotica-util', 'pages/drones-y-makers'];
        $editorial = [
            'pages/metodo-riguroso',
            'pages/fallos-reales',
            'pages/claves-tecnicas',
            'pages/aviso-legal',
            'pages/politica-privacidad',
            'pages/politica-cookies',
            'pages/afiliacion-amazon',
        ];

        if (in_array($template, $home, true)) {
            $sheets[] = '/public/assets/home.css';
        } elseif (in_array($template, $world, true)) {
            $sheets[] = '/public/assets/landing.css';
            $sheets[] = '/public/assets/landing-variants.css';
            $sheets[] = '/public/assets/css/world-need.css';
        } elseif (in_array($template, $need, true)) {
            $sheets[] = '/public/assets/css/world-need.css';
        } elseif (in_array($template, $editorial, true)) {
            $sheets[] = '/public/assets/editorial.css';
        }

        $html = '';
        foreach ($sheets as $sheet) {
            $minSheet = preg_replace('/\.css$/', '.min.css', $sheet) ?? $sheet;
            $chosen = self::publicFile($minSheet) !== null ? $minSheet : $sheet;
            $html .= '<link rel="stylesheet" href="' . self::h(self::assetUrl($chosen)) . '">' . "\n";
        }

        return $html;
    }
}
