PROYECTO: GadgetSelection
DOCUMENTO: PLAN DE PRODUCCION GITHUB RAILWAY NAMECHEAP
VERSION: v1.1
ESTADO: activo
FECHA ORIGINAL: 2026-05-11
ULTIMA ACTUALIZACION: 2026-05-15
AUTORIDAD: operativa subordinada a docs/system y docs/operations/17

============================================================
NOTA DE ESTADO 2026-12-03 (Europe/Madrid)
============================================================

Este documento es el plan de produccion de mayo de 2026 (v1.1, ultima actualizacion 2026-05-15 en la cabecera, con adendas posteriores en el mismo archivo). Se conserva como historico. El cuerpo no se reescribe.

Estado comprobado esa manana del 2026-12-03 (ya no es el estado actual; el estado operativo vivo esta en la nota de autoridad ~08:05 de docs/operations/17):

- URL canonica: https://gadgetselection.com/
- Repositorio: cikitraque13/GadgetSelection
- A esa hora: unica rama remota main. Codigo del sitio en 1093bc8d6e9d1b633325d91a7a90d1f3392e7ac7. README actualizado en 6716526762afefa1eabb66f823d3eaef256487ef, solo documentacion. El estado actual de main esta en la nota de autoridad ~08:05 del documento 17.
- Tags remotos: 0
- Despliegue Railway a esa hora: proyecto Gadgetselection_Project, entorno production, servicio GadgetSelection, SUCCESS sobre 6716526 a las 04:54 Europe/Madrid. El SUCCESS de 1093bc8 a las 04:42 habia quedado reemplazado. El despliegue actual esta en la nota de autoridad ~08:05 del documento 17.
- Sitemap: https://gadgetselection.com/sitemap.xml (51 URL, las mismas que main, con lastmod 2026-12-03)
- El recuento de «5 mundos / 231 gadgets» corresponde a esta instantanea. En vivo el catalogo incluye ademas ia-robotica, /hogar-activo, /robotica-util y /drones-y-makers.
- La ruta C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean es un directorio de trabajo de 2026, no la autoridad del repositorio.
- A las 04:51 Europe/Madrid se creo C:\Users\lucas\Desktop\GadgetSelection\Backups\gold-freeze-2026-12-03.zip (solo lectura, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934, 3702 entradas). Ese zip se elimino sobre las 07:16, con autorizacion explicita. El estado actual de Backups esta en la nota de autoridad ~08:05 del documento 17.

============================================================
NOTA DE ESTADO 2026-12-03 ~05:50 (Europe/Madrid)
============================================================

Adenda. El cuerpo historico no se reescribe.

- main antes de este commit: 7a5c3c351801d04b5636cbf2b096b232732a91e4. Unica rama remota: main. Tags remotos: 0. Siguen refs/pull/1/head y refs/pull/2/head; no se han borrado.
- Railway production SUCCESS sobre 7a5c3c3 el 2026-12-03 a las 04:58 Europe/Madrid, antes de este commit.
- Ese commit no cambio el codigo del sitio ni el sitemap. Solo .gitignore (en ese momento labs/ y preview/ quedaron ignoradas, no borradas) y notas en docs/. Esas carpetas se eliminaron del disco sobre las 05:56.
- En ese momento el zip gold-freeze-2026-12-03.zip seguia en Backups. Las cuatro carpetas GOLD_FREEZE de septiembre se eliminaron de Backups ese dia. El zip se elimino sobre las 07:16. Detalle en docs/operations/17.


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

Adenda posterior a la nota de ~05:56. El cuerpo historico no se reescribe. Esta nota registro el estado de entonces; el estado actual lo gobierna la nota de autoridad ~08:05 del documento 17. Todo lo que sigue se comprobo el 2026-12-03 antes del commit que anadio esta nota, y ese commit solo cambio README.md y docs/.

