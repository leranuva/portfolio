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
