# Portfolio V2 — Plan de lanzamiento y recuperación

**Fecha:** 2026-12-29 (America/New_York) · **Estado:** preparado para revisión; NO autorizado para ejecución en producción.

Este documento es un runbook de una futura operación, no un registro de un despliegue. La preparación se realiza exclusivamente en `feature/portfolio-v2`; no autoriza merge, etiqueta de release, acceso a producción, cambios de DNS, cuentas, correo, cron ni transferencia de datos o medios. Staging conserva HTTP Basic y noindex. La autorización anterior para pruebas y publicaciones de staging no se extrapola a producción. Seguir [reglas del proyecto](project_rules.md), [seguridad](PLAN_SEGURIDAD.md) y [Hostinger](DEPLOY_HOSTINGER.md).

## 1. Identificación del candidato y límites

| Elemento | Evidencia |
| --- | --- |
| Aplicación desplegada en staging | `6fd71de707f21b63a5ef9b1572c619494ada3468` (QA-01) |
| CI del candidato | [#54](https://github.com/leranuva/portfolio/actions/runs/52674469998): cuatro jobs correctos |
| HEAD documental al iniciar este plan | `a2cdc42b4e49ccf58bb1fe78955861c393bd101b`, [CI #55](https://github.com/leranuva/portfolio/actions/runs/52675989696): cuatro jobs correctos |
| Comparación Git inicial | `main` en `f0d43e791f930e71b71bdf3cefef70c0c2c36f95`; feature 55 commits por delante, 0 por detrás. Es una observación de Git, no evidencia de la revisión instalada en producción. |
| Migración nueva respecto a main | `2026_12_29_000000_create_project_demos_table.php`, crea tabla con FK a proyectos e índice de publicación; su down elimina la tabla. |
| Artefacto staging del candidato | #18208404767, ZIP SHA-256 `92379c84e1a5d3b2d425d1455a2fad4fd397a3cdd0b12ff944c4f6cf927ebcf6`; el tar interno se verificó. Solo contiene build de frontend, NO es un paquete completo de aplicación. |
| QA y restauración | [QA final con addendum](PORTFOLIO_V2_FINAL_QA.md), [fase 3.3](PORTFOLIO_V2_PHASE_3_3.md), [QA integral](PORTFOLIO_V2_QA_INTEGRAL.md) |

El candidato de aplicación está validado en una muestra de staging. MySQL 8.0 aislado, PHP 8.3/8.4, auditorías y build pasaron en CI. Las últimas mediciones Lighthouse móviles de inicio, galería y demo BlueDraft son 100/100/100/69, 100/100/100/69 y 99/100/100/69 (rendimiento/accesibilidad/buenas prácticas/SEO); LCP 0,9/1,1/1,8 s; CLS 0 en las tres. Son ejecuciones individuales de laboratorio; el 69 SEO pertenece al staging protegido. Narrador verificó el menú; no es certificación WCAG global.

La restauración aislada de fase 3.3 verificó 21 tablas, recuentos de muestra y archivos de almacenamiento, build y código; la base de ensayo se eliminó. La copia posterior QA-01 se verificó pero no se restauró de nuevo. Ninguna es una restauración de producción ni prueba de RTO/RPO.

**Decisión actual: NO-GO para publicación.** Sí procede preparar un release. La decisión solo cambia tras cumplir o aceptar expresamente las puertas de salida según se indique abajo.

## 2. Matriz de puertas de salida

| ID | Control | Estado inicial | Condición de GO / evidencia |
| --- | --- | --- | --- |
| G01 | QA-01 / teclado / Narrador | Aprobado en candidato | Mantener resultados a 400%, 320×320 y 640×360; no reabrir QA-01. |
| G02 | CI de candidato | Aprobado en SHA citado | Repetir ante cambios de código/dependencias; CI del SHA exacto de promoción; auditorías actualizadas. |
| G03 | Compatibilidad | Parcial | Safari/WebKit, Firefox/Gecko y dispositivos físicos iOS/Android no comprobados; propietario no dispone de dispositivos y rechazó instalar Firefox. Retest Brave poscorrección y fallback sin JS pendientes. Completar o aceptar riesgo por escrito antes de GO; no declarar equivalencia entre emulación y dispositivo. |
| G04 | Accesibilidad ampliada | Parcial | Verificar lector real en demos, formulario, validaciones y recurso; ambos temas, 200/400%, teclado, movimiento reducido y no-JS. Si aparece impedimento crítico, corregir. |
| G05 | Rendimiento | Aprobado en muestra / ampliación pendiente | Medir tres veces por ruta/perfil con metodología común; guardar resultados y mediana, investigar regresiones. Presupuesto propuesto: rendimiento ≥90, accesibilidad automatizada ≥95 (objetivo 100), buenas prácticas ≥95, LCP ≤2,5 s, CLS ≤0,1. No confundir laboratorio con datos de campo. |
| G06 | Contenido | Pendiente de aprobación para publicación | Propietario aprueba texto, URLs, imágenes, artículos, fechas y derechos; importar únicamente datos aprobados. |
| G07 | Inventario destino / seguridad | No ejecutado | Autorización independiente; confirmar realidad instalada y requisitos. Resolver riesgo de vulnerabilidades por separado si procede. |
| G08 | Backup y rollback destino | No ejecutado | Copia privada verificable, ensayo aislado de restauración, RTO/RPO acordados y release anterior recuperable. No sustituir por copia staging. |
| G09 | Migración e integraciones | No ejecutado | Previsualización sin escritura, mapa de datos, revisión de conflictos, ensayo seguro, configuración final/cola y política de correo aprobados. |
| G10 | Autorización de publicación | Pendiente | Propietario aprueba SHA, contenido, ventana, plan de rollback y riesgos residuales. |
| G11 | Smoke y SEO público | Futuro postdespliegue | Comprobar rutas, seguridad y datos antes de declarar éxito; canonical, indexabilidad, sitemap y métricas del dominio autorizado. |

G07–G10 son bloqueantes y no se dispensan mediante un resultado Lighthouse alto. Las limitaciones G03–G05 pueden requerir una aceptación explícita de riesgo con justificación y alcance; ninguna aprobación equivale a certificar accesibilidad universal. Una incidencia crítica de seguridad, pérdida de datos, funcionalidad de contacto o acceso administrativo bloquea el lanzamiento.

## 3. Preparación del candidato (sin producción)

- [ ] Revisar diff `main...feature/portfolio-v2` justo antes de autorizar. Confirmar que main no cambió y que no hay cambios inesperados, secretos, archivos de pruebas ni dependencias nuevas sin revisión.
- [ ] Fijar SHA de fuente y sus lockfiles; preparar revisión/PR sin fusionar solo bajo aprobación de esa operación. Mantener reglas sin inline, DRY y modularidad.
- [ ] Ejecutar CI y repetir QA pendiente. El workflow actual solo ejecuta MySQL 8.0 y archiva assets en la rama feature exacta; un CI verde posterior en main no demuestra por sí solo MySQL. Si el SHA/árbol de merge difiere, verificar el contenido resultante y repetir explícitamente MySQL y generación de assets para ese candidato; no desplegar una mezcla de revisiones.
- [ ] Conservar artefacto inmutable de build del CI (retención actual 7 días) y su checksum, o regenerar desde el SHA autorizado y validar el resultado si caducó. No usar un paquete viejo por equivalencia supuesta.
- [ ] Construir paquete completo en checkout limpio: fuente, `vendor` de `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction`, assets CI `public/build`, assets publicados de Filament/Livewire coherentes con locks, migraciones. Validar plataforma real PHP 8.3+, extensiones, lockfiles, asset manifest y check de hashes. No ejecutar Composer con requisitos ignorados.
- [ ] El script `prepare-hostinger.ps1` es una herramienta local de empaquetado, reconstruye el build y crea directorios de storage vacíos. No usarlo como sincronización destructiva: verificar manifest y sustituir el build por el validado si corresponde. Excluir `.env` real, bases locales, datos del usuario, cachés, logs, `.git`, `node_modules`, `public/hot`, enlaces de storage y basura de desarrollo. Un archivo nuevo debe extraerse fuera de public_html.
- [ ] Probar el paquete íntegro en un entorno staging/ensayo privado aislado, sin reemplazar datos reales del staging activo sin aprobación. Verificar integridad de todos los archivos y registrar SHA, lockfiles, artefacto, checksums, fecha y resultado. Mantener autenticación y noindex.

## 4. Plan de datos y contenidos

Git despliega lógica y assets, no los registros editoriales ni los medios privados administrados desde Filament. No importar una BD de staging sobre producción, no ejecutar `db:seed`, ni copiar `.env`, APP_KEY, cuentas, tokens, leads, mensajes, eventos, colas o datos de prueba. No renumerar IDs existentes. El inventario de destino se realizará solo tras autorización; todo ID y conteo de producción está aún por determinar.

| Entidad | Clave de reconciliación | Contenido propuesto / decisión requerida |
| --- | --- | --- |
| Proyecto BlueDraft | slug `blue-draft-project` | Enlace `https://bluedraft.cc/`; problema, solución, funcionalidades verificables, sin métricas inventadas. |
| Flat Rate Imports | slug `flat-rate-imports-quoting-system` | Aplicación `https://flatrateimports.com/`; cotizador `https://flatrateimports.com/cotizador`. |
| E-commerce / Task Management | slugs existentes | E-commerce en desarrollo; Task Management sin URL pública confirmada; no presentarlos como aplicaciones terminadas ni repositorios reales si no se proporcionan. |
| Demos públicas | proyecto por slug + tipo external + URL exacta aprobada | Flat Rate Imports y BlueDraft; ambas aplicaciones públicas, no sandboxes. IDs staging 1/2 son únicamente referencia; en producción usar IDs asignados, probar enlaces y sitemap según destino. |
| Imágenes de demos | archivo privado aprobado + SHA-256 + propietario lógico | Cover/capturas reales, formato JPEG/PNG/WebP y dimensiones/MIME. BlueDraft: cover y dos capturas (servicios y primer paso de cotización vacío); FRI: medios autorizados existentes. No inventar capturas ni copiar storage completo. |
| Artículos | slug `audit-before-automation`, `reliable-quotation-workflow` | Fuentes Markdown en [editorial](editorial/); aprobar publicación explícitamente, título, excerpt, contenido, autor y fecha; almacenamiento UTC, presentación America/New_York. |
| Configuración editorial | claves existentes, allowlist de campos | Revisar perfil, contacto público, CTA, enlaces, SEO, CV, servicios, habilidades y contadores; preservar configuraciones ajenas. “Live projects shown: 2” solo si el contenido aprobado lo acredita. |
| Leads/mensajes/eventos/admin/settings privados | conservar destino | Excluir de exportación editorial, no sobrescribir. |

Procedimiento propuesto: inventario destino bajo acceso restringido; generar manifiesto editorial de campos permitidos, rutas relativas, hashes y claves; producir vista previa de altas/cambios/sin cambio/conflicto por clave sin mostrar datos personales; propietario aprueba cada cambio material. En caso de duplicado de clave o destino distinto, detener esa entidad, resolver manualmente y regenerar vista previa. Ensayar sobre una BD privada desechable autorizada. La importación debe ser idempotente y transaccional para registros; no usar IDs staging ni upserts ciegos. Copiar y verificar previamente archivos aprobados en el disco local privado (`storage/app/private/project-demos` según configuración efectiva), con nombres válidos y sin sobrescribir archivo distinto; registrar cambios para reversión. Las referencias en `cover`/JSON `screenshots` deben apuntar a los archivos verificados. Mantener borradores no publicados hasta pasar validación de modelo. Registrar mapa de IDs destino, hashes, antes/después y recuentos de filas editoriales. Si falla la transacción, conservar/restaurar las referencias previas y poner medios nuevos en cuarentena privada; no borrar medios existentes. No existe aún un importador final ejecutado en esta fase: seleccionar implementación revisable o Filament según volumen, con prueba en staging antes de producción.

## 5. Preflight futuro de Hostinger (solo con autorización separada)

Registrar comprobaciones sin exponer credenciales; nunca copiar secretos en chat/Git. Detener ante cualquier diferencia de entorno:

- [ ] Dominio explícito `ramironuva.com`, document root de destino y rutas resueltas; la app privada, `.env` y backups fuera del alcance HTTP. No reutilizar rutas de staging ni presuponer que el esquema de directorios es igual.
- [ ] Identificar código/lockfiles instalados, versión PHP web y CLI (8.3/8.4), extensiones y motor/versión MySQL reales; revisar compatibilidad, disco libre (paquete + backup + recuperación) y permisos. El lockfile de main no certifica el estado real. Si hay vulnerabilidad activa, evaluar hotfix mínimo separado del rediseño.
- [ ] Revisar `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://ramironuva.com`, APP_KEY existente (preservar), BD destino y usuario correcto, sesión segura, caché compartida con lock, storage/symlink y canonical. No generar clave nueva, no sobreescribir configuración.
- [ ] Verificar allowlist `ADMIN_EMAILS` y cuenta real autorizada; no crear admin de prueba persistente. Revisar permisos, logs, cron, colas y trabajos pendientes/fallidos, integración SMTP/Turnstile/Calendly/Brevo. Preservar su estado anterior y acordar suspensión de automatizaciones; no habilitar envíos externos, reservas ni webhooks nuevos como efecto colateral.
- [ ] Confirmar estado antes de migración, tablas/recuentos no sensibles y migraciones pendientes. No ejecutar migrate:fresh, reset, refresh, seed ni rollback global.

## 6. Backup, restauración y decisión de ejecución

Antes de cambiar destino: ventana de mantenimiento y responsable aprobados, aviso adecuado, pausa de escrituras/edición y ejecución de jobs según constatación real. Verificar que solicitudes y cron están contenidos; calcular snapshot consistente, con MySQL y almacenamiento coordinados. Mantener copia Hostinger y, dentro de ubicación privada, copia de aplicación anterior completa (source, vendor, manifest/assets), storage público y privado, configuración protegida, dump consistente de BD, estado previo de cron/colas y metadatos. No publicar nombres de usuarios, secretos ni datos personales en evidencias. Comprobar tamaño, permisos, checksum, legibilidad, descompresión y recuentos; comprobar el dump mediante restauración en destino desechable aislado expresamente autorizado, nunca sobre la BD activa. Validar esquema, tablas, recuentos representativos, medios y, si es viable, arranque de la versión anterior sin conexiones externas. Retener copia y revocar credenciales temporales al terminar. No considerar restauración de staging como cumplimiento de este control.

**Objetivos propuestos, por confirmar:** ventana y RTO ≤30 min desde orden de rollback; RPO sin pérdida de escrituras aceptadas desde el corte consistente. Son objetivos, no garantías; medir ensayo real y ajustar ventana. Si no es posible contener escrituras o reconciliar datos posteriores, no publicar. Registrar horario en America/New_York y UTC, responsable, último checkpoint seguro y hora límite de decisión; reservar tiempo suficiente dentro de la ventana para rollback. No ampliar alcance por presión de tiempo.

## 7. Secuencia futura de despliegue (NO ejecutar ahora)

Usar [guía Hostinger](DEPLOY_HOSTINGER.md) adaptada a los paths comprobados. Secuencia conceptual; no es un script listo para ejecutar en cualquier hosting.

| Orden | Acción y checkpoint |
| --- | --- |
| 1 | Obtener GO explícito para revisión final, merge y publicación; proteger main según flujo acordado. Confirmar SHA final y artefacto del árbol autorizado, CI/Mysql y evidencia. |
| 2 | Validar preflight, package checksum y espacio. Preparar release privado completo sin alterar el activo. Confirmar posibilidad de switch de directorio/symlink según Hostinger; si no existe, hacer actualización controlada en mantenimiento con lista de archivos y recuperación previa. No modificar DNS ni dominio sin necesidad/aprobación. |
| 3 | Contener nuevas escrituras y workers; generar backup consistente y registrar estado. Guardar copia anterior; si backup/restauración no verificados, NO-GO. |
| 4 | Activar mantenimiento y verificarlo. Mantener configuraciones privadas y almacenamiento persistente, preparar release nuevo y comprobar plataforma. Validar `php artisan migrate:status` y previsualización de migraciones; examinar DDL esperado. |
| 5 | Solo tras verificar BD y destino: ejecutar migraciones pendientes revisadas con `php artisan migrate --force`. Verificar tabla `project_demos`, FK, índices y migraciones existentes; no presuponer que es la única pendiente en destino. |
| 6 | Aplicar transferencia editorial aprobada en el nuevo candidato (medios verificados, transacción/idempotencia, mapa de IDs). Revalidar recuentos de datos preservados y contenido. |
| 7 | Activar release según mecanismo confirmado, comprobar document root, storage, manifest y cachés Laravel (`php artisan config:cache`, `route:cache`, `view:cache`), reiniciar exclusivamente procesos requeridos por configuración autorizada. No recrear symlinks correctos ni tocar otros sitios. |
| 8 | Smoke de administración y rutas con acceso de operador mientras mantenimiento lo permita, sin enviar mensajes reales; abrir tráfico cuando pasen controles. Si falla algo crítico, rollback sin esperar a la auditoría completa. |
| 9 | Smoke de acceso público, SEO, seguridad y métricas; observar logs y leads sin divulgar datos. Mantener automatizaciones externas pausadas hasta aprobación y validación independiente. |
| 10 | Registrar resultados, release activo, checksums, cambios, hora y estado de cron/cola. Etiqueta/release Git y comunicación solo cuando haya autorización y éxito. Mantener staging protegido. |

## 8. Smoke test y verificación posterior (destino autorizado)

| Prueba | Resultado mínimo esperado |
| --- | --- |
| Inicio y anchors históricos | 200, navegación Work/Services/About/Insights/Contact, tema, CTA, sin error ni recursos rotos. |
| Proyectos | URLs de slugs históricos 200 para publicados; enlaces reales correctos; no clicar formularios externos. Borradores 404. |
| Demos | `/demos`, filtros, ambos detalles con IDs reales del destino, imágenes y media autorizada; borrador/medios no publicados 404, preview privada no autorizada denegada. |
| Blog | Artículos aprobados por slug, fechas correctas, links relacionados; borradores/futuros no accesibles. |
| Captación | Formulario muestra labels, errores y límites; persistencia de lead/contact/evento y descarga CSV con sesión válida, denegación sin solicitud. Prueba sintética en ventana controlada únicamente con autorización, limpieza selectiva y verificada, sin correo real. No bombardear producción para probar límites. |
| Filament | Cuenta real/allowlist y permisos del usuario autorizado, acceso denegado a no autorizados; no guardar credenciales ni hacer cambios no relacionados. |
| Seguridad | `.env`, backups, .git y logs inaccesibles sin exponer contenido; HTTPS sin alertas, sesión segura, debug off, headers/caché adecuados. Revisar que no se filtren URL, paths o auth de staging. |
| SEO | robots.txt y sitemap.xml 200, URLs canónicas HTTPS de destino, sitemap solo publicados; no importar noindex/Basic Auth de staging. No desactivar protección del staging. Solicitar indexación solo si autorizado. |
| Rendimiento | Lighthouse móvil/escritorio con condiciones comparables; guardar reportes sin datos personales. No tomar una puntuación aislada como mejora de campo. |
| Procesos | Jobs/failed_jobs, cron/worker según configuración acordada; no duplicar scheduler. SMTP y seguimientos solo después de aprobación y pruebas de entregabilidad; comprobar firma de webhook si se configura y no iniciar reservas. |

Monitorear primeros 15, 30 y 60 min y revisiones propuestas a 24/72 h: respuestas 5xx, tiempos, errores PHP/DB/queue, captación y descarga, volumen anómalo, seguridad de archivos, enlaces, indexabilidad. Comparar con baseline de destino tomada antes del cambio bajo autorización. No afirmar conversión mejorada sin denominador y evidencia real. Responsable debe confirmar duración del seguimiento.

## 9. Criterios y procedimiento de rollback

Disparadores inmediatos: error grave de inicio/ruta crítica, fallo de migración o integridad/seguridad, exposición de datos, administración indisponible, pérdida o duplicación de leads, recursos/manifest incorrectos sin arreglo inmediato, o falta de tiempo de recuperación según la ventana. Performance fuera de presupuesto debe investigarse contra variación y baseline; decidir reversión si afecta flujos críticos. No intentar una cadena de hotfixes no probados en producción.

1. Orden de rollback por responsable, contener tráfico/escrituras y cron; registrar incidente y revisión activa sin divulgar datos.
2. Restablecer release anterior verificado (fuente, vendor, build y manifest) con las rutas comprobadas y configuración del destino preservada; reconstruir cachés de la versión previa; restaurar proceso anterior solo si seguro.
3. La migración nueva es aditiva pero su `down()` elimina `project_demos`. Preferir rollback de aplicación que deje la tabla intacta **solo si** compatibilidad del release previo fue ensayada, evitando pérdida de datos. No ejecutar rollback global ni eliminar tabla para resolver un error de assets. MySQL DDL no garantiza reversión transaccional completa.
4. Si hubo importación editorial, reconciliar únicamente los registros y medios afectados con el manifiesto, conservar IDs anteriores y detectar ediciones posteriores; no purgar medios indiscriminadamente. Si hay corrupción de BD, escalar; restaurar BD solo con confirmación expresa del responsable, backup verificado y procedimiento que preserve/reconcilie escrituras posteriores. Nunca sobrescribir nuevos leads por restauración ciega de snapshot.
5. Validar release previo: rutas clave, administración, persistencia, seguridad, almacenamiento, cola y canonical; reabrir tráfico tras prueba mínima. Mantener incidentes/evidencia en privado. No intentar relanzar hasta revisión de causa y CI/QA nuevos.

## 10. Registro de decisión (completar por responsable)

| Campo | Valor actual |
| --- | --- |
| Responsable / aprobador | Pendiente |
| SHA definitivo y artefacto integral | Pendiente de congelar |
| Aprobación editorial de producción | Pendiente |
| Riesgos G03–G05 y aceptación específica | Pendiente |
| Ventana / duración / límite rollback | Pendiente |
| Backup destino y restauración aislada | Pendiente, no autorizados |
| Configuración / cron / correo | Pendiente de inventario y aprobación |
| GO / NO-GO / hora | NO-GO — preparación solamente |

Este plan introduce propuestas operativas (objetivos de recuperación, presupuestos de laboratorio, intervalos de observación y revisión por clave) que deben confirmarse con el propietario. No se ha preparado ni probado un paquete completo de producción ni un importador editorial final, accedido al servidor público, cambiado configuración, fusionado ramas, publicado una etiqueta ni desplegado. El siguiente trabajo seguro es cerrar G03–G05 y preparar/ensayar el paquete y manifiesto editorial **en staging aislado**, sin tocar producción. Una ventana de lanzamiento se decide por separado.
