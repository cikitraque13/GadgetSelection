PROYECTO: GadgetSelection
DOCUMENTO: ESTRUCTURA ACTUAL
VERSION: v3.0
ESTADO: vigente
ULTIMA_ACTUALIZACION: 2026-05-11
AUTORIDAD: estructural subordinada a docs/operations/17

NOTA DE ESTADO 2026-12-03 (Europe/Madrid)

Este documento es una instantanea del 2026-05-11. Se conserva como historico. El cuerpo no se reescribe.

Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean
Estado a esa hora (ya no vigente): codigo del sitio 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7. README en main 6716526762afefa1eabb66f823d3eaef256487ef. Railway production SUCCESS sobre 6716526 el 2026-12-03 a las 04:54 Europe/Madrid. El estado actual esta en la nota de autoridad ~08:05 de docs/operations/17 y en la de este archivo.

No hay backend separado ni frontend compilado. Es una sola aplicacion PHP. Entrada: router.php y index.php. Arranque: php -S ... router.php (railway.json y composer.json). No existen package.json, src/, api/, backend/ ni frontend/. No se crean esas carpetas vacias.

Raiz de main a esa hora, distinta de la «raiz esperada» de mayo (luego cambio; la lista actual esta en la nota de ~07:22 y en la de autoridad ~07:50):

    app/catalog, app/controllers, app/core, app/system
    config/app.php
    data/editorial, data/gadgets, data/needs, data/worlds
    docs/operations, docs/system
    public/assets (css, favicons, images), public/apple-touch-icon.png, public/favicon.ico, public/site.webmanifest, public/sw.js
    storage/.gitkeep
    templates/blocks, templates/layout, templates/pages
    .gitignore, composer.json, favicon.ico, index.php, railway.json, README.md, robots.txt, router.php, sitemap.xml, start-server.ps1, stop-server.ps1

No estan en main las carpetas assets-source ni scripts que lista la raiz esperada de mayo.

En ese momento, sin seguimiento en git y presentes en la carpeta local: labs/, preview/ y public/assets/favicons/favicon.ico. labs/ y preview/ se eliminaron del disco sobre las 05:56, con autorizacion explicita. Ya no estan en disco.

Los backups no van dentro del repositorio. La carpeta de backups es C:\Users\lucas\Desktop\GadgetSelection\Backups (un nivel por encima de GadgetSelection-clean). A las 04:51 se creo gold-freeze-2026-12-03.zip en esa carpeta (solo lectura, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934, 3702 entradas). Ese zip se elimino sobre las 07:16. El estado actual de Backups esta en la nota de autoridad ~08:05.

La URL canonica del sitio es https://gadgetselection.com/.

NOTA DE ESTADO 2026-12-03 ~05:50 (Europe/Madrid)

Adenda. El cuerpo historico no se reescribe.

- Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean
- main antes de este commit: 7a5c3c351801d04b5636cbf2b096b232732a91e4. Codigo del sitio 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7.
- Railway production SUCCESS sobre 7a5c3c3 el 2026-12-03 a las 04:58 Europe/Madrid, antes de este commit.
- Estructura de la raiz de main, sin cambios en este commit: app/ (catalog, controllers, core, system), config/, data/ (editorial, gadgets, needs, worlds), docs/ (operations, system), public/ (assets/css, assets/favicons, assets/images, y en la raiz de public apple-touch-icon.png, favicon.ico, site.webmanifest, sw.js), storage/.gitkeep, templates/ (blocks, layout, pages), .gitignore, composer.json, favicon.ico, index.php, railway.json, README.md, robots.txt, router.php, sitemap.xml, start-server.ps1, stop-server.ps1.
- Ese commit anadio /labs/ y /preview/ a .gitignore. En ese momento las carpetas seguian en disco, fuera de git. Se eliminaron del disco sobre las 05:56, con autorizacion explicita. public/assets/favicons/favicon.ico seguia entonces sin seguimiento y sin ignorar.
- No se ha movido ningun archivo del codigo que se sirve.
- Backups, fuera del repo, en ese momento: C:\Users\lucas\Desktop\GadgetSelection\Backups contenia solo gold-freeze-2026-12-03.zip (SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934). Las cuatro carpetas GOLD_FREEZE de septiembre de 2026 se eliminaron el 2026-12-03 con autorizacion explicita. El zip se elimino sobre las 07:16. Ver nota en docs/operations/17.
- app/system/Router.php y app/system/Response.php siguen en git con 0 bytes. config/app.php sigue sin ser cargado por ningun PHP. No se han borrado en este commit.
- Las imagenes de needs y gadgets en public/assets/images son .webp, no .png como indica el cuerpo de mayo. data/gadgets y public/assets/images/gadgets tienen la misma forma, incluidos los 21 JSON de ia-robotica.

