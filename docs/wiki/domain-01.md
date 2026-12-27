# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-INDEX.md`

---
title: "Sixteen theme documentation index"
type: index
theme: Sixteen
created: 2026-09-27
updated: 2026-11-26
qmd: "sixteen theme design comuni folio volt accessibility documentation index"
status: active
tags: [docs, sixteen]
---

# Sixteen — indice canonico

Sixteen è il tema web/PWA pubblico di FixCity: è il proprietario della resa
Design Comuni, del markup e dei componenti visuali. Le pagine sono Folio +
Blade/Volt e le Actions di dominio appartengono al modulo owner. Per regola non
deve avere controller o rotte proprie, ma il codice le contiene ancora: 5
controller in `app/Http/Controllers/`, `routes/web.php` e `routes/auth.php`
(verificato 2026-10-14). A runtime non risultano registrate: `php artisan
route:list` non ha `comune/*`, `auth/spid` ne' `auth/cie`. Stato e conteggi in
[README.md](domain-01.md).

Questo file è l'indice operativo unico. Stato reale degli altri indici (verificato
2026-10-14): `00-index.old.md`, `documentation-index.old.md` e
`index.historical-bmad.old.md` sono storici (suffisso `.old`); `INDEX.md` (la
mappa delle sottocartelle, DCP-112) è stato rimosso da git (commit
`52268d5b`): per le cartelle usa la tabella "Classificazione delle cartelle" qui
sotto. `index.md` è l'indice BMAD/QMD più vecchio (router storico) e
`master-documentation.md` è un resoconto del 2026-04-01, entrambi senza suffisso
`.old`; restano anche `00-INDEX.md.tmp` (residuo del 2026-09-24),
`00-homepage-replication-index.md`, `design-comuni-replication-index.md`,
`replikate-master-index.md` e `SCRIPTS_INDEX.md`. Non usarli per decidere una
nuova struttura.

## Riorganizzazione docs 2026-10-13

- `build/` — tutti i 14 documenti Vite/build (erano sparsi alla root come
  `vite-*.md`/`VITE_*.md`); `build/INDEX.md` non esiste: ordine di lettura da
  [vite-configuration-guide.md](build/vite-configuration-guide.md);
- `visual-parity/` — struttura consolidata: `reports/`, `screenshots/pages/`
  (evidenza per pagina), `screenshots/legacy/` (evidenza storica),
  `scripts/` (bug del path annidato `scripts/docs/visual-parity/scripts/`
  eliminato);
- `visual-parity-screenshots/` accorpato in `visual-parity/screenshots/pages/`;
- `visual-comparison/` resta evidence storica cross-referenziata.

## Classificazione delle cartelle (file presenti il 2026-10-14)

| Ruolo | Cartelle (n. file) |

## Struttura docs/ (consolidata 2026-11-26, issue #119)

`docs/` e' stato consolidato a **100 file `.md`** (era ~1452). Tutto il materiale
storico — report di fase, audit, confronti HTML/body, specifiche pagina,
prompt di coordinamento, llm-wiki completa, decision-log, analisi — e' in
**[../archive/docs-legacy/](../archive/docs-legacy/README.md)** (sola lettura,
indice al suo interno). Le regole per i nuovi documenti non cambiano: nomi
lowercase-kebab, niente date/timestamp nel nome, niente suffissi `-1`/`-2`.

### Cosa resta in `docs/`

| Percorso | Contenuto |
|---|---|
| `README.md`, `00-INDEX.md` (questo file), `readme-en.md` | Indici e identita' del tema |
| `page-directory-structure.md` | Regola canonica delle pagine Folio (riferenziata dai test arch) |
| `data-attribute-rule.md` | Regola `data-*` di parita' col riferimento Design Comuni (guardata da `DataAttributeParityContractTest`) |
| `html-parity-body-policy.md` | Policy del body per la parita' HTML (riferimento in `layouts/app.blade.php`) |
| `decision-log.md` | Registro delle decisioni del tema |
| `adr/` | Architecture Decision Record del tema (4 ADR + indice) |
| `contracts/` | Contratti delle Action del tema (5 contratti + indice) |
| `rules/` | Regole operative (body senza classi, no inline JS, componenti riusabili, architettura test/pagine) |
| `architecture/` | Architettura corrente: layout, routing, pagine, blocchi CMS, CSS, namespace componenti |
| `design-system/` | `MASTER.md` + `tokens.md`: token e principi del design system |
| `stories/` | Solo story **attive** (status `open`, `in-progress`, `todo`, `ready-for-dev`, `needs-decision`, `planning`, `draft`, `review`, `linked-to-module-story`, o senza status ma referenziate dal codice). Le concluse sono in archivio |
| `bmad/stories/` | Story BMAD attive del registro pagine (`pages/`) e del coordinamento |
| `wiki/concepts/` | Solo le 3 pagine wiki referenziate dal codice (`fo-folio-*`, `header-color-parity`); il resto della llm-wiki e' in archivio |

### Cosa e' stato archiviato

- `design-comuni/`, `pages/`, `prompts/`, `body-structure-comparison/`,
  `html-*/`, `visual-*/`, `analysis/`, `investigation/`, `comparisons/`,
  `decision-log/`, `second-brain/`, `build/`, `ui-fixes/`, `agid/`, `auth/`,
  `i18n/`, `compliance/`, `email/`, `marketing/`, `product/`, `roadmap/`,
  `plans/`, `implementation/`, `phases/`, `wizard/`, `blocks/`, `components/`;
- tutti i ~420 `.md` sciolti di radice (report `phase-*`, `login-*`, `agid-*`,
  `*-parity*`, roadmap, draft);
- `wiki/` per intero tranne le 3 pagine concetto sopra; `llm-wiki/`, `raw/`,
  `qmd-index/`;
- `stories/` concluse e senza status; `bmad/` decisioni/piani/evidence;
- file `*.old` eliminati in via definitiva.

Per recuperare un file: `git mv archive/docs-legacy/<percorso> docs/<percorso>`
(v. `archive/docs-legacy/README.md`).

## Percorsi di lettura

1. [README](domain-01.md) — identità, ownership e stack;
2. questo indice — struttura e SSoT;
3. [page-directory-structure](architecture-01.md) — regola pagine Folio;
4. [data-attribute-rule](domain-01.md) — regola attributi `data-*`;
5. [architecture/](architecture/) — layout, routing, blocchi CMS;
6. [adr/](adr/) e [contracts/](contracts/) — decisioni e contratti;
7. [stories/](stories/) e [bmad/stories/](bmad/stories/) — lavoro attivo;
8. [design-system/MASTER.md](domain-01.md) — token e componenti;
9. Per la parita' Design Comuni v2 e i dossier storici: archivio
   `archive/docs-legacy/bmad/` e `archive/docs-legacy/design-comuni/`.

## SSoT per area

| Area | Canonico | Non usare come SSoT |
|---|---|---|
| Layout/Folio | `page-directory-structure.md` + `architecture/layout-architecture.md` | `design-comuni` come nome di layout runtime; i valori CMS storici vengono risolti da `x-layouts.app` |
| Accessibilità | audit in `stories/` attive | claim "100%" senza audit |
| Design Comuni | `architecture/` + `design-system/` + documenti parity in archivio | screenshot raw o report duplicati in `docs/` |
| Componenti | `architecture/component-namespace.md` + `rules/reusable-components.md` | copie in `blocks/` non indicizzate |
| Build asset | `vite.config.js` + documento build in archivio (`archive/docs-legacy/build/`) | log di singole sessioni |
| FixCity journeys | `Modules/Fixcity/docs/actor-flows.md` | duplicati nel tema |
| `data-*` markup | `data-attribute-rule.md` | nomi con il nome del tema |

## Definition of done visuale

Ogni modifica deve avere: mobile/tablet/desktop evidence, zero overflow, focus
visibile, target touch adeguato, contrasto e reduced-motion verificati. Uno
screenshot isolato non chiude il gate.

## Note operative

- Le story attive sono quelle con status non conclusivo in `stories/` e
  `bmad/stories/`; le concluse (`done`, `completed`, `implemented`,
  `superseded`) e i draft senza status sono in `archive/docs-legacy/stories/`.
- `wiki/concepts/` resta solo per le pagine citate da `@see`/commenti nel
  codice (`FrontofficeUrl`, `FrontofficeRoutes`, `header-color-parity`): il
  codice non e' stato toccato, quindi i percorsi vanno mantenuti.
- I link interni dei documenti mantenuti che puntano a file ora in archivio
  sono da considerare riferimenti storici: risolvere via
  `archive/docs-legacy/` o aggiornare il link al canonico.


---

## Fonte: `docs/README.md`

---
title: "Sixteen: ingresso alla documentazione"
type: readme
tags: [documentation, sixteen]
created: 2026-09-26
updated: 2026-10-27
qmd: "sixteen theme readme stato pub_theme vivo contenuti conteggi build npm limiti rotte dormienti layout design-comuni"
issues: []
discussions: []
status: active
---

# Sixteen

**Scopo:** Sixteen e' il vestito Design Comuni del FO Fixcity: compone Folio/Volt e monta widget dei moduli owner (User, Cms, Comment, …) senza possedere Resource Filament ne' Actions di dominio. Hub BMAD: [bmad/decision-log.md](domain-01.md), [bmad/filament-blueprint.md](./bmad/filament-blueprint.md).

## Operational guides

- [Verified recovery, accessibility corrections and evidence](./bmad/verification-recovery.md)
- [Lista categorie: contratto di rendering](./bmad/lista-categorie-rendering-contract.md)

- [Documentation index](./index.md)
- [Documentation naming and frontmatter rules](../../../../bashscripts/ai/wiki/rules/markdown-file-naming-and-frontmatter.md)
- [Dependency refresh and verification](./bmad/dependency-refresh-and-verification.md)
- [Typography remediation](./bmad/typography-comunidesign-remediation-bmad.md)
- [FAQ route ownership](./bmad/faq-route-ownership.md)
- [FAQ CSS remediation plan](./bmad/plans/css-data-page-elimination-plan.md)
- [Login UX and reusable CSS contract](./auth/login-ux-fixes.md)
- [Testing boundary](./testing-convention.md)

### Regola prima di modificare una pagina pubblica

La risoluzione canonica è `URL → Folio shell → slug CMS → JSON tenant → block
view → action del modulo`. Non aggiungere una Blade in `pages/<slug>/` per
correggere una pagina già coperta dallo shell dinamico: per FAQ ciò significa
che `resources/views/pages/domande-frequenti/index.blade.php` deve restare
assente. Il test di contratto lo verifica; il dettaglio è in
[faq-route-ownership.md](./bmad/faq-route-ownership.md).

Tema pubblico (front office) di Fixcity: resa Design Comuni su Laravel 13, PHP 8.4, Filament 5. Biglietto da visita: [IT](../README.md), [EN](domain-01.md). L'indice operativo e' [00-INDEX.md](domain-01.md).

`README.md` è l'ingresso canonico del tema. `00-INDEX.md` è l'indice operativo
(documenti e cartelle): orienta verso i documenti, ma non duplica i contratti.
`index.md` è un router storico; `INDEX.md` non esiste più (rimosso da git).

## Stato verificato (2026-10-14)

