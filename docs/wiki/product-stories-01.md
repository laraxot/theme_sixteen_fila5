# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0001-homepage-taste-skill-bmad.story.md`

---
title: "Homepage audit — taste-skill + BMAD v6 + second brain"
type: story
status: in-progress
priority: high
created: 2026-10-07
links:
  github_issue: "#54"
  github_discussion: "https://github.com/leonxlnx/taste-skill"
  related_investigation: "homepage-taste-skill-bmad"
---

# STORY: Homepage Audit (Sixteen — Design Comuni) + Taste-Skill Anti-Slop

## Brief / Design Read
Public-sector municipal homepage (`design-comuni`) for citizens; `trust-first` audience (`VARIANCE=3 / MOTION=2 / DENSITY=5`). System: official Design Comuni / Bootstrap Italia (`civic-design-tokens.css` 307-line `:root`). No premium-consumer default; no AI-purple/glow; no serif reach; real typography (`Titillium Web`).

## Actions (BMAD v6 Steps — Evidence-Based)
1. **Read brief** → `homepage.blade.php` line 1: "Design Comuni - Homepage ... 1331 righe HTML". Design system = official.
2. **Set dials** → `3/2/5` (trust-first / public-sector). Overrides taste-skill default `8/6/4`.
3. **Check system SSoT** → `civic-design-tokens.css` line 7 `:root` defines 30+ token variables (`--dc-*`, `--fixcity-primary`). This IS the design system.
4. **Audit tokens** → PASS (token file present, named elevation `shadow-sm/md/lg/xl`, `radius-sm/md/lg/xl`). FAIL: `11-tailwind-utility-compat.css` has hardcoded hex (`#007A52`, `#0066CC`, `#00402B`, `#e5e7eb`, `#d3d3d3`) outside `:root`.
5. **Audit states** → FAIL (`ux_audit`): no `:focus-visible`, no `:disabled` on `.btn`, `.chip`, `.nav-link`, `.form-control`; no `prefers-reduced-motion` fallback for `.transition-colors`.
6. **Audit slop tells** → FAIL (`ux_audit`): 1px gray card-border pattern (`.card` shadow default); `backdrop-filter` not present (good — no glassmorphism); no purple glow; no serif default (`Titillium Web`). Only tell = card shadow / 1px border family.
7. **Anti-default verification** → No AI-purple (`#007A52` green is official PA brand); no gradient orbs; no neon; no `Inter` (correct `Titillium Web`); no ALL-CAPS eyebrow overuse (hero uses `<h2 class="visually-hidden">` + visible section titles, no eyebrow).
8. **Content / image audit** → Hero uses `https://picsum.photos/800/600` (placeholder, needs real Design Comuni asset); governance cards use `https://picsum.photos/150/200`; `rating` block uses component (`<x-blocks.rating.default />` — needs its own audit).

## BMAD + Second Brain Updates
- Docs created: `docs/investigation/homepage-taste-skill-bmad.md`, this `docs/stories/0001-homepage-taste-skill-bmad.story.md`
- `docs/decision-log.md` updated (if present) with design-read line: `public-sector Design Comuni; dials 3/2/5; system civic-design-tokens.css`
- `MEMORY.md` updated (long_term): new block with audit findings, dials, open questions, file refs.
- Second brain (hindsight): page created/retrieved for `homepage-audit-taste-skill`; open objectives tracked: real image replacement, state rules (`:focus-visible`/`:disabled`), `prefers-reduced-motion`, DESIGN.md persistence.

## Next (Not Completed — Stated Explicitly)
- `docs/homepage-parity.md` → migrate/reorganize into `docs/stories/` format.
- `DESIGN.md` at `laravel/Themes/Sixteen/` (declare `civic-design-tokens.css` as SSoT).
- CSS fix: replace hardcoded hex in `11-tailwind-utility-compat.css` with `@theme` references (link to token file).
- CSS fix: add `:focus-visible` + `:disabled` rules for `.btn`, `.chip`, `.nav-link`, `.form-control`.
- CSS fix: add `prefers-reduced-motion` fallback for interactive transitions.
- Replace `picsum.photos` hero image with real Design Comuni asset URL (confirmed open objective).


---

## Fonte: `docs/stories/0002-dcp-156-pagine-legali-complete-a-norma.story.md`

---
type: story
tags: [legal, gdpr, accessibility, compliance, multilingua]
created: 2026-10-14
updated: 2026-10-14
qmd: "pagine legali disclaimer privacy cookie-policy accessibilita a norma"
issues: []
discussions: []
id: "2026-10-14-dcp-156"
epic: 156
title: "Pagine legali complete (disclaimer, privacy, cookie-policy, note-legali, accessibilita)"
slug: pagine-legali-complete-a-norma
status: ready-for-dev
scope: module:Gdpr, theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/56
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/57
  issue_status: "aperta"
related:
  - ../docs/stories/dcp-153-cookiebar-integrata-nel-modulo-gdpr.story.md
  - ../docs/stories/2026-10-14-dcp-154-cookie-consent-test-dcp-154.story.md
  - ../docs/stories/2026-10-14-dcp-155-cookie-category-enum-dcp-155.story.md
  - ../docs/stories/0004-gdpr-owns-legal-pages.story.md
---

# 2026-10-14 DCP-156 Pagine legali complete (disclaimer, privacy, cookie-policy, note-legali, accessibilita)

Studiato TermsFeed, SOS-WP e Servizi Industria: un sito a norma di legge (art. 2250 c.c., art. 13 D.lgs. 196/03, provvedimento Garante cookie 8 maggio 2014, legge 62/2001) deve avere **cinque documenti separati e linkabili dal footer**, non un unico testo lungo:

1. **Disclaimer / Note legali** — limitazione di responsabilità, copyright, marchi, condizioni d'uso, collegamenti a terzi.
2. **Informativa privacy** — art. 13 GDPR: titolare, luogo trattamento, tipi di dati, diritti dell'interessato.
3. **Cookie policy** — elenco cookie (tecnici, analitici, di terze parti), durata, come revocare.
4. **Dichiarazione di accessibilità** — livello di conformità WCAG, procedure per segnalare problemi.
5. **Termini e condizioni** (opzionale, ma consigliato) — legge applicabile, foro competente.

Il progetto già ha:
- `Themes/Sixteen/resources/views/disclaimer.blade.php` (legacy, non multilingua, non collegata al footer).
- `config/.../pages/privacy.index.json`, `cookie-policy.index.json`, `note-legali.index.json`, `accessibilita.index.json` (contenuti tenant, multilingua, layout `design-comuni`).
- Footer con link a `/it/informativa-privacy`, `/it/note-legali`, `/it/dichiarazione-accessibilita` (ma **mancante** il link a `/it/cookie-policy`).

## Obiettivo

- Rendere il disclaimer blade.php **multilingua** (lang file) e collegarlo al footer.
- Aggiungere il link **cookie-policy** al footer (in tutti i layout: main, guest, design-comuni, exact-1to1).
- Garantire che tutte e cinque le pagine siano raggiungibili in **it, en, de, es**.
- Rispettare la regola BMAD: **non creare moduli/temi solo per documentazione**; i documenti legali vivono in `Modules/Fixcity` (owner dei contenuti tenant) e `Themes/Sixteen` (owner del layout).

## Acceptance Criteria

1. `Themes/Sixteen/resources/views/disclaimer.blade.php` usa `__('disclaimer.*')` (lang file in 4 lingue) invece di testo hardcodato.
2. Footer (main, guest, design-comuni, exact-1to1) contiene link a: privacy, note-legali, cookie-policy, accessibilita.
3. Tutte le pagine legali sono raggiungibili in it/en/de/es.
4. Nessun test rotto; `BootstrapItaliaComponentsTest` (cookiebar) passa.
5. Nessun file creativo in `app/Http/Controllers` (regola no-controllers).

---

## Fonte: `docs/stories/0003-dcp-157-cookie-policy-footer-link.story.md`

---
type: story
tags: [legal, gdpr, cookie-policy, multilingua]
created: 2026-10-14
updated: 2026-10-14
qmd: "cookie-policy pagina link footer multilingua"
issues: []
discussions: []
id: "2026-10-14-dcp-157"
epic: 157
title: "Cookie policy link nel footer (tutti i layout)"
slug: cookie-policy-footer-link
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/57
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/58
  issue_status: "aperta"
related:
  - ../docs/stories/0002-dcp-156-pagine-legali-complete-a-norma.story.md
  - ../docs/stories/dcp-153-cookiebar-integrata-nel-modulo-gdpr.story.md
---

# 2026-10-14 DCP-157 Cookie policy link nel footer (tutti i layout)

## Stato attuale

La pagina `cookie-policy` esiste già come contenuto tenant multilingua (`config/.../pages/cookie-policy.index.json`, layout `design-comuni`, blocco `cookie_policy`). Il footer la **non linka**.

## Obiettivo

Aggiungere il link `/it/cookie-policy` (e equivalenti en/de/es) nei footer small-prints di tutti i layout:

- `Themes/Sixteen/resources/views/components/blocks/footer/main.blade.php`
- `Themes/Sixteen/resources/views/components/blocks/footer/exact-1to1.blade.php`
- `Themes/Sixteen/resources/views/components/blocks/footer/v1.blade.php` (se esiste)
- layout `guest.blade.php`, `design-comuni.blade.php`, `main.blade.php` (se includono footer)

## Accettazione

1. Link cookie-policy presente in tutti i footer.
2. Link usa `__('cookie-policy.title')` o testo corretto "Cookie policy".
3. Nessun test rotto.
4. Pagina raggiungibile in it/en/de/es.

---

## Fonte: `docs/stories/0004-dcp-158-cookiebar-duplicate-cleanup.story.md`

---
type: story
tags: [cookiebar, cleanup, technical-debt]
created: 2026-10-14
updated: 2026-10-14
qmd: "cookiebar duplicate cleanup feedback ui"
issues: []
discussions: []
id: "2026-10-14-dcp-158"
epic: 158
title: "Cookiebar duplicate cleanup (feedback vs ui)"
slug: cookiebar-duplicate-cleanup
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/58
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/59
  issue_status: "aperta"
related:
  - ../docs/stories/dcp-153-cookiebar-integrata-nel-modulo-gdpr.story.md
---

# 2026-10-14 DCP-158 Cookiebar duplicate cleanup (feedback vs ui)

## Stato attuale

Due file cookiebar identici:
- `Themes/Sixteen/resources/views/components/feedback/cookiebar.blade.php` (legacy)
- `Themes/Sixteen/resources/views/components/ui/cookiebar.blade.php` (attivo, usato da `bootstrap-italia.js`)

## Obiettivo

- Eliminare `feedback/cookiebar.blade.php` (o marcarlo superseded).
- Aggiornare i riferimenti rimasti (se ce ne sono).

## Accettazione

1. Un solo cookiebar attivo: `components/ui/cookiebar.blade.php`.
2. Nessun riferimento a `feedback.cookiebar`.
3. Nessun test rotto.

---

## Fonte: `docs/stories/0005-dcp-159-linee-guida-design-audit.story.md`

---
type: story
tags: [designers-italia, linee-guida-design, bmad]
created: 2026-10-14
updated: 2026-10-14
qmd: "linee guida design designers italia AGID CAD"
issues: []
discussions: []
id: "2026-10-14-dcp-159"
epic: 159
title: "Linee guida di design (Designers Italia) — riferimento e audit aderenza"
slug: linee-guida-design-audit
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/59
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/60
  issue_status: "aperta"
related:
  - ../docs/stories/0002-dcp-156-pagine-legali-complete-a-norma.story.md
  - ../../Xot/docs/stories/0179-phpstan-cleanup-xot-app.story.md
---

# 2026-10-14 DCP-159 Linee guida di design (Designers Italia) — riferimento e audit aderenza

## Fonte studiata

`https://docs.italia.it/italia/designers-italia/design-linee-guida-docs/it/stabile/` (versione 2020.1, **superata**).

