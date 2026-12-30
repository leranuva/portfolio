# Portfolio V2 — Fase 3: conversión, contenido y preparación de lanzamiento

Ámbito exclusivo: feature/portfolio-v2 y staging. Producción y main excluidos.

## 3.1 — Conversión y coherencia editorial

- Etiquetar enlaces GitHub de forma veraz y mostrar E-commerce Platform en desarrollo; el propietario confirmó que solo BlueDraft y Flat Rate Imports están terminados.
- Entregar checklist práctico CSV en sesión tras solicitud válida, sin email ni exposición de datos personales. Mantener límites, deduplicación y registro CRM; descarga privada y no indexable. Recurso original de 20 acciones; no promete ahorros no acreditados.
- Descubrimiento del recurso desde capacidades; estilo V2 y accesibilidad del formulario; campos de contacto en una columna hasta 1024px.
- Artículo técnico original autorizado para staging; publicar mediante datos administrados, no seeder automático. Sin métricas ni testimonios ficticios.

## Puertas de aceptación

- CI, prueba de entrega/denegación, enlaces correctos, backup y verificación de staging; Lighthouse comparativo de portada, recurso y artículo.
- Incorporar nuevos proyectos/demos solo con datos y medios reales del propietario. Task Management no tiene URL pública confirmada.
- Pruebas Safari/Firefox, dispositivos físicos, lectores de pantalla, repetición de Lighthouse y restauración aislada antes de promoción.
- No activar envío real, reservas, workers ni integración sin autorización y validación operativa. No promocionar V2 sin aprobación independiente.

## Resultados de QA — 29 de diciembre de 2026

Estado: 3.1 implementada, fase 3 global abierta. Sin autorización de lanzamiento.

- Código: [8b8f2cc7](https://github.com/leranuva/portfolio/commit/8b8f2cc7fb0f787253354d5be0d1f7b748ce69ef). [CI](https://github.com/leranuva/portfolio/actions/runs/52664775380): tres trabajos correctos; PHP 8.3 y 8.4, 53 pruebas y 376 aserciones por versión; prueba Node, Pint, auditorías Composer y npm sin avisos detectados. Sin nuevas dependencias ni migraciones.
- Checklist: entrega real de CSV de 20 acciones validada; acceso sin solicitud denegado; persistencia CRM y limpieza de prueba verificadas. No se envió email real.
- Artículo original publicado en el entorno de pruebas con autorización; listado y detalle verificados. Fuente versionada en `docs/editorial/audit-before-automation.md`. Revisar zona horaria editorial.
- BlueDraft y Flat Rate Imports muestran enlaces de sitios reales; E-commerce y Task Management enlazan al perfil de GitHub con etiqueta explícita. No se simula un repositorio o demo.
- Portada y resúmenes revisados: **Live projects shown: 2**, BlueDraft enfocado en funcionalidades y E-commerce en desarrollo. Contenido administrado, no seeders automáticos. Revisar afirmaciones de resultados sin métricas verificables.
- QA visual Edge: artículo y recurso a 320px, formulario de contacto a 768px, portada y CTA comprobados.
- Lighthouse 13.6.0: seis mediciones de laboratorio (portada, artículo y recurso; móvil y escritorio), todas con rendimiento, accesibilidad y buenas prácticas 100 y CLS 0. Realizadas antes del último ajuste editorial, sin cambios posteriores de código/estilos. No equivalen a datos de campo ni certificación WCAG.

### Pendientes
- Repetir Lighthouse tras los ajustes de contenido y ampliar QA a Safari/Firefox, dispositivos físicos y lector de pantalla.
- Incorporar demos adicionales solo con medios, datos y URLs reales.
- Validar recuperación, integraciones reales y preparación de lanzamiento mediante revisión operativa independiente.
- Verificar contenido administrado antes de cualquier promoción.
- No modificar producción ni main sin aprobación independiente.

Los detalles operativos y evidencias de infraestructura se mantienen fuera del repositorio.

