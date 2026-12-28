# Portfolio Ramiro

Portfolio profesional de Ramiro Núñez Valverde, con proyectos, blog, panel de administración y captación de oportunidades.

[Portfolio en producción](https://ramironuva.com) · [GitHub](https://github.com/leranuva)

![Portfolio Ramiro](docs/screenshots/home.png)

## Stack

- Laravel 12 y PHP 8.3+
- Filament 5, Livewire 4, Blade, Alpine.js y Tailwind CSS 4
- Vite 7
- SQLite para desarrollo y pruebas; MySQL para producción
- PHPUnit y Laravel Pint

## Instalación local

Requisitos: PHP 8.3+ con las extensiones requeridas por Composer, Composer 2, Node.js 22.12+ (rama 22 en `.nvmrc`) y una base SQLite o MySQL local.

```bash
git clone https://github.com/leranuva/portfolio.git
cd portfolio
composer install
cp .env.example .env
php artisan key:generate
```

Crea el archivo `database/database.sqlite` si usas SQLite, o configura una base MySQL local en `.env`. En Windows, puedes copiar la configuración usando `Copy-Item .env.example .env`.

```bash
php artisan migrate
npm ci
npm run build
php artisan storage:link
php artisan serve
```

Para desarrollo con recarga automática, ejecuta `npm run dev` en otra terminal.

Los datos de demostración son **opcionales**:

```bash
php artisan db:seed
```

El seeder está restringido a `local` y `testing`: inserta registros faltantes sin sobrescribir los existentes ni truncar tablas. No lo uses para despliegues ni para restaurar contenido real. Los usuarios administrativos se crean explícitamente con `php artisan make:filament-user` y deben estar autorizados en `ADMIN_EMAILS`.

## Pruebas y calidad

```bash
npm run build
php artisan test
vendor/bin/pint --test
composer audit --locked
npm audit --audit-level=info
```

PHPUnit utiliza SQLite en memoria. El workflow CI compila el frontend, ejecuta pruebas con PHP 8.3 y 8.4, comprueba los requisitos reales de PHP, la coincidencia de assets publicados, el formato de cambios y audita los lockfiles. No despliega a producción.

## Captación e integraciones

La aplicación registra leads, puntuación, eventos y origen UTM. El panel Filament permite gestionar el contenido y los contactos. Calendly admite eventos firmados; las integraciones de Brevo y los seguimientos externos requieren una dirección verificada y deben permanecer desactivados hasta completar y validar ese flujo.

| Variable | Propósito |
| --- | --- |
| `ADMIN_EMAILS` | Lista explícita de administradores autorizados |
| `CONTACT_NOTIFY_ADMIN` | Notificación interna opcional |
| `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` | Protección antispam opcional |
| `CALENDLY_WEBHOOK_SIGNING_KEY` | Validación de webhooks |
| `LEAD_WEBHOOK_URL` / `BREVO_API_KEY` | Integraciones externas |
| `LEAD_FOLLOWUP_EMAILS` | Seguimiento externo (mantener desactivado hasta validar verificación) |

Consulta `.env.example` y la documentación de seguridad. Nunca publiques credenciales ni archivos `.env`.

## Documentación

- [Reglas del proyecto](docs/project_rules.md)
- [Portfolio V2: fase 1 y criterios de salida](docs/PORTFOLIO_V2_PHASE_1.md)
- [Plan de seguridad](docs/PLAN_SEGURIDAD.md)
- [Despliegue en Hostinger](docs/DEPLOY_HOSTINGER.md)
- [Índice de documentación](docs/README.md)

## Licencia

MIT.