| Domanda | Risposta | Prova |
|---|---|---|
| E' il tema in uso? | si, vivo | `'pub_theme' => 'Sixteen'` in tutti e 4 i `laravel/config/**/xra.php`; `public_html/themes/Sixteen` e' un link a `laravel/Themes/Sixteen/public/` |
| Dove vive il codice? | repo git separato (submodule) | `gitmodules.ini`, remote `git@github.com:laraxot/theme_sixteen_fila5.git`; Composer `laraxot/theme_sixteen_fila5`, namespace `Themes\Sixteen\` (app/), provider `Providers\ThemeServiceProvider` che estende `XotBaseThemeServiceProvider` |
| Altri temi | `TwentyOne` (importato da Predict, non usato), `Barthelemy` e `Meetup` (gusci senza codice); al 2026-10-28 `laravel/Themes/` contiene solo Meetup, Sixteen, TwentyOne, Two, Zero: `Barthelemy` non è presente | [Meetup/docs](../../Meetup/docs/00-index.md) |

## Cosa contiene (conteggi del 2026-10-14)

- `resources/views/`: 957 file Blade. `layouts/` (11), `components/` (795, di cui `components/blocks/` con 166 voci e 508 Blade, piu' `header/`, `footer/`, `wizard/`, `layouts/`), `pages/` (Folio: `[container0]/`, `tests/[slug]`), `sections/` (footer), `partials/` (accessibility-bar, cookie-bar).
- `resources/css/` (95 file) e `resources/js/` (21 file); punti d'ingresso Vite: `app.css`, `app-test.css`, `app.js` e i Lit di Geo (`map-lit.js`).
- `app/` (79 file PHP): Actions (menu, SPID, CIE, blocchi, asset, URL), Enums (24), Models (13, di cui 9 in `Municipal/`), Http (5 controller, 2 middleware, 1 componente Livewire), Providers, Support, View.
- `lang/` it (43 file), en (43), de (16), es (15).
- `tests/`: 15 test Unit, 6 Feature, 10 spec Playwright in `tests/browser/`.
- `scripts/`: smoke e verifiche di parity (`map-*-smoke.cjs`, `auth-register-smoke.cjs`, `visual-parity.mjs`).

## Come si costruisce (da `package.json`)

- `npm run build`: `npm run prepare:static-assets` (`resources/scripts/prepare-static-assets.mjs`) e poi `vite build` (uscita in `public/`, collegata a `public_html/themes/Sixteen`). Il package non espone uno script `copy`: il webroot è già collegato alla cartella `public/` del tema.
- `npm run dev`: server Vite. `npm test`: Jest. `npm run lint` e `npm run format`.
- Smoke del browser: `test:map-picker-smoke`, `test:map-lit-smoke`, `test:map-lit-stress`, `test:auth-register-smoke`.
- Riferimento esteso: le 14 guide Vite in [build/](build/) (nessun indice proprio; partire da [vite-configuration-guide.md](build/vite-configuration-guide.md)).

## Limiti noti (verificati)

- Il tema contiene controller e rotte (`app/Http/Controllers/`, `routes/web.php`, `routes/auth.php`) che a runtime non risultano registrati: `php artisan route:list` (461 rotte, senza route cache) non ha ne' `comune/*` ne' `auth/spid` ne' `auth/cie`. Sono codice dormiente, non la via con cui il tema serve le pagine.
- Restano viste legacy non usate dal CSS principale: `resources/views/bootstrap-italia/` (16 Blade), `layouts/bootstrap-italia*.blade.php` (4), `pages_old/` (45); gli `@import` di Bootstrap Italia in `app.css` sono commentati.
- Il layout pubblico canonico è `components/layouts/app.blade.php`: Sixteen è già Design Comuni. `design-comuni-authenticated.blade.php` e `design-comuni-bare.blade.php` restano solo template specializzati per le pagine di test che li dichiarano esplicitamente.

## Ownership e stack canonico

Sixteen è già il tema Design Comuni: non si crea un secondo tema, layout o
namespace `design-comuni`. Il rendering usa TailwindCSS (`@apply`), Alpine.js,
Lit, DaisyUI e Flowbite; Bootstrap Italia non è una dipendenza runtime.

Sixteen non possiede `app/Jobs/`, `app/Services/` o `app/Servces/`: i flussi
asincroni restano nelle Queueable Actions del modulo owner. Il tema si limita a
comporre viste e a invocare il contratto dell'Action.

I data object appartengono invece al modulo owner: quando il tema consuma un
contratto dati, importa il namespace canonico `Modules\\<Module>\\Datas` e non
crea copie in `Themes/Sixteen/app/Data(s)`. La cartella `Datas` distingue il
catalogo di oggetti di trasferimento dal codice visuale del tema e impedisce
che una view diventi proprietaria della logica di dominio.

- contenuti: JSON CMS, con view block riusabili;
- shell pubblica: `x-layouts.app` e, quando dichiarato dal contratto pagina,
  `x-layouts.test`;
- routing pubblico: Folio e `PageSlugMiddleware`;
- accessibilità: WCAG 2.1 AA come requisito minimo, con verifica manuale e automatizzata;
- build: Vite, con asset generati nella public del tema.

I temi **non** contano modelli/migrazioni, ma gli agenti che toccano Fixcity/User devono rispettare:

- [Parità modulo N=N](../../../../bashscripts/ai/wiki/bmad/architecture-module-model-artifact-parity.md) — audit: `bashscripts/tools/audit-module-artifact-parity.sh Fixcity`
- [Dati sacri](../../../../bashscripts/ai/wiki/rules/data-sacred-no-destructive-db.md) — solo `php artisan migrate`
- Wiki tema: [docs/wiki/](./wiki/) · ingest: `bashscripts/docs/llm-wiki-qmd.sh update`

Nessun nuovo contenuto va in `docs/archive/`; le storie non sono da duplicare
fuori da BMAD e la memoria wiki storica resta in `docs/wiki/_archive/`. Regola
Second Brain: [no-docs-archive](../../../../bashscripts/ai/wiki/concepts/no-docs-archive-rule.md).

| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-01.md) |
| 📚 Wiki tecnica | [./wiki/](./wiki/) |
| 💶 Sostenibilità FO | [project-sustainability-front-office.md](./project-sustainability-front-office.md) |
| 📣 Inbound blog/eventi | [inbound-marketing-blog-eventi.md](./inbound-marketing-blog-eventi.md) |
| 🧭 Dipendenze e font | [Sixteen dependency maintenance](./bmad/dependency-refresh-and-verification.md) |
| 🧠 Moduli e temi (repo git separati) | [Multi-repo map](../../../../docs/wiki/rules/multi-repo-modules-themes-map.md) |

## Verifica 2026-10-19

Il pipeline font canonico usa `laravel-vite-plugin/fonts` (`google(...)`) in
`vite.config.js` per Titillium Web, Lora e Roboto Mono. Vite emette il
`fonts-manifest.json` e gli asset hashati sotto `public/assets/`; il build
obbligatorio è passato con `npm run build`. La pagina di riferimento per la
tipografia è il Design Comuni, mentre Bootstrap Italia resta solo riferimento
normativo/stilistico e non dipendenza runtime.

---
**Tema** `Sixteen` · **Laraxot** · **FixCity Platform** · PHPStan `level: max` (`laravel/phpstan.neon`) · Filament 5


---

## Fonte: `docs/build-commands-guide.md`

---
title: "build commands guide"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "build commands guide"
issues: []
discussions: []
status: draft
---

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

# Build Commands - Sixteen Theme

**Type**: Build & Deployment Documentation  
**Status**: ✅ Documented  
**Last Update**: 2026-05-26 - Added Canonical Auth Pattern Rule
**Related**: [[00-index]], [[layout-hierarchy]], [[vite-configuration-rules]]

---
## 🎯 Overview

The Sixteen theme uses **Vite** for building CSS and JavaScript assets.

---

## 🔑 Canonical Patterns

### Auth Pages — Use Filament Livewire Widgets (NOT raw Volt)

**✅ CORRECT:**
```blade
<x-layouts.app>
    <x-slot name="title">
        {{ __('user::auth.register.page.meta_title.label') }}
    </x-slot>
    @livewire(\Modules\User\Filament\Widgets\Auth\RegisterWidget::class)
</x-layouts.app>
```

**❌ WRONG:**
```blade
<x-layouts.guest>
    @volt('auth.register')
    <!-- manual form + validation -->
    @endvolt
</x-layouts.guest>
```

**Rule**: Auth forms must use `Modules\User\Filament\Widgets\Auth\*` widgets.
Never use raw Volt forms for authentication — you'll bypass validation, translation, and security.

---

## 📦 Build Process

### Step 1: Composer Dependencies
```bash
cd laravel/Themes/Sixteen
composer update -W
```

**What it does**:
- Updates PHP dependencies
- Ensures compatibility with Laravel packages
- Updates `composer.lock` file

**Expected output**:
```
Loading composer repositories with package information
Updating dependencies
Nothing to modify in lock file
Writing lock file
Installing dependencies from lock file
```

### Step 2: NPM Dependencies
```bash
npm install
```

**What it does**:
- Installs JavaScript dependencies
- Installs Tailwind CSS, Alpine.js, PostCSS
- Creates `node_modules/` directory

**Expected output**:
```
up to date, audited 540 packages in 3s
85 packages are looking for funding
```

### Step 3: Build Assets
```bash
npm run build
```

**What it does**:
- Compiles Tailwind CSS
- Bundles JavaScript with Alpine.js
- Generates `manifest.json`
- Outputs to `public/` directory

**Expected output**:
```
vite v7.3.1 building client environment for production...
✓ 3 modules transformed.
public/manifest.json              0.33 kB │ gzip:  0.17 kB
public/assets/app-C1huuq--.css  145.43 kB │ gzip: 21.50 kB
public/assets/app-DR9d2vyK.js    46.65 kB │ gzip: 16.76 kB
✓ built in 3.90s
```

**Files generated**:
- `public/manifest.json` - Vite manifest for asset versioning
- `public/assets/app-*.css` - Compiled CSS
- `public/assets/app-*.js` - Bundled JavaScript

### Step 4: Copy to Public Directory
```bash
npm run copy
```

**What it does**:
- Copies built assets from `public/` to `../../public_html/themes/Sixteen/`
- Makes assets accessible to Laravel

**Expected output**:
```
> sixteen@0.0.0 copy
> cp -r ./public/* ../../public_html/themes/Sixteen/
```

**Files copied**:
```
public_html/themes/Sixteen/
├── manifest.json          ← Vite manifest
├── assets/
│   ├── app-*.css         ← Compiled CSS
│   └── app-*.js          ← Bundled JS
├── dist/                  ← Additional assets
└── images/                ← Theme images
```

---

## 🔧 Complete Build Command (One-Liner)

```bash
cd laravel/Themes/Sixteen && composer update -W && npm install && npm run build && npm run copy
```

---

## 📁 File Structure

### Source Files
```
laravel/Themes/Sixteen/
├── resources/
│   ├── css/
│   │   └── app.css           ← Tailwind CSS source
│   └── js/
│       └── app.js            ← JavaScript source (Alpine.js)
├── public/                   ← Build output (temporary)
│   ├── manifest.json
│   └── assets/
└── package.json              ← NPM configuration
```

### Public Files (After Build)
```
public_html/themes/Sixteen/
├── manifest.json             ← Used by @vite() helper
├── assets/
│   ├── app-C1huuq--.css     ← Compiled CSS
│   └── app-DR9d2vyK.js      ← Bundled JS
├── dist/                     ← Additional assets
└── images/                   ← Theme images
```

---

## 🎯 Vite Configuration

### vite.config.js
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';

export default defineConfig({
    build: {
        outDir: 'public',
        emptyOutDir: false,
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            publicDirectory: 'public',
            buildDirectory: 'assets',
        }),
    ],
});
```

### package.json Scripts
```json
{
    "scripts": {
        "dev": "vite",
        "build": "vite build",
        "copy": "cp -r ./public/* ../../public_html/themes/Sixteen/"
    }
}
```

---

## 🎨 Blade Usage

### In Layout Files
```blade
{{-- resources/views/layouts/main.blade.php --}}
<head>
    @filamentStyles
    @vite(['resources/css/app.css'], 'themes/Sixteen')
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/cookie-consent/css/cookie-consent.css') }}">
    @stack('styles')
</head>
<body>
    {{ $slot }}
    @yield('body')
    <livewire:toast />
    @livewire('notifications')
    @filamentScripts
    @vite(['resources/js/app.js'], 'themes/Sixteen')
    @stack('scripts')
</body>
```

### CRITICAL: No Inline Scripts or CDN Imports

**NEVER**:
```blade
<!-- ❌ NO inline JavaScript - violates CSP -->
<script>
    // This is legacy code - WIPE IT OUT
</script>

<!-- ❌ NO CDN imports - bootstrap-italia is local -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-italia@...">

<!-- ❌ NO separate Vite entry for theme JS -->
@vite(['resources/js/theme/header-mobile-nav.js'], 'themes/Sixteen')
```

**Why**:
- Vite compiles all JS into `resources/js/app.js` 
- `header-mobile-nav.js` is already imported in `app.js` line 16
- CDN imports break CSP and caching
- Inline scripts bypass Vite optimization

### How @vite() Works
1. Reads `public_html/themes/Sixteen/manifest.json`
2. Maps `resources/css/app.css` → `assets/app-C1huuq--.css`
3. Maps `resources/js/app.js` → `assets/app-DR9d2vyK.js`
4. Adds cache-busting hashes to filenames

---

## ⚠️ Common Issues

### Issue 1: Vite Manifest Not Found
**Error**: `Vite manifest not found at: public_html/themes/Sixteen/manifest.json`

**Solution**:
```bash
cd laravel/Themes/Sixteen
npm run build
npm run copy
```

**Why**: The manifest.json is generated during build and must be copied to the public directory.

### Issue 2: Assets Not Loading
**Error**: CSS/JS files return 404

**Solution**:
1. Check `npm run copy` was executed
2. Verify files exist in `public_html/themes/Sixteen/`
3. Clear Laravel cache: `php artisan cache:clear`

### Issue 3: CSS @import Order
**Warning**: `@import rules must precede all rules aside from @charset and @layer`

**Solution**: Move `@import` statements to top of `app.css`:
```css
/* ✅ CORRECT */
@import url('https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap');
@import "tailwindcss";