============================================================
NOTA DE ESTADO 2026-12-03 ~05:56 (Europe/Madrid)
============================================================

Adenda posterior al commit 3a85cc2. El cuerpo historico no se reescribe.

- Commit previo en main: 3a85cc293150babf440f286d207342e76fb217c9 (solo .gitignore y notas en docs/). Railway production SUCCESS de ese commit, despliegue eae9048f, creado el 2026-12-03 a las 05:51 Europe/Madrid.
- Con autorizacion explicita se eliminaron del disco, fuera de git, las carpetas labs/ (43 archivos, incluida labs/decision-lab-v0) y preview/ (26 archivos). No estaban en ningun commit. Este commit quita /labs/ y /preview/ del .gitignore porque esas carpetas ya no existen.
- start-server.ps1 y stop-server.ps1 apuntan ahora a C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean. Antes apuntaban a C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean, que no existe. No se ha cambiado el puerto 8000 ni el arranque php -S localhost:8000 router.php.
- No se han borrado app/system/Router.php ni app/system/Response.php. Tienen 0 bytes y ningun PHP los carga, pero router.php sirve cualquier archivo fisico del repositorio, asi que borrarlas cambiaria esas URL de 200 a 404. No se ha tocado router.php ni index.php.
- No se ha movido ningun archivo de app/, data/, public/ ni templates/.
- En ese momento el zip gold-freeze-2026-12-03.zip seguia en Backups (SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934) y era el unico contenido de esa carpeta. Ese zip se elimino sobre las 07:16.
- Unica rama remota: refs/heads/main. Tags remotos: 0. Siguen refs/pull/1/head y refs/pull/2/head; no se han borrado. En el clon local siguen 13 tags y 16 ramas ademas de main; no se han borrado.
- Sigue sin seguimiento y sin ignorar: public/assets/favicons/favicon.ico. Es byte a byte igual a favicon.ico de la raiz y a public/favicon.ico. No se ha anadido ni borrado.

============================================================
NOTA DE ESTADO 2026-12-03 ~07:20 (Europe/Madrid)
============================================================

Adenda posterior a la nota de ~05:56. El cuerpo historico no se reescribe. Esta nota registro el estado de entonces; el estado actual lo gobierna la nota de autoridad ~08:05. Todo lo que sigue se comprobo el 2026-12-03 antes del commit que anadio esta nota, y ese commit solo cambio README.md y docs/.

Estructura real de main tras los cambios de hoy (verificada con git ls-files y el disco; 680 archivos en git, 0 sin seguimiento, 0 ignorados):

