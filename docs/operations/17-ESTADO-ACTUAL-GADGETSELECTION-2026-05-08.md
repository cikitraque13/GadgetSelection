PROYECTO: GadgetSelection
DOCUMENTO: ESTADO ACTUAL GADGETSELECTION
VERSION: v1.4
ESTADO: activo
FECHA ORIGINAL: 2026-05-08
ULTIMA ACTUALIZACION: 2026-05-13
AUTORIDAD: operativa subordinada a docs/system

============================================================
NOTA DE ESTADO 2026-12-03 (Europe/Madrid)
============================================================

Este documento es una instantanea historica (cierre comercial de mayo de 2026, con adendas posteriores en el mismo archivo). El cuerpo no se reescribe. El campo ESTADO: activo y la formula de «estado real y vivo» ya no describen el repositorio ni el sitio actuales.

Estado comprobado esa manana del 2026-12-03 (ya no es el estado actual; ver nota de autoridad ~08:05):

- URL canonica: https://gadgetselection.com/
- Repositorio: cikitraque13/GadgetSelection
- A esa hora: unica rama remota main. Codigo del sitio en 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7 (fusion del PR #2; incluye lastmod 2026-12-03 en sitemap.xml). README actualizado en 6716526762afefa1eabb66f823d3eaef256487ef, solo documentacion. El estado actual de main, ramas y despliegue esta en la nota de autoridad ~08:05.
- Tags remotos: 0
- Despliegue Railway a esa hora: proyecto Gadgetselection_Project, entorno production, servicio GadgetSelection, SUCCESS sobre 6716526 a las 04:54 Europe/Madrid. El SUCCESS de 1093bc8 a las 04:42 habia quedado reemplazado. El sitio respondia 200. El despliegue actual esta en la nota de autoridad ~08:05.
- Sitemap: https://gadgetselection.com/sitemap.xml (51 URL, las mismas que main; cada una con lastmod 2026-12-03). No se alteran https://gadgetselection.com/dolor-ergonomia ni https://gadgetselection.com/entrenamiento-recuperacion/compresion-muscular.
- robots: https://gadgetselection.com/robots.txt
- Estructura: una sola aplicacion PHP servida por `php -S ... router.php`. No hay backend separado ni frontend compilado. No se crean carpetas backend/ ni frontend/. Ver nota en docs/system/08.
- Carpeta local activa: C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean
- El recuento de «5 mundos / 231 gadgets» corresponde a esta instantanea. En vivo, index.php y sitemap.xml incluyen ademas el mundo ia-robotica y las rutas /ia-robotica, /hogar-activo, /robotica-util y /drones-y-makers.
- La ruta C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean es un directorio de trabajo de 2026, no la autoridad del repositorio.
- A las 04:51 Europe/Madrid se creo C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip (solo lectura, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934, 3702 entradas; no era tag ni rama y no estaba en el repositorio; copia de la carpeta local en 1093bc8 mas las notas de docs/ y el README de entonces). Ese zip se elimino sobre las 07:16, con autorizacion explicita. El estado actual de Backups esta en la nota de autoridad ~08:05.

============================================================
NOTA DE ESTADO 2026-12-03 ~05:50 (Europe/Madrid)
============================================================

Adenda. El cuerpo historico no se reescribe. Esta nota actualiza la nota de estado anterior del mismo dia.

Comprobado:

- Repositorio: cikitraque13/GadgetSelection
- main local y origin/main antes de este commit: 7a5c3c351801d04b5636cbf2b096b232732a91e4
- Unica rama remota: refs/heads/main. Siguen existiendo las referencias de pull request, que no son ramas: refs/pull/1/head (140fea0711e52ca97270af0c387c39554145804f) y refs/pull/2/head (41cdc354f4d9c019e5bea43486c1068ef41265be). No se han borrado.
- Tags remotos: 0. En el clon local hay 13 tags, no empujados. No se han borrado.
- En el clon local hay ramas de trabajo y backup ademas de main. No se han borrado.
- Codigo del sitio (ultima fusion de codigo): 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7. Los commits posteriores en main, incluido 7a5c3c3, son documentacion.
- Despliegue Railway activo antes de este commit: proyecto Gadgetselection_Project, entorno production, servicio GadgetSelection. SUCCESS del commit 7a5c3c3, creado el 2026-12-03 a las 04:58 Europe/Madrid (despliegue 0faa8232). El SUCCESS de 6716526 a las 04:53 quedo en estado REMOVED.
- Ese commit no cambio PHP, plantillas, datos, public/, sitemap.xml ni robots.txt. Solo .gitignore y notas en docs/. En ese momento labs/ y preview/ no se borraron ni se movieron y no entraron en git; se eliminaron del disco sobre las 05:56, con autorizacion explicita.
- En ese momento el zip gold-freeze-2026-12-03.zip seguia en Backups (SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934, 321006816 bytes, comprobado entonces antes y despues del borrado de las carpetas de septiembre). Ese zip se elimino sobre las 07:16.
- El 2026-12-03, con autorizacion explicita, se eliminaron de Backups cuatro copias completas locales, fuera del repositorio: GadgetSelection_GOLD_FREEZE_2026-09-29 (3179 archivos), GadgetSelection_GOLD_FREEZE_PRE_SEARCH_CONSOLE_2026-09-29 (3252), GadgetSelection_GOLD_FREEZE_POST_CATALOG_MIGRATION_2026-09-29 (3235) y GadgetSelection_GOLD_FREEZE_POST_ANALYTICS_2026-09-30 (3272). En ese momento Backups quedo solo con el zip del 2026-12-03, que se elimino sobre las 07:16.
- En ese momento labs/ y preview/ quedaron sin seguimiento e ignoradas. public/assets/favicons/favicon.ico seguia entonces sin seguimiento y sin ignorar. Esas carpetas se eliminaron del disco sobre las 05:56.
- Hallazgo no corregido en este commit: router.php sirve cualquier archivo fisico del repositorio. En vivo responden 200, entre otros, /docs/..., /README.md, /composer.json, /app/system/View.php y /config/app.php. No se ha cambiado router.php.
- start-server.ps1 y stop-server.ps1 siguen apuntando a C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean, que no existe. No se han modificado. La carpeta activa es C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean.
- Catalogo en data/: 5 JSON en data/worlds, 38 JSON en data/needs, 252 JSON en data/gadgets (21 de ellos en ia-robotica). No hay data/worlds/ia-robotica.json ni data/needs/ia-robotica. Cada JSON de gadget tiene su imagen y no sobra ninguna imagen.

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

Cambios en main hoy, posteriores a 300e5bf:

- 970cec5 (06:13): se borraron public/favicon.ico, public/assets/favicons/favicon-48x48.png y public/assets/logo_gadgetselection_premium.png (no estaban referenciados).
- c0ec070 (06:19): favicon.ico de la raiz movido a public/assets/favicons/favicon.ico. router.php sirve /favicon.ico desde esa ruta y templates/layout/main.php L24 apunta a /public/assets/favicons/favicon.ico. La raiz ya no tiene favicon.ico. El archivo es .ico: /favicon.icon y /favicon.exe no existen (404).
- a458a1f45947a17a2ef25c4c787e4065505055fb (2026-12-03 06:52 Madrid): cierre de seguridad de router.php. SHA256 de router.php: 46411C2810717D9E1D2B83494940C68C702B08B728621ACBF21135BB47ED2F5F. Antes router.php servia cualquier archivo fisico del repositorio (el hallazgo "no corregido" de la nota de ~05:50). Ahora solo sirve: /favicon.ico (desde public/assets/favicons/favicon.ico); /assets/* y /public/* solo si el realpath queda dentro de public/ y la extension no es php, phtml ni phar; /sitemap.xml y /robots.txt de la raiz; el resto pasa a index.php. En vivo, /router.php, /index.php, /composer.json, /config/app.php, /app/**, /data/** (JSON y PHP), /docs/**, /README.md y los scripts .ps1 devuelven la pagina HTML 404, no el contenido del archivo. Las notas anteriores que dicen que borrar app/system/Router.php, app/system/Response.php o config/app.php cambiaria 200 a 404 quedan superadas: esas URL ya dan 404 desde a458a1f. Los tres archivos siguen en git.
- Despliegue Railway de a458a1f: 9cb0dc64-86c6-4c57-87fc-5001feb48cdf, SUCCESS, creado el 2026-12-03 a las 06:53 Madrid (05:53 UTC).
- Las notas de ~05:50 y ~05:56 que dicen "public/assets/favicons/favicon.ico sin seguimiento" o "igual a favicon.ico de la raiz y a public/favicon.ico" describen un estado anterior: hoy ese archivo esta en git y los otros dos ya no existen.

Estructura de public tal como esta en disco y en git:

- public/ (325 archivos en git): apple-touch-icon.png, site.webmanifest, sw.js; assets/ con analytics.js, base.css, editorial.css, header-footer.css, home.css, landing.css, landing-variants.css, logo_gadgetselection_premium.webp, pwa.js, styles.css; assets/css/world-need.css; assets/favicons/ con 5 archivos (android-chrome-192x192.png, android-chrome-512x512.png, favicon-16x16.png, favicon-32x32.png, favicon.ico); assets/images/ con 306 imagenes (carousel 5, gadgets 252, ia-robotica 6, needs 43). No hay public/favicon.ico, ni favicon.ico en la raiz, ni public/assets/js.

Limpieza local de git, hecha el 2026-12-03 (sobre las 07:11 Madrid):

- Rama preview/gadgetselection-2-v0 (punta 6c1f812de08ee7e547e00849be112db562cb589d, 6 commits que no estaban en main: d9e1d3af60a41e7263317d7f68ea07470faab934 freeze Knowledge Core V0 baseline; a70599a68ed62d6b499852e4e8ba0594f9f2f836 build GadgetSelection 2.0 preview v0; 31ca898963208780b6bea061a444be260855bb0c exclude Python runtime artifacts; 7b8d6503714482c253239fb3cdb0c1a847c0d0f3 use isolated Python image for preview; fae9a7e064648160fcbd985dc041c52bad16b3de prove preview database is read only; 6c1f812de08ee7e547e00849be112db562cb589d add preview journey deep links). Se archivo fuera del repositorio, en C:\Users\lucas\Desktop\GadgetSelection\Backups\preview-gadgetselection-2-v0-2026-12-03.bundle (226108510 bytes, SHA256 936E5B4D2C1294018A0CE69A6BEDE69C9914CB1355EFF3E78333E3916D281DCC; git bundle verify correcto, historia completa, 48 commits, incluye el merge-base 73c5cc6ecef8d1a373fc35d6b172b76ce092a3e2) y preview-gadgetselection-2-v0-tree-6c1f812.zip (26072777 bytes, SHA256 B0957EB1A086832211C5CD26F812CDF4D4A888877A5EE3BD28B7DC823603F689; git archive del arbol en 6c1f812). Despues se borro la rama local. NO debe fusionarse en main: su railway.json sustituye el arranque PHP (php -S 0.0.0.0:$PORT router.php) por un build con Dockerfile.preview y python preview/server.py, lo que tumbaria el sitio. Las copias en Backups se eliminaron sobre las 07:14, con autorizacion explicita; ya no existen.
- Ramas locales eliminadas (todas con 0 commits fuera de main): backup/gold-final-ia-robotica-01 (581e93d); backup/gold-freeze-ia-robotica-pre (542c660); backup/gold-mobile-validated-pre-saneo-01 (ee461a3); backup/gold-post-saneo-final-03 (a7e5971); backup/gold-post-saneo-mobile-validated-02 (d74eff4); backup/gold-pre-saneo-01 (0e52129); backup/ia-robotica-checkpoint-01 (8fce55f); backup/ia-robotica-complete-pre-final-01 (80824f7); backup/ia-robotica-full-integration-01 (05b8745); backup/ia-robotica-hogar-activo-complete-01 (1b70b82); backup/ia-robotica-home-integration-01 (f844d6c); backup/ia-robotica-home-integration-02 (21e0461); backup/ia-robotica-robotica-util-complete-01 (c30e477); docs/readme-sitemap-2026-12-03 (41cdc35); feature/ia-robotica (581e93d).
- Tags locales eliminados (todos contenidos en main; SHA del commit al que apuntaban): GOLD-FINAL-IA-ROBOTICA-01 (581e93d); GOLD-FREEZE-IA-ROBOTICA-PRE (542c660); GOLD-MOBILE-VALIDATED-PRE-SANEO-01 (ee461a3); GOLD-POST-SANEO-FINAL-03 (a7e5971); GOLD-POST-SANEO-MOBILE-VALIDATED-02 (d74eff4); GOLD-PRE-SANEO-01 (0e52129); IA-ROBOTICA-CHECKPOINT-01 (8fce55f); IA-ROBOTICA-COMPLETE-PRE-FINAL-01 (80824f7); IA-ROBOTICA-FULL-INTEGRATION-01 (05b8745); IA-ROBOTICA-HOGAR-ACTIVO-COMPLETE-01 (1b70b82); IA-ROBOTICA-HOME-INTEGRATION-01 (f844d6c); IA-ROBOTICA-HOME-INTEGRATION-02 (21e0461); IA-ROBOTICA-ROBOTICA-UTIL-COMPLETE-01 (c30e477).
- En ese momento, en local: una sola rama (main) y 0 tags. HEAD era a458a1f hasta el commit de documentacion de aquella nota.
- GitHub: se intento git push origin --delete refs/pull/1/head y refs/pull/2/head. GitHub las rechazo: "! [remote rejected] refs/pull/1/head (deny updating a hidden ref)" y lo mismo con refs/pull/2/head. git ls-remote origin tras el intento: HEAD y refs/heads/main = a458a1f45947a17a2ef25c4c787e4065505055fb; refs/pull/1/head = 140fea0711e52ca97270af0c387c39554145804f; refs/pull/2/head = 41cdc354f4d9c019e5bea43486c1068ef41265be. Tags remotos: 0. La unica rama remota es main, pero GitHub conserva esas dos refs ocultas de pull request; no hay forma de borrarlas con push. Los pull requests siguen fusionados y no se han tocado.
- En ese momento el zip gold-freeze-2026-12-03.zip seguia en Backups (321006816 bytes, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934, comprobado entonces antes y despues de escribir en Backups), junto con los dos archivos del archivo de la rama preview. No se descomprimio. Las copias de preview se eliminaron sobre las 07:14 y el zip sobre las 07:16.

Railway (proyecto Gadgetselection_Project, entorno production):

- El 2026-12-03 sobre las 07:05 Madrid se eliminaron de production el servicio Postgres 1dd5eb6e-8c6e-49e8-8dcb-adc480b41172 (imagen postgres-ssl:18) y su volumen postgres-volume b629df17-ef3b-4d34-aee8-faca67d86d56 (5000 MB). Antes se comprobo que el sitio PHP no usa Postgres: el catalogo lee los JSON de data/, composer.json solo pide php >=8.1 y las variables del servicio GadgetSelection eran solo RAILWAY_*. El contenido del volumen NO se inventario antes de borrarlo.
- Comprobacion de solo lectura (list-services y describe-environment): el proyecto tiene un unico servicio, GadgetSelection (f341e876-4433-4a33-b555-e393ef51520f), SUCCESS, despliegue 9cb0dc64, 1 replica en us-west2, 0 volumenes, 0 buckets, sin variables compartidas y sin cambios en cola.

============================================================
NOTA DE ESTADO 2026-12-03 ~07:22 (Europe/Madrid)
============================================================

Adenda posterior a la nota de limpieza de ~07:11 y al commit 5e61785. El cuerpo historico no se reescribe. Esta nota registro el estado de entonces; el estado actual lo gobierna la nota de autoridad ~08:05.

Comprobado el 2026-12-03:

- La rama local preview/gadgetselection-2-v0 ya no existe. Las copias en Backups (preview-gadgetselection-2-v0-2026-12-03.bundle y preview-gadgetselection-2-v0-tree-6c1f812.zip) se eliminaron sobre las 07:14, con autorizacion explicita. Esos archivos ya no existen.
- El zip gold-freeze-2026-12-03.zip se elimino de Backups sobre las 07:16, con autorizacion explicita. Tenia atributo de solo lectura; se quito ese atributo y se borro el archivo. SHA256 comprobado justo antes de borrarlo: 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934. 321006816 bytes. No se descomprimio. A esa hora no se habia generado un zip nuevo. El gold freeze quedaba pendiente de regenerar al cierre.
- A esa hora C:\Users\lucas\Desktop\GadgetSelection\Backups quedaba vacia (0 archivos). No se ha borrado la carpeta. No se ha tocado Analytics ni C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean.zip.
- Git local a esa hora: una sola rama (main) y 0 tags. El HEAD previo al commit e0656ac (el que anadio esta nota de ~07:22) era 5e61785e63092007de90affcacb1fa042ff313d8. El HEAD que consigno la nota de autoridad ~07:50 era e0656ac. Codigo del sitio: a458a1f45947a17a2ef25c4c787e4065505055fb. router.php SHA256 46411C2810717D9E1D2B83494940C68C702B08B728621ACBF21135BB47ED2F5F. index.php no se ha tocado.
- GitHub, git ls-remote origin a esa hora: HEAD y refs/heads/main = 5e61785e63092007de90affcacb1fa042ff313d8; refs/pull/1/head = 140fea0711e52ca97270af0c387c39554145804f; refs/pull/2/head = 41cdc354f4d9c019e5bea43486c1068ef41265be; 0 tags. La UI mostraba 1 Branch y 0 Tags; esas dos refs ocultas seguian existiendo. El intento de borrarlas habia sido rechazado (deny updating a hidden ref). El ls-remote actual esta en la nota de autoridad ~08:05.
- Los 6 commits de la rama preview siguen como objetos inalcanzables en el .git local (6c1f812de08ee7e547e00849be112db562cb589d y los cinco anteriores). No se ha ejecutado git gc.
- Disco del repositorio: 0 archivos sin seguimiento, 0 ignorados, ninguna carpeta labs/, preview/ ni Backups/ dentro de GadgetSelection-clean. No habia archivos sueltos de basura que borrar. No se ha borrado ningun archivo del repositorio en esta adenda.
- .gitignore vuelve a incluir /labs/, /preview/ y /Backups/ para que no se versionen si reaparecen. storage/* sigue ignorado salvo storage/.gitkeep, que ya estaba.
- Railway, proyecto Gadgetselection_Project, production: un unico servicio, GadgetSelection, Online. El resto Postgres-85045d7c-d21d-4a1d-aaf6-f83533335040 se elimino sobre las 07:09. El despliegue activo justo antes del commit e0656ac era 1145d6dd-da85-492c-9f2e-db40a9a32c7a, entonces SUCCESS, commit 5e61785, creado a las 07:14 Madrid. El despliegue actual esta en la nota de autoridad ~08:05. 0 volumenes. Bestya no se ha tocado.


============================================================
NOTA DE AUTORIDAD 2026-12-03 ~07:50 (Europe/Madrid)
============================================================

Esta nota registro el estado verificado a las 07:47, antes del commit 28f6f8e y antes del gold freeze de las 07:58. Ya no gobierna el estado actual; lo gobierna la nota de autoridad ~08:05. Las notas anteriores del 2026-12-03 en este archivo se conservan como registro horario en pasado. El cuerpo historico de mayo (desde OBJETIVO) no se reescribe.

Estado verificado el 2026-12-03 a las 07:47 (Europe/Madrid), inmediatamente antes de escribir esta nota:

- URL canonica: https://gadgetselection.com/. Responde HTTP 200 (comprobado por HTTPS).
- Repositorio: cikitraque13/GadgetSelection
- A esa hora HEAD y origin/main eran e0656acfa1d7604a4bb9c1e0bb6d61d63825a0d3. Codigo del sitio: a458a1f45947a17a2ef25c4c787e4065505055fb (cierre de seguridad de router.php).
- Git local: una sola rama (main) y 0 tags.
- A esa hora, git ls-remote origin: HEAD y refs/heads/main = e0656acfa1d7604a4bb9c1e0bb6d61d63825a0d3; refs/pull/1/head = 140fea0711e52ca97270af0c387c39554145804f; refs/pull/2/head = 41cdc354f4d9c019e5bea43486c1068ef41265be; 0 tags. La UI de GitHub muestra 1 Branch y 0 Tags. Las dos refs ocultas de pull request siguen; git push origin --delete fue rechazado (deny updating a hidden ref). No se afirma que GitHub tenga solo main.
- Entornos de GitHub: Settings > Environments lista solo Gadgetselection_Project / production (id 29378114243). disciplined-wonder / preview (id 22270837140) se elimino sobre las 07:34. disciplined-wonder / production (id 15305834658) se elimino sobre las 07:36, tras comprobar que el boton de confirmar apuntaba a .../environments/15305834658. Esos nombres existieron solo como entornos de GitHub. No hay ningun proyecto Railway llamado disciplined-wonder. Railway es el proyecto Gadgetselection_Project, entorno production (fa2ab360-2624-4aef-850b-63d713f38b97), servicio GadgetSelection (f341e876-4433-4a33-b555-e393ef51520f).
- Contador de la pagina del repo (observado a las 07:41): el lateral mostraba Deployments 12, una sola fila verde, Gadgetselection_Project / production, de hacia 17 minutos (sobre e0656ac). No se afirma que la API devuelva 12.
- Observacion de las 07:41, no una explicacion documentada por GitHub: GET /repos/cikitraque13/GadgetSelection/deployments seguia devolviendo 94 registros: 12 de Gadgetselection_Project / production (ultimo id 8248347789, sha e0656ac, 2026-12-03T06:23:12Z = 07:23 Madrid); 77 a nombre de disciplined-wonder / production (ultimo id 6754638809, sha 85e615d, 2026-09-30); 5 a nombre de disciplined-wonder / preview (ultimo id 6536114494, sha 6c1f812, 2026-09-19). El contador de la pagina bajo por efecto de borrar los entornos (94, luego 89 al borrar preview, luego 12 al borrar production). No se borraron registros uno a uno. No se reseteo el contador a mano. La API sigue listando registros de los entornos borrados.
- A esa hora C:\Users\lucas\Desktop\GadgetSelection\Backups estaba vacia. El zip gold-freeze-2026-12-03.zip se habia eliminado sobre las 07:16, con autorizacion explicita. A esa hora el gold freeze nuevo quedaba pendiente; no se habia generado.
- Railway, proyecto Gadgetselection_Project (32086e73-04db-4405-b42b-7d830ab10678), entorno production, servicio GadgetSelection. A esa hora el despliegue activo, comprobado en solo lectura, era a6687f2d-dfa6-4f3e-a245-c61eccda3217, SUCCESS, commit e0656ac, creado 2026-12-03T06:23:09Z = 07:23 Madrid. El despliegue 1145d6dd-da85-492c-9f2e-db40a9a32c7a (commit 5e61785, 07:14 Madrid) ya no era el activo; figuraba como REMOVED.
- No hay carpetas labs/ ni preview/ dentro de GadgetSelection-clean (ya verificado a las 07:22).
- Listado a esa hora de C:\Users\lucas\Desktop\GadgetSelection: Backups (entonces vacia), GadgetSelection-clean y GadgetSelection-clean.zip (22/09/2026). No se ha tocado ese zip hermano.
- Los 6 commits inalcanzables de la antigua rama preview siguen en el .git local. No se ha ejecutado git gc. No fusionar ese railway.json de preview en main.


============================================================
NOTA DE AUTORIDAD 2026-12-03 ~08:05 (Europe/Madrid)
============================================================

Esta nota gobierna el estado actual. La nota de autoridad ~07:50 deja de gobernar; se conserva como registro del estado verificado a las 07:47, antes del commit 28f6f8e y antes del gold freeze de las 07:58. Las notas anteriores del 2026-12-03 se conservan como registro horario en pasado. El cuerpo historico de mayo (desde OBJETIVO) no se reescribe.

Estado verificado el 2026-12-03 hacia las 08:05 (Europe/Madrid), inmediatamente antes de crear este commit de alineacion:

- URL canonica: https://gadgetselection.com/. Responde HTTP 200 (comprobado por HTTPS a las 08:05).
- Repositorio: cikitraque13/GadgetSelection
- Commit de estabilizacion: 28f6f8ec80814acddcd568fbed79a682e6e4b479 (28f6f8e), mensaje "docs: record 2026-12-03 stabilization session". Justo antes de este commit de alineacion, HEAD, origin/main y GitHub (API y ls-remote) coincidian en 28f6f8e y el arbol de trabajo estaba limpio. Este commit de alineacion, mensaje "docs: align canonical state after stabilization commit 28f6f8e", mueve main. Su hash no se escribe aqui porque no existe hasta despues de crearlo. No se afirma que main siga en 28f6f8e despues de este commit.
- Codigo del sitio: a458a1f45947a17a2ef25c4c787e4065505055fb (cierre de seguridad de router.php). Este commit no cambia el codigo del sitio.
- Git local: una sola rama (main) y 0 tags.
- GitHub, git ls-remote origin justo antes de este commit: HEAD y refs/heads/main = 28f6f8ec80814acddcd568fbed79a682e6e4b479; refs/pull/1/head = 140fea0711e52ca97270af0c387c39554145804f; refs/pull/2/head = 41cdc354f4d9c019e5bea43486c1068ef41265be; 0 tags. La UI de GitHub mostraba 1 Branch y 0 Tags. Las dos refs ocultas de pull request siguen; git push origin --delete fue rechazado (deny updating a hidden ref). No se afirma que GitHub tenga solo main.
- Entornos de GitHub: Settings > Environments lista solo Gadgetselection_Project / production (id 29378114243). disciplined-wonder / preview (id 22270837140) se elimino sobre las 07:34. disciplined-wonder / production (id 15305834658) se elimino sobre las 07:36. Esos nombres existieron solo como entornos de GitHub. No hay ningun proyecto Railway llamado disciplined-wonder. Railway es el proyecto Gadgetselection_Project (32086e73-04db-4405-b42b-7d830ab10678), entorno production (fa2ab360-2624-4aef-850b-63d713f38b97), servicio GadgetSelection (f341e876-4433-4a33-b555-e393ef51520f).
- Contador de la pagina del repo: observacion de las 07:41, no una comprobacion posterior. El lateral mostraba Deployments 12, una sola fila verde, Gadgetselection_Project / production. Observacion de esa misma hora, no una explicacion documentada por GitHub: GET /repos/cikitraque13/GadgetSelection/deployments seguia devolviendo 94 registros (12 de Gadgetselection_Project / production, ultimo id 8248347789, sha e0656ac, 07:23 Madrid; 77 a nombre de disciplined-wonder / production; 5 a nombre de disciplined-wonder / preview). El contador de la pagina bajo por efecto de borrar los entornos (94, luego 89, luego 12). No se borraron registros uno a uno. No se reseteo el contador a mano. No se afirma que la API devuelva 12. No se ha vuelto a contar despues del push de 28f6f8e; no se afirma que la pagina siga en 12 ni que la API siga en 94.
- Backups: C:\Users\lucas\Desktop\GadgetSelection\Backups no esta vacia. Contiene gold-freeze-2026-12-03.zip (295766810 bytes, 3643 entradas, creado el 2026-12-03 a las 07:58:14 Europe/Madrid). El gold freeze no esta pendiente. El zip no esta dentro del repositorio y no forma parte de ningun commit. El zip anterior (321006816 bytes, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934) se elimino sobre las 07:16, con autorizacion explicita. No se ha descomprimido. No se ha tocado Backups al escribir esta nota. El zip hermano C:\Users\lucas\Desktop\GadgetSelection\GadgetSelection-clean.zip no se ha tocado.
- Listado de C:\Users\lucas\Desktop\GadgetSelection comprobado a las 08:05: Backups (con ese zip), GadgetSelection-clean y GadgetSelection-clean.zip (22/09/2026).
- Railway, comprobado en solo lectura hacia las 08:01 (Europe/Madrid): despliegue d4251d83-31bf-4672-b67b-6141abefc22e, SUCCESS, commit 28f6f8e, creado 2026-12-03T06:59:19Z = 07:59 Madrid, SUCCESS a las 07:59:42 Madrid. El despliegue anterior a6687f2d-dfa6-4f3e-a245-c61eccda3217 (commit e0656ac, 07:23 Madrid) figura como REMOVED. El despliegue 1145d6dd-da85-492c-9f2e-db40a9a32c7a sigue como REMOVED. Este commit, al subirse a main, crea un despliegue nuevo. No se afirma que d4251d83 siga siendo el activo despues de ese push.
- No hay carpetas labs/ ni preview/ dentro de GadgetSelection-clean.
- Los 6 commits inalcanzables de la antigua rama preview siguen en el .git local. No se ha ejecutado git gc. No fusionar ese railway.json de preview en main.

============================================================
OBJETIVO
============================================================

Registrar el estado real y vivo del proyecto GadgetSelection tras:

- limpieza y migracion a GadgetSelection-clean
- reconstruccion visual por mundos
- implementacion comercial completa de los cinco mundos activos
- saneamiento documental
- eliminacion del sistema antiguo de asistentes
- creacion del plan de produccion
- alineacion de paginas editoriales de confianza
- redisenyo completo del mundo energia-autonomia
- cierre comercial de energia-autonomia con 45 gadgets reales
- validacion final sin BOM, sin mojibake y sin descuadres
- correccion del 404 del header en la ruta antigua /energia-autonomia/powerbanks

Este documento no sustituye docs/system.
Este documento no modifica doctrina.
Este documento registra el estado operativo vivo para evitar perdida de contexto, duplicidad de carpetas, errores de fase, contaminacion por legacy y reintroduccion de flujos obsoletos.

GadgetSelection ya no esta en fase principal de carga de catalogo.
GadgetSelection entra en fase de preparacion de produccion, legal, auditoria y despliegue.

============================================================
CARPETA ACTIVA
============================================================

La carpeta activa del proyecto es:

    C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean

Regla absoluta:

    Solo se trabaja sobre GadgetSelection-clean.
    No tocar carpetas antiguas.
    No tocar copias externas.
    No usar storage como taller de importacion.
    No crear backups dentro del proyecto.
    No tocar motor, PHP o CSS si el problema es de datos, imagenes, naming o catalogo.
    No tocar varias capas a la vez.
    No hacer cambios a ciegas.
    Antes de modificar un archivo, se audita y se lee.

La raiz operativa esperada es:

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

============================================================
ARQUITECTURA ACTUAL
============================================================

La navegacion visible se organiza asi:

    Home
    -> Mundo
    -> Need / indice visual
    -> Lista de gadgets
    -> Ficha de gadget

Equivalencias operativas:

    world = mundo principal
    need = necesidad / entrada del indice
    gadget = producto o solucion concreta
    ranking = orden de recomendacion

El sistema actual no se organiza como ecommerce generico por categorias sueltas.

Se organiza por:

    problemas reales
    situaciones de uso
    necesidades concretas
    decisiones comerciales claras

Objetivo comercial activo:

    problema -> gadgets -> decision -> Amazon

============================================================
MUNDOS ACTIVOS Y ESTADO GLOBAL
============================================================

Mundos activos:

    1. dolor-ergonomia
    2. outdoor-supervivencia
    3. viaje-tecnologia
    4. entrenamiento-recuperacion
    5. energia-autonomia

Mundos visuales cerrados:

    dolor-ergonomia
    outdoor-supervivencia
    viaje-tecnologia
    entrenamiento-recuperacion
    energia-autonomia

Mundos comerciales completos:

    dolor-ergonomia
    outdoor-supervivencia
    viaje-tecnologia
    entrenamiento-recuperacion
    energia-autonomia

Mundos comerciales pendientes:

    ninguno

Totales comerciales finales actuales:

    dolor-ergonomia -> 40 gadgets reales
    outdoor-supervivencia -> 52 gadgets reales
    viaje-tecnologia -> 48 gadgets reales
    entrenamiento-recuperacion -> 46 gadgets reales
    energia-autonomia -> 45 gadgets reales

Total global actualizado:

    231 gadgets reales
    231 JSON individuales
    231 imagenes organizadas
    231 enlaces Amazon
    231 cards comerciales funcionando

============================================================
REGLA DE IMAGENES
============================================================

Imagenes de heroes e indices de mundos:

    public/assets/images/needs/{world}/hero.png
    public/assets/images/needs/{world}/{need}.png

La carpeta public/assets/images/needs/ es la autoridad visual actual para:

    heroes de mundo
    tarjetas de indices

Imagenes de gadgets:

    public/assets/images/gadgets/{world}/{need}/{gadget-id}.png

Ejemplo:

    public/assets/images/gadgets/entrenamiento-recuperacion/pistolas-masaje/bob-and-brad-c2-pistola-masaje-percusion.png

Regla:

    La ruta image dentro de cada JSON de gadget siempre empieza por:
    /public/assets/images/gadgets/...

No usar:

    /assets/images/...

Carpetas visuales legacy o de soporte:

    public/assets/images/carousel
    public/assets/images/landing
    public/assets/images/worlds

Uso actual:

    carousel -> Home
    needs -> indices y heroes de mundos
    gadgets -> productos comerciales

============================================================
REGLA DE DATOS DE GADGETS
============================================================

Estructura canonica de JSON de gadgets:

    data/gadgets/{world}/{need}/{gadget-id}.json

Cada gadget vive en un JSON individual.

No se usa JSON gigante por necesidad.

Ventajas:

    un producto = un archivo
    menos riesgo al editar
    mas facil de validar
    mas facil de escalar
    mas facil de reutilizar en futuras fichas individuales

Patron canonico de JSON de gadget:

    id
    title
    brand
    world_id
    need_ids
    category
    ranking
    ranking_label
    summary
    best_for
    not_for
    score
    price
    pros
    cons
    image
    affiliate_url
    affiliate_rel
    status

Reglas:

    usar world_id, no world
    usar need_ids, no need
    status debe ser published para aparecer
    affiliate_rel debe ser sponsored nofollow noopener
    image debe apuntar a /public/assets/images/gadgets/{world}/{need}/{image}.png
    price debe estar en formato texto, por ejemplo 39,99 EUR
    affiliate_url debe existir
    price debe existir
    imagen debe existir fisicamente
    no escribir JSON con BOM
    no dejar mojibake

============================================================
RENDER COMERCIAL ACTUAL
============================================================

El render comercial esta conectado asi:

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

El repositorio solo lee, filtra y ordena.

Criterios de carga:

    world_id debe coincidir con el mundo
    need_ids debe contener la necesidad
    status debe ser published
    orden por ranking

No usar motores antiguos para estas paginas.

El JSON manda.

============================================================
DISENO DE CARDS COMERCIALES
============================================================

Comportamiento visual:

    desktop grande -> 4 columnas
    desktop medio -> 3 columnas
    tablet -> 2 columnas
    movil -> 1 columna

La card muestra:

    imagen
    ranking
    ranking label
    nombre
    precio
    score
    summary
    mejor para
    boton Ver en Amazon

No muestra:

    pros largos
    cons largos
    ficha tecnica completa
    bloques editoriales
    mapa de soluciones
    ranking intro gigante

Boton:

    mint / verde GadgetSelection

Decision:

    mantener boton mint como identidad visual
    no convertirlo en naranja Amazon
    diferenciarse de Amazon

============================================================
REGLA DE TEXTO Y CODIFICACION
============================================================

A partir de esta fase:

    preferir texto ASCII-safe en scripts PowerShell
    todo archivo generado debe quedar sin BOM
    todo mundo cerrado debe pasar:
        check JSON
        check imagenes
        check affiliate_url
        check price
        check mojibake
        check BOM
        prueba localhost

PowerShell debe escribir UTF-8 sin BOM:

    $Utf8NoBom = New-Object System.Text.UTF8Encoding($false)
    [System.IO.File]::WriteAllText($Path, $Content, $Utf8NoBom)

No ejecutar comandos por trozos si el bloque tiene estructuras complejas.

Si PowerShell entra en prompt:

    >>

salir con:

    Ctrl + C

No continuar despues de un throw como si nada.

============================================================
REGLA DE SERVIDOR LOCAL
============================================================

Servidor local:

    start-server.ps1

Parada de servidor:

    stop-server.ps1

No se deben mezclar comandos de servidor con comandos de edicion en la misma terminal.

============================================================
METODOLOGIA VALIDADA DE TRABAJO
============================================================

Flujo de trabajo validado:

    1. Auditar indice real del mundo.
    2. Crear o verificar carpetas de imagenes y JSON por necesidad.
    3. Elegir primera tarjeta del indice visual.
    4. Analizar Amazon y seleccionar productos por funcion.
    5. Usuario descarga/guarda imagenes en la carpeta correspondiente.
    6. Usuario pasa TXT/documento con enlace, titulo y precio de cada gadget.
    7. Se define naming final.
    8. Se auditan imagenes contra productos reales.
    9. Se renombran imagenes si hace falta.
    10. Se crea JSON individual por gadget.
    11. Se valida JSON, imagenes, affiliate_url, price, mojibake y BOM.
    12. Se revisa localhost.
    13. Si hay error, se corrige solo la pieza minima.
    14. Se pasa a la siguiente tarjeta.

Reglas:

    no tocar PHP si el problema es de datos
    no tocar CSS si el problema es de imagenes
    no tocar JSON si el problema es visual
    no tocar plantilla si el problema es CSS
    no tocar header si el problema esta en una pagina editorial
    no crear backups dentro del proyecto
    no usar storage como taller de importacion
    no mezclar necesidades
    no mezclar mundos
    no meter productos solo por llegar a 8
    si una tarjeta queda mejor con 5 o 6 gadgets, se queda en 5 o 6
    si hay imagenes cruzadas, se corrige la imagen fisica o el JSON minimo afectado
    el TXT real manda sobre propuestas previas
    la imagen debe coincidir con el producto real del TXT

Regla principal:

    La necesidad define el producto.
    El producto no redefine la necesidad.

============================================================
FLUJO OBSOLETO ELIMINADO
============================================================

Queda eliminado como flujo operativo:

    storage/imports/gadgets/
    gadgets.csv
    scripts/import_gadgets_from_csv.php
    --dry-run
    --import

Motivo:

    El flujo actual validado trabaja directamente con:
        public/assets/images/gadgets/{world}/{need}/
        data/gadgets/{world}/{need}/{gadget-id}.json

No usar storage como taller de importacion.
No reintroducir CSV como metodo principal mientras el sistema actual siga funcionando.

============================================================
ESTADO POR MUNDO
============================================================

------------------------------------------------------------
1. dolor-ergonomia
------------------------------------------------------------

Estado:

    mundo comercial completo
    validado en localhost
    cards comerciales funcionando
    40 gadgets reales
    40 JSON individuales
    40 imagenes organizadas
    40 enlaces Amazon

Needs:

    dolor-cervical -> 8 gadgets
    dolor-lumbar -> 7 gadgets
    muneca-antebrazo -> 6 gadgets
    piernas-circulacion -> 7 gadgets
    postura-escritorio -> 6 gadgets
    recuperacion-muscular -> 6 gadgets

Total:

    40 gadgets

Notas estrategicas:

    Recuperacion-muscular se reenfoco como recuperacion pasiva en casa, salon, sillones, asientos y descanso, para no invadir entrenamiento-recuperacion.

------------------------------------------------------------
2. outdoor-supervivencia
------------------------------------------------------------

Estado:

    mundo comercial completo
    validado en localhost
    cards comerciales funcionando
    52 gadgets reales
    52 JSON individuales
    52 imagenes organizadas
    52 enlaces Amazon

Needs:

    cargadores-solares -> 7 gadgets
    filtros-agua -> 7 gadgets
    kits-emergencia -> 6 gadgets
    linternas-recargables -> 8 gadgets
    navegacion-comunicacion -> 6 gadgets
    powerbanks-resistentes -> 6 gadgets
    proteccion-clima -> 7 gadgets
    radios-emergencia -> 5 gadgets

Total:

    52 gadgets

Separacion estrategica:

    Outdoor no es energia-autonomia.
    Outdoor = mochila, ruta, lluvia, camping ligero, emergencia exterior, radios, linternas, filtros, powerbanks resistentes de mochila.
    Energia-autonomia = camper, caravana, roulot, vanlife, camping base, electricidad 12V/230V, agua, frio, cocina, averias, solar, carga exterior, habitabilidad y seguridad.

------------------------------------------------------------
3. viaje-tecnologia
------------------------------------------------------------

Estado:

    mundo comercial completo
    validado en localhost
    cards comerciales funcionando
    48 gadgets reales
    48 JSON individuales
    48 imagenes organizadas
    48 enlaces Amazon

Needs:

    adaptadores-viaje -> 5 gadgets
    auriculares-viaje -> 7 gadgets
    energia-viaje -> 6 gadgets
    localizadores-bluetooth -> 7 gadgets
    mochilas-tecnologicas -> 6 gadgets
    organizadores-cables -> 6 gadgets
    productividad-movil -> 6 gadgets
    seguridad-equipaje -> 5 gadgets

Total:

    48 gadgets

Separaciones importantes:

    adaptadores-viaje != energia-viaje
    localizadores-bluetooth != seguridad-equipaje
    mochilas-tecnologicas != organizadores-cables
    productividad-movil != energia-viaje
    energia-viaje != powerbanks outdoor ni energia-autonomia

Viaje y tecnologia se orienta a:

    aeropuertos
    hoteles
    trenes
    aviones
    movilidad urbana
    viajes de trabajo
    equipaje de mano
    carga compacta
    organizacion tecnologica
    productividad fuera de casa

------------------------------------------------------------
4. entrenamiento-recuperacion
------------------------------------------------------------

Estado:

    mundo comercial completo
    validado en localhost
    indice visual alineado
    hero visual actualizado
    cards comerciales funcionando
    46 gadgets reales
    46 JSON individuales
    46 imagenes organizadas
    46 enlaces Amazon
    sin BOM
    sin mojibake en validaciones finales

Indice final:

    1. pistolas-masaje
    2. frio-calor-recuperacion
    3. bandas-elasticas
    4. entrenamiento-casa
    5. electroestimuladores
    6. compresion-muscular
    7. movilidad-estiramientos
    8. hidratacion-medicion

Tarjetas eliminadas del indice:

    soporte-articular
    rodillos-foam

Motivo de eliminar soporte-articular:

    solapamiento con dolor-ergonomia
    riesgo de convertir la tarjeta en ortopedia ligera
    menor potencia comercial que entrenamiento-casa

Motivo de crear entrenamiento-casa:

    faltaba entrenamiento domestico real:
        cinta
        walking pad
        bici estatica
        eliptica
        remo
        fuerza compacta

Motivo de eliminar rodillos-foam:

    solapamiento con movilidad-estiramientos y pistolas-masaje
    bajo diferencial comercial
    mercado muy comoditizado

Motivo de crear frio-calor-recuperacion:

    faltaba recuperacion termica:
        frio
        calor
        inmersion
        sauna domestica
        compresas reutilizables
        recuperacion post-esfuerzo

Necesidades finales y totales:

    bandas-elasticas -> 5 gadgets
    compresion-muscular -> 5 gadgets
    electroestimuladores -> 6 gadgets
    entrenamiento-casa -> 6 gadgets
    hidratacion-medicion -> 6 gadgets
    movilidad-estiramientos -> 6 gadgets
    pistolas-masaje -> 6 gadgets
    frio-calor-recuperacion -> 6 gadgets

Total:

    46 gadgets

Resultado conceptual:

    El mundo ya no es solo recuperacion.
    Ahora cubre entrenamiento + medicion + movilidad + recuperacion activa + recuperacion pasiva + recuperacion termica.

------------------------------------------------------------
5. energia-autonomia
------------------------------------------------------------

Estado:

    mundo comercial completo
    validado en localhost
    hero nuevo validado
    indice visual nuevo validado
    8 tarjetas activas
    45 gadgets reales
    45 JSON individuales
    45 imagenes comerciales
    45 enlaces Amazon
    45 cards comerciales funcionando
    sin BOM
    sin mojibake
    sin descuadres JSON/PNG

Nuevo enfoque:

    energia-autonomia = vida autonoma en camper, caravana, roulot y camping base

El enfoque anterior basado en cables USB-C, cargadores GaN, carga inalambrica, energia de escritorio, powerbanks, regletas de viaje, SAI y WC quimico fue descartado por solaparse o por no tener suficiente fuerza comercial.

Indice final de energia-autonomia:

    1. averias-pinchazos-bateria -> 6 gadgets
    2. estaciones-energia -> 5 gadgets
    3. electricidad-12v-230v -> 6 gadgets
    4. carga-exterior-camper -> 5 gadgets
    5. agua-ducha-depositos -> 6 gadgets
    6. frio-cocina-12v -> 6 gadgets
    7. solar-camper -> 5 gadgets
    8. habitabilidad-seguridad-camper -> 6 gadgets

Total:

    45 gadgets

Imagenes actuales del indice:

    hero.png
    averias-pinchazos-bateria.png
    estaciones-energia.png
    electricidad-12v-230v.png
    carga-exterior-camper.png
    agua-ducha-depositos.png
    frio-cocina-12v.png
    solar-camper.png
    habitabilidad-seguridad-camper.png

Needs activas:

    data/needs/energia-autonomia/averias-pinchazos-bateria.json
    data/needs/energia-autonomia/estaciones-energia.json
    data/needs/energia-autonomia/electricidad-12v-230v.json
    data/needs/energia-autonomia/carga-exterior-camper.json
    data/needs/energia-autonomia/agua-ducha-depositos.json
    data/needs/energia-autonomia/frio-cocina-12v.json
    data/needs/energia-autonomia/solar-camper.json
    data/needs/energia-autonomia/habitabilidad-seguridad-camper.json

Tarjetas antiguas eliminadas del indice:

    cables-usb-c
    cargadores-gan
    carga-inalambrica
    energia-escritorio
    powerbanks
    regletas-viaje
    sai-ups
    wc-quimico-aguas-negras

Separacion estrategica:

    Outdoor-supervivencia = mochila, ruta, lluvia, camping ligero, emergencia exterior.
    Viaje-tecnologia = aeropuerto, hotel, maleta, movilidad urbana, carga compacta.
    Energia-autonomia = camper, caravana, roulot, vanlife, camping base, electricidad 12V/230V, agua, frio, cocina, averias, solar, carga exterior, habitabilidad y seguridad.

Validacion final:

    45 JSON de gadgets
    45 imagenes comerciales
    8 need JSON
    8 tarjetas activas
    world JSON correcto
    PHP basico sin errores
    validacion final completa sin errores

============================================================
ESTADO CSS
============================================================

Archivos revisados:

    public/assets/css/world-need.css
    public/assets/landing.css
    public/assets/landing-variants.css
    public/assets/editorial.css

Decision:

    landing.css se mantiene como base
    landing-variants.css se mantiene como capa de variantes
    world-need.css contiene overrides del sistema nuevo
    editorial.css queda como capa especifica para paginas editoriales de confianza
    no tocar CSS base si el problema pertenece a una capa de override

Regla final sobre editorial.css:

    no seguir metiendo overrides indefinidos
    si editorial.css se descontrola, se audita y se consolida
    no tocar data/editorial si el problema es visual
    no tocar templates si el problema es CSS
    no tocar header

============================================================
HEADER, HOME Y BRANDING
============================================================

Header global:

    header oscuro premium
    fondo verde petroleo / grafito
    acentos mint y oro
    logo premium flotante
    navegacion limpia
    hamburguesa integrada
    mejor contraste sobre fondos oscuros

Navegacion conceptual:

    Mundos
    Soluciones
    Rankings
    Gadgets
    Hamburguesa

Branding:

    diamante
    brujula
    verde
    oro
    lema: Analizamos - comparamos - solucionamos

Logo:

    public/assets/logo_gadgetselection_premium.png

Home:

    aprobada
    carrusel congelado
    authority y CTA aprobados
    no tocar templates/blocks/home/carousel.php salvo bug real

Correccion reciente:

    Se corrigio el enlace antiguo del header y de authority que apuntaba a:
        /energia-autonomia/powerbanks

    Nueva ruta correcta:
        /energia-autonomia/estaciones-energia

    Texto orientativo:
        Necesito autonomia camper
        Estaciones de energia

============================================================
DOCUMENTACION Y AUTORIDAD
============================================================

La carpeta docs fue saneada.

Resultado final:

    docs limpio
    sin sistema antiguo de asistentes
    sin BOM
    sin mojibake
    sin markdown escapado

Autoridad documental actual:

    docs/system
    -> doctrina viva del sistema actual

    docs/operations
    -> estado operativo vivo
    -> documento 17 como referencia principal
    -> documento 18 como plan de produccion

docs/system queda con cinco documentos vivos:

    02-ARQUITECTURA-DE-RUTAS.md
    03-DICCIONARIO-CANONICO.md
    08-ESTRUCTURA-ACTUAL.md
    11-REGLA-DE-DECISION-COMERCIAL-Y-CLARIDAD.md
    15-ESTANDAR-DE-TRABAJO-OPERATIVO.md

Estos documentos fueron reescritos para el sistema actual y ya no contienen reglas del sistema antiguo.

docs/operations conserva el documento 17 como estado operativo vivo.
docs/operations conserva el documento 18 como plan de produccion.

============================================================
DOCUMENTO 18 — PLAN DE PRODUCCION
============================================================

Se creo el documento:

    docs/operations/18-PLAN-DE-PRODUCCION-GITHUB-RAILWAY-NAMECHEAP.md

Objetivo del documento 18:

Preparar la salida a produccion de GadgetSelection desde localhost hacia:

    GitHub
    Railway
    Namecheap
    paginas legales
    cookies
    disclosure afiliado
    validacion tecnica
    apertura controlada

El documento 18 no ejecuta produccion.
Define el camino.

Orden de produccion definido:

    1. Crear paginas legales:
        aviso legal
        politica de privacidad
        politica de cookies
        disclosure afiliado Amazon
    2. Implementar banner cookies si corresponde.
    3. Auditoria pre-GitHub.
    4. GitHub.
    5. Railway temporal.
    6. Namecheap + DNS + SSL.
    7. Validacion final.
    8. Apertura controlada.

============================================================
SISTEMA ANTIGUO ELIMINADO
============================================================

Se eliminaron de la autoridad viva restos del sistema antiguo:

    arquitecto
    cerebro
    asistente D
    coordinador del nucleo
    auditor maestro
    ecosistema de asistentes
    gobernanza de prompts
    contrato de uso del ecosistema
    Gadget Engine
    scenario
    subcontext
    storage/_legacy
    docs/prompts
    docs/rules
    docs/architecture/gadget_engine
    docs/workflows/gadget-engine-flow.md

Regla actual:

    Si no sirve al sistema actual de GadgetSelection-clean, se elimina.

No se conserva un museo del sistema antiguo.
No se crean carpetas nuevas de archivo antiguo.
No se deja doctrina vieja como autoridad secundaria.

============================================================
ESTADO DATA Y LEGACY
============================================================

Carpetas activas actuales:

    data/worlds
    data/needs
    data/gadgets
    data/editorial

data/editorial se conserva porque alimenta paginas de confianza:

    /metodo-riguroso
    /fallos-reales
    /claves-tecnicas

data/subcontexts:

    eliminado manualmente
    ya no pertenece al sistema actual

Carpetas legacy restantes detectadas:

    data/_archive
    data/rankings
    data/scenarios
    data/test

Estado:

    data/gadgets -> conservar
    data/needs -> conservar
    data/worlds -> conservar
    data/editorial -> conservar
    data/rankings -> candidata a borrar si sigue vacia y sin referencias vivas
    data/test -> candidata a borrar si sigue vacia y sin referencias vivas
    data/_archive -> revisar/borrar si no hay referencias vivas
    data/scenarios -> revisar tras router/controladores

Decision actual:

    La limpieza legacy restante queda como deuda tecnica pre-GitHub, no como bloqueo del catalogo.

============================================================
PAGINAS EDITORIALES DE CONFIANZA
============================================================

Se mantienen las tres paginas de confianza accesibles desde la hamburguesa:

    /metodo-riguroso
    /fallos-reales
    /claves-tecnicas

Funcion estrategica:

    Metodo riguroso -> confianza en el proceso
    Claves tecnicas -> confianza en el criterio tecnico
    Fallos reales -> confianza en lo que descartamos

No son:

    blog
    doctrina interna
    documento tecnico
    pagina legal
    libro
    PDF encubierto

Son piezas de confianza para que el usuario entienda que GadgetSelection no tira enlaces de Amazon al azar.

Estado final:

    contenido limpio
    sin placeholders
    sin legacy
    sin /mundos
    sin 404
    CTAs a Home
    boton final mint
    editorial.css cargado
    paginas aprobadas conceptualmente
    editorial.css pendiente solo de consolidacion si vuelve a descontrolarse visualmente

Regla final:

    No tocar data/editorial si el problema es visual.
    No tocar templates si el problema es CSS.
    No tocar header.
    No seguir acumulando overrides indefinidos.

============================================================
PROBLEMAS RESUELTOS
============================================================

Se resolvieron:

    sistema antiguo dentro de docs
    autoridad documental contaminada
    docs/system con reglas de asistentes antiguos
    docs/prompts legacy
    docs/rules legacy
    docs/architecture/gadget_engine
    docs/workflows/gadget-engine-flow.md
    docs/operations antiguos
    BOM en documentacion
    mojibake en documentacion
    markdown escapado en documentacion
    CTAs rotos a /mundos
    contenido placeholder en paginas editoriales
    editorial.css no cargado
    paginas editoriales con aspecto de Word
    boton final de metodo riguroso mal coloreado
    franja blanca entre header y paginas editoriales
    scroll interno mal planteado
    capsulas inferiores redundantes
    data/subcontexts eliminado
    indice antiguo de energia-autonomia eliminado
    hero antiguo de energia-autonomia sustituido
    tarjetas antiguas de energia-autonomia retiradas
    carga-exterior-camper sustituye a wc-quimico-aguas-negras
    8 tarjetas finales de energia-autonomia reinsertadas
    ruta /energia-autonomia validada visualmente
    enlace roto /energia-autonomia/powerbanks corregido

============================================================
FASE ACTUAL
============================================================

GadgetSelection deja de estar en fase de carga comercial principal.

Estado actual:

    5 mundos comerciales completos
    231 gadgets reales implementados
    231 JSON individuales
    231 imagenes organizadas
    231 enlaces Amazon
    231 cards comerciales funcionando

La maquina comercial esta completa a nivel de catalogo inicial.

El siguiente trabajo no es crear mas catalogo.
El siguiente trabajo es produccion, legal, validacion y despliegue.

============================================================
PRIORIDADES ACTUALES
============================================================

Orden recomendado desde este punto:

    1. Crear paginas legales:
        aviso legal
        politica de privacidad
        politica de cookies
        disclosure afiliado Amazon
    2. Implementar banner cookies si corresponde.
    3. Auditoria pre-GitHub:
        JSON global
        imagenes
        rutas 404
        PHP lint
        BOM
        mojibake
        carpetas legacy
        scripts antiguos
        archivos temporales
    4. GitHub.
    5. Railway temporal.
    6. Namecheap + DNS + SSL.
    7. Validacion final en produccion.
    8. Apertura controlada.

============================================================
REGLA DE FASE
============================================================

A partir de esta version:

    no seguir creando gadgets salvo correccion puntual
    no redisenar mundos
    no tocar motor, PHP o CSS sin auditoria
    no tocar varias capas a la vez
    no abrir carpetas antiguas
    no usar storage como taller
    no reintroducir CSV
    no reintroducir sistema antiguo
    no limpiar legacy tecnico si bloquea la salida comercial sin auditoria previa

El siguiente trabajo es de produccion, legal, validacion y despliegue.

============================================================
CONCLUSION
============================================================

GadgetSelection ha pasado de proyecto visual saneado a sistema comercial real de seleccion de gadgets.

Estado actual:

    5 mundos comerciales completos
    231 gadgets reales implementados
    231 JSON individuales
    231 imagenes organizadas
    231 enlaces Amazon
    231 cards comerciales funcionando

La maquina ya existe.
La metodologia esta validada.
El catalogo inicial esta completo.
El siguiente trabajo es preparar produccion de forma profesional.

Cambio estrategico clave:

    energia-autonomia dejo de ser un mundo de cargadores, cables y powerbanks.
    ahora es un mundo de vida autonoma para camper, caravana, roulot y camping base.
    la tarjeta wc-quimico-aguas-negras fue eliminada.
    carga-exterior-camper la sustituye como capa de carga exterior real.

Este cambio debe mantenerse.

============================================================
FRASE DE CONTINUIDAD
============================================================

Continuamos GadgetSelection desde el documento canonico 17 actualizado a v1.4. Los cinco mundos comerciales estan completos: dolor-ergonomia, outdoor-supervivencia, viaje-tecnologia, entrenamiento-recuperacion y energia-autonomia. El proyecto cuenta con 231 gadgets reales, 231 JSON individuales, 231 imagenes organizadas, 231 enlaces Amazon y 231 cards comerciales funcionando.

Energia-autonomia fue cerrada con 45 gadgets distribuidos en averias-pinchazos-bateria, estaciones-energia, electricidad-12v-230v, carga-exterior-camper, agua-ducha-depositos, frio-cocina-12v, solar-camper y habitabilidad-seguridad-camper. La validacion final confirma 45 JSON, 45 imagenes, sin BOM, sin mojibake, sin descuadres y PHP basico sin errores.

El enlace antiguo /energia-autonomia/powerbanks fue corregido en header/home authority y sustituido por /energia-autonomia/estaciones-energia.

El siguiente paso ya no es crear catalogo: es preparar produccion con paginas legales, cookies si corresponde, disclosure afiliado Amazon, auditoria pre-GitHub, GitHub, Railway temporal y Namecheap.

============================================================
ADENDA 2026-05-13 — AJUSTE DE DATOS LEGALES VISIBLES
============================================================

Se ajusto el aviso legal para no exponer publicamente DNI ni domicilio personal del responsable durante la fase previa a produccion.

Estado actual visible en aviso legal:

    Titular: Lucas Diaz Arias
    Email: lucasdiazarias85@gmail.com

Decision:

    No publicar DNI ni domicilio personal en la web mientras el proyecto sigue en fase pre-produccion.
    Antes de la apertura publica definitiva se revisara el cumplimiento legal aplicable, especialmente en relacion con LSSI, afiliacion y actividad economica.
    Se recomienda sustituir el email personal por un email profesional del dominio cuando quede configurado en Namecheap.

El resto de paginas legales se mantiene:
    politica de privacidad
    politica de cookies
    afiliacion Amazon

============================================================
ADENDA 2026-05-14 — DESPLIEGUE TEMPORAL, DOMINIO Y OPTIMIZACION WEBP GLOBAL
============================================================

OBJETIVO DE ESTA ADENDA

Registrar el avance posterior al cierre comercial, legal, header, Home y limpieza legacy: despliegue en Railway, conexion de dominio principal y optimizacion global de imagenes a WebP.

Esta fase consolida GadgetSelection como sistema preparado para produccion inicial.

============================================================
GITHUB Y RAILWAY
============================================================

Se inicializo Git localmente y se creo el primer commit de produccion:

    Initial production-ready GadgetSelection build

Se creo y conecto el repositorio GitHub:

    cikitraque13/GadgetSelection

Se preparo el proyecto para Railway con:

    composer.json
    railway.json

Start command Railway:

    php -S 0.0.0.0:$PORT router.php

El despliegue en Railway se realizo correctamente desde GitHub.

Estado:

    Railway online
    URL temporal validada
    Home funcionando
    header funcionando
    mundos funcionando
    tarjetas funcionando
    paginas legales funcionando
    404 funcionando
    imagenes cargando

============================================================
DOMINIO NAMECHEAP
============================================================

Se conecto el dominio principal:

    gadgetselection.com

Proveedor:

    Namecheap

Destino:

    Railway

Registros usados:

    CNAME @ -> tm7ksycm.up.railway.app
    TXT _railway-verify -> railway-verify=...

Estado:

    gadgetselection.com validado en Railway
    web accesible en dominio principal

Decision sobre www:

    www.gadgetselection.com fue descartado temporalmente por limite del plan actual de Railway.
    Se conserva como mejora futura si se amplia el plan o se configura redireccion alternativa.
    Dominio principal oficial actual:

        https://gadgetselection.com

============================================================
OPTIMIZACION WEBP GLOBAL
============================================================

Se optimizo el sistema visual principal convirtiendo imagenes PNG a WebP.

Proceso seguido:

    1. Backup completo fuera del proyecto.
    2. Pruebas externas por bloque.
    3. Validacion visual.
    4. Aplicacion por fases.
    5. Borrado de PNG solo tras validar.
    6. Auditoria global final.

Backup externo creado:

    C:\Users\lucas\Desktop\GS_BACKUPS\GadgetSelection-clean-BACKUP-20260514-001240

Estado del backup:

    618 archivos
    206,75 MB
    .git excluido
    numero de archivos coincide
    tamaño total coincide

Fases de optimizacion completadas:

    Carrusel Home -> WebP cerrado
    public/assets/images/worlds -> eliminado por obsoleto
    Needs / heroes / indices -> WebP cerrado
    Gadgets dolor-ergonomia -> WebP cerrado
    Gadgets energia-autonomia -> WebP cerrado
    Gadgets entrenamiento-recuperacion -> WebP cerrado
    Gadgets outdoor-supervivencia -> WebP cerrado
    Gadgets viaje-tecnologia -> WebP cerrado

============================================================
RESULTADO DE OPTIMIZACION
============================================================

Antes de la optimizacion:

    public/assets/images ≈ 203,96 MB

Despues de la optimizacion:

    carousel -> 5 WebP / 0 PNG / 0 JPG
    needs -> 43 WebP / 0 PNG / 0 JPG
    gadgets -> 231 WebP / 0 PNG / 0 JPG

Pesos finales auditados:

    carousel -> 0,70 MB
    needs -> 4,69 MB
    gadgets -> 16,45 MB

Total principal aproximado:

    21,84 MB

Reduccion aproximada:

    mas de 180 MB menos en imagenes principales

============================================================
VALIDACION FINAL WEBP
============================================================

La auditoria final confirmo:

    carousel -> 5 WebP / 0 PNG
    needs -> 43 WebP / 0 PNG
    gadgets -> 231 WebP / 0 PNG
    JSON revisados -> 274
    todos los JSON apuntan a WebP
    no quedan PNG/JPG en rutas principales
    PHP clave OK
    sin BOM
    sin mojibake

Resultado:

    AUDITORIA FINAL WEBP GLOBAL SIN ERRORES

============================================================
ESTADO DEL SISTEMA EN ESTE PUNTO
============================================================

GadgetSelection queda con:

    5 mundos comerciales completos
    231 gadgets reales
    231 JSON individuales
    231 imagenes comerciales WebP
    231 enlaces Amazon
    header como broker de intencion
    Home optimizada y alineada con 231 gadgets
    paginas legales creadas y compactadas
    footer legal
    legacy tecnico limpiado
    Railway desplegado
    dominio principal conectado
    imagenes principales optimizadas

============================================================
PENDIENTE INMEDIATO
============================================================

Antes de apertura controlada quedan pendientes:

    1. Commit y push de la optimizacion WebP.
    2. Validacion en Railway tras deploy.
    3. Cookies + Google Analytics con consentimiento.
    4. Informe al Director de metricas.
    5. Auditoria final pre-apertura.
    6. Apertura controlada.

============================================================
FRASE DE CONTINUIDAD ACTUALIZADA
============================================================

Continuamos GadgetSelection desde el documento canonico 17 v1.4 actualizado. El catalogo comercial esta cerrado con 5 mundos y 231 gadgets reales. El proyecto ya esta desplegado en Railway, el dominio principal gadgetselection.com esta conectado y validado, y la optimizacion global de imagenes a WebP fue completada con auditoria final sin errores. Las imagenes principales pasaron de aproximadamente 203,96 MB a 21,84 MB. Queda pendiente hacer commit y push de esta optimizacion, validar el despliegue actualizado en Railway, implementar cookies + Google Analytics con consentimiento y preparar la apertura controlada.

============================================================
ADENDA 2026-05-15 — AJUSTE MOBILE UX Y CIERRE DEL HERO DE NEEDS
============================================================

OBJETIVO DE ESTA ADENDA

Registrar el avance en experiencia móvil tras el despliegue en producción, la optimización global WebP y la validación del dominio gadgetselection.com.

Esta fase se ha centrado en mejorar la experiencia real del usuario en móvil sin alterar catálogo, JSON, imágenes comerciales, enlaces Amazon ni estructura de cards.

============================================================
ESTADO MOBILE ACTUAL
============================================================

Se validó en móvil real:

    https://gadgetselection.com

Header móvil:

    Logo GadgetSelection
    Mundos
    Hamburguesa

Se eliminaron de la barra móvil:

    Soluciones
    Rankings
    Esenciales
    Gadgets

Motivo:

    En móvil esas entradas ya están representadas dentro de la Home mediante Accesos útiles y Selección activa.
    La barra móvil debe ser navegación mínima, no una versión comprimida del desktop.

Estado:

    Header móvil validado.
    Menú Mundos visible.
    Hamburguesa visible.
    Desktop intacto.

============================================================
PÁGINAS NEED EN MÓVIL
============================================================

Frente trabajado:

    public/assets/css/world-need.css

Objetivo visual:

    En páginas tipo /dolor-ergonomia/dolor-cervical, el primer recorrido móvil debe mostrar:

        breadcrumb
        eyebrow del mundo
        título de necesidad
        descripción
        botón azul Ver gadgets recomendados
        imagen del need
        heading Selección GadgetSelection
        título Gadgets recomendados

    La primera card comercial debe empezar después, sin aparecer cortada de forma fea en el primer pantallazo.

Cambios aplicados:

    GS NEED MOBILE HERO RHYTHM
    GS NEED MOBILE IMAGE BALANCE
    GS NEED MOBILE EYEBROW SPACING

Decisiones:

    No tocar cards.
    No tocar Amazon CTA.
    No tocar PHP.
    No tocar JSON.
    No usar order.
    No usar viewport forzado.
    No usar márgenes gigantes artificiales.
    Ajustar ritmo visual mediante CSS controlado.

Estado:

    El ajuste fue validado.
    El espaciado entre DOLOR Y ERGONOMIA y Dolor cervical fue aumentado correctamente.
    El hero móvil queda más equilibrado.
    La experiencia móvil de páginas need queda en fase avanzada, pendiente solo de revisión visual final en otros ejemplos.

============================================================
OPTIMIZACIÓN WEBP YA CERRADA
============================================================

Se mantiene como estado confirmado:

    carousel -> 5 WebP / 0 PNG
    needs -> 43 WebP / 0 PNG
    gadgets -> 231 WebP / 0 PNG

Todos los JSON apuntan a WebP.

Estado:

    optimización global WebP cerrada
    imágenes en producción validadas
    mejora de velocidad confirmada

============================================================
SIGUIENTE FRENTE MOBILE
============================================================

Quedan pendientes de revisar:

    1. Footer móvil.
    2. Página de política de cookies en móvil.
    3. Home móvil:
        carrusel
        accesos útiles
        selección activa
        footer newsletter

Regla:

    Auditar antes de tocar.
    Un frente por vez.
    No tocar catálogo.
    No tocar JSON.
    No tocar imágenes.
    No tocar Analytics todavía.

============================================================
PRÓXIMOS PASOS
============================================================

Orden recomendado:

    1. Auditar footer móvil, política de cookies móvil y Home móvil.
    2. Corregir CSS mínimo necesario.
    3. Validar en móvil real.
    4. Commit y push del bloque mobile UX final.
    5. Pasar al frente cookies + Google Analytics.
    6. Solicitar Measurement ID GA4 al Director de métricas.
    7. Implementar banner cookies con aceptar/rechazar.
    8. Cargar GA4 solo tras consentimiento.

============================================================
FRASE DE CONTINUIDAD ACTUALIZADA
============================================================

Continuamos GadgetSelection en producción con dominio gadgetselection.com activo. El catálogo comercial está cerrado con 5 mundos y 231 gadgets reales. La optimización WebP global está completada. El header móvil fue ajustado a Logo + Mundos + hamburguesa. El frente actual es cerrar la experiencia móvil restante: footer móvil, política de cookies móvil y Home móvil. La regla sigue siendo auditar antes de tocar, aplicar cambios quirúrgicos con PowerShell, validar sin BOM, sin mojibake, sin romper rutas y hacer commit solo cuando el bloque quede aprobado.

============================================================
ADENDA 2026-05-15 — CIERRE MOBILE UX Y SANEAMIENTO CSS
============================================================

OBJETIVO DE ESTA ADENDA

Registrar el cierre operativo del frente Mobile UX tras el despliegue en producción, la optimización WebP global, la validación del dominio gadgetselection.com y los ajustes finales realizados sobre la experiencia móvil.

Esta fase no ha creado catálogo nuevo.
Esta fase no ha modificado JSON comerciales.
Esta fase no ha modificado imágenes comerciales.
Esta fase no ha modificado enlaces Amazon.
Esta fase no ha cambiado la arquitectura del sistema.

El objetivo ha sido alinear la experiencia móvil con la lógica visual y comercial ya validada en desktop.

============================================================
ESTADO MOBILE UX FINAL
============================================================

Estado general:

    Mobile UX cerrado visualmente.
    Producción validada.
    Rutas principales responden correctamente.
    CSS clave auditado.
    PHP clave validado.
    Sin backups internos.
    Sin BOM.
    Sin mojibake.
    Sin llaves CSS desbalanceadas.
    Sin order real en CSS móvil auditado.
    Sin margin-top artificial gigante.

Frentes móviles cerrados:

    Header móvil
    Home móvil
    Footer móvil
    Política de cookies móvil
    Legales móviles
    Hamburguesa editorial móvil
    Páginas Need móviles
    Mundos móviles

============================================================
HEADER MÓVIL
============================================================

Decisión final:

    Logo GadgetSelection | Mundos | Hamburguesa

Se mantiene oculto en barra móvil:

    Soluciones
    Rankings
    Esenciales
    Gadgets

Motivo:

    En móvil esas entradas ya están representadas dentro de Home mediante:
        Accesos útiles
        Selección activa

Estado:

    Header móvil validado.
    Menú Mundos visible.
    Hamburguesa visible.
    Desktop intacto.

Archivo implicado:

    public/assets/header-footer.css

============================================================
HOME MÓVIL
============================================================

Archivo principal:

    public/assets/home.css

Bloque final aplicado:

    HOME MOBILE COMMERCE DENSITY v2

Objetivo aplicado:

    carrusel compacto
    CTA tocable
    accesos útiles legibles
    selección activa usable
    separación correcta entre header y carrusel
    sin scroll horizontal

Estado:

    Home móvil aprobada visualmente.
    No tocar salvo bug real.

Commit relacionado:

    Tune mobile home spacing

============================================================
FOOTER MÓVIL
============================================================

Archivo principal:

    public/assets/header-footer.css

Bloque aplicado:

    FOOTER MOBILE COMPACT v1

Objetivo aplicado:

    compactar newsletter
    bajar tamaño de títulos
    reducir paddings
    mantener input y botón tocables
    ordenar enlaces legales
    evitar que el newsletter domine el cierre móvil

Estado:

    Footer móvil aprobado visualmente.
    No tocar salvo bug real.

Commit relacionado:

    Compact mobile footer

============================================================
COOKIES Y LEGALES MÓVIL
============================================================

Archivo principal:

    public/assets/editorial.css

Problema detectado:

    La página /politica-cookies usaba estructura legal-grid--four y quedaba desconfigurada en móvil frente al resto de páginas legales.

Corrección aplicada:

    normalización móvil de tarjetas de cookies
    grid móvil a una columna
    cards con altura natural
    hero legal compacto
    CTA final compacto

Estado:

    Política de cookies móvil aprobada.
    Aviso legal móvil aprobado.
    Privacidad móvil aprobada.
    Afiliación Amazon móvil aprobada.

Commit relacionado:

    Fix mobile cookies cards

============================================================
HAMBURGUESA EDITORIAL MÓVIL
============================================================

Rutas implicadas:

    /metodo-riguroso
    /fallos-reales
    /claves-tecnicas

Archivos implicados:

    public/assets/editorial.css
    templates/pages/metodo-riguroso.php
    templates/pages/fallos-reales.php
    templates/pages/claves-tecnicas.php
    templates/blocks/editorial/hero.php
    templates/blocks/editorial/section.php
    templates/blocks/editorial/cta.php
    data/editorial/metodo-riguroso.php
    data/editorial/fallos-reales.php
    data/editorial/claves-tecnicas.php

Problemas corregidos:

    fondo móvil editorial que pasaba de verde oscuro a blanco
    tarjetas editoriales descompensadas
    hero editorial móvil demasiado alto o mal distribuido
    panel visual secundario del hero dominando la experiencia móvil

Decisión final:

    La lógica desktop manda.
    Mobile adapta proporciones y espaciado.
    No se inventa una experiencia nueva.
    El hero editorial móvil funciona como tarjeta de entrada.
    El botón verde conserva sentido como acceso al contenido.
    El contenido aparece después.
    El panel visual secundario queda oculto en móvil.

Saneamiento aplicado:

    editorial.css fue consolidado.
    Se eliminaron nombres de andamios/fixes intermedios.
    Se sustituyeron bloques históricos por estructura final clara.

Bloques finales consolidados en editorial.css:

    EDITORIAL TRUST PAGES MOBILE FINAL
    LEGAL PAGES MOBILE FINAL

Estado:

    Hamburguesa editorial móvil aprobada.
    editorial.css consolidado.
    No tocar salvo bug real.

Commits relacionados:

    Fix mobile editorial background
    Fix mobile editorial cards
    Tune mobile editorial cards
    Compact mobile editorial hero
    Tune mobile editorial hero gate
    Finalize mobile editorial hero
    Consolidate editorial mobile CSS

============================================================
PÁGINAS NEED MÓVIL
============================================================

Archivo principal:

    public/assets/css/world-need.css

Estado técnico:

    UTF-8 válido
    sin BOM
    sin mojibake
    llaves CSS balanceadas
    sin order real
    sin 100vh / 100svh
    sin 100dvh
    sin margin-top artificial gigante

Frente trabajado:

    hero de necesidad
    ritmo vertical
    imagen del need
    heading comercial
    separación entre eyebrow y título
    cards comerciales móviles

Reglas mantenidas:

    No tocar cards salvo bug real.
    No tocar Amazon CTA.
    No tocar PHP.
    No tocar JSON.
    No usar order.
    No usar viewport forzado.
    No usar márgenes artificiales gigantes.

Estado:

    Need móvil auditado y estable.
    No tocar world-need.css sin bug visual real.

============================================================
MUNDOS MÓVIL
============================================================

Archivos principales:

    public/assets/landing.css
    public/assets/landing-variants.css
    templates/pages/world.php

Estado técnico:

    landing.css auditado
    landing-variants.css auditado
    sin BOM
    sin mojibake
    llaves balanceadas
    sin order real
    sin 100vh / 100svh
    sin 100dvh
    sin margin-top artificial gigante

Bloques móviles existentes:

    GS WORLD MOBILE HERO
    GS WORLD MOBILE INDEX

Estado:

    Mundo móvil auditado y estable.
    No tocar landing.css sin bug visual real.

============================================================
AUDITORÍA FINAL MOBILE UX
============================================================

Se ejecutó auditoría final de cierre Mobile UX en producción.

Rutas auditadas con user-agent móvil:

    /
    /dolor-ergonomia
    /outdoor-supervivencia
    /viaje-tecnologia
    /entrenamiento-recuperacion
    /energia-autonomia
    /dolor-ergonomia/dolor-cervical
    /dolor-ergonomia/dolor-lumbar
    /viaje-tecnologia/adaptadores-viaje
    /energia-autonomia/estaciones-energia
    /outdoor-supervivencia/linternas-recargables
    /entrenamiento-recuperacion/entrenamiento-casa
    /metodo-riguroso
    /fallos-reales
    /claves-tecnicas
    /aviso-legal
    /politica-privacidad
    /politica-cookies
    /afiliacion-amazon

Resultado:

    todas las rutas principales respondieron 200
    viewport meta presente
    CSS cargado
    clases esperadas presentes
    footer presente
    legal presente donde corresponde
    editorial presente donde corresponde
    needs presentes donde corresponde
    Amazon refs presentes en páginas comerciales
    WebP presente en rutas visuales principales
    PNG/JPG residual corresponde al logo principal

============================================================
SANEAMIENTO CSS
============================================================

Archivo saneado y consolidado:

    public/assets/editorial.css

Archivos auditados y estables:

    public/assets/home.css
    public/assets/header-footer.css
    public/assets/css/world-need.css
    public/assets/landing.css
    public/assets/landing-variants.css

Decisión:

    No tocar más CSS sin bug visual real.
    No limpiar por estética interna si el frente está visualmente estable.
    No reabrir Home, footer, cookies o editorial si están aprobados.
    world-need.css y landing.css quedan como deuda técnica documentada, no como bloqueo.

============================================================
ESTADO FINAL DE MOBILE UX
============================================================

Estado:

    Mobile UX visual cerrado.

Frentes cerrados:

    Home móvil
    Header móvil
    Footer móvil
    Cookies móvil
    Legales móvil
    Hamburguesa editorial móvil
    Need móvil
    World móvil

Regla final:

    No tocar más CSS sin bug visual real.
    Si aparece bug visual, auditar primero.
    Un frente por vez.
    Un archivo por vez.
    Un commit por bloque cerrado.
    No crear backups dentro del proyecto.
    PowerShell debe generar reportes TXT en Escritorio.
    Validar UTF-8, BOM, mojibake y llaves antes de commit.

============================================================
SIGUIENTE FRENTE
============================================================

Con Mobile UX cerrado, el siguiente frente queda preparado para cuando el director del proyecto lo indique.

Pendientes posteriores:

    banner cookies
    consentimiento
    Google Analytics solo tras consentimiento
    SEO técnico mínimo
    favicon / diamante de marca
    auditoría final pre-apertura
    apertura controlada

No iniciar esos frentes hasta que el director del proyecto lo ordene.

============================================================
FRASE DE CONTINUIDAD ACTUALIZADA
============================================================

Continuamos GadgetSelection en producción con dominio https://gadgetselection.com activo. El catálogo comercial está cerrado con 5 mundos y 231 gadgets reales. Las imágenes principales están optimizadas en WebP. La experiencia móvil queda cerrada visualmente: header, Home, footer, cookies, legales, hamburguesa editorial, mundos y páginas Need han sido auditados y estabilizados. editorial.css fue consolidado y los demás CSS móviles fueron auditados. No se debe tocar más CSS sin bug visual real. El siguiente frente queda pendiente de indicación del director del proyecto.