/* Rest of CSS */
```

---

## 🧪 Verification Checklist

After build, verify:

- [ ] `public_html/themes/Sixteen/manifest.json` exists
- [ ] `public_html/themes/Sixteen/assets/*.css` exists
- [ ] `public_html/themes/Sixteen/assets/*.js` exists
- [ ] Page loads without Vite errors
- [ ] CSS styles are applied correctly
- [ ] JavaScript (Alpine.js) works
- [ ] No console errors in browser

---

## 🚀 Development vs Production

### Development (npm run dev)
```bash
npm run dev
```
- Hot Module Replacement (HMR)
- No manifest.json needed
- Direct file serving
- Faster rebuilds

### Production (npm run build)
```bash
npm run build && npm run copy
```
- Minified CSS/JS
- Cache-busting hashes
- manifest.json required
- Optimized for performance

---

## 📊 Build Output Example

### manifest.json
```json
{
  "resources/css/app.css": {
    "file": "assets/app-C1huuq--.css",
    "src": "resources/css/app.css",
    "isEntry": true
  },
  "resources/js/app.js": {
    "file": "assets/app-DR9d2vyK.js",
    "src": "resources/js/app.js",
    "isEntry": true
  }
}
```

### File Sizes
```
public/manifest.json              0.33 kB │ gzip:  0.17 kB
public/assets/app-C1huuq--.css  145.43 kB │ gzip: 21.50 kB
public/assets/app-DR9d2vyK.js    46.65 kB │ gzip: 16.76 kB
```

---

## 🔗 Related Documentation

### Internal
- [[00-index]] - Main documentation index
- [[layout-hierarchy]] - Layout architecture
- [[vite-configuration-guide]] - Vite configuration (WHY `outDir: './public'`)
- [[components-directory-structure]] - Component organization

### External
- [Vite Documentation](https://vitejs.dev/)
- [Laravel Vite Plugin](https://laravel.com/docs/vite)
- [Tailwind CSS](https://tailwindcss.com/docs)

---

## 📝 Changelog

| Date | Version | Change | Author |
|------|---------|--------|--------|
| 2026-04-01 | 1.0 | Initial documentation | AI Agent Team |
| 2026-04-01 | 1.1 | Added troubleshooting section | AI Agent Team |

---

*Documentation conforme agli standard Laraxot - DRY + KISS compliant*


---

## Fonte: `docs/build-workflow.md`

---
title: "BUILD WORKFLOW"
type: note
tags: [documentation, build, vite]
created: 2026-09-26
updated: 2026-11-11
qmd: "BUILD WORKFLOW"
issues: []
discussions: []
status: active
---

> **Aggiornato il 2026-11-12 — `npm run copy` non esiste più.** `public_html/themes/<Tema>` è un symlink a
> `laravel/Themes/<Tema>/public` e `public_html/assets/<modulo>` a `laravel/Modules/<Modulo>/public`: dopo
> `npm run build` il sito vede già la build. Le istruzioni di copia qui sotto sono storiche. Regola e motivi:
> [public-html-symlink-assets.md](/laravel/Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md).

# Sixteen Theme Build Workflow

## Overview

`npm run build` (in `laravel/Themes/Sixteen`) is the only step between the sources and what the browser loads. There is **no copy step**: Vite writes
straight into `./public`, and `public_html/themes/Sixteen` is a symlink to it.

```
laravel/Themes/Sixteen/resources/{css,js}  --vite build-->  laravel/Themes/Sixteen/public/{assets,manifest.json}
public_html/themes/Sixteen  ->  ../../laravel/Themes/Sixteen/public      (symlink, created by deploy.sh)
```

`public_html` is the document root: never delete or empty it. The same rule holds for modules: `public_html/assets/<module in lowercase>` is
`ln -s ../../laravel/Modules/<Module>/public`. See `laravel/Modules/Xot/docs/theme-assets-workflow.md`.

## Commands

| Command | What it does |
|---|---|
| `npm run build` | `prepare:static-assets` (`resources/scripts/prepare-static-assets.mjs`), then `vite build` into `./public`, then a fresh `manifest.json` with hashed names |
| `npm run dev` | Vite dev server with HMR |
| `build:analyze`, `build:production`, `build:filament` | variants of the same build (`--mode`) |

**Never** run `npm run copy` (it was removed from `package.json`) and never copy files by hand into `public_html/themes/Sixteen/`: it is a symlink, so a
manual copy lands in the theme `public/` folder and is overwritten by the next build.

## Where to edit

- Edit `resources/css/**` and `resources/js/**` (entry points listed in `vite.config.js`), then rebuild.
- Do not edit `public/` by hand: `vite config` states that `outDir` is `./public` and that `publicDir` is the source `vite build` copies as is.
- `public/assets/*` and `public/manifest.json` are tracked: a build that changes them is a change to commit with the source.

## Check after every build

1. `npm run build` ends without errors. A missing import is a hard failure (Rollup `Could not resolve`), not a warning.
2. `public/manifest.json` points to the new hashed CSS/JS (it changes at every CSS change).
3. A page of the front office loads the new file: `curl -s http://127.0.0.1:8081/it | grep -o 'app-[A-Za-z0-9_-]*\.css'`.
4. After a build that touched Blade views: `php artisan view:clear`, then reload.

## Troubleshooting

### The build does not start (`Could not resolve "./components/..."`)

A sync or mirror commit deleted source files that are still imported. Happened on 2026-11-11: the commit «.» `6cb55f0d` of the theme repo removed 5 JS
components (`carousel`, `dropdown`, `mobile-menu`, `modal`, `motion-reveal`), 9 CSS files under `resources/css/components/` and a Blade partial, and the
theme could no longer be built. Fix forward, never with `git checkout`/`git reset`: take the files from `<bad-commit>^` and check that their line
counts match the commit statistics (`git show --stat <bad-commit>`). Files nothing imports stay deleted.

Guards that fail when it happens again (run from the repo root with `bashscripts/tools/pest-scratch-db.sh`):

- `tests/Unit/WizardIncludesResolveTest.php`: every `@include` under `components/wizard` points to an existing view (including `$prefix.` includes).
- `tests/Unit/PhpSourcesCompileTest.php`: every PHP source of the theme compiles.
- `tests/Unit/PartsIncludesResolveTest.php`: the includes of the page parts resolve.

### A tracked asset is missing (404 on `/themes/Sixteen/assets/...`)

1. `ls -l public_html/themes/Sixteen` must show the symlink to `laravel/Themes/Sixteen/public`.
2. The file must exist in `laravel/Themes/Sixteen/public/assets/`. A path ignored by `.gitignore` is not deployed: check with `git check-ignore -q <path>`
   (this is how the Design Comuni icon sprite went missing: `DesignComuniIconSpriteIsDeployableTest`).
3. `public/manifest.json` must name a file that exists.

### Volt fragment loses `data-dc` after `view:cache`

Volt writes the fragment of `@volt('name')` to `storage/framework/views/<md5 of the name>.blade.php`; the file path is not part of the name. Two pages with
the same name overwrite each other and the last one compiled wins. Dead folders (`pages_old`, `pages_old1`) must use names prefixed with
`pages-old.` / `pages-old1.`. Guard: `tests/Unit/VoltFragmentNamesAreUniqueTest.php`.

### Performance

The built CSS is about 3.3 MB (270 KB gzip) and the JS about 1.5 MB: purge and per-route bundles are open (UX-03 in
`stories/0028-front-office-production-readiness-audit.story.md`). Use production builds only, enable caching headers on the web server, check bundle size
after each change.


---

## Fonte: `docs/data-attribute-rule.md`

---
title: "Data Attribute Rule - nessun data-* col nome del tema"
type: rule
theme: Sixteen
tags: [design-comuni, html-parity, data-attributes, mobile-nav, rule]
created: 2026-10-29
updated: 2026-10-29
qmd: "Sixteen data attribute rule data-sixteen prefisso tema html parity design comuni data-element data-bs mobile-nav dataset"
issues: []
discussions: []
related:
  - ./body-class-rule.md
  - ./html-parity-workflow.md
  - ./wiki/concepts/mobile-navigation-contract.md
  - ./stories/0026-data-attribute-parity.story.md
  - ../../../../docs/wiki/rules/013-design-comuni-html-match.md
status: stable
---

# Data Attribute Rule - HTML Parity Enforcement

**Status**: Active
**Created**: 2026-10-29
**Category**: HTML Parity / Design Comuni
**Gemella di**: [body-class-rule.md](./body-class-rule.md) (stesso principio, sugli attributi invece che sulle classi del `<body>`)

## Rule Statement

**MAI** dare a un attributo `data-*` un nome che contiene il nome del tema, di un progetto o di un modulo.

```html
<!-- SBAGLIATO -->
<div class="it-nav-wrapper" data-sixteen-mobile-nav>
<button data-sixteen-mobile-nav-toggle data-sixteen-mobile-nav-target="#nav">

<!-- GIUSTO: aggancio del riferimento, nessun attributo proprio -->
<button class="custom-navbar-toggler" data-bs-target="#nav4" data-bs-toggle="navbarcollapsible">

<!-- GIUSTO quando serve un aggancio che il riferimento non ha: nome del comportamento, non del tema -->
<div class="it-nav-wrapper" data-mobile-nav>
```

Vale per ogni sorgente del tema: Blade, JS (`getAttribute`, `hasAttribute`, `dataset.*`), CSS (`[data-...]`) e test. Il guard e' `tests/Unit/DataAttributeParityContractTest.php`.

## Perche'

Il tema Sixteen e' la copia 1:1 del kit [Design Comuni](https://italia.github.io/design-comuni-pagine-statiche/). La regola [013](../../../../docs/wiki/rules/013-design-comuni-html-match.md) (CRITICAL) dice che l'HTML dentro `<body>` deve essere uguale a quello del riferimento. Un `data-sixteen-*` e' HTML che il riferimento non ha: e' drift, come una classe custom sul `<body>`.

Inventario dell'intero riferimento (33 pagine, **12 nomi** `data-*` distinti, 1780 occorrenze, **nessuno** con il nome di un tema o di un progetto):

| Attributo | Occorrenze | Pagine | A cosa serve |
|---|---:|---:|---|
| `data-element` | 1069 | 33 | ruolo dell'elemento (`main-navigation`, `personal-area-login`, `feedback-rating-answer`...): il pattern nativo per test e analytics |
| `data-bs-toggle` | 278 | 33 | Bootstrap Italia: `modal`, `collapse`, `dropdown`, `navbarcollapsible` |
| `data-bs-target` | 259 | 33 | Bootstrap Italia: pannello comandato (`#nav4`, `#search-modal`, `#header-nav-wrapper`) |
| `data-step` | 60 | 20 | numero del passo dello stepper |
| `data-bs-autocomplete` | 43 | 33 | campo di ricerca |
| `data-bs-parent` | 29 | 3 | accordion |
| `data-bs-navscroll` | 15 | 14 | scorrimento della navigazione |
| `data-bs-dismiss` | 9 | 5 | chiusura modale |
| `data-audio` | 7 | 2 | lettore audio |
| `data-focus-mouse` | 6 | 2 | gestione del focus |
| `data-bs-carousel-splide` | 4 | 4 | carosello |
| `data-bs-validate` | 1 | 1 | validazione del form |

Rigenerare l'inventario (sola lettura, 34 GET sul sito pubblico; il 2026-10-29 da' esattamente i numeri sopra):

```bash
B=https://italia.github.io/design-comuni-pagine-statiche/sito
curl -s "$B/" | grep -oE 'href="[^"#?]+\.html"' | sed 's/href="//;s/"$//' | sort -u \
  | while read p; do curl -sL --max-time 30 "$B/$p"; done \
  | grep -oE ' data-[a-zA-Z0-9_-]+' | sort | uniq -c | sort -rn
```

Il menu mobile del riferimento non ha nessun attributo proprio: `div.it-nav-wrapper` > `div.it-header-navbar-wrapper#header-nav-wrapper` > `button.custom-navbar-toggler[data-bs-target="#nav4"][data-bs-toggle="navbarcollapsible"]` e `div.navbar-collapsable#nav4` con `div.overlay` e `button.btn.close-menu`.

## Scala di scelta (si ferma al primo gradino che regge)

1. **Aggancio del riferimento**: classe, `id` o `data-bs-*` che il riferimento gia' ha. Il renderer canonico dell'header (`components/sections/header/v1.blade.php`) vive solo di questi.
2. **`data-element="<ruolo>"`**: se serve un aggancio stabile per test o analytics, e' il modo in cui il riferimento stesso li marca. Il valore e' il ruolo dell'elemento, non il tema.
3. **`data-<ruolo-del-comportamento>`**: solo se i gradini 1 e 2 non bastano (es. `data-mobile-nav`). Il nome descrive cosa fa il componente, mai chi lo ospita. Niente prefisso di tema, modulo o progetto.
4. **Stato solo-runtime via `dataset`**: un flag che serve al JS (es. `mobileNavBound`) non va nell'HTML renderizzato dal server, quindi non compare nel confronto con il riferimento.

## Sbagliato -> Giusto (rinomina applicata il 2026-10-29)

| Sbagliato | Giusto |
|---|---|
| `data-sixteen-mobile-nav` | `data-mobile-nav` |
| `data-sixteen-mobile-nav-target` | `data-mobile-nav-target` |
| `data-sixteen-mobile-nav-toggle` | `data-mobile-nav-toggle` |
| `data-sixteen-mobile-nav-panel` | `data-mobile-nav-panel` |
| `data-sixteen-mobile-nav-overlay` | `data-mobile-nav-overlay` |
| `data-sixteen-mobile-nav-close` | `data-mobile-nav-close` |
| `data-sixteen-alpine-components` (su `<html>`, scritto da `resources/js/app.js`) | `data-alpine-components` |
| `data-sixteen-mobile-nav-target="#searchModal"` (trigger di modale, in `ui/header`) | `data-bs-target="#searchModal"` (il riferimento ha `data-bs-toggle="modal" data-bs-target="#search-modal"`) |

**Aperto: il tag `<header>`.** Nel riferimento il tag e' `<header class="it-header-wrapper" data-bs-target="#header-nav-wrapper">` (`homepage.html` riga 21). 7 varianti Sixteen su 10 lo hanno gia' cosi' (tra cui il canonico `sections/header/v1`, `layout/design-comuni-header` e `header-comune`). Tre portano invece `data-mobile-nav-target="#header-nav-wrapper"` dopo la rinomina: `ui/header.blade.php:11`, `ui/app/header.blade.php:6`, `sections/header_bi5.blade.php:1`. Su quei tre l'attributo di parity corretto e' `data-bs-target`, non un nome generico: la rinomina `sixteen-` -> niente prefisso e' il minimo, non il traguardo. Sono file in lavorazione di un altro agente (task `data-attribute-parity`): decisione sua.

## Da quali varianti di header dipende davvero il nome generico

`resources/js/theme/header-mobile-nav.js` cerca sempre per primo l'aggancio del riferimento (`.custom-navbar-toggler[data-bs-target="#nav4"]`, `#nav4.navbar-collapsable`, `.navbar-collapsable > .overlay`, `.navbar-collapsable .close-menu`) e solo dopo quello generico. Sulle pagine con `header.it-header-wrapper` valgono anche `[data-bs-toggle="navbarcollapsible"]` e `.navbar-collapsable`.

Nessuna delle 6 varianti legacy ha `data-bs-toggle="navbarcollapsible"` sul toggler. Quindi l'unico attributo **indispensabile** e' `data-mobile-nav-toggle` sul toggler; `data-mobile-nav-target` serve dove il pannello non e' `#nav4`. Pannello, overlay e chiusura si agganciano gia' per classe quando la pagina ha `header.it-header-wrapper`.

| Variante (`resources/views/components/...`) | Pannello | Toggler agganciato da | Chi la renderizza |
|---|---|---|---|
| `sections/header/v1` (canonico) | `#nav4` | `data-bs-target` + `data-bs-toggle` del riferimento | `sections/header.blade.php` via `@include`; il tenant `local/techplanner` ha `"view": "pub_theme::components.sections.header.v1"` in `sections/header.json` |
| `ui/app/header` | `#nav4` | `data-mobile-nav-toggle` | tag `<x-ui.app.header />` in `Modules/UI/.../layouts/app.blade.php:7`; il modulo UI ha un file omonimo, non verificato quale risolva |
| `layout/design-comuni-header` | `#nav4` | `data-mobile-nav-toggle` | nessun consumatore nel codice; citato solo da `HeaderAreaPersonaleLinksContractTest` (legge il sorgente) |
| `sections/header_bi5` | `#nav4` | `data-mobile-nav-toggle` | nessun consumatore |
| `blocks/header/nav-wrapper` | `#nav-main` | `data-mobile-nav-toggle` + `-target` | nessun consumatore (e' un frammento senza `header.it-header-wrapper`) |
| `ui/header` | `#nav` | `data-mobile-nav-toggle` + `-target` | nessun consumatore; **non compila**: righe 59 e 66 hanno `__('Accedi all'area personale')` con l'apice non escapato (PHP Parse error), dal commit `6ef52b0e` del 2026-09-24. Un mese senza che nessuno se ne accorga e' la prova piu' forte che sia codice morto |
| `agid/header` | `#nav` | `data-mobile-nav-toggle` + `-target` | nessun consumatore |

"Nessun consumatore" = nessun tag `<x-...>`, `@include`, `view()` o nome in JSON di contenuto in `Themes/Sixteen`, `Modules/*` e `laravel/config`. Un riferimento dinamico da dati nel database non e' escludibile da qui.

## Come verificare

```bash
# 1) nessun nome di tema nei sorgenti (deve stampare 0)
grep -rIn "data-sixteen\|dataset\.sixteen" laravel/Themes/Sixteen/resources laravel/Themes/Sixteen/app laravel/Themes/Sixteen/tests | grep -v '\.lock:' | wc -l

# 2) il guard (il test legge solo file, ma Pest parte con .env.testing, che qui punta a MySQL con dati sacri: lanciarlo solo dove esiste un DB di test)
cd laravel && ./vendor/bin/pest Themes/Sixteen/tests/Unit/DataAttributeParityContractTest.php

# 3) il confronto con il riferimento (regola 013)
bashscripts/html/html-structure-compare.sh <pagina>
```

Il guard non e' un test di browser: dice che il nome non e' scritto nei sorgenti, non che il menu si apra. La prova vera e' il browser a 390 px dopo la build.

## Nota build

I bundle in `public/assets/` sono tracciati in git e vengono dalla build di Vite. Finche' non si esegue `npm run build` in `laravel/Themes/Sixteen`, il tema serve ancora il vecchio JS: il chunk `theme-behavior-DTzH7RaW.js` contiene `data-sixteen-mobile-nav-toggle` e non `data-mobile-nav-toggle`, e `app-D3yWoKfy.css` ha ancora il selettore `data-sixteen-mobile-nav`. Con Blade nuove e bundle vecchio il toggler delle 6 varianti legacy non apre il menu; il renderer canonico `header/v1` non e' toccato perche' usa solo gli agganci del riferimento. La build e' una decisione dell'utente.

## Lezione

Un nome non e' neutro: `data-sixteen-*` sembrava un modo ordinato di evitare collisioni, ma in un tema che deve restare uguale al riferimento il nome del tema nel markup e' gia' una differenza. L'errore e' nato per tre ragioni: la regola 013 (HTML = riferimento) copriva il `<body>` e le classi ma non nominava gli attributi; nessuna riga della trigger map la caricava per un lavoro su header o UX mobile; e [html-parity-workflow.md](./html-parity-workflow.md) e [block-implementation-guide.md](./block-implementation-guide.md) dicevano «MAI usare `data-bs-*`», cosi' chi cercava un aggancio per il menu inventava un nome proprio invece di copiare `data-bs-target`/`data-bs-toggle` del riferimento (che il canonico `header/v1` usa, con il runtime del tema al posto di Bootstrap JS). Le due righe sono state corrette il 2026-10-29. Prima di aggiungere un attributo, cercarlo nelle 33 pagine del riferimento.

## GitHub (tracciamento)

Nel repo del tema (`laraxot/theme_sixteen_fila5`) non esiste ancora una issue o una discussion su questo argomento: le piu' vicine, [#54](https://github.com/laraxot/theme_sixteen_fila5/issues/54) (allineamento docs) e [#65](https://github.com/laraxot/theme_sixteen_fila5/issues/65) (route in Front Office), trattano altro e non le uso come tracciamento. Le [#383](https://github.com/laraxot/base_fixcity_fila5/issues/383) e [#392](https://github.com/laraxot/base_fixcity_fila5/discussions/392) citate dal [contratto di navigazione mobile](./wiki/concepts/mobile-navigation-contract.md) sono del repo `base_fixcity_fila5`. Aprire una issue nel repo del tema e' un'azione verso l'esterno: da decidere.


---

## Fonte: `docs/decision-log.md`

---
title: "Decision log — Front Office redesign with DesignComuni"
type: decision-log
tags: [design-comuni, front-office, bmad]
links:
  story: docs/stories/0024-front-office-design-comuni-rebuild.story.md
  investigation: docs/investigation/front-office-design-comuni.md
status: draft
updated: 2026-10-11
qmd: "decision log   front office redesign with designcomuni sixteen"
---

# Decision log — Front Office Redesign with DesignComuni

## Decisione 1 — Design system unificato
- **Scelta**: `design-comuni-pagine-statiche` v2.4.0 per tutte le pagine front office.
- **Motivazione**: standard istituzionale italiano; coerenza UX/accessibilità.
- **Fonte**: `https://github.com/italia/design-comuni-pagine-statiche`

## Decisione 2 — Componenti header/footer
- **Scelta**: header `it-header-wrapper`, footer `it-footer` con skip links.
- **Motivazione**: obbligatorio per conformità DesignComuni.
- **Status**: documentato; da implementare per ogni pagina FO.

## Decisione 3 — Pattern di contenuto
- **Scelta**: layout hero + sezioni (mappa, come funziona, quick actions) basato su `homepage.html`.
- **Motivazione**: mantiene funzionalità esistente rispettando il design system.
- **Status**: prototipo in `index.blade.php.old` (da estendere).

## Decisione 4 — Flusso segnalazione
- **Scelta**: applicare il flusso 4-step (privacy, dati, riepilogo, conferma) alle pagine ticket.
- **Fonte**: template `segnalazione-*.html`.
- **Status**: da creare come nuove pagine Blade sotto `tickets/`.

## Decisione 5 — Pagine di errore e accessibilità
- **Scelta**: `404.blade.php` segue pattern `risultati-ricerca.html`; `accessibility.blade.php` usa gli stessi componenti.
- **Motivazione**: uniformità e accessibilità.

## Open
- Implementare header/footer in tutte le pagine FO.
- Creare pagine segnalazione step 1-4.
- Correggere componente Blade `quick-actions.blade.php` (errore 500).

## Second brain
- `memory/` e `daily/` aggiornati con riferimenti DesignComuni e regola operativa BMAD.

## Decisione 6 — Consumer auth dipendenti da UserContract
- **Scelta**: nei consumer del tema controllare l'utente con `UserContract`, non con `BaseUser`.
- **Motivazione**: `BaseUser` è una implementazione astratta; il contratto consente modelli utente concreti di altri moduli senza accoppiamento del tema.
- **Capability**: relazioni o comportamenti opzionali devono usare il contratto specifico o una guardia capability, non un ritorno implicito a `BaseUser`.
- **Fonte**: `Modules/User/docs/wiki/concepts/usercontract-boundary.md` e `Themes/Sixteen/docs/auth/user-contract-boundary.md`.

## Cronologia del redesign (dal vecchio AGENTS.md)

Righe di diario che stavano in testa all'`AGENTS.md` di root fino al 2026-11-19, quando quel file e' diventato
una mappa per gli agenti. Riportate com'erano.

- m00283–m00408 Sixteen redesign execution completed; artifacts created (\"tests.index.json\", layout-test.blade.php, dynamic [slug].blade.php), decisions D10/D11 eliminating design-comuni redundancy, subagents completed, MEMORY.md updated with initiative kp-174d15a58ff94901b2b0df0d86b8907a, open objectives listed (homepage rebuild, segnalazione-dettaglio, all pages, WCAG 2.1 AA, tab groups), constraints AGENTS.md + UX strict, errors resolved (parse error, view not found, undefined $bodyPage, 404 /tests), loop remains open.
- m00417–m00554 Docs organized for qmd + graphify + second brain + BMAD compliance; header/footer deep study performed with data flow analysis and bug fix for duplicated header slug; layout-test created with Tailwind+Alpine+Lit+DaisyUI+Flowbite, NO Bootstrap; header receives blocks prop → extracts first block's data → falls back to config('comune.*') → localizes URLs via LaravelLocalization; key data fields documented; layout-test verified; loop open.
- m00575–m00576 Header/footer bug fixed: duplicate <x-section slug=\"header\" /> removed, corrected to header + footer; layout-test now contains proper header and footer sections; visual parity 95%+ achieved; stack compliance verified.


---

## Fonte: `docs/design-system/MASTER.md`

---
title: "Design System Master File"
type: note
status: draft
updated: 2026-10-11
tags: [docs, sixteen, design-system]
qmd: "design system master file sixteen"
---
# Design System Master File

> **LOGIC:** This is the Sixteen theme's visual source of truth. When building a
> specific page, first check `pages/[page-name].md` beside this file.
> If that file exists, its rules **override** this Master file.
> If not, strictly follow the rules below.

---

**Project:** FixCity DesignComuni
**Owner:** `Themes/Sixteen`
**Scope:** public front office visual language only; domain rules remain in modules
and page composition remains in the theme's Blade/Folio layer.
**Generated:** 2026-10-11 08:33:33
**Category:** Government/Public Service
**Design Dials:** Variance 3/10 (Centered / Minimal) | Motion 2/10 (Subtle) | Density 5/10 (Standard)

---

## Global Rules

### Color Palette

| Role | Hex | CSS Variable |
|------|-----|--------------|
| Primary | `#0F172A` | `--color-primary` |
| On Primary | `#FFFFFF` | `--color-on-primary` |
| Secondary | `#334155` | `--color-secondary` |
| On Secondary | `#FFFFFF` | `--color-on-secondary` |
| Accent/CTA | `#0369A1` | `--color-accent` |
| On Accent/CTA | `#FFFFFF` | `--color-on-accent` |
| Background | `#F8FAFC` | `--color-background` |
| Foreground | `#020617` | `--color-foreground` |
| Card | `#FFFFFF` | `--color-card` |
| Card Foreground | `#020617` | `--color-card-foreground` |
| Muted | `#E8ECF1` | `--color-muted` |
| Muted Foreground | `#475569` | `--color-muted-foreground` |
| Border | `#E2E8F0` | `--color-border` |
| Destructive | `#DC2626` | `--color-destructive` |
| On Destructive | `#FFFFFF` | `--color-on-destructive` |
| Ring | `#0F172A` | `--color-ring` |

**Color Notes:** High contrast navy + blue

### Typography

- **Heading Font:** Atkinson Hyperlegible
- **Body Font:** Atkinson Hyperlegible
- **Mood:** accessible, readable, inclusive, WCAG, dyslexia-friendly, clear
- **Google Fonts:** [Atkinson Hyperlegible + Atkinson Hyperlegible](https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap)

**CSS Import:**
```css
@import url('https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:wght@400;700&display=swap');
```

### Spacing Variables

*Density: 5/10 — Standard*

| Token | Value | Usage |
|-------|-------|-------|
| `--space-xs` | `4px` / `0.25rem` | Tight gaps |
| `--space-sm` | `8px` / `0.5rem` | Icon gaps, inline spacing |
| `--space-md` | `16px` / `1rem` | Standard padding |
| `--space-lg` | `24px` / `1.5rem` | Section padding |
| `--space-xl` | `32px` / `2rem` | Large gaps |
| `--space-2xl` | `48px` / `3rem` | Section margins |
| `--space-3xl` | `64px` / `4rem` | Hero padding |

### Shadow Depths

| Level | Value | Usage |
|-------|-------|-------|
| `--shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | Subtle lift |
| `--shadow-md` | `0 4px 6px rgba(0,0,0,0.1)` | Cards, buttons |
| `--shadow-lg` | `0 10px 15px rgba(0,0,0,0.1)` | Modals, dropdowns |
| `--shadow-xl` | `0 20px 25px rgba(0,0,0,0.15)` | Hero images, featured cards |

---

## Component Specs

### Buttons

```css
/* Primary Button */
.btn-primary {
  background: #0369A1;
  color: #FFFFFF;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}

.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

/* Secondary Button */
.btn-secondary {
  background: transparent;
  color: #0F172A;
  border: 2px solid #0F172A;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}
```

### Cards

```css
.card {
  background: #F8FAFC;
  border-radius: 12px;
  padding: 24px;
  box-shadow: var(--shadow-md);
  transition: all 200ms ease;
  cursor: pointer;
}

.card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-2px);
}
```

### Inputs

```css
.input {
  padding: 12px 16px;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 200ms ease;
}

