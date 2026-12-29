# Portfolio V2 — Phase 2.9 optimization validation

Date: 2026-12-28 (America/New_York). Scope: `feature/portfolio-v2` and password-protected staging only. No production changes, migrations, or production application requests.

## Release

- Deployed application commit: `7ddea254d9bb7950b616bb5f4c7e4c53d225b04b`.
- [Successful CI run](https://github.com/leranuva/portfolio/actions/runs/52442991262): PHP 8.3 / 8.4, strict Composer validation, platform requirements, published asset verification, JavaScript test/build, PHP tests (44 passed, 247 assertions on PHP 8.3), Pint, Composer audit and npm audit.
- Livewire 4.4.13 → 4.4.14 only; critical advisory GHSA-cj62-77f8-5j8p. No other dependency changes. Hostinger Composer install from lock reported one upgrade and zero installs/removals. No new dependency.
- Artifact and inner archive SHA-256 verified. Staging file baseline and package SHA-256 verified before copy.
- Private backup: `stage-pre-opt-7ddea254` (source, previous manifest, vendor tar.gz, staging SQL dump); verified checksums, gzip integrity and SQL table count before deployment. No actual restoration test was performed for this backup. Rollback prepared; not invoked. Application returned from maintenance mode and route/config/view caches rebuilt.

## Changes

- Initial mobile navigation state applied before first paint; no-JS fallback maintained.
- Image dimensions and explicit above-fold loading priority; compact demo header and public application CTA before cover.
- Accessible filter target sizes and heading hierarchy; screenshot count bounded.
- Filament privately serves persisted cover/screenshots via a same-origin preview route with panel access checks, MIME validation, private no-store and nosniff; path tampering prevention retained. Regression tests added.

## Lighthouse (Edge DevTools, navigation, four categories)

Single lab run per profile, authenticated at the HTTP Basic layer, no application admin session. Results can vary with machine, network and browser conditions. SEO 66 expected for protected noindex staging.

| Page/profile | Performance before → after | Accessibility before → after | Best practices | SEO | LCP after | CLS before → after | TBT after |
| --- | --- | --- | --- | --- | --- | --- | --- |
| /demos mobile | 80 → 93 | 98 → 100 | 100 | 66 | 3.2 s | 0.255 → 0 | 0 ms |
| /demos desktop | 100 → 100 | 98 → 100 | 100 | 66 | 0.7 s | 0.001 → 0.001 | 0 ms |
| /demos/1 mobile | 81 → 92 | 100 → 100 | 100 | 66 | 3.2 s | 0.254 → 0 | 0 ms |
| /demos/1 desktop | 85 → 100 | 100 → 100 | 100 | 66 | 0.7 s | 0.284 → 0.01 | 0 ms |

Mobile LCP remains above the 2.5 s target. Gallery prior LCP 3.2 s; detail prior LCP 3.0 s. Do not interpret these results as production Core Web Vitals or a complete WCAG conformance assessment.

## Functional and security validation

- Real pilot Flat Rate Imports: gallery card and link to detail displayed, cover rendered in desktop and mobile emulation. CTA visible above cover; configured URL is `https://flatrateimports.com/cotizador`. No quote submitted or external production application invoked.
- Browser login to staging Filament with explicitly authorized synthetic temporary user; persisted cover (234 KB JPEG) and screenshot (898 KB PNG) correctly rendered in Edit Demo, with original pilot content retained.
- Temporary user deleted, database session revoked, exact initial environment SHA-256 restored, config cache rebuilt, helper removed. Refresh of edit route redirected back to login.
- Private cover preview route returned 403 without a Filament session, while the published demo rendered normally.
- No production deployment, merge to main, or modification of production configuration.

## Remaining follow-up

Mobile LCP optimization with responsive derivatives (e.g. WebP/AVIF where justified) and repeatable Lighthouse median runs. The remaining staging SEO penalty must not be removed by making staging indexable. Separately confirm whether production uses a vulnerable Livewire version before proposing any authorized production change.

