<?php

class View
{
    public static function render($view, $data = [])
    {
        $seo = self::buildSeo((string)$view, $data);

        extract($data);

        // ruta absoluta a la vista
        $view = __DIR__ . '/../../templates/' . $view . '.php';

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
                    'title' => 'IA y Rob?tica | GadgetSelection',
                    'description' => 'Robots, hogar inteligente, drones y tecnolog?a ?til para convivir, crear y automatizar con m?s criterio.',
                ],
                'pages/hogar-activo' => [
                    'title' => 'Hogar inteligente | IA y Rob?tica | GadgetSelection',
                    'description' => 'Robots y sistemas inteligentes para limpiar, mantener y automatizar tareas del hogar y el exterior.',
                ],
                'pages/robotica-util' => [
                    'title' => 'Rob?tica ?til | IA y Rob?tica | GadgetSelection',
                    'description' => 'Robots, realidad extendida e impresi?n 3D para asistir, aprender, interactuar y acercar tecnolog?a inteligente a la vida diaria.',
                ],
                'pages/drones-y-makers' => [
                    'title' => 'Drones y makers | IA y Rob?tica | GadgetSelection',
                    'description' => 'Drones, rob?tica, impresi?n 3D y herramientas para explorar, crear y experimentar con tecnolog?a.',
                ],
                'pages/metodo-riguroso' => [
                    'title' => 'M?todo riguroso | GadgetSelection',
                    'description' => 'C?mo GadgetSelection analiza, compara y descarta opciones antes de recomendar gadgets para necesidades reales.',
                ],
                'pages/fallos-reales' => [
                    'title' => 'Fallos reales al elegir gadgets | GadgetSelection',
                    'description' => 'Errores habituales al comprar gadgets: promesas exageradas, categor?as mezcladas, duplicados y decisiones sin contexto.',
                ],
                'pages/claves-tecnicas' => [
                    'title' => 'Claves t?cnicas para elegir gadgets | GadgetSelection',
                    'description' => 'Compatibilidad, autonom?a, potencia, tama?o, materiales y otros datos t?cnicos que realmente ayudan a decidir mejor.',
                ],
                'pages/aviso-legal' => [
                    'title' => 'Aviso legal | GadgetSelection',
                    'description' => 'Informaci?n del responsable de GadgetSelection, finalidad del sitio, condiciones de uso y responsabilidad.',
                    'robots' => 'noindex,follow',
                ],
                'pages/politica-privacidad' => [
                    'title' => 'Pol?tica de privacidad | GadgetSelection',
                    'description' => 'Informaci?n sobre tratamiento de datos personales, contacto, derechos del usuario y privacidad en GadgetSelection.',
                    'robots' => 'noindex,follow',
                ],
                'pages/politica-cookies' => [
                    'title' => 'Pol?tica de cookies | GadgetSelection',
                    'description' => 'Informaci?n sobre cookies t?cnicas, terceros, medici?n y gesti?n del consentimiento en GadgetSelection.',
                    'robots' => 'noindex,follow',
                ],
                'pages/afiliacion-amazon' => [
                    'title' => 'Afiliaci?n Amazon | GadgetSelection',
                    'description' => 'Transparencia sobre enlaces de afiliado, posibles comisiones y criterio editorial de GadgetSelection.',
                    'robots' => 'noindex,follow',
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

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => $robots,
        ];
    }
}
