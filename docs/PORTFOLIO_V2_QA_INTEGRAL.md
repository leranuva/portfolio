# Portfolio V2 — QA integral y optimización transversal

**Fecha:** 2026-12-29. **Ámbito:** exclusivamente `feature/portfolio-v2` y staging protegido. No se realiza promoción a producción ni merge a la rama principal.

## Dictamen

La regresión de CLS de la portada queda corregida en las mediciones de laboratorio y las ocho rutas permanentes auditadas están operativas. CI verde. Se recuperó además una ruta de captación que devolvía HTTP 500 en staging. Los datos sintéticos autorizados fueron eliminados y la configuración temporal de Calendly se restauró. Esto constituye evidencia positiva de QA de staging, no una autorización de publicación ni una certificación integral WCAG.

## Implementación y control de cambios

- Base de trabajo: `789e3ff63c47f805a00916ad32aa007635e0846f`.
- [99dd432 — fuentes locales y estabilidad visual](https://github.com/leranuva/portfolio/commit/99dd4322535f870101f21b5df4478a2bdcb9f067). Fontsource Variable 6.0.1 (Plus Jakarta Sans y Cormorant Garamond), unicode-range, font-display: optional, preload de la fuente latina principal (~27,70 KB), archivos WOFF2 con hash Vite, eliminación de dependencia de Bunny Fonts y documentación OFL. La identidad visual se mantiene; en una primera visita lenta puede persistir la fuente de sistema por diseño. Regresión automatizada para recurso local precargado y ausencia de fuentes externas.
- [ab47554 — nombre portable de componente Livewire](https://github.com/leranuva/portfolio/commit/ab47554dcd7fa9369d1a048ba7b89bcebeb3e286). La extracción ZIP en Hostinger transformó el prefijo Unicode del archivo del formulario de lead magnet en un nombre literal no resoluble por Livewire. Se renombró a `lead-magnet-form.blade.php` sin modificar su contenido. Se comprobó que el finder instalado admite el nombre ASCII y que la caché de vistas se compila. El recurso volvió a renderizar y aceptar solicitudes; SHA256 del contenido original y renombrado: `f0c758726482ec06f663bbe3394ad477c15376f9268f57e4f6f6d8ccd75b7bdc`.
- Paquete privado de despliegue validado SHA256 `c33d5f3ab0179c59eeb97056dda35802089a459fbc2a0679f65b4f0c8b2b5097`. Backup previo privado de BD comprimida, código afectado, build y manifiestos; hashes comprobados. Copia privada adicional del componente antes de renombrarlo y comprobación de contenido. No se ejecutaron migraciones ni se cambiaron dependencias PHP. Los assets compilados localmente y en CI coincidieron. No se ensayó restauración destructiva.

## CI y seguridad

- [CI de optimización](https://github.com/leranuva/portfolio/actions/runs/52660354656): éxito.
- [CI final de aplicación](https://github.com/leranuva/portfolio/actions/runs/52662275238): todos los jobs exitosos; PHP 8.3 y 8.4, 50 pruebas y 355 assertions por versión, JS 1 prueba, Pint y builds correctos, Composer sin avisos de seguridad y npm audit sin vulnerabilidades. La ejecución local de PHPUnit se vio limitada por permisos Windows en bootstrap/cache; la evidencia de ejecución completa procede de CI Linux.
- Acceso externo sin credenciales: HTTP 401 con HTTP Basic y X-Robots-Tag noindex,nofollow. Se mantuvo la protección. Entorno de staging, base de datos y configuración de correo de prueba comprobados antes de operaciones. Sin depuración pública, notificaciones administrativas ni seguimiento real habilitados durante pruebas; no se cambió Turnstile (deshabilitado en staging). No se almacenan contraseñas ni datos personales en este informe.

## Lighthouse

Lighthouse 13.6.0, Microsoft Edge Chromium 159, navegación inicial autenticada, tema oscuro; perfil móvil simulado Moto G Power y red lenta 4G simulada. Una medición por ruta/dispositivo en la versión final de aplicación. FCP, LCP y TBT se expresan en milisegundos; CLS es adimensional; las puntuaciones están sobre 100. No son percentiles de tráfico real ni medianas repetidas.

Línea base de portada anterior a corrección: escritorio CLS 0,121 en dos ejecuciones (rendimiento 96); móvil CLS 0,013 (rendimiento 98). Después: ambos CLS 0. La causa abordada fue la dependencia de fuentes web externas y el intercambio tardío de tipografía.

| Ruta | Dispositivo | FCP | LCP | TBT | CLS | Rend. | Acc. | Buenas prácticas | SEO |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|
| / | Escritorio | 236 | 236 | 0 | 0 | 100 | 100 | 100 | 69 |
| / | Móvil | 1401 | 1401 | 0 | 0 | 100 | 100 | 100 | 69 |
| /projects/blue-draft-project | Escritorio | 352 | 352 | 0 | 0 | 100 | 100 | 100 | 66 |
| /projects/blue-draft-project | Móvil | 1418 | 1418 | 1 | 0 | 100 | 100 | 100 | 66 |
| /projects/flat-rate-imports-quoting-system | Escritorio | 351 | 351 | 0 | 0 | 100 | 100 | 100 | 69 |
| /projects/flat-rate-imports-quoting-system | Móvil | 1448 | 1448 | 32 | 0 | 100 | 100 | 100 | 69 |
| /projects/e-commerce-platform | Escritorio | 348 | 348 | 0 | 0 | 100 | 100 | 100 | 66 |
| /projects/e-commerce-platform | Móvil | 1419 | 1419 | 2 | 0 | 100 | 100 | 100 | 66 |
| /projects/task-management-system | Escritorio | 351 | 351 | 0 | 0 | 100 | 100 | 100 | 66 |
| /projects/task-management-system | Móvil | 815 | 815 | 128 | 0 | 99 | 100 | 100 | 66 |
| /demos | Escritorio | 351 | 391 | 0 | 0 | 100 | 100 | 100 | 69 |
| /demos | Móvil | 1421 | 1721 | 3 | 0 | 99 | 100 | 100 | 69 |
| /demos/1 | Escritorio | 354 | 422 | 0 | 0 | 100 | 100 | 100 | 69 |
| /demos/1 | Móvil | 1416 | 1818 | 0 | 0 | 99 | 100 | 100 | 69 |
| /recursos/auditoria | Escritorio | 352 | 352 | 0 | 0 | 100 | 100 | 100 | 66 |
| /recursos/auditoria | Móvil | 1427 | 1427 | 6 | 0 | 100 | 100 | 100 | 66 |

Las 16 mediciones registraron CLS 0, accesibilidad y buenas prácticas 100. Rendimiento escritorio 100, móvil 99–100. LCP máximo observado 1818 ms; TBT máximo 128 ms. SEO 66–69: la auditoría de indexabilidad observada en portada y recurso falla intencionalmente por noindex de staging; no retirar estas protecciones para elevar la puntuación. No se dispone de datos de campo CrUX ni de auditoría de SEO de producción.

## QA funcional y visual

| Control | Resultado observado |
|---|---|
| Portada, cuatro proyectos, galería, demo piloto y recurso | Ocho rutas renderizadas con sesión autenticada; recurso corregido tras HTTP 500. |
| BlueDraft | CTA apunta a https://bluedraft.cc/. |
| FRI | Proyecto apunta a https://flatrateimports.com/ y demo a https://flatrateimports.com/cotizador. Se verificaron destinos configurados, no servicios de terceros. |
| Blog | Artículo sintético publicado, listado en portada y Markdown renderizado en detalle; al retirarlo, detalle 404 y estado vacío restaurado. |
| Calendly | CTA temporal con destino de prueba validado; ninguna reserva abierta/realizada; configuración restaurada. |
| Contacto | Envío sintético confirmado por interfaz; exactamente un lead, un mensaje y un evento persistidos; limpieza comprobada. |
| Lead magnet | Validación de correo obligatorio; envío sintético confirmado por interfaz; un lead con origen lead_magnet y un evento lead_created, ningún mensaje de contacto; limpieza comprobada. Sin correo real. |
| Tema y navegación | Cambio claro/oscuro, persistencia tras recarga, menú móvil abre/cierra, acceso a Contact desde menú, foco de teclado visible, enlace Skip to content navega al contenido principal. |
| Responsive | Inspección visual de portada en escritorio, 412 px móvil, 768 px tablet y sección de servicios/acerca de a 320 px. Formulario de contacto de una columna en móvil y dos en tablet. Los selectores se ven algo ajustados en tablet; no se certifica visualmente cada sección a cada ancho. |

## Pendientes y aceptación de siguiente etapa

1. Editorial: E-commerce y Task Management muestran “View live project” pero apuntan al perfil GitHub genérico, no a una demo concreta. Obtener URLs reales o usar CTA de repositorio honesto. Mejorar resumen genérico de BlueDraft sin inventar resultados.
2. Publicar al menos un artículo real, auditar su detalle con Lighthouse y revisar contenido SEO. El artículo temporal fue retirado antes de las auditorías.
3. Definir entrega real del checklist del lead magnet: aquí se validó captación y persistencia, no entrega de un recurso ni correo real. Validar integración Calendly con configuración final si se habilita.
4. Antes de cualquier promoción: verificar Safari/Firefox y dispositivos físicos, lector de pantalla, interacción y accesibilidad más allá de Lighthouse; repetir mediciones para estimar variación, comprobar SEO e indexabilidad en el entorno de publicación cuando corresponda. Mantener staging protegido. Prueba integral de restauración en entorno aislado y verificación de configuración final de correo/antispam según plan de release.
5. Revisar densidad de campos select en tablet y consistencia visual/editorial del recurso de auditoría. No se modificaron datos reales ni apariencia de las páginas para ocultar deuda editorial.

**Conclusión:** QA funcional de los flujos sintéticos autorizados y las 16 auditorías de staging completados. Todos los datos temporales retirados; no se tocó producción. Pendientes explícitos de contenido, validación extendida y preparación de lanzamiento no se confunden con defectos críticos de CLS o disponibilidad del recurso, ya corregidos.
