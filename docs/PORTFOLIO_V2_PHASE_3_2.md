# Portfolio V2 — Phase 3.2

Scope: feature/portfolio-v2 and staging only. No production promotion.

- Remove unverified outcome claims from case-study text; retain documented capabilities.
- Add a real BlueDraft public application entry, not an isolated interactive demo. No fabricated media; explicitly warn against submitting test requests to a live website.
- Publish an original second technical article on reliable quotation workflows using illustrative, not client-specific, examples. Content is administered in staging, not seeded automatically.
- Contextual inquiry CTAs for service offers, projects, demos and articles. Offer selection prepopulates an editable project type; attribution is an allowlisted hint in the existing lead event metadata, independent of UTM and deduplication. No tracking script or new data table.
- Add checklist discovery from articles and a project link from demos. Retain existing anchors, route paths and access controls.

Release gates: CI, staging backup, public demo/filter/detail, article navigation, form prefill and validation, responsive visual checks and repeat Lighthouse. Do not submit real customer forms or enable integrations. A conversion uplift cannot be inferred from an implementation or synthetic tests. Remaining media must be real and owner-authorized.

## Verification — 2026-12-29 (America/New_York)

- Application implementation: `fc3a2ea8663f310514e7445620a18d25d99fd205`; test isolation correction: `cce8fe3b2e5168d554cad611cbfa0f222c791d2c`.
- [CI run 52667813790](https://github.com/leranuva/portfolio/actions/runs/52667813790): PHP 8.3 and 8.4 each 57 passing tests / 414 assertions; Node 1 passing test; Pint 49 files; Composer audit zero advisories; npm audit zero vulnerabilities; production asset build successful.
- Backup and archive integrity verified before deployment in the isolated environment. Full restore rehearsal not performed. Application revision deployed successfully without changing production.
- Published and verified the BlueDraft public application entry (`/demos/2`), existing Flat Rate Imports entry (`/demos/1`), external demo filter, related project navigation and public-site warning. The external destination was checked as a link; no requests were submitted to either external application.
- Published and reviewed the second technical article (`/blog/reliable-quotation-workflow`), related content and checklist/contact links; source in `docs/editorial/reliable-quotation-workflow.md`.
- Verified home content, offer CTA and editable contact prefill. One authorized synthetic contact submission succeeded; persisted contact, lead and attribution event were verified and subsequently removed. No real email or booking.
- No new dependency, migration, tracking script or production promotion.

### Lighthouse

Edge DevTools Lighthouse 13.6.0, authenticated staging, navigation mode; one laboratory run per row. LCP and TBT in milliseconds.

| Route | Profile | Performance | Accessibility | Best practices | SEO | LCP | TBT | CLS |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| / | Desktop | 100 | 100 | 100 | 69 | 240 | 0 | 0 |
| / | Mobile | 100 | 100 | 100 | 69 | 841 | 58 | 0 |
| /demos | Mobile | 99 | 100 | 100 | 69 | 1823 | 0 | 0 |
| /demos/2 | Desktop | 100 | 100 | 100 | 66 | 495 | 0 | 0 |
| /demos/2 | Mobile | 100 | 100 | 100 | 66 | 1413 | 0 | 0 |
| /blog/reliable-quotation-workflow | Mobile | 100 | 100 | 100 | 66 | 798 | 50 | 0 |

Visual inspection included desktop, tablet (768 px) and mobile emulation (412 px) of affected pages. Staging intentionally remains protected and non-indexable; SEO scores are not a public-release certification. These single-run laboratory results are neither field Core Web Vitals nor proof of WCAG conformance.

### Remaining release gates

- Obtain genuine authorized BlueDraft media; its current text-only card is visually less balanced than the existing illustrated demo.
- Confirm editorial publication timezone (UTC display can differ from the intended local date).
- Cross-browser and physical-device testing, manual assistive-technology testing, and a restore rehearsal.
- Test indexability, canonical URLs and public SEO in an explicitly authorized release workflow. Do not relax staging restrictions.
- Attribution is a client-controlled allowlisted hint, not proof of visitor origin. There is no CTA impression/click denominator and no measured conversion uplift; gather appropriate privacy-preserving evidence before making any claim.
- Any production content migration or release requires separate authorization.
