# Portfolio V2 — Informe del estado global del sitio web

**Fecha de corte:** 29 de diciembre de 2026 (America/New_York)  
**Proyecto:** Portfolio de Ramiro Núñez Valverde  
**Alcance:** análisis del repositorio y de las evidencias de la rama `feature/portfolio-v2` y staging. Se consulta el historial de `main` solo como referencia comparativa; no se modifica ni se audita de nuevo el servidor de producción.  
**Estado:** fase 1 cerrada; fase 2 avanzada pero abierta; V2 no autorizada para producción.

## 1. Resumen ejecutivo

El refactor ha conseguido estabilizar el stack, garantizar compilaciones y pruebas reproducibles, reducir riesgos de seguridad y modernizar las secciones más relevantes para presentar el trabajo profesional. La galería de demos ya funciona con un piloto real y administración desde Filament. No se justifica una reescritura ni un cambio de framework.

La V2 todavía **no está lista para promoción a producción**: quedan componentes heredados por migrar, una revisión transversal del sitio, SEO de demos y contenido real, LCP móvil por mejorar, y preparación operativa de la publicación. La seguridad de la rama candidata no demuestra la seguridad del servidor público.

| Dimensión | Estado | Conclusión |
| --- | --- | --- |
| Arquitectura y stack | Sólido, con deuda localizada | Continuar Laravel/Blade/Livewire; extraer lógica y estilos heredados |
| Seguridad de la rama | Validada en CI | Auditorías limpias en el último run; actualizar y vigilar periódicamente |
| Infraestructura staging | Validada previamente | Aislada, protegida y backups verificados; no equivale a restauración de la última copia |
| Sistema de diseño | Avanzado | Núcleo y flujo de trabajo implementados; About/Skills/Blog/Contact pendientes |
| Casos, proyectos y servicios | Implementados y validados por cortes | Revisión editorial y medios reales pendientes |
| Galería de demos | Funcional y optimizada | Un piloto real; LCP móvil, formatos reales adicionales y gobierno de publicación pendientes |
| CRM y captación | Funcional con automatizaciones restringidas | No reactivar correo externo, workers o Brevo sin completar controles |
| SEO y accesibilidad | Parcial | Base existente; SEO específico de demos, accesibilidad manual y auditoría integral pendientes |
| Preparación para producción | Bloqueada | Requiere criterios de salida y autorización independiente |

No se asigna un porcentaje global arbitrario: no hay alcance ponderado ni medición de cobertura que permita hacerlo de manera rigurosa.

## 2. Estado del repositorio y código

