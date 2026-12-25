<?php
declare(strict_types=1);

require_once __DIR__ . '/Support.php';

final class JsonLd
{
    public static function graphsFor(string $template, array $data, array $seo): array
    {
        $canonical = (string)($seo['canonical'] ?? SeoSupport::SITE_URL . '/');
        $graphs = [];

        if ($template === 'pages/home/home') {
            $graphs[] = self::organization();
            $graphs[] = self::website();
            return $graphs;
        }

        if ($template === 'pages/world') {
            $world = is_array($data['world'] ?? null) ? $data['world'] : [];
            $graphs[] = self::breadcrumbs([
                ['name' => 'Inicio', 'url' => SeoSupport::SITE_URL . '/'],
                ['name' => (string)($world['title'] ?? 'Mundo'), 'url' => $canonical],
            ]);
            return $graphs;
        }

        if ($template === 'pages/ia-robotica') {
            $graphs[] = self::breadcrumbs([
                ['name' => 'Inicio', 'url' => SeoSupport::SITE_URL . '/'],
                ['name' => 'IA y Robótica', 'url' => $canonical],
            ]);
            return $graphs;
        }

        if ($template === 'pages/need') {
            $world = is_array($data['world'] ?? null) ? $data['world'] : [];
            $need = is_array($data['need'] ?? null) ? $data['need'] : [];
            $gadgets = is_array($data['gadgets'] ?? null) ? $data['gadgets'] : [];
            $worldSlug = (string)($world['slug'] ?? $world['id'] ?? '');

            $graphs[] = self::breadcrumbs([
                ['name' => 'Inicio', 'url' => SeoSupport::SITE_URL . '/'],
                ['name' => (string)($world['title'] ?? 'Mundo'), 'url' => SeoSupport::SITE_URL . '/' . $worldSlug],
                ['name' => (string)($need['title'] ?? 'Necesidad'), 'url' => $canonical],
            ]);
            $graphs[] = self::itemList($gadgets, $canonical, (string)($need['title'] ?? 'Gadgets recomendados'));
            return $graphs;
        }

        $iaNeeds = [
            'pages/hogar-activo' => 'Hogar inteligente',
            'pages/robotica-util' => 'Robótica útil',
            'pages/drones-y-makers' => 'Drones y makers',
        ];

        if (isset($iaNeeds[$template])) {
            $gadgets = is_array($data['gadgets'] ?? null) ? $data['gadgets'] : [];
            $graphs[] = self::breadcrumbs([
                ['name' => 'Inicio', 'url' => SeoSupport::SITE_URL . '/'],
                ['name' => 'IA y Robótica', 'url' => SeoSupport::SITE_URL . '/ia-robotica'],
                ['name' => $iaNeeds[$template], 'url' => $canonical],
            ]);
            $graphs[] = self::itemList($gadgets, $canonical, $iaNeeds[$template]);
        }

        return $graphs;
    }

    public static function renderScripts(array $graphs): string
    {
        $html = '';
        foreach ($graphs as $graph) {
            $json = json_encode(
                $graph,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS
            );
            if (!is_string($json)) {
                continue;
            }
            $html .= '<script type="application/ld+json">' . $json . '</script>' . "\n";
        }

        return $html;
    }

    private static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => SeoSupport::SITE_URL . '/#organization',
            'name' => SeoSupport::BRAND,
            'url' => SeoSupport::SITE_URL . '/',
            'logo' => SeoSupport::absoluteUrl('/public/assets/logo_gadgetselection_premium.webp'),
            'description' => 'Selección de gadgets organizados por necesidades reales, escenarios de uso y criterio editorial.',
            'email' => 'lucasdiazarias85@gmail.com',
        ];
    }

    private static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => SeoSupport::SITE_URL . '/#website',
            'name' => SeoSupport::BRAND,
            'url' => SeoSupport::SITE_URL . '/',
            'inLanguage' => 'es',
            'publisher' => [
                '@id' => SeoSupport::SITE_URL . '/#organization',
            ],
            'description' => 'Gadgets seleccionados para escenarios reales.',
        ];
    }

    private static function breadcrumbs(array $items): array
    {
        $elements = [];
        foreach ($items as $index => $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => (string)$item['name'],
                'item' => (string)$item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }

    private static function itemList(array $gadgets, string $pageUrl, string $name): array
    {
        $elements = [];
        $position = 1;

        foreach ($gadgets as $gadget) {
            if (!is_array($gadget)) {
                continue;
            }

            $gadgetId = (string)($gadget['id'] ?? '');
            $item = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => (string)($gadget['title'] ?? 'Gadget'),
            ];

            $image = (string)($gadget['image'] ?? '');
            if ($image !== '') {
                $item['image'] = SeoSupport::absoluteUrl($image);
            }

            if ($gadgetId !== '') {
                $item['url'] = $pageUrl . '#' . $gadgetId;
            }

            $elements[] = $item;
            $position++;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $name,
            'numberOfItems' => count($elements),
            'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
            'itemListElement' => $elements,
        ];
    }
}
