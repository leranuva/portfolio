# Portfolio V2 - Fase 2.11: migraci�n editorial y contacto

Alcance: �nicamente feature/portfolio-v2 y staging; producci�n y main excluidos.

- About: contenido y contadores reales administrados por Filament (sin animaci�n ni ocultaci�n dependiente de JavaScript).
- Skills: categor�as y chips reutilizados, incluyendo categor�as personalizadas y no clasificadas.
- Insights: tarjetas de art�culos con fechas sem�nticas, estados vac�os, detalle y art�culos relacionados con tokens V2; se conserva la sanitizaci�n Markdown existente.
- Contact: campos reutilizables, autocomplete, l�mites de longitud, errores vinculados program�ticamente, estados de �xito/error, datos previos seguros y traducciones; se conserva la ruta, CSRF, honeypot, Turnstile, seguimiento y validaci�n de servidor.
- Calendly: enlace externo voluntario HTTPS con hosts permitidos; sin iframe, permisos de c�mara/micr�fono ni carga de Calendly en la portada. No se altera el webhook ni se realizan reservas.
- Se preservan anchors, publicaciones, configuraci�n y datos. No se requieren migraciones, seeders ni activaci�n de integraciones.

## Criterios de validaci�n

CI PHP 8.3/8.4 y Node, formateo, build y auditor�as; despliegue exclusivo a staging previa copia privada y verificaci�n de aislamiento. Validaci�n visual en ambos temas y tama�os representativos, enlaces, estados del formulario (sin datos reales), noindex y Lighthouse. Registrar resultados antes de considerar el tramo cerrado. Auditor�a transversal de accesibilidad y rendimiento de todas las rutas queda para la fase de QA integral.