| Indicador | Verificación |
| --- | --- |
| Rama analizada | `feature/portfolio-v2` |
| Commit de aplicación desplegado en staging según evidencia | `7ddea254d9bb7950b616bb5f4c7e4c53d225b04b` |
| HEAD analizado antes de este informe | `0441fadc2c858b34e29ad5eee9b974a5186a8142` (documentación posterior al despliegue) |
| Base `main` comparada | `f0d43e791f930e71b71bdf3cefef70c0c2c36f95` |
| Divergencia al corte | 32 commits por delante, 0 por detrás; 121 archivos (58 añadidos, 63 modificados) |
| CI del código desplegado | [52442991262](https://github.com/leranuva/portfolio/actions/runs/52442991262), exitoso |
| CI del HEAD analizado | [52443959383](https://github.com/leranuva/portfolio/actions/runs/52443959383), tres jobs exitosos |

Los 121 archivos incluyen recursos generados de Filament/Livewire: no deben interpretarse como una medida del volumen de lógica de negocio. El presente informe puede añadir un commit exclusivamente documental sin requerir despliegue de aplicación.

### Stack efectivo

- PHP mínimo 8.3, CI en 8.3 y 8.4, Laravel 12 (12.78.0), Filament 5.12.7, Livewire 4.4.14 según `composer.lock`.
- Blade, Alpine.js, Tailwind CSS 4 y Vite 7; Node 22.12+ documentado.
- SQLite en pruebas, MySQL en hosting; resultado de ensayo MySQL 8.0 documentado en fase 1.
- Separación de controladores, servicios, modelos, componentes Blade, traducciones y hojas CSS por familia.

## 3. Avance del roadmap del refactor

Fuentes: [fase 1](PORTFOLIO_V2_PHASE_1.md), [fase 2](PORTFOLIO_V2_PHASE_2.md), [validación de optimización 2.9](portfolio-v2-phase-2.9-optimization-validation.md). Las fases de la documentación original de marzo no deben confundirse con las fases V2.

| Hito | Estado | Evidencia o brecha |
| --- | --- | --- |
| Fase 1 — estabilización | Cerrada en staging | Dependencias, CI, respaldo/restauración aislada, Runtime, seguridad y baseline |
| 2.1 — dirección creativa | Definida | Editorial técnico/product engineer, identidad tipográfica, propuesta revisable |
| 2.2 — sistema de diseño | Implementación parcial | Tokens, tema dual y primitivas; migración heredada incompleta |
| 2.3 — arquitectura de información | Implementada | Work, Services, About, Insights, Contact; conserva anchors y rutas |
| 2.4 — aceptación transversal | Abierta | Matriz completa de viewports, teclado, estados, formularios, Lighthouse comparable |
| 2.5 — fundación visual | Implementada y validada por corte | Hero, navegación, CTA, responsive inicial |
| 2.6 — casos y proyectos | Implementada y validada por corte | Tarjetas semánticas, filtros y enlaces nativos; contenido definitivo pendiente |
| 2.7 — detalle de proyectos | Implementada y validada por corte | Resúmenes, video allowlist, retorno/contacto y slugs |
| 2.8 — servicios y propuesta | Implementada y validada por corte | Tres ofertas, capacidades Filament, anclas preservadas |
| 2.9 — galería híbrida | Funcional; aceptación de rendimiento abierta | Piloto y previsualizaciones correctas; LCP móvil 3,2 s frente a meta 2,5 s |
| Migración de secciones heredadas | Pendiente | About, Skills, Blog, Contact; revisar también Calendly, pie/navegación contextual y lead magnet |
| Fase 3 / promoción | No iniciada | No avanzar hasta cierre transversal y definición del siguiente alcance |

## 4. Frontend, UX y contenido

### Avances confirmados

- Navegación única, enlaces semánticos y compatibilidad con anchors históricos. Hero con prioridad en propuesta y evidencia de trabajo.
- Casos, proyectos, detalles, servicios y demos siguen tokens semánticos, componentes reutilizables y CSS externo. Modo claro/oscuro y persistencia comprobados durante los despliegues parciales.
- Resúmenes de tarjetas derivados de descripciones y medios con fallback; enlaces HTTP(S) validados; vídeos limitados a proveedores y IDs reconocidos.
- La galería ofrece cuatro formatos (interactive, video, gallery y external), filtro, paginación, destacados y relación con proyectos.

### Brechas verificadas y recomendaciones

| Hallazgo | Evidencia | Acción |
| --- | --- | --- |
| Código inline heredado | `resources/views/portfolio/components/{about,skills,blog,contact,calendly}.blade.php` contiene estilos/expresiones de animación | Migrar por componente, a tokens/CSS y comportamiento nombrado; contenido visible sin JS |
| Coherencia editorial | Descripciones de proyectos de demostración y copy genérico; datos reales no auditados integralmente | Curar problema, aportación personal, solución, tecnologías y resultados acreditables; añadir capturas autorizadas |
| Blue Draft | Seeder aún define `https://leranuva.com`; propietario indicó `https://bluedraft.cc/` | Corregir dato de semilla de desarrollo y verificar registro existente vía Filament sin sobrescribir otros datos |
| Descubrimiento de demos | `config/portfolio.php` conserva cinco destinos; galería enlazada desde sección de home/detalle | Evaluar entrada clara desde Work, sin recargar menú; comprobar siguiente paso de cada recorrido |
| Links y datos reales | Cuatro detalles comprobados en cortes anteriores; no se verificó todo el contenido real de producción | Inventario de URLs, CV, imágenes y redes; distinguir demos públicas de sandbox |
| About/Skills/Blog/Contacto | Funcionan como secciones heredadas; no se han migrado integralmente | Diseñar un recorrido que muestre capacidades en contexto, experiencia y CTA claro; resolver autocomplete y feedback |

El seeder está restringido a local/testing y preserva registros existentes; su valor no prueba el valor actual guardado en staging ni producción. No ejecutar seeders para corregir contenido real.

## 5. Backend, Filament y datos

**Puntos fuertes:** `PortfolioDataService`, `PortfolioProjectPresentation` y `ProjectDemoPresentation` separan responsabilidades; controladores de contacto delegan en servicios. La publicación de demos exige proyecto y demo publicados, fecha no futura, condiciones según formato, HTTPS para lanzamiento e imágenes JPEG/PNG/WebP privadas. La migración de `project_demos` es aditiva. Filament permite edición, borradores, programación, orden y destacados. El piloto Flat Rate Imports se creó y publicó en staging mediante Filament; portada y captura se renderizan.

**Deuda para escalar:**

- Generación de variantes de imágenes y metadatos al subirlas, evitando trabajo repetido de MIME/dimensiones por request. El límite actual es 4 MB por imagen y 8 capturas; definir presupuestos más estrictos para derivados públicos sin destruir originales.
- Actualmente `ProjectDemoController` sirve medios publicados y preview con `private, no-store`. Mantener la privacidad administrativa y de borradores; evaluar una política segura de caché/ETag para derivados publicados con invalidación fiable cuando se despublica o sustituye contenido. No hacer público el disco privado.
- Revisar borrado/reemplazo de ficheros huérfanos y cuotas; no borrar medios reales sin copia y prueba.
- La declaración `isolated_verified` es manual, no una prueba automática de aislamiento. Un formato interactivo debe tener entorno separado y datos sintéticos, límites, mínimo privilegio y sin acciones reales.
- Los casos de estudio se vinculan por slug y datos de traducción; con más proyectos, considerar campos editoriales administrables y un único origen de cada hecho sin migración destructiva.
- Revisar consistencia de `PortfolioDataService`, consultas de home, caché del contenido, recursos administrativos y políticas; optimizar solo con mediciones y conservar permisos.

## 6. Seguridad, captación y operaciones

### Seguridad del candidato

La fase 1 comenzó con 106 avisos Composer sobre 26 paquetes y un aviso npm; se resolvieron actualizaciones compatibles. Durante 2.9 apareció el aviso crítico GHSA-cj62-77f8-5j8p: actualización de Livewire 4.4.13 a 4.4.14, sin modificar otras dependencias. El último CI confirma auditorías Composer/npm aprobadas. Las auditorías son instantáneas, no garantizan ausencia de vulnerabilidades futuras.

**Riesgo separado de producción:** el lockfile de `main` leído en Git registra Laravel 12.71.0, Filament 5.11.2 y Livewire 4.4.8, anteriores al candidato. Esto no confirma la versión instalada en el servidor público. Prioridad P0: verificar el inventario real de producción bajo autorización independiente y, si está afectado, preparar un hotfix mínimo y validado sin esperar al rediseño. No mezclar un parche urgente con la promoción completa de V2.

### Controles comprobados y límites

| Control | Evidencia previa |
| --- | --- |
| Aislamiento staging | HTTP Basic, noindex, debug desactivado, base privada separada, correo log |
| Filament | Allowlist positiva y negativa, sesión temporal revocada y configuración restaurada |
| API pública | Rate limit: 5 respuestas 422 y sexta 429; sin nuevos registros de prueba inválidos |
| Archivos internos | .env/logs 403; otros archivos 404; Git no expuesto, respuesta HTTP anómala 200 HTML |
| Medios demos | Borradores y medios 404; preview no autorizada 403; portada/captura autorizadas visibles |
| Backups | Restauración aislada comprobada en fase 1; copia pre-2.9 verificada por gzip/checksums/tablas, no restaurada en ese corte |
| Cron/colas | Fase 1: sin workers ni cron del portfolio activos, jobs/failed_jobs vacíos en ese momento; no se ha repetido hoy |

### Captación y automatizaciones

El producto no es solo un portfolio: dispone de formulario, scoring, leads, mensajes, eventos, UTM, pipeline Filament, Calendly y código de integración Brevo. Una prueba sintética de fase 1 confirmó lead, mensaje y evento. En código, `ContactSubmissionService` guarda en una transacción y usa deduplicación por lock; envío interno opcional. Calendly valida firma, tamaño y contenido de la petición. El scheduler declara procesamiento de cola sin worker permanente.

Mantener notificaciones y seguimientos externos deshabilitados en staging. Antes de reactivar fuera de staging: revisar abuso SMTP anterior, titularidad y consentimiento de destinatarios, idempotencia, cuotas, integración firmada y monitorización. Probar email y webhooks únicamente con destinos controlados y sin datos reales hasta autorización. No eliminar rutas heredadas POST sin inventariar consumidores y pruebas.

### Controles adicionales previos a publicación

- Revisión de encabezados CSP, HSTS y políticas de iframe/cookies en entorno controlado; evaluar MFA administrativa y políticas por recurso según necesidad.
- Ensayar restauración de una copia reciente de BD y almacenamiento, con RPO/RTO acordados, y recuperación ante migración fallida.
- Automatizar release y rollback a staging con checksum, manifest y pruebas de humo; preservar APP_KEY, datos reales, rutas y configuraciones privadas.
- Revalidar limitadores con caché compartida/IP real, permisos, logs, colas y cron. Confirmar que no se exponen backups ni .git.

## 7. Calidad, pruebas y rendimiento

### Evolución de pruebas

| Corte | PHP pruebas aprobadas | Aserciones |
| --- | ---: | ---: |
| Fase 1 | 25 | 99 |
| Casos y proyectos | 29 | 136 |
| Detalles | 35 | 169 |
| Servicios | 37 | 183 |
| Galería inicial | 42 | 222 |
| Optimización 2.9 + HEAD documental | 44 | 247 |

Datos de las ejecuciones documentadas y logs del CI final; el último CI también ejecuta un test Node de filtros, build, Pint de archivos cambiados, validación Composer, plataforma y verificación de assets generados. El número de pruebas no representa porcentaje de cobertura. CI usa SQLite y no contiene todavía e2e completo permanente ni Lighthouse CI; existe evidencia previa de una prueba Chromium aislada y ensayo MySQL.

### Lighthouse: línea base histórica de la portada

| Entorno/fecha 28-dic | Dispositivo | Rendimiento | Accesibilidad | Buenas prácticas | SEO | LCP | CLS |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Producción histórica, PSI | Móvil | 98 | 100 | 96 | 100 | 2,0 s | 0 |
| Producción histórica, PSI | Escritorio | 100 | 100 | 96 | 100 | 0,5 s | 0,001 |
| Staging fase 1, Edge | Móvil | 97 | 100 | 100 | 63 | 2,3 s | 0 |
| Staging fase 1, Edge | Escritorio | 100 | 100 | 100 | 63 | 0,6 s | 0,001 |

No son comparaciones controladas entre versiones: distintas herramientas, datos, condiciones y entorno. hPanel reportó otra medición móvil de producción de 31, frente a 98 de PSI; se requiere metodología uniforme y repetición. No hay datos de campo verificados. No se ha repetido la portada V2 completa posterior a 2.9.

### Lighthouse: última validación de demos en staging, 28-dic

| Página | Dispositivo | Rendimiento antes → después | Accesibilidad antes → después | Buenas prácticas | SEO | LCP después | CLS antes → después |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| /demos | Móvil | 80 → 93 | 98 → 100 | 100 | 66 | 3,2 s | 0,255 → 0 |
| /demos/1 | Móvil | 81 → 92 | 100 → 100 | 100 | 66 | 3,2 s | 0,254 → 0 |
| /demos | Escritorio | 100 → 100 | 98 → 100 | 100 | 66 | 0,7 s | 0,001 → 0,001 |
| /demos/1 | Escritorio | 85 → 100 | 100 → 100 | 100 | 66 | 0,7 s | 0,284 → 0,01 |

TBT: 0 ms en los cuatro informes nuevos. La estabilidad visual mejoró de manera clara; el LCP móvil de galería permanece en 3,2 s y el detalle pasó de 3,0 a 3,2 s en una medición, por lo que no debe afirmarse una mejora del LCP. SEO 63/66 compatible con noindex intencional de staging. No retirar protección para subir una métrica.

**Siguiente control:** medir al menos tres navegaciones por página/perfil con herramienta y configuración idénticas, archivar JSON y mediana; presupuesto propuesto de rendimiento ≥90, accesibilidad automática ≥95 (objetivo 100), buenas prácticas ≥95, LCP ≤2,5 s y CLS ≤0,1 en laboratorio. Examinar páginas home, casos/detalles representativos, demos, blog y contacto/lead magnet; el conjunto no sustituye RUM ni auditoría manual WCAG. Implementar Lighthouse CI contra candidato aislado con datos sintéticos, no publicar credenciales ni abrir staging.

## 8. SEO, descubrimiento y accesibilidad

- El layout tiene meta title/description dinámicos, Open Graph y JSON-LD Person/WebSite; proyectos y blog tienen rutas propias. Sitemap reúne portada, lead magnet, proyectos y posts publicados; `SitemapController` no añade `/demos` ni detalles publicados.
- Añadir demos a sitemap solo si ambas entidades están publicadas; proponer slugs estables con redirecciones si se cambia la ruta numérica. Revisar canonical, filtros parametrizados, metadata por página, imagen OG y datos estructurados adecuados (CreativeWork/SoftwareApplication, Article si procede). No inventar valoraciones ni resultados.
- `seo-schema.blade.php` prepara arrays y consulta SiteSetting en Blade: mover construcción de datos a servicio/composer y conservar JSON-LD declarativo con serialización segura, como formato de datos y no lógica JS inline.
- Navegación y filtros tienen mejoras de foco y semántica, pero faltan recorridos completos con teclado, lector de pantalla representativo, zoom 200 %, preferencia de movimiento reducido, estados de error/vacío, ambos temas y viewports 320/400/768/1024/1440. Lighthouse 100 no significa certificación WCAG.
- Revisar iframes de Calendly y vídeo, carga diferida o consentimiento según finalidad, permisos mínimos y títulos accesibles. Fuentes externas Bunny y dos familias actualmente cargadas: medir el waterfall y evaluar subconjuntos/autohospedaje antes de modificar.

## 9. Backlog priorizado

| Prioridad | Trabajo | Aceptación |
| --- | --- | --- |
| P0 | Verificar versión y riesgos de producción en intervención separada autorizada | Inventario real; parche mínimo si procede, CI y rollback; sin promocionar V2 |
| P1 | Cierre 2.9: derivados responsive y LCP | Mediana LCP ≤2,5 s en móvil en /demos y detalle; CLS ≤0,1; sin exponer medios privados |
| P1 | Migrar About, Skills, Blog, Contact y revisar Calendly | Sin inline nuevo ni heredado en alcance migrado; tokens, traducciones, estados vacíos, formulario accesible |
| P1 | Curar datos y evidencias de proyectos | Blue Draft y enlaces verificados; capturas, descripción y demos auténticas; sin métricas ficticias |
| P1 | Pruebas transversales/e2e y Lighthouse CI | CI verde; teclado, foco, viewports, temas, filtros, publicación, contacto sintético, no-JS; auditorías archivadas |
| P1 | SEO de demos y global | Sitemap correcto, metadata/canonical, noindex staging intacto; pruebas borradores excluidos |
| P1 | Preparación de release | Backup restaurado reciente; plan rollback, migración aditiva, verificación Hostinger y aprobación explícita |
| P2 | Escala de galería | Variantes al subir, límites, ciclo de vida de ficheros, más formatos piloto y evaluación de aislamiento |
| P2 | CRM/integraciones y observabilidad | Entregabilidad, verificación de destinatario, idempotencia y logs/alertas; activación solo autorizada |
| P2 | Documentación coherente | Índice V2, evidencias por SHA, corregir contradicciones del checklist e instrucciones de deploy |

P0 = riesgo urgente que debe evaluarse de forma separada; P1 = requisito antes de cierre/promoción de V2; P2 = evolución posterior o condicionada al uso. Estimaciones temporales no incluidas sin conocer volumen de contenido y disponibilidad operativa.

## 10. Puertas de salida

- [ ] Cerrar LCP móvil del piloto y conservar estabilidad, accesibilidad y controles de medios.
- [ ] Completar migración visual y editorial de secciones restantes.
- [ ] Validar navegación, formularios, medios, accesibilidad manual y rendimiento de todas las rutas representativas en staging.
- [ ] Revisar y completar SEO de V2; preservar slugs/anchors y noindex staging.
- [ ] Aprobar CI de candidato definitivo, auditorías y prueba MySQL/e2e representativa.
- [ ] Concluir inventario de contenidos reales, administración y revisión operativa de seguridad; respaldo reciente restaurado.
- [ ] Aprobación explícita del propietario para el release, con plan de migración/rollback y pruebas de humo en destino.

**Recomendación:** cerrar primero la deuda medible de 2.9 y migrar las secciones heredadas; posteriormente realizar una única validación integral del candidato. No iniciar la siguiente fase ni desplegar a producción todavía. El posible parche de seguridad de producción es un proceso separado.

## 11. Evidencias y límites del informe

- [Comparación main…feature/portfolio-v2](https://github.com/leranuva/portfolio/compare/main...feature/portfolio-v2), [commit analizado](https://github.com/leranuva/portfolio/commit/0441fadc2c858b34e29ad5eee9b974a5186a8142), [CI final](https://github.com/leranuva/portfolio/actions/runs/52443959383).
- [Reglas del proyecto](project_rules.md), [fase 1](PORTFOLIO_V2_PHASE_1.md), [fase 2](PORTFOLIO_V2_PHASE_2.md), [optimización 2.9](portfolio-v2-phase-2.9-optimization-validation.md), [plan de seguridad](PLAN_SEGURIDAD.md) y [Hostinger](DEPLOY_HOSTINGER.md).
- Código revisado: `composer.json`, `composer.lock`, `package.json`, `.github/workflows/ci.yml`, `routes/web.php`, `routes/console.php`, `app/Http/Controllers/{HomeController,ProjectDemoController,SitemapController,ContactFormController,CalendlyWebhookController}.php`, servicios de presentación/contacto y vistas mencionadas. Pruebas revisadas de estructura, trabajo, servicios, detalle, demos, seeder y Markdown.
- Se consultaron repositorio, diffs, documentación y logs de CI en esta sesión; las comprobaciones HTTP, visuales, hosting y Lighthouse se basan en la evidencia operativa del 28 de diciembre, no en nuevas mediciones. No se ha hecho pentest, medición de usuarios reales, auditoría completa de WCAG ni inspección de todas las páginas/archivos/configuraciones. No se han usado datos privados de producción ni se han alterado staging, main o producción para este informe.
