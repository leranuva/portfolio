# Portfolio V2 — Fase 2: identidad, sistema de diseño y arquitectura

Rama exclusiva: `feature/portfolio-v2`. Entorno de validación: staging protegido. No desplegar ni modificar producción. Punto de partida: [cierre de fase 1](PORTFOLIO_V2_PHASE_1.md) y [reglas del proyecto](project_rules.md).

## 2.1 Dirección creativa

**Editorial técnico / product engineer.** Presentar a Ramiro Núñez Valverde como desarrollador full-stack capaz de entregar sistemas reales, no como un catálogo de herramientas. El sitio debe equilibrar dos recorridos: una persona que contrata un proyecto y un recruiter que quiere conocer experiencia, trabajos y CV. Mantener la identidad nominal y el contenido gestionado desde Filament; no sustituirlo por métricas, testimonios, certificaciones o fotografías inventadas.

- Personalidad: clara, sobria, precisa, cercana; autoridad demostrada mediante casos reales.
- Estética: estructura editorial, tipografía sans-serif con composición asimétrica, superficies neutras cálidas, acento índigo único, reglas finas, una jerarquía fuerte de texto. Evitar glassmorphism ornamental, degradados repetitivos, tarjetas decorativas y animaciones que demoren contenido.
- Identidad: nombre como wordmark tipográfico, sin imponer un logotipo definitivo. Mantener idioma público inglés (existente); nuevos textos localizados en `lang/en/portfolio.php`. La elección creativa es una propuesta inicial revisable, no una marca aprobada.
- Imágenes: utilizar las capturas reales de productos aportadas por el propietario y la foto existente configurada en Filament, cuando exista; sin stock genérico ni reconstrucciones de proyectos. Si no hay foto, el hero funciona con tipografía sola.
- Mensaje primario: especialidad y propuesta de valor (desde SiteSetting), seguida de casos y proyectos; CTA principal de contacto, secundaria de trabajo. No sobrescribir texto ni datos de producción.

## 2.2 Sistema de diseño

Tokens semánticos implementados en `resources/css/portfolio/tokens.css`. Los colores son una evolución de los neutros y el índigo existentes; los temas se resuelven en una única capa, sin duplicar clases por cada componente. La hoja `foundation.css` define primitivas iniciales y el componente Blade `components/portfolio/button.blade.php` encapsula la variante del botón. Se conserva Tailwind v4 para composición y el tema de Filament permanece independiente.

| Rol | Claro | Oscuro |
| --- | --- | --- |
| Canvas | #FAFAF9 | #0C0C0F |
| Superficie | #FFFFFF | #18181B |
| Texto principal | #18181B | #F4F4F5 |
| Texto secundario | #52525B | #A1A1AA |
| Borde | #D4D4D8 | #3F3F46 |
| Acento / enlace | #4338CA | #A5B4FC |
| Acento hover | #3730A3 | #C7D2FE |
| Texto sobre acento | #FFFFFF | #111827 |
| Acento suave | #E0E7FF | #262744 |

Contraste calculado (sRGB) sobre canvas: principal claro 16.96:1, oscuro 17.77:1; secundario 7.40:1 y 7.62:1; acento 7.57:1 y 9.80:1; texto del botón principal 7.90:1 y 8.90:1. No implica certificación WCAG del sitio: imágenes, estados, controles, formularios y componentes heredados deberán auditarse individualmente.

| Dimensión | Definición |
| --- | --- |
| Tipografía | Plus Jakarta Sans, ya existente, para interfaz y títulos V2; Cormorant Garamond se conserva durante la transición de secciones editoriales heredadas. No añadir descargas tipográficas en el primer corte. |
| Display | clamp(2.75rem, 6vw, 5.25rem), 700, interlineado 1.12 |
| Título de sección | clamp(2rem, 4vw, 3.25rem) |
| Cuerpo / lead / label | 1rem / clamp(1rem, 1.6vw, 1.25rem) / 0.875rem |
| Espaciado | Base 4px: 4, 8, 12, 16, 24, 32, 48, 64, 96; sección fluida 48–96px |
| Contenedor | Máximo 72rem, margen interior 20–48px, lectura máxima 66ch |
| Radios | Controles 10px, tarjetas 16px, medios 20px |
| Interacción | Objetivos de interacción >=44px, foco visible 2px + separación, transición 180ms; reducir a 0ms con prefers-reduced-motion |
| Responsive | Mobile-first; navegación de escritorio desde 64rem, CTA de ancho completo hasta 32rem |