- Despliegue: Railway, proyecto Gadgetselection_Project (32086e73-04db-4405-b42b-7d830ab10678), entorno production (fa2ab360-2624-4aef-850b-63d713f38b97), servicio GadgetSelection (f341e876-4433-4a33-b555-e393ef51520f). Ultimo despliegue verificado antes de este commit: 9cb0dc64-86c6-4c57-87fc-5001feb48cdf, SUCCESS, commit a458a1f45947a17a2ef25c4c787e4065505055fb, creado 2026-12-03 06:53 Madrid. Los despliegues de 970cec5 y c0ec070 figuran como REMOVED, reemplazados por este.
- Seguridad: desde a458a1f router.php solo sirve public/, /favicon.ico, /sitemap.xml y /robots.txt. Los archivos de codigo, datos y docs devuelven 404 en vivo (detalle en docs/operations/17). SHA256 de router.php: 46411C2810717D9E1D2B83494940C68C702B08B728621ACBF21135BB47ED2F5F.
- Postgres: el servicio Postgres (1dd5eb6e-8c6e-49e8-8dcb-adc480b41172) y su volumen postgres-volume (b629df17-ef3b-4d34-aee8-faca67d86d56, 5000 MB) se eliminaron de production el 2026-12-03 sobre las 07:05 Madrid, tras comprobar que el sitio PHP no lo usa. El contenido del volumen no se inventario. Hoy el proyecto tiene un unico servicio, GadgetSelection, 0 volumenes. Es una correccion de estado: las notas anteriores de este documento no mencionan Postgres.
- GitHub: unica rama remota main; 0 tags remotos; las refs ocultas refs/pull/1/head y refs/pull/2/head siguen (GitHub rechazo el borrado con "deny updating a hidden ref"). En local quedan main y 0 tags.
- La rama local preview/gadgetselection-2-v0 (railway.json con Dockerfile.preview y python preview/server.py) se archivo entonces en Backups y se borro del clon local. Las copias en Backups se eliminaron sobre las 07:14, con autorizacion explicita; ya no existen. No fusionar en main: sustituiria el arranque PHP de produccion.
- En ese momento el zip gold-freeze-2026-12-03.zip seguia en Backups (321006816 bytes, SHA256 8e91aa02609f448a8dd279a23484982947daa3add33e5e832163d85313008934). Se elimino sobre las 07:16.

============================================================
NOTA DE ESTADO 2026-12-03 ~07:22 (Europe/Madrid)
============================================================

Adenda posterior a la nota de ~07:20 y al commit 5e61785. El cuerpo historico no se reescribe. Esta nota registro el estado de entonces; el estado actual lo gobierna la nota de autoridad ~08:05 del documento 17.

- Las copias de preview en Backups se eliminaron sobre las 07:14 y gold-freeze-2026-12-03.zip sobre las 07:16, con autorizacion explicita. A esa hora C:\Users\lucas\Desktop\GadgetSelection\Backups quedaba vacia. A esa hora el gold freeze quedaba pendiente de regenerar. A esa hora no se habia generado un zip nuevo.
- El despliegue Railway vigente justo antes del commit e0656ac era 1145d6dd-da85-492c-9f2e-db40a9a32c7a, entonces SUCCESS, commit 5e61785, creado a las 07:14 Madrid. Ya no era el despliegue activo. La nota de autoridad ~07:50 del documento 17 consigno entonces a6687f2d, SUCCESS, sobre e0656ac. El estado actual esta en la nota ~08:05 del documento 17. Unico servicio: GadgetSelection, Online. El resto Postgres-85045d7c se elimino sobre las 07:09.
- Git local: solo main, 0 tags. GitHub: main, 0 tags, y las refs ocultas refs/pull/1/head y refs/pull/2/head. Codigo del sitio: a458a1f. .gitignore cubre /labs/, /preview/ y /Backups/.

============================================================
NOTA DE AUTORIDAD 2026-12-03 ~08:05 (Europe/Madrid)
============================================================