- Raiz: .gitignore, README.md, composer.json, index.php, railway.json, robots.txt, router.php, sitemap.xml, start-server.ps1, stop-server.ps1. Carpetas: app (catalog, controllers, core, system), config, data (editorial, gadgets, needs, worlds), docs (operations, system), public, storage (solo .gitkeep), templates (blocks, layout, pages). No hay favicon.ico en la raiz.
- public/ (325 archivos en git): apple-touch-icon.png, site.webmanifest, sw.js; assets/ con analytics.js, base.css, editorial.css, header-footer.css, home.css, landing.css, landing-variants.css, logo_gadgetselection_premium.webp, pwa.js, styles.css; assets/css/world-need.css; assets/favicons/ con 5 archivos (android-chrome-192x192.png, android-chrome-512x512.png, favicon-16x16.png, favicon-32x32.png, favicon.ico); assets/images/ con 306 imagenes (carousel 5, gadgets 252, ia-robotica 6, needs 43). No hay public/favicon.ico, ni favicon.ico en la raiz, ni public/assets/js.
- Corrige la lista de la nota de ~05:50: public/favicon.ico ya no existe (970cec5) y favicon.ico de la raiz paso a public/assets/favicons/favicon.ico (c0ec070).
- a458a1f45947a17a2ef25c4c787e4065505055fb (2026-12-03 06:52 Madrid): cierre de seguridad de router.php. SHA256 de router.php: 46411C2810717D9E1D2B83494940C68C702B08B728621ACBF21135BB47ED2F5F. Antes router.php servia cualquier archivo fisico del repositorio (el hallazgo "no corregido" de la nota de ~05:50). Ahora solo sirve: /favicon.ico (desde public/assets/favicons/favicon.ico); /assets/* y /public/* solo si el realpath queda dentro de public/ y la extension no es php, phtml ni phar; /sitemap.xml y /robots.txt de la raiz; el resto pasa a index.php. En vivo, /router.php, /index.php, /composer.json, /config/app.php, /app/**, /data/** (JSON y PHP), /docs/**, /README.md y los scripts .ps1 devuelven la pagina HTML 404, no el contenido del archivo. Las notas anteriores que dicen que borrar app/system/Router.php, app/system/Response.php o config/app.php cambiaria 200 a 404 quedan superadas: esas URL ya dan 404 desde a458a1f. Los tres archivos siguen en git.
- Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean. La ruta C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean (RAIZ ACTIVA del cuerpo de este documento) no existe; start-server.ps1 y stop-server.ps1 apuntan a la ruta real desde 300e5bf.
- Backups, fuera del repositorio, en ese momento contenia gold-freeze-2026-12-03.zip (321006816 bytes, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934), preview-gadgetselection-2-v0-2026-12-03.bundle (226108510 bytes, SHA256 936E5B4D2C1294018A0CE69A6BEDE69C9914CB1355EFF3E78333E3916D281DCC) y preview-gadgetselection-2-v0-tree-6c1f812.zip (26072777 bytes, SHA256 B0957EB1A086832211C5CD26F812CDF4D4A888877A5EE3BD28B7DC823603F689). Los dos ultimos archivaban la rama local preview/gadgetselection-2-v0, que ya se habia borrado. Esas copias se eliminaron sobre las 07:14 y el zip sobre las 07:16, con autorizacion explicita. Ya no existen. Ver docs/operations/17.
- Git local: una sola rama (main) y 0 tags; las 16 ramas y 13 tags locales se eliminaron hoy (lista en docs/operations/17). GitHub: unica rama remota main, 0 tags remotos, mas las refs ocultas refs/pull/1/head y refs/pull/2/head, que GitHub no deja borrar.

============================================================
NOTA DE ESTADO 2026-12-03 ~07:22 (Europe/Madrid)
============================================================

Adenda posterior a la nota de ~07:20 y al commit 5e61785. El cuerpo historico no se reescribe. Esta nota registro el estado de entonces (Backups ya vacia; sin labs/ ni preview/ en el repo); el estado actual lo gobierna la nota de autoridad ~08:05 del documento 17.

- Estructura verificada de GadgetSelection-clean: raiz con .gitignore, README.md, composer.json, index.php, railway.json, robots.txt, router.php, sitemap.xml, start-server.ps1, stop-server.ps1. Carpetas: app, config, data, docs, public, storage, templates. No hay Backups/, labs/ ni preview/ dentro del repositorio. La carpeta Backups esta un nivel por encima, C:\Users\lucas\Desktop\GadgetSelection\Backups. A esa hora estaba vacia.
- A esa hora Backups ya no contenia gold-freeze-2026-12-03.zip ni las copias de preview. Esos archivos se eliminaron el 2026-12-03 sobre las 07:14 y las 07:16 con autorizacion explicita. A esa hora el gold freeze quedaba pendiente de regenerar. A esa hora no se habia generado un zip nuevo.
- .gitignore incluye /labs/, /preview/ y /Backups/, ademas de storage/* con excepcion de storage/.gitkeep.
- No se ha tocado router.php ni index.php. No se ha borrado ningun archivo del repositorio: no habia residuos sueltos.
- Git local: solo main, 0 tags. GitHub: rama main, 0 tags, y las refs ocultas refs/pull/1/head y refs/pull/2/head, que GitHub no deja borrar.


============================================================
NOTA DE AUTORIDAD 2026-12-03 ~08:05 (Europe/Madrid)
============================================================

El estado operativo actual (git, entornos de GitHub, Railway, backups, web) esta en la nota de autoridad ~08:05 de docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md. Esta nota fija los hechos de estructura. El cuerpo de mayo no se reescribe. La nota ~07:50 de este archivo registro a las 07:47 HEAD e0656ac, Backups vacia, gold freeze pendiente y despliegue a6687f2d SUCCESS sobre e0656ac. Eso ya no es el estado actual.

- Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean. No hay labs/ ni preview/ ni Backups/ dentro del repositorio. La carpeta Backups esta un nivel por encima.
- Commit de estabilizacion 28f6f8ec80814acddcd568fbed79a682e6e4b479 (28f6f8e). Justo antes de este commit de alineacion, HEAD, origin/main y GitHub coincidian en 28f6f8e y el arbol de trabajo estaba limpio. Este commit de alineacion mueve main; no se afirma que main siga en 28f6f8e despues de el. Codigo del sitio: a458a1f. Local: solo main, 0 tags. GitHub: 1 Branch, 0 Tags, y las refs ocultas refs/pull/1/head y refs/pull/2/head; no se afirma que GitHub tenga solo main.
- Unico entorno de GitHub: Gadgetselection_Project / production.
- C:\Users\lucas\Desktop\GadgetSelection\Backups no esta vacia. Contiene gold-freeze-2026-12-03.zip (295766810 bytes, 3643 entradas, creado a las 07:58:14 Europe/Madrid). El gold freeze no esta pendiente. El zip no esta en el repositorio. El zip anterior se elimino sobre las 07:16.
- Railway, comprobado hacia las 08:01: despliegue d4251d83, SUCCESS, sobre 28f6f8e, creado a las 07:59 Madrid. El despliegue anterior a6687f2d figura como REMOVED. Este commit, al subirse a main, crea un despliegue nuevo; no se afirma que d4251d83 siga siendo el activo despues de ese push. El sitio responde HTTP 200.
- La raiz actual coincide con la lista verificada en la nota de ~07:22: no hay favicon.ico en la raiz ni public/favicon.ico; favicon.ico esta en public/assets/favicons/.


OBJETIVO

Registrar la estructura operativa actual del proyecto sin replicar todo el arbol de archivos.

La autoridad operativa viva esta en el documento 17.
Este documento resume la estructura funcional que debe respetarse.

RAIZ ACTIVA

    C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean

Raiz esperada:

    app
    assets-source
    config
    data
    docs
    public
    scripts
    storage
    templates
    .gitignore
    index.php
    router.php
    start-server.ps1
    stop-server.ps1

CARPETAS PRINCIPALES

app

    Contiene controladores, repositorios y logica de lectura.

data

    Contiene mundos, necesidades y gadgets.

public

    Contiene assets publicos, imagenes y CSS.

templates

    Contiene plantillas de render.

docs

    Contiene documentacion viva y operaciones.

storage

    No se usa como taller de importacion.
    No se usa para backups internos de trabajo.
    No manda sobre el sistema vivo.

DATOS

Mundos:

    data/worlds/{world}.json

Needs:

    data/needs/{world}/{need}.json

Gadgets:

    data/gadgets/{world}/{need}/{gadget-id}.json

IMAGENES

Heroes y tarjetas de indice:

    public/assets/images/needs/{world}/hero.png
    public/assets/images/needs/{world}/{need}.png

Gadgets:

    public/assets/images/gadgets/{world}/{need}/{gadget-id}.png

RENDER COMERCIAL

Flujo actual:

    URL /{world}/{need}
    -> NeedController
    -> GadgetRepository
    -> data/gadgets/{world}/{need}/*.json
    -> templates/pages/need.php
    -> cards comerciales

Archivos clave:

    app/catalog/GadgetRepository.php
    app/controllers/NeedController.php
    templates/pages/need.php
    public/assets/css/world-need.css

REGLA DE INTERVENCION

No tocar PHP si el problema es de datos.
No tocar CSS si el problema es de imagenes.
No tocar JSON si el problema es visual.
No usar storage como taller.
No crear backups dentro del proyecto.
No trabajar fuera de GadgetSelection-clean.

CIERRE

La estructura actual ya funciona.
El trabajo principal no es reconstruir la maquina.
El trabajo principal es alimentar el sistema con productos reales, imagenes limpias, JSON validado y localhost verde.