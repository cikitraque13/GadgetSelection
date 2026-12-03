PROYECTO: GadgetSelection
DOCUMENTO: ESTANDAR DE TRABAJO OPERATIVO
VERSION: v1.0
ESTADO: vigente
ULTIMA_ACTUALIZACION: 2026-05-11
AUTORIDAD: operativa subordinada a docs/operations/17

NOTA DE ESTADO 2026-12-03 (Europe/Madrid)

Este documento es el estandar de trabajo del 2026-05-11. Se conserva como historico. El cuerpo no se reescribe.

El estado operativo actual esta en la nota de autoridad 2026-12-03 ~07:50 de docs/operations/17-ESTADO-ACTUAL-GADGETSELECTION-2026-05-08.md, que gobierna el estado vivo. El cuerpo de mayo de 17 se conserva como historico. Esta manana este parrafo llego a citar como actuales el codigo 1093bc8 y el SUCCESS sobre 6716526 a las 04:54; eso ya no es el estado actual.

Registro de ~07:20: en ese momento el codigo del sitio estaba en a458a1f45947a17a2ef25c4c787e4065505055fb, con SUCCESS 9cb0dc64 a las 06:53 Madrid; local con una rama (main) y 0 tags; GitHub con main, 0 tags y las refs ocultas refs/pull/1/head y refs/pull/2/head. Ese estado horario queda sustituido por la nota de autoridad ~07:50 del documento 17.

Registro de ~07:22: Backups (C:\Users\lucas\Desktop\GadgetSelection\Backups) quedo vacia tras eliminar las copias de preview sobre las 07:14 y gold-freeze-2026-12-03.zip sobre las 07:16, con autorizacion explicita. El gold freeze quedo pendiente de regenerar. Local: solo main, 0 tags. GitHub: main, 0 tags, y las refs ocultas. Codigo del sitio a458a1f. El despliegue Railway vigente justo antes del commit e0656ac era 1145d6dd, entonces SUCCESS, commit 5e61785, 07:14 Madrid; ya no es el despliegue actual (ver nota de autoridad ~07:50 en el documento 17: a6687f2d, SUCCESS, sobre e0656ac). .gitignore cubre /labs/, /preview/, /Backups/ y storage/* salvo .gitkeep.

NOTA DE AUTORIDAD 2026-12-03 ~07:50 (Europe/Madrid)

Estado actual, verificado a las 07:47 (Europe/Madrid). Estas ediciones no estan en ningun commit.

- HEAD y origin/main: e0656acfa1d7604a4bb9c1e0bb6d61d63825a0d3. Codigo del sitio: a458a1f. Local: solo main, 0 tags. GitHub: 1 Branch, 0 Tags, y las refs ocultas de los pull request 1 y 2; no se afirma que GitHub tenga solo main.
- Unico entorno de GitHub: Gadgetselection_Project / production.
- Pagina del repo: Deployments 12. Observacion 07:41: la API publica seguia devolviendo 94 registros; no se afirma que la API devuelva 12. Detalle en el documento 17.
- Railway: despliegue a6687f2d, SUCCESS, sobre e0656ac, 07:23 Madrid. El sitio https://gadgetselection.com/ responde HTTP 200.
- C:\Users\lucas\Desktop\GadgetSelection\Backups esta vacia. El zip anterior se elimino sobre las 07:16. El gold freeze nuevo queda pendiente; no se ha generado.

OBJETIVO

Fijar la forma correcta de trabajar en GadgetSelection-clean.

Este documento convierte la metodologia validada en regla operativa.

MANDATO

No se trabaja a ciegas.
No se abren varios frentes a la vez.
No se corrige una capa que no contiene el problema.
No se redisenia el motor cuando el problema es dato.
No se toca CSS cuando el problema es imagen.
No se toca JSON cuando el problema es visual.

SECUENCIA OPERATIVA POR NECESIDAD

    1. Auditar indice real.
    2. Confirmar necesidad.
    3. Hacer prospeccion Amazon por funcion.
    4. Seleccionar productos reales.
    5. Guardar imagenes en la carpeta canonica.
    6. Recibir TXT con enlace, titulo y precio.
    7. Definir naming final.
    8. Auditar imagenes contra productos reales.
    9. Renombrar imagenes si hace falta.
    10. Crear JSON individuales.
    11. Validar JSON.
    12. Validar imagenes.
    13. Validar affiliate_url.
    14. Validar price.
    15. Validar mojibake.
    16. Validar BOM.
    17. Revisar localhost.
    18. Corregir solo la pieza minima.
    19. Pasar a la siguiente necesidad.

REGLA DE VALIDACION

Una necesidad no se considera cerrada hasta que:

    JSON validos
    imagenes OK
    affiliate_url OK
    price OK
    sin mojibake
    sin BOM
    localhost verde

REGLA DE IMAGENES CRUZADAS

Si dos cards muestran imagen intercambiada y los JSON apuntan a los nombres correctos:

    se intercambian los nombres fisicos de las imagenes
    no se toca JSON

REGLA DE TXT REAL

El TXT del usuario manda sobre la prospeccion previa.

Si el producto real cambia:

    cambia naming
    cambia JSON
    cambia imagen esperada
    cambia ranking si hace falta

REGLA DE MUNDOS

No mezclar mundos.

Dolor y ergonomia:

    dolor, postura, ergonomia, recuperacion pasiva en casa

Outdoor y supervivencia:

    mochila, ruta, exterior, emergencia, lluvia, agua, luz

Viaje y tecnologia:

    aeropuertos, hoteles, trenes, aviones, movilidad tech

Entrenamiento y recuperacion:

    entrenamiento, medicion, movilidad, recuperacion activa, pasiva y termica

Energia y autonomia:

    camper, rulot, vanlife, estaciones electricas, SAI, autonomia prolongada

REGLA DE DOCUMENTACION

El documento 17 es estado operativo vivo.

docs/system contiene reglas generales actuales.
docs/system no debe contener sistema antiguo de asistentes.
docs/system no debe contener reglas de chats, roles antiguos, prompts o gobernanza de asistentes.

CIERRE

La maquina ya existe.
El trabajo es meter combustible bueno:

    producto bueno
    naming limpio
    JSON validado
    imagen correcta
    localhost verde