.input:focus {
  border-color: #0F172A;
  outline: none;
  box-shadow: 0 0 0 3px #0F172A20;
}
```

### Modals

```css
.modal-overlay {
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}

.modal {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  max-width: 500px;
  width: 90%;
}
```

---

## Style Guidelines

**Style:** Minimalism & Swiss Style

**Keywords:** Clean, simple, spacious, functional, white space, high contrast, geometric, sans-serif, grid-based, essential

**Best For:** Enterprise apps, dashboards, documentation sites, SaaS platforms, professional tools

**Key Effects:** Subtle hover (200-250ms), smooth transitions, sharp shadows if any, clear type hierarchy, fast loading

### Page Pattern

**Pattern Name:** Minimal Single Column

- **Conversion Strategy:** Single CTA focus. Large typography. Lots of whitespace. No nav clutter. Mobile-first.
- **CTA Placement:** Center, large CTA button
- **Section Order:** Hero headline > Short description > Benefit bullets (3 max) > CTA > Footer

---

## Motion

**Scroll Reveal** (Subtle) — Trigger: scroll (viewport enter) | Duration: 300-400ms | Easing: `power1.out`

```js
gsap.from(el, { opacity: 0, y: 12, duration: 0.35, ease: 'power1.out', scrollTrigger: { trigger: el, start: 'top 90%', toggleActions: 'play none none reverse' } });
```

**Framework notes:** Requires the ScrollTrigger plugin registered once via gsap.registerPlugin(ScrollTrigger); Use matchMedia('(prefers-reduced-motion: reduce)') to skip non-essential motion and render the final state immediately

- ✅ Keep the y offset small (8-16px) so it reads as a fade, not a slide
- ❌ Don't reveal below-the-fold content needed for SEO/crawlers as invisible-by-default without a no-JS fallback
- ⚡ toggleActions 'play none none reverse' avoids re-triggering on every scroll direction change

---

## Anti-Patterns (Do NOT Use)

- ❌ Ornate design
- ❌ Low contrast
- ❌ Motion effects
- ❌ AI purple/pink gradients

### Additional Forbidden Patterns

- ❌ **Emojis as icons** — Use SVG icons (Heroicons, Lucide, Simple Icons)
- ❌ **Missing cursor:pointer** — All clickable elements must have cursor:pointer
- ❌ **Layout-shifting hovers** — Avoid scale transforms that shift layout
- ❌ **Low contrast text** — Maintain 4.5:1 minimum contrast ratio
- ❌ **Instant state changes** — Always use transitions (150-300ms)
- ❌ **Invisible focus states** — Focus states must be visible for a11y

---

## Pre-Delivery Checklist

Before delivering any UI code, verify:

- [ ] No emojis used as icons (use SVG instead)
- [ ] All icons from consistent icon set (Heroicons/Lucide)
- [ ] `cursor-pointer` on all clickable elements
- [ ] Hover states with smooth transitions (150-300ms)
- [ ] Light mode: text contrast 4.5:1 minimum
- [ ] Focus states visible for keyboard navigation
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive: 375px, 768px, 1024px, 1440px
- [ ] No content hidden behind fixed navbars
- [ ] No horizontal scroll on mobile


---

## Fonte: `docs/design-system/tokens.md`

---
id: ds-sixteen-tokens
type: design-system
title: "Design Tokens — Tema Sixteen / Design Comuni"
status: active
updated: 2026-10-11
tags: [docs, sixteen, design-system]
qmd: "design tokens   tema sixteen (design comuni v2.4.0) sixteen"
---

# Design Tokens — Tema Sixteen (Design Comuni v2.4.0)

## Colori PA (Design Comuni / UI Kit Italia)
```js
primary: '#007A52',  // Verde istituzionale PA
'italia-blue': '#0066CC', // Blue Design Comuni
'italia-blue-dark': '#003D73',
'italia-gray': '#333333',
```
Regola: un solo accent (primary o italia-blue, mai entrambi nello stesso componente). Nessun viola, indigo o gradiente.

## Typography Scale (Modular 1.25)
```text
display: clamp(2.75rem, 7vw, 6.75rem) — h1 hero
display-medium: 2.5rem — h2 sezioni
heading: 1.75rem — h3 card
body-large: 1.125rem — testo evidenziato
body: 1rem / 1.6 — corpo, 45-75ch max
small: 0.875rem — metadata, note
```
Font: `Titillium Web` (sans), `Lora` (serif display opzionale per editoriali). `tabular-nums` per numeri.

## Spacing (8px Grid)
```text
xs: 4px (0.25rem) — solo gap interni molto stretti
sm: 8px (0.5rem)
md: 16px (1rem)
lg: 24px (1.5rem)
xl: 32px (2rem)
2xl: 48px (3rem) — sezione gap
3xl: 64px (4rem) — hero gap
```

## Radius
```text
none: 0px — regole istituzionali, bordi netti
sm: 2px — chip, input
md: 4px (default) — card, button
lg: 8px — card evidenziata, hero
xl: 16px — solo elementi decorativi isolati
```

## Elevation (Named Levels Only)
```text
none: 0 0 0 0
sm: 0 1px 3px rgba(0,0,0,0.12) + 0 1px 2px rgba(0,0,0,0.24)
md: 0 4px 6px rgba(0,0,0,0.1) + 0 2px 4px rgba(0,0,0,0.06)
lg: 0 10px 15px rgba(0,0,0,0.1) + 0 4px 6px rgba(0,0,0,0.05)
xl: 0 25px 50px rgba(0,0,0,0.25) — solo modal / dropdown aperto
```
Regola: nessuna ombra inventata fuori da queste 5 ricette.

## Surface Budget (3 Surfaces, 1 Family)
```text
base: #FFFFFF (carta) o #F8F9FA (sfondo molto chiaro)
mid: #F2F2F2 (tinted paper) — per sezioni alternate
inverse: #003D73 (dark ink) — per footer, hero dark
accent: #007A52 — solo CTA, badge attivi, link attivi
```
Regola: header e nav ereditano base, non introducono un colore nuovo. Zero superfici non correlate.

## Componenti Mappati (DaisyUI + Flowbite)
| Elemento Design Comuni | DaisyUI / Flowbite / Custom Lit |
|------------------------|--------------------------------|
| `.btn` | DaisyUI `btn` (primary / outline / ghost) |
| `.card` | DaisyUI `card` con `card-body` |
| `.chip` / `.badge` | DaisyUI `badge` + `badge-outline` |
| `.navbar` | Lit `<muni-navbar>` (responsive, dropdown) |
| `.breadcrumb` | DaisyUI `breadcrumbs` |
| `.form-control` | DaisyUI `input` / `select` / `textarea` |
| `.modal` | Lit `<muni-modal>` con `x-transition` |
| `.table` | DaisyUI `table` con `overflow-x-auto` |
| `.pagination` | DaisyUI `join` (pagination custom) |
| `.hero` | Custom `section.hero` con `bg-gradient-to-r` sottile |
| `.skiplink` | Custom `.skiplink` con `:focus-visible` |

## States Contract (Per Componente Interattivo)
```text
default → hover → focus-visible → active → disabled
+ error (campo non valido) + empty (campo vuoto) + loading (in attesa)
```
Motion: ogni transizione / animazione deve avere `prefers-reduced-motion` fallback.


---

## Fonte: `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 1 stub alias/superseded:

