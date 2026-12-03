PROYECTO: GadgetSelection
DOCUMENTO: ESTRUCTURA ACTUAL
VERSION: v3.0
ESTADO: vigente
ULTIMA_ACTUALIZACION: 2026-05-11
AUTORIDAD: estructural subordinada a docs/operations/17

NOTA DE ESTADO 2026-12-03 (Europe/Madrid)

Este documento es una instantanea del 2026-05-11. Se conserva como historico. El cuerpo no se reescribe.

Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean
Commit: codigo del sitio 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7. README en main 6716526762afefa1eabb66f823d3eaef256487ef. Railway production SUCCESS sobre 6716526 el 2026-12-03 a las 04:54 Europe/Madrid. Esta nota se actualiza en un commit posterior.

No hay backend separado ni frontend compilado. Es una sola aplicacion PHP. Entrada: router.php y index.php. Arranque: php -S ... router.php (railway.json y composer.json). No existen package.json, src/, api/, backend/ ni frontend/. No se crean esas carpetas vacias.

Raiz real de main, distinta de la «raiz esperada» de mayo:

    app/catalog, app/controllers, app/core, app/system
    config/app.php
    data/editorial, data/gadgets, data/needs, data/worlds
    docs/operations, docs/system
    public/assets (css, favicons, images), public/apple-touch-icon.png, public/favicon.ico, public/site.webmanifest, public/sw.js
    storage/.gitkeep
    templates/blocks, templates/layout, templates/pages
    .gitignore, composer.json, favicon.ico, index.php, railway.json, README.md, robots.txt, router.php, sitemap.xml, start-server.ps1, stop-server.ps1

No estan en main las carpetas assets-source ni scripts que lista la raiz esperada de mayo.

Sin seguimiento en git, presentes en la carpeta local y no parte de main: labs/, preview/, public/assets/favicons/favicon.ico. No se mueven ni se borran.

Los backups no van dentro del repositorio. La carpeta de backups existente es C:\Users\lucas\Desktop\GadgetSelection\Backups (un nivel por encima de GadgetSelection-clean). Gold freeze 2026-12-03: C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip, solo lectura. SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934. 3702 entradas, creado el 2026-12-03 a las 04:51 Europe/Madrid. No es tag ni rama y no esta en el repositorio. Copia de la carpeta local en 1093bc8 mas las notas de docs/ y el README de entonces; no contiene 6716526 ni el commit de estas notas.

La URL canonica del sitio es https://gadgetselection.com/.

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