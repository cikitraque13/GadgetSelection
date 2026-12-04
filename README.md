# GadgetSelection

Gadgetselection es una web que organiza 252 gadgets en seis mundos pensados para necesidades reales: dolor y ergonomía, outdoor y supervivencia, viaje y tecnología, entrenamiento y recuperación, energía y autonomía e inteligencia artificial y robótica. Cada gadget tiene su ficha con reseña, comparativa y enlace directo de compra a Amazon.

Nuestro lema es analizar, clasificar, comparar y brindar las mejores soluciones dentro del ecosistema de Amazon.

Selección de gadgets por necesidades reales.

Sitio en producción: [https://gadgetselection.com/](https://gadgetselection.com/)

Aplicación PHP que organiza el catálogo por mundos (`/{world}`) y necesidades (`/{world}/{need}`), con fichas comerciales y salida a Amazon. La descripción procede de `composer.json` («GadgetSelection - seleccion de gadgets por necesidades reales») y de `docs/`.

## Estado del repositorio (2026-12-03, Europe/Madrid)

| Dato | Valor |
| --- | --- |
| Repositorio | [cikitraque13/GadgetSelection](https://github.com/cikitraque13/GadgetSelection) |
| `main` | Commit de estabilización `28f6f8ec80814acddcd568fbed79a682e6e4b479` (`28f6f8e`). Justo antes de este commit de alineación, HEAD, `origin/main` y GitHub coincidían en `28f6f8e` y el árbol de trabajo estaba limpio. Este commit de alineación (`docs: align canonical state after stabilization commit 28f6f8e`) mueve `main`; su hash no se escribe aquí porque no existe hasta después de crearlo. No se afirma que `main` siga en `28f6f8e` después de este commit. El código del sitio sigue siendo `a458a1f45947a17a2ef25c4c787e4065505055fb` (cierre de seguridad de `router.php`, 2026-12-03 06:52). |
| Ramas locales | Solo `main`. Las 16 ramas locales que había se eliminaron el 2026-12-03. |
| Ramas y refs en GitHub | La UI muestra 1 Branch y 0 Tags. La única rama remota es `main`. GitHub conserva además las refs ocultas de pull request `refs/pull/1/head` (`140fea0711e52ca97270af0c387c39554145804f`) y `refs/pull/2/head` (`41cdc354f4d9c019e5bea43486c1068ef41265be`). Se intentó borrarlas con `git push origin --delete` y GitHub respondió `! [remote rejected] … (deny updating a hidden ref)`. Los dos pull requests siguen fusionados. No se afirma que GitHub tenga solo `main`. |
| Tags | 0 en local (los 13 tags locales se eliminaron el 2026-12-03, todos estaban contenidos en `main`) y 0 en GitHub. |
| Entorno de GitHub | Settings > Environments lista solo `Gadgetselection_Project / production`. Los entornos `disciplined-wonder / preview` y `disciplined-wonder / production` se eliminaron el 2026-12-03 sobre las 07:34 y las 07:36 (Europe/Madrid). |
| Deployments | El lateral de la página del repo, observado a las 07:41 (Europe/Madrid), mostraba Deployments 12, una sola fila verde: `Gadgetselection_Project / production`. Observación de esa misma hora, no una explicación documentada por GitHub: la API pública seguía devolviendo 94 registros de entornos ya borrados. El contador de la página bajó por efecto de borrar esos entornos (94, luego 89, luego 12). No se reseteó a mano ni se borraron registros uno a uno. No se afirma que la API devuelva 12. |
| Backups | No está vacía. Contiene `C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip` (295.766.810 bytes, 3.643 entradas, creado el 2026-12-03 a las 07:58:14, Europe/Madrid). El gold freeze no está pendiente. El zip no está dentro del repositorio y no forma parte de ningún commit. El zip anterior se eliminó el 2026-12-03 sobre las 07:16, con autorización explícita. |
| Sitio | [https://gadgetselection.com/](https://gadgetselection.com/) responde HTTP 200 (comprobado por HTTPS el 2026-12-03 a las 08:05, Europe/Madrid). |
| Sitemap | [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml) (51 URL) |
| robots.txt | [https://gadgetselection.com/robots.txt](https://gadgetselection.com/robots.txt) |
| Despliegue | Railway, proyecto `Gadgetselection_Project`, entorno `production`, servicio `GadgetSelection`, que se despliega automáticamente desde `main`. Comprobado en solo lectura hacia las 08:01 (Europe/Madrid): despliegue `d4251d83-31bf-4672-b67b-6141abefc22e`, SUCCESS, commit `28f6f8e`, creado el 2026-12-03 a las 07:59 (Europe/Madrid). El despliegue anterior `a6687f2d-dfa6-4f3e-a245-c61eccda3217` (commit `e0656ac`, 07:23) figura como REMOVED. Este commit, al subirse a `main`, crea un despliegue nuevo; no se afirma que `d4251d83` siga siendo el activo después de ese push. El código servido sigue siendo el de `a458a1f`. |
| Base de datos | Ninguna. El sitio lee los JSON de `data/`. El servicio Postgres y su volumen `postgres-volume` de Railway se eliminaron el 2026-12-03 sobre las 07:05; el contenido del volumen no se inventarió antes de borrarlo. El resto de proyecto `Postgres-85045d7c-d21d-4a1d-aaf6-f83533335040` (mismo id `1dd5eb6e-8c6e-49e8-8dcb-adc480b41172`) se eliminó sobre las 07:09. Comprobado de nuevo hacia las 07:18: `list-services` muestra solo `GadgetSelection`, Online, 0 volúmenes. |

No hay flujos de GitHub Actions en este repositorio. No se incluye badge de CI.

## Estado 2026-12-04 (Europe/Madrid)

Añadido con autorización escrita de Lucas. Esta sección no reescribe la del 2026-12-03. Son lecturas distintas. No se suman. No se mezclan con Bestya Games.

| Dato | Valor |
| --- | --- |
| `main` antes de este cambio | `9af2c4fa9bcf566840352911ee26aebbe9104319` (`9af2c4f`), commit de documentación del 2026-12-03 08:10. Local y `origin/main` coincidían en ese commit. El código del sitio sigue siendo `a458a1f`. Este cambio toca solo `README.md`. Su hash no se escribe aquí porque no existe hasta después de crearlo. |
| Commits del 2026-12-03 | Quince, hora de Madrid, según `git log` leído el 2026-12-04 hacia las 06:00. No hay commits de Gadget Selection el 2026-12-04 hasta esta lectura. `03:31` `140fea0`; `03:32` `7c4c684`; `04:38` `41cdc35`; `04:41` `1093bc8`; `04:53` `6716526`; `04:57` `7a5c3c3`; `05:51` `3a85cc2`; `05:57` `300e5bf`; `06:13` `970cec5`; `06:19` `c0ec070`; `06:52` `a458a1f`; `07:14` `5e61785`; `07:22` `e0656ac`; `07:59` `28f6f8e`; `08:10` `9af2c4f`. |
| Search Console, informe Páginas | Propiedad `sc-domain:gadgetselection.com`. Interfaz, solo lectura, 2026-12-04 05:53, filtro Todas las páginas conocidas. Indexadas **34**. Sin indexar **21**. Última actualización **30/11/26**. El 21 es sin indexar, no indexadas. Este informe no recoge todavía el rastreo de la madrugada del 4-12. |
| Search Console, inspección URL a URL | API de solo lectura, 2026-12-04 05:44–05:45. De las nueve URL solicitadas el 4-12 hacia las 05:00, sin la del vegetable chopper, **6** están «Enviada e indexada», con canónica de Google igual a la propia URL: `/viaje-tecnologia/productividad-movil`, `/energia-autonomia/electricidad-12v-230v`, `/hogar-activo`, `/robotica-util`, `/dolor-ergonomia`, `/entrenamiento-recuperacion/compresion-muscular`. Siguen sin indexar **3**: `/politica-privacidad` y `/afiliacion-amazon` (excluida por noindex) y `http://gadgetselection.com/` (página con redirección). No se afirma que el informe Páginas haya pasado de 34 a 40. |
| Canónicas | Tras el rastreo de la madrugada del 4-12, Google elige la propia URL de `/dolor-ergonomia` y de `/entrenamiento-recuperacion/compresion-muscular`. Ya no elige `bharatmatka.com` ni `kenerateai.com`. El expediente quedó archivado. No se envió reconsideración. |
| Sitemap | [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml) leído en vivo el 2026-12-04 hacia las 05:45. HTTP 200. **51** URL únicas. `lastmod` 2026-12-03. SHA256 `32fc6da1ff72c021c51d9d029b5e74e30d0e5180e2fc7069358e53b032dae5ff`. No se regeneró, no se subió y no se volvió a enviar a Search Console el 4-12. |
| Rutina | «Reintento indexación Gadget Selection + canonicals», recreada el 2026-12-04 hacia las 05:51, activada. Cada hora en punto, hora de Madrid (`CRON_TZ=Europe/Madrid 0 * * * *`), timing exact. A las 06:03 todavía no constaba ninguna ejecución. No se afirma que haya solicitado ni indexado nada. No tiene ventana 4–31 de diciembre. Se borra sola cuando se hayan intentado todas las URL pendientes de este esfuerzo, con o sin confirmación. No toca la rutina de Bestya Games. |
| URL 404 | **No están saneadas.** No se editó código, no se creó redirección, no se restauró contenido y no se usó la herramienta de retirada de Search Console. La baja no está pedida. Las tres están fuera del sitemap de 51 URL, no están en `robots.txt` y no aparecen enlazadas en el HTML 404 de esas rutas. Sitio vivo: aplicación PHP en Railway, no WordPress. `index.php` lleva las rutas desconocidas a `pages/404`. |
| | `https://gadgetselection.com/blog/4-reasons-why-a-vegetable-chopper/` — vivo HTTP 404. Search Console API 2026-12-04 05:49: «No se ha encontrado (404)», último rastreo 2026-10-29 19:00:48 Madrid. Solicitar indexación el 4-12 a las 05:14, una vez, rechazado. Google seguía mostrándola en 404 a las 05:49. |
| | `https://gadgetselection.com/blog/kitchen-gadgets/` y `https://gadgetselection.com/5728-2/` — Search Console API 2026-12-04 05:49: «Google no reconoce esta URL». Sin rastreo. Google las anota como referencias de la del vegetable chopper. |
| Documento 11 | `docs/system/11-REGLA-DE-DECISION-COMERCIAL-Y-CLARIDAD.md` actualizado en local el 2026-12-04 a las 06:00:04. Se añadió una nota de estado del 4-12. El encabezado y el cuerpo desde Objetivo no se reescribieron. Copia previa, fuera del repositorio: `C:\Users\lucas\Desktop\GadgetSelection\Backups\Backups_doc11_20261204\`. Ese cambio no forma parte de este cambio de README. |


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

- `docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md` — estado operativo vivo (nota de autoridad 2026-12-03 ~07:50). El cuerpo de mayo de 2026 se conserva como histórico en el mismo archivo.
- `docs/operations/18-PLAN-DE-PRODUCCION-GITHUB-RAILWAY-NAMECHEAP.md` — plan de producción GitHub / Railway / Namecheap. Conservar como histórico.
- `docs/system/` — reglas de rutas, diccionario, estructura, criterio comercial y estándar de trabajo (fechadas el 2026-05-11).
- `docs/system/11-REGLA-DE-DECISION-COMERCIAL-Y-CLARIDAD.md` — el cuerpo sigue siendo la regla del 2026-05-11. En local, desde el 2026-12-04 06:00, lleva además una nota de estado de esa fecha. Ese cambio del documento 11 no está en este cambio de README.

## Sitemap

El `sitemap.xml` de `main` coincide con el servido en [https://gadgetselection.com/sitemap.xml](https://gadgetselection.com/sitemap.xml): 51 URL `https://gadgetselection.com/...`, sin `http://` y sin `www`, cada una con `<lastmod>2026-12-03</lastmod>`. Las 51 `<loc>` no cambiaron, incluidas `https://gadgetselection.com/dolor-ergonomia` y `https://gadgetselection.com/entrenamiento-recuperacion/compresion-muscular`. `robots.txt` apunta a ese sitemap.