Inventario de componentes:
- **Primer corte:** navegación única con lista semántica y menú móvil, selector de tema, skip link, hero responsive, botón primario/secundario, contenedor.
- **Siguiente corte:** encabezado de sección, tarjeta de caso/proyecto con enlace nativo, chips/filtros con aria-pressed, tarjeta de servicio, formulario/feedback, artículo, pie y navegación contextual. Migrar de los estilos heredados por familias, no reestilizar Filament.
- **Reglas:** CSS externo, tokens únicos, módulos JS para comportamiento, atributos Alpine declarativos y métodos nombrados; copy en traducciones, configuración o base de datos; sin estilos inline, scripts inline ni duplicar listas de navegación. El inicio de tema temprano se extrae a un archivo JS externo y sigue usando la misma clave de almacenamiento. Quedan expresiones y estilos inline heredados en componentes aún no migrados; no extender esa deuda.

## 2.3 Arquitectura de información

Menú público: **Work · Services · About · Insights · Contact**. La marca vuelve a Home. Las cinco entradas están centralizadas en `config/portfolio.php` y traducidas mediante el composer. El CTA Contact es el último enlace. Los usuarios no necesitan leer por separado el menú Problem / Offers / Skills / Portfolio. La página conserva todas las secciones y anchors históricos; la navegación primaria queda reducida sin eliminar contenido.

| Orden de home | Anchor histórico | Intención |
| --- | --- | --- |
| 1 | #home | Especialidad, nombre, propuesta, contacto y trabajo |
| 2 | #case-studies | Evidencia: problema, solución, tecnología; enlazar detalle existente cuando corresponda |
| 3 | #portfolio | Proyectos con categorías y detalle |
| 4 | #problem | Problema que el cliente reconoce |
| 5 | #offers | Servicios orientados a resultado |
| 6 | #services | Capacidades técnicas gestionadas en Filament |
| 7 | #about | Experiencia y perfil |
| 8 | #skills | Competencias en contexto; detalle secundario |
| 9 | #blog | Insights y artículos |
| 10 | #contact | Contacto directo, formulario y CV si configurado |
| 11 | #calendly | Consulta opcional si está configurada; sin activar nueva integración |

Mapa de rutas: mantener `/`, `/projects/{slug}`, `/blog/{slug}`, `/recursos/auditoria`, `/robots.txt`, `/sitemap.xml`, y rutas POST y de administración existentes. No crear rutas falsas para Work/Services/Insights ni cambiar slugs. Preservar UTM, CSRF, protección antiabuso, Markdown sanitizado, datos de Filament y metas. La reserva de llamada queda junto al contacto. No habilitar correos ni workers.

## 2.4 Implementación incremental y criterios de aceptación

- [x] Definir dirección visual, paleta, tipografía, espaciado, componentes, IA y mapeo de rutas.
- [x] Implementar tokens, primitives, primer corte de navegación/hero y orden de secciones en la rama.
- [ ] Validar CI, desplegar únicamente en staging protegido y comprobar responsive (320, 400, 768, 1024, 1440px), teclado, foco, tema persistente, enlaces históricos, formulario y ausencia de errores JS.
- [x] Migrar tarjetas y contenido de proyectos/casos, solucionar navegación de tarjetas con clic no semántico y eliminar animaciones inline heredadas en estas dos secciones.
- [x] Migrar páginas individuales de proyectos y mejorar resúmenes de tarjetas.
- [x] Migrar servicios/ofertas y propuesta de valor; conservar capacidades gestionadas por Filament.
- [ ] Migrar about, skills, blog y contacto; extraer sus textos estáticos a traducciones o datos con una única fuente, sin inventar contenido.
- [ ] Validar estados vacíos, media real, accesibilidad manual y Lighthouse con baseline comparable; conservar noindex y protección HTTP.

No sustituir la prueba de teclado por Lighthouse. Repetir auditorías PHP/JS, build, tests, e2e y verificación de seguridad antes del cierre. La nueva identidad debe validarse con el propietario antes del rediseño completo. Criterio de éxito: visitante entiende qué hace Ramiro, puede ver evidencia y contactar en pocos pasos; no objetivos métricos inventados.

## 2.5 Evidencia del primer corte en staging (28/12/2026)

