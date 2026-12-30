# Portfolio V2 — Final QA (staging)

Date: 2026-12-29 (America/New_York). Scope: `feature/portfolio-v2` and authenticated `staging.ramironuva.com` only. No production access/change, release, merge, real submissions, credential changes or dependency changes.

## Candidate and CI

- Deployed application candidate: `e2a82d6858dad9287cc337c44990bf07d9510307` (phase 3.3).
- Branch head at start of final QA: `0811c3fa5f1bac2eb8aa74e1e5398920e80f1c2a` (documentation-only restore verification).
- [CI run 52671838918](https://github.com/leranuva/portfolio/actions/runs/52671838918) completed successfully on that exact head. All four jobs passed: PHP 8.3 SQLite, PHP 8.4 SQLite, PHP 8.3 MySQL 8.0, formatting/dependency audits. Each PHP job: 58 tests and 423 assertions; JavaScript test and asset build passed; Composer reported no security advisories and npm zero vulnerabilities. Node tooling emitted a DEP0169 deprecation warning; not a failed test or known vulnerability.
- Phase 3.3 [release QA and restoration report](PORTFOLIO_V2_PHASE_3_3.md) remains the baseline. No new Lighthouse numbers are claimed in this report. The latest executed mobile measurements from that report: /demos 100/100/100/69; /demos/2 99/100/100/69 (performance/accessibility/best practices/SEO), LCP 1.8 s and CLS 0 each. Staging remains Basic Auth protected and noindex; this is lab data, not field metrics or public SEO certification.

## Observed functional and responsive coverage

Real Windows desktop Edge and Brave (both Chromium-family); device emulation in Brave, not physical hardware. Visual sampling, not exhaustive visual pixel comparison.

| Browser / viewport | Observed test | Result |
| --- | --- | --- |
| Edge desktop | Home keyboard: Skip to content → first main CTA → contact, form labels and controls, empty required Name; native validation returned focus to Name | Pass |
| Edge desktop, 200% zoom | Home/contact text enlargement, responsive navigation and visible form fields | Pass (sampled) |
| Edge desktop, 400% zoom | Hero text and CTAs reflow; open navigation exceeds short viewport height | **Fail — QA-01** |
| Brave desktop | Home, light/dark switch and restore; BlueDraft detail; staging link target to https://bluedraft.cc/ verified without opening it | Pass |
| Brave desktop | BlueDraft demo: cover, two visible screenshots, warning that live site is not sandbox, internal CTA and project links | Pass |
| Brave 400 px (emulated) | BlueDraft screenshot cards and CTA stack vertically | Pass |
| Brave 320 px (emulated) | Demo detail for BlueDraft (header, image, screenshots, CTA), Flat Rate Imports (title, cover, warning), gallery filter navigation and empty state, home hero/case card and contact section | Pass (sampled) |
| Brave 320 px (emulated) | Open mobile menu, Escape closes it; visible focus ring returns to toggle | Pass at tested height |
| Brave 320 px (emulated) | Quotation article (editorial date Dec 29, 2026/title/body), audit checklist title/form, empty required email validation and visible focus | Pass |
| Brave 768 px (emulated) | Home and case card layout; Flat Rate Imports demo title/cover | Pass |
| Brave 1024 px (emulated) | Audit checklist, desktop nav breakpoint, form and required field message | Pass |

No observed horizontal clipping in sampled 320 px views; heights for Brave emulation were 1191 px, not representative of every phone/landscape device. Accessibility tree exposes main/navigation, headings, forms, and named images/links; this is not an actual screen-reader speech test. Both browsers maintained authentication throughout successful navigation. Browser zoom returned to 100%, dark theme restored and DevTools closed. No browser protection was disabled. No new contact or checklist lead was submitted (empty forms blocked by native browser validation).

## QA-01 — Open mobile navigation clips at short viewport height

Priority: high before accessibility sign-off; reproducible using Edge 400% zoom on Windows desktop (effective viewport approximately 426 x 326 CSS px, based on window rendering). At the top of home, open navigation: Work, Services, About, Insights, Contact display, but the dark-mode button is partly below the viewport. Tab reaches it with visibly clipped focus and wheel scrolling did not expose it. Escape closes menu and 100% zoom restores normal layout. This is an observed short-height navigation defect, not a claim of a full WCAG audit or that all content is unreachable.

The shared CSS `resources/css/portfolio/foundation.css` keeps `.portfolio-nav` sticky and expands the panel vertically without a bounded scroll area. Proposed targeted change: in mobile layout, constrain expanded navigation to viewport height with a scrollable container (fallback for vh and dynamic viewport units), preserving focus outlines, Escape/focus restoration, desktop behavior and no-JS fallback. Keep styles in the shared stylesheet; no inline code, no duplicated components. Reproduce at 320 x 320 and 640 x 360, verify the last control can scroll fully into view using keyboard and pointer at 400% zoom, then rerun CI, deploy guarded to staging, and repeat Lighthouse/visual QA. No source/asset change or deployment has been made as part of this QA evidence commit.

## Release gate status

- **Blocked for unconditional release:** resolve and retest QA-01.
- Physical iOS Safari and Android Chrome: no devices available, explicitly confirmed by owner. Gecko (Firefox) not installed and owner declined installation; WebKit not validated. Edge and Brave share Chromium, so this is not independent-engine coverage.
- Actual screen reader (Narrator/NVDA/VoiceOver): incomplete. Attempt to start Windows Narrator was blocked by active user input; no actual spoken feedback was validated. Keyboard and accessibility tree checks are not substitutes. No WCAG conformance certification claimed.
- Previously documented production-specific backup/restore, content migration, private configuration and public SEO smoke gates remain subject to separate explicit authorization. No production launch performed.
- Full QA is therefore **not closed**. Staging passes the sampled core functional routes and the prior CI, with one confirmed accessibility defect and explicit coverage gaps. Next: correct QA-01 in the feature branch, validate in staging and repeat the remaining accessibility checks before a release decision.


## QA-01 remediation — 2026-12-29 (America/New_York)

This addendum supersedes the QA-01 failure, the screen-reader gap for the tested menu, and the Lighthouse baseline above. It does not supersede the independent-engine, physical-device, or production release gates.

- Application fix: [`6fd71de707f21b63a5ef9b1572c619494ada3468`](https://github.com/leranuva/portfolio/commit/6fd71de707f21b63a5ef9b1572c619494ada3468), on `feature/portfolio-v2` only. Shared foundation CSS bounds the expanded mobile navigation using vh/dvh, allows vertical overflow and scroll padding; no-JS navigation uses normal document flow. Existing JS and accessible names/states unchanged. No new dependencies or schema changes.
- [CI #54, run 52674469998](https://github.com/leranuva/portfolio/actions/runs/52674469998): all four jobs completed successfully (PHP 8.3, PHP 8.4, isolated MySQL 8.0, formatting and Composer/npm audits). JS tests, PHP tests, asset builds and artifact upload passed. No new automated browser regression was added; manual regression evidence follows.
- Exact CI artifact 18208404767 verified against GitHub ZIP SHA-256 `92379c84e1a5d3b2d425d1455a2fad4fd397a3cdd0b12ff944c4f6cf927ebcf6`; internal build tar checksum matched. Staging-only deployment used preflight checks, verified backup of old source/build and staging database, rollback trap and cache rebuild. Hostinger terminal returned `QA01_DEPLOYED_6fd71de` and application is live. Private backup path relative to staging root: `stage-pre-qa01-6fd71de`. This is a backup verification, not a fresh restore exercise.

### Manual regression on the deployed candidate

| Test | Result |
| --- | --- |
| Edge, actual 400% browser zoom, home (~426 × 326 CSS px) | Pass: expanded menu scrolls independently; six Tabs expose entire theme control and focus outline. Space switches themes in both directions; Escape closes and focuses toggle. |
| Edge DevTools, 320 × 320 CSS px, /demos/2 | Pass: wheel exposes entire last control; six Tabs reach it with visible focus; Escape returns focus to toggle. |
| Edge DevTools, 640 × 360 CSS px, /demos/2 | Pass: six Tabs reveal last control entirely, Escape restores focus. |
| Edge desktop 100% | Pass: normal horizontal navigation rendered after restoring zoom and disabling emulation. |
| Windows Narrator, Edge 400%, home | Pass for menu: real Narrator was activated and its cyan focus indicator tracked links and theme control. Its Speech Recap documented “Main navigation navegación, Toggle menu, botón, contraído”, “expandido”, Work, Services, About, Insights, Contact as vínculos, and “Toggle dark mode, botón de activación, activado” then “desactivado”. Enter opened; Space toggled theme; Escape closed and returned visual and Narrator focus. Audio capture was unavailable in this session, so actual announcements were verified through Narrator’s own speech history, not a recording or AX simulation. Narrator was stopped and original theme/zoom restored. |

Post-fix Brave retest was not completed (window minimized); the earlier Brave coverage remains valid for its earlier candidate only. No-JS fallback was reviewed in source but not manually exercised. Physical devices and non-Chromium engines remain unresolved.

### Fresh Lighthouse mobile results

Edge DevTools Lighthouse 13.6.0, navigation mode, simulated Moto G Power; authenticated staging only, one run per route. Values are lab observations.

| Route | Performance | Accessibility | Best practices | SEO | FCP | LCP | TBT | CLS |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| / | 100 | 100 | 100 | 69 | 0.9 s | 0.9 s | 70 ms | 0 |
| /demos | 100 | 100 | 100 | 69 | 0.8 s | 1.1 s | 80 ms | 0 |
| /demos/2 | 99 | 100 | 100 | 69 | 1.4 s | 1.8 s | 0 ms | 0 |

The previous two demo scores were reproduced, with no CLS regression; gallery LCP was lower in this run. SEO remains 69 under protected/noindex staging; this is not public SEO validation. A perfect automated accessibility score is not WCAG certification.

**QA-01: resolved on the tested candidate; actual Narrator menu check passed.** The release is still conditional on previously documented device/engine and production-specific gates. No production access, deployment, merge, real form submission, security configuration change or new credential was performed.


## Navigation expansion regression — 2026-12-29 (America/New_York)

This addendum is the latest QA evidence for the deployed navigation candidate and supersedes the preceding Lighthouse table for the three measured routes. Historical QA and remediation evidence is retained.

### Candidate, change and CI

- Deployed application candidate: [`24ae860e37640c4dcf6190a5c854581ecbf372a8`](https://github.com/leranuva/portfolio/commit/24ae860e37640c4dcf6190a5c854581ecbf372a8), exclusively on `feature/portfolio-v2`.
- Shared menu now exposes seven ordered destinations: Work → Projects → Demos → Services → About → Insights → Contact. Projects targets the existing home fragment `#portfolio` (Featured projects), and Demos targets the named gallery route `/demos` (not an external application or a fragile fragment). Previous link destinations are retained. Regression test asserts the exact ordered, unique destinations on home and gallery.
- [CI run 52677592113](https://github.com/leranuva/portfolio/actions/runs/52677592113) for the navigation commit was rechecked: completed successfully. PHP 8.3/8.4, isolated MySQL 8.0, formatting and dependency audit jobs passed; JS/PHP tests and asset builds passed.
- Staging deployment previously verified the three changed application files against their baseline, recorded a private verified source backup (`stage-pre-nav-24ae860`), rebuilt application caches and returned `NAV_DEPLOYED_24ae860`. No database or asset changes were needed. This QA session made no further deployment, application, dependency, schema, credential or data changes.

### Lighthouse mobile regression

Edge DevTools, Navigation mode, mobile simulation (412 × 823 during audit), four categories selected on authenticated staging. One new laboratory run per route, same route set as QA-01 remediation. Score order: performance/accessibility/best practices/SEO. Report URLs and metric values were read directly from the Lighthouse panel.

| Route | Performance (previous → current) | Accessibility | Best practices | SEO | FCP | LCP | TBT | CLS |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| / | 100 → 100 | 100 | 100 | 69 | 0.8 s | 0.8 s | 80 ms | 0 |
| /demos | 100 → 99 | 100 | 100 | 69 | 1.4 s | 1.8 s | 0 ms | 0 |
| /demos/2 | 99 → 99 | 100 | 100 | 69 | 1.4 s | 1.8 s | 0 ms | 0 |

Home LCP changed 0.9 → 0.8 s; gallery 1.1 → 1.8 s (+0.7 s) with TBT 80 → 0 ms; demo detail unchanged at 1.8 s. All current lab LCP measurements are at or below 1.8 s and CLS remains 0. The gallery score is one point lower; single-run variation cannot establish causality or statistical significance. Monitor gallery LCP, rather than introducing speculative optimizations. No observed regression in automated accessibility or best practices. SEO remains 69 on Basic Auth protected/noindex staging: public indexing checks remain deferred to the authorized release. These are lab scores, not field Core Web Vitals or a WCAG certification.

### Accessibility and navigation regression

| Test | Observed result |
| --- | --- |
| Edge desktop 100%, home, gallery and demo detail | Pass: shared navigation renders the seven entries; Projects and Demos are named links with the correct local destinations. |
| Edge DevTools, 640 × 360 CSS px, /demos/2 | Pass: opened menu, eight Tab presses reached the theme button with fully visible focus and automatic menu scrolling; Space changed to light then dark; Escape closed the menu and restored visible focus to the toggle. |
| Edge DevTools, 320 × 320 CSS px, /demos/2 | Pass: menu has a vertical scroll region; eight Tab presses revealed the complete last control and focus outline; Escape closed and restored toggle focus. |
| Edge real browser zoom 400%, home, Windows Narrator active | Pass: cyan Narrator focus indicator and site focus ring on both Projects and Demos, then on the fully visible theme control after eight total Tabs from toggle. Escape closed and restored both focus indicators to toggle. |
| Windows Narrator Speech Recap, home | Pass for new links and menu state: actual speech history showed “Main navigation navegación, Toggle menu, botón, expandido”, “vínculo, Projects”, “vínculo, Demos”, “vínculo, Insights”, “Toggle dark mode, botón de activación, activado” and “Toggle menu, botón, contraído”. Speech history verified visually; no audio recording. |

QA-01 did **not** recur with seven destinations at tested heights and 400% zoom. No new accessibility blocker was detected in the sampled menu. Narrator was stopped; zoom restored to 100%, dark theme restored and DevTools/emulation closed. No live external demo opened, contact submitted or checklist lead created. Brave was minimized and its fresh retest could not be completed in this session; prior Brave results are not new-candidate evidence.

### Release gate update

**Navigation regression QA: pass on sampled staging routes and tested configurations.** The three Lighthouse runs and manual keyboard/actual Narrator checks are complete. Existing release limitations still apply: no physical iOS/Android devices, no Gecko or WebKit verification, no fresh Brave validation, no manual no-JS retest, and no public SEO checks. Production-specific migration, backup/restore and smoke gates need separate authorization; no production access/change or release occurred. The QA conclusion remains conditional, not universal accessibility/compatibility certification.
