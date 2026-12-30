# Portfolio V2 — Fase 2.10: consolidación técnica

Fecha: 29 de diciembre de 2026. Alcance exclusivo: feature/portfolio-v2 y staging. Sin cambios en main ni producción.

## Implementación

- Servicio de imágenes de demos con variantes WebP de 480, 768, 1200 y 1600 px, sin ampliar imágenes, límite de 8 MP y 4 MiB, fallback al original. El componente responsive reutilizable conserva dimensiones y prioridad; originales siguen disponibles.
- Caché de servidor privada de 24 horas por ruta y tamaño, invalidada por huella de contenido. Las rutas comprueban publicación de demo y proyecto antes de acceder a la variante. Los medios siguen con private/no-store y nosniff; la ruta de Filament sigue bajo allowlist y devuelve originales.
- Sitemap incorpora catálogo y demos publicadas, no borradores, programadas ni demos de proyectos ocultos. Canonical, Open Graph y JSON-LD específico de catálogo y detalle; noindex en filtros y staging. Construcción del esquema fuera de Blade. No se levanta la protección HTTP de staging.
- URL inicial de Blue Draft corregida a https://bluedraft.cc/ sin sobrescribir datos editoriales existentes; prueba de reseed.
- Parches transitivos por tres avisos detectados en la auditoría del 29 de diciembre: nette/php-generator 4.2.6 → 4.2.7 (GHSA-gf66-crvh-w4mc); openspout/openspout 4.33.1 → 4.33.2 (GHSA-7g7f-p94m-g5hm y GHSA-pq3h-25qj-3r5g). Solo cambian dos versiones en composer.lock, sin cambiar requisitos directos.
- Nuevas pruebas de regresión para responsive, restricción de tamaños, protección tras despublicar, sitemap, canonical, JSON-LD y noindex.

## Estado de la validación al crear el candidato

- Sintaxis PHP y Pint de archivos modificados: correctos.
- Composer validate --strict, check-platform-reqs, audit --locked: correctos; npm audit: cero vulnerabilidades; prueba JS: correcta.
- Build Vite: correcto, manifiesto coincide con fase 2.9; CI debe comprobarlo independientemente.
- PHPUnit local: no ejecutado por limitación de permisos de lectura comprobada por PHP (is_readable falso en vendor/autoload.php), aunque Artisan pudo descubrir paquetes utilizando una ubicación temporal. Se requiere CI de Linux.
- Despliegue, comprobación de backup, smoke tests, validación visual y Lighthouse móvil/escritorio: pendientes hasta CI verde. No se considera cerrada 2.10 hasta verificar el candidato en staging.

## Criterios para cierre

CI PHP 8.3 y 8.4, calidad y auditorías en verde. Backup privado verificado antes de aplicar cambios, sin migraciones ni seeders; comprobación de versión y acceso de staging, renderizado de catálogo, demo y proyectos, XML, MIME WebP y protección de previsualizaciones. Medir Lighthouse en condiciones comparables (preferiblemente mediana de tres corridas), LCP objetivo ≤ 2,5 s, CLS ≤ 0,1, accesibilidad y buenas prácticas sin regresiones. Si la prueba de LCP no alcanza el objetivo, documentar resultado y mantener abierto el pendiente de rendimiento.


## Evidencia de cierre en staging — 29 de diciembre de 2026

**Estado: implementada y validada para el alcance de fase 2.10.** Código desplegado: `6e4c32ccb08b1cfe8b4dff517847c212dc72f193`. El estado pendiente anterior corresponde a la creación del candidato, no al estado final.

### CI y seguridad