- Código desplegado: `411cc29c43a32be13cce4b8f3ac16cb1448982f3`. [CI del código](https://github.com/leranuva/portfolio/actions/runs/52424538150): tres jobs exitosos, PHP 8.3/8.4, build, tests, Pint y auditorías Composer/npm. Artefacto compilado asociado al mismo SHA, con comprobación de integridad antes de copiar.
- Despliegue exclusivamente en `staging.ramironuva.com`: comprobaciones de entorno y baseline, manifest/archivos verificados, respaldo privado `stage-pre-phase2-411cc29c` (modo 700) y confirmación `PHASE2_FOUNDATION_DEPLOYED`. Cachés de configuración y Blade regeneradas exitosamente. No hubo migraciones ni cambios en producción.
- Prueba real en Edge: hero y navegación renderizados en escritorio, tema claro/oscuro y persistencia tras recarga; CTA de trabajo llega a `#case-studies`. Emulación a 400 y 320 px: botones apilados, hero sin desbordamiento horizontal visible; menú abre y navega a `#contact`, se cierra al elegir enlace y Escape devuelve foco visible al botón. Wordmark vuelve a `#home`. Formulario visible a ambos anchos, sin envío. Consola sin errores JS visibles durante la prueba (no equivale a una auditoría exhaustiva).
- Pendiente el recorrido completo a 768, 1024 y 1440 px exactos, todas las rutas/componentes, envío sintético del formulario, verificación independiente de controles de seguridad y comparación Lighthouse. La lista 2.4 se mantiene abierta deliberadamente. La identidad requiere revisión del propietario antes de extenderla a las secciones heredadas.

## 2.6 Segundo corte: casos y proyectos

- Casos existentes migrados a catálogo de traducciones y tarjetas editoriales, con enlaces al detalle únicamente si el slug correspondiente pertenece a un proyecto publicado. Sin inventar métricas, imágenes o resultados.
- Proyectos publicados de Filament: tarjeta con enlace HTML nativo, resumen textual derivado de la descripción, categoría e imagen real si existe. Sin imágenes ficticias ni iconos de carpeta. Filtro por categoría mediante módulo JS y estado aria-pressed, anuncio de resultados, sin ocultar contenido con JavaScript desactivado. Categorías sin proyectos publicados se omiten; se conserva acceso a proyectos sin categoría mediante All projects.
- Componentes y CSS externo compartidos, sin estilos o expresiones JS inline en estas secciones. Pruebas de publicación, enlaces, estados vacíos y lógica del filtro. No se modifica la zona administrativa ni la vista individual en este corte.

### Evidencia del segundo corte (28/12/2026)

- Código desplegado: `0baef6b40500f1f7b7fd8a00327ea78effc8df0d`. [CI](https://github.com/leranuva/portfolio/actions/runs/52426230583): tres jobs exitosos (PHP 8.3 y 8.4, build, pruebas, formato y auditorías de seguridad); 29 pruebas PHP y 136 aserciones registradas en PHP 8.3; prueba Node del filtro exitosa. Sin nuevas dependencias.
- Artefacto de CI asociado a ese SHA (ID 18104861845), comprobación de integridad, baseline y hashes de los 13 archivos fuente del despliegue. Respaldo privado `stage-pre-work-0baef6b4` (modo 700). Confirmación de terminal: `PHASE2_WORK_DEPLOYED 0baef6b40500f1f7b7fd8a00327ea78effc8df0d`; cachés de configuración y Blade regeneradas. Sin migraciones, ni cambios de configuración, administración o producción.
- Edge en staging protegido: ambos casos visibles; enlaces a BlueDraft y Flat Rate Imports y los cuatro detalles existentes abiertos correctamente; retorno al portfolio. Filtros: All projects 4, Web App 2, Enterprise System 1, E-commerce 1. Controles expuestos como botones de activación, contador de resultados, foco visible y navegación con Tab/Enter/Space verificados.
- Prueba visual a 320 y 768 px exactos y escritorio: tarjetas adaptables, chips y filtros con salto de línea, sin desbordamiento horizontal visible; tema claro/oscuro verificado. No constituye auditoría integral de accesibilidad. No se detectaron errores JS visibles durante el recorrido.
- Los cuatro proyectos de staging no tenían una imagen visible configurada: se validó la alternativa textual; el estado con capturas reales queda pendiente de datos del propietario. Los resúmenes automáticos pueden cortar palabras y la cuadrícula de tres columnas puede dejar una última tarjeta sola; revisar al incorporar contenido definitivo. No se ejecutó una nueva medición Lighthouse. Permanecen abiertos los controles transversales de 2.4 y la migración de páginas de detalle y demás secciones.

## 2.7 Tercer corte: páginas de detalle y resúmenes

- Composición editorial V2 con título, categoría, descripción completa en párrafos, medios reales (si existen), enlaces de regreso y contacto. Para los dos casos documentados, reutilizar los mismos hechos y tecnologías de la home; no inferir arquitectura o resultados para los demás.
- Resúmenes automáticos de hasta 180 caracteres, preferencia por frases completas y recorte por palabras; metadescripción de hasta 160 caracteres. Cuadrícula equilibrada de dos columnas en tablet/escritorio y una en móvil.
- Normalización de videos en el servidor: solo IDs válidos de YouTube/Vimeo, sin JavaScript inline; fallback a imagen. Enlaces externos HTTP(S) válidos con noopener/noreferrer. No hay cambios en BD, slugs, Filament ni dependencias.
- Pruebas de regresión de publicación, contenido escapado, resúmenes, medios, navegación y enlaces. 

### Evidencia del tercer corte (28/12/2026)

- Código: `ee5cdf91d7f6672505ea2de12882e14a8220a4b5`. [CI](https://github.com/leranuva/portfolio/actions/runs/52430470538): tres jobs exitosos, PHP 8.3/8.4, build, Pint y auditorías Composer/npm; 35 pruebas PHP y 169 aserciones registradas en PHP 8.3, una prueba Node exitosa. Seis pruebas PHP nuevas de detalle. Sin dependencias ni migraciones nuevas.
- Staging protegido exclusivamente: artefacto CI ID 18106009388, integridad del ZIP y TAR interno comprobada; 13 archivos fuente y ocho hashes de baseline verificados. Respaldo privado `stage-pre-detail-ee5cdf91` (modo 700). Confirmación de terminal: `PHASE2_DETAIL_DEPLOYED ee5cdf91d7f6672505ea2de12882e14a8220a4b5`; cachés de configuración y Blade regeneradas. Entorno staging, debug desactivado, correo log, notificaciones deshabilitadas y protección HTTP comprobados antes de desplegar. Sin cambios en producción o Filament.
- Edge: las cuatro rutas publicadas (`blue-draft-project`, `task-management-system`, `e-commerce-platform`, `flat-rate-imports-quoting-system`) renderizadas en escritorio. Se comprobó retorno al portfolio, cuadrícula 2×2, filtro Web App (dos resultados), apertura de detalle desde tarjeta y CTA hacia el formulario de contacto sin enviarlo. Consola sin errores visibles durante el recorrido. Los enlaces externos se validaron en pruebas automatizadas, sin visitar sus destinos reales.
- Flat Rate Imports: revisión a 320 y 768 px exactos y escritorio; título largo, párrafos, chips y CTAs adaptables, sin desbordamiento horizontal visible. Tema claro/oscuro, menú móvil, Escape devuelve foco al botón y Tab muestra foco en el enlace de regreso. No equivale a una certificación de accesibilidad.
- Resúmenes: tres tarjetas terminan con frases completas; BlueDraft utiliza recorte por palabra y termina en una frase incompleta («and an…»). Se recomienda un resumen editorial específico cuando se disponga de contenido curado. No había medios reales visibles en los cuatro proyectos: estados de media/fallback cubiertos por pruebas sintéticas, pendientes de revisión visual con capturas o videos reales del propietario. No se realizó una nueva auditoría Lighthouse; permanece pendiente la validación transversal de la fase 2.

## 2.8 Cuarto corte: servicios y propuesta de valor

- Propuesta de valor orientada a operaciones: automatizar tareas repetitivas, centralizar datos e integrar herramientas. Se mantiene el idioma inglés del sitio. Las tres modalidades existentes se presentan con entregables claros y sin ranking comercial no comprobado, precios o cifras inventadas.
- Los anchors históricos #problem, #offers (ancla interna al inicio del mismo bloque) y #services permanecen disponibles. La navegación Services llega al inicio de la propuesta. CTA al contacto y a casos de estudio.
- Capacidades técnicas: lista editorial con todos los registros existentes, ordenados por la consulta original y escapados; sin iconos decorativos dinámicos. Estado vacío explícito. Sin modificación de la BD, Filament, dependencias o rutas.
- Componentes reutilizados y CSS externo con tokens V2, sin estilos, scripts o animaciones inline en los tres bloques. Pruebas de regresión de anclas, contenido, orden, escape y estado vacío. Evidencia registrada a continuación.

### Evidencia del cuarto corte (28/12/2026)

- Primer CI detectó una regresión del orden histórico de anchors; se corrigió antes del despliegue, sin modificar las pruebas existentes. Código desplegado: `701a814aa7e2c60efaad560d4b2ef71d9bfcd937`. [CI final](https://github.com/leranuva/portfolio/actions/runs/52433445299): tres jobs exitosos, PHP 8.3/8.4, build, Pint, Composer audit y npm audit; 37 pruebas PHP y 183 aserciones en PHP 8.3 y una prueba Node exitosa. Dos pruebas PHP nuevas.
- Artefacto CI ID 18108046423 asociado al mismo commit; se verificaron SHA-256 del ZIP y TAR interno, hashes Git de ocho archivos fuente y seis archivos baseline. En Hostinger: controles de entorno staging, debug desactivado, correo log, notificaciones desactivadas y protección HTTP, comprobación de checksums y baseline, respaldo privado `stage-pre-services-701a814a` (modo 700; 20,8 KB). Confirmación `PHASE2_SERVICES_DEPLOYED 701a814aa7e2c60efaad560d4b2ef71d9bfcd937`; cachés de configuración y Blade regeneradas. Sin cambios en producción, dependencias, datos, Filament ni configuración persistente.
- Edge en staging: menú Services desde detalle y home llega a #offers; CTA de capacidades llega a #contact con formulario visible (sin envío), CTA secundario llega a #case-studies. Tres ofertas y tres capacidades reales (Web Development, APIs & Backend, Software Architecture) visibles; temas claro y oscuro. Emulación de 320 y 768 px: títulos, tarjetas, entregables y CTAs legibles sin recortes visibles; una columna a 320, tres tarjetas a 768 y escritorio. Menú móvil abre, navega a servicios, se cierra y Escape devuelve foco visible. No equivale a auditoría exhaustiva de accesibilidad.
- Consola sin errores JavaScript visibles, pero DevTools indica dos advertencias de campos sin atributo autocomplete; el formulario heredado no se modificó en este corte. Resolver al migrar contacto. No se realizó una nueva medición Lighthouse; sigue pendiente la evaluación transversal. La propuesta de valor es una revisión editorial de los servicios existentes, no una afirmación de métricas o precios verificados; validar el copy comercial con el propietario.


### 2.9 — Galería híbrida de demos

- Catálogo público /demos con filtros y páginas individuales; demos destacadas en inicio y relacionadas con cada proyecto.
- Administración en Filament > Portfolio > Demos: formatos interactivo, video, capturas y aplicación pública; borradores, fechas, orden y destacados.
- Migración aditiva project_demos; medios privados, acceso público únicamente si demo y proyecto están publicados.
- Publicación interactiva requiere HTTPS y declaración administrativa de aislamiento. Esta declaración no constituye verificación automática del entorno.
- Antes de publicar cada demo real: entorno separado, datos sintéticos, permisos mínimos, sin correo/pagos reales, sin secretos públicos, límites de solicitudes, limpieza periódica y revisión de enlaces. Para proyectos de terceros, confirmar autorización y anonimizar capturas.
- No se incluyen proyectos ficticios ni se publican URLs reales sin información del propietario.
- CI final (28/12/2026, commit `4f599846`): 42 pruebas y 222 aserciones en PHP 8.3 y 8.4; JavaScript, build, Pint y auditorías Composer/npm correctos. [Evidencia CI](https://github.com/leranuva/portfolio/actions/runs/52436234840).
- Desplegado únicamente en staging: paquete verificado contra SHA-256 y 23 blobs; respaldo previo privado de código y SQL con comprobación de cantidad de tablas, integridad gzip y SHA-256. Migración aditiva comprobada como ejecutada. No se realizó restauración del respaldo en este paso.
- Se regeneró la caché de rutas tras detectar que no incluía las rutas nuevas; se comprobaron las 6 rutas públicas/administrativas. Se validó el catálogo vacío en escritorio, 768 px y 390 px, filtro interactivo, enlace en inicio, detalle inexistente 404 y redirección de Filament a login para visitante no autenticado.
- Creación/edición/publicación desde Filament, visibilidad de borradores y medios y acceso de usuario permitido/no permitido verificados por pruebas automatizadas con datos sintéticos. No se creó una nueva cuenta administrativa de staging ni se cargaron demos reales. Quedan pendientes la revisión visual de una galería poblada y la aceptación administrativa en staging con una cuenta autorizada, así como Lighthouse con contenido real.
- Sin cambios en producción ni dependencias.

#### Validación operativa del piloto real (28/12/2026)

- Piloto: **Flat Rate Imports — Import Quotation System**, asociado al proyecto publicado existente `flat-rate-imports-quoting-system`. URL de referencia: https://flatrateimports.com/cotizador y repositorio https://github.com/leranuva/project_fri_web (aportados por el propietario). Formato **Public application**, no demo interactiva aislada: el enlace apunta al servicio real. No se enviaron cotizaciones, formularios ni datos personales, ni se modificó producción. Texto público en inglés coherente con el sitio, con instrucciones de exploración y advertencia explícita de no enviar datos de prueba.
- Filament en staging protegido: cuenta administrativa sintética autorizada temporalmente, acceso real al panel, selección del proyecto, alta de borrador ID 1 con portada JPEG y captura móvil PNG actuales, subida de ambas confirmada. Detalle y portada en borrador devolvieron 404 al acceder directamente. Edición de la fecha de publicación desde Filament y confirmación Saved; posteriormente el detalle fue accesible sin sesión administrativa y ambos medios se renderizaron. La vista de edición no mostró miniaturas de los archivos persistidos en la revisión inicial (aunque el contenido público sí se visualizó); investigar la previsualización privada de Filament. No se probó eliminación de una demo real.
- Limpieza: el helper de staging confirmó `TEMP_ADMIN_REMOVED; ORIGINAL_ENV_HASH_RESTORED; CONFIG_CACHE_REBUILT`; se retiraron sus dos archivos temporales del servidor. La sesión anterior al recargar el editor volvió a /admin/login. Se conserva únicamente el registro piloto y sus medios en staging, no se versionan datos ni credenciales. No se modificó la rama principal.
- Validación funcional y visual Edge: [/demos](https://staging.ramironuva.com/demos) y [/demos/1](https://staging.ramironuva.com/demos/1), tarjeta, filtros All/Public application (piloto visible), Video walkthrough (estado vacío), enlace del proyecto individual al detalle y demo destacada en home. El enlace externo del detalle apunta al cotizador suministrado. La galería y detalle renderizaron en 390 y 768 px y escritorio sin desbordamiento horizontal visible; galería en tema claro y oscuro, foco visible del filtro mediante Tab. La imagen de portada desplaza el CTA principal por debajo del primer viewport en desktop y móvil; la captura vertical ocupa mucho espacio en escritorio. Conviene compactar la composición y conservar legibilidad.
- Lighthouse 13.6.0, Edge DevTools, navegación en staging protegido, una medición de laboratorio por combinación, tema oscuro. Móvil: Moto G Power emulado, limitación de 4G lenta. No son datos de campo ni certificación de accesibilidad.

| Página | Dispositivo | Rendimiento | Accesibilidad | Buenas prácticas | SEO | FCP | LCP | TBT | CLS |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|
| /demos | Móvil | 80 | 98 | 100 | 66 | 1,5 s | 3,2 s | 0 ms | 0,255 |
| /demos/1 | Móvil | 81 | 100 | 100 | 66 | 1,6 s | 3,0 s | 0 ms | 0,254 |
| /demos | Escritorio | 100 | 98 | 100 | 66 | 0,4 s | 0,7 s | 0 ms | 0,001 |
| /demos/1 | Escritorio | 85 | 100 | 100 | 66 | 0,5 s | 0,7 s | 0 ms | 0,284 |

- El SEO 66 es compatible con el noindex intencional de staging; el informe de galería identifica como fallo el bloqueo de indexación. Conservarlo. Lighthouse detecta orden no secuencial de encabezados de galería; el código usa H3 en la tarjeta incluso cuando el catálogo solo tiene H1. Corregir semántica según contexto (H2 en catálogo, H3 en sección H2). Diagnosticar el CLS con trazas de cambios de diseño, reservar dimensiones intrínsecas para medios y revisar carga tipográfica y prioridad de portada; comprobar la previsualización de archivos privados en Filament y mejorar posición de CTA y tamaño de capturas. Repetir mediciones y pruebas de regresión; objetivos propuestos CLS <= 0,1 y LCP <= 2,5 s. El control funcional con contenido real está completado; la aceptación de calidad visual/rendimiento y el cierre de 2.9 **permanecen abiertos**. No avanzar a producción.
