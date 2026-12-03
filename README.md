# GadgetSelection

Selección de gadgets por necesidades reales.

Sitio en producción: [https://gadgetselection.com/](https://gadgetselection.com/)

Aplicación PHP que organiza el catálogo por mundos (`/{world}`) y necesidades (`/{world}/{need}`), con fichas comerciales y salida a Amazon. La descripción procede de `composer.json` («GadgetSelection - seleccion de gadgets por necesidades reales») y de `docs/`.

## Estado del repositorio (2026-12-03, Europe/Madrid)

| Dato | Valor |
| --- | --- |
| Repositorio | [cikitraque13/GadgetSelection](https://github.com/cikitraque13/GadgetSelection) |
| Rama de producción | `main`. Tras la limpieza del 3 dic 2026 es la única rama remota. El código del sitio es el de `1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7` (fusión del PR #2). Este README se actualiza en un commit posterior, solo documentación. Cualquier otra rama es de trabajo y no se fusiona sin OK. |
| Tags | 0 |
| Gold freeze | Archivo local `C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip`, solo lectura. No es un tag ni una rama y no está en el repositorio. SHA256 `8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934`. Copia de la carpeta local en `1093bc8` más las notas de `docs/` y este README. Creado el 2026-12-03 a las 04:51 Europe/Madrid. |
| Sitio | [https://gadgetselection.com/](https://gadgetselection.com/) |
| Sitemap | [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml) (51 URL) |
| robots.txt | [https://gadgetselection.com/robots.txt](https://gadgetselection.com/robots.txt) |
| Despliegue | Railway, proyecto `Gadgetselection_Project`, entorno `production`, servicio `GadgetSelection`. Se despliega automáticamente desde `main`. Último SUCCESS verificado antes de esta actualización del README: `1093bc8`, 2026-12-03 a las 04:42 Europe/Madrid (fusión del PR #2). El anterior, `7c4c684` a las 03:34 (PR #1), quedó reemplazado. |

No hay flujos de GitHub Actions en este repositorio. No se incluye badge de CI.

## Requisitos

- PHP >= 8.1, según `composer.json`. El sitio en vivo responde con `PHP/8.6.0`.
- `composer.json` no declara paquetes de terceros. El directorio `vendor/` está en `.gitignore`. No hace falta `composer install` para arrancar el sitio.

## Arranque local

Desde la raíz del repositorio:

```bash
php -S localhost:8000 router.php
```

Equivalente, según el script `start` de `composer.json` (`php -S 0.0.0.0:${PORT:-8000} router.php`):

```bash
composer start
```

En Windows, `start-server.ps1` arranca el mismo servidor en el puerto 8000 (`php -S localhost:8000 router.php`) y `stop-server.ps1` lo detiene. Ambos scripts hacen `Set-Location` a la ruta histórica `C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean`. Si el proyecto no está en esa carpeta, ejecutar `php -S localhost:8000 router.php` desde la raíz real del clon.

`router.php` sirve archivos estáticos (`/assets/*` desde `public/`, `/public/*`, y archivos físicos de la raíz como `sitemap.xml` y `robots.txt`) con el tipo MIME adecuado, y delega el resto en `index.php`.

## Estructura del repositorio

Raíz de `main`. El código del sitio es el de `1093bc8`; este README cambia solo en el commit de documentación. Una sola aplicación PHP: no hay `backend/` ni `frontend/`, y no se crean vacías. `router.php` e `index.php` sirven el sitio.

```
.
├── app/              # Controladores, repositorios y lógica de lectura
├── config/
├── data/             # Mundos, necesidades, gadgets y editorial
├── docs/             # Documentación interna (operations y system)
├── public/           # Assets públicos (CSS, imágenes)
├── storage/
├── templates/        # Plantillas de render
├── composer.json
├── index.php         # Enrutado de páginas
├── router.php        # Entrada del servidor PHP embebido
├── railway.json      # Comando de arranque en Railway
├── README.md
├── robots.txt
├── sitemap.xml
├── favicon.ico
├── start-server.ps1
└── stop-server.ps1
```

Rutas públicas principales, según `index.php` y `docs/system/02-ARQUITECTURA-DE-RUTAS.md`:

- `/` — inicio
- `/{world}` — mundo
- `/{world}/{need}` — necesidad
- Mundos declarados en `index.php`: `dolor-ergonomia`, `outdoor-supervivencia`, `viaje-tecnologia`, `entrenamiento-recuperacion`, `energia-autonomia`, `ia-robotica`
- Entradas de IA y robótica: `/ia-robotica`, `/hogar-activo`, `/robotica-util`, `/drones-y-makers`
- Páginas editoriales: `/metodo-riguroso`, `/fallos-reales`, `/claves-tecnicas`
- Páginas legales y de afiliación: `/aviso-legal`, `/politica-privacidad`, `/politica-cookies`, `/afiliacion-amazon`

## Despliegue

`railway.json` define el comando de producción:

```json
{
  "$schema": "https://railway.com/railway.schema.json",
  "deploy": {
    "startCommand": "php -S 0.0.0.0:$PORT router.php"
  }
}
```

La URL canónica del sitio es `https://gadgetselection.com/` (apex HTTPS). El despliegue activo está en el proyecto Railway `Gadgetselection_Project`, entorno `production`.

## Documentación

`docs/` es autoridad interna y no debe servirse como sitio público (regla anotada en `.gitignore`).

- `docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md` — instantánea operativa de mayo de 2026, con adendas posteriores en el mismo archivo. Conservar como histórico.
- `docs/operations/18-PLAN-DE-PRODUCCION-GITHUB-RAILWAY-NAMECHEAP.md` — plan de producción GitHub / Railway / Namecheap. Conservar como histórico.
- `docs/system/` — reglas de rutas, diccionario, estructura, criterio comercial y estándar de trabajo (fechadas el 2026-05-11).

## Sitemap

El `sitemap.xml` de `main` coincide con el servido en [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml): 51 URL `https://gadgetselection.com/...`, sin `http://` y sin `www`, cada una con `<lastmod>2026-12-03</lastmod>`. Las 51 `<loc>` no cambiaron, incluidas `https://gadgetselection.com/dolor-ergonomia` y `https://gadgetselection.com/entrenamiento-recuperacion/compresion-muscular`. `robots.txt` apunta a ese sitemap.