Este documento es el plan de produccion historico de mayo de 2026. El cuerpo desde OBJETIVO no se reescribe. El estado operativo actual no se duplica aqui: esta en la nota de autoridad ~08:05 de docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md. La nota ~07:50 de este archivo registro a las 07:47 HEAD e0656ac, Backups vacia, gold freeze pendiente y despliegue a6687f2d SUCCESS sobre e0656ac. Eso ya no es el estado actual. Hechos verificados hacia las 08:05, inmediatamente antes de este commit de alineacion:

- Commit de estabilizacion 28f6f8ec80814acddcd568fbed79a682e6e4b479 (28f6f8e). Justo antes de este commit de alineacion, HEAD, origin/main y GitHub coincidian en 28f6f8e y el arbol de trabajo estaba limpio. Este commit de alineacion mueve main; no se afirma que main siga en 28f6f8e despues de el. Codigo del sitio: a458a1f. Local: solo main, 0 tags. GitHub: 1 Branch, 0 Tags, y las refs ocultas de los pull request 1 y 2; no se afirma que GitHub tenga solo main.
- Unico entorno de GitHub: Gadgetselection_Project / production.
- Pagina del repo: observacion de las 07:41, Deployments 12. Observacion de esa hora: la API publica seguia devolviendo 94 registros; no se afirma que la API devuelva 12. No se ha vuelto a contar despues del push de 28f6f8e.
- Railway, comprobado hacia las 08:01: despliegue d4251d83, SUCCESS, sobre 28f6f8e, creado a las 07:59 Madrid. El despliegue anterior a6687f2d figura como REMOVED. Este commit, al subirse a main, crea un despliegue nuevo; no se afirma que d4251d83 siga siendo el activo despues de ese push. El sitio responde HTTP 200.
- C:\Users\lucas\Desktop\GadgetSelection\Backups no esta vacia. Contiene gold-freeze-2026-12-03.zip (295766810 bytes, 3643 entradas, creado a las 07:58:14 Europe/Madrid). El gold freeze no esta pendiente. El zip no esta en el repositorio.


============================================================
OBJETIVO
============================================================

Registrar el plan de produccion real de GadgetSelection y su estado actualizado tras:

    cierre comercial completo de los cinco mundos
    limpieza legacy
    creacion del repositorio GitHub
    despliegue en Railway
    conexion del dominio principal de Namecheap
    creacion de paginas legales
    optimizacion global WebP
    inicio de la fase mobile UX
    preparacion para cookies, Google Analytics, SEO tecnico y apertura controlada

Este documento no sustituye al documento 17.

El documento 17 sigue siendo el estado operativo vivo del proyecto.
Este documento define y actualiza el camino de produccion desde localhost hasta web publica.

============================================================
CARPETA ACTIVA
============================================================

Proyecto activo:

    C:\Users\lucas\Desktop\PROYECTOS\GadgetSelection-clean

Repositorio GitHub:

    cikitraque13/GadgetSelection

Dominio principal:

    https://gadgetselection.com

Hosting:

    Railway

Proveedor dominio:

    Namecheap

============================================================
ESTADO ACTUAL DEL PROYECTO
============================================================

Estado general:

    sistema comercial completo
    desplegado en produccion
    dominio principal conectado
    catalogo cerrado
    legal base creado
    imagenes optimizadas globalmente a WebP
    legacy tecnico principal eliminado
    fase activa: mobile UX y preparacion de medicion

Mundos comerciales completos:

    dolor-ergonomia
    outdoor-supervivencia
    viaje-tecnologia
    entrenamiento-recuperacion
    energia-autonomia

Mundos comerciales pendientes:

    ninguno

Totales comerciales:

    dolor-ergonomia -> 40 gadgets reales
    outdoor-supervivencia -> 52 gadgets reales
    viaje-tecnologia -> 48 gadgets reales
    entrenamiento-recuperacion -> 46 gadgets reales
    energia-autonomia -> 45 gadgets reales

Total global:

    231 gadgets reales
    231 JSON individuales
    231 imagenes comerciales WebP
    231 enlaces Amazon
    231 cards comerciales funcionando

Stack actual:

    PHP
    index.php
    router.php
    data JSON
    templates
    public assets
    GitHub
    Railway
    Namecheap
    dominio propio
    WebP global

