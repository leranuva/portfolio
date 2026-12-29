# Portfolio V2 — Fase 1: estabilización

Rama: `feature/portfolio-v2`. Base revisada: `f0d43e791f930e71b71bdf3cefef70c0c2c36f95`.

## Alcance

- Conservar Laravel, Blade, Livewire, Filament y el modelo de despliegue actual.
- Evitar cambios de diseño, migraciones destructivas y activación de correo externo en esta fase.
- Seguir [las reglas del proyecto](project_rules.md).
- No modificar la configuración de producción ni desplegar automáticamente.

## Cambios iniciales

| Área | Cambio | Validación |
| --- | --- | --- |
| Datos | Seeder de demostración restringido a local/testing, transaccional y no destructivo | Pruebas de reejecución, edición previa, conservación de relaciones y rechazo en producción |
| Blog | El renderizador Markdown descarta HTML crudo y enlaces inseguros | Pruebas de contenido inseguro, enlaces HTTPS e imágenes de storage |
| CI | Build, pruebas PHP 8.3/8.4, formato de cambios y auditorías de dependencias | GitHub Actions |
| Documentación | Instalación reproducible con lockfiles y requisitos de Node corregidos | Revisión del README |
| Dependencias | Actualización dirigida de 30 paquetes Composer y corrección de Axios; assets publicados regenerados | Auditorías sin avisos en el candidato y CI obligatorio |

El seed de demostración puede volver a insertar registros faltantes; no es un mecanismo de sincronización ni de restauración. La coincidencia usa claves naturales (slug, nombre/categoría o etiqueta) y preserva registros existentes. No ejecutar seeders en producción.

El blog conserva Markdown, enlaces seguros e imágenes relativas; los artículos antiguos con HTML embebido pueden requerir revisión editorial antes del despliegue.

## Primera ejecución de CI (27 de diciembre de 2026)