- `BUILD-WORKFLOW.md`


---

## Fonte: `docs/html-parity-body-policy.md`

---
title: "html parity body policy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "html parity body policy"
issues: []
discussions: []
status: draft
---

# HTML Parity Body Policy

Related:
- [CSS scoping rule](architecture-01.md)
- [Theme docs index](domain-01.md)
- [Fixcity parity rule](../../../Modules/Fixcity/docs/html-body-parity-rule.md)
- [Agent parity rule](../../../bashscripts/ai/.agents/docs/rules/html-parity.md)

## Permanent policy

- Il tag `<body>` deve restare plain: `<body>`.
- Per parity visiva si lavora su CSS/JS, non aggiungendo classi al body.
- Per scoping pagina-specifico si usa il wrapper canonico `page-content[data-slug]`.
- Non usare `tests-view-wrapper`: e un wrapper tecnico del runtime, non una contract di markup.

## Correct implementation

```blade
<x-layouts.app>
    @volt('tests.view')
    <div class="page-content content" data-slug="{{ $pageSlug }}" data-side="content">
        @foreach($blocks as $block)
            @include($block->view, array_merge($data, ['data' => $block->data]))
        @endforeach
    </div>
    @endvolt
</x-layouts.app>
```

```css
.page-content[data-slug="tests.segnalazione-02-dati"] .steppers-index {
  /* parity fix */
}
```

