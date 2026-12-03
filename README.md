# GadgetSelection

Selección de gadgets por necesidades reales.

Sitio en producción: [https://gadgetselection.com/](https://gadgetselection.com/)

Aplicación PHP que organiza el catálogo por mundos (`/{world}`) y necesidades (`/{world}/{need}`), con fichas comerciales y salida a Amazon. La descripción procede de `composer.json` («GadgetSelection - seleccion de gadgets por necesidades reales») y de `docs/`.

## Estado del repositorio (2026-12-03, Europe/Madrid)

| Dato | Valor |
| --- | --- |
| Repositorio | [cikitraque13/GadgetSelection](https://github.com/cikitraque13/GadgetSelection) |
| Commit de código del sitio | `a458a1f45947a17a2ef25c4c787e4065505055fb` (cierre de seguridad de `router.php`, 2026-12-03 06:52). El commit de documentación `5e61785e63092007de90affcacb1fa042ff313d8` (07:14) solo cambió `README.md` y `docs/`. El commit que actualiza este README va después y solo cambia `README.md`, `docs/` y `.gitignore`. |
| Ramas locales | Solo `main`. Las 16 ramas locales que había se eliminaron el 2026-12-03 (15 sin commits fuera de `main`; `preview/gadgetselection-2-v0` se archivó en Backups y después se borró la rama y, sobre las 07:14, esas copias; ver «Rama preview»). |
| Ramas y refs en GitHub | La única rama remota es `main`. GitHub conserva además las refs ocultas de pull request `refs/pull/1/head` (`140fea0711e52ca97270af0c387c39554145804f`) y `refs/pull/2/head` (`41cdc354f4d9c019e5bea43486c1068ef41265be`). Se intentó borrarlas con `git push origin --delete` y GitHub respondió `! [remote rejected] … (deny updating a hidden ref)`. Los dos pull requests siguen fusionados. |
| Tags | 0 en local (los 13 tags locales se eliminaron el 2026-12-03, todos estaban contenidos en `main`) y 0 en GitHub. |
| Gold freeze | Pendiente de regenerar. No se ha generado un zip nuevo. El archivo `C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip` (321006816 bytes, SHA256 `8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934`, atributo de solo lectura) se eliminó el 2026-12-03 sobre las 07:16 (Europe/Madrid), con autorización explícita: se quitó el atributo de solo lectura y se borró el archivo. `C:\Users\lucas\Desktop\GadgetSelection\Backups` quedó vacía. No está en el repositorio. |
| Rama preview | La rama local `preview/gadgetselection-2-v0` (punta `6c1f812de08ee7e547e00849be112db562cb589d`, 6 commits del 2026-09-19 que no están en `main`) se borró el 2026-12-03 tras archivarla. Las copias `preview-gadgetselection-2-v0-2026-12-03.bundle` y `preview-gadgetselection-2-v0-tree-6c1f812.zip` se eliminaron de Backups sobre las 07:14 (Europe/Madrid), con autorización explícita. Esos archivos ya no existen. Los 6 commits siguen como objetos inalcanzables en el `.git` local; no se ha ejecutado `git gc`. **No fusionar en `main`**: su `railway.json` sustituye `php -S 0.0.0.0:$PORT router.php` por un build con `Dockerfile.preview` y `python preview/server.py`. |
| Sitio | [https://gadgetselection.com/](https://gadgetselection.com/) |
| Sitemap | [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml) (51 URL) |
| robots.txt | [https://gadgetselection.com/robots.txt](https://gadgetselection.com/robots.txt) |
| Despliegue | Railway, proyecto `Gadgetselection_Project`, entorno `production`, servicio `GadgetSelection`, que se despliega automáticamente desde `main`. Último despliegue verificado antes de esta actualización del README: `1145d6dd-da85-492c-9f2e-db40a9a32c7a`, SUCCESS, commit `5e61785`, creado el 2026-12-03 a las 07:14 (Europe/Madrid). El código servido sigue siendo el de `a458a1f`. |
| Base de datos | Ninguna. El sitio lee los JSON de `data/`. El servicio Postgres y su volumen `postgres-volume` de Railway se eliminaron el 2026-12-03 sobre las 07:05; el contenido del volumen no se inventarió antes de borrarlo. El resto de proyecto `Postgres-85045d7c-d21d-4a1d-aaf6-f83533335040` (mismo id `1dd5eb6e-8c6e-49e8-8dcb-adc480b41172`) se eliminó sobre las 07:09. Comprobado de nuevo hacia las 07:18: `list-services` muestra solo `GadgetSelection`, Online, 0 volúmenes. |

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

En Windows, `start-server.ps1` arranca el mismo servidor en el puerto 8000 (`php -S localhost:8000 router.php`) y `stop-server.ps1` lo detiene. Desde el commit `300e5bf` ambos scripts apuntan a la ruta real `C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean`. (Antes del 2026-12-03 este README citaba `C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean`; esa carpeta no existe.) Si el proyecto está en otra ruta, ejecutar `php -S localhost:8000 router.php` desde la raíz del clon.

Desde `a458a1f`, `router.php` solo sirve: `/favicon.ico` (desde `public/assets/favicons/favicon.ico`), `/assets/*` y `/public/*` (únicamente si el archivo real queda dentro de `public/` y su extensión no es `php`, `phtml` ni `phar`), y `/sitemap.xml` y `/robots.txt` de la raíz, con el tipo MIME adecuado. Todo lo demás pasa a `index.php`. Los archivos de código, datos y documentación (`router.php`, `index.php`, `app/`, `data/`, `docs/`, `README.md`, `composer.json`, scripts) devuelven la página 404 en el sitio en vivo, no su contenido. Antes de ese commit `router.php` servía cualquier archivo físico del repositorio. `/favicon.icon` y `/favicon.exe` no existen: el archivo es `.ico`.

## Estructura del repositorio

Raíz de `main` en `a458a1f` (680 archivos en git, 0 sin seguimiento, 0 ignorados). Una sola aplicación PHP: no hay `backend/` ni `frontend/`, y no se crean vacías. `router.php` e `index.php` sirven el sitio. No hay `favicon.ico` en la raíz.

```
.
├── app/              # Controladores, repositorios y lógica de lectura (catalog, controllers, core, system)
├── config/           # app.php (no lo carga ningún PHP)
├── data/             # Mundos, necesidades, gadgets y editorial (editorial, gadgets, needs, worlds)
├── docs/             # Documentación interna (operations y system)
├── public/           # Assets públicos
│   ├── apple-touch-icon.png
│   ├── site.webmanifest
│   ├── sw.js
│   └── assets/
│       ├── analytics.js, pwa.js
│       ├── base.css, header-footer.css, home.css, editorial.css,
│       │   landing.css, landing-variants.css, styles.css   # styles.css importa los demás
│       ├── logo_gadgetselection_premium.webp
│       ├── css/world-need.css
│       ├── favicons/                    # 5 archivos
│       │   ├── favicon.ico
│       │   ├── favicon-16x16.png
│       │   ├── favicon-32x32.png
│       │   ├── android-chrome-192x192.png
│       │   └── android-chrome-512x512.png
│       └── images/                      # 306 imágenes (279 .webp, 24 .jpg, 3 .png)
│           ├── carousel/ (5)
│           ├── gadgets/ (252)
│           ├── ia-robotica/ (6)
│           └── needs/ (43)
├── storage/          # solo .gitkeep
├── templates/        # Plantillas de render (blocks, layout, pages)
├── composer.json
├── index.php         # Enrutado de páginas
├── router.php        # Entrada del servidor PHP embebido
├── railway.json      # Comando de arranque en Railway
├── README.md
├── robots.txt
├── sitemap.xml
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

`docs/` es autoridad interna. Desde `a458a1f` el sitio en vivo ya no la sirve (devuelve 404), aunque `.gitignore` no la excluye de git.

- `docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md` — instantánea operativa de mayo de 2026, con adendas posteriores en el mismo archivo. Conservar como histórico.
- `docs/operations/18-PLAN-DE-PRODUCCION-GITHUB-RAILWAY-NAMECHEAP.md` — plan de producción GitHub / Railway / Namecheap. Conservar como histórico.
- `docs/system/` — reglas de rutas, diccionario, estructura, criterio comercial y estándar de trabajo (fechadas el 2026-05-11).

## Sitemap

El `sitemap.xml` de `main` coincide con el servido en [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml): 51 URL `https://gadgetselection.com/...`, sin `http://` y sin `www`, cada una con `<lastmod>2026-12-03</lastmod>`. Las 51 `<loc>` no cambiaron, incluidas `https://gadgetselection.com/dolor-ergonomia` y `https://gadgetselection.com/entrenamiento-recuperacion/compresion-muscular`. `robots.txt` apunta a ese sitemap.