============================================================
REGLA PRINCIPAL DE PRODUCCION
============================================================

No considerar la apertura publica amplia hasta cerrar:

    experiencia movil
    cookies y consentimiento
    Google Analytics configurado con consentimiento
    SEO tecnico minimo
    auditoria final
    validacion de rutas
    validacion de enlaces Amazon
    validacion legal
    validacion de rendimiento
    validacion de dominio y SSL

No se deben abrir nuevos frentes de catalogo salvo correccion puntual.

No se deben crear mas gadgets salvo necesidad real.

No se debe tocar codigo sin auditoria previa.

No se debe mezclar:

    mobile UX con catalogo
    cookies con SEO
    analytics con legal sin consentimiento
    footer con header
    JSON con CSS
    produccion con experimentos

============================================================
FASE 1 - CIERRE DE CATALOGO
============================================================

Estado:

    completada

Resultado:

    5 mundos comerciales completos
    231 gadgets reales
    231 JSON individuales
    231 imagenes comerciales
    231 enlaces Amazon

Mundos:

    dolor-ergonomia
    outdoor-supervivencia
    viaje-tecnologia
    entrenamiento-recuperacion
    energia-autonomia

Energia-autonomia:

    completado
    redisenado conceptualmente
    ya no es mundo de cables, cargadores y powerbanks
    ahora es mundo de vida autonoma en camper, caravana, roulot y camping base

Indice final energia-autonomia:

    averias-pinchazos-bateria -> 6 gadgets
    estaciones-energia -> 5 gadgets
    electricidad-12v-230v -> 6 gadgets
    carga-exterior-camper -> 5 gadgets
    agua-ducha-depositos -> 6 gadgets
    frio-cocina-12v -> 6 gadgets
    solar-camper -> 5 gadgets
    habitabilidad-seguridad-camper -> 6 gadgets

Total energia-autonomia:

    45 gadgets comerciales reales

Estado:

    validado
    sin BOM
    sin mojibake
    sin descuadres JSON/imagen
    cards comerciales funcionando

============================================================
FASE 2 - LEGAL, AFILIACION Y COOKIES
============================================================

Estado legal base:

    completado parcialmente

Paginas creadas:

    /aviso-legal
    /politica-privacidad
    /politica-cookies
    /afiliacion-amazon

Archivos:

    templates/pages/aviso-legal.php
    templates/pages/politica-privacidad.php
    templates/pages/politica-cookies.php
    templates/pages/afiliacion-amazon.php

Footer:

    actualizado como zona legal

Footer actual:

    Aviso legal
    Privacidad
    Cookies
    Afiliacion Amazon

Hamburguesa:

    mantiene paginas editoriales de confianza

Hamburguesa actual:

    Metodo riguroso
    Fallos reales
    Claves tecnicas

Datos visibles actuales en aviso legal:

    Titular: Lucas Diaz Arias
    Email: lucasdiazarias85@gmail.com

Decision de privacidad:

    No publicar DNI ni domicilio personal durante la fase pre-apertura amplia.
    Antes de apertura publica definitiva se revisara cumplimiento legal aplicable.
    Se recomienda sustituir el email personal por email profesional del dominio cuando este disponible en Namecheap.

Estado visual legal:

    paginas compactas
    fondo verde/grafito continuo
    cards limpias
    CTA final integrado
    boton "Explorar mundos"
    sin BOM
    sin mojibake

Pendiente legal/cookies:

    banner cookies
    consentimiento para cookies no tecnicas
    carga de GA4 solo tras aceptar analitica
    posible actualizacion de politica de privacidad cuando se configure proveedor real de email/newsletter
    revisar datos legales definitivos antes de apertura amplia

============================================================
FASE 3 - AUDITORIA PRE-GITHUB
============================================================

Estado:

    completada

Acciones realizadas:

    limpieza legacy con guardias
    auditoria de catalogo
    auditoria de imagenes
    auditoria de rutas
    auditoria de BOM/mojibake
    auditoria PHP lint
    auditoria pre-commit