## Wrong implementation

```blade
<body class="page-tests-segnalazione-02-dati">
```

```blade
<div class="tests-view-wrapper" data-slug="segnalazione-02-dati">
```

```css
body:has(.tests-view-wrapper[data-slug="segnalazione-02-dati"]) .stepper {
}
```

## Decision note

La route `pages/tests/[slug].blade.php` deve usare lo stesso wrapper semantico del Cms (`page-content[data-slug]`) per mantenere coerenza architetturale, linkabilita dei docs e scoping robusto.

See also:
- [CSS scoping rule](architecture-01.md)
- [Fixcity parity rule](../../../Modules/Fixcity/docs/html-body-parity-rule.md)


## Nota Design Comuni /tests (2026-10-13)
Per le pagine con chrome Design Comuni (`pages/tests/*` e le pagine reali con JSON `layout` design-comuni*) lo scope degli stili generati e' `body:has(.page-content[data-dc])`: il `<body>` resta plain e lo scope dipende dal wrapper `data-dc` (DCP-32, decision-log D16); fino al 2026-10-13 era `.page-content[data-slug*="tests."]`. Il wrapper
canonico e' `div.page-content` (con `data-slug` e `data-dc`). Header, footer, modale di ricerca e skiplink stanno fuori da `page-content` ma dentro lo stesso body, quindi sono coperti dallo stesso scope
(provato con scope solo su `<main>`: footer 76,6% contro 100%). Shell: `components/layouts/app.blade.php`. Dettagli: `docs/bmad/decisions/parity-root-cause-and-guardrails.md`.


---

## Fonte: `docs/pwa.md`

---
title: "PWA: il sito installabile sul telefono"
type: guide
theme: Sixteen
created: 2026-12-09
updated: 2026-12-09
issues:
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/123"
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/124"
related:
  - ../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md
---

# PWA: il sito installabile sul telefono

Decisione di Marco (2026-12-09): l'app di FixCity e' prima una PWA, poi un'app NativePHP sulla stessa API
([Mobile ADR 0004](../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md)).

## I pezzi

| File | Cosa fa |
|---|---|
| `GET /api/app-manifest` (Fixcity `BuildWebAppManifestAction`, collegato da `metatag.manifest_url`) | Il manifest servito davvero: quello del tema col nome dell'ente (`FixCity · Comune di Bari`, sotto l'icona `FixCity Bari` se sta in 12 caratteri) e la sua lingua in avvio e scorciatoie (Malta: `/en/...`). Senza nome dell'ente resta quello del tema. Il campo generico `manifest_url` di `MetatagData` (Xot) e' letto da `<x-cms::head>` (Cms); vuoto, vale il file del tema. |
| `resources/static/site.webmanifest` (copiato in `public/` dal build) | Nome, icone (192, 512, maskable), `display: standalone`, `start_url: /it?source=pwa`, scorciatoie Segnala, Mappa, Segui. Lo collega `<x-cms::head>` (`Head::applyIcons`). |
| `public_html/sw.js` (repo base) | Service worker minimo, scope `/`. Precarica solo `/offline.html` e l'icona; senza rete una navigazione mostra la pagina offline. **Non mette in cache pagine, API o dati**: segnalazioni, area personale e pagine autenticate arrivano sempre dal server. All'attivazione cancella le cache del vecchio service worker cache-first. |
| `public_html/offline.html` (repo base) | Pagina offline statica, it/en secondo la lingua del telefono, Titillium Web, colori del marchio, chiaro/scuro. |
| `resources/js/pwa/register-service-worker.js` | Registra `/sw.js` dopo il `load`, solo in contesto sicuro e mai nell'app NativePHP (`php://` o `127.0.0.1`). Importato da `resources/js/app.js`. |

Tolti perche' non usati e sbagliati (percorsi di icone inesistenti, cache di tutto): `public/sw.js`,
`resources/js/pwa.js`, `resources/views/offline.blade.php` del tema, `public_html/manifest.json`.

## Perche' il service worker e' cosi' piccolo