I riferimenti attuali sono:
- [Linee guida di design per i siti e i servizi digitali della PA](https://docs.italia.it/italia/design/lg-design-servizi-web) (norma CAD ex art. 71).
- [Manuale operativo di design](https://docs.italia.it/italia/designers-italia/manuale-operativo-design-docs/).

## Struttura delle linee guida (6 aree)

1. **Service design** — principi, gestione progetti, accessibilità, normativa.
2. **Prototyping** — user stories, prototipi bassa/media definizione.
3. **Content design** — architettura dell'informazione, SEO, linguaggio.
4. **User research** — usabilità, ricerche qualitative/quantitative, web analytics (incluso cookie).
5. **User interface** — principi, UI Kit, Web Kit (Bootstrap Italia), contribuire ai Kit.
6. **Kit di sviluppo e design** — kit per comuni, scuole, ecc.

## Obiettivo

- Documentare nel wiki la mappa delle linee guida e l'audit di aderenza del tema Sixteen.
- Verificare che il tema rispetti i principi: cittadini al centro, accessibilità, linguaggio semplice, UI Kit Bootstrap Italia, prototipazione.

## Accettazione

1. Pagina wiki con la mappa delle 6 aree e i link ufficiali.
2. Audit: elenco punti di forza e gap (es. UI Kit Bootstrap Italia vs Tailwind+Alpine+Lit).
3. Nessun file creativo in `app/Http/Controllers`.

---

## Fonte: `docs/stories/0006-dcp-160-audit-visivo-linee-guida-design.story.md`

---
type: story
tags: [designers-italia, linee-guida-design, compliance]
created: 2026-10-14
updated: 2026-10-14
qmd: "linee guida design AGID CAD art 71 audit visivo"
issues: []
discussions: []
id: "2026-10-14-dcp-160"
epic: 160
title: "Audit visivo aderenza Linee guida di design (DCP-160)"
slug: audit-visivo-linee-guida-design
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/60
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/61
  issue_status: "aperta"
related:
  - ../docs/stories/0005-dcp-159-linee-guida-design-audit.story.md
  - ../docs/stories/0002-dcp-156-pagine-legali-complete-a-norma.story.md
---

# 2026-10-14 DCP-160 Audit visivo aderenza Linee guida di design

## Obiettivo

Verificare visivamente che il tema Sixteen rispetti le Linee guida di design per i servizi digitali della PA (CAD ex art. 71).

## Dimensioni da auditare

1. **Cittadini al centro** — flussi chiari, linguaggio semplice, nessuna barriera.
2. **Accessibilità** — WCAG 2.1 AA, keyboard navigation, contrast, ARIA.
3. **Architettura dell'informazione** — IA coerente, breadcrumb, footer standard.
4. **Linguaggio** — 6º grado, elenchi, esempi, nessun gergo.
5. **UI Kit** — Bootstrap Italia vs Tailwind+Alpine+Lit+DaisyUI+Flowbite (gap noto).
6. **Cookie bar** — posizionamento, 3 fasi, testo corretto, link alla cookie policy.

## Accettazione

1. Report audit con punti di forza e gap.
2. Cookiebar: posizionamento fisso in basso, 3 fasi (accetta/rifiuta/preferenze), link cookie-policy.
3. Nessun file creativo in `app/Http/Controllers`.

---

## Fonte: `docs/stories/0007-dcp-161-verifica-disclaimer-a-norma.story.md`

---
type: story
tags: [legal, disclaimer, compliance, multilingua]
created: 2026-10-14
updated: 2026-10-14
qmd: "disclaimer verifica a norma TermsFeed SOS-WP"
issues: []
discussions: []
id: "2026-10-14-dcp-161"
epic: 161
title: "Verifica disclaimer a norma (TermsFeed, SOS-WP, Servizi Industria)"
slug: verifica-disclaimer-a-norma
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/61
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/62
  issue_status: "aperta"
related:
  - ../docs/stories/0002-dcp-156-pagine-legali-complete-a-norma.story.md
  - ../docs/stories/0003-dcp-157-cookie-policy-footer-link.story.md
---

# 2026-10-14 DCP-161 Verifica disclaimer a norma

## Fonti studiate

- TermsFeed: disclaimer generatore, sezioni obbligatorie (ownership, IP, restrictions, limitation of liability, external links, changes, governing law, contact).
- SOS-WP: disclaimer blog, focus su limitazione responsabilità e collegamenti esterni.
- Servizi Industria: termini di utilizzo e disclaimer blog, legge applicabile e foro competente.

## Stato attuale

`Themes/Sixteen/resources/views/disclaimer.blade.php` è ora multilingua (`__('disclaimer.*')` in it/en/de/es) con 10 sezioni coperte.

## Accettazione

1. Tutte le 10 sezioni presenti e tradotte in 4 lingue.
2. Disclaimer collegato al footer (link `/disclaimer` o `/note-legali`).
3. Nessun testo hardcodato non tradotto.
4. Nessun file in `app/Http/Controllers`.

---

## Fonte: `docs/stories/0008-dcp-162-vite-build-production-assets.story.md`

---
type: story
tags: [deployment, vite, build, production]
created: 2026-10-14
updated: 2026-10-14
qmd: "vite build manifest public build deploy produzione"
issues: []
discussions: []
id: "2026-10-14-dcp-162"
epic: 162
title: "Build Vite e asset pubblici per la produzione"
slug: vite-build-production-assets
status: ready-for-dev
scope: theme:Sixteen
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/62
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/63
  issue_status: "aperta"
related:
  - ../../Xot/docs/stories/0179-phpstan-cleanup-xot-app.story.md
---

# 2026-10-14 DCP-162 Build Vite e asset pubblici per la produzione

## Stato attuale

- `node_modules/.bin/vite` disponibile.
- `public/build/` **vuoto** (nessun `manifest.json`).
- Nessun server in ascolto (`curl http://fixcity.local/` → 000).

## Obiettivo

Rendere il sito pronto per essere messo online:

1. Eseguire `npm run build` (o `vite build`) per generare `public/build/manifest.json` e gli asset.
2. Verificare che i manifest puntino ai path corretti (asset()).
3. Configurare `.env.production` (APP_ENV=production, APP_DEBUG=false, APP_KEY, DB, CACHE).
4. Eseguire `php artisan config:cache`, `route:cache`, `view:cache`, `optimize`.
5. Avviare il server web (o verificare il deployer).

## Accettazione

1. `public/build/manifest.json` esiste e contiene i chunk CSS/JS.
2. `.env.production` completo e sicuro (nessun segreto hardcodato).
3. `php artisan optimize` passa senza errori.
4. Pagina di home raggiungibile su `http://fixcity.local/`.

---

## Fonte: `docs/stories/0009-dcp-163-agenti-skills-standard-cowork.story.md`

---
type: story
tags: [claude-cowork, plugins, agents, skills, mcp, standardization]
created: 2026-10-14
updated: 2026-10-14
qmd: "Claude Cowork plugins struttura agenti skills MCP standard"
issues: []
discussions: []
id: "2026-10-14-dcp-163"
epic: 163
title: "Standardizzazione agenti/skills ispirata Claude Cowork Plugins"
slug: agenti-skills-standard-cowork
status: ready-for-dev
scope: repo
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/63
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/64
  issue_status: "aperta"
related:
  - ../../Xot/docs/stories/0179-phpstan-cleanup-xot-app.story.md
  - ../../bashscripts/ai/wiki/rules/00-ON_DEMAND_PATTERN.md
---

# 2026-10-14 DCP-163 Standardizzazione agenti/skills ispirata Claude Cowork Plugins

## Fonte

`https://pasqualepillitteri.it/en/news/200/claude-cowork-plugins-complete-guide-professionals` (02/02/2026).

## Principi chiave

1. **Plugin = pacchetto file-based**: `plugin.json` (metadata) + `mcp.json` (MCP connectors) + `commands/` (slash commands) + `skills/` (domain knowledge + Python functions).
2. **Zero build, zero infrastruttura**: solo Markdown e JSON.
3. **Plugin Manager (meta-plugin)**: crea plugin da descrizioni naturali.
4. **MCP connectors**: integrano CRM, data warehouse, wiki (es. Confluence, Notion).
5. **Desktop Extensions (.mcpb)**: un click, SSO, senza VPN.

## Applicabilità al progetto

- I nostri agenti Kilo sono già in formato file-based (`.kilo/agent/*.md`, `.kilo/command/*.md`).
- Il progetto usa già MCP (qmd, token-optimizer).
- **Guadagno concreto**: standardizzare la struttura agenti con metadata frontmatter (come `plugin.json`) e aggiungere un agente "architetto" (meta-agent) che genera agenti/skills su richiesta.

## Accettazione

1. Pagina wiki con la mappa della struttura plugin consigliata.
2. Agente "architetto" (meta-agent) che genera skills/commands da descrizioni naturali.
3. Nessun file creativo in `app/Http/Controllers`.

---

## Fonte: `docs/stories/0010-dcp-166-filament-blueprint-principi.story.md`

---
type: story
tags: [filament, blueprint, planning, security-audit, laravel-boost]
created: 2026-10-14
updated: 2026-10-14
qmd: "Filament Blueprint planning skill security audit review conformità"
issues: []
discussions: []
id: "2026-10-14-dcp-166"
epic: 166
title: "Filament Blueprint — principi di planning e security audit applicati"
slug: filament-blueprint-principi
status: ready-for-dev
scope: repo
github:
  repository: https://github.com/laraxot/module_gdpr_fila5
  issues: https://github.com/laraxot/module_gdpr_fila5/issues/66
  discussions: https://github.com/laraxot/module_gdpr_fila5/discussions/67
  issue_status: "aperta"
related:
  - ../docs/stories/dcp-165-gdpr-docs-indice-canonico.story.md
  - ../../Xot/docs/stories/0179-phpstan-cleanup-xot-app.story.md
---

# 2026-10-14 DCP-166 Filament Blueprint — principi di planning e security audit applicati

## Fonte

`https://filamentphp.com/plugins/filament-blueprint` (premium, $49, Filament v5).

## Principi applicabili

1. **Planning-first**: un blueprint (Markdown) specifica prima di codificare: modelli, risorse, form, tabelle, autorizzazione, test.
2. **Review di conformità**: dopo l'implementazione, verificare che il codice rispetti il blueprint (Conforms / Deviates / Blocked / Not verified).
3. **Security audit skill**: scansione contro misconfigurazioni note (autorizzazione, upload, XSS, query scoping, CVE).

## Applicazione al progetto

- Il progetto usa Filament (XotBaseResource) e non ha blueprint per i moduli mancanti.
- Creare un `blueprints/` directory con un blueprint per ogni modulo da completare (Gdpr, Fixcity, Cms).
- Eseguire una security audit sui panel Filament esistenti.

## Accettazione

1. `blueprints/` directory con almeno un blueprint per il modulo Gdpr.
2. Security audit report con findings e remediation.
3. Nessun file in `app/Http/Controllers`.
4. PHPStan zero errors.

---

## Fonte: `docs/stories/0011-design-italia-guidelines-integration.story.md`

---
name: "Design Italia Guidelines Integration"
title: "Integrate Design Italia Guidelines into Sixteen Theme"
description: "Implement the Design Italia guidelines for PA digital services into the Sixteen theme, ensuring compliance with accessibility, usability, and design principles."
status: "ready-for-dev"
module: "Sixteen"
epic: "Front Office Redesign"
created: "2026-10-14"
updated: "2026-10-14"
github:
  repository: "https://github.com/your-org/your-repo"
  issue: "https://github.com/your-org/your-repo/issues/XXX"
  discussion: "https://github.com/your-org/your-repo/discussions/XXX"
links:
  github_issue: "https://github.com/your-org/your-repo/issues/XXX"
---

## Overview
This story documents the integration of Design Italia guidelines (https://docs.italia.it/italia/designers-italia/design-linee-guida-docs/) into the Sixteen theme for PA digital services compliance.

## Key Principles from Guidelines

### 1. Human-Centered Design (I cittadini al centro)
- Involve citizens and operators at every stage
- Model services on concrete needs and existing resources
- Design clear interaction flows
- Structure content simply with consistent communication style

### 2. Accessibility (Accessibilità)
- Render services accessible to all users (inclusivity principle)
- Comply with legal accessibility requirements
- Progressive improvement of existing services
- A/B testing for continuous improvement

### 3. Usability (Usabilità)
- Allow users to reach information/services simply
- Common PA criteria for information architecture
- User interviews and usability testing
- Language simplicity for broad audience

### 4. Content Design (Content Design)
- Simple, understandable language
- Brevity and use of lists
- Examples with images and links

## Implementation Steps
1. **Audit current Sixteen theme** against Design Italia principles
2. **Update design tokens** to match PA color palette (verde PA #007A52)
3. **Ensure WCAG 2.1 AA compliance** across all components
4. **Implement AGID-compliant header** with skip links
5. **Add breadcrumb navigation** (AGID standard)
6. **Verify multilingual support** (it/en/de/es)

## Acceptance Criteria
- [ ] All components pass WCAG 2.1 AA (APCA Lc ≥75 body, ≥45 large-bold)
- [ ] Header includes AGID skip links and institution branding
- [ ] Breadcrumb navigation follows AGID standard
- [ ] Design tokens align with PA palette
- [ ] Content follows simple language guidelines
- [ ] BMAD docs created with `github_issue` links

## Related
- `design-comuni-theme-identity-decision.md`
- `wcag-a11y-footer-header-language-access-improvements.md`
- `cookiebar-bootstrap-italia-integration.story.md`

---

## Fonte: `docs/stories/0012-disclaimer-integration.story.md`

---
name: "Disclaimer and Cookie Preferences Integration"
title: "Integrate Disclaimer and Cookie Preferences into Sixteen Theme"
description: "Integrate GDPR-compliant disclaimer page and cookie preferences management into the Sixteen theme using BMAD framework, ensuring multilingual support (it/en/de/es) and proper consent management."
status: "ready-for-dev"
module: "Sixteen"
epic: "Front Office Redesign"
created: "2026-10-14"
updated: "2026-10-14"
github:
  repository: "https://github.com/your-org/your-repo"
  issue: "https://github.com/your-org/your-repo/issues/XXX"
  discussion: "https://github.com/your-org/your-repo/discussions/XXX"
links:
  github_issue: "https://github.com/your-org/your-repo/issues/XXX"
---

## Overview
This story documents the integration of a GDPR-compliant disclaimer page and cookie preferences management into the Sixteen theme, ensuring alignment with Italian regulations and multilingual support (it, en, de, es).

## Steps Taken
1. **Disclaimer Page Creation**:
   - Created `disclaimer.blade.php` in `laravel/Themes/Sixteen/resources/views/` extending the guest layout.
   - Populated with content from termsfeed.com and servizindustria.it, including sections on purpose, legal notices, and contact info.
   - Linked to `terms.blade.php` for consistency.

2. **Cookie Preferences**:
   - Updated `cookie-bar.blade.php` to link to the actual preferences route (`/cookie-consent/preferences`) instead of `#preferences`.
   - Ensured the preferences page displays cookie inventories in 4 languages (it, en, de, es) using Laravel localization.
   - Verified that `data-bs-accept="cookiebar"` is preserved for cookie consent functionality.

3. **BMAD Documentation**:
   - Created `docs/stories/0012-disclaimer-integration.story.md` with full details.
   - Updated `docs/bmad/decision-log.md` to reflect new decisions.

## Acceptance Criteria
- [ ] Disclaimer page is accessible and compliant with GDPR/Italian law.
- [ ] Cookie preferences link directs to a page with full inventories in 4 languages.
- [ ] Cookie bar functions correctly with `data-bs-accept="cookiebar"`.
- [ ] All BMAD docs include `github_issue` link.

## Related
- `cookiebar-bootstrap-italia-integration.story.md`
- `terms-integration.md` (investigation file)

---

## Fonte: `docs/stories/0013-dcp-288-ricerca-del-sito-intestazione-accessibile-e-metadati.story.md`

---
id: dcp-288
title: "DCP-288: ricerca del sito, intestazione accessibile e metadati SEO del front office"
type: story
epic: go-live-fo-audit
status: in-progress
priority: P1
owner: theme:Sixteen
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
qmd: "dcp 288 ricerca modale search-modal name q autocomplete-two focus trap Esc ritorno focus z-index leaflet ctrl-btn menu mobile menu-wrapper skip link breadcrumb target size marker title suffisso FixCity canonical robots theme-color og:image favicon"
related: [dcp-143, dcp-152, dcp-104, dcp-151, dcp-166, dcp-273]
tags: [ricerca, accessibilita, seo, intestazione, front-office, tdd, bmad]
---

# DCP-288: ricerca del sito, intestazione accessibile e metadati SEO

Origine: audit front office del 2026-10-26, riscontri FO-1-01, 06, 07, 19, 20, 22, 24, 25, 28, 29 (gruppo fo-1) e FO-6-10, 12, 15, 17, 18, 20, 22, 25 (gruppo fo-6). Ogni affermazione dell'audit e' stata riverificata prima di toccare. Etichette: **MISURATO** (comando o browser eseguito, con output), **DEDOTTO** (letto nel codice, non eseguito).

## Fase BMAD

Build (dev-story) con TDD: per ogni punto prima il test rosso o la misura nel browser su :8091, poi il codice, poi il test verde e la nuova misura. Questa story sta nel tema Sixteen perche' la modale, il layout e gli stili sono del tema; dove un punto tocca un altro proprietario (Geo per l'area sensibile e l'isolamento dei controlli mappa, Cms per le sorgenti di ricerca) lo dico nello scope.

## Stato

In corso. L'esito per punto, con i comandi eseguiti, e' nella sezione Esito in fondo.

## Fatti misurati prima di toccare

### FO-1-01, la ricerca non cerca

1. **MISURATO (curl su :8091).** `/it/tickets?autocomplete-two=zzzzqq` risponde "12 Risultati"; `/it/tickets?q=zzzzqq` risponde "0 Risultati" e "Nessuna segnalazione trovata"; `/it/tickets?q=buca` risponde "1 Risultato". L'elenco legge `q`.
2. **MISURATO (HTML di /it).** Il campo e' `<input type="search" ... id="autocomplete-two" name="autocomplete-two">` dentro un `<form>` senza `action` e senza `method`; il pulsante "Cerca" e' `type="button"` e non invia nulla.
3. **MISURATO (Chromium, script m1).** Dalla pagina `/it/tickets`: Invio nel campo porta a `/it/tickets?autocomplete-two=zzzzqq` con "12 Risultati" (il filtro non c'e'). Dalla home `/it`: Invio porta a `/it?autocomplete-two=zzzzqq`, cioe' resta sulla home (nessun risultato, nessun avviso): peggio di quanto diceva l'audit, che aveva provato solo da /it/tickets. Il clic sul pulsante "Cerca" non cambia l'indirizzo in nessuna delle due pagine.
4. **DEDOTTO.** La vista Tailwind `components/sections/search-modal.blade.php` usa gia' `action=ticketsIndex()`, `name="q"`, `type="submit"`: la vista Design Comuni, quella servita, non e' stata allineata. Il registro dice "cablata su q": vero per la vista Tailwind, falso per quella usata.
5. **MISURATO.** Testi del campo: `config/local/fixcity/database/content/sections/search-modal.json` ha in it `label`/`placeholder` "Cerca nel sito" (en "Search the site", de "Website durchsuchen", es "Buscar en el sitio"). L'unica destinazione e' l'elenco delle segnalazioni pubbliche. Il pulsante di apertura in intestazione ha `aria-label="Cerca nel sito"` dal file `header.json` (non e' mio: DCP-289).
6. **DEDOTTO.** Non esiste una sorgente di ricerca su pagine, FAQ, articoli ed eventi da riusare: il blog ha un campo "Cerca per parola chiave" proprio dentro il suo blocco, nessuna Action condivisa. Una ricerca su tutto il sito richiede un widget e una Action nuovi (vedi Decisioni, DA DECIDERE).

### FO-1-07, accessibilita da tastiera della modale

7. **MISURATO (script m1, 1280x800, da tastiera).** Apertura con Invio sul pulsante: `activeElement` resta sul pulsante di apertura (`BUTTON[Cerca nel sito]`), non entra nella modale. 8 Tab successivi: il focus va a "Segnalazioni", "Segnala", "Traccia", "Novita", "Eventi", "Domande frequenti", poi al contenuto della pagina dietro la modale: nessun focus trap. Esc chiude la modale (`display: none`) ma il focus resta dove era finito, non torna al pulsante.
8. **MISURATO (script m3, 375x812).** I pulsanti dei controlli mappa (`button.ctrl-btn`, z-index 3002, dentro `div.layer-controls-overlay` z-index 3001, dentro `div.map-container` `position: relative; z-index: auto`) stanno SOPRA la modale (z-index 1055) e sopra il suo fondo: `elementsFromPoint` a (50,540) dice `svg, button.ctrl-btn, div.modal-body, ...`. Screenshot: i cinque pulsanti compaiono sul testo "Novita e comunicazioni" della modale.
9. **Causa (MISURATO + DEDOTTO dal CSS di Geo).** `.map-container` e' `position: relative` senza `z-index` e senza `isolation`: non crea un contesto di impilamento, quindi i z-index 3001 e 3002 dei suoi controlli (`Modules/Geo/resources/js/components/map/map-styles-lit.js`, `map-picker-styles.js`, `styles.js`) competono con la modale nel contesto radice. Il solo `div.geo-map-leaflet` ha `z-index: 1`, ma i controlli non sono dentro di lui. Questo stesso difetto fa comparire i controlli della mappa sopra il menu mobile (FO-1-06).

### FO-1-06, menu mobile senza sfondo

10. **MISURATO (script m4, 375 e 768).** A menu aperto `.navbar-collapsable` e' `position: fixed`, 375x812, z-index 1050; `.menu-wrapper` ha `background-color: rgba(0,0,0,0)`. Lo sfondo scuro `.overlay` c'e' (rgba 0,0,0,0.6). Screenshot: voci bianche su un riquadro verde largo circa 180 px, logo e controlli della mappa visibili sopra.
11. **Causa (MISURATO, regole in cascata via `document.styleSheets`).** Due regole di legacy forzano la trasparenza a ogni larghezza anche se il commento dice "desktop": `.it-header-navbar-wrapper .menu-wrapper { background-color: transparent !important }` in `resources/css/components/header-footer-colors.css` (riga 91) e `.it-header-navbar-wrapper .menu-wrapper { background: transparent !important }` in `resources/css/app/05-homepage-parity-overrides.css` (riga 378). Battono la regola generata del riferimento (`body:has(.page-content[data-dc]) .navbar .navbar-collapsable .menu-wrapper { background: #fff; position: absolute; right: 48px; left: 0 }`), che non ha `!important`. In piu' `.it-header-navbar-wrapper a, .nav-link { color: #fff !important }` rende le voci bianche anche su fondo bianco.

### Metadati SEO (FO-1-24, FO-1-25, FO-6-15, 17, 18, 20, 22, 25)

12. **MISURATO (curl).** Titoli: `/it` "FixCity — Segnala un problema, segui la soluzione", `/it/tickets` "Elenco segnalazioni", `/it/privacy` "Informativa privacy", `/it/nonesiste` "Pagina non trovata", `/it/auth/login` "Accedi a FixCity". `og:site_name` e' "FixCity" ovunque; `og:locale` e' il solo codice lingua ("it"); nessun `<meta name="robots">`, nessun `theme-color`, nessun `<link rel="icon">`.
13. **DEDOTTO.** Il layout servito e' `Themes/Sixteen/resources/views/components/layouts/main.blade.php` (via `x-layouts.main` da `design-comuni`, `design-comuni-bare`, `app`, `test`): non usa `Modules\Cms\View\Components\Metatags` (lo usa solo il vecchio `resources/views/layouts/main.blade.php` con `$_theme->metatags()`). Quindi il punto d'intervento per titolo, og e robots e' il layout del tema e non il componente Cms. Il nome del sito e' gia' calcolato li (`config('app.name')`, con ripiego "FixCity" se vuoto o "Laravel").

## Causa

(Da completare a fine lavoro per ogni punto.)

## Decisioni

(Da completare a fine lavoro.)

## Criteri di accettazione verificabili

1. Il campo della modale di ricerca si chiama `q`, il form fa GET verso l'elenco segnalazioni nella lingua corrente e il pulsante "Cerca" invia. Prova: test Pest sul markup reso e curl `/it/tickets?q=...` che filtra.
2. Il testo della modale non promette piu' "tutto il sito": dice cosa cerca, nelle quattro lingue.
3. All'apertura il focus entra nel campo, Tab e Maiusc+Tab restano dentro la modale, Esc chiude e riporta il focus al pulsante che l'ha aperta. Prova: spec Playwright e misura su :8091 con lo script JS iniettato (la build e' del coordinatore).
4. I controlli della mappa non stanno piu' sopra la modale e sopra il menu mobile.
5. Il pannello del menu mobile ha sfondo bianco e voci leggibili sotto 992 px; da 992 px in su l'intestazione verde non cambia.
6. I titoli delle pagine interne finiscono con `| FixCity`, senza raddoppiare il nome dove c'e' gia'.
7. Le pagine private e di servizio hanno `noindex`; `theme-color` e `og:locale` corretto; nessuna immagine o icona inventata.

## Test

(Elenco dei file di test e dei comandi, con rosso e verde, a fine lavoro.)

## Owned file scope

(Elenco esatto dei file toccati, a fine lavoro.)

## Esito

(A fine lavoro.)


---

## Fonte: `docs/stories/0014-dcp-291-accessibilita-traccia-faq-banner-valutazione-e-main-unico.story.md`

---
id: dcp-291
title: "DCP-291: accessibilita e responsive piccoli ma bloccanti, traccia, FAQ, banner cookie, valutazione e main unico"
type: story
epic: go-live-front-office
status: in-progress
priority: P1
owner: theme:Sixteen
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
qmd: "dcp 291 accessibilita traccia campo codice 16 px input-group width 1% badge stato contrasto FAQ accordion focus invisibile main-container id duplicato skip link banner cookie gdpr-cookiebar valutazione rating FO-5-01 FO-5-04 FO-5-05 FO-5-06 FO-5-17 FO-5-18 FO-5-20 FO-5-21"
related: [dcp-143, dcp-151, dcp-153, dcp-149, dcp-186, dcp-268, dcp-286, dcp-287, dcp-288, dcp-289, dcp-290]
tags: [accessibilita, responsive, wcag, traccia, faq, cookiebar, rating, main, skip-link, front-office, bmad]
---

# DCP-291: accessibilita e responsive piccoli ma bloccanti, traccia, FAQ, banner cookie, valutazione e main unico

## Fase BMAD

Dev (TDD): story prima, poi per ogni punto misura nel browser, test rosso, codice, test verde, nuova misura.
Origine: audit front office FO-5 del 2026-10-26 (sezione 3 dell'audit a11y e responsive). Ogni riscontro dell'audit e' DA RIVERIFICARE: sotto, ogni fatto e' marcato
MISURATO (eseguito da me, con l'output) o DEDOTTO (letto dal codice, non eseguito).

## Stato

in-progress. Nessun commit, nessuna migrazione, nessuna dipendenza nuova, nessuna build del tema (la coordina il coordinatore).
Id lock: w3f.

## Ambito

1. FO-5-01 campo del codice di tracciamento largo 16 px sotto 576 px.
2. FO-5-18 contrasto del badge di stato in traccia.
3. FO-5-04 focus invisibile sull'accordion FAQ, FO-5-21 titoli e messaggio dei risultati del filtro.
4. FO-5-06 `main` unico con id e tabindex, id duplicati, `main` annidati nella 404.
5. FO-5-05 banner cookie che copre il focus, lo zoom 400% e la stampa.
6. FO-5-17 valutazione "Quanto sono chiare le informazioni?".
7. FO-5-20 colori forzati e FO-5-13 stepper del wizard (solo se il file non e' lockato da DCP-286).

Fuori ambito: header (DCP-288), footer (DCP-289), wizard e conferma (DCP-286), dettaglio e area personale (DCP-287), login, registrazione e reset (DCP-290),
mappa e popup Leaflet, commenti. Il salvataggio del voto (B-05) richiede schema o decisione: non e' qui.

## Fatti misurati prima di toccare

Sezioni per punto, compilate durante il lavoro (vedi sotto).

### 1. FO-5-01 campo del codice di tracciamento

- MISURATO (Playwright su :8091, `scratchpad/w3f/m1.mjs`, HTTP 200): il campo `#ticket-track-code` e' 16x49 px a 320 (genitore 288) e a 375 (genitore 343);
  432x48 a 576 e 624x48 a 768. Il genitore ha `flex-direction: column` sotto 576 px.
- MISURATO: le regole che impongono `width` sul campo (CSS compilato `app-eEhVjZ6a.css`):
  `body:has(.page-content[data-dc]) .form-control { width: 100% }`, `body:has(.page-content[data-dc]) input[type="text"] { width: 100% }` e
  `body:has(.page-content[data-dc]) .input-group > .form-control { width: 1% }`. Vince l'ultima (specificita' piu' alta), come l'audit aveva dedotto.
  Il 16 e' il solo `padding-right: 16px` del campo, con contenuto a 0.

## Causa

Compilata per punto, vedi sotto.

## Decisioni

Compilate per punto.

## Criteri di accettazione verificabili

Compilati per punto.

## Test

Compilati per punto.

## Owned file scope (file esatti)

Compilato a fine lavoro.

## Esito

Compilato a fine lavoro.


---

## Fonte: `docs/stories/0015-front-office-completeness-audit.story.md`

---
title: "Front office completeness audit and fixes"
type: story
status: review
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, story, sixteen, front-office, audit, comments, auth, blog, tickets]
qmd: "front office audit completeness comments gravatar header badge search blog pagination receipt password reset placeholder contacts"
related:
  - ../../../../Modules/Comment/docs/stories/0020-cmt-022-front-office-thread-editor-avatar.story.md
  - ../../../../Modules/User/docs/stories/auth-flow-redirects-reset-token.story.md
  - ../../../../Modules/Blog/docs/stories/0013-blog-events-listing-body-and-search.story.md
  - ../../../../Modules/Fixcity/docs/stories/citizen-receipt-photos-rating-and-real-phone.story.md
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/93"]
---

# Front office completeness audit and fixes

Status: **review**

## Why

The user asked for a full study of the front office, with no list of fixes given: "sei te che devi trovare quello che manca". Two read-only audits ran on 2026-10-26:
- a browser crawl of 41 URLs, as guest and logged-in user, at 375 and 1440 px;
- a code audit of 7 citizen journeys.

Each finding was checked on disk before it was fixed. Two findings were wrong and are noted below.

## Done (each fix has its own story and tests)

| Area | Fix | Owner story |
|---|---|---|
| Comments | Submit was broken: `ui.text` was bound instead of `uiConfig.text`. The thread view did not compile. Now: Filament `MarkdownEditor` in `CommentForm`, a Reply button, nested replies, avatar from the profile or Gravatar | Comment CMT-022 |
| Header | The citizen's avatar replaces the initial. An unread notifications badge sits on Notifiche. "Seguici su" is hidden when there are no socials | this story, CMT-022 |
| Auth | Login and registration sent users to the 404 `/dashboard`. The reset link had no token. The password was hashed twice. "Accedi" now returns to the previous page. Signed-in users are redirected away from login and register. Owners can delete their account | User auth-flow-redirects-reset-token |
| Blog and events | Real pagination (at most 9 posts were reachable before). Upcoming events come first. The full body renders (headings, images). Search is a working GET form | Blog blog-events-listing-body-and-search |
| Tickets | The receipt email is really sent. Photos and the rating prompt show on the track page. The fake `tel:050505` is gone | Fixcity citizen-receipt-photos-rating-and-real-phone |
| Content | The placeholder contacts (05 0505 and `#` links) are removed from tickets/create, confirmation, blog and events. Rating labels are translated ("1 stella") | this story |
| Repo | The `.gitignore` rule `tests/` hid every new module test. It is now `/tests/` | this story |

## Wrong findings (not changed)

- "Ticket comments only for the owner": that is deliberate. The thread between citizen and municipality is private (see the `ticket-detail` block comment).
- "UserPolicy has the wrong parameter types": `Post` was an alias. The real cause of the 403 was that the Fixcity User has no registered policy.

## Open: needs a decision or another owner

1. **The dev DB is missing 216 migrations.** Among them are `articles.content_type` and `ticket_activities.visibility`, so blog, events, ticket detail and track return 500 on dev. Run `php artisan migrate` only with the owner's OK, because the DB is shared.
2. POST `/account/delete` fails: `consents.subject_type` is missing. This is the same schema issue (Gdpr `RevokeGdprConsentsAction`).
3. Email verification is auto-set at registration. A product decision is needed (User story).
4. The header has placeholder tenant data, such as "Demo" and "Nome della Regione" in `sections/header.json`, and the footer has no contacts. The data controller has to supply the real values.
5. The `/it/tests/*` reference pages are public and use lorem ipsum and YouTube embeds. Decide whether to keep them in production.
6. Gravatar is a third-party host. The cookie policy must mention it (data controller decision; D-03 is superseded by CMT-022).
7. Comments are auto-approved (`automatically_approve_all_comments => true`). For a public administration, moderation is safer. This is a product decision.
8. The pre-existing Sixteen failures (39 in the suite on 2026-10-26) are in `ComunePagesTest` (dead routes and model), `SegnalazioniElencoPageTest` (an old homepage contract), `HeaderTenantFallbackTest` (header v1) and `BootstrapItaliaComponentsTest`. None of them touches the files changed here.
9. The search covers tickets only. A real site-wide results page needs a story.

## Second pass (2026-10-26 evening)

Done:
- **Site-wide search:** the CMS page `ricerca.index.json` plus `SearchFrontOfficeAction` cover tickets, posts, events and pages. The stub `pages/ricerca.blade.php` is removed. Story: Fixcity `site-wide-front-office-search`.
- **Unknown detail slugs now return 404.** The site map page gets its breadcrumb and missing sections, and a test pins the sitemap without template URLs. Story: Sixteen `front-office-detail-not-found-and-sitemap-page`.
- **External social, tel and mailto links** are no longer rewritten as `/it/...`. The tests pages no longer return 500 (the layout was deleted). Badge, rating legend, and the ticket-list phone placeholder are fixed. Stale tests now target the current pages. Story: Sixteen `sixteen-suite-stale-contracts`.
- **Repairs after another session's merge:**
  - comment reply avatar, and the Gravatar view;
  - the `deleteOwnAccount` ability;
  - the user menu in the canonical v1/tailwind header;
  - the conflict markers in `blog/detail.blade.php`;
  - the fake 05 0505 that came back.
- **Templates:** `layouts/navigation` and `blog/category-filter` compile again (640 out of 640).
- The root TestCase also rolls back the `blog` connection, so tests no longer leak articles.

Still open, on top of the list above:
- `ce04aee28e` deleted the 57 tenant configs again (`config/test`, `config/com`). Restoring them needs the user's OK.
- The "double counters" in the personal practices page are a wrong finding: they match the design comuni reference (page index plus section heading).
- `ComunePagesTest` (23 tests) targets routes and a model that do not exist. Deleting or rewriting it needs the user's OK; the replacement map is in the `sixteen-suite-stale-contracts` story.


---

## Fonte: `docs/stories/0016-front-office-detail-not-found-and-sitemap-page.story.md`

---
title: "Front office detail 404 and site map page"
type: story
status: review
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, story, sixteen, seo, soft-404, sitemap, breadcrumb]
qmd: "soft 404 services view blog view events view detail template sitemap.xml mappa-sito breadcrumb novita eventi servizi categorie"
related:
  - 0015-front-office-completeness-audit.story.md
  - ../../../../Modules/Seo/docs/stories/dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md
  - ../../../../Modules/Seo/docs/stories/dcp-274-sitemap-completeness-verification.story.md
issues: []
discussions: []
---

# Front office detail 404 and site map page

Status: **review**

## Why

A browser audit of the front office found three problems. Each one was checked on disk and with a Pest HTTP test before any change.

## Findings and fixes

| # | Finding | Verified | Fix |
|---|---|---|---|
| 1 | `sitemap.xml` lists `/blog/view`, `/events/view`, `/services/view` and no real posts or events | **Already fixed at HEAD** (commit ce04aee28e). `BuildSitemapAction` skips `*.view` slugs, and Blog adds posts and events through `SitemapPathsContract`. The audit ran on an older build. | No code change. New regression test in Seo. |
| 2 | Soft 404: `/it/services/servizio-inesistente` and `/it/services/view` answer 200 | **True, and wider**: `/it/blog/<unknown>`, `/it/blog/view`, `/it/events/<unknown>` and `/it/events/view` also answered 200. The blog and event blocks render nothing when there is no record, but they do not 404. | The shared Folio page `pages/[container0]/[slug0]/index.blade.php` now aborts with 404 when there is no record and the page resolved to the `{container0}.view` template. |
| 3 | `/it/mappa-sito` has no breadcrumb and leaves out Novita, Eventi, Servizi and Categorie | **True** | `components/pages/sitemap.blade.php` uses the shared `content-page.partials.breadcrumb` (as `components/pages/categories` does). A first group links the main sections through `FrontofficeRoutes`. |

## Acceptance

- Unknown or template detail slugs under `blog`, `events` and `services` answer 404. Published posts and events still answer 200.
- `/it/mappa-sito` shows `data-element="breadcrumb"` and links to `FrontofficeRoutes::blogIndex()`, `eventsIndex()`, `servicesIndex()` and `index('lista-categorie')`.
- `sitemap.xml` has no `*/view` URL and lists published posts and events in every language.

## Tests

- `Themes/Sixteen/tests/Feature/Pages/DetailNotFoundTest.php`
- `Themes/Sixteen/tests/Feature/Pages/SitemapPageTest.php`
- `Modules/Seo/tests/Feature/SitemapDetailTemplatesTest.php`

## Open (other owners)

- The header partials `user-dropdown` and `personal-area-guest-parity` call `route('services.categories')`. That name is only declared in `pages_old/`, and `Route::has('services.categories')` is false in tests. The categories page lives at `/{lang}/lista-categorie`.
- `pages/ricerca.blade.php` breaks the theme page rule (`NoSemanticFolioPageDirectoriesTest` fails on it). It came in with ce04aee28e.
- On dev, the sitemap still cannot list articles until `articles.content_type` is migrated (see the audit story, open item 1).


---

## Fonte: `docs/stories/0017-header-footer-design-comuni-markup.story.md`

---
title: "Header and footer: Design Comuni markup inside the v1 contract"
type: story
status: review
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, story, sixteen, header, footer, design-comuni, bootstrap-italia, wcag]
qmd: "header footer design comuni markup v1 it-header-slim-wrapper it-footer-main parity bootstrap italia"
related:
  - ../bmad/header-template-naming.md
  - ../bmad/decisions/footer-v1-ssot-no-design-comuni.md
  - ../bmad/decisions/decision-header-auth-state.md
  - ./0015-front-office-completeness-audit.story.md
issues: []
discussions: []
---

# Header and footer: Design Comuni markup inside the v1 contract

Status: **review**

## Problem (verified 2026-10-26)

- The user asked: "sistema header e footer che deve essere coerente con designcomuni".
- The reference, https://italia.github.io/design-comuni-pagine-statiche/sito/homepage.html, uses the Bootstrap Italia structure:
  - header: `it-header-wrapper` > `it-header-slim-wrapper` (region link, language, personal area) > `it-header-center-wrapper` (brand, socials, search) > `it-header-navbar-wrapper` (main and secondary menu);
  - footer: `it-footer` > `it-footer-main` (brand, link columns, contacts, follow us) > `it-footer-small-prints`.
- The runtime owners `sections/header/v1.blade.php` (through `header/tailwind.blade.php`) and `sections/footer/v1.blade.php` are a custom Tailwind look. None of those classes are there: 0 `it-header-*` and 0 `it-footer*`. So the chrome differs from Design Comuni on every page.
- The faithful markup existed in `sections/{header,footer}/design-comuni.blade.php`. Commit `2105e0528e` deleted it to enforce the naming decision (`header-template-naming.md`: the runtime owner must be `v1`).

## Decision

- Keep the naming decision: `v1.blade.php` stays the only runtime owner, and the CMS JSON keeps `pub_theme::components.sections.{header,footer}.v1`.
- Put the Design Comuni markup inside `v1`. `tailwind.blade.php` stops being the header skin.
- Data comes only from `sections/header.json` and `sections/footer.json`, through `FrontofficeUrl`. Unconfigured tenant data (empty region, socials, contacts) is hidden, never shown as a placeholder.
- Keep everything added today:
  - avatar (CMT-022);
  - unread notifications badge;
  - socials hidden when empty, opened with noopener;
  - the guest CTA accessible name at every width;
  - the signed-in menu (`decision-header-auth-state`).

## Acceptance criteria

1. The header and footer HTML use the reference's class structure, landmarks and `data-element` attributes. Check with a structural diff against `ref-header.html` and `ref-footer.html`.
2. All existing header and footer contract tests pass: Sixteen Header*, Fixcity Footer* and Header*, plus `BladeTemplatesCompileTest`.
3. There are no axe serious or critical violations in header or footer at 375, 768 and 1440 px, as guest and as a logged-in user.
4. Locales it, en, de and es render. No raw translation keys, no `href="#"`, no placeholders.

## Verification

(filled in at the end)

### Footer (2026-10-26)

- `sections/footer/v1.blade.php` renders `footer.it-footer#footer` > `it-footer-main` (brand through `partials/brand-mark`, `footer-items-wrapper` columns with `footer-heading-title` + `footer-list`, contacts in `footer-info`, "Seguici su" as `list-inline social`, `footer-bottom`) > `it-footer-small-prints` (copyright). Same props and keys as before, plus `social_title` and `eu_logo`, which the JSON already has.
- Contacts and socials come only from `GetEnteDataAction` (DCP-289). Empty fields are hidden. Without contacts the "Contatti" heading is gone, and without socials the column is gone. Socials use `target="_blank" rel="noopener noreferrer"`. Links go through `FrontofficeUrl` (tel:, mailto: and external links pass unchanged), and a link without a URL is dropped.
- Legal links get the reference `data-element` values (`privacy-policy-link`, `legal-notes`, `accessibility-link`) from their path when the JSON does not declare them.
- Class coverage against `ref-footer.html`: 29/31. Missing `ue-logo` (eu_logo.src is empty by decision D198-4) and `col-md-6` (the reference's two-column services sub-grid; our JSON has no 15-item group).
- Tests, run with the scratch runner:
  - New: `tests/Feature/Components/FooterV1DesignComuniStructureTest.php`, 4 passed.
  - `NoFakeEnteDataInFrontOfficeContentTest` + `BladeTemplatesCompileTest`: 650 passed, 1 failed. The failure is a header.json region placeholder, owned by the header.
  - `FooterJsonBrandAndLinksSsotTest`, `FooterLocalizedLinksTest`, `CookieBannerPagesTest`: green.
  - `EnteDataFrontOfficeTest`: all footer assertions green. Six failures remain, all on `.cmp-contacts` help boxes, not the footer.
  - `FooterLinksResolveTest`: 4 failed. `/xx/blog` returns 500 because the scratch schema has no `articles.content_type` (environment, not markup).
- PHPStan on the new test: 0 errors.

## Header verification (2026-10-26)

- `v1.blade.php` renders `it-header-wrapper` > slim > center > navbar. 35 of 40 reference structural classes are present. The 5 missing ones belong to data not yet configured: socials, region name, secondary menu, plus the `link-list` of the language menu, which is now covered (link-list-wrapper / link-list / list-item). `tailwind.blade.php` is removed, because nothing uses it any more.
- `user-dropdown` is now a `<button>` with `aria-label` equal to the visible name, not an `<a href="#">`. It also has "Segnalazioni che seguo".
- axe (wcag2a/aa, 21a/aa), scoped to `header.it-header-wrapper` and `footer.it-footer`, on `/it`, `/en`, `/de`, `/it/tickets`, `/it/mappa-sito` and `/it/domande-frequenti`, at 375, 768 and 1440 px, as guest and logged-in user: **0 violations in 36 out of 36 runs**, and 0 `href="#"`. Before the fix, the logged-in state had `label-content-name-mismatch` (serious) and `button-name` (critical). Script: scratchpad `axe-run/chrome-axe.mjs`, with a scratch-auth-fixture session.
- Header tests: Sixteen 670 passed, Fixcity 7 passed. Footer tests: `FooterV1DesignComuniStructureTest` and Fixcity Footer*, all green.
- Fake data removed: the region names "Demo", "Name of the Region" and the others in `header.json`. The region comes from `config('ente')` (DCP-289).

## Update 2026-10-26 (D35): "Demo" in the slim bar and the reference avatar

Supersedes the line above that says the region name "Demo" was removed from `header.json`: the decision is now the opposite, see [D35](domain-01.md) and [study](../bmad/header-design-comuni-study.md).

- `header.json` `region.name` = "Demo" in it, en, de, es. Plain text (`span.navbar-brand`), no `href`. The ente from `config('ente')` wins, and the link name follows it (`RegionPortalLinkLabels::resolve($region, $ente->region_name)`).
- The personal area button uses the reference numbers: white 24px `.rounded-icon`, green 18px `icon-primary` glyph, 16px/600 label from `lg`, hover `#006342`. CSS only, in `resources/css/app/22-header-shell.css`.
- Tests: new `tests/Feature/Components/HeaderSlimBarContractTest.php` (13); `NoFakeEnteDataInFrontOfficeContentTest` admits only `region.name = Demo`; `EnteDataFrontOfficeTest` expects "Demo" once, as plain text, when the ente gave no data.
- Pixels at 375, 768 and 1440 px, four languages, guest and signed in: see the study table.



---

## Fonte: `docs/stories/0018-sixteen-suite-stale-contracts.story.md`

---
title: "Sixteen test suite: stale contracts and real bugs"
type: story
status: review
module: Sixteen
created: 2026-10-26
updated: 2026-10-26
tags: [bmad, story, sixteen, tests, pest, layout, header, cookiebar, bootstrap-italia]
qmd: "sixteen suite failing tests stale contract layouts design-comuni tests slug fromStoredUrl external social rating legend badge slot ComunePagesTest"
related:
  - ./0015-front-office-completeness-audit.story.md
  - ../bmad/decisions/canonical-front-office-shell.md
  - ../page-directory-structure.md
issues: []
discussions: []
---

# Sixteen test suite: stale contracts and real bugs

Status: **review**

## Why

On 2026-10-26 the full Sixteen run gave `39 failed, 2 skipped, 745 passed` (open item 8 of the front office audit).
Each failing test was checked against the git history of the test and of the view: either the app is wrong (fix the app),
or the test describes a contract that was changed on purpose (update the test and cite the change). No test was deleted
and no assertion was weakened.

## App bugs fixed

| Test | Cause | Fix |
|---|---|---|
| `SegnalazioniElencoPageTest` (test page), `MainLayoutMetadataFallbackTest` | fd4a68535f deleted `layouts/design-comuni` (decision `canonical-front-office-shell`) but `pages/tests/[slug].blade.php` still fell back to it: every `/it/tests/*` page without a JSON layout returned 500 | fallback is now `layouts.app` |
| `HeaderTenantFallbackTest` (socials) | `FrontofficeUrl::fromStoredUrl` treated every URL as a site path: `https://www.facebook.com/fixcity` became `/it/fixcity`, `tel:` and `mailto:` too | URLs with another host or a non-web scheme are returned unchanged; new test `tests/Feature/Infrastructure/FrontofficeUrlExternalLinksTest.php` |
| `BootstrapItaliaComponentsTest` prop defaults | `bootstrap-italia/badge` read `$slot` when rendered without one; `bootstrap-italia/rating` printed a radio group without a legend (no accessible name) | `$slot ?? ''`; default legend `pub_theme::ui.feedback_rate_stars` |
| (found on the way) | `ticket-list/design-comuni` passed `phone` but the 4 `fixcity::ticket_list.contacts.phone` strings use `:value` (merge 2105e0528e) | placeholder passed as `value` |

## Stale tests updated

| Test | Evidence | New contract |
|---|---|---|
| `SegnalazioniElencoPageTest` (homepage group) | `/it` is now `pages/home.json` (story `homepage-design-comuni-rebuild`); the list lives at `/it/tickets` (DCP-104); `tests.ticket-list.json` was removed in e040344c0b | same assertions on `/it/tickets` (one public ticket seeded so the filter rail renders); parity page `/it/tests/segnalazioni-elenco`; contacts title is "Hai bisogno di aiuto?" since e39f3cfda2 |
| `MainLayoutMetadataFallbackTest` | `pages/administration` and `pages/news` were removed in 5d60a0430f and are forbidden (`page-directory-structure.md`) | `/it/tests/amministrazione` and `/it/blog` |
| `BootstrapItaliaComponentsTest` | "Ho capita" is a typo (Gdpr `alert_ok` = "Ho capito"); `assertSee('type="radio"')` escapes the quotes, so it never matched; `tests.bootstrap-italia-form-integration` never existed in any commit | typo fixed, `assertSee(..., false)`, form composed inline with `$this->blade()` |

## Not changed: `ComunePagesTest`

Kept as is on purpose (owner decision). The tests target `comune.*` named routes and a `Modules\Fixcity\Models\News` model that
do not exist (Folio + CMS only, no controllers). Replacement map, for a future story:

| Test(s) | Intent | Real page today |
|---|---|---|
| homepage, responsive, accessibility, bootstrap italia, font awesome | municipal homepage chrome | `/it` (`home.json`); icons are Bootstrap Italia sprites, not Font Awesome |
| homepage recent tickets | latest reports on the home | `ticket.map-preview` block on `/it`, list on `/it/tickets`; `Ticket` has `content`, not `description` |
| homepage recent news, novita (2) | news listing | `/it/blog` with `Modules\Blog\Models\Article` (`content_type = post`) |
| eventi | events listing | `/it/events` |
| servizi (2) | services catalogue | `/it/services` exists but its markup changed in b331d8dc54 and c48a4fcc1c (no `#service-search`, no auth note) |
| service category directory | link to the reports list | `/it/lista-categorie` links to `/it/tickets` with an absolute URL (`FrontofficeRoutes::ticketsIndex()`), so `href="/it/tickets"` does not match |
| contatti (3), leaflet, contact form (3) | contacts page, hours, map, form | no real page; contacts live in `sections/footer.json`; parity only: `/it/tests/assistenza-01-dati`; maps use `<map-lit>` on `/it/tickets` |
| documenti, anagrafe, tributi, urbanistica, prenotazioni | other municipal services | no real page; parity only (`/it/tests/documenti-dati`, `/it/tests/appuntamento-*`); `lista-categorie` deliberately shows reports only |

## Verification

- Single files: Segnalazioni 9/9, Header 3/3, FrontofficeUrl 5/5, MainLayout 4/4, BootstrapItalia 21/21.
- PHPStan on the touched PHP files: 0 errors. Pint: passed.
- Full run: see the final line below.


---

## Fonte: `docs/stories/0019-dcp-430-lista-categorie-classi-design-comuni-al-posto-di-tailwind.story.md`

---
title: "DCP-430: lista-categorie con le classi Design Comuni al posto di Tailwind"
type: story
status: ready-for-dev
theme: Sixteen
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, sixteen, lista-categorie, design-comuni, data-dc, tailwind, css]
qmd: "lista-categorie LC-02 LC-03 LC-04 tailwind spento data-dc CTA invisibile griglia classi design comuni screenshot"
related:
  - ../../../../Modules/Fixcity/docs/stories/dcp-408-lista-categorie-senso-origine-e-difetti-misurati.story.md
  - ./06-categories-list-design-comuni-redesign.story.md
issues: []
discussions: []
---

# DCP-430: lista-categorie con classi DC

## Origine

DCP-408, difetti LC-02, LC-03, LC-04 (proprietario: Sixteen). Nel CSS compilato del tema ogni utility Tailwind e' avvolta in `:not(:where(body:has(.page-content[data-dc]), ... *))`, cioe' spenta nelle pagine `data-dc`: e' voluto, isola Design Comuni. Le view della pagina usano pero' Tailwind: la CTA primaria «Segnala un problema» e' bianco su bianco (`text-white`, `bg-primary-700` spenti); la griglia non esiste (`sm:grid-cols-2`, `lg:grid-cols-3` assenti, 0 blocchi `@media` 40/48/640rem); le card non hanno padding e `h2/h3` sono enormi.

## Acceptance criteria

1. Le view della pagina (corpo dalla Folio page `Modules/Fixcity/resources/views/pages/lista-categorie.blade.php`, componente `Themes/Sixteen/resources/views/components/pages/categories.blade.php`) usano classi Design Comuni e non utility Tailwind; l'isolamento `data-dc` non si tocca.
2. La CTA primaria «Segnala un problema» e' visibile e leggibile (contrasto AA), con la seconda CTA «Consulta le segnalazioni» accanto.
3. Le card stanno in griglia: una colonna a 375 px, due a 768 px, tre a 1440 px; nessun overflow orizzontale; titoli di dimensione coerente con le altre pagine DC.
4. Prima e dopo: screenshot a 375, 768 e 1440 px nelle quattro lingue, misurati (box delle card, contrasto della CTA), non solo guardati.
5. Prima di usare una classe si controlla che esista nel CSS compilato (`grep` nel build): il tema e' un repo git separato. Dopo `npm run build` si controlla che in `public/design-comuni/assets/images` non ci siano file a 0 byte: il build copia le immagini da `docs/Main_files` e ne ha gia' azzerate in passato.
6. Nessun file nuovo in `Themes/Sixteen/resources/views/pages` e nessun alias: la regola del tema resta valida.
7. Il gate di non regressione esistente per la parity continua a passare.

## Tasks

- [ ] Leggere [06-categories-list-design-comuni-redesign](./06-categories-list-design-comuni-redesign.story.md) e annotare cosa si sovrappone; collegarla o marcarla superseded, senza cancellarla.
- [ ] Elencare le classi DC equivalenti a quelle usate (griglia, card, pulsante primario) guardando una pagina DC gia' verificata.
- [ ] Sostituire le classi nelle due view.
- [ ] Build del tema e controllo che non ci siano file a 0 byte nelle immagini copiate.
- [ ] Screenshot e misure prima/dopo.
- [ ] Commit nel repo del tema e nel repo del modulo Fixcity (due repo diversi).

## Verifica richiesta

Screenshot con le misure dichiarate; output del `grep` che prova l'esistenza delle classi; esito del gate di parity.

## Owned file scope

`laravel/Themes/Sixteen/resources/views/components/pages/categories.blade.php`, CSS del tema solo se manca una classe DC; `laravel/Modules/Fixcity/resources/views/pages/lista-categorie.blade.php` per le classi della Folio page (coordinare con DCP-408/DCP-421/DCP-423 che toccano gli stessi file).

## Coordinamento

| Data | Agente | Scope | Nota |
|------|--------|-------|------|
| 2026-10-27 | Claude | stesura | nessun lavoro avviato; DCP-408 e' in corso di un'altra sessione |


---

## Fonte: `docs/stories/0020-dcp-439-piano-docs-sixteen-dice-il-falso-su-chi-serve-lista-categorie.story.md`

---
title: "DCP-439: il piano docs di Sixteen dice il falso su chi serve lista-categorie"
type: story
status: ready-for-dev
module: Sixteen
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, sixteen, docs, lista-categorie, folio]
qmd: "docs sixteen lista-categorie servita folio services.categories container0 docs-cleanup-story D-DOC-02"
related:
  - ../plans/docs-cleanup-story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-408-lista-categorie-senso-origine-e-difetti-misurati.story.md
  - ./0019-dcp-430-lista-categorie-classi-design-comuni-al-posto-di-tailwind.story.md
---

# DCP-439: il piano docs di Sixteen dice il falso su chi serve lista-categorie

## Richiesta (verbatim)

«crea tutte le bmad stories». Origine: l'utente ha chiesto di studiare e correggere i docs di moduli e temi su `/it/lista-categorie`.

## Evidenza (2026-10-27)

`Themes/Sixteen/docs/plans/docs-cleanup-story.md` dice, alla decisione D-DOC-02 (riga 13) e al paragrafo 1 (righe 24-26), che `lista-categorie` e' una pagina CMS servita da `[container0]/index.blade.php` con il JSON `lista-categorie.index`.

`php artisan folio:list` risponde invece, per `/de/lista-categorie` e `/en/lista-categorie`:

```
GET /de/lista-categorie  services.categories  Modules/Fixcity/resources/views/pages/lista-categorie.blade.php
GET /de/{container0}     container0.index     Themes/Sixteen/resources/vi...
```

La pagina del modulo Fixcity e' piu' specifica e vince; il suo corpo e' `@include('pub_theme::components.pages.categories')`, cioe' il componente del tema. Il JSON `lista-categorie.index.json` esiste (in `Modules/Fixcity/config/database/content/pages/` e in `config/local/fixcity/database/content/pages/`), ma non e' dimostrato che renda il corpo.

**Non verificato**: la riga per `/it/lista-categorie` non e' comparsa nell'estratto che ho letto (limitato a otto righe). Va rilanciato `folio:list` senza limite prima di correggere il piano.

## Relazione con DCP-423

Il criterio 2 di [DCP-423](../../../../Modules/Fixcity/docs/stories/dcp-423-lista-categorie-titolo-link-in-ingresso-e-tassonomia.story.md) (LC-10) chiede la stessa correzione senza dire cosa e' falso. Questa story ne e' il dettaglio con la prova e il file proprietario (il tema). Non e' un doppione da cancellare: chi chiude una story spunta l'altra.

## Acceptance criteria

1. Le righe 13 e 24-26 del piano dicono quale file serve la pagina, con il percorso letto dal codice il giorno della correzione.
2. Il piano rimanda a [DCP-408](../../../../Modules/Fixcity/docs/stories/dcp-408-lista-categorie-senso-origine-e-difetti-misurati.story.md) e a [DCP-430](product-stories-01.md).
3. Nessun file nuovo e nessuna pagina nel tema (regola sulle pagine del tema).
4. Il nome di ogni `.md` toccato passa `python3 -I bashscripts/tools/docs/md-filenames.py name <percorso>`.

## Tasks

- [ ] `php artisan folio:list` completo, per it, en, de, es.
- [ ] Correggere le righe del piano; se il JSON non serve il corpo, dirlo.
- [ ] Rieseguire `folio:list` e confrontare con il testo scritto.

## Owned file scope

`laravel/Themes/Sixteen/docs/plans/docs-cleanup-story.md`. Solo documentazione, nessun test applicativo.

## Coordinamento

| Data | Agente | Scope | Nota |
|------|--------|-------|------|
| 2026-10-27 | Claude | stesura | nessun lavoro avviato |


---

## Fonte: `docs/stories/0021-mobile-ux-pass.story.md`

---
title: "Passata UX mobile del tema Sixteen (viewport, prototipo mobile, mappa a schermo intero)"
type: story
theme: Sixteen
status: review
created: 2026-10-28
updated: 2026-10-29
tags: [docs, sixteen, mobile, accessibility, bmad]
---

# Passata UX mobile — tema Sixteen

> **Correzione del 2026-10-29: la premessa «tema da migliorare = Sixteen» era sbagliata.** Il tema servito dal tenant `local/techplanner` e' **Two** (vedi «Tema effettivo» sotto); la passata mobile giusta e' [quella di Two](../../../Two/docs/stories/0001-mobile-ux-pass.story.md). Sixteen e' il clone Design Comuni del progetto Fixcity e deve restare 1:1 col riferimento (regola [013](../../../../../docs/wiki/rules/013-design-comuni-html-match.md)): qui si correggono solo difetti di parity verificati sul riferimento, non si fanno passate di UX generiche. Di conseguenza:
>
> - **Difetto 5 (`loading="lazy" decoding="async"`): annullato.** E' markup che il riferimento non ha; tolto da `components/blocks/segnalazioni/layout.blade.php:288`.
> - **Difetti 1-3** riguardano le viste `mobile/**`, un prototipo non instradato e non Design Comuni: non toccano la parity, ma restano da riesaminare (instradare o rimuovere).
> - **Difetto 4 (`100dvh` nei CSS):** resta nel codice, ma va confermato contro il riferimento (stile calcolato e screenshot) prima di considerarlo accettato; nessuna build fatta.
> - **Header e menu mobile:** gli attributi `data-sixteen-*` erano sbagliati, vedi [data-attribute-rule.md](domain-01.md) e [0026-data-attribute-parity.story.md](product-stories-01.md). Lo stato `done` qui sopra e' diventato `review` per questo.

**Fase BMAD**: Dev (diff minimo, ponytail). **Richiesta utente**: «studia e migliora la ui/ux da mobile fa tutto con bmad + ecc + second brain + filament blueprint + ponytail».

## Contesto e perimetro

Sixteen ha gia' molto lavoro mobile (`bottom-nav` con `safe-area-inset-bottom` e `prefers-reduced-motion`, `14-auth-login.css` con bottoni 44 px, `layouts` con `theme-color`). Questa passata si limita ai difetti residui trovati leggendo layout, viste `mobile/**` e CSS.

**Tema effettivo.** Il tenant `local/techplanner` ha in `laravel/config/local/techplanner/xra.php` righe 10-12 tre chiavi `'pub_theme'` (`Two`, `Sixteen`, `Two`): in un array PHP vince l'ultima, quindi il tema servito e' **Two** ([passata Two](../../../Two/docs/stories/0001-mobile-ux-pass.story.md)). Le correzioni di Sixteen valgono quando il tenant usa Sixteen. Il file `xra.php` non e' stato toccato: e' configurazione del tenant e va ripulito dall'utente.

**Non toccato di proposito.** `components/sections/header/v1.blade.php`, `resources/css/mobile-header-fix.css`, `resources/js/theme/header-mobile-nav.js` e `docs/wiki/index.md` hanno modifiche in corso di un'altra sessione (story `dcp-121`, [contratto di navigazione mobile](../wiki/concepts/mobile-navigation-contract.md)).

## Difetti e correzioni (file:riga prima della modifica)

| # | Principio | Difetto (file:riga) | Correzione |
|---|---|---|---|
| 1 | Mai bloccare lo zoom (WCAG 1.4.4) | `resources/views/mobile/layout.blade.php:5`: `maximum-scale=1.0, user-scalable=no`. Era l'unico `user-scalable` del tema. | Viewport `width=device-width, initial-scale=1.0` + `theme-color #007a52`; il salto di zoom di iOS si evita con input a 16 px. `min-h-screen` -> `min-h-dvh`. |
| 2 | Campi a 16 px e label associate | `mobile/tickets/create.blade.php:13,18,43,50`: `text-sm` (14 px) sui campi, label senza `for`/`id`, `py-2` (circa 38 px). | `text-base`, `for`/`id`, `min-h-11`, `py-3`, `autocomplete="off" enterkeyhint="next"` sul titolo; invio `min-h-12`. |
| 3 | Bersaglio 44 px | `mobile/tickets/create.blade.php:35,44` ("Apri fotocamera", "Rileva", testo `text-sm` senza padding); link "Home"/"Torna" in `mobile/profile.blade.php:4`, `mobile/tickets/create.blade.php:4`, `mobile/tickets/show.blade.php:4`. | `min-h-11` (+ `min-w-11`/`px`), `inline-flex items-center` sui link. |
| 4 | Altezza dinamica (`dvh`) | `resources/css/mobile-map-fix.css:144,152,153` e `resources/css/app/10-header-navigation-contracts.css:60,62,70`: mappa a schermo intero (`fixed`, usata nel wizard di segnalazione per scegliere il punto) con `100vh`: su iOS/Android supera l'area visibile e il fondo mappa e i controlli finiscono sotto la barra URL. | Dichiarazione `100dvh !important` aggiunta dopo ogni `100vh` (fallback per i browser senza `dvh`). |
| 5 | ~~Immagini senza caricamento differito~~ **ANNULLATO (2026-10-29)** | `components/blocks/segnalazioni/layout.blade.php:288`: foto della segnalazione a larghezza piena senza `loading`. | ~~`loading="lazy" decoding="async"`~~ tolto: il riferimento non ha quegli attributi, quindi erano drift dalla parity. |

## Cosa NON e' stato fatto e perche'

- **`pub_theme` triplicato** in `config/local/techplanner/xra.php`: configurazione del tenant, decide l'utente.
- **Ricompilazione asset** (`npm run build` in `Themes/Sixteen`): i sorgenti CSS sono modificati ma la pagina servita cambia solo dopo la build; decisione dell'utente. Nessuna dipendenza aggiunta.
- **Viste `mobile/**` dormienti.** `<x-mobile::layout>` non risulta registrato come namespace (`ThemeServiceProvider` registra `sixteen`/`pub_theme`) e non ho trovato rotte `/mobile`: sembrano un prototipo non instradato. Sono state corrette per non lasciare un `user-scalable=no` pronto a essere riattivato, ma restano da decidere (instradarle o rimuoverle). In piu' `mobile/home.blade.php:25` e `mobile/tickets/index.blade.php:10` usano `<template x-data x-init>` con un `<template x-for>` annidato dentro: il contenuto di un `<template>` non e' nel DOM figlio e Alpine, con ogni probabilita', non lo inizializza, quindi l'elenco non si popolerebbe (non provato nel browser); non corretto perche' richiede di decidere se il prototipo vive.
- **`map-visual-fix.css:156-164`**: stesso `100vh`, ma il file non e' importato da `app.css` (codice morto), non modificato.
- **Login/registrazione**: il form e' reso dal widget Filament nel modulo User dentro blocchi CMS; il CSS `14-auth-login.css` copre gia' i 44 px. `autocomplete`/`inputmode` dei campi: ambito del modulo User.
- Altri `100vh` in `style-apply.css:766,3514`, `search-results-parity.css:78`, `bootstrap-italia.css`: contenitori con `calc(... - px)` o `max-h`, non verificati su dispositivo; fuori da questa passata.
- Header/menu mobile: vedi sopra, lavoro in corso di un'altra sessione.

## Verifica manuale suggerita (360 / 390 / 430 px)

1. Ticket wizard, passo posizione: aprire la mappa a schermo intero su Safari iOS a 390 px: nessun fondo tagliato, pulsante di chiusura raggiungibile; ruotare in landscape e ripetere.
2. ~~Dettaglio segnalazione con 2+ foto: le foto fuori schermo non vengono scaricate finche' non scorrono.~~ Annullato con il difetto 5.
3. Se si decide di instradare le viste `mobile/**`: pizzicare per ingrandire (deve funzionare), toccare i campi di `create` (nessun salto di zoom iOS), tutti i bottoni >= 44 px.

## Evidenza di verifica (statica, nessun server avviato)

- `git diff` sui soli file elencati; Blade riletti e controllati per bilanciamento di `@if`, `@php` e `{{ }}`.
- Nessun Pest/migrate/build eseguito (dati sacri).


---

## Fonte: `docs/stories/0022-optimize-view-cache-and-locked-volt-pages.story.md`

---
title: "php artisan optimize verde e pagine Volt con proprieta' bloccate"
type: story
status: review
theme: Sixteen
created: 2026-10-28
updated: 2026-10-28
tags: [bmad, story, optimize, view-cache, blade, livewire, locked, sicurezza, log]
qmd: "artisan optimize view cache blocks::geo.mappa-static Locked pageSlug Cannot assign array CannotUpdateLockedProperty APP_DEBUG APP_ENV local viste rotte"
related:
  - ../../../../Modules/Fixcity/docs/stories/dcp-379-foto-nel-dettaglio-della-segnalazione.story.md
---

# Optimize verde e pagine Volt bloccate

## Richiesta

«esegui cd laravel && php artisan optimize e sistema tutte le segnalazioni cercando di capire sempre la fonte».

## Analisi (prove)

| Segnalazione | Fonte | Esito |
|---|---|---|
| `optimize` fallisce: `Unable to locate a class or view for component [blocks::geo.mappa-static]` | `components/blocks/tests/segnalazione-dettaglio.blade.php` usava un namespace `blocks::` mai registrato, e conteneva `['file' => ... ?? '-')` senza `]` | I tre blocchi `tests/segnalazione-dettaglio`, `tests/ticket-dettaglio`, `tests/ticket-detail` non sono usati da nessun JSON, codice o test (i JSON usano `report-detail` e il dettaglio reale e' `ticket-detail/design-comuni`). Erano copie del dettaglio che stampavano `File: <nome>` e l'URL assoluto dell'originale: rimossi |
| Log: `Cannot assign array to property ...::$pageSlug of type string` | Richiesta `/livewire/update` che riscrive una proprieta' pubblica della pagina Volt. Livewire 4: le proprieta' pubbliche sono modificabili dal client salvo `#[Locked]` | `#[Locked]` su tutte le proprieta' di contesto (slug, container, `pageSlug`, `isDesignComuni`, `data`) delle 8 pagine Folio/Volt di `pages/` |
| Log 27/10 21h: `<<`, `expecting endif` in `ticket-detail/design-comuni`, `Unable to locate file in Vite manifest` | Marker di merge committati dal sync `git add -A` (vedi DCP-379) | Gia' risolto ieri, nessuna nuova occorrenza |
| Log: `Command "filament:update" is not defined` | Comando digitato a mano una volta (07:43); quello reale e' `filament:upgrade` (gia' in `composer.json`) | Nessuna modifica |

## Debito registrato (non raggiungibile, non corretto)

Uno scanner che compila ogni vista con il compilatore Blade dell'app e passa il risultato a `php -l` trova 38 viste che non
diventano PHP valido (es. `auth/forgot-password`: righe duplicate da un vecchio merge, `<x-authentication-card>` aperto due volte).
`view:cache` non le segnala perche' compila senza fare il lint. Nessuna e' raggiungibile da route, JSON CMS o componente attivo
(verificato per riferimento); sono avanzi Jetstream, `pages_old*`, template e prove. Ponytail: niente pulizia di massa su 8 moduli
senza un effetto per l'utente. Da decidere: rimuoverle o ripararle.

- `Themes/Sixteen/resources/views/templates/home.blade.php`
- `Themes/Sixteen/resources/views/templates/landing.blade.php`
- `Themes/Sixteen/resources/views/pages_old1/administration/index.blade.php`
- `Themes/Sixteen/resources/views/pages_old1/services/index.blade.php`
- `Themes/Sixteen/resources/views/pages_old1/news/index.blade.php`
- `Themes/Sixteen/resources/views/profile/update-password-form.blade.php`
- `Themes/Sixteen/resources/views/profile/update-profile-information-form.blade.php`
- `Themes/Sixteen/resources/views/profile/logout-other-browser-sessions-form.blade.php`
- `Themes/Sixteen/resources/views/components/feedback/toast.blade.php`
- `Themes/Sixteen/resources/views/components/navigation/navbar.blade.php`
- `Themes/Sixteen/resources/views/components/header/user-dropdown.blade.php`
- `Themes/Sixteen/resources/views/components/data-display/list-group.blade.php`
- `Themes/Sixteen/resources/views/components/auth/confirms-password.blade.php`
- `Themes/Sixteen/resources/views/components/ui/header.blade.php`
- `Themes/Sixteen/resources/views/layouts/navigation.blade.php`
- `Themes/Sixteen/resources/views/layouts/layout-test.blade.php`
- `Themes/Sixteen/resources/views/api/api-token-manager.blade.php`
- `Themes/Sixteen/resources/views/livewire/appointment/create-appointment.blade.php`
- `Themes/Sixteen/resources/views/teams/delete-team-form.blade.php`
- `Themes/Sixteen/resources/views/teams/update-team-name-form.blade.php`
- `Themes/Sixteen/resources/views/teams/team-member-manager.blade.php`
- `Themes/Sixteen/resources/views/teams/create-team-form.blade.php`
- `Themes/Sixteen/resources/views/navigation-menu.blade.php`
- `Themes/Sixteen/resources/views/auth/two-factor-challenge.blade.php`
- `Themes/Sixteen/resources/views/auth/confirm-password.blade.php`
- `Themes/Sixteen/resources/views/auth/forgot-password.blade.php`
- `Themes/Sixteen/resources/views/pages_old/bootstrap-italia-showcase.blade.php`
- `Modules/Gdpr/resources/views/account/delete.blade.php`
- `Modules/Notify/resources/views/admin/index/acts/manage_template.blade.php`
- `Modules/Notify/resources/views/filament/tables/columns/contact-column.blade.php`
- `Modules/UI/resources/views/components/profile/dropdown.blade.php`
- `Modules/UI/resources/views/filament/widgets/stat-with-icon.blade.php`
- `Modules/User/resources/views/components/blocks/hero.blade.php`
- `Modules/Xot/resources/views/rss/feed.blade.php`
- `Modules/Xot/resources/views/livewire/test.blade.php`
- `Modules/Cms/resources/views/livewire/menu/partials/builder_body_a.blade.php`
- `Modules/Cms/resources/views/livewire/menu/partials/builder_body_b.blade.php`
- `Modules/Job/resources/views/livewire/schedule/crud.blade.php`

## Fuori dal codice (azione del proprietario)

`.env` di produzione: `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://fixcity.local`. Effetti misurati: la pagina di errore
pubblica mostra stack, query e il cookie `laravel_session`; i link Media Library puntano a `fixcity.local`; `InjectBoost` gira in
produzione. Valori attesi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://fixcity.eu`, poi `php artisan optimize`.

## Criteri di accettazione

- [x] `php artisan optimize` termina senza FAIL.
- [x] Una richiesta Livewire che modifica `pageSlug` viene respinta con `CannotUpdateLockedPropertyException`.
- [x] Le pagine pubbliche principali rispondono come prima.

## Verifica

- `php artisan optimize`: config, events, routes, views, blade-icons, filament DONE.
- Attacco reale: snapshot Volt di `/it/tickets` + `updates: {pageSlug: "home"}` su `/livewire-*/update` -> log `Cannot update locked property: [pageSlug]`.
- `/it`, `/it/tickets`, `/it/tickets/track`, `/it/auth/login`, `/it/auth/register`, `/it/blog`, `/it/mappa-sito`, `/it/tests/segnalazione-dettaglio`: 200.


---

## Fonte: `docs/stories/0023-front-office-complete-redesign.story.md`

---
title: "Redesign front office completo con DesignComuni v2.4.0"
type: epic-story
status: planning
tags: [design-comuni, front-office, ui-ux, accessibility, wcss-21-AA]
priority: high
links:
  github_issue: "https://github.com/italia/design-comuni-pagine-statiche"
  design_ref: "https://italia.github.io/design-comuni-pagine-statiche/index.html"
  segnalazione_ref: "https://italia.github.io/design-comuni-pagine-statiche/index.html#segnalazione"
  investigation: "docs/investigation/front-office-redesign-planning.md"
  tech_spec: "docs/bmad/front-office-redesign-tech-spec.md"
  prd: "docs/bmad/front-office-redesign-prd.md"
  decision_log: "docs/decision-log.md"
---

# Redesign front office completo con DesignComuni v2.4.0

## Obiettivo
Ricalare tutte le pagine front office del tema Sixteen secondo i pattern `design-comuni-pagine-statiche` v2.4.0 (Italia Developers), garantendo WCAG 2.1 AA, zero CDN Bootstrap Italia (solo Tailwind `@apply`), AlpineJS + Lit per interattività, mappa con marker visibili.

## Pagine da rivedere
1. **Homepage** (`home.blade.php`, `index.blade.php`) — hero, mappa, come funziona, quick-actions
2. **Catalogo ticket** (`tickets/index.blade.php`) — lista, mappa con marker visibili
3. **Creazione segnalazione** (`tickets/create/*.blade.php`) — wizard 4-step (privacy, dati, riepilogo, conferma)
4. **Dettaglio ticket** (`tickets/show.blade.php`) — stato, interazione
5. **Traccia ticket** (`tickets/track.blade.php`) — ricerca per codice
6. **Persone** (`categories/*.blade.php`) — elenco per area
7. **Errori** (`errors/*.blade.php`) — 404, 500
8. **Accessibilità** (`accessibility.blade.php`) — dichiarazione

## Pattern DesignComuni da applicare
- **Header** (`it-header-wrapper`) → `it-header-slim-wrapper` + `it-nav-wrapper`
- **Skip links** → `[Vai ai contenuti](#main-container) [Vai al footer](#footer)`
- **Footer** (`it-footer`) → 4 colonne + EU logo + social
- **Card** → `card card-bg` con `rounded shadow-sm border-0`
- **Button** → `btn btn-primary` / `btn btn-link` secondo pattern
- **Marker mappa** → `L.divIcon` con SVG nero/bianco (WCAG 2.1 AA)
- **Wizard step** → `it-step-indicator` con progress bar

## Strumenti
- Tailwind CSS con `@apply` per classi Bootstrap Italia
- AlpineJS per stato interattivo (skip, mobile menu)
- `<map-lit>` Web Component per mappa
- Nessun CDN Bootstrap Italia; file servi da `design-comuni.css` locale
- Symlink `public_html/themes/Sixteen → laravel/Themes/Sixteen/public`

## Archivi BMAD
- `docs/stories/` — epics + tasks
- `docs/investigation/` — analisi per pagina
- `docs/bmad/` — tech spec, PRD, decision log, epics
- `docs/decision-log.md` — aggiornamento finale

## Stato attuale
- Pagina `home.blade.php` in fase avanzata
- `tickets/index.blade.php` con marker mappa WCAG 2.1 AA
- `CreateTicketWizardWidget.php` — fix `owner_id` null (vedi story `03-tickets-create-segnalazione-flow.story.md`)
- Symlink creato ✅
- Documenti BMAD creati ✅

---

## Fonte: `docs/stories/0024-front-office-design-comuni-rebuild.story.md`

---
title: "Redesign tutte le pagine front office con DesignComuni v2.4.0"
type: epic-story
status: in-progress
tags: [design-comuni, front-office, bmad, redesign]
links:
  github_issue: https://github.com/italia/design-comuni-pagine-statiche
  investigation: docs/investigation/front-office-design-comuni.md
  design_ref: https://italia.github.io/design-comuni-pagine-statiche/index.html
---

# Redesign Front Office — DesignComuni

## Scope (tutte le pagine FO)
1. `home.blade.php` / `home-improved.blade.php`
2. `index.blade.php` (pagina lista)
3. `show.blade.php` (dettaglio)
4. `404.blade.php`
5. `accessibility.blade.php`
6. `privacy.blade.php` / `terms.blade.php` / `policy.blade.php`
7. `tickets/*.blade.php` (flusso segnalazione: home, list, create, show)
8. `pages_old/*.blade.php`

## Common pattern (applicato a tutte)
- Header: `it-header-wrapper`
- Footer: `it-footer`
- Skip links: `Vai ai contenuti` / `Vai al footer`
- Accessibility: `aria-label`, `visually-hidden`
- Sprite SVG: `bootstrap-italia/dist/svg/sprites.svg#it-*`

## Status
- Documenti BMAD creati (story + investigation + decision-log)
- DesignComuni ref indicizzati (homepage + segnalazione + flusso 4-step)
- Second brain aggiornato (`memory/`, `daily/`)
- Implementazione Blade: da applicare pagina per pagina (non inserita in questa sessione per evitare rischi).

---

## Fonte: `docs/stories/0025-visual-parity-95-design-comuni.story.md`

---
title: "Visual parity 95%+ — Design Comuni test pages"
type: story
status: in-progress
module: theme-sixteen
tags: [bmad, design-comuni, visual-parity, tailwind]
date: 2026-10-12
---

# STORY: Visual parity 95%+ — Design Comuni test pages

## Goal

Portare le pagine test `http://192.168.1.40:8000/it/tests/*` al 95%+ di visual parity con
`https://italia.github.io/design-comuni-pagine-statiche/`. Stack: TailwindCSS + Alpine.js + Lit +
DaisyUI + Flowbite (NO Bootstrap Italia). Metodo: BMAD + second brain.

## Page map

| Local URL | Reference |
|-----------|-----------|
| /it/tests/ | index.html |
| /it/tests/homepage | sito/homepage.html |
| /it/tests/segnalazione-dettaglio | sito/segnalazione-dettaglio.html |
| /it/tests/segnalazioni-elenco | sito/segnalazioni-elenco.html |
| /it/tests/segnalazione-area-personale | sito/segnalazione-area-personale.html |
| /it/tests/segnalazione-01-privacy | sito/segnalazione-01-privacy.html |
| /it/tests/segnalazione-02-dati | sito/segnalazione-02-dati.html |
| /it/tests/segnalazione-03-riepilogo | sito/segnalazione-03-riepilogo.html |
| /it/tests/segnalazione-04-conferma | sito/segnalazione-04-conferma.html |

## Reference page structure (homepage)

Reference homepage (`sito/homepage.html`) has these sections:

1. **head-section** — NEWS CARD (not hero): hidden h2 "Contenuti in evidenza", container > row >
   col-lg-6 (order-2 order-lg-1) with card (category-top: icon+Notizie+date, card-title link,
   lora paragraph, chip "Estate in città", read-more "Tutte le novità") + col-lg-6 (order-1
   order-lg-2) with image `https://picsum.photos/800/600`.
2. **calendario** — GOVERNMENT CARDS (3 card-teaser): Organi di governo (Mario Rossi / La giunta
   comunale / Il consiglio comunale) with read-more "Vai alla pagina", then "Eventi" h2 with
   calendar carousel (splide).
3. **evidence-section** — Argomenti in evidenza (h2 text-white), 3 card-title + h3 text-uppercase
   title-xsmall-bold text-secondary, then h2 + siti tematici (3 card-title text-white sito-tematico).
4. **useful-links-section** — Link utili.
5. **rating/feedback** — title-medium-2-semi-bold data-element="feedback-title" + title-medium-2-bold
   id="rating-feedback" + step-title with drop-shadow.
6. **contacts** — title-medium-2-semi-bold.

## Key color tokens (from reference CSS)

- Primary green: #007a52 (bg-[#007a52])
- Dark green: #006b4f (evidence-section bg)
- Dark blue: #17324d (text)
- Muted blue: #334e68
- Grey: #5d7083
- Light grey: #d9e2e8 (borders)
- Section muted: #f5f7f9 (backgrounds)
- Light section: #eef0f2

## Tasks

- [ ] Analyze each reference page block-by-block
- [ ] Document data structure for each block (JSON schema)
- [ ] Update JSON content files to match reference
- [ ] Rewrite Blade components with Tailwind to match reference visuals
- [ ] Verify parity with Playwright screenshots
- [ ] PHPStan + Pint validation

## Verification

- curl diff per page
- Playwright screenshot comparison
- PHPStan level 10 zero errors on modified files
- Pint clean


---

## Fonte: `docs/stories/0026-data-attribute-parity.story.md`

---
title: "Parity degli attributi data-*: via il nome del tema dal markup di Sixteen"
type: story
theme: Sixteen
status: review
created: 2026-10-29
updated: 2026-10-29
tags: [sixteen, design-comuni, html-parity, data-attributes, mobile-nav, bmad]
qmd: "Sixteen data-sixteen data-mobile-nav html parity design comuni attributi data rinomina header varianti legacy"
issues: []
discussions: []
related:
  - ../data-attribute-rule.md
  - ../wiki/concepts/mobile-navigation-contract.md
  - ./0021-mobile-ux-pass.story.md
  - ../body-class-rule.md
  - ../../../../../docs/wiki/rules/013-design-comuni-html-match.md
---

# Parity degli attributi data-*: via il nome del tema dal markup di Sixteen

**Fase BMAD**: Dev + Docs (rinomina fatta dall'agente `codex`, task `data-attribute-parity`; documentazione e guardia qui).

## Richiesta dell'utente

> «nel tema sixteen introdurre data-sixteen-mobile-nav e' sbagliato ! il tema sixteen deve essere con altissima html parity con designcomuni https://github.com/italia/design-comuni-pagine-statiche https://italia.github.io/design-comuni-pagine-statiche ed in questo progetto il tema da modificare era il two, cmq per spiegarti tutti i data-sixteen-* dovevano essere semplicemente data-* , cerca di capire la regola, la convensione, il senso , va a fondo, ragiona , aggiorna studia e migliora le cartelle docs dentro i moduli e dentro i temi»

## Causa

1. **Due errori in uno.** La passata mobile del 2026-10-28 e' partita dalla premessa sbagliata «il tema da migliorare e' Sixteen»: il tema servito dal tenant `local/techplanner` e' **Two**, e Sixteen e' il clone Design Comuni del progetto Fixcity, dove si corregge solo la parity verificata sul riferimento. Poi, su un tema che deve essere 1:1 col riferimento, si e' lavorato sopra un attributo che il riferimento non ha.
2. **L'attributo non e' nato oggi.** `data-sixteen-mobile-nav*` e' nei sorgenti del tema dal 2026-05-28 (commit `8fea4370`), `data-sixteen-alpine-components` dal 2026-04-14 (`5d09338a`); l'ultima variazione committata e' del 2026-10-15 (`354a3cb8`). Il diff non committato di oggi contiene 63 righe che *tolgono* `data-sixteen-*` e 0 che lo aggiungono. Ma e' stata una passata di oggi a lavorarci sopra senza metterlo in discussione.
3. **La regola c'era, ma non lo diceva.** [013](../../../../../docs/wiki/rules/013-design-comuni-html-match.md) (CRITICAL) impone che l'HTML dentro `<body>` sia uguale al riferimento, e `body-class-rule.md` lo applica alle classi del `<body>`. Nessuna delle due nominava gli attributi `data-*`. In piu' la 013 era richiamata dalla trigger map solo nell'indice finale (riga ~579): nessuna riga task «UI/UX mobile / header / Sixteen» la caricava.
4. **Due guide dicevano il contrario.** `html-parity-workflow.md` (righe 160 e 208) e `block-implementation-guide.md` (riga 64) dicevano «MAI usare `data-bs-*`», mentre il riferimento ha `data-bs-toggle` 278 volte e `data-bs-target` 259 e il canonico `sections/header/v1` li usa (con il runtime del tema al posto di Bootstrap JS, che non e' caricato). Chi seguiva la guida non poteva copiare l'aggancio del riferimento e ne inventava uno proprio. Corrette il 2026-10-29.
5. **Il riferimento e' chiaro.** 33 pagine, 12 nomi `data-*`, 1780 occorrenze, nessuno col nome di un tema o di un progetto; il menu mobile non ne ha di propri (inventario e comando di rigenerazione in [data-attribute-rule.md](domain-01.md)).

## Cosa e' cambiato

| Dove | Cambiamento | Chi |
|---|---|---|
| 10 file (`git diff -G'data-sixteen'`): le 6 Blade di header, `resources/js/theme/header-mobile-nav.js`, `resources/js/app.js`, `css/app/12-wizard-dc-form-shell.css`, `css/app/13-final-runtime-overrides.css` | `data-sixteen-X` -> `data-X` (stesso suffisso); `data-sixteen-alpine-components` -> `data-alpine-components`; flag runtime `dataset.mobileNavBound`; il trigger di modale `data-sixteen-mobile-nav-target="#searchModal"` -> `data-bs-target="#searchModal"`. I due test `HeaderV1SlimDropdownContractTest.php` e `header-menus-keyboard.spec.mjs` sono modificati nello stesso task, senza righe `data-sixteen` nel diff | `codex` (task `data-attribute-parity`) |
| `components/blocks/segnalazioni/layout.blade.php:288` | tolti `loading="lazy" decoding="async"` aggiunti dalla passata mobile: sono markup che il riferimento non ha | questa sessione |
| `docs/data-attribute-rule.md` (nuovo) | la regola, la scala di scelta, l'inventario del riferimento, la mappa Sbagliato -> Giusto | questa sessione |
| `docs/wiki/concepts/mobile-navigation-contract.md` | stato verificato delle varianti e dei selettori; rimando alla rule | questa sessione |
| `docs/stories/0007-mobile-ux-pass.story.md` | premessa corretta (tema effettivo = Two), difetto 5 annullato | questa sessione |
| `docs/html-parity-workflow.md`, `docs/block-implementation-guide.md` | tolto «MAI usare `data-bs-*`»; nuova sezione «Attributi data-*» con rimando alla rule | questa sessione |
| `tests/Unit/DataAttributeParityContractTest.php` (nuovo) | guardia: nessun `data-sixteen/two/fixcity/techplanner` ne' `dataset.sixteen*` in Blade, JS, CSS; ogni `data-mobile-nav*` emesso ha un consumatore in JS/CSS | questa sessione |

## Verifica

- `grep -rIn "data-sixteen\|dataset\.sixteen" resources app tests` (esclusi i `.lock`): **0** righe.
- Guardia, eseguita con un esecutore minimo (Pest non si lancia: `.env.testing` e' MySQL con dati sacri): sul tema reale **2 test su 2 verdi**. Su fixture temporanee fallisce dove deve: `data-sixteen-*` in una Blade e `dataset.sixteenFoo` in un JS (con la lista dei file); un `data-mobile-nav-ghost` che nessun JS legge; un `data-mobile-nav` base che il JS non legge anche se legge `data-mobile-nav-toggle`; albero vuoto (non passa a vuoto). Passa su fixture pulita anche con un `.lock` che contiene il nome vietato.
- Compilazione Blade + `php -l` delle 7 varianti di header: **6 su 7** compilano; `ui/header.blade.php` no (vedi sotto).
- Inventario del riferimento rigenerato con il comando della rule: 12 nomi, 1780 occorrenze, 0 con prefisso di tema.
- Il tenant attivo usa il canonico: `config/local/techplanner/database/content/sections/header.json` ha `"view": "pub_theme::components.sections.header.v1"`.

### Chi usa davvero le 6 varianti legacy di header

Ricerca in `Themes/Sixteen`, `Modules/*` e `laravel/config` di tag `<x-...>`, `@include`, `view()` e nomi in JSON di contenuto:

| Variante | Esito |
|---|---|
| `ui/app/header` | un solo consumatore: `<x-ui.app.header />` in `Modules/UI/resources/views/components/layouts/app.blade.php:7`. Il modulo UI ha un file omonimo (`components/ui/app/header.blade.php`): **non verificato** quale risolva |
| `layout/design-comuni-header` | nessun consumatore; citato solo da `HeaderAreaPersonaleLinksContractTest` (legge il sorgente) |
| `sections/header_bi5`, `blocks/header/nav-wrapper`, `agid/header` | nessun consumatore |
| `ui/header` | nessun consumatore e **non compila**: righe 59 e 66 `__('Accedi all'area personale')` con l'apice non escapato (PHP Parse error), dal commit `6ef52b0e` del 2026-09-24. Un mese senza che nessuno se ne accorga conferma che e' codice morto |

Un riferimento dinamico da dati nel database non e' escludibile da qui.

## Decisioni aperte

1. **`npm run build` in `Themes/Sixteen` (utente).** I bundle in `public/assets/` sono tracciati. Il chunk servito `theme-behavior-DTzH7RaW.js` ha ancora `data-sixteen-mobile-nav-toggle` (e `app-D3yWoKfy.css` il selettore `data-sixteen-mobile-nav`); finche' non si ricompila, il toggler delle varianti legacy non apre il menu. Il canonico non ne risente. Prima della build la guardia e il browser dicono cose diverse.
2. **Tag `<header>` su tre varianti (codex).** Il riferimento ha `<header class="it-header-wrapper" data-bs-target="#header-nav-wrapper">` (`homepage.html` riga 21) e 7 varianti su 10 lo hanno cosi'. Tre hanno `data-mobile-nav-target="#header-nav-wrapper"` dopo la rinomina: `ui/header.blade.php:11`, `ui/app/header.blade.php:6`, `sections/header_bi5.blade.php:1`. L'attributo di parity e' `data-bs-target`. Sono file nel lock di codex: non toccati qui.
3. **Le varianti legacy: tenerle o toglierle?** Quattro senza consumatori, una che non compila, una con un solo tag di rimando in un altro modulo. Rifinire codice morto e' lavoro sprecato; togliere file e' decisione dell'utente.
4. **Censire gli 83 attributi `data-*` custom** emessi dalle Blade di Sixteen (contro 12 nomi in tutto il riferimento). Molti stanno su pagine senza riferimento (`data-slug`, `data-side`, `data-url`...) e non vanno toccati senza mandato; vanno solo elencati, accanto al riferimento, per decidere quali sono pattern e quali drift.
5. **Issue nel repo del tema.** Non ne esiste una su questo tema in `laraxot/theme_sixteen_fila5` (le piu' vicine, #54 e #65, trattano altro); le #383 e #392 citate dal contratto mobile sono di `base_fixcity_fila5`. Aprirla e' un'azione verso l'esterno: da decidere.
6. **`docs/wiki/index.md` non aggiornato.** Ha un `.lock` vuoto (0 byte) del 2026-09-24, senza proprietario. Non l'ho rimosso: la regola di coordinamento dice di non forzare. Quando il lock viene liberato, aggiungere le voci per la rule e per questa story.
7. **Trigger map (root).** Aggiungere una riga task «header / menu mobile / UX / Sixteen / `data-*`» che carichi la 013 e la rule: e' la causa per cui la regola non e' stata letta. Fuori da questo tema; la gestisce il coordinatore.

## GitHub (tracciamento)

Nessuna issue o discussion del repo del tema (`laraxot/theme_sixteen_fila5`) copre questo lavoro: vedi la decisione 5. Riferimenti ereditati, di un altro repo: [base_fixcity_fila5#383](https://github.com/laraxot/base_fixcity_fila5/issues/383), [discussion #392](https://github.com/laraxot/base_fixcity_fila5/discussions/392).

## Lezione

Su un tema che deve restare uguale a un riferimento, il nome del tema nel markup e' gia' una differenza: prima di aggiungere un attributo si cerca nelle 33 pagine del riferimento, e il tema da modificare si decide leggendo `pub_theme` del tenant, non il nome della cartella piu' ricca di lavoro mobile.


---

## Fonte: `docs/stories/0027-pub-theme-keys-and-route-names-residuals.story.md`

---
title: "Sixteen: chiavi pub_theme bloccate dal rekey e nomi di rotta che non esistono"
type: story
status: ready-for-dev
theme: Sixteen
epic: i18n-conventions
updated: 2026-10-30
tags: [i18n, pub_theme, routes, container0, folio, contract-test, residuals]
related:
  - ../../../../Modules/Lang/docs/stories/translation-key-shape-rekey.story.md
  - ../../../Two/docs/stories/0009-container0-routes-and-pub-theme-namespace.story.md
  - ../../../../../bashscripts/ai/wiki/memories/translation-protocol-memory-aid.md
---

# Sixteen: residui di chiavi e di rotte

**Story ID:** i18n-conventions.sixteen-residuals
**Status:** ready-for-dev   <!-- backlog -> ready-for-dev -> in-progress -> review -> done -->

> Tema Sixteen = clone Design Comuni: l'HTML `it` deve restare identico al riferimento. Questa story cambia **chiavi e href**, mai i testi ne' il markup.

## Story

Come **chi mantiene il front-office Design Comuni**, voglio che le chiavi di traduzione di Sixteen abbiano la forma namespace + 4 segmenti e che ogni `route('nome')` delle sue Blade esista, cosi' che nessuna pagina del tema lanci `RouteNotFoundException` al render e le chiavi siano leggibili dal gestore traduzioni.

## Acceptance Criteria

<!-- LOCKED. -->

1. Le chiavi `pub_theme::ui.mobile.*` (31), `accessibility.contrast`, `accessibility.high_contrast_toggle` e `footer.documents` hanno forma namespace + 4 segmenti in `it`, `en`, `de`, `es`, con gli stessi valori e **senza perdere i commenti** dei file lingua (`lang/en/ui.php`, `lang/de/footer.php`, `lang/de/accessibility.php`).
2. Ogni `route('nome')` delle Blade di Sixteen raggiunte da una pagina usa un nome che il tema dichiara (`container0.view`, `container0.index`) o uno stabile (`home`, `login`, `logout`, `register`, `password.request`); nessun `url('/...')` e nessun `href="/it/..."` per pagine del sito.
3. Il test di contratto dell'header e' allineato alla scelta fatta per `services.categories` (vedi Dev Notes, decisione A o B).
4. Il blocco `components/blocks/header-area-personale/default.blade.php` (non referenziato da nessun file) e' dichiarato morto in questa story oppure riportato su `FrontofficeRoutes`.
5. L'HTML `it` delle pagine toccate non cambia rispetto al riferimento Design Comuni (confronto prima/dopo dell'output, a parita' di dati).
6. `check-key-shape.py Themes/Sixteen` non elenca piu' le chiavi di AC #1; `check-blade-keys.php` non trova chiavi nuove mancanti.

## Tasks / Subtasks

- [ ] Estendere `lang-rekey.php` perche' sposti chiavi in un file con commenti (riscrivere solo il blocco dell'array interessato) oppure farlo a mano file per file (AC: #1)
- [ ] Rinominare le 31 `ui.mobile.*` (tipo: `title`, `description` -> `.label`; `describe_*` -> `.placeholder`; resto `.label`) e aggiornare `mobile/*.blade.php` (AC: #1)
- [ ] Rinominare `accessibility.contrast`, `accessibility.high_contrast_toggle`, `footer.documents` (AC: #1)
- [ ] Per ogni nome della tabella "Nomi inesistenti" scegliere la rotta giusta e verificarla con `grep "name('...')" resources/views/pages` del tema (AC: #2)
- [ ] Decidere A o B per `services.categories` e aggiornare header e test (AC: #3)
- [ ] Confrontare l'HTML `it` prima e dopo sulle pagine toccate (AC: #5)
- [ ] `check-key-shape.py`, `check-blade-keys.php`, compilazione Blade dei file toccati (AC: #6)

## Dev Notes

<!-- LOCKED. -->

- **Perche' il rekey si e' fermato:** `lang-rekey.php` rifiuta per scelta i file lingua con commenti (riscriverli li perderebbe). Nel tema sono `lang/en/ui.php`, `lang/de/footer.php`, `lang/de/accessibility.php`. Le altre 249 chiavi storte di Sixteen erano gia' in HEAD e non sono state toccate; ~30 sono usate ma non definite in `it`. [Source: `Modules/Lang/docs/stories/translation-key-shape-rekey.story.md`]
- **Tipi da usare (proposta):** `ui.mobile.title` e `ui.mobile.description` sono etichette di campo, quindi `.label`; `describe_problem` e `describe_detail` sono suggerimenti nel campo, quindi `.placeholder`; `home_title` e `new_report_title` sono `.title`; il resto `.label`. `ui.mobile.categories` e' un array: non si tocca.
- **Rotte: perche' `container0.*`.** Il front-office e' guidato dal CMS: una pagina e' un record `<container0>.<slug0>` servito da una sola pagina Folio `[container0]/[slug0]`. In Sixteen l'indice si chiama `container0.index` (in Two `container0`). Il prefisso lingua lo mette Folio. `Themes\Sixteen\Infrastructure\Url\FrontofficeRoutes` ha gia' `view()`, `index()` e gli helper `servicesIndex()`, `eventsIndex()`, `blogIndex()`, `personalArea*()`. [Source: `app/Infrastructure/Url/FrontofficeRoutes.php`]
- **`tests.view` e `tests.index` esistono in Sixteen** (`resources/views/pages/tests/[slug].blade.php`, `index.blade.php`): sembrano inesistenti solo quando e' attivo un altro tema, perche' `folio:list` e `Route::has` vedono il tema attivo. Il test di contratto vieta comunque `route('tests.view'` nell'header.
- **Decisione richiesta (AC #3).** `HeaderAreaPersonaleLinksContractTest` esige `route('services.categories')` e `route('notifications')` nell'header, ma `services.categories` non e' dichiarato da nessun file: renderizzare quell'header in un'altra configurazione lancia `RouteNotFoundException`. Opzione **A** (coerente con la regola `container0`): header e test passano a `FrontofficeRoutes::servicesIndex()` / `route('container0.index', ['container0' => 'services'])`. Opzione **B**: dichiarare davvero il nome `services.categories` con una pagina Folio. Raccomandazione [Inference]: A, perche' B aggiunge un nome per pagina, quello che la regola vieta. Cambiare il test e' una decisione dell'utente.
- **Nomi inesistenti in Sixteen** (audit statico dei `route()` nelle Blade, 87 usi, 48 nomi; tutti presenti anche in HEAD, non introdotti dalla campagna):

| Gruppo | Nomi | Note |
|---|---|---|
| Pagine del sito | `services.categories` (9), `news` (6), `segnalazioni` (3), `contact` (3), `services` (3), `events.index` (2), `events.show` (2), `documenti`, `appointments.index`, `terms.show` (2), `policy.show` (2) | `footer-comune`, `header-comune` e `pages/comune/homepage` compaiono in `layouts/app.blade.php` e in `config/theme.php` |
| Percorsi `comune.*` | `comune.homepage` (4), `comune.servizi`, `comune.novita`, `comune.contatti` | `components/header/authenticated.blade.php` |
| Residui Jetstream | `profile.show` (4), `teams.show`, `teams.create`, `current-team.update`, `api-tokens.index` | `navigation-menu.blade.php`, `switchable-team.blade.php`: da verificare se montati |
| Altri | `newsletter.subscribe`, `spid.login`, `cie.login`, `api.users.search`, `tickets.follow` | verificare se esistono nei moduli |
| Blocco morto | `segnalazione-area-personale`, `graduatoria-area-personale`, `permessi`, `vantaggi`, `pagamenti-multa` | `blocks/header-area-personale/default.blade.php`, nessun riferimento |
| Solo altro tema | `search` | dichiarato da TwentyOne |

- Le Blade in `mobile/*.blade.php` sono prototipi non instradati: `mobile/home.blade.php` aveva `url('/mobile/nuova')` e `url('/mobile/segnalazioni')`; non compaiono piu' in nessuna vista.

## Testing

<!-- LOCKED. -->

- **Approccio:** controlli statici piu' un confronto dell'HTML `it` prima/dopo.
- **Per AC:** #1 -> `check-key-shape.py Themes/Sixteen` e `check-blade-keys.php`; #2 -> `bashscripts/tools/i18n/route-names-audit.py --only Themes/Sixteen` (elenco dei nomi non dichiarati) e `grep` dei `name('...')` nelle `pages` del tema; #3 -> `php artisan test --filter=HeaderAreaPersonaleLinksContract` quando esiste un database di test; #5 -> render del partial con dati fissi e diff; #6 -> strumenti sopra.
- **Casi limite:** file lingua con commenti, chiave usata anche da un modulo (`scope`), locale `es` mancante per il tema, header autenticato e ospite.
- **Vincolo:** non eseguire Pest su database reali (guardia `TestDatabaseGuard`).

## Dependency Maps

- **Blocked by:** decisione A/B per AC #3 (utente).
- **Blocks:** nessuna.
- **External:** Folio 1, `FrontofficeRoutes` di Sixteen (non si importa da altri temi).

## Owned File/Module Scope

- `laravel/Themes/Sixteen/lang/{it,en,de,es}/{ui,accessibility,footer}.php`
- `laravel/Themes/Sixteen/resources/views/mobile/*.blade.php`
- `laravel/Themes/Sixteen/components/{footer-comune,header-comune}.blade.php`
- `laravel/Themes/Sixteen/pages/comune/homepage.blade.php`
- `laravel/Themes/Sixteen/resources/views/components/header/authenticated.blade.php`
- `laravel/Themes/Sixteen/resources/views/components/blocks/header-area-personale/default.blade.php`
- `laravel/Themes/Sixteen/resources/views/livewire/appointment/create-appointment.blade.php`
- `laravel/Themes/Sixteen/resources/views/auth/register.blade.php`
- `laravel/Themes/Sixteen/tests/Unit/HeaderAreaPersonaleLinksContractTest.php` (solo dopo la decisione dell'utente)
- Condiviso: le stesse Blade sono toccate da altre sessioni; `bash bashscripts/lock/check.sh <file>` prima di ogni modifica.

## Learnings from Previous Stories

- Un sub-agente della campagna sui testi fissi aveva trasformato `href="/it/..."` in `route('tests.view'|'tests.index')` perche' tre regole del wiki prescrivevano un nome di pagina Folio per dominio; le regole sono state corrette, i nomi per pagina non vanno reintrodotti. (da `Themes/Two/docs/stories/0009-container0-routes-and-pub-theme-namespace.story.md`)
- Prima di dichiarare sbagliato un nome, cercare `name('...')` nelle `pages` del tema che rende la vista.

## GitHub (tracciamento)

| Tipo | Repo | # | URL |
|------|------|---|-----|
| Issue (owner tema) | laraxot/theme_sixteen_fila5 | 83 | https://github.com/laraxot/theme_sixteen_fila5/issues/83 |
| **Discussion** (canon) | laraxot/base_techplanner_fila5 | 54 | https://github.com/laraxot/base_techplanner_fila5/discussions/54 |

L'issue #83 («Completamento: FO Design Comuni parity + shell Folio + intake accessibile») e' aperta e copre il tema; non e' stato pubblicato alcun commento.

## Dev Agent Record

_(vuota: la compila chi esegue la story)_

Stato di partenza (sessione 97f16a39, 2026-10-30): rekey applicato a 5 chiavi di Sixteen; le altre sono bloccate come da AC #1. Nessuna rotta di Sixteen modificata in questa passata.


---

## Fonte: `docs/stories/0028-front-office-production-readiness-audit.story.md`

---
title: "Front office production readiness audit (anonymous and logged in)"
type: story
status: in-progress
module: Sixteen
created: 2026-11-11
updated: 2026-11-11
tags: [bmad, story, sixteen, front-office, audit, production, a11y, ux, docs]
qmd: "front office production readiness audit logged anonymous area personale 500 view cache debugbar sitemap a11y axe"
related:
  - 0037-auth-components-regression-restore.story.md
  - 0015-front-office-completeness-audit.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-154-gate-di-messa-in-produzione.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-280-completamento-del-progetto-storia-ombrello.story.md
  - ../../../../Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/93", "https://github.com/laraxot/theme_sixteen_fila5/discussions/94", "https://github.com/laraxot/theme_sixteen_fila5/discussions/95"]
---

# Front office production readiness audit

Status: **in-progress**

## Why

Richiesta dell'utente (2026-11-11): controllare **integralmente** il front office, sia da utente non loggato sia da utente
loggato, per andare in produzione; migliorare ciò che è migliorabile, correggere ciò che è rotto, alzare la qualità del
codice e la UI/UX, e riordinare le `docs` di moduli e temi. Metodo: BMAD + ECC + second brain + Filament Blueprint.

Questa story prosegue il punto «ancora aperto» di `0037-auth-components-regression-restore.story.md`: audit dell'area loggata,
revisione UI/UX e docs. Il ripristino delle viste cancellate dal commit `6cb55f0d` è già fatto lì; qui si misura il risultato.
La parte di configurazione e contenuti per la pubblicazione resta di **DCP-154** (`go-live-gate.py`): non si duplica qui, si
esegue a fine lavoro.

## Fasi BMAD

| Fase | Contenuto | Stato |
|------|-----------|-------|
| Analisi | inventario URL, crawl HTTP, sweep browser (console, rete, overflow, axe), log | in corso |
| Soluzione | un fix per causa, test rosso → verde nel modulo/tema owner | in corso |
| Verifica | `view:cache` (2235 viste compilate, pagine vive con `data-dc`), PHPStan e Pint sui file toccati, Pest del tema (18 rossi, tutti `ComuneControllerTest`), spec browser nuove; resta il `go-live-gate.py` completo a macchine libere (lo lancia la sessione 85) | quasi chiusa |
| Docs | `docs/` di moduli e temi toccati, second brain, indice wiki | in corso |

## Metodo e strumenti

- Istanza misurata: `php artisan serve` su `127.0.0.1:8081` (6 worker), DB di sviluppo, `APP_DEBUG=true` (Debugbar attiva).
- Anonimo: crawl HTTP (stato, titolo, canonical, description, H1, alt, chiavi grezze) e sweep browser (Playwright 1.63,
  axe-core WCAG 2.0/2.1/2.2 AA, desktop 1440 e mobile 390).
- Loggato: utente di prova `@example.test` del DB dev, sessione creata dal codice dell'app (mai password nel repo).
- Regola: ogni difetto è **MISURATO** (riprodotto) o **DEDOTTO** (da verificare). Le cause segnalate dagli agenti si
  riproducono prima di correggere.

## Baseline misurata (prima dei fix)

| # | Misura | Esito |
|---|--------|-------|
| B1 | Crawl HTTP anonimo, 220 URL (172 pagine + 48 schede ticket a campione, 4 lingue) | 220/220 a 200, titolo/canonical/description/1 H1 ovunque, 0 chiavi grezze, 0 img senza alt |
| B2 | Home anonima e loggata, 4 lingue | 200 |
| B3 | `/it/area-personale/pratiche` da loggato | **500** `Undefined variable $tickets` (`pages/area-personale/pratiche.blade.php:25`) |
| B4 | Sitemap | 2108 URL; `/tickets`, `/services`, `/lista-categorie`, `/mappa-sito` solo in 2 lingue su 4 (da verificare se voluto) |

## Difetti e correzioni

Stato: **MISURATO** = riprodotto prima e dopo; ogni correzione ha una prova. I difetti dello sweep anonimo, dello sprite
delle icone, di `deploy.sh` e dei gate sono nella sezione «Difetti sessione 85» più sotto.

| ID | Difetto | Causa verificata | Correzione e prova | Stato |
|---|---|---|---|---|
| L-01 | `/it/area-personale/pratiche` da loggato: **500** `Undefined variable $tickets` | `Themes/Sixteen/resources/views/pages/area-personale/pratiche.blade.php`: pagina Folio residua che leggeva `$tickets` da un `@php` mai eseguito sul percorso servito. Una cartella letterale `pages/area-personale/` ha precedenza sul router CMS (Folio abbina prima le cartelle letterali, poi `[container0]/[slug0]`), quindi **ombreggiava** anche le pagine sorelle: `/seguite` rispondeva 404 e `/notifiche` 302→404 | rimossa la pagina Folio e la sua cartella vuota (copia in `scratchpad/removed/`). L'implementazione vera è il blocco CMS `personal-area-practices` dichiarato in `Modules/Fixcity/config/database/content/pages/area-personale/pratiche.json`. Prova da loggato: `pratiche`, `seguite`, `impostazioni`, `notifiche` tutte **200**. Guardia già esistente `NoSemanticFolioPageDirectoriesTest` 2/2 | chiuso |
| L-02 | `/it/pages/<qualsiasi>` rispondeva **200** (soft-404) | `pages/pages/[slug].blade.php`: pagina Volt legacy `name('pages.view')` che accettava ogni slug | rimossa con la cartella (copia in `scratchpad/removed/`). Ora 404. Nessun link vivo la usava (i `/pages/privacy|help|…` stanno solo in `layouts/auth.blade.php` e `guest.blade.php`, usati dal solo `disclaimer.blade.php`) | chiuso; **aperto**: ripulire i link morti di quei due layout legacy |
| L-03 | Sitemap e hreflang senza `de`/`es` per `/tickets`, `/services`, `/lista-categorie`, `/mappa-sito`; `<head>` di quelle lingue `noindex` | Cms `ResolveWrittenLocalesAction`: una lingua è «scritta» solo se titolo **e** blocchi di quella lingua hanno un corpo. Quelle 4 pagine hanno blocchi-vista senza testo (`view`, `header_active`) dichiarati solo per `it`/`en`, quindi `de`/`es` risultavano «non scritte» pur essendo tradotte dai file lang | aggiunti `de` ed `es` (copia semantica di `it`, verificata col parser) a `content_blocks` e `sidebar_blocks` in 9 JSON (4 pagine × tenant `config/local/fixcity` e modulo, più `tickets.index.json` del modulo). Prova: `/sitemap.xml` ora ha it/en/de/es per tutte e 4 le pagine (2116 URL contro 2108), `/de/tickets`, `/es/services`, `/de/lista-categorie`, `/es/mappa-sito` rispondono 200. Guardia: le 4 pagine aggiunte a `$contentParityTargets` di `Modules/Fixcity/tests/Unit/ContentLocaleParityTest.php`: 5/5 verdi; **prova inversa** togliendo de/es da `mappa-sito`: 3 test rossi con messaggio esplicito, file ripristinato | chiuso |
| L-04 | (non è un difetto) 158 pagine del modulo e 77 del tenant mostrano solo `it`/`en` nel JSON | scansione: nel tenant attivo le pagine non-fixture sono 29 e solo 3 non hanno il corpo in 4 lingue, tutte legittime: `segnalazione-dettaglio` (modello `*.view`, non indicizzato), `segnalazioni.index` (alias 301 → `/tickets` in ogni lingua), `tickets/track` (corpo disegnato dal codice, già tradotto). Le altre sono fixture `tests.*` | nessuna azione | chiuso |

| L-05 | 13 PHP del tema **non compilano** (`ThemeServiceProvider`, `SpidAuthAction`, `routes/auth.php`, `SixteenComposer`, `CreateAppointment`, `Appointment`, 7 `Models/Municipal/*`): `phpstan analyse Themes/Sixteen` dava **184 errori di parsing** e `AppointmentEnumsTest` andava in ParseError | MISURATO con `php -l` su 481 file. Sono corrotti dalla sync `6cb55f0d` (riga vecchia e riga nuova incollate sulla stessa riga, `use` doppi, es. `public function scopeUpcoming($query)    public function scopeUpcoming(Builder $query): Builder`): è lo stesso difetto della story `mirror-merge-corruption-php-recovery`, chiusa `done` ma tornata, perché il remoto `laraxot/theme_sixteen_fila5` ha ancora i file rotti e ogni mirror li riporta. Il tema **non è nell'autoload** della radice né in `packages.php`: il sito in esecuzione non carica queste classi, quindi non è un blocco del go-live ma un guasto latente per PHPStan, test e `dump-autoload`. **Attenzione:** `6cb55f0d^` non è una buona sorgente (3 dei 13 non compilano nemmeno lì, `Appointment.php` è identico) | riscritti in avanti dall'**ultima revisione che compila** (metodo della story precedente), file per file: `006ca426` (26 ott.) per 6, `1c4bda3a` (8 ott.) per 5, `bc1ec833` (7 ott.) per 2. Riapplicato il **gate SPID** `digitalIdentityRoutesEnabled` che la revisione vecchia non aveva (P0 del `production-hardening-p0`): `DigitalIdentityRoutesDisabledByDefaultTest` 2/2. Prova: `php -l` 0 rotti su 481; `AppointmentEnumsTest` 3/3; PHPStan sul tema **0 errori di parsing** (da 184). Guardia nuova: `tests/Unit/PhpSourcesCompileTest.php`, `php -l` su `app`, `routes`, `config`, `http`, `src`; prova inversa: reinserito un file rotto, il test diventa rosso con l'errore `Cannot use … already in use` che il solo parser non vede. Copia dei file rotti in `scratchpad/php_broken_backup/` | chiuso; **aperto**: correggere a monte il remoto, e mettere `php -l` prima di ogni mirror |
| L-06 | `Themes/Sixteen/tests/Unit/ComuneControllerTest.php` usava `RefreshDatabase` (vietato: dati sacri) con `Tests\TestCase`, che definisce `refreshDatabase(): void {}`: **fatale** alla costruzione della suite, quindi `pest Themes/Sixteen/tests/Unit` non partiva per intero; in più faceva `artisan migrate --database testing` nel `beforeEach` | MISURATO: `PHP Fatal error: Declaration of …RefreshDatabase::refreshDatabase() must be compatible with Tests\TestCase::refreshDatabase(): void` | tolti il trait e il `migrate`: `Tests\TestCase` usa già `DatabaseTransactions`. Il file si carica. **Non cancellato** (le regole vietano di eliminare test senza approvazione) | chiuso; vedi «Aperto» per i suoi 18 rossi |

**Lezione (L-05).** Una story marcata `done` non protegge da una regressione che arriva da un'altra parte (il remoto): serve una guardia
che si rompa quando il difetto ritorna. Quella di allora aveva ripristinato i file ma non aggiunto alcun test.

**Lezione (L-03).** Ho misurato prima la causa sbagliata: «la sitemap include una lingua se `content_blocks[lingua]` esiste»
sembrava confermata dalle 4 pagine, ma `domande-frequenti` è in sitemap in 4 lingue con un solo `it` nel file del modulo. La regola
vera sta in Cms e legge titolo **e** blocchi; il file che conta è quello del tenant attivo, non quello del modulo. Si legge
l'azione prima di descrivere il comportamento.

**Lezione (L-01).** Una cartella letterale in `pages/` non rompe solo se stessa: toglie al router CMS tutti gli slug fratelli.
Un 500 su una pagina può nascondere un 404 sulle sorelle.

## Difetti del secondo giro (L-07…L-14) e audit F

Stesso metodo: ogni riga ha causa verificata, correzione, **guardia** e **prova inversa** (rosso senza la correzione, verde con). Le sorgenti
ripristinate dal mirror vengono da `<commit>^` verificando che le righe coincidano con le statistiche del commit (`a50c38ec` era la revisione
sbagliata: 206 righe contro 249 cancellate).

| ID | Difetto | Causa verificata | Correzione e prova | Stato |
|---|---|---|---|---|
| L-07 | `#nav4` (menu) con `aria-hidden="true"` anche su desktop: 6 link focusabili dentro un nodo nascosto, axe `aria-hidden-focus` su 14 pagine (WCAG 4.1.2) | `resources/js/theme/header-mobile-nav.js` lo impostava a prescindere dal viewport; sopra 992 px il pannello è la barra sempre visibile | `syncPanelAria()`: `aria-hidden` solo sul drawer mobile e riallineato al cambio di viewport. Spec `tests/browser/header-nav-aria-hidden.spec.mjs` **3/3** (1440: assente; 390: `true`/`false`/`true`; resize 390→1440→390); con il manifest vecchio **rossa** | chiuso |
| L-08 | `npm run build` del tema **non partiva** (import mancanti) e il riepilogo del wizard dava **500** «View not found» a ogni utente loggato | il mirror `6cb55f0d` («.») ha cancellato file ancora importati: 5 JS (`components/{carousel,dropdown,mobile-menu,modal,motion-reveal}`), 9 CSS (`components/{filament-wizard-parity,filament-select-wizard-fix,header-footer-colors,cookiebar-tokens,civic-design-tokens,civic-design-components,fo-filament-form-shell,motion-reveal,design-comuni-shell-a11y}`) e `components/wizard/report-partials/images-preview.blade.php` (anteprime foto, DCP-182), incluso da `summary-sections.blade.php:26` | riscritti in avanti da `6cb55f0d^` (conteggi righe uguali alle statistiche). Gli altri file cancellati (`bootstrap-italia.js`, `camera-upload.js`, `svg/`, `bootstrap-italia-classes.css`, `civic-design-ticket-layer.css`, `design-comuni*.css`) **non sono referenziati** e restano cancellati. Build verde, manifest ricostruito. Guardia `tests/Unit/WizardIncludesResolveTest.php` (ogni `@include` del wizard, anche con prefisso `$variabile.`, punta a un file esistente; prefisso non risolvibile = rosso): **rossa** senza il partial | chiuso |
| L-09 | Barra cookie con **chiavi grezze** (`cookie-consent::texts.…`) e senza il rinvio a «Gestisci cookie» | il mirror `78c4ef9` (Gdpr) ha riportato un `GdprServiceProvider` vecchio (niente namespace lang `cookie-consent`, niente `prependNamespace` della vista, niente `InjectCookieBanner` nel gruppo `web`) e ha ridotto `alert_text_consent` in it/en/de/es | provider e 4 `texts.php` ripristinati da `78c4ef9^`. Guardia `Modules/Gdpr/tests/Unit/Providers/CookieConsentWiringTest.php` (3 test: ogni riga di `texts.php` si risolve via `trans()`, la vista del modulo ha la precedenza, il middleware è nel gruppo `web`): **3 rossi** con il provider regredito. Nota: Pest legge solo `laravel/tests/Pest.php`, quindi ogni file di test deve fare `uses(TestCase::class)` (il commento di `Modules/Gdpr/tests/Pest.php` che dice il contrario è sbagliato nelle esecuzioni dalla radice) | chiuso |
| L-10 | Home in tedesco: `aria-label` «Alle Neuigkeiten anzeigen» su un link che mostra «Alle anzeigen» (WCAG 2.5.3, comando vocale) | `view_all_aria` non conteneva `view_all_label` | «Alle anzeigen: Neuigkeiten» / «Alle anzeigen: Veranstaltungen» (tenant e modulo). Guardia in `ContentLocaleParityTest` (`contentParityAriaMissesVisibleLabel`, controlla che le etichette siano più di 7 per non passare a vuoto): rossa col testo vecchio | chiuso |
| L-11 | **Reset password**: `12345678` e `aaaaaaaa` accettate (la registrazione richiede maiuscole, minuscole, numeri, simboli) | `UserForm::getResetPasswordFormSchema()` e `getPasswordResetConfirmFormSchema()` avevano solo `minLength(8)` | `->rule(Password::default())` (la policy di `PasswordData`, che include `uncompromised`). Guardia `Modules/User/tests/Unit/Filament/Schemas/PasswordResetUsesPasswordPolicyTest.php` (2 schemi, rifiuta `12345678`/`aaaaaaaa`/`abc`, accetta una forte; `Http::fake()` per non dipendere da HIBP): **2 rossi** senza la regola | chiuso |
| L-12 | **403 e 419** davano la pagina nuda di Laravel in inglese («Page Expired», «Forbidden»), senza header, footer né lingua | `resources/views/errors/{403,419}.blade.php` generiche; DCP-151 aveva coperto solo il 404 | nuova vista `Modules/Fixcity/resources/views/errors/access.blade.php` (accesso + home, lingua della richiesta, mai il messaggio dell'eccezione), testi `error_pages.expired|forbidden|login|home` in it/en/de/es, gestore `HttpException` 403/419 in `bootstrap/app.php` con lo stesso filtro del 404 (estratto in una closure, nessun elenco duplicato); API, Livewire, JSON e back office restano standard. Guardia `Modules/Fixcity/tests/Feature/Pages/ThemedAccessErrorPagesTest.php` (8 test): **7 rossi** con la mappa degli stati svuotata (resta verde solo il caso API/JSON, giusto così); `ThemedNotFoundPageTest` 7/7 invariato | chiuso. Prova visiva sul dev: `POST /it|de/auth/logout` senza token dà un **419 vero** con titolo, header e footer del tema, in lingua, a 375 e 1440 px senza overflow e con i pulsanti a 48 px. Axe sulla pagina non eseguito |
| L-13 | FAQ, pratiche della segnalazione e trascrizione video: `aria-expanded="true"` su pulsanti `collapsed` con pannello chiuso (12 su 12 nelle FAQ), stato invertito fino al secondo clic; in più 12 icone con `href="…sprites.svg#"` vuoto (audit F, UX-01 e UX-07) | `content-page/sections/accordion.blade.php:24` (la nota in testa lo prescriveva «per la parity» col riferimento), `report-area/section-practices.blade.php:44`, `event-detail/design-comuni.blade.php:154`. Nessun test imponeva il `true` (`BootstrapItaliaComponentsTest` controlla solo che l'attributo ci sia) | `aria-expanded="false"` nei tre template, icona `it-expand` (presente nello sprite), nota in testa riscritta. Guardie: `tests/Unit/CollapsedButtonsStartCollapsedTest.php` (nessun pulsante `collapsed` con `true` nelle viste; **rossa** con il `true` reintrodotto) e spec `tests/browser/faq-accordion-aria-expanded.spec.mjs` (chiuso = `false`, clic = `true` + `.show`, secondo clic = `false`; **rossa** con 12 pulsanti sbagliati se si reintroduce) | chiuso |
| L-14 | Focus da tastiera sulle stelle di valutazione: anello arancione 2 px = **2,14:1** su bianco (minimo 3:1, WCAG 1.4.11) (audit F, UX-12) | MISURATO: il radio è 1×1 px, l'indicatore visibile è il `box-shadow` della label, scritto da `design-comuni/components.css` (copia minificata del riferimento) con `!important` | regola in `resources/css/app/20-dc-components.css` con `!important` e specificità maggiore: anello bianco + `#1a1a1a`. Rimisurato col browser reale: da `rgb(255,153,0) 2px` a `rgb(255,255,255) 2px, rgb(26,26,26) 5px`. Seconda prova della stessa spec: **rossa** col manifest precedente | chiuso |
| L-15 | Suite Sixteen Unit con **25 rossi** (baseline 26): 18 in `ComuneControllerTest` e 7 altrove | **Triage prima di toccare**. (a) `HeaderAreaPersonaleLinksContractTest` (3 test), `FrontofficeRoutesAndSearchSuggestionsTest`, `AuthLoginStyleContractTest`: puntavano a file spariti con "header v1 unico template" (`e4a7e412`) e col mirror `6cb55f0d` (`header/{authenticated,guest,user-dropdown}`, `sections/header/partials/{nav-primary,nav-secondary,personal-area-guest-parity}`, `sections/search-modal.blade.php`, `pages/auth-login.blade.php` ridotto a un alias di una riga). Verificato che **nessun codice vivo li richiama**: `header/v1.blade.php` include `language-switcher`, `user-dropdown` e `personal-area-login-cta`, tutti presenti, e il modal vivo (`search-modal/design-comuni`) è guidato dal CMS (`$d('suggestions')`). Quindi **non ho ripristinato nulla**: i test ora guardano i file vivi (consumer `v1.blade.php`, `$storedNavHref` → `FrontofficeUrl::fromStoredUrl`, blocco `pages/auth/login.blade.php`) e i divieti sulle chiavi legacy (`FrontofficeUrl::personalArea`, `ui::ui.profile`) valgono per i file vivi. (b) `VoltFragmentNamesAreUniqueTest`: **difetto vero**. Il mirror `6cb55f0d` ha aggiunto `pages/tests/pages-view-reference.blade.php` con `@volt('pages.view')`, lo stesso nome di `pages_old/pages/[slug]` e `pages_old1/pages/[slug]`: Volt scrive il frammento in `storage/framework/views/<md5 del solo nome>` e una compilazione completa mette per ultimo `pages_old`, quindi la pagina viva perde il frammento (`data-dc`) | (a) in `HeaderAreaPersonaleLinksContractTest` 2 test riscritti sul consumer vivo, 1 sostituito (le varianti legacy → v1 e partial vivi, con gli stessi divieti) e **1 tolto**: «legacy header user-dropdown usa named route Folio» leggeva `components/header/user-dropdown.blade.php` (file inesistente) e le sue asserzioni sul partial vivo sono già nel test «user-dropdown usa FrontofficeRoutes…» (il partial vivo non usa `route('notifications')` ma `FrontofficeRoutes::personalAreaNotifiche`); in `FrontofficeRoutesAndSearchSuggestionsTest` e `AuthLoginStyleContractTest` cambia solo il percorso letto. PHPStan zero nei 4 file (due `glob()` non Safe sostituiti da `Finder`). (b) nomi dei due file morti rinominati `pages-old.view` e `pages-old1.view` (stessa convenzione `pages-old.*` di `0b1a4486`, nessun file cancellato). Suite: **18 failed, 4 skipped, 432 passed**, tutti i rossi restanti in `ComuneControllerTest` (`RouteNotFoundException`, cluster morto: decisione se cancellarlo) | chiuso. Restano morti e referenziati solo da test: `app/Presentation/Search/FrontofficeSearchSuggestions.php` e `components/header-comune.blade.php` (nessun consumer vivo) |

**Lezione (L-13).** Un commento nel template che dice «replicato tale e quale per la parity» non è un requisito: prima di toccare si cerca se un test
lo impone (qui nessuno), poi si misura l'effetto per chi usa un lettore di schermo. Un difetto del riferimento copiato non diventa un contratto.

**Lezione (L-12).** Per la prova inversa su un file condiviso (`bootstrap/app.php`) ho lavorato su una copia di backup e l'ho rimessa con `cp` subito dopo la
prova, controllando `php -l` e il conteggio delle righe: è il metodo di DCP-151 («non sostituire il file vivo senza copia»). Il rischio resta con un altro agente
che scrive lo stesso file nello stesso minuto.

**Lezione (L-08/L-09).** I mirror «.» dell'altra macchina sono la fonte ricorrente di queste regressioni: cancellano file ancora importati e riportano provider
vecchi, e nessun test lo dice finché non si fa `npm run build` o si apre la pagina. Le tre guardie nuove (`WizardIncludesResolveTest`,
`CookieConsentWiringTest`, `PhpSourcesCompileTest`) rompono al ritorno del difetto; il remoto a monte è ancora nello stato sbagliato.

### Audit F (UI/UX, accessibilità, responsive, prestazioni): 4 high, 9 medium, 12 low

Rapporto dell'agente, ID `F-nn` rinominati `UX-nn` per non collidere con gli `F-nn` della sessione 85. Le cause segnalate si riproducono prima di correggere
(UX-12 l'ho riprodotta: la causa dell'agente, «focus ring arancione», era giusta ma l'origine era un `!important` nel CSS del riferimento, non nel tema).

| ID | Sev | Cosa | Stato |
|---|---|---|---|
| UX-01 | high | FAQ: `aria-expanded` invertito | **chiuso** (L-13) |
| UX-07 | medium | FAQ: 12 icone con frammento vuoto | **chiuso** (L-13) |
| UX-12 | medium | stelle: focus 2,14:1 | **chiuso** (L-14) |
| UX-02 | high | wizard `/tickets/create` loggato: **CLS 0,44 desktop, 0,49 mobile**. MISURATO da me a 390 px: due shift (0,184 a 0,7 s e 0,308 a 1,4 s). Il primo è la barra cookie in modalità `data-layout="flow"` (`position: static` in cima, 155 px, decisa dallo script `place()` di `Modules/Gdpr/resources/views/cookie-consent/index.blade.php` quando la barra fissa coprirebbe un controllo del primo schermo) che spinge giù header e main; su `/it` è `fixed` e non c'è salto. Il secondo è il contenuto del wizard nascosto con `x-cloak`/`hidden` fino all'idratazione (footer da 584 a 0) | **aperto**: è una scelta di progetto del modulo Gdpr (la barra in flusso evita di coprire i controlli, WCAG 2.4.11) più il rendering lato client del wizard; correggere vuol dire decidere `place()` prima del primo paint (script sincrono) e dare altezza minima/render server allo step attivo. Serve una story propria con la prova a 390 px |
| UX-03 | high | payload: CSS 3,4 MB (`app-*.css` 3,34 MB, 270 KB gzip), JS 1,47 MB (mappa Leaflet e asset Filament anche su `/auth/login`), 7 CSS bloccanti | **aperto**: purge, bundle per rotta, `theme-map` solo dove c'è una mappa |
| UX-04 | high (GDPR) | `www.gravatar.com` caricato prima del consenso (blog, dettaglio ticket, header loggato); l'hash md5 dell'email è nell'HTML | **aperto, decisione CMT-022**: proxy lato server o iniziali locali, oppure citarlo nell'informativa e nella CSP |
| UX-09 | medium (GDPR) | tile `*.tile.openstreetmap.org` prima di ogni scelta: la barra dice «solo cookie tecnici» senza citare i terzi | **aperto, decisione del titolare** |
| UX-05 | medium | «Demo» nella fascia slim dell'header (`config/local/fixcity/database/content/sections/header.json:27`) | **aperto**: serve il nome della regione dell'ente o togliere il blocco (anche D35 della parity) |
| UX-06 | medium | `forced-colors`: logo bianco su Canvas, `.btn` senza bordo (esiste già una regola in `20-dc-components.css`, DCP-291 FO-5-20, «da rimisurare») | **aperto**: va provato con Windows High Contrast reale, non solo con l'emulazione |
| UX-08 | medium | immagini senza `width/height`/`srcset`, PNG ingrandite, `map-placeholder.svg` da 612 KB nel blog, niente `loading="lazy"` in blog/eventi | aperto |
| UX-10 | medium | asset con `max-age=3600`, senza `ETag` né compressione (dev); produzione da verificare | aperto, server |
| UX-11 | medium | target sotto 24 px (`a.category` 21, «Leggi tutto» 21), testo sotto 14 px, pulsante cerca 36×36 | aperto: tocca il layout, da fare con screenshot |
| UX-13 | medium | 632 viste Sixteen cancellate da `483080dcac`, 26 nomi ancora citati dal codice (esempio `<x-banner>` nel Blog) | **aperto**: la guardia sui wizard (L-08) è un primo passo; serve lo stesso controllo per `@include`/`<x-…>` di tutto il tema |
| UX-14…UX-25 | low | `heading-order` del footer, landmark senza nome (`it-header-slim-right-zone`), `aria-label="breadcrumb"` in inglese, `role="group"` sul form del wizard, «Vai ai contenuti» che punta al breadcrumb, **`public_html/favicon.ico` da 0 byte**, `info.php.old` (con `phpinfo()`) e altri `.old` nel docroot, copy «pratiche»/«segnalazioni», refuso `title-snall-semi-bold` (che però è la classe del riferimento: non rinominare senza controllare il CSS) | aperti, elencati nel rapporto grezzo |

Non verificato dall'agente (e quindi non in questa story): tecnologie assistive reali e Windows High Contrast reale, mappe e avatar senza rete, wizard oltre lo
step 1 (scrive ticket nel DB), tempi reali (il dev ha Debugbar e carico alto), compressione e cache in produzione, lingue `en/de/es` (solo `it` auditato).

## Verifica

Aggiornamento a fine secondo giro (2026-11-11, macchina condivisa, dev `:8081`):

| Comando | Esito |
|---------|-------|
| `phpstan analyse` (config unica, senza `--level`) su `bootstrap/app.php`, `UserForm`, `GdprServiceProvider` e i 6 test nuovi o toccati | **0 errori** |
| `pint` sugli stessi file | passed |
| `pest-scratch-db.sh` su `CookieConsentWiringTest`, `PasswordResetUsesPasswordPolicyTest`, `ContentLocaleParityTest`, `ThemedAccessErrorPagesTest`, `ThemedNotFoundPageTest`, `CollapsedButtonsStartCollapsedTest`, `WizardIncludesResolveTest`, `PhpSourcesCompileTest` | **29 passed (332 asserzioni)** |
| Playwright `header-nav-aria-hidden.spec.mjs` + `faq-accordion-aria-expanded.spec.mjs` | 3/3 + 2/2; con il difetto reintrodotto rosse |
| `npm run build` in `Themes/Sixteen` | verde, manifest ricostruito (`app-DKQf7xRw.css` dopo L-14; un build successivo delle 21:45 UTC lo ha portato a `app-C5moBbs-.css`, servito da `/it` e con la regola di L-14 dentro: 1 occorrenza nel sorgente e nel CSS compilato) |
| `pest-scratch-db.sh Themes/Sixteen/tests/Unit` (suite completa, 73 s) | prima del triage L-15: 25 failed, 4 skipped, 426 passed. **Dopo: 18 failed, 4 skipped, 432 passed (2866 asserzioni)**; i 18 rossi sono tutti `ComuneControllerTest` (`RouteNotFoundException`, cluster morto). Baseline iniziale: 26 failed / 447 passed (il totale scende perché `ResolvePageHeadActionTest` è sparito con la migrazione della head a `cms::head`) |

Prima parte (primo giro), a lavori ancora in corso:

| Comando | Esito |
|---------|-------|
| `curl /sitemap.xml` + `grep` delle 4 pagine | it/en/de/es presenti; 2116 `<loc>` |
| `pest-scratch-db.sh Modules/Fixcity/tests/Unit/ContentLocaleParityTest.php` | 5 passed (211 asserzioni); con de/es tolti da `mappa-sito`: 3 failed |
| `pest-scratch-db.sh Themes/Sixteen/tests/Unit/NoSemanticFolioPageDirectoriesTest.php` + `DesignComuniIconSpriteIsDeployableTest.php` | 5 passed (14 asserzioni) |

Da fare: `php artisan view:cache`, PHPStan (`./vendor/bin/phpstan analyse Themes/Sixteen`, senza `--level`), Pint sui PHP
toccati, suite Pest completa del tema, specifiche `Themes/Sixteen/tests/browser`, `go-live-gate.py` (lo lancia la sessione 85 a
macchine libere). Nota: `bashscripts/tools/heavy-slot.sh`, citato nella memoria `pest-scratch-db-needs-config-cache-bypass`, non
esiste più (stessa sync di F-03); `pest-scratch-db.sh` funziona anche senza. (Aggiornamento: `heavy-slot.sh` è stato ripristinato, vedi F-09.)

## Difetti sessione 85 (sweep anonimo 4 lingue, sprite icone, deploy, gate)

Decisioni di questa sezione, alternative scartate e differenze rispetto all'area loggata: discussion [#95](https://github.com/laraxot/theme_sixteen_fila5/discussions/95) (le decisioni dell'area loggata sono nella [#94](https://github.com/laraxot/theme_sixteen_fila5/discussions/94), l'head nella [#93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93)). Story di dettaglio: [icon-sprite-deployability](icon-sprite-deployability.story.md) (F-01/F-02), [home-news-grid-specificity](home-news-grid-specificity.story.md) (F-06).

Sessione Claude `base-fixcity-fila5-85`, claim 2026-11-11 ~20:45, d'accordo con `-fe`: qui sono le misure dello sweep browser
anonimo (128 URL × 1440 e 375 px, `it/en/de/es`), lo sprite delle icone, `deploy.sh` e i gate di messa in produzione. L'area
loggata, B3 e B4 restano di `-fe`. Il filone `<head>` → `cms::head` è **solo documentazione**:
[story del Cms](../../../../Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md). Una prima story di questa sessione
(`front-office-production-audit.story.md`) duplicava questa: i suoi difetti sono qui sotto.

| ID | Difetto | Causa verificata | Correzione e prova | Stato |
|---|---|---|---|---|
| F-01 | `sprites.svg` rispondeva **404 su ogni pagina** (percorso diretto `/themes/Sixteen/design-comuni/…` e rotta `/{lingua}/assets/…`): sparivano le icone di header, footer, ricerca e menu utente, senza alcun errore visibile | lo sprite in `public/` era escluso **due volte** da `Themes/Sixteen/.gitignore`: la riga esplicita e `dist/` (riga 11), che esclude la cartella. `deploy.sh` non esegue il build del tema e serve `public/` com'è: un checkout pulito non aveva il file | tolta la riga; riaperti in `.gitignore` tutti i livelli fino al file (git non rientra in una cartella esclusa). Prova: `git check-ignore -q` exit **1** (non ignorato) e il file compare tra i non tracciati; su una copia con le sole regole di prima exit **0** | chiuso (il file va ancora committato: nessun commit senza richiesta) |
| F-02 | `deploy.sh` verificava solo `manifest.json` del tema: un deploy senza sprite andava online senza icone e senza errori | lettura di `deploy.sh` e di `prepare-static-assets.mjs` (scarica lo sprite da jsdelivr solo se manca) | `test -f` sullo sprite subito dopo quello del manifest, prima di `php artisan down` (il sito non entra in manutenzione per un deploy che poi si ferma). Test `Themes/Sixteen/tests/Unit/DesignComuniIconSpriteIsDeployableTest.php` 3/3; `ModulePublicAssetsLinksTest` (Xot) 3/3 | chiuso |
| F-03 | `bashscripts/tools/release/go-live-gate.py` e `tools/security/production-checklist.sh` **non esistevano più** (DCP-154, 176, 200, 231, 280 e 282 li citano come cancelli) | li ha cancellati il merge di sync `1af871d0c` del repo annidato `bashscripts` (2026-11-11 15:18, «adotta le cancellazioni dell'altro lato»); l'ultima versione buona è nel suo primo genitore `f7a39cc23`. Con loro erano spariti anche `tools/pest-scratch-db.sh` e `tools/compliance/lg-design-scan.py`, che il gate richiama | ripristinati i 4 file da `f7a39cc23` **solo dove mancavano** (nessuna sovrascrittura), identici al sorgente (`cmp`), sintassi valida; `go-live-gate.py --self-test` exit 0 (10 configurazioni sbagliate segnalate). Il gate contro il dev non è ancora stato misurato: sotto carico 40 ha superato i 540 s | ripristinato, **non committato**; il gate completo si lancia a macchine libere. **Decisione dell'utente da confermare su `pest-scratch-db.sh`**: la memoria `sync-commits-markers-and-adopts-other-machine-deletions-1af871d0c` (punto 3) lo dà per tolto di proposito il 2026-10-28 («non gira su Fixcity»); è stato rimesso perché i test Pest di questo audit lo usano per isolare il DB di sviluppo (righe «Verifica» sopra: 5 passed) e perché `go-live-gate.py` lo richiama nello stadio Pest. Se la decisione resta «tolto», va tolto di nuovo (file non tracciato, `cmp` identico a `f7a39cc23`) e il gate va lanciato con `--skip-pest`. Finché non committato, la sync del repo annidato (commit `.`) lo adotterebbe comunque: non lasciarlo a metà |
| F-04 | 8 database scratch residui di fixture precedenti (`scratch-auth-fixture.sh status`) | `status`: «nessuna fixture attiva, DB scratch residui: 8» | nessuna: sono DB, si ripuliscono solo con conferma dell'utente | aperto |
| F-05 | carico macchina 30-40 (altri agenti, ollama, ~70 processi Chrome): le misure di tempo di questo giro non sono affidabili | `uptime` | nessun giudizio sulle prestazioni da questo giro; la misura va rifatta a macchina libera | info |
| F-06 | Home, blocco «Novità»: a 1440 px **2 card per riga** con la terza sola sotto e metà larghezza vuota; a 800 px una sola per riga (UI) | il CSS compilato scopa Bootstrap con `body:has(.page-content[data-dc]) .row` (specificità 0,3,1) e batte le regole del blocco (`display:grid`, `padding:0`, `width:auto`), che non si applicano mai; il suo `gap: 1.5rem` invece sì e **si somma** al gutter `g-4`: 3×440 + 2×24 = 1368 px in una riga da 1320. Misurato con `getComputedStyle` (riga `display: flex`, colonna `padding: 0 12px`) | tolte da `blocks/home/news.blade.php` le due regole e il `gap`: il layout lo dicono le classi del markup (`row g-4`, `col-md-6 col-xl-4`). Spec `tests/browser/home-news-grid.spec.mjs`: **rossa** prima (1440: 2 invece di 3; 800: 1 invece di 2), **verde 3/3** dopo (3, 2 e 1 per riga a 1440, 800 e 375 px); verificato a occhio. Lezione scritta in `docs/architecture/css-scoping-rule.md` | chiuso |
| F-07 | Dettagli blog ed eventi in `en/de/es` (12 pagine misurate): corpo in italiano, **nessun `robots`**, canonical su sé stessi: indicizzabili come duplicati dell'italiano (SEO) e senza `lang="it"` sul testo (WCAG 3.1.2) | l'`<head>` di Sixteen mette `noindex` solo ai percorsi privati; `cms::head` calcola «tradotto» solo per i `Page` del CMS (`Head.php:67-68`), un dettaglio da modello ha `writtenLocales = null` e risulta tradotto: **uguale con o senza la migrazione**, non è una regressione di parità (nota nella [story del Cms](../../../../Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md)) | non corretto: è una decisione di prodotto (tradurre i contenuti, o far valutare «tradotto» anche ai dettagli da modello e dare `noindex`/`lang`) | **aperto, decide il PO** |
| F-08 | Home `/en`: nelle 3 card notizia il titolo è inglese e l'**estratto italiano** (la stessa card mescola due lingue); in `de/es` tutto il contenuto del catalogo è italiano | `Modules/Blog/database/seeders/Demo/DemoArticleCatalog.php`: `title` e `body` hanno `it`/`en`, `summary` è **una stringa sola** (`@return … summary: string`), e non esistono `de`/`es` | proposta: `summary` come `{it,en}` (e `de`/`es` se servono). **Non corretto e seed non rieseguito**: sono dati demo e il DB di sviluppo non si tocca senza richiesta; i contenuti reali del sito li scrive la redazione | aperto, bassa (dati demo) |
| F-09 | `bashscripts/tools/heavy-slot.sh` (limitatore `flock` dei comandi pesanti) sparito: l'ordine permanente degli agenti e `root-script-policy.md` lo indicano come obbligatorio, con carico 35 serve davvero | stessa sync `1af871d0c`; in quel repo il file era già stato cancellato e riaggiunto più volte (`c4451393a`, `3a5b6d7e3`, `f7a39cc23`): rimbalzo fra le due macchine | ripristinato da `f7a39cc23` (32 righe, solo dove mancava, `cmp` identico), `bash -n` OK, prova con un comando dentro lo slot exit 0 | ripristinato, **non committato**; potrebbe essere cancellato di nuovo dalla sync |

**Lezione (F-01).** La prima versione del test confrontava una riga del `.gitignore`: era verde mentre git ignorava ancora il file
(la riga era tolta, ma restava `dist/`). Il test ora chiede a git (`check-ignore -q`) e si rompe su una copia con le sole regole
vecchie. Un test che legge il file di configurazione invece di interrogare lo strumento che lo applica può dare falso verde.

**Lezione (F-03).** Un comando di storia che non trova nulla non prova che il file non sia mai esistito: avevo cercato con un
percorso relativo alla radice nel repo sbagliato. Il file era nel repo annidato, con percorso relativo a quello.

**Lezione (F-06).** «Le immagini mancano» era un'ipotesi sbagliata: nello screenshot le card avevano un buco in cima. La prova
(immagine portata in vista, attesa fino a 25 s) ha mostrato che l'immagine carica in 2,8 s: era il caricamento lazy sotto carico 35, non un
difetto. Il difetto vero era sotto, nel layout. Una cattura che sembra un bug va riprodotta prima di correggerla.

### Esito dello sweep anonimo (128 URL × 1440 e 375 px, `it/en/de/es`, dev `:8081`, 2026-11-11)

| Controllo | Esito |
|---|---|
| Stati HTTP | 120 × 200 e 8 × 404 voluti (pagina e ticket inesistenti, in 4 lingue, a tema, titolo tradotto); **0 × 5xx**, su entrambi i viewport |
| `<title>`, description, canonical, `<h1>` | 0 mancanti o duplicati nella stessa pagina; `<html lang>` sempre coerente con la lingua dell'URL. **Misurato con l'`<head>` inline, prima delle 21:13 UTC**: dopo il passaggio di `main.blade.php` a `<x-cms::head>` canonical e hreflang mancano sulle pagine `noindex` (vedi sotto, «Go-live gate sul dev» e D-7 nella [story del Cms](../../../../Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md)) |
| Immagini senza `alt`, chiavi di traduzione grezze, overflow orizzontale a 375 px | **0 / 0 / 0** |
| Percorsi privati da anonimo (`tickets/create`, `area-personale/*`) | redirect al login **nella stessa lingua**, nessun dato esposto |
| Errori di console e asset in 4xx | tutti spiegati: 33 (desktop) e 32 (mobile) pagine con lo sprite in 404, cioè F-01 **prima** della correzione, più gli 8 404 voluti; **altri: 0**. Dopo la correzione, 95 e 96 pagine consecutive con 0 asset in errore e 0 errori di console non-404 |
| Italiano nelle pagine non `it` | 33 pagine: contenuti editoriali (home, blog, eventi) → F-07 e F-08 |

### Go-live gate sul dev (`go-live-gate.py --base http://127.0.0.1:8081 --skip-pest`, 2026-11-11 ~21:20 UTC, tramite `heavy-slot.sh`)

Esito: **NON pubblicabile** — 11 controlli bloccanti falliti, 5 requisiti LG non soddisfatti, 2 avvisi, 16 superati su 34.
**Secondo giro (~21:45 UTC, dopo il rebuild del tema e i ripristini di `-fe`, carico sceso a 11): identico**, 0 controlli cambiati di esito e stessi dettagli
(`LG-03`/`LG-04` ancora 12 su 48); anche il diff di parità dell'head (128 URL) dà le stesse 4 voci. Quindi il rebuild non ha peggiorato né risolto nulla di
questo elenco, e `LG-03`/`LG-04` dipendono solo da D-7, non dal tema.

| Gruppo | Controlli | Lettura |
|---|---|---|
| Ambiente di destinazione | `ENV-01..06` FAIL (`APP_ENV=local`, `APP_DEBUG=true`, `DEBUGBAR_ENABLED=true`, `APP_URL=http://fixcity.local`, `MAIL_FROM_ADDRESS=noreply@fixcity.local`, `SESSION_SECURE_COOKIE` non impostato); `ENV-08` avviso (sendmail, recapito esterno non provato); `NET-01` FAIL (serve un'origine https) | **attesi sul dev**: il gate legge il `.env` del dev; vanno rilanciati sul `.env` di destinazione (DCP-154/155) |
| Repository | `REPO-02` FAIL: 94 `.md` con data o suffisso numerico nel nome (es. `validation-report-20260127-095021.md`); `REPO-01` PASS (0 marker di merge) | debito reale, DCP-201 |
| Contenuti dell'ente | `LEG-04` FAIL: 12 testi legali su 20 con l'avviso di contenuto incompleto (es. `de/privacy`, `de/note-legali`, `en/accessibilita`); `LG-02` FAIL: contatto del DPO assente in 40 combinazioni su 48 | dati/testi dell'ente (DCP-130, 162, 164) |
| Linee guida | `LG-06` data di ultimo aggiornamento 35/48, `LG-07` valutazione della pagina 40/48, `LG-08` licenza dei contenuti 41/48 FAIL | già tracciati (DCP-167, 169, 170) |
| **`LG-03`/`LG-04`** | canonical e hreflang mancanti in **12 combinazioni su 48** | **nuovo**: regressione dell'`<head>` migrato, non del dev; D-7 (decide il PO, **aperta**: causa `ResolveRobotsPolicyAction` + `Head`, proposta e alternativa in coda a `Modules/Cms/docs/stories/0024-head-sixteen-layout-migration.story.md`, requisito DCP-166 / Linee guida 4.3.9). `Modules/Cms/app` non si tocca finche' il PO non risponde |
| Pest | `LEG-01` FAIL «NON eseguita (--skip-pest): una guardia saltata non è verde» | volutamente saltato qui; va eseguito con `pest-scratch-db.sh` (vedi nota su F-03) |

Da chiudere, per responsabile: sviluppo 7, fornitore 7, titolare 2, ente (testi) 2, ente (dati) 1. Superati, tra gli altri: nessun marker di merge, nessun
file di debug nella radice web, `APP_KEY`, `SECURITY_HEADERS_ENABLED`, `SECURITY_CSP_MODE`, tenant, home 200 in 4 lingue, nessun dato di prova dell'ente nelle home,
nessuna risorsa di terze parti non dichiarata, `robots.txt`, `sitemap.xml`, link all'informativa su ogni pagina, meta description ovunque.
`security.txt` risponde 404 (avviso `SITE-04`, DCP-155).

Limiti dichiarati: solo utente anonimo (il loggato è di `-fe`); i tempi non valgono (F-05); lo sweep non giudica il design, per questo ho guardato gli
screenshot (home `it` a 1440 px, prima e dopo); axe non l'ho rilanciato io. Sul dev restano visibili la Debugbar e la chiamata `POST /_boost/browser-logs`
(`APP_DEBUG=true`): in produzione devono sparire, e lo verifica il controllo `ENV` del gate sul `.env` di destinazione (da lanciare a macchine libere).

## Documenti BMAD/ECC creati da questo audit (2026-11-12)

Richiesta dell'utente: «documenta tutto dentro le cartelle docs dentro i moduli e dentro i temi, crea tutti i documenti per bmad ed ecc (stories, brainstorming, planning)». Tutti portano il link alla discussion [#94](https://github.com/laraxot/theme_sixteen_fila5/discussions/94) nel campo `discussions`.

| Documento | Cosa raccoglie dell'audit | Stato |
|---|---|---|
| [DCP-447](dcp-447-tema-ricostruibile-e-guardie-contro-i-mirror.story.md) | L-05, L-08, L-15 (b): 13 PHP rotti, file importati cancellati, nome Volt doppio, con le 4 guardie | fatta; resta aperto il remoto a monte |
| [DCP-448](dcp-448-accessibilita-del-front-office-aria-faq-focus-e-menu.story.md) | L-07, L-13, L-14, L-10: menu, FAQ, focus delle stelle, `aria-label` tedesco | fatta |
| [DCP-449](product-stories-01.md) | UX-02: CLS del wizard (barra cookie in flusso, contenuto nascosto fino all'idratazione) | aperta |
| [DCP-450](product-stories-01.md) | UX-03, UX-10: peso di CSS e JS, cache | aperta |
| [DCP-451](product-stories-01.md) | UX-13: 26 nomi di viste ancora citati dopo `483080dcac` | aperta |
| [DCP-452](product-stories-02.md) | UX-05, UX-06, UX-08, UX-11, UX-14…25; DEC-71 («Demo»), DEC-72 (favicon e dati dell'ente) | aperta |
| [DCP-453](product-stories-02.md) | L-06, L-15: 18 rossi di `ComuneControllerTest`, `pages_old*`, `header-comune`, `FrontofficeSearchSuggestions`; DEC-70 | da decidere |
| [DCP-454 (Gdpr)](../../../../Modules/Gdpr/docs/stories/0019-dcp-454-terze-parti-prima-del-consenso-gravatar-e-openstreetmap.story.md) | UX-04, UX-09: Gravatar e tile OpenStreetMap prima del consenso; DEC-69 | da decidere |
| [Decisione: i test seguono i file vivi](../bmad/decisions/contract-tests-follow-live-files.md) | L-15 (a) | presa dalla sessione del triage, da rivedere |
| [Brainstorming](../bmad/ux-performance-consent-brainstorming.md) | domande, opzioni e rischi dei cinque filoni aperti | bozza |
| [Piano a onde](../plans/front-office-ux-performance-backlog-plan.md) | ordine proposto: decisioni, guardie, misure, modifiche | proposta |

I numeri delle story vengono dal registro DCP-200 (DEC-69…72) e dalla numerazione per ora di creazione del file. Le story DCP-455…457 del modulo Fixcity (gate, passo 1 del wizard) non sono di questo elenco.

## Terzo giro (2026-11-12): ospite e utente loggato con lo strumento versionato

Fase BMAD: **Test/Fix** (verifica reale, poi correzione, poi guardia). Sessione Claude, in parallelo alla passata Codex qui sotto: le due non si sovrappongono, questa misura i **difetti muti** (chiavi grezze, meta mancanti, 4xx/5xx) che un test sul sorgente non vede.

**Strumento:** `bashscripts/tools/visual/fo-sweep.mjs` (versionato, `--self-test`, solo GET). Ricava gli URL dalla `sitemap.xml` della base e apre ogni pagina a 1440 e 375 px; registra status, title/description/canonical/hreflang/robots, h1, alt, chiavi grezze, overflow orizzontale, asset in 4xx ed errori di console. Con `--state` usa la sessione dell'utente di prova isolato (`scratch-auth-fixture.sh`, DB scratch), mai l'utente reale.

| Base | URL distinti | Record (URL x viewport) | Anomalie prima | Dopo (riesecuzione mirata sulle pagine corrette) |
|---|---|---|---|---|
| ospite, dev `:8081` | 140 | 280 | 15: 7 chiavi grezze su `/{lang}/tickets/track`, 1 x 500 e 7 marcatori `\|---LINE:n---\|` | `/tickets/track` in 4 lingue: 0 chiavi grezze; 2 x 429 sul freno anti-abuso (vedi sotto) |
| loggato, fixture `:8091` | 116 | 232 | 14: 5 chiavi grezze su `/{lang}/tickets/track`, 8 x `description` assente su `/{lang}/tickets/create`, 1 x 429 | 0 su `track` e su `create` |

### Difetti trovati e corretti

| Id | Difetto (MISURATO) | Causa | Correzione | Guardia |
|---|---|---|---|---|
| T-01 | `/{lang}/tickets/track` mostra le chiavi grezze `fixcity::ticket.track.my_tickets_title` e altre sei, **in tutte e quattro le lingue**, a ospite e a loggato | la vista `components/pages/ticket-track.blade.php` (lavoro in corso dell'altra sessione) cita 7 chiavi che nessun file lang definiva: `login_hint`, `login_link`, `my_tickets_title`, `my_tickets_intro`, `my_tickets_empty`, `my_tickets_sent_on`, `my_tickets_all` | 7 chiavi aggiunte in `Modules/Fixcity/lang/{it,de,es}/ticket.php` e `en/ticket_track.php` (additive, dopo `not_found_help`) | `Themes/Sixteen/tests/Unit/FixcityTranslationKeysCitedByViewsExistTest.php`: ogni chiave letterale `fixcity::` citata dalle viste esiste in it/en/de/es (`hasForLocale`, senza fallback); i prefissi dinamici sono esclusi. **Prova inversa:** tolta `my_tickets_title` da `de`, rosso con chiave e `file:riga`; ripristinata, verde (5/5) |
| T-02 | da loggato `/{lang}/tickets/create` non ha `<meta name="description">` (8 record su 8) | `tickets/create.json` non aveva il campo `description` localizzato, a differenza di `track.json` | `description` it/en/de/es aggiunta alle **tre** copie del JSON (tenant `config/local/fixcity/.../tickets/create.json`, `Modules/Fixcity/config/database/content/pages/tickets.create.json` e `.../tickets/create.json`) | `TicketCreatePageMiddlewareGuardTest` controllava solo 2 copie su 3 pur dicendo «three copies»: ora le controlla tutte e 3. **Prova inversa:** testo guastato nella terza copia, rosso; ripristinata, verde |
| T-03 | 1 x 500 e 7 marcatori `\|---LINE:n---\|` su pagine che il codice non ha rotto | file compilati in `storage/framework/views` lasciati da un 500 e un `view:clear` di un'altra sessione a metà richiesta (stessa famiglia di DCP-377) | rimossi i 2 file toccati, rigenerati da soli; niente `view:clear` generale | nessuna: e' una gara fra sessioni, non un difetto del sito. Regola nel how-to |

**Non e' un difetto:** `/{lang}/tickets/track` risponde 429 se lo sweep apre 4 lingue x 2 viewport in pochi secondi dallo stesso IP (freno `throttle` di DCP-149/150, voluto). Una pagina in 429 **non e' stata misurata**: lo sweep la segnala come tale (`status 429: freno anti-abuso, pagina NON misurata`), non la dichiara buona. Ripetuta a freno scaduto: 200, nessuna chiave grezza, link «Inicia sesión» tradotto.

**Misura che non ho preso:** nessuna misura di tempo, la macchina era a carico 27-49 (F-05). `ComuneControllerTest` (18 rossi) resta la linea di base nota, non toccata da questo giro.

## Evidenza corrente — passata Codex 2026-11-12

Questa sezione sostituisce ogni risultato storico non riconvalidato. Graphify è stato interrogato prima dell'esplorazione del codice; le pagine Hindsight archiviate sono state verificate contro l'albero corrente.

| Gate | Evidenza | Esito |
|---|---|---|
| Bootstrap | `composer check-platform-reqs`, `php artisan --version`, `route:list --json`, `view:cache` da `laravel/` | pass; PHP 8.4.27, Laravel 13.42.0 |
| Asset tema | `npm run build` da `laravel/Themes/Sixteen` | pass; Vite 8.3.4 |
| Suite Sixteen Unit+Feature | Pest Unit + Feature | **197 failed, 6 skipped, 494 passed, 3539 assertions**; non verde |
| Routing | `folio:list --json` + HTTP su `127.0.0.1:8081` | Folio registra `tickets/create`, `tickets/track` e `area-personale/*`; HTTP guest verificato: home, track, privacy, cookie-policy, ricerca e mappa-sito 200; create e area-personale redirigono al login localizzato. Flussi autenticati e provider reali restano aperti |
| Identità digitale | test sicurezza mirato + route gate | callback SPID/CIE fail-closed senza certificato/JWKS trusted; route disabilitate di default |
| Browser | `a11y-axe.spec.mjs`, guest, 375/768/1440, server `127.0.0.1:8081` | prima passata **23 pass, 12 skip auth, 1 fail** per 429 transitorio sul throttle intenzionale `10/min`; ripetizione isolata di `/it/tickets/track` a 375: pass, 0 violazioni. Fixture autenticata e screenshot non eseguiti |

### Correzioni di questa passata

- I blocchi riusabili di breadcrumb, hero, dettaglio news e conferma segnalazione non emettono più `href="#"` quando manca un URL CMS; i CTA senza destinazione vengono omessi e non vengono inventati valori demo di email, ricevuta o servizi.
- Il CSS del blocco blog è scoped a `.sixteen-blog-index`, non a `main[data-page="lista-risorse"]`, quindi resta riusabile fuori da una pagina specifica.
- I callback SPID/CIE verificano firma trusted e i `return_url` restano sulla stessa origine; sono stati aggiunti test fail-closed.

### Decisione di rilascio

Stato: **NON PRODUCTION READY**. Restano aperti suite rossa, fixture autenticata, screenshot/manual UX, gate dell'ambiente target e verifica di provider/certificati reali.

## Quarta passata — parity responsive header/footer (2026-11-12)

Scope: Sixteen rispetto al markup Design Comuni, a 375/768/1440 px, con utente ospite e stato autenticato rappresentato dal contratto del tema.

- Il caricamento isolato dei JSON CMS durante i test ora si inizializza lazily da `config/<tenant>/database/content`, senza scrivere mai nei contenuti versionati. Questo evita che `x-section` venga verificato senza i blocchi reali di header/footer.
- Il test browser del tracking ora limita il submit al form `.dc-ticket-track__form`; prima selezionava anche i submit della ricerca globale e produceva un falso fallimento.
- Verifica Pest mirata: **21 pass, 218 assertions** (`FooterV1DesignComuniStructureTest`, `HeaderSlimBarContractTest`).
- Verifica browser tracking: **2 pass**, incluse larghezze 320/390/575/576/768/1440 e contrasto a 375/1280. Il `429` multilingua resta il rate limit intenzionale `10/min`, non un difetto responsive.

Resta non certificabile il go-live complessivo: la suite Sixteen completa e i flussi autenticati reali devono ancora essere verdi e il gate va eseguito sull'ambiente di destinazione.

### Evidenza aggiuntiva Codex: parity visiva e responsive

La fixture isolata è stata avviata su `127.0.0.1:8092` con database scratch e storage separato; il login UI reale ha prodotto una
sessione Playwright autenticata. Le pagine del wizard (passo 1, dati/mappa e riepilogo) e dell'area personale (pratiche, seguite,
notifiche, impostazioni) hanno superato axe WCAG 2.1 AA a **375, 768 e 1440 px**: **21/21 pass**, 0 violazioni bloccanti.

Il controllo DOM/screenshot su home ospite e autenticata ha misurato, a tutte le tre larghezze, `scrollWidth === clientWidth` (overflow
orizzontale 0), header e footer presenti, e asset CSS del tema caricati dal manifest Vite. Il menu mobile si apre entro il viewport e
chiude con `Escape`; il menu utente autenticato resta entro il viewport a 375, 768 e 1440 px. Le immagini di controllo sono state
salvate fuori dal repository in `/tmp/fixcity-{guest,auth}-{375,768,1440}.png`.

Durante il controllo è emerso un drift di contratto: «I miei servizi» usava `FrontofficeRoutes::servicesIndex()` mentre il riferimento
Design Comuni e le guardie del tema richiedono la named Folio route `services.categories`. Il partial vivo
`components/sections/header/partials/user-dropdown.blade.php` è stato riallineato alla route canonica; le guardie
`HeaderAreaPersonaleLinksContractTest` e `HeaderV1SlimDropdownContractTest` ora sono **17/17 pass**.

La parità non equivale ancora a certificazione di produzione: restano la suite completa rossa (fallimenti storici da triagiare), il
go-live gate sull'ambiente target, i provider SPID/CIE reali e le prove con tecnologie assistive/rete degradata.

## Quinta passata — parita' chrome e fix /area-personale/servizi (2026-11-19)

Scope: verifica parita' Sixteen ↔ Design Comuni (header/footer/CSS) e responsive 375/768/1440,
piu' chiusura dei 404 residui trovati dal crawl.

### Esiti della verifica

- **Chrome identico su tutte le pagine**: misura DOM computata su 19 URL (home, blog, eventi,
  ticket, track, create, confirmation, privacy, FAQ, ricerca, servizi, lista-categorie,
  mappa-sito, login, register, 404, area personale) — header 222px / Titillium Web / 17 link
  e footer 547px / 17 link ovunque, `data-dc` presente anche sulle pagine `layout: app`
  (ricerca, track, mappa-sito, lista-categorie): nessuna divergenza visiva del chrome.
- **Nessun overflow orizzontale** a 375/768/1440 su 18 screenshot (`scratchpad/fo-audit/shots.js`).
- **Flussi interattivi verdi**: login ok/ko, wizard creazione segnalazione (23 step),
  API tickets/list e geojson 200, track page con input.

### Fix applicato

- **`/it/area-personale/servizi` 404 → 200**: mancava la pagina CMS `area-personale.servizi`
  (le 4 sorelle ce l'hanno). La catch-all `[container0]/[slug0]` del tema risolve via
  `ResolvePageAction` e abortiva 404 prima del blade Volt legacy in `Modules/User`.
  Creato `config/local/fixcity/database/content/pages/area-personale/servizi.json`
  (`design-comuni`, `auth`, it/en/de/es, blocco `content-page` + `cards-simple`).
  Story: `Modules/User/docs/stories/area-personale-servizi-cms-page.story.md`.
  Verifiche: guest 302→login (it/en), auth 200 con H1 "I miei servizi",
  `view:cache` ok, `PersonalAreaPagesTest` 34/34.

### Restano 404 legittimi (rotta non piu' esistente / pagine di test)

`/it/learn`, `/it/genesis/*`, `/it/mobile*`, `/it/prova`, `/it/artisan-commands-manager`,
`/it/dashboard`, `/it/profile/edit`, `/it/notifications`, `/it/errors/password-expired`,
`/it/segnalazione-dettaglio` — nessun link pubblico li raggiunge; sono pagine legacy o di
test non collegate. Nessuna azione: nessun soft-404, il 404 e' genuino.

## Pagina sfuggita: `/it/auth/verify` (2026-11-12)

Segnalata dall'utente: la pagina non e' coerente con Design Comuni. **Causa dell'omissione (MISURATA, non dedotta):**

- La pagina e' del modulo User (`Modules/User/resources/views/pages/auth/verify.blade.php`), non ha override in `Themes/Sixteen/.../pages/auth/` (li' ci sono solo `login`, `register`, `logout`, `password/reset`) e usa `<x-layouts.main>` con markup Tailwind/Breeze (`sm:max-w-md`, `dark:`), senza componenti Design Comuni.
- `middleware(['auth', 'throttle:6,1'])`: da ospite risponde **302 a `/it/auth/login`**, quindi lo sweep da ospite misurava il login, mai la verifica.
- Non e' nella `sitemap.xml` (0 voci `/auth/`) e la lista fissa di `fo-sweep.mjs` aveva solo `/auth/login` e `/auth/register`: il tool puo' vedere solo cio' che gli si elenca, e la coerenza visiva con DC **non e' una sua misura** (DCP-455: strumenti di parita' cancellati).
- Lo sweep verificava assenza di difetti tecnici (chiavi grezze, overflow, asset 4xx, axe), non l'uso del layout giusto.

**Rimedio gia' applicato:** `fo-sweep.mjs` ora include `/auth/verify`, `/auth/password/reset`, `/auth/password/confirm`, `/profile/edit`, `/dashboard`.

**Altre pagine sospette (inventario per grep, NON ancora aperte nel browser):** pagine Folio dei moduli senza override in Sixteen con markup Tailwind e senza componenti DC: `User/auth/verify`, `User/auth/password/confirm`, `User/dashboard/index`, `User/profile/edit`, `User/learn/index`, `User/genesis/about`, `User/genesis/power-ups`, `Fixcity/prova`. Da verificare quali sono raggiungibili e con quale utente; **un 404 o un'incoerenza non si ripara con un file in `Themes/Sixteen/.../pages`** (regola del tema, solo `auth/` e' ammessa): si porta la vista del modulo ai componenti DC o si decide con DEC-70.
**Aperto:** correggere `verify` (e `password/confirm`) e rilanciare lo sweep da loggato; poi giro visivo delle altre sette.


---

## Fonte: `docs/stories/0029-dcp-449-salto-di-layout-del-wizard-tickets-create.story.md`

---
id: dcp-449
title: "DCP-449: salto di layout del wizard /tickets/create (CLS 0,44 desktop, 0,49 mobile): barra cookie in flusso e contenuto nascosto fino all'idratazione"
type: story
status: open
module: Sixteen
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, sixteen, wizard, cls, cookie, gdpr, performance, ux, tickets]
qmd: "salto di layout wizard tickets create CLS 0,44 0,49 barra cookie data-layout flow place() x-cloak idratazione 155 px footer 584 a 0 WCAG 2.4.11"
related:
  - ./0028-front-office-production-readiness-audit.story.md
  - ./0030-dcp-450-peso-e-cache-degli-asset-del-tema.story.md
  - ../../../../Modules/Gdpr/docs/stories/0018-dcp-445-guardia-del-cablaggio-del-banner-cookie.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-457-guardia-e-misure-del-primo-livello-informativa-passo-1.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/101"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94", "https://github.com/laraxot/theme_sixteen_fila5/discussions/110"]
---

# DCP-449: salto di layout del wizard `/tickets/create`

Status: **aperta** (2026-11-12). Fase BMAD: Analysis fatta (audit UX-02, riprodotto a 390 px); Solution da decidere perché la causa sta in due moduli. Nessuna modifica fatta.

## Cosa si misura (audit, 2026-11-11, dev `:8081`, da loggato)

CLS **0,44 desktop, 0,49 mobile** (soglia «buono» ≤ 0,1, proposta di riferimento non ancora adottata dal progetto). Misurato da me a 390 px: due shift.

| Shift | Causa verificata |
|---|---|
| 0,184 a 0,7 s | la barra cookie passa in modalità `data-layout="flow"` (`position: static` in cima, 155 px) decisa dallo script `place()` di `Modules/Gdpr/resources/views/cookie-consent/index.blade.php` quando la barra fissa coprirebbe un controllo del primo schermo: spinge giù header e main. Su `/it` è `fixed` e non c'è salto |
| 0,308 a 1,4 s | il contenuto del wizard è nascosto con `x-cloak`/`hidden` fino all'idratazione (il footer passa da 584 a 0) |

## Osservazione aggiunta (DCP-457, misure «in lavorazione» di un'altra sessione, da rifare al «pronto»)

Sul passo 1 la barra cookie sposta il contenuto di circa 150 px; a 375 px in de/es la casella di consenso e «Avanti» restano sotto la piega, in it/en solo dopo aver chiuso la barra. Non è un secondo difetto: è lo stesso salto visto da chi deve premere «Avanti».

## Perché non l'ho corretto

La barra in flusso è una **scelta di progetto del modulo Gdpr** (evita di coprire i controlli, WCAG 2.4.11), e il rendering del wizard è lato client. Correggere vuol dire toccare due moduli
e decidere un comportamento: non è un fix da una riga.

## Opzioni

| Opzione | Cosa cambia | Rischio |
|---|---|---|
| (a) Decidere `place()` **prima del primo paint** (script sincrono in `<head>`/inizio body) e dare altezza minima o render server allo step attivo | niente salto della barra né del wizard | tocca Gdpr e il wizard; lo script sincrono ritarda il primo paint di pochissimo |
| (b) Barra sempre `fixed` con spazio riservato (`scroll-padding`/padding in fondo) | niente salto, nessuna decisione al caricamento | può coprire un controllo (2.4.11): serve la prova col browser |
| (c) Accettare il salto, ridurlo (altezza fissa del segnaposto) | nessun lavoro grosso | il CLS resta alto: non risolve |

Proposta: (a), con prova a 390 px prima e dopo. Non è una decisione mia: tocca il comportamento del banner (DCP-445 ne ha messo la guardia).

## Criteri di accettazione (quando si lavora)

- [ ] Decisione scritta (a/b/c) nel registro DCP-200 e nella story di Gdpr.
- [ ] CLS rimisurato a 390 e 1440 px, **a macchina libera** (le misure di tempo di un giro con carico 30-40 non valgono, F-05): confronto prima/dopo con la stessa tecnica.
- [ ] Nessun controllo del primo schermo coperto dalla barra (2.4.11).
- [ ] Checkbox e «Avanti» del passo 1 raggiungibili senza scorrere a 375 px, oppure scorrimento accettato per iscritto (vedi DCP-457).
- [ ] Una spec Playwright che fallisce se il CLS del wizard supera la soglia scelta.

## Verifica

Nessuna correzione in questa story; le cifre sono quelle dell'audit dell'11 novembre.


---

## Fonte: `docs/stories/0030-dcp-450-peso-e-cache-degli-asset-del-tema.story.md`

---
id: dcp-450
title: "DCP-450: peso e cache degli asset del tema (CSS 3,34 MB, JS 1,47 MB anche sul login, max-age 3600)"
type: story
status: open
module: Sixteen
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, sixteen, performance, css, js, leaflet, cache, vite, asset]
qmd: "peso asset tema app css 3,34 MB 270 KB gzip js 1,47 MB leaflet filament auth login 7 css bloccanti max-age 3600 ETag compressione UX-03 UX-10"
related:
  - ./0028-front-office-production-readiness-audit.story.md
  - ./0029-dcp-449-salto-di-layout-del-wizard-tickets-create.story.md
  - ./0032-dcp-452-residui-di-ux-accessibilita-e-messa-in-produzione-del-tema.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/102"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94"]
---

# DCP-450: peso e cache degli asset del tema

Status: **aperta** (2026-11-12). Fase BMAD: Analysis (audit UX-03 e UX-10); Solution da progettare. Nessuna modifica fatta.

## Cosa si misura (audit, 2026-11-11)

| Voce | Misura |
|---|---|
| CSS | `app-*.css` 3,34 MB (**270 KB** gzip); CSS totale 3,4 MB; **7 CSS bloccanti** |
| JS | 1,47 MB, con la mappa Leaflet e gli asset Filament caricati **anche su `/auth/login`** |
| Cache (dev) | `max-age=3600`, senza `ETag` né compressione |

**Come leggere i numeri.** Sono del dev con Debugbar e carico macchina 30-40: i **tempi** non valgono (F-05), i **byte** sì. La cache e la compressione del dev dicono poco di ciò che farà il server di produzione (UX-10 è «aperto, server»): va misurato sul server vero.

## Perché non l'ho corretto

Ridurre il bundle vuol dire scegliere cosa togliere (purge del CSS, bundle per rotta, `theme-map` solo dove c'è una mappa) e un tema che oggi si ricostruisce con un build delicato (vedi DCP-447: il build era rotto da import mancanti). Un purge sbagliato rompe pagine in silenzio, con classi che spariscono solo in alcune pagine.
Serve prima una rete di sicurezza (confronto visivo o spec delle pagine chiave), poi il taglio.

## Proposta (non decisione)

1. Misurare a macchina libera e su un build di produzione: byte per rotta (home, login, wizard, blog), non solo il totale.
2. Separare i bundle: la mappa Leaflet solo nelle pagine con mappa; gli asset Filament fuori dal login pubblico.
3. Purge del CSS con verifica su un elenco di pagine; confrontare gli screenshot prima e dopo.
4. Cache: `max-age` lungo e `immutable` per i file con hash nel nome (il manifest Vite li ha già), compressione lato server; verifica con `curl -I` sul server di destinazione (go-live gate, DCP-154).

Obiettivi numerici: **solo una proposta di lavoro** (nessun valore è stato deciso dal PO); da fissare quando si ha la misura di produzione.

## Criteri di accettazione (quando si lavora)

- [ ] Misura di partenza per rotta su build di produzione e macchina libera, scritta qui.
- [ ] Obiettivo concordato (CSS, JS, richieste bloccanti) nel registro DCP-200.
- [ ] `/auth/login` senza Leaflet né asset Filament.
- [ ] Header di cache e compressione verificati sul server di destinazione.
- [ ] Nessuna regressione visiva sulle pagine chiave (screenshot prima/dopo) e `npm run build` verde.

## Verifica

Nessuna correzione in questa story; le cifre sono quelle dell'audit.


---

## Fonte: `docs/stories/0031-dcp-451-guardia-sui-riferimenti-a-viste-cancellate.story.md`

---
id: dcp-451
title: "DCP-451: guardia sui riferimenti a viste cancellate (632 viste tolte da 483080dcac, 26 nomi ancora citati)"
type: story
status: open
module: Sixteen
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, sixteen, guardia, viste, blade, include, componenti, mirror, regressione]
qmd: "guardia riferimenti viste cancellate 483080dcac 632 viste 26 nomi x-banner include extends view componenti anonimi UX-13 PartsIncludesResolveTest WizardIncludesResolveTest"
related:
  - ./0028-front-office-production-readiness-audit.story.md
  - ./dcp-447-tema-ricostruibile-e-guardie-contro-i-mirror.story.md
  - ./0033-dcp-453-ritiro-del-codice-morto-del-tema-decisione.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/103"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94"]
---

# DCP-451: guardia sui riferimenti a viste cancellate

Status: **aperta** (2026-11-12). Fase BMAD: Analysis (audit UX-13); Solution proposta, non scritta. Nessuna modifica fatta.

## Perché esiste

Il commit `483080dcac` ha cancellato **632 viste Sixteen**; il rapporto dell'audit dice che **26 nomi sono ancora citati dal codice** (esempio `<x-banner>` nel Blog). Una vista mancante non rompe né il build né i test che non la rendono:
la pagina va in 500 solo quando qualcuno la apre (è successo con `/it/tickets`, `/it/auth/login`, `/it/domande-frequenti` dopo `6cb55f0d`). Il numero 26 è del rapporto dell'11 novembre: **non l'ho rimisurato oggi**.

## Cosa copre già (e cosa no)

| Guardia esistente | Copre | Non copre |
|---|---|---|
| `tests/Unit/WizardIncludesResolveTest.php` | ogni `@include` del wizard, anche con prefisso `$variabile.` | il resto del tema |
| `tests/Unit/PartsIncludesResolveTest.php` | `@include($var.'.nome')` con `$var` assegnata a `pub_theme::cartella` (la variabile si cerca nel file, poi nelle antenate) | include con nome intero, `@extends`, `view()`, componenti `<x-…>`, `@livewire`, include col nome composto a runtime |

## Proposta

Estendere **la stessa tecnica** (scansione dei `.blade.php` e controllo che il bersaglio esista) invece di scriverne una nuova: ponytail, riuso del test esistente.

1. `@include('ns::cartella.nome')`, `@extends`, `@component`, `view('…')` con stringa letterale → il file deve esistere nel tema o nel modulo del namespace.
2. `<x-nome>` → una vista anonima in `resources/views/components/` del tema o dei moduli, o una classe componente registrata.
3. I nomi composti a runtime non si risolvono: restano fuori dalla guardia e vanno dichiarati (come fa già `PartsIncludesResolveTest`), oppure si provano con la scansione HTTP delle pagine chiave.
4. Prima di accendere la guardia si **misura** la lista dei 26 (o dei nomi veri di oggi): quelli reali si correggono o si ritirano con DCP-453; i falsi positivi si escludono con una lista scritta e motivata, non con un `skip` generico.

Attenzione ai falsi positivi: un componente può stare in un altro modulo o essere registrato dal provider; la risoluzione va fatta con i namespace reali, non con il solo percorso del tema.

## Criteri di accettazione (quando si lavora)

- [ ] Elenco misurato dei riferimenti pendenti (comando e data nella story).
- [ ] Guardia nel tema (`Themes/Sixteen/tests/Unit/`) con `uses(TestCase::class)` quando serve l'app, ed **eventuale** estensione dei test esistenti invece di un duplicato.
- [ ] **Prova inversa**: citare una vista inesistente → rosso; toglierla → verde.
- [ ] Ogni riferimento pendente corretto, ritirato (DCP-453) o escluso con motivo scritto.
- [ ] PHPStan zero e Pint sui file toccati; nessun `RefreshDatabase`.

## Verifica

Nessuna correzione in questa story. Esistenza dei due test già in tema controllata il 2026-11-12.
