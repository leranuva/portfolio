# Portfolio V2 — Phase 3.3: release readiness

Date: 2026-12-29 (America/New_York). Scope: feature/portfolio-v2 and authenticated staging only. No production change, merge or release.

## Implemented and verified

- Editorial presentation uses a shared PublicationDate view component and the explicitly approved America/New_York timezone. Storage, publication eligibility and scheduling remain UTC. Regression test covers crossing midnight UTC and ensures unpublished future articles remain inaccessible. In staging both article cards and the quotation article show December 29, 2026.
- Three genuine BlueDraft screenshots (home hero, services, empty first quotation step) were captured from the publicly accessible bluedraft.cc website with owner authorization. No forms were filled or sent. Published the cover and two gallery images within the existing staging demo; checked stored hashes/MIME and visually confirmed all three render on the gallery/detail. The demo remains labeled a public application, not a sandbox. Content lives in managed storage/database rather than an automatic seed.
- Added an isolated MySQL 8.0 test service to CI on the feature branch; no external database, production data or real credentials. Existing SQLite PHP 8.3/8.4 matrix retained. No dependency or application migration change.
- [CI run 52670024704](https://github.com/leranuva/portfolio/actions/runs/52670024704) for application candidate `e2a82d6858dad9287cc337c44990bf07d9510307`: all four jobs passed. Three PHP jobs each 58 tests / 423 assertions; Pint checked 50 files; Composer audit no advisories, npm audit zero vulnerabilities, JavaScript test and asset build successful. Initial workflow configuration error was corrected before successful CI.
- Guarded staging deployment completed after a private verified backup; verified independent active database, debug disabled, mail logged, notifications/follow-up disabled and HTTP Basic protection. All five backup artifacts (SQL, storage, source, build, core counts) passed SHA-256 checks. No production deployment.
- Actual restore rehearsal with owner-approved temporary private MySQL database: imported staging SQL into an empty isolated database, verified schema count (21 tables) and core table row counts against the captured snapshot. Extracted storage, build and source in a separate private directory; first comparison detected permission differences due to restrictive umask; re-extracted preserving archived permissions and all three tar comparisons passed. Deleted the extracted copy and the temporary database; Hostinger confirmed deletion and the staging database listing returned to its original state (temporary database and associated user not listed). Original backup retained. This is a scoped data/file restore rehearsal, not an entire-host disaster recovery test, nor a production RTO/RPO measurement.
- Edge desktop, 768 px and 412 px emulation: gallery and detail rendered with real screenshots, no observed overflow. Keyboard on home: first Tab revealed Skip to content, Enter followed by Tab focused first main CTA. Home source confirmed staging canonical and robots noindex, follow. No indexing restrictions relaxed.

## Repeat Lighthouse (authenticated staging)

Single mobile simulated navigation runs in Edge DevTools; values rounded as shown by UI.

| Route | Performance | Accessibility | Best practices | SEO | LCP | TBT | CLS |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| /demos | 100 | 100 | 100 | 69 | 1.8 s | 60 ms | 0 |
| /demos/2 | 99 | 100 | 100 | 69 | 1.8 s | 40 ms | 0 |

Phase 3.2 mobile baseline for gallery was 99/100/100/69 and LCP 1.823 s; detail without media was 100/100/100/66 and LCP 1.413 s. The new media adds modest load in this single run; no CLS regression observed. This is laboratory evidence, not field Core Web Vitals or WCAG certification. SEO scores are not public indexability certification while staging remains protected and non-indexable.

## Release runbook — proposed, not executed in production

1. Obtain explicit authorization and agree maintenance window, scope, owner, recovery criteria and communication plan. Review feature diff and CI on exact candidate; do not merge/deploy automatically.
2. Final QA on staging: physical iOS Safari and Android, Firefox and another supported desktop browser; keyboard-only end-to-end and actual screen reader (VoiceOver/NVDA/Narrator) including navigation, demo and forms. Verify both themes and responsive widths. Preserve staging Basic Auth/noindex.
3. Inventory destination-specific configuration without committing secrets; confirm the correct domain, document root, PHP/database version, APP_KEY, database, mail transport, allowlist, storage, queue and scheduler. Production backup must independently be verified, including DB and private media, assets and source. Keep a recoverable previous release. The staging rehearsal does not prove a production restore.
4. Prepare a targeted, reviewable editorial migration: map projects by slug and articles by slug, demos by project plus approved external URL/type (not staging numeric IDs). Preserve existing destination rows, accounts, leads, contact data, settings and keys. Copy approved media only, verify SHA-256, MIME and references, and verify actual display. Use transactional or idempotent reviewed content changes and preview counts. Never overwrite production with a staging dump, copy staging credentials, execute generic seeders or publish synthetic records. Preserve existing public URLs and redirects.
5. Deploy only the reviewed immutable build from the authorized revision; check migrations and reversible strategy separately, rebuild/cache config and views, verify permissions and run smoke checks on home, cases, projects, both demos, articles, resource download, contact and Filament authorization. Ensure queue worker/scheduler and notification configuration are reviewed; real mail or booking tests require specific authorization.
6. Validate public HTTPS, canonical hostname, robots.txt, sitemap, per-page meta and structured data only when an authorized production release permits it. Do not remove staging protection. Capture fresh public Lighthouse and monitor logs, errors and field metrics.
7. Roll back on unexpected 5xx, access-control failure, lost content, broken lead flow or critical regression. Restore previous code/assets first where compatible; if data recovery is needed, preserve new records and coordinate safe database recovery rather than blindly replacing live data. Recheck smoke flows and document results.
8. Measure conversion after launch with privacy-conscious denominator and consistent CTA attribution. Existing allowlisted client hints do not prove source or uplift. Do not claim improvement without real observations.

## Remaining gates / decision

- Physical-device and independent browser matrix; complete screen-reader QA. Keyboard smoke and automated accessibility scores are not substitutes.
- Verify user revocation independently if required by the release checklist (associated temporary row disappeared from the Hostinger staging database list).
- Independent full-host recovery procedure, production-specific backup/restore readiness and actual RTO/RPO are not established by this rehearsal.
- Review approved content transfer, actual public SEO/indexability and operational smoke checks in a separately authorized release.
- Conversion uplift is unmeasured. No production launch is authorized or performed.

Status: technical candidate validated in staging; **conditional release readiness**, not unconditional production sign-off.