Legacy eliminado:

    assets-source
    data/_archive
    data/rankings
    data/scenarios
    data/test
    data/subcontexts
    app/core/gadget_engine
    app/engine
    app/monetization
    controladores legacy
    repositorios legacy
    templates/landing
    templates/pages/gadget
    templates/pages/scenario
    templates/pages/subcontext
    templates/components
    scripts
    storage/backups
    public/assets/images/worlds
    public/assets/images/landing

Resultado:

    catalogo intacto
    PHP lint sin errores
    rutas principales limpias
    sin basura critica
    repo preparado para GitHub

============================================================
FASE 4 - GITHUB
============================================================

Estado:

    completada

Repositorio:

    cikitraque13/GadgetSelection

Rama:

    main

Commit inicial:

    Initial production-ready GadgetSelection build

Archivos de despliegue creados:

    composer.json
    railway.json

Configuracion:

    aplicacion PHP plana
    router.php como router local/produccion

Estado:

    repo creado
    push realizado
    estructura del proyecto visible en GitHub
    sin carpetas legacy principales
    sin backups internos
    sin archivos grandes innecesarios detectados

============================================================
FASE 5 - RAILWAY TEMPORAL
============================================================

Estado:

    completada

Hosting:

    Railway

Repositorio conectado:

    cikitraque13/GadgetSelection

Configuracion:

    composer.json
    railway.json

Start command:

    php -S 0.0.0.0:$PORT router.php

Resultado:

    despliegue online
    URL temporal generada
    Home validada
    mundos validados
    needs validadas
    cards comerciales validadas
    paginas legales validadas
    404 validado
    imagenes cargando correctamente

Estado:

    Railway funcional

============================================================
FASE 6 - NAMECHEAP Y DOMINIO
============================================================

Estado:

    completada parcialmente

Dominio conectado:

    gadgetselection.com

Dominio activo:

    https://gadgetselection.com

Proveedor dominio:

    Namecheap

Hosting destino:

    Railway

Registros usados:

    CNAME @ -> tm7ksycm.up.railway.app
    TXT _railway-verify -> railway-verify=...

Estado:

    gadgetselection.com validado en Railway
    web accesible en dominio principal
    SSL activo

www.gadgetselection.com:

    pospuesto

Motivo:

    limite actual de dominio personalizado en el plan Railway

Decision:

    dominio oficial actual = https://gadgetselection.com

Pendiente futuro:

    activar www si se amplia plan Railway o se configura redireccion alternativa

============================================================
FASE 7 - OPTIMIZACION WEBP GLOBAL
============================================================

Estado:

    completada

Objetivo:

    reducir peso visual del sistema antes de apertura amplia

Backup previo:

    C:\Users\lucas\Desktop\GS_BACKUPS\GadgetSelection-clean-BACKUP-20260514-001240

Backup:

    618 archivos
    206,75 MB
    .git excluido
    numero de archivos coincide
    tamano total coincide

Proceso:

    prueba externa por bloque
    conversion WebP con Pillow
    validacion visual
    aplicacion por fases
    borrado de PNG solo tras validacion
    auditoria global final

Fases cerradas:

    Carrusel Home -> WebP cerrado
    public/assets/images/worlds -> eliminado por obsoleto
    Needs / heroes / indices -> WebP cerrado
    Gadgets dolor-ergonomia -> WebP cerrado
    Gadgets energia-autonomia -> WebP cerrado
    Gadgets entrenamiento-recuperacion -> WebP cerrado
    Gadgets outdoor-supervivencia -> WebP cerrado
    Gadgets viaje-tecnologia -> WebP cerrado

Resultado final:

    carousel -> 5 WebP / 0 PNG
    needs -> 43 WebP / 0 PNG
    gadgets -> 231 WebP / 0 PNG

JSON revisados:

    274

Estado JSON:

    todos apuntan a WebP

Peso antes:

    public/assets/images aprox 203,96 MB

