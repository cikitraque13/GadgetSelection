<?php
declare(strict_types=1);

require_once __DIR__ . '/Support.php';

final class Aeo
{
    public static function homeAnswer(): string
    {
        return 'GadgetSelection organiza 252 gadgets publicados en seis mundos según necesidades reales: dolor y ergonomía, outdoor y supervivencia, viaje y tecnología, entrenamiento y recuperación, energía y autonomía e IA y robótica. Cada guía compara productos concretos con especificaciones visibles, puntuación editorial y enlace a Amazon para decidir por el problema que quieres resolver.';
    }

    public static function worldAnswer(string $worldId, string $title, string $description, int $needCount): string
    {
        $focus = [
            'dolor-ergonomia' => 'molestias cervicales, lumbares, de muñeca, piernas, puesto de escritorio y recuperación en casa',
            'outdoor-supervivencia' => 'luz, agua, energía, clima, navegación y preparación básica fuera de casa',
            'viaje-tecnologia' => 'carga, orden, audio, mochilas, localizadores y seguridad del equipaje',
            'entrenamiento-recuperacion' => 'descarga muscular, movilidad, compresión, hidratación y entrenamiento en casa',
            'energia-autonomia' => 'energía, agua, frío, solar, electricidad, averías y carga exterior en camper o caravana',
            'ia-robotica' => 'hogar inteligente, robótica útil, drones e impresión 3D para convivir con tecnología nueva',
        ];

        $topic = $focus[$worldId] ?? $description;
        $needs = $needCount > 0 ? (string)$needCount . ' entradas activas' : 'entradas por necesidad';

        return self::fitAnswer($title . ' reúne gadgets para ' . $topic . '. En GadgetSelection entras por ' . $needs . ', comparas opciones publicadas con criterio de uso y revisas especificaciones visibles antes de abrir Amazon.');
    }

    public static function needAnswer(string $needTitle, string $worldTitle, string $description, int $gadgetCount): string
    {
        $countLabel = $gadgetCount === 1 ? '1 gadget publicado' : $gadgetCount . ' gadgets publicados';
        $cleanDescription = rtrim($description, " \t.");
        $cleanDescription = preg_replace('/^(gadgets|soluciones|sistemas|dispositivos|accesorios)\s+para\s+/iu', '', $cleanDescription) ?? $cleanDescription;
        $titlePrefix = preg_quote($needTitle, '/');
        $cleanDescription = preg_replace('/^' . $titlePrefix . '\s+para\s+/iu', '', $cleanDescription) ?? $cleanDescription;
        $cleanDescription = lcfirst($cleanDescription);

        $text = 'Esta guía de ' . $needTitle . ' en ' . $worldTitle . ' compara ' . $countLabel . ' para ' . $cleanDescription . '. Cada ficha muestra ranking, uso recomendado, puntuación editorial sobre 10 y especificaciones reales. La tabla comparativa resume producto, mejor uso y nota para decidir con criterio.';

        return self::fitAnswer($text);
    }

    public static function ensureAnswer(string $text): string
    {
        return self::fitAnswer($text);
    }

    private static function fitAnswer(string $text): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        $count = SeoSupport::wordCount($text);

        if ($count < 40) {
            $text .= ' La selección prioriza escenarios reales y deja visible el criterio editorial de cada recomendación.';
            $count = SeoSupport::wordCount($text);
        }

        if ($count <= 60) {
            return $text;
        }

        $sentences = preg_split('/(?<=\.)\s+/u', $text) ?: [$text];
        $kept = [];
        foreach ($sentences as $sentence) {
            $candidate = trim(implode(' ', array_merge($kept, [$sentence])));
            if (SeoSupport::wordCount($candidate) > 60) {
                break;
            }
            $kept[] = $sentence;
        }

        $fitted = trim(implode(' ', $kept));
        if (SeoSupport::wordCount($fitted) >= 40) {
            return $fitted;
        }

        return $text;
    }
}