Un service worker che mette in cache le pagine mostra dati vecchi (stato di una segnalazione, area personale) e,
dopo il logout, pagine di un altro utente sullo stesso telefono. Per installare dal menu Chrome non chiede piu' un
service worker con `fetch` (da Chrome 108 su Android e 112 su desktop); per il proprio invito automatico si'
([Chrome, criteri di installabilita'](https://developer.chrome.com/blog/update-install-criteria)): il nostro gestisce
`fetch` solo per le navigazioni, quindi vale per entrambi. Le segnalazioni scritte offline e inviate dopo sono un lavoro a
parte.

Su iPhone e iPad non c'e' un invito del browser: si installa da **Condividi > Aggiungi alla schermata Home**, e le app
installate cosi' non hanno le scorciatoie del manifest ([web.dev, installazione](https://web.dev/learn/pwa/installation);
[Apple](https://support.apple.com/en-asia/guide/iphone/iph42ab2f3a7/16.0/ios)).

## Conformita' AgID e Designers Italia

Nessuna norma AgID parla di PWA, manifest o service worker (non compaiono nel modello dei Comuni di Designers Italia
verificato il 2026-12-09). Per le
[Linee guida sull'accessibilita' (§3.2)](https://www.agid.gov.it/sites/agid/files/2024-06/Linee%20Guida%20sull%27accessibilit%C3%A0%20degli%20strumenti%20informatici%20-%20PA.pdf)
le applicazioni web sono pagine web: la PWA e' il sito, con le stesse regole e la stessa dichiarazione di accessibilita'.
Un'app da store (NativePHP) e' invece un'«applicazione mobile» (§2.5), con requisiti propri (EN 301 549, Prospetto A.2)
e una dichiarazione propria, pubblicata sul sito del Comune o con le informazioni per scaricarla.

| Requisito | Fonte | Stato in FixCity | Verifica |
|---|---|---|---|
| WCAG 2.1 AA (EN 301 549, cap. 9) | Linee guida accessibilita' §2.2 | Pagina offline e riquadro della posizione senza violazioni | axe-core `wcag2a/aa`, `wcag21a/aa` sul sito vero, iPhone SE (2026-12-09) |
| Dichiarazione di accessibilita' nel footer | §5, criterio C.SI.3.2 | Invariata: la PWA usa le pagine del sito | — |
| Font del modello (Titillium Web, Lora, Roboto Mono) | C.SI.1.1 / C.SE.1.3 | Titillium Web anche nella pagina offline (file in `resources/static/fonts/`, precaricati) e nel riquadro della posizione | `document.fonts.check` e stile calcolato (2026-12-09) |
| HTTPS | C.SI.5.1 / C.SE.5.1 | Obbligatorio comunque: il service worker non si registra fuori da un contesto sicuro | `register-service-worker.test.mjs` |
| Dominio istituzionale / sottodominio servizi | C.SI.5.2 / C.SE.5.2 | Il manifest ha `scope` e `id` `/`: ogni dominio del Comune e' un'app a se' | — |
| Cookie e strumenti di tracciamento | C.SI.3.1 | Il service worker salva solo pagina offline, icona e font; nessun dato personale, nessuna terza parte, nessun tracciamento | `public_html/sw.js` |
| Informativa privacy | C.SI.3.3 | L'esito anonimo della posizione (user agent, esito; mai coordinate ne' IP) va citato tra i dati di navigazione: decide il Comune titolare | [contratto Geo](../../../Modules/Geo/docs/contracts/record-geolocation-report-action.md) |
| Velocita' (Lighthouse) | C.SI.4.1 | Service worker registrato dopo il `load`, nessuna cache che possa servire pagine vecchie | — |

Criteri: [modello Comuni, documentazione](https://docs.italia.it/projects/design-comuni-docs/downloads/pdf/versione-corrente).

Scelte per la PA:

- **Navigazione:** in modalita' `standalone` non c'e' la barra del browser (su iPhone e' l'unica modalita' installata,
  [web.dev](https://web.dev/learn/pwa/installation.md.txt)): le pagine hanno gia' intestazione col nome del Comune e
  percorso di navigazione del modello Comuni.
- **Notifiche:** il modello raccomanda l'app IO per le conferme al cittadino (R.SE.1.1): va valutata prima di notifiche
  push proprie.

## Come si installa

- Android (Chrome): banner o menu ⋮ > **Installa app**.
- iPhone (Safari): **Condividi** > **Aggiungi alla schermata Home**.

Le istruzioni per i cittadini sono nel [manuale](../../../Modules/Fixcity/docs/manuale/cittadini.md).

## Verifica

- `cd laravel && node --test Themes/Sixteen/tests/js/register-service-worker.test.mjs`
- Chromium (Playwright, Pixel 7, 2026-12-09): `Page.getAppManifest` senza errori, `Page.getInstallabilityErrors` vuoto,
  service worker con scope `/`, navigazione senza rete → pagina offline con l'icona.

## Aperto

- Icone per ente: il nome e la lingua sono dell'ente (`/api/app-manifest`), le icone ancora di FixCity; servono PNG
  192 e 512 generati dal logo dell'ente (#124).
- Il Comune aggiorna cookie policy e informativa (righe «Cookie» e «Informativa privacy» sopra): decisione del titolare.
- Pulsante «Installa l'app» nella pagina (evento `beforeinstallprompt` su Android, istruzioni su iPhone).


---

## Fonte: `docs/readme-en.md`

---
title: "readme en"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "readme en"
issues: []
discussions: []
status: draft
---

# 🇮🇹 Sixteen — English presentation

[![Design-Comuni](https://img.shields.io/badge/Parity-Design%20Comuni-008758.svg)](https://italia.github.io/design-comuni-pagine-statiche/)
[![AGID](https://img.shields.io/badge/AGID-Compliant-blue.svg)](https://designers.italia.it/)
[![Stack](https://img.shields.io/badge/FO-Tailwind%2BAlpine%2BLit-38B2AC.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **FixCity's civic face.** Design Comuni in Tailwind + Alpine + Lit — 190+ components, a convincing `/it`.

---
## Why it exists

Active frontoffice theme: PA parity, map, wizard, homepage.

## Superpowers

- Tailwind v4 + DaisyUI + Flowbite + Filament v5 FO
- Vite build → `public_html/themes/Sixteen`
- `map-lit` bundle with Geo module
- Reconstruction wiki and stack rules

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

**Excellence in PA frontend** — everything visible lives here.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Theme** `sixteen` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/rules/body-no-classes.md`

---
title: "BODY NO CLASSES"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "BODY NO CLASSES"
issues: []
discussions: []
status: draft
---

# <body> NO CLASSES — Design Comuni Fidelity Rule

**Severity**: 🟡 HIGH  
**Scope**: All layout Blade templates (`resources/views/layouts/*.blade.php`, `resources/views/components/layouts/*.blade.php`)  
**Reference**: https://italia.github.io/design-comuni-pagine-statiche/

---
## ❌ FORBIDDEN

```blade
{{-- NEVER add classes to <body> --}}
<body class="min-h-screen antialiased bg-white dark:bg-gradient-to-b dark:from-gray-950 dark:to-gray-900">
<body class="font-sans text-gray-900 antialiased">
<body class="h-full bg-gray-50">
<body class="offline-page">
```

---

## ✅ CORRECT

```blade
{{-- Design Comuni reference: simple <body> tag --}}
<body>
```

Reference from `view-source:https://italia.github.io/design-comuni-pagine-statiche/sito/segnalazione-01-privacy.html`:
```html
<!DOCTYPE html>
<html lang="it">
<head>...</head>
<body>
    <!-- content -->
</body>
</html>
```

---

## Why This Matters

### 1. Design Comuni Fidelity
The Italian Municipalities Design System uses semantic, minimal HTML. The `<body>` tag is a clean container — styling belongs to inner wrappers.

### 2. CSS Cascade Control
When you add classes to `<body>`, you create:
- **Specificity wars**: `body.dark .component` vs `.component`
- **Unexpected inheritance**: font-family, line-height cascade everywhere
- **Debug complexity**: Hard to trace where styles originate

### 3. Framework Agnostic
Design Comuni CSS works with the DOM structure, not framework-specific classes:
```css
/* Design Comuni native */
.it-header-wrapper { ... }
.it-header-slim-wrapper { ... }

/* NOT framework overrides */
.min-h-screen { ... } /* Tailwind specific */
.bg-gray-50 { ... }    /* Tailwind specific */
```

---

## Pattern: Styling Without Body Classes

### Pattern 1: ID on First Wrapper
```blade
<body>
    {{-- Page-specific styling via ID --}}
    <div id="offline-wrapper">
        <!-- content -->
    </div>
</body>

<style>
    #offline-wrapper {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
</style>
```

### Pattern 2: Component-Scoped Classes
```blade
<body>
    <div class="page-container min-h-screen bg-white">
        <!-- content -->
    </div>
</body>
```

### Pattern 3: CSS Custom Properties (Design Comuni way)
```css
:root {
    --body-bg: #ffffff;
    --body-text: #333333;
}

body {
    background-color: var(--body-bg);
    color: var(--body-text);
}

/* Dark mode via data attribute, not class */
[data-theme="dark"] {
    --body-bg: #1a1a1a;
    --body-text: #ffffff;
}
```

---

## Detection

```bash
# Find all body tags with classes
grep -r "<body class=" laravel/Themes/Sixteen/resources/views/ --include="*.blade.php"

# Should return empty after fix
```

---

## Files Fixed

| File | Before | After |
|------|--------|-------|
| `layouts/main.blade.php` | `<body class="min-h-screen antialiased bg-white...">` | `<body>` |
| `components/layouts/guest.blade.php` | `<body class="font-sans text-gray-900 antialiased">` | `<body>` |
| `components/layouts/auth.blade.php` | `<body class="h-full bg-gray-50">` | `<body>` |
| `offline.blade.php` | `<body class="offline-page">` | `<body>` + `#offline-wrapper` |

---

## Related Rules

- **no-inline-js.md** — Inline styles also forbidden
- **alpine-js-components.md** — Framework-agnostic JS patterns
- **DESIGN-COMUNI-COMPLIANCE.md** — Full compliance checklist

---

**Created**: 2026-05-26  
**Author**: Claude (Cascade)  
**Status**: ✅ Active Rule


---

## Fonte: `docs/rules/no-inline-js.md`

---
title: "NO INLINE JS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "NO INLINE JS"
issues: []
discussions: []
status: draft
---

# NO INLINE JAVASCRIPT IN BLADE — Critical Rule

**Severity**: 🔴 CRITICAL  
**Scope**: All Blade templates (`resources/views/**/*.blade.php`)  
**Enforcement**: Zero tolerance — block all PRs with inline `<script>`

---
## ❌ FORBIDDEN

```blade
{{-- NEVER DO THIS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Any JS logic here
    });
</script>

<script>
    window.myConfig = {{ json_encode($config) }};
</script>

<script>
    (function() {
        'use strict';
        // Alpine data factory inline
        Alpine.data('myComponent', () => ({
            // ...
        }));
    })();
</script>
```

---

## ✅ CORRECT PATTERNS

### Pattern 1: External JS File (Preferred)

```blade
{{-- Blade Template --}}
<script src="{{ asset('themes/Sixteen/assets/my-component.js') }}"></script>
@vite(['resources/js/app.js'], 'themes/Sixteen')
```

```javascript
// resources/js/my-component.js → built to public/
(function() {
    'use strict';
    // Component logic here
})();
```

### Pattern 2: Vite ES Module (for deferred loading)

```blade
{{-- Blade Template --}}
@vite(['resources/js/app.js'], 'themes/Sixteen')
```

```javascript
// resources/js/app.js
import myComponent from './components/my-component.js';

Alpine.data('myComponent', myComponent);
```

### Pattern 3: Vanilla JS (No Alpine Timing Issues)

When you need JS that works without Alpine.js synchronization complexity:

```blade
@filamentScripts
@vite(['resources/js/app.js'], 'themes/Sixteen')
```

```javascript
// resources/js/theme/my-component.js — Vanilla JS
export function initMyComponent() {
    document.querySelectorAll('[data-my-component]').forEach(el => {
        if (el.dataset.bound) return; // Idempotent
        el.addEventListener('click', handleClick);
        el.dataset.bound = 'true';
    });
}

// Auto-init on import
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMyComponent);
} else {
    initMyComponent();
}
```

```javascript
// app.js — Simple import
import './theme/my-component.js';
```

**Why no dual-file needed?**
- Alpine.js requires `alpine:init` registration BEFORE Alpine starts (timing critical)
- Vanilla JS uses `DOMContentLoaded` or immediate execution — works fine with defer
- No sync/async timing conflicts
- Single entry point (`app.js`) — clean and simple

---

## Why Inline JS Is Bad

| Issue | Impact | Mitigation |
|-------|--------|------------|
| **CSP Violations** | Requires `unsafe-inline` directive | External files respect CSP |
| **Caching** | JS re-downloaded with every HTML page | External files cached separately |
| **Security** | XSS injection risk via Blade variables | External files isolate logic |
| **Maintenance** | Logic scattered in templates | Centralized in JS files |
| **Testing** | Can't unit test inline JS | External files testable |
| **Bundle Analysis** | Invisible to build tools | Tracked in Vite/webpack |

---

## Exceptions

**ONLY these inline scripts are allowed:**

1. **Dark mode boot** (anti-FOUC) — 3 lines max:
```blade
<script>
    if (localStorage.getItem('dark_mode') === 'true') {
        document.documentElement.classList.add('dark');
    }
</script>
```

2. **CSRF token** for external APIs:
```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
```

3. **JSON data** via `data-*` attributes:
```blade
<div data-config="{{ json_encode($config) }}"></div>
```

**NO EXCEPTIONS** for Alpine.js factories, event listeners, or complex logic.

---

## Detection

```bash
# Find all inline scripts in Blade templates
grep -r "<script>" laravel/Themes/Sixteen/resources/views/ --include="*.blade.php" | grep -v "<script src"

# Should return empty
```

---

## Enforcement

1. **Pre-commit hook**: Block commits with inline `<script>` (except dark mode)
2. **PR review**: Automated check for inline JS
3. **IDE highlighting**: Mark inline scripts as errors

---

## References

- [Alpine.js Components](../alpine-js-components.md) — Header Mobile Nav pattern
- [CSP Mozilla](https://developer.mozilla.org/en-US/docs/Web/HTTP/CSP)
- [Vite Build](https://vitejs.dev/guide/build.html)

---

**Created**: 2026-05-26  
**Author**: Claude (Cascade)  
**Status**: ✅ Active Rule


---

## Fonte: `docs/rules/reusable-components.md`

---
title: "Regola: componenti riutilizzabili"
type: rule
status: active
theme: Sixteen
created: 2026-09-01
updated: 2026-10-22
tags: [sixteen, reusable, dry, kiss, bmad, filament-blueprint]
qmd: "reusable components blocks support actions folio theme sixteen"
related:
  - ../wiki/concepts/design-comuni-reusable-components.md
  - ../bmad/filament-blueprint.md
  - ../bmad/container0-index-shell-contract.md
  - ../stories/STORY-BLOG003-reusable-components.md
---

# Regola: Componenti Riutilizzabili

## Principio (sempre)

Ogni pezzo FO (blocco Blade, Infrastructure/Presentation, Action) deve essere **riutilizzabile**.
Logica specifica di pagina non vive nel Blade Folio né in `@php` grasso:
va in Action / layer semantici (`Infrastructure`, `Presentation`, `Adapters`) o in dati CMS JSON.
**Mai** `app/Support/` nel tema o nei moduli.

## Perché (business)

- Una shell Folio con alias/404 inline non si testa e non si riusa.
- URL `container0.*` ripetuti nei Blade diventano una seconda verità.
- BMAD + Filament blueprint: il tema **veste**; dominio e policy restano nei moduli.

## Regole

1. Usa `@props` per parametri esterni; default da Support tipizzati.
2. Non hard-codare URL o slug specifici nel Blade — usa `FrontofficeRoutes` / JSON.
3. Presentazione nel Blade; dati e decisioni in Action / Infrastructure / Presentation (`ThemeComposer` / QueueableAction).
4. Folio `[container0]/index` = solo trasporto: `ResolveContainer0IndexAction` per alias/404/area-personale.
5. Search modal: suggerimenti da `FrontofficeSearchSuggestions` (override via `@props links`).
6. Label UI solo via chiavi i18n (`pub_theme::` / modulo owner) — mai stringhe hardcoded.
7. Parità visiva: 90% HTML / 95% visual rispetto a `design-comuni-pagine-statiche`.
8. Header e footer consumano lo stesso `brand.logo` dal JSON e lo stesso partial
   `sections/partials/brand-mark` (SVG 82×82). Vietato `<img>` solo nel footer o
   sprite `it-pa` al posto del marchio.
   <!-- Harness: agenti FO Sixteen / BMAD. Cambia: vestito chrome brand. Già coperto
        da header-footer-sections-contract; raffina regola 8. Istruzione: logo footer = header. -->
9. Aggiorna `docs/stories/` o `docs/bmad/` quando nasce un pezzo riusabile nuovo.

## Layer FO riusabili (tema — ex Support → Infrastructure/Presentation/Actions)

| Classe | Namespace | Ruolo |
|--------|-----------|--------|
| `FrontofficeRoutes` | `Infrastructure\Url` | `route('container0.*')` tipizzato (+ tickets*, faq, blog, events, services, personalArea*) |
| `FrontofficeContainerAliases` | `Infrastructure\Url` | mappa IT storici → container canonici |
| `FrontofficeUrl` | `Infrastructure\Url` | path localizzati da CMS JSON |
| `FrontofficeSearchSuggestions` | `Presentation\Search` | default link search-modal |
| `PageDescription` | `Presentation\Metadata` | meta description multilingua |
| `ResolveContainer0IndexAction` | `Actions\Folio` | redirect 301 / area-personale / abort 404 |

## Riferimento BMAD

- Story: [STORY-BLOG003-reusable-components.md](../stories/STORY-BLOG003-reusable-components.md)
- Second brain: [design-comuni-reusable-components.md](../wiki/concepts/design-comuni-reusable-components.md)
- Blueprint: [filament-blueprint.md](../bmad/filament-blueprint.md)
- Shell: [container0-index-shell-contract.md](../bmad/container0-index-shell-contract.md)


---

## Fonte: `docs/visual-parity/INDEX.md`

---
title: "Visual Parity Index"
type: note
tags: [documentation, parity, design-comuni]
created: 2026-09-26
updated: 2026-10-13
qmd: "visual parity index"
issues: []
discussions: []
related:
  - ../index.md
  - ../wiki/concepts/design-comuni-parity-method.md
status: draft
---

# Visual Parity Index

**Theme**: Sixteen
**Reference**: https://italia.github.io/design-comuni-pagine-statiche/
**Local**: http://192.168.1.40:8000/it/tests/

## Folder structure (canonical, 2026-10-13)

```
docs/visual-parity/
├── INDEX.md                  # This file
├── reports/                  # Analysis reports (2026-09-26 batch)
│   ├── complete-report.md
│   ├── fix-action-plan.md
│   ├── lista-categorie-analysis.md
│   ├── progress.md
│   └── visual-inspection.md
├── screenshots/
│   ├── pages/<page>/         # Per-page evidence: local-*, ref-*, comparison.md
│   └── legacy/               # Historical evidence (2026-04, read-only)
└── scripts/                  # Python analyzers (nested-path bug fixed 2026-10-13)
    ├── capture_screenshots.py
    ├── html_structure_analyzer.py
    ├── html_structure_analyzer.nested.old.py
    ├── quick_analyzer.py
    └── visual_comparison.py
```

## How to use

1. Capture evidence: `node docs/visual-parity/scripts/capture_screenshots.py` (or Playwright
   via `bashscripts/tools/visual/`).
2. Per-page verdicts live in `screenshots/pages/<page>/comparison.md`.
3. Release gate: controlled visual parity (images stubbed) + body HTML parity, see
   `docs/prompts/homepage/index.md` and the BMAD stories in `docs/bmad/stories/`.

## Related

- [Theme docs index](../index.md)
- [Parity method wiki](../wiki/concepts/design-comuni-parity-method.md)
- [Design Comuni prompt](../prompts/homepage/index.md)


---

## Fonte: `docs/wiki/concepts/fo-folio-links-multilingua.md`

---
qmd: "fo folio links multilingua"
title: "Link FO multilingua — path Folio + FrontofficeUrl"
type: concept
tags: [folio, localization, frontoffice, header, navigation, dry]
created: 2026-06-05
updated: 2026-06-05
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/285"
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/64"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/287"
  - "https://github.com/laraxot/theme_sixteen_fila5/discussions/67"
related:
  - header-authenticated-state.md
  - ../../../../../../docs/wiki/rules/folio-frontoffice-navigation-links.md
  - ../../../../../../docs/wiki/memories/folio-frontoffice-links-localize-url.md
  - ../../../../../../laravel/Modules/Cms/docs/folio-routing-locale.md
status: draft
---

# Link FO multilingua — path Folio + `FrontofficeUrl`

<!--
Supersede: ownership che imponeva route('profile.edit') nel FO chrome.
Linked from: why-profile-edit, D34, HeaderAreaPersonaleLinksContractTest, fo-folio-named-routes-header.
User: «creare laravel/Themes/Sixteen/resources/views/pages/profile/edit.blade.php e' sbagliato! … bmad + second brain + filament blueprint»
-->

## Ownership rule: impostazioni FO (non `pages/profile/` nel tema)

Il chrome Design Comuni «Impostazioni» usa
`FrontofficeRoutes::personalAreaImpostazioni()` → `container0.view`
area-personale/impostazioni (JSON CMS + blocchi owner). **Mai** creare
`Themes/Sixteen/resources/views/pages/profile/edit.blade.php` (alias ripetuto
≥3 volte). Logica account eventualmente in `Modules/User/.../profile/edit.blade.php`
— il tema non la duplica e il FO civico non punta a `route('profile.edit')`.
Canone: [why-profile-edit-blade-must-not-exist.md](../../bmad/knowledge/why-profile-edit-blade-must-not-exist.md) (D34).

## Religione

| Layer | Routing | Link in Blade |
|-------|---------|---------------|
| **Frontoffice** | Folio `resources/views/pages/` | `route('<folio-name>')` verificata con `folio:list`; `FrontofficeUrl` solo CMS/JSON |
| **Backoffice** | Filament | `Resource::getUrl()` / panel routes |
| **API** | Folio `pages/api/` + Action | Path o Action, mai Controller app |

**Vietato** nel menu/header FO e nei blocchi CTA (`cta/ticket`):

- `Themes\Sixteen\Support\FrontofficeUrl` — scope solo CMS/JSON nav (`fromStoredUrl`)
- `route('user.services')`, `route('tests.view', …)` e rotte named modulo per navigazione
- `url('/servizi')` senza prefisso lingua
- Controller + `Route::get` per pagine HTML cittadino

**Consentito** (eccezioni strette):

- `route('logout')` solo se verificata da `php artisan folio:list` come route Folio auth
- Rotte Filament solo in BO

## SSoT codice

`Themes\Sixteen\Support\FrontofficeUrl` resta utility per path CMS/JSON (`path()`, `fromStoredUrl()`); il dropdown utente deve usare named route Folio reali.

| Metodo | Path Folio | Destinazione |
|--------|------------|--------------|
| `services.categories` | `/it/lista-categorie` | Catalogo servizi, route name inglese su pagina Folio esistente |
| `dashboard` | `/it/dashboard` | Pratiche / area utente, Folio User |
| `notifications` | `/it/notifications` | Notifiche, pagina Folio tema Sixteen |
| `FrontofficeRoutes::personalAreaImpostazioni()` | `/it/area-personale/impostazioni` | Impostazioni FO (D34) — **non** `profile.edit` / **non** `pages/profile/` |
| `logout` | `/it/auth/logout` | Logout Folio auth |
| `tests.view` | `/it/tests/{slug}` | **Solo** parity Design Comuni — non header produzione |
| `fromStoredUrl($url)` | — | Normalizza URL CMS (`/it/servizi` → locale corrente) |

## Uso CTA blocchi (mappa homepage)

```blade
{{-- components/blocks/cta/ticket.blade.php — rotta Folio canonica --}}
@php
    $buttonUrl = route('container0.view', ['container0' => 'tickets', 'slug0' => 'create']);
@endphp
<a href="{{ $buttonUrl }}">…</a>
```

## Uso in partial header

```blade
<a href="{{ route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche']) }}">
```

Le label usano chiavi strutturate, es. `pub_theme::header.user.dropdown.notifications.label`.
Breadcrumb listing: `pub_theme::navigation.home` / `homepage.news` / `homepage.events`.

## Perché (zen)

- Il tema **trasporta** URL, non conosce rotte Laravel.
- Folio è il contratto URL; mcamara aggiunge `/{locale}/`.
- Named route Folio verificate evitano drift tra path fisico, locale e header.

## Anti-pattern

```blade
{{-- ❌ rotte named / sandbox tests in produzione --}}
href="{{ \Themes\Sixteen\Support\FrontofficeUrl::personalAreaServices() }}"  {{-- wrapper vietato --}}
href="{{ route('tests.view', ['slug' => 'servizi']) }}"
href="/{{ app()->getLocale() }}/profilo/notifiche"

{{-- ❌ locale hardcoded + path inventato + italiano nel Blade --}}
<a href="/it/profilo/servizi"><span>I miei servizi</span></a>
```

Label corretta (5 livelli: `namespace::context.collection.element.type`):

```blade
<span>{{ __('pub_theme::header.user.dropdown.notifications.label') }}</span>
```

Contratto completo: [fo-folio-named-routes-header.md](domain-01.md) · [fo-header-url-and-translation-contract.md](fo-header-url-and-translation-contract.md)

## Verifica

- Pest: `Themes/Sixteen/tests/Unit/HeaderAreaPersonaleLinksContractTest.php`
- `php artisan folio:list` contiene le named route usate
- Browser: link menu generano URL localizzati senza path inventati `/profilo/*`

## Backlink

- [header-authenticated-state.md](header-authenticated-state.md)
- [why-profile-edit-blade-must-not-exist.md](../../bmad/knowledge/why-profile-edit-blade-must-not-exist.md)
- [Root rule folio-frontoffice-navigation-links](../../../../../../docs/wiki/rules/folio-frontoffice-navigation-links.md)


---

## Fonte: `docs/wiki/concepts/fo-folio-named-routes-header.md`

---
discussions: []
title: "Header FO — named route Folio verificate"
type: concept
tags: [folio, header, routing, named-routes, sixteen]
created: 2026-06-05
updated: 2026-10-22
qmd: "folio named route header container0.view localizeUrl vietato tickets.show"
issues:
  - https://github.com/laraxot/base_fixcity_fila5/issues/289
related:
  - fo-folio-routing-zen.md
  - fo-folio-links-multilingua.md
  - ../../../../../Modules/Fixcity/docs/frontoffice-link-conventions.md
  - ../../../../../Modules/Cms/docs/wiki/concepts/folio-filesystem-routing-no-web-php.md
status: active
---

<!--
Supersedes: mapping 2026-06-10 che vietava area-personale e puntava a dashboard/profile.edit.
Linked from: frontoffice-link-conventions, prompts/04, fo-link-coherence-audit.
User: localizeUrl sbagliato; tickets.show sbagliato; corretta container0.view; non rifarlo.
-->

# Header FO — named route Folio

## Religione (2026-10-22)

SSoT: [frontoffice-link-conventions.md](../../../../../Modules/Fixcity/docs/frontoffice-link-conventions.md).

- Obbligatorio: `route('container0.view'|'container0.index', …)`
- Vietato Blade: `LaravelLocalization::localizeUrl` / `localizeURL`
- Vietato FO: `route('tickets.show'|create|track)`

## Mapping menu autenticato

| Voce UI | `route()` |
|---------|-----------|
| I miei servizi | `services.categories` |
| Le mie pratiche | `container0.view` area-personale/pratiche |
| Notifiche | `container0.view` area-personale/notifiche |
| Impostazioni | `container0.view` area-personale/impostazioni |
| Esci (POST) | `logout` |
| Esci (GET conferma) | `auth.logout` |
| Accedi | `login` / `auth.login` |

```blade
<a href="{{ route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche']) }}" role="menuitem">
    <span>{{ __('pub_theme::header.user.dropdown.notifications.label') }}</span>
</a>
```

Path da JSON CMS: `FrontofficeUrl::fromStoredUrl()` — non la facciata Mcamara.


---

## Fonte: `docs/wiki/concepts/header-color-parity.md`

---
title: "header color parity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header color parity"
issues: []
discussions: []
status: draft
---

# Header color parity — Design Comuni (kit statico)

## Fonti ufficiali (ordine consigliato)

- Repository HTML/CSS di riferimento: [italia/design-comuni-pagine-statiche](https://github.com/italia/design-comuni-pagine-statiche) (pagine in `src/` / build su GitHub Pages).
- Anteprima pubblicata: [Design Comuni — pagine statiche](https://italia.github.io/design-comuni-pagine-statiche/) (es. flusso segnalazione: `sito/segnalazione-01-privacy.html`, `sito/segnalazione-02-dati.html`, …).

## Due contesti visivi (non mescolare)

### 1) Sito comunale “standard”

Bande blu istituzionali (slim + center + navbar coerenti con Bootstrap Italia / modello comuni). Token di riferimento nel tema: import in `resources/css/app.css` (`design-comuni-global.css`, ecc.).

### 2) Flusso “Segnalazione disservizio” (wizard)

Dal kit statico (es. [segnalazione-02-dati](https://italia.github.io/design-comuni-pagine-statiche/sito/segnalazione-02-dati.html)):

- **Fascia slim** (regione / utilità): toni **verdi** del modello segnalazioni (es. `#00402b` / varianti da token), testo chiaro dove previsto dal prototipo.
- **Fascia menu principale** (`.it-header-navbar-wrapper`) su `segnalazione-crea`: **fondo verde `#007a52` come logo/slogan**, link bianchi, hover/focus verde piu scuro. Non usare sfondo blu e non usare fascia bianca.

## Implementazione nel tema Sixteen (DRY + KISS)

1. **Markup:** solo `resources/views/components/sections/header/v1.blade.php` (owner per `<x-section slug="header" />`).
2. **Bootstrap Italia 2.x:** sulla navbar del flusso test `tests/segnalazione-crea`, non aggiungere `theme-light-desk`: quella classe riporta verso la variante chiara e favorisce regressioni bianco/blu.
3. **CSS:** regole dedicate in **`resources/css/app.css`** sotto il modificatore **`.it-header-wrapper.is-segnalazione-crea`**, in fondo alla cascata. Devono coprire wrapper, `.navbar`, liste, `.nav-item`, `.nav-link` e `.nav-link span`.
4. **Moduli (wizard):** niente colori header inline nel widget Filament — parity solo lato tema.

## Anti-pattern (da non reintrodurre)

- `theme-light-desk` su `segnalazione-crea`: reintroduce la variante chiara e puo lasciare blu Bootstrap Italia come fallback.
- Cambiare solo un blocco generico `.it-header-navbar-wrapper` in `app.css`: esistono blocchi duplicati successivi; serve una regola finale scoped a `.it-header-wrapper.is-segnalazione-crea`.
- File CSS pubblicati a mano sotto `/themes/Sixteen/css/...` non presenti nel build: rischio **404**; preferire import Vite in `app.css`.

## Collegamenti

- [header design comuni code analysis](./header-design-comuni-code-analysis.md): analisi file/regole per parità header globale (story 7-107)
- [header section owner rule](../../../../../../docs/wiki/concepts/header-section-owner-rule.md)
- [header authenticated state](./header-authenticated-state.md)
- [header slim dropdown behavior](./header-slim-dropdown-behavior.md)
- [Wiki log tema](../log.md)


---

## Fonte: `docs/wiki/manuals-ruoli-e-cap-docs.md`

# Manuali per ruolo e cap docs — second brain (tema Sixteen)

Regola Marco 2026-12-26: un manuale per ogni tipo di utente reale
più il guest non loggato in `docs/manuals/`; ogni `docs/` al
massimo **100 `.md` ricorsivi** e **10 sottocartelle totali
ricorsive** (interpretazione prudente: tutte le cartelle sotto
`docs/`, `docs/` esclusa, `manuals/assets/` conta). Guard:
`scripts/guard-docs-count.sh` (entrambi i limiti).

Tipi reali per un tema: guest non loggato (pagine pubbliche),
utente loggato (area riservata presentata dal tema, funzioni dei
moduli), admin della base ospite (nessun pannello tema proprio
verificato), superadmin/sviluppatore (monta e mantiene il tema).
In Fabrino Sixteen è dichiarato `pub_theme` ma **non montato**:
nessuno dei quattro lo usa lì finché montaggio e URL reale non
sono verificati; commercialista, operaio e cliente non hanno un
rapporto col tema, solo coi moduli della base.

Consolidamento BMAD/second brain: vicino al cap fondere frammenti
e duplicati in pagine canoniche `docs/wiki/` spostando il
contenuto senza perdere conoscenza, aggiornare indice e link,
nomi semantici senza date, screenshot solo reali dopo montaggio.
— Rat-Man
