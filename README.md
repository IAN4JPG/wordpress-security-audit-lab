# WordPress Security Audit Lab

Public portfolio project by Iman Maulana, independent application security researcher based in Purwokerto, Indonesia.

This repository demonstrates how I audit WordPress and WooCommerce code in an isolated lab. It contains a synthetic vulnerable plugin written only for this lab, a fixed version, an audit checklist, a redacted sample report, and the submission gate I use before reporting a finding to any program.

## Honest scope

- Two years of independent security research experience.
- No employer, certification, CVE, client, or testimonial is claimed here.
- The vulnerable code is synthetic and must never be installed on a production site.
- Real findings are disclosed privately first. Exploit details for unpatched real products are not published here.
- Testing is done only with written permission, a defined scope, test accounts, and a negative control.

## Contents

- `lab/synthetic-vulnerable-plugin/` intentionally unsafe training code, local lab only.
- `lab/fixed-plugin/` the same feature with capability, nonce, type, and output controls.
- `checklists/wordpress-audit-checklist.md` practical audit checklist.
- `reports/redacted-sample-report.md` sample report format with synthetic data.
- `docs/methodology-and-gate.md` how a lead becomes, or does not become, a report.
- `portfolio/index.html` one page portfolio draft.

## Lab safety

Use a disposable local WordPress instance with no real users, no real orders, and no production data. Do not expose the synthetic plugin to the internet.