- [GitHub Actions #52655818586](https://github.com/leranuva/portfolio/actions/runs/52655818586): todos los jobs en verde. PHP 8.3 y 8.4: 46 pruebas, 289 aserciones en cada matriz; prueba JS, build, comprobación de assets, Pint, requisitos de plataforma y auditorías Composer/npm correctos.
- El primer candidato detectó una regresión del encabezado XML (charset); se corrigió y se repitió CI completo.
- En el servidor de staging, actualización limitada a los dos paquetes transitivos indicados y Composer audit sin avisos. Sin cambios de dependencias directas.
- Acceso HTTP Basic sin credenciales: 401 con WWW-Authenticate y X-Robots-Tag noindex,nofollow. Previsualización administrativa sin sesión de aplicación: HTTP 403. No se creó usuario administrativo nuevo.
- Variante real `/demos/1/media/cover?width=480`: 200, 480×347, Content-Type image/webp, Cache-Control no-store, private y X-Content-Type-Options nosniff. La galería seleccionó variante 768 en pantalla de 768 px.

### Backup y despliegue

- Paquete exacto del commit con SHA-256 `6933276189eaf8e0cdfce7e334eb4008ec5ce90b312620e767b848e79378484a`.
- Backup privado anterior al despliegue: `stage-pre-phase210-6e4c32c`; base de datos comprimida con comprobación de integridad y conteo de tablas, archivos de código modificados y vendor con sumas verificadas. Se conserva para rollback. No se realizó restauración efectiva ni fue necesario revertir.
- Se verificaron dominio, enlace público, entorno staging, debug desactivado, DB de staging, correo log, protección HTTP y manifiesto de compilación. Despliegue confirmado; no migraciones, seeders, cambios de datos ni intervención en producción.

### Smoke tests

- Catálogo, detalle 1 (piloto Flat Rate Imports), CTA exacto al cotizador y enlace al original de captura: correctos. Visualización escritorio, 768 px y 412 px revisada. No se abrió ni envió datos a la aplicación externa.
- Filtro de vídeos sin demos: mensaje de estado vacío correcto; retorno a catálogo correcto.
- XML de sitemap visible en staging, incluye catálogo, proyecto Blue Draft y demo 1. Exclusiones de demos no publicadas, programadas o con padre oculto, metadatos y noindex de filtros cubiertos por pruebas CI.
- Blue Draft: botón View live project apunta a https://bluedraft.cc/ en el HTML real de staging. No se visitó el destino externo.
- Protección de la previsualización revisada sin sesión de administrador. El acceso positivo de Filament está cubierto por CI; no se repitió una sesión administrativa manual en esta fase.

### Lighthouse — Edge DevTools 13.6.0, staging autenticado

| Página | Dispositivo | Rendimiento fase 2.9 → 2.10 | Accesibilidad | Buenas prácticas | SEO | LCP | TBT | CLS |
|---|---|---:|---:|---:|---:|---:|---:|---:|
| /demos | Móvil | 93 → 98 | 100 | 100 | 69 | 2,2 s | 0 ms | 0 (redondeado) |
| /demos/1 | Móvil | 92 → 98 | 100 | 100 | 69 | 2,2 s | 0 ms | 0 (redondeado) |
| /demos | Escritorio | 100 → 100 | 100 | 100 | 69 | 0,5 s | 0 ms | 0,001 |
| /demos/1 | Escritorio | 100 → 100 | 100 | 100 | 69 | 0,5 s | 0 ms | 0,01 |

LCP móvil previo: 3,2 s en ambas páginas; actual: 2,168 s (catálogo) y 2,180 s (detalle). Objetivos LCP ≤2,5 s y CLS ≤0,1 alcanzados en las mediciones. SEO 69 (antes 66); no se retira noindex ni HTTP Basic para subir puntuación en staging. No es evidencia del SEO de producción.

Limitaciones: una corrida por dispositivo y página, no mediana de tres; laboratorio, no datos de usuarios reales. No se archivaron exportaciones originales JSON/HTML de Lighthouse; la tabla registra los resultados observados. Mantener auditoría reproducible, mediana y cobertura integral del sitio para la fase de QA final. No se ha iniciado fase 2.11; no se modifica main ni producción.
