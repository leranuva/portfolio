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
