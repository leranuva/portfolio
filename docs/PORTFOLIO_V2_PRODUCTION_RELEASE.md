# Portfolio 2.0 — Production release QA

**Date:** 2026-12-30  
**Application revision:** [d949494](https://github.com/leranuva/portfolio/commit/d94949490e088b42028aecbc074a070f5e97e2d2)  
**Public site:** [ramironuva.com](https://ramironuva.com/)

## Release validation

- The deployed application revision matches the approved release candidate. Main and feature/portfolio-v2 were identical at the time of release verification.
- [Main CI](https://github.com/leranuva/portfolio/actions/runs/52679201839): PHP 8.3, PHP 8.4 and dependency audit successful; MySQL job skipped by workflow design.
- [Feature CI](https://github.com/leranuva/portfolio/actions/runs/52678666775): four successful jobs, including MySQL.
- Verified public navigation, four project cards, two live projects (BlueDraft and Flat Rate Imports), two demos and two editorial articles. Public demo links, images and canonical HTTPS URLs were checked on the audited pages.
- Corrected an HTTP error for the public favicon; verified the favicon and compiled public assets against the release. No application source changes were required.

## Production Lighthouse baseline

PageSpeed Insights / Lighthouse 13.9.0, 2026-12-30; one completed laboratory measurement per page/profile after the favicon correction. Scores are out of 100.

| Page | Profile | Performance | Accessibility | Best practices | SEO | LCP | CLS | TBT |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Home | Mobile | 100 | 100 | 100 | 100 | 927 ms | 0 | 0 ms |
| Home | Desktop | 100 | 100 | 100 | 100 | 260 ms | 0 | 0 ms |
| Demo gallery | Mobile | 100 | 100 | 100 | 100 | 1058 ms | 0 | 0 ms |
| Demo gallery | Desktop | 100 | 100 | 100 | 100 | 287 ms | 0 | 0 ms |
| Demo detail | Mobile | 100 | 100 | 100 | 100 | 1135 ms | 0 | 11 ms |
| Demo detail | Desktop | 100 | 100 | 100 | 100 | 364 ms | 0 | 0 ms |

Public reports: [Home](https://pagespeed.web.dev/analysis/https-ramironuva-com/jjci7mfk7qe6qj1wnkj9sj?form_factor=desktop), [Demo gallery](https://pagespeed.web.dev/analysis/https-ramironuva-com-demos/kx9us2wgmubk91mjr20wvv?form_factor=desktop), [Demo detail](https://pagespeed.web.dev/analysis/https-ramironuva-com-demos-2/4446h2x3m1v5kv1yugjtr3?form_factor=desktop). Select mobile or desktop within each report.

These are lab results, not real-user field metrics, repeated-run statistics or a WCAG conformance certification. No field data was available.

## Scope and remaining acceptance checks

- Chromium desktop and Lighthouse mobile emulation were exercised. Independent Brave regression, Gecko and WebKit testing, physical iOS/Android testing and supplementary manual accessibility acceptance remain outstanding.
- Operational recovery and notification checks were performed privately. Scheduled execution requires independent runtime confirmation; optional integrations and automated outreach are subject to appropriate configuration, recipient verification and consent. No private operational configuration, logs, personal data or secrets are included in this public record.
- Production is released, with the above residual verification items tracked rather than represented as passed. Continue monitoring public availability and regression performance.

This document records observed release evidence and limitations; it is documentation only and does not change the deployed application.
