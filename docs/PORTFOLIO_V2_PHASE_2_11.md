# Portfolio V2 — Fase 2.11: migración editorial y contacto

Alcance: únicamente feature/portfolio-v2 y staging; producción y main excluidos.

- About: contenido y contadores reales administrados por Filament (sin animación ni ocultación dependiente de JavaScript).
- Skills: categorías y chips reutilizados, incluyendo categorías personalizadas y no clasificadas.
- Insights: tarjetas de artículos con fechas semánticas, estados vacíos, detalle y artículos relacionados con tokens V2; se conserva la sanitización Markdown existente.
- Contact: campos reutilizables, autocomplete, límites de longitud, errores vinculados programáticamente, estados de éxito/error, datos previos seguros y traducciones; se conserva la ruta, CSRF, honeypot, Turnstile, seguimiento y validación de servidor.
- Calendly: enlace externo voluntario HTTPS con hosts permitidos; sin iframe, permisos de cámara/micrófono ni carga de Calendly en la portada. No se altera el webhook ni se realizan reservas.
- Se preservan anchors, publicaciones, configuración y datos. No se requieren migraciones, seeders ni activación de integraciones.

## Criterios de validación

CI PHP 8.3/8.4 y Node, formateo, build y auditorías; despliegue exclusivo a staging previa copia privada y verificación de aislamiento. Validación visual en ambos temas y tamaños representativos, enlaces, estados del formulario (sin datos reales), noindex y Lighthouse. Registrar resultados antes de considerar el tramo cerrado. Auditoría transversal de accesibilidad y rendimiento de todas las rutas queda para la fase de QA integral.


## Resultados reales — 29 de diciembre de 2026

Estado: implementación de 2.11 desplegada y validada en staging dentro de su alcance editorial. El QA integral conserva los pendientes indicados abajo; no se autoriza promoción a producción.

### CI y despliegue

- Código desplegado: `55e37f435c59740efeea2d901b89cede9cd86662`. [GitHub Actions](https://github.com/leranuva/portfolio/actions/runs/52658345927): éxito del CI (PHP 8.3 y 8.4, 49 pruebas y 344 aserciones por versión, Node 1 prueba, Pint, build Vite, Composer validate, requisitos de plataforma y auditorías sin vulnerabilidades informadas por Composer y npm).
- Verificación local de sintaxis, formato, build, Node y auditorías satisfactoria. PHPUnit local limitado por permisos Windows en bootstrap/cache; el CI Linux superó toda la suite.
- Paquete privado de staging, SHA-256 `89fdd68a0afbe20590d18dfd0458513239e001f9a403ecc4aa197399867c7e5c` comprobado en servidor. Backup previo privado `stage-pre-phase211-55e37f4`: base de datos comprimida con comprobación de integridad, archivos reemplazados y build anterior con hashes verificados. No se ha realizado restauración.
- Verificación previa de aislamiento y manifest anterior, aplicación de 17 archivos y los nuevos assets compilados, renovación de cachés. Sin cambios de esquema, dependencias, contenido de BD, main ni producción.
- HEAD sin credenciales a staging después del despliegue: HTTP 401, WWW-Authenticate Basic y X-Robots-Tag noindex, nofollow. Portada con autenticación: HTTP 200 y assets nuevos cargados correctamente.

### Validación funcional y visual

- About, Skills, Insights y Contact visibles; contadores existentes 5+, 4+, 22+; categorías y etiquetas, estado vacío del blog, enlaces de contacto, siete controles del formulario. Se comprobó bloqueo del envío vacío y foco visible; no se envió ninguna solicitud real.
- Escritorio en temas claro/oscuro, tablet 768 px y móvil 412 px; formulario en una columna y CTA visible en móvil. No se observaron desbordamientos en las secciones inspeccionadas.
- Staging no tiene artículos publicados ni enlace de Calendly configurado: los caminos positivos del detalle, relacionados, publicación, validación del enlace y contacto se verifican mediante pruebas automatizadas con datos sintéticos, no mediante contenido real en staging. No se modificaron estos datos para la auditoría.

### Lighthouse 13.6.0 — portada autenticada, navegación, tema oscuro

| Medición | Rendimiento | Accesibilidad | Buenas prácticas | SEO | FCP | LCP | TBT | CLS |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Móvil (Moto G Power emulado, 4G lenta) | 98 | 100 | 100 | 69 | 1.53 s | 2.15 s | 0 ms | 0.013 |
| Escritorio 1 | 96 | 100 | 100 | 69 | 0.43 s | 0.51 s | 0 ms | 0.121 |
| Escritorio 2 | 96 | 100 | 100 | 69 | 0.44 s | 0.52 s | 0 ms | 0.121 |

Mediciones de laboratorio, no datos de campo ni mediana de tres ejecuciones. SEO penalizado por la indexación intencionalmente bloqueada; no se debe retirar esta protección. Accesibilidad automatizada no equivale a conformidad WCAG completa.

### Seguimiento

- CLS de escritorio superior al objetivo 0.10 en dos ejecuciones. Lighthouse identifica section#case-studies y las fuentes web Plus Jakarta Sans de fonts.bunny.net. Revisar estrategia de fuentes, fallback con métricas compatibles y reservar espacio en la fase de optimización transversal; repetir auditorías antes de producción. No se modificó la identidad tipográfica en este tramo editorial.
- Comprobar visualmente una publicación y una configuración real de Calendly cuando se disponga de contenido autorizado; verificar flujo de contacto de extremo a extremo con datos controlados en staging.
- No iniciar una promoción a producción sin el QA integral, incluida accesibilidad manual, rendimiento de todas las rutas y aprobación explícita.
