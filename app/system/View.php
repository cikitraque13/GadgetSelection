<?php

require_once __DIR__ . '/../seo/Support.php';
require_once __DIR__ . '/../seo/JsonLd.php';
require_once __DIR__ . '/../seo/Aeo.php';

class View
{
    public static function render($view, $data = [])
    {
        $template = (string)$view;
        $seo = self::buildSeo($template, $data);
        $jsonLd = JsonLd::graphsFor($template, $data, $seo);

        extract($data);

        // ruta absoluta a la vista
        $view = __DIR__ . '/../../templates/' . $template . '.php';

        // render del layout principal
        require __DIR__ . '/../../templates/layout/main.php';
    }

    private static function buildSeo(string $view, array $data): array
    {
        $title = 'GadgetSelection';
        $description = 'Gadgets seleccionados por necesidades reales para ayudarte a comparar menos y decidir mejor.';
        $robots = 'index,follow';

        if ($view === 'pages/home/home') {
            $title = 'GadgetSelection | Gadgets seleccionados para escenarios reales';
            $description = 'Selecciones de gadgets organizadas por necesidades reales, escenarios de uso y criterio para ayudarte a decidir mejor.';
        } elseif ($view === 'pages/world') {
            $world = is_array($data['world'] ?? null) ? $data['world'] : [];
            $worldSeo = is_array($world['seo'] ?? null) ? $world['seo'] : [];
            $worldTitle = (string)($world['title'] ?? 'Mundo');
            $title = (string)($worldSeo['title'] ?? ($worldTitle . ' | GadgetSelection'));
            $description = (string)($worldSeo['description'] ?? ($world['description'] ?? ''));
        } elseif ($view === 'pages/need') {
            $need = is_array($data['need'] ?? null) ? $data['need'] : [];
            $needSeo = is_array($need['seo'] ?? null) ? $need['seo'] : [];
            $needTitle = (string)($need['title'] ?? 'Necesidad');
            $title = (string)($needSeo['title'] ?? ($needTitle . ' | GadgetSelection'));
            $description = (string)($needSeo['description'] ?? ($need['description'] ?? ''));
        } else {
            $staticSeo = [
                'pages/ia-robotica' => [
                    'title' => 'IA y Robótica | GadgetSelection',
                    'description' => 'Robots, hogar inteligente, drones y tecnología útil para convivir, crear y automatizar con más criterio.',
                ],
                'pages/hogar-activo' => [
                    'title' => 'Hogar inteligente | IA y Robótica | GadgetSelection',
                    'description' => 'Robots y sistemas inteligentes para limpiar, mantener y automatizar tareas del hogar y el exterior.',
                ],
                'pages/robotica-util' => [
                    'title' => 'Robótica útil | IA y Robótica | GadgetSelection',
                    'description' => 'Robots, realidad extendida e impresión 3D para asistir, aprender, interactuar y acercar tecnología inteligente a la vida diaria.',
                ],
                'pages/drones-y-makers' => [
                    'title' => 'Drones y makers | IA y Robótica | GadgetSelection',
                    'description' => 'Drones, robótica, impresión 3D y herramientas para explorar, crear y experimentar con tecnología.',
                ],
                'pages/metodo-riguroso' => [
                    'title' => 'Método riguroso | GadgetSelection',
                    'description' => 'Cómo GadgetSelection analiza, compara y descarta opciones antes de recomendar gadgets para necesidades reales.',
                ],
                'pages/fallos-reales' => [
                    'title' => 'Fallos reales al elegir gadgets | GadgetSelection',
                    'description' => 'Errores habituales al comprar gadgets: promesas exageradas, categorías mezcladas, duplicados y decisiones sin contexto.',
                ],
                'pages/claves-tecnicas' => [
                    'title' => 'Claves técnicas para elegir gadgets | GadgetSelection',
                    'description' => 'Compatibilidad, autonomía, potencia, tamaño, materiales y otros datos técnicos que realmente ayudan a decidir mejor.',
                ],
                'pages/aviso-legal' => [
                    'title' => 'Aviso legal | GadgetSelection',
                    'description' => 'Información del responsable de GadgetSelection, finalidad del sitio, condiciones de uso y responsabilidad.',
                ],
                'pages/politica-privacidad' => [
                    'title' => 'Política de privacidad | GadgetSelection',
                    'description' => 'Información sobre tratamiento de datos personales, contacto, derechos del usuario y privacidad en GadgetSelection.',
                ],
                'pages/politica-cookies' => [
                    'title' => 'Política de cookies | GadgetSelection',
                    'description' => 'Información sobre cookies técnicas, terceros, medición y gestión del consentimiento en GadgetSelection.',
                ],
                'pages/afiliacion-amazon' => [
                    'title' => 'Afiliación Amazon | GadgetSelection',
                    'description' => 'Transparencia sobre enlaces de afiliado, posibles comisiones y criterio editorial de GadgetSelection.',
                ],
            ];

            if (isset($staticSeo[$view])) {
                $title = $staticSeo[$view]['title'];
                $description = $staticSeo[$view]['description'];
                $robots = $staticSeo[$view]['robots'] ?? 'index,follow';
            }
        }

        $requestUri = (string)($_SERVER['REQUEST_URI'] ?? '/');
        $requestPath = explode('?', $requestUri, 2)[0];
        $requestPath = preg_replace('#/+#', '/', $requestPath) ?: '/';
        $requestPath = '/' . ltrim($requestPath, '/');
        $requestPath = rtrim($requestPath, '/');
        $requestPath = $requestPath === '' ? '/' : $requestPath;

        $canonical = 'https://gadgetselection.com' . ($requestPath === '/' ? '/' : $requestPath);

        if ($view === 'pages/404') {
            $robots = 'noindex,follow';
            $canonical = null;
        }

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
        ];
    }
}