Peso despues:

    carousel -> 0,70 MB
    needs -> 4,69 MB
    gadgets -> 16,45 MB

Total principal aproximado:

    21,84 MB

Reduccion:

    mas de 180 MB

Validacion:

    PHP clave OK
    sin BOM
    sin mojibake
    sin PNG/JPG en rutas principales
    auditoria final WebP global sin errores

Estado:

    optimizacion WebP global completada
    deploy validado en produccion

============================================================
FASE 8 - MOBILE UX
============================================================

Estado:

    en curso

Motivo:

    La version desktop esta validada, pero la experiencia movil necesita ajustes de densidad, jerarquia y scroll.

Regla:

    mobile no debe ser desktop reducido
    mobile debe ser una experiencia compacta y de decision

Header movil:

    decision aprobada:

        Logo GadgetSelection | Mundos | Hamburguesa

    No mostrar en barra movil:

        Soluciones
        Rankings
        Esenciales
        Gadgets

    Motivo:

        esas entradas ya se explican dentro de Home mediante:
            Accesos utiles
            Seleccion activa

    Archivo implicado:

        public/assets/header-footer.css

Home movil:

    pendiente de cierre final

    Objetivo:

        carrusel mas compacto
        accesos utiles mas densos
        seleccion activa mas usable
        footer menos pesado

    Archivo implicado:

        public/assets/home.css

Mundo / indice movil:

    parcialmente trabajado

    Archivos implicados:

        public/assets/landing.css
        public/assets/landing-variants.css
        templates/pages/world.php

Need movil:

    frente activo reciente

    Archivo implicado:

        public/assets/css/world-need.css

    Objetivo visual:

        primera vista de /dolor-ergonomia/dolor-cervical debe mostrar:
            breadcrumb
            DOLOR Y ERGONOMIA
            Dolor cervical
            descripcion
            boton azul
            imagen

        siguiente tramo:
            Seleccion GadgetSelection
            Gadgets recomendados: Dolor cervical
            cards

    Reglas:

        no tocar PHP
        no tocar JSON
        no tocar imagenes
        no tocar cards
        no tocar Amazon CTA
        no usar order
        no usar 100vh / 100svh
        no meter margin-top gigante
        no redisenar cards

    Bloques acumulados en world-need.css:

        GS NEED MOBILE HERO
        GS NEED MOBILE CARDS
        GS NEED MOBILE IMAGE BALANCE
        GS NEED MOBILE EYEBROW SPACING
        GS NEED MOBILE HERO RHYTHM
        GS NEED MOBILE HEADING SPACING

    Riesgo:

        acumulacion de parches CSS

    Decision:

        antes de seguir conviene auditar y consolidar world-need.css si se detectan contradicciones

Footer movil:

    pendiente de revision

Legal movil:

    pendiente de revision final

============================================================
FASE 9 - COOKIES Y GOOGLE ANALYTICS
============================================================

Estado:

    pendiente

Condicion previa:

    cerrar mobile UX basica

Objetivo:

    implementar banner de cookies
    permitir aceptar/rechazar
    enlazar politica de cookies
    guardar preferencia
    cargar GA4 solo tras consentimiento

Pendiente:

    obtener GA4 Measurement ID
    pasar informe al Director de metricas
    definir eventos
    definir conversiones
    implementar eventos
    validar medicion

Eventos candidatos:

    page_view
    header_nav_click
    home_carousel_world_click
    home_authority_need_click
    home_cta_essential_click
    view_world
    view_need
    amazon_outbound_click
    footer_legal_click
    newsletter_form_submit_attempt

Regla:

    no cargar GA4 antes de aceptar cookies analiticas

============================================================
FASE 10 - SEO TECNICO MINIMO
============================================================

Estado:

    pendiente

Elementos pendientes:

    favicon / diamante de marca
    robots.txt
    sitemap.xml
    canonical
    titles/metas si procede
    Search Console
    Open Graph si procede

Nota:

    El favicon es importante para imagen de marca, pero se pospuso porque mobile UX era mas urgente.

