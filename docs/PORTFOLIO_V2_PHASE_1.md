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
| CI | Build, pruebas PHP 8.2/8.3, formato de cambios y auditorías de dependencias | GitHub Actions |
| Documentación | Instalación reproducible con lockfiles y requisitos de Node corregidos | Revisión del README |
| Dependencias | No cambiar versiones ni regenerar lockfiles sin resultados de auditoría y compatibilidad | Revisar las auditorías Composer y npm |

El seed de demostración puede volver a insertar registros faltantes; no es un mecanismo de sincronización ni de restauración. La coincidencia usa claves naturales (slug, nombre/categoría o etiqueta) y preserva registros existentes. No ejecutar seeders en producción.

El blog conserva Markdown, enlaces seguros e imágenes relativas; los artículos antiguos con HTML embebido pueden requerir revisión editorial antes del despliegue.

## Primera ejecución de CI (27 de diciembre de 2026)

[Run 52219185258](https://github.com/leranuva/portfolio/actions/runs/52219185258), commit `3e8abd8680e37d7161b277d8bc2c4e7de7511530`.

- PHP 8.2: build correcto y 25 pruebas aprobadas (99 aserciones).
- Composer audit: 106 avisos de seguridad sobre 26 paquetes, incluidos Laravel, Filament, Livewire y componentes Symfony. Existen avisos de severidad alta; se requiere una actualización de dependencias probada y volver a auditar.
- npm audit: un aviso moderado de Axios; el umbral de fallo alto no se alcanzó.
- Pint: un archivo con problemas de formato heredados; corregido en el siguiente commit.

Los avisos corresponden a los lockfiles existentes, no prueban que la aplicación haya sido explotada. No desactivar ni ignorar globalmente las comprobaciones. La remediación requiere resolver versiones compatibles mediante Composer y npm, regenerar los lockfiles y activos publicados de Filament/Livewire cuando proceda y repetir todas las pruebas antes del despliegue.

## Criterios para cerrar la fase

- [ ] Build de producción correcto con Node 22.12+.
- [ ] Pruebas de regresión y seguridad verdes en PHP 8.2 y 8.3.
- [ ] Revisar resultados de formato y auditoría; resolver o documentar excepciones con justificación.
- [ ] Validar requisitos reales de PHP, extensiones, almacenamiento, colas y caché en Hostinger.
- [ ] Obtener una copia privada de base de datos y almacenamiento y comprobar restauración en un entorno aislado.
- [ ] Confirmar que los workers antiguos no reactivan envíos externos y revisar las recomendaciones de [seguridad](PLAN_SEGURIDAD.md).
- [ ] Establecer baseline Lighthouse y revisar el sitio en staging antes del rediseño.

## Límites y pasos posteriores

No se han actualizado dependencias ni ejecutado migraciones en producción. No activar Brevo ni correos externos hasta completar la verificación de direcciones, idempotencia y controles de abuso. El despliegue requiere revisión y autorización separadas.

Fase 2: identidad visual, tokens de diseño, arquitectura de información y prototipos responsive. Mantener las URLs existentes hasta definir redirecciones y conservar los registros administrados por Filament.