[Run 52219185258](https://github.com/leranuva/portfolio/actions/runs/52219185258), commit `3e8abd8680e37d7161b277d8bc2c4e7de7511530`.

- PHP 8.2: build correcto y 25 pruebas aprobadas (99 aserciones).
- Composer audit: 106 avisos de seguridad sobre 26 paquetes, incluidos Laravel, Filament, Livewire y componentes Symfony. Existen avisos de severidad alta; se requiere una actualización de dependencias probada y volver a auditar.
- npm audit: un aviso moderado de Axios; el umbral de fallo alto no se alcanzó.
- Pint: un archivo con problemas de formato heredados; corregido en el siguiente commit.

Los avisos corresponden a los lockfiles existentes, no prueban que la aplicación haya sido explotada. No desactivar ni ignorar globalmente las comprobaciones. La remediación requiere resolver versiones compatibles mediante Composer y npm, regenerar los lockfiles y activos publicados de Filament/Livewire cuando proceda y repetir todas las pruebas antes del despliegue.

## Remediación de dependencias (27 de diciembre de 2026)

La resolución se realizó con los gestores de paquetes en una rama candidata aislada, sin editar manualmente los lockfiles ni usar `--ignore-platform-reqs`, `--force` de npm o reglas para ocultar avisos.

- [Intento con PHP 8.2](https://github.com/leranuva/portfolio/actions/runs/52220064181): el resolver confirmó que el OpenSpout corregido (4.33.1), requerido transitivamente por Filament corregido, necesita PHP 8.3 o superior.
- [Candidato validado con PHP 8.3](https://github.com/leranuva/portfolio/actions/runs/52220173865): 30 actualizaciones de paquetes PHP, ninguna instalación ni eliminación, cero avisos Composer, cero vulnerabilidades npm, build correcto y 25 pruebas aprobadas (99 aserciones).
- Laravel 12.71.0 → 12.78.0; Filament 5.11.2 → 5.12.7; Livewire 4.4.8 → 4.4.13; Laravel Pint 1.30.4 → 1.33.0; CommonMark 2.10.7 → 2.11.5; OpenSpout 4.28.5 → 4.33.1; Axios → 1.23.0. Se mantienen las versiones mayores del stack.
- Se regeneraron los assets de Filament y Livewire mediante los scripts oficiales del proyecto.
- Nuevo mínimo PHP 8.3; la configuración de plataforma Composer es 8.3.0. CI valida PHP 8.3 y 8.4, requisitos reales del runtime, coincidencia de assets, pruebas, Pint y ambos auditores (npm ahora incluye todos los niveles).

La versión PHP de Hostinger debe comprobarse y, si fuera necesario, actualizarse antes de desplegar; no se cambió el servidor.

## Validación de la rama de trabajo

[CI 52220461329](https://github.com/leranuva/portfolio/actions/runs/52220461329), commit `466c7d337486e01e3d15d910fd99f8f76a5c49e3`: los tres jobs terminaron correctamente. PHP 8.3 y 8.4: build correcto, 25 pruebas aprobadas (99 aserciones) por versión, requisitos reales y assets publicados verificados. Pint aprobó los cuatro archivos PHP modificados en la rama; Composer no reportó avisos de seguridad y npm reportó cero vulnerabilidades con el umbral de todos los niveles.

## Criterios para cerrar la fase

- [x] Build de producción correcto con Node 22.12+ en el candidato y en CI.
- [x] CI definitivo: pruebas de regresión y seguridad verdes en PHP 8.3 y 8.4.
- [x] CI definitivo: Pint de archivos PHP modificados y auditorías sin avisos.
- [x] Validar requisitos reales de PHP, extensiones, almacenamiento, configuración de colas y caché en Hostinger (staging; ejecución de jobs externos excluida).
- [x] Obtener una copia privada de base de datos y almacenamiento y comprobar restauración en un entorno aislado.
- [ ] Confirmar que los workers antiguos no reactivan envíos externos y revisar las recomendaciones de [seguridad](PLAN_SEGURIDAD.md).
- [x] Establecer baseline Lighthouse de laboratorio de la página principal de producción.
- [x] Revisar la navegación pública funcional y visual en staging protegido de Hostinger y establecer baseline Lighthouse de staging.
- [ ] Verificar inicio de sesión autorizado en Filament, el límite HTTP 429 y la denegación HTTP de archivos internos en staging.

## Límites y pasos posteriores

No se han actualizado dependencias ni ejecutado migraciones en producción; los cambios de dependencias están versionados únicamente en la rama de trabajo. No activar Brevo ni correos externos hasta completar la verificación de direcciones, idempotencia y controles de abuso. El despliegue requiere revisión y autorización separadas.

Fase 2: identidad visual, tokens de diseño, arquitectura de información y prototipos responsive. Mantener las URLs existentes hasta definir redirecciones y conservar los registros administrados por Filament.

## Validación operativa (28 de diciembre de 2026)

**Estado: fase 1 avanzada; validación pública de staging y Lighthouse completadas. Cierre condicionado a las comprobaciones de seguridad y administración restantes; no desplegar en producción ni iniciar fase 2.**

### Hosting y respaldos

Validación operativa parcial. Los detalles privados de infraestructura y respaldo se conservan fuera del repositorio. No se ha modificado ni desplegado la aplicación en producción. El cierre requiere comprobar restauración real en un entorno aislado y confirmar requisitos efectivos del runtime, almacenamiento, caché, colas y seguridad.

### Staging aislado

Se ejecutó un ensayo efímero con datos sintéticos de la rama candidata en GitHub Actions (rama separada `chore/portfolio-v2-operational-validation`), sin secretos o datos reales de producción:

- [Run 52405825882](https://github.com/leranuva/portfolio/actions/runs/52405825882): aprobado. PHP 8.3, MySQL 8.0, Composer, build Vite, migraciones y seeder de demostración, cachés de configuración/rutas/vistas y enlace de storage.
- HTTP 200: `/`, `/robots.txt`, `/sitemap.xml`, `/recursos/auditoria`, `/admin/login`.
- Exportación e importación SQL sintética en otra base, comparación de tablas y verificación de un archivo de storage restaurado: aprobadas. Correo en log, notificaciones y follow-ups desactivados. No se ejecutaron workers.
- Esto verifica el entorno de ensayo, no un despliegue en Hostinger. Falta validar un staging protegido e independiente, navegación autenticada, restauración real y configuración operativa.

### Línea base Lighthouse de producción

[PageSpeed Insights móvil](https://pagespeed.web.dev/analysis/https-ramironuva-com/8rcczr0t7mp9oxujuqfpu8?form_factor=mobile) · [escritorio](https://pagespeed.web.dev/analysis/https-ramironuva-com/8rcczr0t7mp9oxujuqfpu8?form_factor=desktop). URL evaluada: `https://ramironuva.com/`; 28/12/2026, 18:12 GMT-5; Lighthouse 13.9.0, HeadlessChromium 159, carga inicial, un informe por dispositivo (móvil Moto G Power emulado/4G lenta; escritorio emulado).

| Métrica | Móvil | Escritorio |
| --- | ---: | ---: |
| Rendimiento | 98 | 100 |
| Accesibilidad | 100 | 100 |
| Buenas prácticas | 96 | 96 |
| SEO | 100 | 100 |
| FCP | 1.7 s | 0.5 s |
| LCP | 2.0 s | 0.5 s |
| Speed Index | 1.7 s | 0.7 s |
| TBT | 0 ms | 0 ms |
| CLS | 0 | 0.001 |

Sin datos de usuarios reales disponibles en PSI; no confundir los resultados de laboratorio con Core Web Vitals de campo ni con una auditoría manual de accesibilidad. Lighthouse detectó errores de consola y recomendaciones de confianza/seguridad (CSP, HSTS, COOP, Trusted Types); revisar caso por caso.

Medición secundaria de hPanel Page Speed (18:07, misma fecha): móvil 31/100, FCP 2.0 s, LCP 2.3 s, SI 2.0 s, TBT 0 ms, CLS 0; escritorio 100/100, FCP 0.6 s, LCP 0.7 s, SI 0.8 s, TBT 0 ms, CLS 0.001. La gran discrepancia móvil requiere repetición bajo iguales condiciones y no debe promediarse con PSI. [Intento CLI Lighthouse de GitHub Actions](https://github.com/leranuva/portfolio/actions/runs/52405453501): móvil 403, escritorio NO_FCP; sin puntuaciones válidas, no se alteraron las defensas del servidor.

**Control de salida**: repetir Lighthouse en staging y producción con metodología equivalente y varias corridas para comparar la V2; verificar restauración del backup real, runtime CLI efectivo, almacenamiento, colas/caché y aislamiento de staging. Mantener los criterios operativos abiertos hasta contar con evidencia.

### Actualización del candidato y validación posterior

- [Resolución dirigida](https://github.com/leranuva/portfolio/actions/runs/52413101958): egulias/email-validator 4.0.4 → 4.0.7, league/commonmark 2.11.5 → 2.12.0, masterminds/html5 2.12.0 → 2.15.1, nette/php-generator 4.2.5 → 4.2.6, nette/utils 4.1.6 → 4.1.7 y symfony/polyfill-mbstring 1.43.3 → 1.44.1. Sin cambios de versión mayor, ni instalación o eliminación de paquetes; sin ocultar avisos.
- [CI definitivo del candidato](https://github.com/leranuva/portfolio/actions/runs/52413554141), commit `f089d0d2528055bf7d838ddf47c2d03b571dde75`: los tres jobs de formato/auditorías y build/pruebas PHP 8.3/8.4 están aprobados. Composer y npm sin avisos reportados en la resolución.
- [Paquete validado](https://github.com/leranuva/portfolio/actions/runs/52413634387): comprobación de integridad de artefactos. Se realizó el despliegue aislado de staging con protección de acceso y datos sintéticos; no se reutilizaron datos reales ni credenciales de producción.
- Restauración aislada de base de datos y almacenamiento reales verificada. Los respaldos y evidencias privadas no se publican en el repositorio.
- Validaciones del runtime, requisitos de Composer, migraciones, configuración de caché y colas, cachés de Laravel y enlace de almacenamiento aprobadas. Protección HTTP y exclusión de indexación comprobadas. Prueba de humo interna del kernel: portada, health check y sitemap responden correctamente. No equivale a una prueba autenticada mediante navegador.
- Pendiente: navegación autenticada, comprobación visual y funcional, auditoría Lighthouse de staging y revisión definitiva de mecanismos de ejecución programada/seguridad. Fase 1 permanece abierta; no iniciar fase 2 ni desplegar en producción.

### Validación real de staging protegido (28 de diciembre de 2026)

- Acceso HTTP autenticado y navegación pública comprobados mediante navegador de escritorio. Se detectó una excepción JavaScript (`Cannot redefine property: $persist`) que impedía el arranque de Alpine y afectaba al tema, filtros y menú móvil. Se eliminaron los registros duplicados de los plugins que ya integra Livewire 4, conservando el store de tema y `Livewire.start()` (commit `6d65aab7030cb9ccf2c37480048e80507ef77d7f`).
- [CI de la corrección](https://github.com/leranuva/portfolio/actions/runs/52416954831): tres jobs aprobados (PHP 8.3 y 8.4, pruebas/build, Pint y auditorías). [Regresión Chromium y paquete](https://github.com/leranuva/portfolio/actions/runs/52417075684): aprobado; prueba cambios de filtro, persistencia del tema, apertura/cierre del menú móvil y ausencia de errores JavaScript de página.
- Patch desplegado únicamente en staging tras verificar los hashes de los archivos. Se preservó una copia privada del manifiesto anterior. Sin cambios en base de datos o configuración de producción.
- Navegador real tras el patch: tema claro/oscuro y persistencia, filtros de proyectos, navegación a detalle y menú móvil comprobados; visualización responsive del formulario en viewport de 400 px; no se observaron errores rojos de consola tras la corrección.
- Contacto: validación de campos obligatorios; envío de un registro sintético exitoso confirmado en la base aislada (un lead, un mensaje y un evento de creación; cola vacía). Notificaciones y seguimientos externos desactivados; correo en log. No se probaron integraciones externas deliberadamente. Los proyectos y blog de staging usan datos de demostración, no equivalen a validar todo el contenido real.
- Página de acceso al panel Filament visible. El inicio de sesión autorizado no se ha completado; no se dejó una cuenta administrativa temporal activa. La prueba de administración permanece pendiente.

### Baseline Lighthouse de staging

Portada autenticada, Microsoft Edge DevTools, Lighthouse 13.6.0, Chromium 159, 28/12/2026, aproximadamente 19:36–19:38 GMT-5, una navegación por dispositivo. Móvil Moto G Power emulado, 4G lenta. Resultados de laboratorio:

| Métrica | Móvil | Escritorio |
| --- | ---: | ---: |
| Rendimiento | 97 | 100 |
| Accesibilidad | 100 | 100 |
| Buenas prácticas | 100 | 100 |
| SEO | 63 | 63 |
| FCP | 1.7 s | 0.5 s |
| LCP | 2.3 s | 0.6 s |
| Speed Index | 1.7 s | 0.5 s |
| TBT | 25 ms | 0 ms |
| CLS | 0 | 0.001 |

La única auditoría SEO fallida observada es la exclusión de indexación deliberada de staging. No eliminar la protección ni el noindex para elevar la puntuación. La auditoría se realizó con una sesión autenticada; los valores de staging y PSI producción no representan una comparación controlada, debido a diferencias de versión, entorno y datos. No hay datos de campo. Se recomienda conservar varias ejecuciones con un protocolo común antes de comparar resultados de V2. Los JSON originales no se han archivado; los valores se registraron a partir de los informes visibles.

### Control de salida actualizado

Validación funcional pública, visual responsive, regresión JavaScript y baseline Lighthouse de staging completados. Siguen pendientes: comprobar el acceso autorizado a Filament, denegaciones HTTP de archivos internos, respuesta 429 real en staging y revisión definitiva de workers/cron e integraciones según el plan de seguridad. La inspección puntual no sustituye la comprobación de tareas programadas. No iniciar fase 2 hasta resolver estos puntos o acordar expresamente un cambio en los criterios. Producción permanece sin despliegue V2 ni cambios de configuración.