============================================================
FASE 11 - AUDITORIA FINAL PRE-APERTURA
============================================================

Pendiente cuando se cierren:

    mobile UX
    cookies
    GA4
    SEO tecnico minimo

Validar:

    rutas principales
    rutas legales
    404
    header desktop
    header movil
    Home desktop
    Home movil
    mundos
    needs
    cards
    botones Amazon
    velocidad
    WebP
    BOM
    mojibake
    PHP lint
    dominio
    SSL
    Git limpio
    Railway deploy verde

============================================================
CHECKLIST DE BLOQUEO ACTUALIZADO
============================================================

No hacer apertura amplia si ocurre alguno:

    mobile UX rota
    cookies sin consentimiento correcto
    GA4 cargando antes de aceptar
    sitemap/robots inexistente si se decide indexar
    enlaces Amazon rotos
    paginas legales ausentes
    rutas principales rotas
    imagenes rotas
    BOM
    mojibake
    errores PHP
    Git sucio sin control
    Railway deploy fallando

============================================================
ORDEN ACTUAL DE EJECUCION
============================================================

Desde este punto:

    1. Cerrar mobile UX:
        header movil
        Home movil
        mundo/indice movil
        need/cards movil
        legales/footer movil

    2. Consolidar CSS si hay parches acumulados:
        header-footer.css
        home.css
        world-need.css
        landing.css
        editorial.css

    3. Implementar favicon / diamante de marca.

    4. Implementar cookies + consentimiento.

    5. Integrar GA4 con consentimiento.

    6. Crear robots.txt y sitemap.xml.

    7. Auditoria final pre-apertura.

    8. Apertura controlada.

============================================================
FRASE DE CONTINUIDAD
============================================================

Continuamos GadgetSelection en produccion. El dominio https://gadgetselection.com funciona. GitHub y Railway estan activos. El catalogo esta cerrado con 5 mundos y 231 gadgets reales. Las imagenes principales estan optimizadas globalmente en WebP y la auditoria final WebP no dio errores. El documento 18 queda actualizado a v1.1 como plan de produccion ejecutado parcialmente. El frente activo es mobile UX, especialmente header movil, Home movil y paginas need moviles. La decision de header movil es Logo + Mundos + hamburguesa. La regla es no tocar PHP, JSON, imagenes, cards ni Amazon CTA durante ajustes mobile. Antes de seguir acumulando parches, se recomienda auditar y consolidar los CSS moviles.

============================================================
ADENDA 2026-05-15 — CIERRE MOBILE UX Y ESTADO POST-MOBILE
============================================================

OBJETIVO DE ESTA ADENDA

Registrar el cierre de la fase Mobile UX dentro del plan de producción de GadgetSelection.

Esta fase se ejecutó después de:

    cierre comercial completo
    deploy en Railway
    dominio gadgetselection.com activo
    optimización WebP global
    creación de páginas legales
    validación de Home y desktop

El objetivo fue cerrar la experiencia móvil antes de pasar a los siguientes frentes de producción.

============================================================
ESTADO MOBILE UX
============================================================

Estado:

    completado visualmente

Frentes móviles cerrados:

    Header móvil
    Home móvil
    Footer móvil
    Cookies móvil
    Legales móvil
    Hamburguesa editorial móvil
    Páginas Need móvil
    Mundos móvil

Regla de cierre:

    No tocar más CSS sin bug visual real.
    No seguir acumulando parches.
    No reabrir frentes visualmente aprobados.
    Si aparece un bug, auditar primero y tocar solo el frente afectado.

============================================================
AJUSTES REALIZADOS
============================================================

Header móvil:

    Logo GadgetSelection
    Mundos
    Hamburguesa

Home móvil:

    carrusel compacto
    accesos útiles claros
    selección activa usable
    separación correcta entre header y carrusel

Footer móvil:

    newsletter compactado
    paddings reducidos
    título reducido
    input y botón tocables
    enlaces legales ordenados

Cookies móvil:

    tarjetas normalizadas
    grid móvil corregido
    hero compacto
    CTA compacto

Legales móvil:

    aviso legal, privacidad y afiliación Amazon validados
    política de cookies corregida

Hamburguesa editorial móvil:

    /metodo-riguroso
    /fallos-reales
    /claves-tecnicas

    fondo oscuro continuo
    hero editorial alineado con lógica desktop
    panel visual secundario oculto en móvil
    tarjetas editoriales estabilizadas
    botón verde con sentido como acceso al contenido

Need móvil:

    hero de necesidad estabilizado
    heading comercial estabilizado
    cards móviles estabilizadas
    Amazon CTA intacto

Mundos móvil:

    hero de mundo auditado
    índice visual auditado
    cards de índice auditadas

============================================================
SANEAMIENTO CSS
============================================================

Archivo consolidado:

    public/assets/editorial.css

Resultado:

    estructura editorial y legal consolidada
    bloques de andamio/fix integrados
    mobile editorial y legal estabilizados

Archivos auditados y estables:

    public/assets/home.css
    public/assets/header-footer.css
    public/assets/css/world-need.css
    public/assets/landing.css
    public/assets/landing-variants.css

Decisión:

    home.css no se toca sin bug real
    header-footer.css no se toca sin bug real
    world-need.css no se toca sin bug real
    landing.css no se toca sin bug real
    editorial.css queda saneado y consolidado

============================================================
AUDITORÍA FINAL MOBILE UX
============================================================

Se realizó auditoría final de producción con user-agent móvil.

Rutas auditadas:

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

    rutas principales 200
    viewport meta presente
    CSS cargado
    clases esperadas presentes
    footer presente
    legal presente donde corresponde
    editorial presente donde corresponde
    needs presentes donde corresponde
    Amazon refs presentes en páginas comerciales
    sin backups internos
    PHP lint sin errores
    CSS clave sin BOM ni mojibake
    llaves CSS balanceadas

============================================================
ESTADO POST-MOBILE
============================================================

Estado general:

    catálogo cerrado
    dominio activo
    producción online
    WebP global cerrado
    legal base creado
    Mobile UX cerrado visualmente

Pendientes siguientes:

    banner cookies
    consentimiento
    Google Analytics solo tras consentimiento
    SEO técnico mínimo
    favicon / diamante de marca
    auditoría final pre-apertura
    apertura controlada

Condición:

    No iniciar medición ni nuevos frentes hasta que el director del proyecto lo indique.

============================================================
ACTUALIZACIÓN DEL ORDEN DE EJECUCIÓN
============================================================

Orden actualizado desde este punto:

    1. Mantener Mobile UX cerrado salvo bug real.
    2. Implementar banner cookies cuando se indique.
    3. Implementar consentimiento.
    4. Integrar Google Analytics solo tras consentimiento.
    5. Configurar eventos de medición.
    6. Implementar SEO técnico mínimo.
    7. Ejecutar auditoría final pre-apertura.
    8. Apertura controlada.

============================================================
REGLA POST-MOBILE
============================================================

No tocar más CSS por estética interna.
No limpiar world-need.css ni landing.css si visualmente están estables.
No reabrir Home, footer, cookies o editorial si están aprobados.
No mezclar cookies con Analytics sin consentimiento.
No cargar GA4 antes de aceptar cookies analíticas.

Si aparece bug real:

    1. Auditar.
    2. Leer archivo real.
    3. Tocar un solo frente.
    4. Validar.
    5. Commit pequeño.

============================================================
FRASE DE CONTINUIDAD ACTUALIZADA
============================================================

Continuamos GadgetSelection en producción con dominio https://gadgetselection.com activo. El catálogo comercial está cerrado con 5 mundos y 231 gadgets reales. La optimización WebP global está completada. La experiencia móvil queda cerrada visualmente y editorial.css fue saneado y consolidado. Los CSS móviles restantes han sido auditados y quedan estables. No se debe tocar más CSS sin bug visual real. El siguiente frente del plan de producción queda pendiente de indicación del director del proyecto.