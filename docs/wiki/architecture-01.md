# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/architecture/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
---

# Architecture Documentation Index

**Theme**: Sixteen  
**Last Updated**: 2026-04-01  
**Status**: ✅ Active

---

## 📚 Core Architecture Documents

### Layout & Routing
| Document | Description | Cross-References |
|----------|-------------|------------------|
| [x-page-data-bag-only.md](../wiki/concepts/x-page-data-bag-only.md) | **Religione:** `<x-page>` solo `side`/`slug`/`data` | → [ADR cms-x-page-opaque-data-bag](../../../../docs/wiki/decisions/cms-x-page-opaque-data-bag.md) |
| [folio-page-pattern.md](../folio-page-pattern.md) | Folio shell + CMS blocks | → x-page-data-bag-only |
| [PAGE_ROUTING_ARCHITECTURE.md](./PAGE_ROUTING_ARCHITECTURE.md) | Folio + Volt routing with [slug].blade.php | → [ARCHITECTURAL_DECISIONS.md](../design-comuni/ARCHITECTURAL_DECISIONS.md), → [LAYOUT_ARCHITECTURE_MAP.md](./LAYOUT_ARCHITECTURE_MAP.md) |
| [LAYOUT_ARCHITECTURE_MAP.md](./LAYOUT_ARCHITECTURE_MAP.md) | Layout hierarchy and components | → [PAGE_ROUTING_ARCHITECTURE.md](./PAGE_ROUTING_ARCHITECTURE.md), → [component-namespace.md](architecture-01.md) |
| [component-namespace.md](architecture-01.md) | pub_theme:: namespace convention | → [LAYOUT_ARCHITECTURE_MAP.md](./LAYOUT_ARCHITECTURE_MAP.md) |

### Design Comuni & token PA
| Document | Description | Cross-References |
|----------|-------------|------------------|
| [fo-pa-tokens-uniformity.md](./fo-pa-tokens-uniformity.md) | **Religione:** no hex per `body[data-page]`; token + `.fo-filament-form-shell` | → [filament-pa-design-colors.md](../../../Modules/Xot/docs/wiki/concepts/filament-pa-design-colors.md), → [auth-login-ux-design-wcag.md](../wiki/design/auth-login-ux-design-wcag.md) |
| [css-filename-english-naming.md](./css-filename-english-naming.md) | **Religione:** path CSS solo inglese (`civic-design-*`, `ticket-parity.css`) | → [css-filenames-english-no-italian.md](../../../../docs/wiki/decisions/css-filenames-english-no-italian.md) |
| [ARCHITECTURAL_DECISIONS.md](../design-comuni/ARCHITECTURAL_DECISIONS.md) | Philosophy, Zen, 10 key decisions | → [PAGE_ROUTING_ARCHITECTURE.md](./PAGE_ROUTING_ARCHITECTURE.md), → [MASTER_IMPLEMENTATION_PLAN.md](../design-comuni/MASTER_IMPLEMENTATION_PLAN.md) |
| [MASTER_IMPLEMENTATION_PLAN.md](../design-comuni/MASTER_IMPLEMENTATION_PLAN.md) | 38 pages implementation plan | → [ARCHITECTURAL_DECISIONS.md](../design-comuni/ARCHITECTURAL_DECISIONS.md), → [HTML_PARITY_VERIFICATION_REPORT.md](../design-comuni/HTML_PARITY_VERIFICATION_REPORT.md) |
| [HTML_PARITY_VERIFICATION_REPORT.md](../design-comuni/HTML_PARITY_VERIFICATION_REPORT.md) | HTML parity verification tool & reports | → [MASTER_IMPLEMENTATION_PLAN.md](../design-comuni/MASTER_IMPLEMENTATION_PLAN.md) |
| [PARITY_SESSION_SUMMARY.md](../design-comuni/PARITY_SESSION_SUMMARY.md) | Session summary with html_parity_check.py tool | → [HTML_PARITY_VERIFICATION_REPORT.md](../design-comuni/HTML_PARITY_VERIFICATION_REPORT.md) |

---

## 🎯 Key Principles

### 1. DRY (Don't Repeat Yourself)
- ✅ ONE `[slug].blade.php` for ALL pages
- ✅ 47 reusable blocks for 38 pages
- ✅ JSON content, NOT hardcoded HTML

### 2. KISS (Keep It Simple, Stupid)
- ✅ Dynamic slug routing
- ✅ Simple mount($slug) → load JSON → render
- ✅ Minimal blade files

### 3. Forward-Only Git
- ✅ Study old versions for understanding
- ✅ NEVER restore/revert old commits
- ✅ Always move forward with improvements

### 4. Frontend Dependency Resolution In Monorepo
- ✅ `Sixteen` is the Vite root for the public frontend bundle
- ✅ If the theme imports JS files from another module, bare imports inside those files must still resolve through the theme toolchain
- ✅ For external packages like `lit` and `leaflet`, prefer explicit `resolve.alias` entries in `vite.config.js` when the importer is outside `laravel/Themes/Sixteen/`
- ❌ Do not assume sibling modules can see `laravel/Themes/Sixteen/node_modules` automatically

### 5. English-Only File Naming
- ✅ **Tutti i file** (CSS, Blade, JS, PHP, JSON) in inglese
- ✅ `ticket-parity.css` ✅, `segnalazione-parity.css` ❌
- ✅ Model `Ticket` → file `ticket-*.css` → cartella `ticket/`
- ❌ Italian terms: `segnalazione`, `argomenti`, `servizi`, `comuni`, `amministrazione`
- Rule: [no-italian-component-names.md](../wiki/rules/no-italian-component-names.md)
- Memory: `docs/wiki/memories/english-only-file-naming.md`

### Lit Rule
- Lit official docs recommend installing the `lit` npm package and importing it directly from JavaScript modules
- In this repository that installation boundary is the theme bundle actually running Vite
- When a Geo-owned Lit component is imported by the Sixteen bundle, the theme must expose `lit` to Rollup/Vite even though the source file lives under `Modules/Geo`

### Build And Publish Rule
- `npm run build` generates the new theme manifest and hashed assets under `laravel/Themes/Sixteen/public/`
- `npm run copy` must force-overwrite `public_html/themes/Sixteen/manifest.json` and the compiled assets, otherwise Laravel may keep serving an old JS entry even after a successful build
- If the browser is still loading an older hashed bundle, inspect both manifests:
  - `laravel/Themes/Sixteen/public/manifest.json`
  - `public_html/themes/Sixteen/manifest.json`



### Runtime Manifest Verification

Before blaming PHP, Composer, Debugbar, Livewire, or Alpine, verify the exact bundle loaded by the page:

```bash
curl -s http://127.0.0.1:8000/it/segnalazione-crea -o /tmp/seg-current.html
rg -n "assets/app-[A-Za-z0-9_-]+\.js" /tmp/seg-current.html
cd laravel && php artisan tinker --execute="dump(['public_path' => public_path(), 'vite_app' => json_decode(file_get_contents(public_path('themes/Sixteen/manifest.json')), true)['resources/js/app.js']['file'] ?? null]);"
```

In this repository `public_path()` resolves to `public_html`, not `laravel/public`. Treat `laravel/public/themes/Sixteen/manifest.json` as non-authoritative unless the runtime `public_path()` says otherwise.

### Filament + Lit Rule
- If a Geo Filament field selects a Lit renderer, the field still remains Filament-governed on the PHP side
- The theme only bundles and publishes the Web Component assets
- The field chooses the renderer; the theme does not choose field behavior

---

## 📁 Allowed Directory Structure

```
laravel/Themes/Sixteen/resources/views/pages/
├── [container0]/       ✅ CMS dynamic pages
├── [slug].blade.php    ✅ Dynamic route
├── auth/              ✅ Authentication
├── tests/             ✅ Design Comuni
└── index.blade.php    ✅ Homepage
```

### ❌ DELETED (Not Allowed)
```
❌ administration/  ❌ news/  ❌ services/  ❌ home.blade.php
❌ ambiente/        ❌ pages/ ❌ sport/     ❌ homepage.blade.php
❌ article/         ❌ profile/ ❌ tickets/  ❌ prova01.blade.php
❌ articles/        ❌ salute/ ❌ turismo/   ❌ segnalazioni.blade.php
❌ categories/      ❌ segnalazioni/ ❌ show.blade.php
❌ cultura/         ❌ dashboard/    ❌ counter.blade.php
❌ eventi/          ❌ famiglia/    ❌ bootstrap-italia-showcase.blade.php
❌ genesis/         ❌ lavoro/
❌ learn/           ❌ mobilita/
```

---

## 🔗 External References

- **QWEN.md**: Project-wide rules and memories
- **MODULE_DOCS_INDEX.md**: Master documentation index
- **BMad Documents**: `_bmad-output/design-comuni-*.md`

---

## 📊 Metrics

| Metric | Count |
|--------|-------|
| Architecture Docs | 10+ |
| Design Comuni Docs | 15+ |
| Cross-References | 30+ |
| Bidirectional Links | ✅ All docs |

---

**Maintained By**: Architecture Team  
**Last Review**: 2026-04-01  
**Next Review**: After each major architecture change
| Lingua | Link |
|--------|------|
| 🇮🇹 Presentazione | Questo file (`README.md`) |
| 🇬🇧 Business card | [docs/readme-en.md](domain-01.md) |
| 📚 Wiki tecnica | [./docs/wiki/](..) |

---
**Modulo** `Sixteen` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


---

## Fonte: `docs/architecture/cms-driven-blocks.md`

---
title: "CMS DRIVEN BLOCKS"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "CMS DRIVEN BLOCKS"
issues: []
discussions: []
status: draft
---

# CMS-Driven Blocks Philosophy

> **Date:** 2026-04-13
> **Related:** [CSS Scoping Rule](architecture-01.md) · [HTML Parity](./HTML-PARITY-RULE.md) · [Page Routing](architecture-01.md)

## The Rule

**I blocchi riutilizzabili si definiscono nel JSON della pagina CMS, NON si hardcodano nelle blade.**

```php
// ✅ CORRECT — La blade itera blocchi dal JSON
@foreach($blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach

// ❌ WRONG — Contatti hardcoded nella blade
<div class="bg-grey-card shadow-contacts">
    <x-bootstrap-italia.contacts-card :contacts="$contacts" />
</div>
```

## Perché (Visione / Filosofia / Zen)

### 1. Separazione Contenuto / Presentazione

La blade è **renderer**, non **decisore**. Non deve sapere quali blocchi mostrare.

| Livello | Responsabilità | Dove |
|---|---|---|
| CMS (JSON/DB) | **Quali** blocchi e in quale ordine | `Page.blocks` / `Page.content_blocks` |
| Blade | **Come** renderizzare ogni blocco | `views/components/blocks/` |
| CSS | **Come** appare ogni blocco | `segnalazione-parity.css` |

### 2. Composable Pages

Un editor CMS può:
- Aggiungere/rimuovere il contacts card senza toccare codice
- Cambiare l'ordine dei blocchi
- Aggiungere blocchi nuovi senza deploy

### 3. DRY + Single Source

Un solo componente Blade: `components/blocks/contacts/default.blade.php`
Configurato nel JSON della pagina:

```json
{
  "blocks": [
    {
      "type": "contacts",
      "view": "pub_theme::components.blocks.contacts.default",
      "data": {
        "heading": "Contatta il comune",
        "items": [
          {"type": "faq", "url": "/faq"},
          {"type": "assistenza", "url": "/assistenza"},
          {"type": "phone", "value": "05 0505"}
        ]
      }
    }
  ]
}
```

### 4. Zen del CMS

> "La pagina è i suoi blocchi. Il CMS definisce i blocchi.
> La blade non inventa, non decide — solo rende."

### 5. Il Contatto Duplicato (Anti-Pattern)

Il contacts card è duplicato in **14+ file blade**:

```
segnalazione-01-privacy.blade.php
segnalazione-02-dati.blade.php
segnalazione-03-riepilogo.blade.php
segnalazione-04-conferma.blade.php
segnalazione-crea (create-ticket-wizard.blade.php)
homepage.blade.php
elenco.blade.php
rating/default.blade.php
...
```

**Soluzione**: Ogni pagina CMS carica i suoi blocchi dal JSON. La blade del wizard (`create-ticket-wizard.blade.php`) NON deve avere contatti hardcoded — il contacts card viene dal blocco CMS.

## Come Funziona

### Page Model

```php
// Page::getBlocksBySlug('tests.segnalazione-crea', 'content')
// → Legge Page.blocks JSON dal DB
// → Restituisce array di BlockData con type, view, data
```

### Blade Page

```blade
{{-- pages/tests/[slug].blade.php — o pages/[container0]/[slug].blade.php —}}
@php
    $blocks = \Modules\Cms\Models\Page::getBlocksBySlug($this->pageSlug, 'content');
@endphp

@foreach($blocks as $block)
    @include($block->view, ['data' => $block->data])
@endforeach
```

### Contatti nel JSON

Nel Filament admin panel, quando si configura la pagina:
1. Aggiungi blocco "Contacts"
2. Configura heading, items (FAQ, Assistenza, Telefono, Appuntamento)
3. Salva → il JSON va nel DB
4. La blade rende automaticamente

## Componente Riutilizzabile

Creato: `components/bootstrap-italia/contacts-card.blade.php`

Questo componente **esiste** per essere incluso dai blocchi CMS, NON per essere chiamato direttamente dalle blade di pagina.

## Files

- Componente: `Themes/Sixteen/resources/views/components/bootstrap-italia/contacts-card.blade.php`
- Block: `Themes/Sixteen/resources/views/components/blocks/contacts/default.blade.php`
- Page Model: `Modules/Cms/app/Models/Page.php`
- HasBlocks Trait: `Modules/Cms/app/Models/Traits/HasBlocks.php`

## Docs Links
- [CSS Scoping Rule](architecture-01.md)
- [HTML Parity](./HTML-PARITY-RULE.md)
- [Page Routing](architecture-01.md)
- [XotBaseWizard Philosophy](../../../Modules/Fixcity/docs/XOTBASE-WIZARD-PHILOSOPHY.md)


---

## Fonte: `docs/architecture/component-namespace.md`

---
title: "component namespace"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component namespace"
issues: []
discussions: []
status: draft
---

# Component Namespace Architecture - DRY + KISS

> **Perché usiamo `<x-pub_theme::*>` e NON `<x-sixteen::*>`**

## 📋 Panoramica

**Data:** 2026-04-01  
**Stato:** ✅ Documentato  
**Tipo:** Architettura namespace componenti

---
## 🐛 Errori da Evitare

### ❌ ERRORE 1: Usare `<x-sixteen::page>`

```blade
{{-- ❌ SBAGLIATO: Namespace "sixteen" non esiste --}}
<x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />
```

**Perché è sbagliato:**
1. Il namespace `sixteen` **NON è registrato**
2. Il tema può cambiare (Sixteen, Zero, etc.)
3. Violazione principio DRY

---

### ❌ ERRORE 2: Usare `<x-sixteen::page>` invece di `<x-page>`

```blade
{{-- ❌ SBAGLIATO: Nome componente errato --}}
<x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />

{{-- ✅ CORRETTO: Componente registrato --}}
<x-page side="content" :slug="$pageSlug" :data="$data" />
```

**Perché è sbagliato:**
1. Il componente è registrato come `page`, NON `sixteen::page`
2. Laravel Blade usa alias: `Blade::alias(..., 'pub_theme::page')`
3. Sintassi corretta: `<x-page>` o `<x-pub_theme::page>`

---

## ✅ SOLUZIONE: Architettura Corretta

### Namespace Registrati

**File:** `laravel/Themes/Sixteen/app/Providers/ThemeServiceProvider.php`

```php
// Line 94: Register views with 'pub_theme' namespace
$this->loadViewsFrom(__DIR__.'/../../resources/views', 'pub_theme');

// Line 238: Register component namespace
Blade::componentNamespace($componentNamespace, 'pub_theme');

// Line 242: Register page component alias
Blade::alias('Themes\Sixteen\View\Components\Page', 'pub_theme::page');
```

---

### Perché `pub_theme` e NON `sixteen`

#### 1. **Portabilità del Tema**

Il namespace `pub_theme` è **agnostico** - può puntare a qualsiasi tema:

```php
// config/local/fixcity/xra.php
'pub_theme' => 'Sixteen',  // Può diventare 'Zero', 'Seventeen', etc.
```

**Vantaggi:**
- ✅ Cambi tema senza modificare le viste
- ✅ Codice riutilizzabile
- ✅ DRY rispettato

**Se usassi `sixteen`:**
```blade
{{-- ❌ Con namespace fisso --}}
<x-sixteen::page />  <!-- Se cambi tema, devi modificare TUTTE le viste -->

{{-- ✅ Con namespace dinamico --}}
<x-pub_theme::page />  <!-- Se cambi tema, cambi solo la config -->
```

---

#### 2. **Alias Componenti**

Laravel permette alias per componenti:

```php
// ThemeServiceProvider.php Line 242
Blade::alias('Themes\Sixteen\View\Components\Page', 'pub_theme::page');
```

**Risultato:**
- `<x-page>` → Risolto a `pub_theme::page`
- `<x-pub_theme::page>` → Esplicito, stesso risultato

**Perché `<x-page>` è preferibile:**
- ✅ Più corto
- ✅ Più leggibile
- ✅ Laravel risolve automaticamente il namespace

---

### Gerarchia Namespace

```
Blade Component Resolution:

1. <x-page>
   ↓
   Laravel cerca alias → 'pub_theme::page'
   ↓
   ThemeServiceProvider → loadViewsFrom('pub_theme')
   ↓
   Themes/Sixteen/resources/views/components/page.blade.php

2. <x-pub_theme::page>
   ↓
   Esplicito namespace 'pub_theme'
   ↓
   ThemeServiceProvider → loadViewsFrom('pub_theme')
   ↓
   Themes/Sixteen/resources/views/components/page.blade.php

3. <x-sixteen::page>  ← ❌ ERRORE!
   ↓
   Namespace 'sixteen' NON registrato
   ↓
   EXCEPTION: View [sixteen::page] not found
```

---

## 📚 Componenti Registrati

### Namespace `pub_theme`

**File:** `ThemeServiceProvider.php`

```php
// Line 94: Views namespace
$this->loadViewsFrom(__DIR__.'/../../resources/views', 'pub_theme');

// Line 238: Components namespace
Blade::componentNamespace($componentNamespace, 'pub_theme');

// Line 242: Component alias
Blade::alias('Themes\Sixteen\View\Components\Page', 'pub_theme::page');

// Line 245-247: Anonymous components
Blade::anonymousComponentPath($componentsPath, 'pub_theme');
```

---

### Componenti Disponibili

| Componente | Uso Corretto | Uso Sbagliato |
|------------|--------------|---------------|
| Page | `<x-page>` o `<x-pub_theme::page>` | `<x-sixteen::page>` |
| Header | `<x-section slug="header" />` | `<x-sixteen::header>` |
| Footer | `<x-section slug="footer" />` | `<x-sixteen::footer>` |
| Blocks | `<x-pub_theme::blocks.*>` | `<x-sixteen::blocks.*>` |
| Layouts | `<x-layouts.app>` | `<x-sixteen::layouts.app>` |

---

## 🎯 Best Practices

### 1. Usa `<x-page>` (senza namespace)

```blade
{{-- ✅ CORRETTO: Laravel risolve automaticamente --}}
<x-page side="content" :slug="$pageSlug" :data="$data" />

{{-- ❌ SBAGLIATO: Namespace non necessario --}}
<x-pub_theme::page side="content" :slug="$pageSlug" :data="$data" />
```

**Perché:**
- ✅ Più corto e leggibile
- ✅ Laravel usa l'alias registrato
- ✅ Se cambi namespace, Laravel aggiorna automaticamente

---

### 2. Usa `<x-pub_theme::blocks.*>` per i blocchi

```blade
{{-- ✅ CORRETTO: Namespace esplicito per blocchi --}}
<x-pub_theme::blocks.hero.homepage
    :title="$block['title']"
    :subtitle="$block['subtitle']"
/>

{{-- ❌ SBAGLIATO: Namespace "sixteen" --}}
<x-sixteen::blocks.hero.homepage />
```

**Perché:**
- ✅ `pub_theme` è il namespace standard
- ✅ Portabile tra temi diversi
- ✅ DRY rispettato

---

### 3. Usa `<x-section>` per Header/Footer

```blade
{{-- ✅ CORRETTO: Section component --}}
<x-section slug="header" />
<x-section slug="footer" tpl="slim" />

{{-- ❌ SBAGLIATO: Componenti diretti --}}
<x-pub_theme::header />
<x-pub_theme::footer />
```

**Perché:**
- ✅ `<x-section>` è un wrapper che carica sezioni dinamiche
- ✅ Permette di cambiare header/footer via JSON
- ✅ Flessibilità massima

---

## 🔄 Flusso Rendering

### Componente `<x-page>`

```
1. Blade: <x-page side="content" :slug="$pageSlug" :data="$data" />
   ↓
2. Laravel: Cerca alias → 'pub_theme::page'
   ↓
3. ThemeServiceProvider: loadViewsFrom('pub_theme')
   ↓
4. File: Themes/Sixteen/resources/views/components/page.blade.php
   ↓
5. Carica JSON: config/local/fixcity/database/content/pages/{slug}.json
   ↓
6. Renderizza blocchi: @foreach($blocks as $block)
   ↓
7. Include view: @includeIf($blockData['view'])
   ↓
8. Response: HTML completo
```

---

## 📊 Confronto Architetture

### Architettura SBAGLIATA

```blade
{{-- Namespace fisso "sixteen" --}}
<x-sixteen::page />
<x-sixteen::header />
<x-sixteen::footer />
<x-sixteen::blocks.hero />

Problemi:
❌ Namespace "sixteen" non registrato
❌ Se cambi tema, devi modificare TUTTE le viste
❌ Violazione DRY
❌ Codice non portabile
```

---

### Architettura CORRETTA

```blade
{{-- Namespace dinamico "pub_theme" --}}
<x-page />                          {{-- Alias automatico --}}
<x-section slug="header" />         {{-- Section wrapper --}}
<x-section slug="footer" />         {{-- Section wrapper --}}
<x-pub_theme::blocks.hero />        {{-- Namespace esplicito --}}

Vantaggi:
✅ Namespace "pub_theme" registrato
✅ Cambi tema → cambi solo config
✅ DRY rispettato
✅ Codice portabile
```

---

## 🎯 Principi Applicati

### 1. DRY (Don't Repeat Yourself)

**Prima (SBAGLIATO):**
```blade
<!-- Se cambi tema, devi modificare 100+ file -->
<x-sixteen::page />
<x-sixteen::header />
<x-sixteen::footer />
```

**Dopo (CORRETTO):**
```blade
<!-- Se cambi tema, cambi solo config/xra.php -->
<x-page />
<x-section slug="header" />
<x-section slug="footer" />

<!-- config/local/fixcity/xra.php -->
'pub_theme' => 'Zero'  <!-- Da 'Sixteen' a 'Zero' -->
```

---

### 2. KISS (Keep It Simple, Stupid)

**Prima (COMPLESSO):**
```blade
<x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />
```

**Dopo (SEMPLICE):**
```blade
<x-page side="content" :slug="$pageSlug" :data="$data" />
```

**Vantaggi:**
- ✅ 10 caratteri in meno
- ✅ Più leggibile
- ✅ Laravel fa il lavoro pesante

---

### 3. Separation of Concerns

| Layer | Responsabilità | Namespace |
|-------|----------------|-----------|
| Theme Config | Definire tema attivo | `config/xra.php` |
| Theme Service | Registrare namespace | `ThemeServiceProvider` |
| Blade Views | Usare componenti | `<x-page>`, `<x-pub_theme::*>` |
| Components | Implementazione | `resources/views/components/` |

---

## 📖 Esempi Pratici

### Esempio 1: Homepage

```blade
{{-- ✅ CORRETTO --}}
<x-layouts.app>
    @volt('tests.view')
        <x-page side="content" :slug="$pageSlug" :data="$data" />
    @endvolt
</x-layouts.app>

{{-- ❌ SBAGLIATO --}}
<x-layouts.app>
    @volt('tests.view')
        <x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />
    @endvolt
</x-layouts.app>
```

---

### Esempio 2: Blocco Hero

```blade
{{-- ✅ CORRETTO --}}
<x-pub_theme::blocks.hero.homepage
    :title="$block['title']"
    :subtitle="$block['subtitle']"
    :image="$block['image']"
/>

{{-- ❌ SBAGLIATO --}}
<x-sixteen::blocks.hero.homepage
    :title="$block['title']"
    :subtitle="$block['subtitle']"
/>
```

---

### Esempio 3: Section Header

```blade
{{-- ✅ CORRETTO --}}
<x-section slug="header" />

{{-- ❌ SBAGLIATO --}}
<x-pub_theme::header />
<x-sixteen::header />
```

---

## ✅ Checklist Verifica

### Per Nuovi Componenti

```markdown
- [ ] Usa namespace `pub_theme` (NON `sixteen`)
- [ ] Componente registrato in ThemeServiceProvider
- [ ] Alias definito se necessario
- [ ] Documentato con link bidirezionali
```

### Per Nuove Viste

```markdown
- [ ] Usa `<x-page>` (NON `<x-sixteen::page>`)
- [ ] Usa `<x-section slug="*" />` per header/footer
- [ ] Usa `<x-pub_theme::blocks.*>` per blocchi
- [ ] Namespace esplicito solo per blocchi
```

---

## 🔗 Documenti Correlati

- [Layout Architecture](architecture-01.md)
- [Page Component Architecture](architecture-01.md)
- [Blocks Implementation](../blocks-implementation.md)
- [ThemeServiceProvider](../../app/Providers/ThemeServiceProvider.php)
- [Replikate.txt](../prompts/replikate.txt)

---

## 🎓 Lezioni Apprese

### Architettura

1. **Namespace dinamici:** `pub_theme` può puntare a qualsiasi tema
2. **Alias Blade:** `<x-page>` più corto di `<x-pub_theme::page>`
3. **Sezioni dinamiche:** `<x-section>` per header/footer

### Manutenibilità

1. **Cambi tema:** 1 file config vs 100+ viste
2. **Codice portabile:** Stesse viste, temi diversi
3. **DRY:** Namespace una volta, usato ovunque

### Best Practices

1. **Sempre `pub_theme`:** Mai namespace fissi (`sixteen`)
2. **Alias automatici:** `<x-page>` preferibile
3. **Documentazione:** Spiegare il "perché", non solo il "come"

---

**Data:** 2026-04-01  
**Versione:** 1.0  
**Stato:** ✅ Completato

---

*"Namespace dinamico 'pub_theme', NON fisso 'sixteen'"*  
*"<x-page> preferibile a <x-pub_theme::page>"*  
*"DRY + KISS + Portabilità"*


---

## Fonte: `docs/architecture/css-scoping-rule.md`

---
title: "CSS SCOPING RULE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-11
qmd: "CSS SCOPING RULE specificita body:has data-dc gap row bootstrap blocco inline style"
issues: []
discussions: []
status: draft
---

# CSS Scoping Rule

Related:
- [HTML parity body policy](domain-01.md)
- [Page routing architecture](architecture-01.md)
- [Theme docs index](domain-01.md)
- [Fixcity parity rule](../../../../Modules/Fixcity/docs/html-body-parity-rule.md)
- [Agent parity rule](../../../../bashscripts/ai/.agents/docs/rules/html-parity.md)

## Componenti, non pagine

`main[data-page="domande-frequenti"]` è sbagliato. Il riferimento
[design-comuni-pagine-statiche](https://github.com/italia/design-comuni-pagine-statiche)
veste `.cmp-input-search`, `.cmp-accordion`, `.cmp-rating`, `.cmp-contacts`
una volta, su ogni pagina. Il nome della pagina non è uno scope: copiare
la stessa regola per FAQ, novità ed eventi ingrandisce il CSS e lo fa divergere.

Bootstrap Italia resta solo il riferimento tipografico. Non si carica il suo CSS.
Lo stack che dipinge quei componenti è Tailwind, Alpine, Lit, DaisyUI, Flowbite.
Lo scope unico è `.page-content[data-dc]`, il perimetro Design Comuni, non `data-page`.

`data-page` può restare sul `<main>` per i test. Non si scrive nei selettori.

### Piano

1. Fatto: il blocco FAQ in `06-page-cards-and-listing.css` è tolto. `20-dc-components.css` veste i componenti condivisi della pagina di contenuto (`.cmp-input-search`, `.cmp-accordion`, `.cmp-rating`, `.cmp-contacts`, `.bg-primary`, `.bg-grey-card`). Nessuna classe di pagina.
2. Da fare, stesso gesto: `blog/index`, `events-page` e i file che ancora contengono `main[data-page=` (`07`, `08`, `topics-parity`, `argomenti-parity`). La registrazione non usa più `main[data-page="auth-register"]`.
3. Parere e contatti sono i partial `dc-rating` e `dc-contacts`, gli stessi di ogni pagina di contenuto. Il foglio li veste una volta. La griglia Bootstrap nel markup va sostituita quando si tocca il partial, non con un selettore di pagina.

## Rule

Per parity con Design Comuni:

1. Il tag `<body>` resta sempre plain.
2. Non si usano classi o wrapper pagina-specifici inventati.
3. Lo scoping CSS/JS deve partire dal wrapper canonico del progetto:
   `div.page-content[data-slug="..."][data-side="content"]`.
4. `tests-view-wrapper` non e un hook valido di parity: e un dettaglio infrastrutturale Volt/Livewire, instabile e non presente nel reference HTML.
5. Se nel DOM compaiono marker anomali tipo `|---LINE:37---|`, prima pulire le cache con `php laravel/artisan view:clear` e `php laravel/artisan optimize:clear`, poi rivalutare il markup.
6. Per ridurre token e churn, partire da hook runtime reali (`data-slug`, wrapper del widget, classi Filament del wizard) e da screenshot mirati mobile/tablet prima di leggere documentazione ampia.

## Correct pattern

```blade
<div class="page-content content" data-slug="{{ $pageSlug }}" data-side="content">
    @foreach($blocks as $block)
        @include($block->view, array_merge($data, ['data' => $block->data]))
    @endforeach
</div>
```

```css
.page-content[data-slug="tests.segnalazione-02-dati"] .steppers-header {
  /* page-specific parity rules */
}
```

## Wrong pattern

```html
<body class="page-tests-segnalazione-02-dati">
```

```blade
<div class="tests-view-wrapper">
```

```css
.tests-view-wrapper .steppers-header {
  /* coupled to runtime wrapper */
}
```

## Why

- `page-content[data-slug]` e semantico, stabile e gia usato nel Cms.
- `tests-view-wrapper` compare per esigenze di rendering runtime, non di dominio.
- La parity si misura contro il DOM di riferimento, non contro wrapper tecnici interni.
- Il wrapper canonico risolve anche il vincolo Livewire del singolo root element senza introdurre hook sbagliati.

## Enforcement

- Se una pagina test non ha `page-content[data-slug]`, va aggiunto il wrapper canonico.
- Se un CSS usa `tests-view-wrapper`, va migrato.
- Se una doc propone `tests-view-wrapper`, va corretta.

See also:
- [HTML parity body policy](domain-01.md)
- [Page routing architecture](architecture-01.md)
- [Theme docs index](domain-01.md)


## Nota Design Comuni /tests (2026-10-13)
Per le pagine con chrome Design Comuni (`pages/tests/*` e le pagine reali con JSON `layout` design-comuni*) lo scope degli stili generati e' `body:has(.page-content[data-dc])`: il `<body>` resta plain e lo scope dipende dal wrapper `data-dc` (DCP-32, decision-log D16); fino al 2026-10-13 era `.page-content[data-slug*="tests."]`. Il wrapper
canonico e' `div.page-content` (con `data-slug` e `data-dc`). Header, footer, modale di ricerca e skiplink stanno fuori da `page-content` ma dentro lo stesso body, quindi sono coperti dallo stesso scope
(provato con scope solo su `<main>`: footer 76,6% contro 100%). Shell: `components/layouts/app.blade.php`. Dettagli: `docs/bmad/decisions/parity-root-cause-and-guardrails.md`.

## Specificità: il `<style>` di un blocco perde contro lo scope (2026-11-11)

Lo scope di sopra ha un costo: ogni regola di Bootstrap generata diventa `body:has(.page-content[data-dc]) .row`, e `:has()` conta
come la specificità del suo argomento, quindi **0,3,1** (`.page-content[data-dc]` pesa 0,2,0, più `body` e `.row`). Un `<style>` scritto dentro un
blocco con `.mio-blocco__grid { display: grid }` (0,1,0) o `.mio-blocco__grid > [class*="col-"] { padding: 0 }` (0,2,0) **non vince mai**, anche se
viene dopo nel documento. Gli errori non si vedono: il blocco «Novità» della home dichiarava una griglia `auto-fill`, ma la riga restava `display: flex`
con colonne da `col-md-6 col-xl-4` e il suo `gap: 1.5rem` **si sommava** al gutter `g-4` (3 × 440 + 2 × 24 = 1368 px in una riga da 1320): a 1440 px la terza
card andava a capo da sola e a 800 px ce n'era una per riga.

Regole:

- Il layout di una riga Bootstrap lo dicono le **classi nel markup** (`row g-4`, `col-md-6 col-xl-4`): non aggiungere `gap`, `display: grid`, `padding: 0` o
  `width: auto` per «aggiustarlo», perché il gap funziona (non è in conflitto) e le altre regole no.
- Se serve davvero una griglia propria, **non usare `.row`**: un elemento con una sola classe del blocco e senza `col-*` sui figli.
- Se serve sovrascrivere Bootstrap, la specificità deve superare 0,3,1: per esempio `main[data-page="eventi"] .row.g-4 > [class*="col-"]` (0,4,1),
  come fanno `events-page/design-comuni` e `blog/index`. Si verifica con lo stile **calcolato** (`getComputedStyle`), non rileggendo il CSS.
- Guardia: `tests/browser/home-news-grid.spec.mjs` (3, 2 e 1 card per riga a 1440, 800 e 375 px). Era rossa prima della correzione.


---

## Fonte: `docs/architecture/layout-architecture.md`

---
title: "layout architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "layout architecture"
issues: []
discussions: []
status: draft
---

# Layout Architecture - DRY + KISS

> **Perché `[slug].blade.php` NON deve contenere header, footer e skiplink**

## 📋 Panoramica

Questo documento spiega l'architettura dei layout nel tema Sixteen, seguendo i principi **DRY** (Don't Repeat Yourself) e **KISS** (Keep It Simple, Stupid).

---
## 🎯 Obiettivo

Separare chiaramente:
- **Layout (struttura comune)**: Header, Footer, Skip links, HTML boilerplate
- **Pagine (contenuto specifico)**: Solo il contenuto unico di ogni pagina

---

## 🏗️ Architettura Layout

### Gerarchia Layout

```
main.blade.php (Base layout - HTML boilerplate)
    ↓
app.blade.php (Public layout - Header, Footer, Skip links)
    ↓
[slug].blade.php (Page template - Solo contenuto specifico)
```

---

## 📄 File Layout

### 1. `main.blade.php` - Base Layout

**File:** `laravel/Themes/Sixteen/resources/views/layouts/main.blade.php`

**Scopo:** HTML boilerplate di base

**Contenuto:**
- `<!DOCTYPE html>`
- `<head>` con meta tag e Vite assets
- `<body>` con `@yield('body')`
- Stack per scripts

**Perché esiste:**
- Fornisce struttura HTML minima
- Carica assets (CSS/JS) una volta sola
- Permette ad altri layout di estenderlo

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/Sixteen')
</head>
<body>
    @yield('body')
</body>
</html>
```

---

### 2. `app.blade.php` - Public Layout

**File:** `laravel/Themes/Sixteen/resources/views/layouts/app.blade.php`

**Scopo:** Layout pubblico per tutte le pagine front-end

**Contenuto:**
- Estende `main.blade.php`
- Skip links (accessibilità WCAG AA)
- Header (`<x-section slug="header" />`)
- Main container (`<main id="main-container">`)
- Footer (`<x-section slug="footer" tpl="full" />`)

**Perché esiste:**
- **DRY:** Header, Footer e Skip links sono scritti UNA volta sola
- **KISS:** Tutte le pagine pubbliche hanno stessa struttura
- **Manutenibilità:** Modifica header/footer in un solo punto

```blade
@extends('pub_theme::layouts.main')

@section('body')
    {{-- Skip Links --}}
    <div class="skiplink">
        <a class="visually-hidden-focusable" href="#main-container">Vai ai contenuti</a>
        <a class="visually-hidden-focusable" href="#footer">Vai al footer</a>
    </div>

    {{-- Header --}}
    <x-section slug="header" />

    {{-- Main Content --}}
    <main id="main-container">
        @yield('content')
    </main>

    {{-- Footer --}}
    <x-section slug="footer" tpl="full" />
@endsection
```

---

### 3. `[slug].blade.php` - Page Template

**File:** `laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`

**Scopo:** Template dinamico per TUTTE le pagine

**Contenuto:**
- Logica Folio + Volt
- Solo contenuto specifico della pagina (`<x-page>`)

**Perché NON ha header/footer:**
- ✅ **DRY:** Header/footer sono già in `app.blade.php`
- ✅ **KISS:** Questo file gestisce SOLO il routing e il contenuto
- ✅ **Separazione compiti:** Layout ≠ Contenuto

```blade
<?php
name('tests.view');
middleware(PageSlugMiddleware::class);

new class extends Component {
    public string $slug = '';
    public string $pageSlug = '';
    public array $data = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->pageSlug = 'tests.'.$slug;
        $this->data = ['slug' => $slug];
    }
};
?>

<x-layouts.app>
    @volt('tests.view')
        {{-- SOLO contenuto specifico --}}
        <x-page side="content" :slug="$pageSlug" :data="$data" />
    @endvolt
</x-layouts.app>
```

---

## ❌ ERRORE: Elementi Strutturali in `[slug].blade.php`

### Cosa NON fare

```blade
{{-- ❌ SBAGLIATO: Header/Footer in [slug].blade.php --}}
<x-layouts.app>
    @volt('tests.view')
    <div>
        {{-- Skip Links --}}
        <div class="skiplink">
            <a href="#main-container">Vai ai contenuti</a>
        </div>

        {{-- Header --}}
        <x-section slug="header" />

        {{-- Main Content --}}
        <main id="main-container">
            <x-page side="content" :slug="$pageSlug" :data="$data" />
        </main>

        {{-- Footer --}}
        <x-section slug="footer" />
    </div>
    @endvolt
</x-layouts.app>
```

### Perché è Sbagliato

1. **Viola DRY:** Ripeti header/footer in ogni pagina
2. **Viola KISS:** Complessità inutile nel page template
3. **Manutenibilità:** Se modifichi header, devi modificare 38 file
4. **Separazione compiti:** Page template deve gestire SOLO routing e contenuto

---

## ✅ CORRETTO: Solo Contenuto in `[slug].blade.php`

### Cosa Fare

```blade
{{-- ✅ CORRETTO: Solo contenuto specifico --}}
<x-layouts.app>
    @volt('tests.view')
        {{-- SOLO contenuto della pagina --}}
        <x-page side="content" :slug="$pageSlug" :data="$data" />
    @endvolt
</x-layouts.app>
```

### Perché è Corretto

1. **DRY:** Header/footer scritti UNA volta in `app.blade.php`
2. **KISS:** Page template semplice e focalizzato
3. **Manutenibilità:** Modifica header/footer in un solo file
4. **Separazione compiti:** Ogni file fa UNA cosa sola

---

## 🎯 Vantaggi Architettura

### 1. DRY (Don't Repeat Yourself)

**Prima (SBAGLIATO):**
```
[slug].blade.php (38 pagine)
├── Skip links (ripetuto 38 volte)
├── Header (ripetuto 38 volte)
└── Footer (ripetuto 38 volte)

Totale: 114 duplicazioni
```

**Dopo (CORRETTO):**
```
app.blade.php
├── Skip links (1 volta)
├── Header (1 volta)
└── Footer (1 volta)

[slug].blade.php (38 pagine)
└── Solo contenuto specifico

Totale: 0 duplicazioni
```

---

### 2. KISS (Keep It Simple, Stupid)

**Prima (COMPLESSO):**
```blade
[slug].blade.php
├── Logica Folio + Volt
├── Skip links
├── Header
├── Main content
└── Footer

Responsabilità: 5 (TROPPÉ!)
```

**Dopo (SEMPLICE):**
```blade
[slug].blade.php
└── Logica Folio + Volt + Contenuto

Responsabilità: 1 (FOCALIZZATO!)
```

---

### 3. Manutenibilità

**Scenario:** Devi modificare l'header (aggiungi social link)

**Prima (38 modifiche):**
```bash
# Devi modificare 38 file
git checkout -b update-header
# Modifica [slug].blade.php × 38
# Commit 38 file
# Rischio: Dimentichi qualche file, crei inconsistenze
```

**Dopo (1 modifica):**
```bash
# Modifichi 1 file solo
git checkout -b update-header
# Modifica app.blade.php
# Commit 1 file
# Vantaggio: Tutte le 38 pagine aggiornate automaticamente
```

---

### 4. Separazione Compiti

| File | Responsabilità | Cosa Gestisce |
|------|----------------|---------------|
| `main.blade.php` | HTML Boilerplate | `<!DOCTYPE>`, `<head>`, assets |
| `app.blade.php` | Layout Pubblico | Header, Footer, Skip links |
| `[slug].blade.php` | Routing + Contenuto | Logica Folio, contenuto pagina |

---

## 🔄 Flusso Rendering

### Sequenza Corretta

```
1. Request: /it/tests/homepage
   ↓
2. Folio: routes to [slug].blade.php
   ↓
3. [slug].blade.php: mount() + Volt logic
   ↓
4. Extends: <x-layouts.app> (app.blade.php)
   ↓
5. app.blade.php: extends <x-layouts.main> (main.blade.php)
   ↓
6. main.blade.php: renders HTML boilerplate
   ↓
7. app.blade.php: adds Skip links, Header, Footer
   ↓
8. [slug].blade.php: adds page-specific content
   ↓
9. Response: HTML completo al browser
```

---

## 📊 Confronto Architetture

### Architettura SBAGLIATA

```
┌─────────────────────────────────────────┐
│  [slug].blade.php (38 files)            │
│  ┌─────────────────────────────────┐    │
│  │ Skip Links (×38)                │    │
│  │ Header (×38)                    │    │
│  │ Main Content                    │    │
│  │ Footer (×38)                    │    │
│  └─────────────────────────────────┘    │
└─────────────────────────────────────────┘

Problemi:
❌ 114 duplicazioni
❌ Manutenibilità scarsa
❌ Rischio inconsistenze
```

---

### Architettura CORRETTA

```
┌─────────────────────────────────────────┐
│  main.blade.php (1 file)                │
│  ┌─────────────────────────────────┐    │
│  │ HTML Boilerplate                │    │
│  │ Vite Assets                     │    │
│  └─────────────────────────────────┘    │
└─────────────────────────────────────────┘
              ↑
              ↑ extends
              ↓
┌─────────────────────────────────────────┐
│  app.blade.php (1 file)                 │
│  ┌─────────────────────────────────┐    │
│  │ Skip Links                      │    │
│  │ Header                          │    │
│  │ Footer                          │    │
│  └─────────────────────────────────┘    │
└─────────────────────────────────────────┘
              ↑
              ↑ extends
              ↓
┌─────────────────────────────────────────┐
│  [slug].blade.php (38 files)            │
│  ┌─────────────────────────────────┐    │
│  │ Page-specific Content ONLY      │    │
│  └─────────────────────────────────┘    │
└─────────────────────────────────────────┘

Vantaggi:
✅ 0 duplicazioni
✅ Manutenibilità ottima
✅ Consistenza garantita
```

---

## 🎯 Principi Applicati

### 1. Single Responsibility Principle (SOLID)

Ogni layout ha UNA responsabilità sola:

- `main.blade.php`: HTML boilerplate
- `app.blade.php`: Layout pubblico (header/footer)
- `[slug].blade.php`: Routing + contenuto pagina

### 2. DRY (Don't Repeat Yourself)

Header/footer scritti UNA volta sola in `app.blade.php`, usati da 38 pagine.

### 3. KISS (Keep It Simple, Stupid)

Ogni file fa UNA cosa sola, nel modo più semplice possibile.

### 4. Separation of Concerns

- **Layout:** Struttura comune (header, footer)
- **Page Template:** Routing e contenuto specifico
- **Components:** Blocchi riutilizzabili (dentro `<x-page>`)

---

## 📚 Documenti Correlati

### Documentazione Interna

- [Replikate.txt](./prompts/replikate.txt) - Guida operativa
- [Product Brief](../design-comuni/product-brief.md) - Panoramica progetto
- [Pages Census](../design-comuni/pages-census.md) - Censimento 38 pagine
- [Blocks System](./design-comuni/blocks/00-index.md) - Blocchi universali

### Documenti Esterni

- [Laravel Blade Components](https://laravel.com/docs/blade#layouts)
- [Laravel Folio](https://laravel.com/docs/folio)
- [Livewire Volt](https://livewire.laravel.com/docs/volt)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)

---

## ✅ Checklist Verifica

### Per Nuovi Layout

```markdown
- [ ] Estende layout corretto (main o app)
- [ ] Ha UNA responsabilità sola
- [ ] Non duplica elementi di altri layout
- [ ] Usa @yield o @slot per contenuto dinamico
- [ ] Documentato con link bidirezionali
```

### Per Nuove Pagine

```markdown
- [ ] Usa <x-layouts.app> (NON header/footer inline)
- [ ] Contiene SOLO logica Folio + Volt + contenuto
- [ ] NON ha skip links, header, footer
- [ ] Estende layout corretto
- [ ] Documentata con link bidirezionali
```

---

## 🎓 Lezioni Apprese

### Architettura

1. **Layout gerarchici:** `main` → `app` → `page`
2. **DRY:** Elementi comuni UNA volta sola
3. **KISS:** Ogni file fa UNA cosa sola

### Manutenibilità

1. **Modifica singola:** Cambi header? 1 file solo
2. **Consistenza:** Tutte le pagine uguali
3. **Testing:** Testi layout una volta, valido per tutte

### Separazione Compiti

1. **Layout:** Struttura comune
2. **Page Template:** Routing + contenuto
3. **Components:** Blocchi riutilizzabili

---

**Data Creazione:** 2026-04-01  
**Versione:** 1.0  
**Stato:** ✅ Completato  
**Aggiornato:** Dopo correzione `[slug].blade.php`

---

*"UNO [slug].blade.php per TUTTE le pagine"*  
*"Header/Footer in app.blade.php (UNA volta sola)"*  
*"Solo contenuto in [slug].blade.php"*  
*"DRY + KISS + Separation of Concerns"*


---

## Fonte: `docs/architecture/layout-body-page-contract.md`

---
title: Layout body page contract
type: architecture
status: active
tags: [layout, css, design-comuni, folio]
updated: 2026-10-22
qmd: "layout body page contract sixteen"
---

# Layout body page contract

The shared `components/layouts/main.blade.php` owns the document shell and
receives `bodyPage` from the public page layouts. It must mirror that value on
`<body data-page="…">`.

Page-scoped Design Comuni rules use this attribute to select the correct
spacing, grid, header, footer, ticket, service, and responsive treatments.
Dropping it does not break Blade rendering, but makes the page appear
unstyled or inconsistent because the CSS contract silently stops matching.

When changing the layout shell:

1. Keep `bodyPage` declared in `@props` and pass it through unchanged.
2. Keep page-specific `main[data-page]` contracts in the page component.
3. Verify the generated HTML at 375px, 768px, and 1440px.
4. Build assets from `laravel/Themes/Sixteen`; run PHP tests from `laravel`.


---

## Fonte: `docs/architecture/page-component-architecture.md`

---
title: "page component architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "page component architecture"
issues: []
discussions: []
status: draft
---

# Page Component Architecture - DRY + KISS

> **Perché `<x-page>` funziona e `<x-sixteen::page>` no**

## 📋 Panoramica

**Data:** 2026-04-01  
**Stato:** ✅ Documentato  
**Tipo:** Architettura componenti CMS  

---
## 🐛 I 2 Errori Fondamentali

### ❌ ERRORE 1: `<x-sixteen::page>` - Namespace non registrato

```blade
{{-- ❌ SBAGLIATO: Exception "View [sixteen::page] not found" --}}
<x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />
```

**Perché fallisce:**
1. Il namespace `sixteen` **NON è registrato** in `ThemeServiceProvider`
2. Il namespace registrato è `pub_theme`, NON `sixteen`
3. Se cambi tema (es. da `Sixteen` a `Zero`), devi modificare TUTTE le viste

**Exception:**
```
InvalidArgumentException
View [sixteen::page] not found.
```

---

### ❌ ERRORE 2: Confondere Component PHP con Blade View

```blade
{{-- ❌ SBAGLIATO: Stai chiamando la view direttamente --}}
<x-sixteen::page />

{{-- ✅ CORRETTO: Usi il componente Blade registrato --}}
<x-page />
```

**Spiegazione:**
- Il componente PHP `Modules/Cms/app/View/Components/Page.php` contiene la **logica**
- La view Blade `Themes/Sixteen/resources/views/components/page.blade.php` è il **template minimale**
- Laravel registra il componente come `<x-page>` (alias automatico)
- Non devi mai usare `<x-sixteen::page>` perché il namespace non esiste

---

## ✅ SOLUZIONE: Architettura Corretta

### Component Registration

**File:** `laravel/Themes/Sixteen/app/Providers/ThemeServiceProvider.php`

```php
// Line 94: Register views with 'pub_theme' namespace
$this->loadViewsFrom(__DIR__.'/../../resources/views', 'pub_theme');

// Line 238: Register component namespace
Blade::componentNamespace($componentNamespace, 'pub_theme');

// Line 242: Register page component alias
Blade::alias('Themes\Sixteen\View\Components\Page', 'pub_theme::page');
```

**Risultato:**
- `<x-page>` → Laravel risolve automaticamente a `pub_theme::page`
- `<x-pub_theme::page>` → Esplicito, stesso risultato
- `<x-sixteen::page>` → ❌ **ERROR**: Namespace non registrato

---

### Separation of Concerns

#### 1. Component PHP (Logica)

**File:** `laravel/Modules/Cms/app/View/Components/Page.php`

```php
<?php

namespace Modules\Cms\View\Components;

use Illuminate\View\Component;
use Modules\Cms\Datas\BlockData;
use Modules\Cms\Models\Page as PageModel;

final class Page extends Component
{
    public string $side;
    public string $slug;
    public DataCollection|array $blocks;
    public array $data = [];

    public function __construct(
        array $data = [],
        string $side = 'content',
        ?string $slug = null,
    ) {
        $this->side = $side;
        $this->data = $data;
        $this->slug = $slug ?? '';
        
        // LOGICA: Carica blocchi dal database/JSON
        $this->blocks = PageModel::getBlocksBySlug($this->slug, $this->side);
    }

    public function render(): ViewContract
    {
        // Renderizza la view CMS (NON Sixteen)
        return view('cms::components.page', [
            'blocks' => $this->blocks,
            'side' => $this->side,
            'slug' => $this->slug,
            'data' => $this->data,
        ]);
    }
}
```

**Responsabilità:**
- ✅ Caricare i blocchi dal database/JSON
- ✅ Risolvere la logica di business
- ✅ Passare i dati alla view

---

#### 2. Blade View (Template Minimale)

**File:** `laravel/Modules/Cms/resources/views/components/page.blade.php`

```blade
<?php

declare(strict_types=1);

?>
{{-- Page Component - CMS Module --}}
@props([
    'blocks' => [],
    'side' => 'content',
    'slug' => '',
    'page' => null,
    'data' => [],
])

@if(!empty($blocks))
    <div class="page-{{ $side }}-content" data-slug="{{ $slug }}" data-side="{{ $side }}">
        @foreach($blocks as $block)
            {{-- BlockData ha già gestito tutto: vista, dati, fallback --}}
            @include($block->view, array_merge($data, $block->data))
        @endforeach
    </div>
@endif
```

**Responsabilità:**
- ✅ Template minimale (DRY)
- ✅ Iterare sui blocchi
- ✅ Includere le view dei blocchi
- ❌ **NO logica di business** (è nel Component PHP)

---

#### 3. Theme View (Override Opzionale)

**File:** `laravel/Themes/Sixteen/resources/views/components/page.blade.php`

```blade
{{-- Page Component - Sixteen Theme --}}
{{-- Questo file è OPZIONALE: se esiste, override la view CMS --}}

@props([
    'side' => 'content',
    'slug' => '',
    'data' => []
])

@php
    // Load page from JSON config
    $configPath = base_path('config/local/fixcity/database/content/pages/'.$slug.'.json');
    $pageData = null;
    $blocks = [];

    if (file_exists($configPath)) {
        $pageData = json_decode(file_get_contents($configPath), true);
        $blocks = $pageData['blocks'] ?? $pageData['content_blocks']['it'] ?? [];
    }
@endphp

<div class="page-content {{ $side }}">
    @if($pageData && count($blocks) > 0)
        @foreach($blocks as $block)
            @if(isset($block['type']))
                @php
                    $blockType = $block['type'];
                    $blockData = $block['data'] ?? [];
                    $viewPath = $blockData['view'] ?? 'pub_theme::components.blocks.' . $blockType;
                @endphp

                @includeIf($viewPath, ['data' => $blockData])
            @endif
        @endforeach
    @endif
</div>
```

**Responsabilità:**
- ✅ Override del tema (opzionale)
- ✅ Caricare JSON config del tema
- ✅ Renderizzare blocchi specifici del tema

---

## 🔄 Flusso Rendering

### Scenario 1: `<x-page>` (CORRETTO)

```
1. Blade: <x-page side="content" :slug="tests.homepage" />
   ↓
2. Laravel: Cerca alias → 'pub_theme::page'
   ↓
3. ThemeServiceProvider: Blade::alias('...*Page', 'pub_theme::page')
   ↓
4. Component PHP: Modules/Cms/app/View/Components/Page.php
   ↓
5. Logica: PageModel::getBlocksBySlug('tests.homepage')
   ↓
6. View CMS: Modules/Cms/resources/views/components/page.blade.php
   ↓
7. Theme Override: Themes/Sixteen/resources/views/components/page.blade.php
   ↓
8. Render: @foreach($blocks as $block) → @includeIf($block['view'])
   ↓
9. Response: HTML completo
```

---

### Scenario 2: `<x-sixteen::page>` (SBAGLIATO)

```
1. Blade: <x-sixteen::page side="content" :slug="tests.homepage" />
   ↓
2. Laravel: Cerca namespace 'sixteen'
   ↓
3. ThemeServiceProvider: ❌ Namespace NON registrato
   ↓
4. EXCEPTION: View [sixteen::page] not found
```

---

## 📊 Confronto Architetture

### Architettura SBAGLIATA

```blade
{{-- ❌ Namespace fisso "sixteen" --}}
<x-sixteen::page side="content" :slug="$pageSlug" />

Problemi:
❌ Namespace "sixteen" non registrato
❌ Se cambi tema, devi modificare TUTTE le viste
❌ Violazione DRY
❌ Codice non portabile
❌ Exception: View not found
```

---

### Architettura CORRETTA

```blade
{{-- ✅ Namespace dinamico "pub_theme" --}}
<x-page side="content" :slug="$pageSlug" />

Vantaggi:
✅ Namespace "pub_theme" registrato
✅ Cambi tema → cambi solo config/xra.php
✅ DRY rispettato
✅ Codice portabile
✅ Laravel risolve automaticamente
```

---

## 🎯 Best Practices

### 1. Usa `<x-page>` (senza namespace)

```blade
{{-- ✅ CORRETTO: Laravel risolve automaticamente --}}
<x-page side="content" :slug="$pageSlug" :data="$data" />

{{-- ❌ SBAGLIATO: Namespace non necessario --}}
<x-pub_theme::page side="content" :slug="$pageSlug" :data="$data" />

{{-- ❌ ERRORE FATALE: Namespace non registrato --}}
<x-sixteen::page side="content" :slug="$pageSlug" :data="$data" />
```

**Perché:**
- ✅ Più corto (7 caratteri vs 20+)
- ✅ Più leggibile
- ✅ Laravel usa l'alias registrato
- ✅ Se cambi namespace, Laravel aggiorna automaticamente

---

### 2. Component PHP vs Blade View

| Aspetto | Component PHP | Blade View |
|---------|---------------|------------|
| **File** | `Modules/Cms/app/View/Components/Page.php` | `Modules/Cms/resources/views/components/page.blade.php` |
| **Responsabilità** | Logica di business | Template HTML |
| **Dati** | Carica da DB/JSON | Riceve props |
| **Namespace** | N/A | `pub_theme::page` |
| **Override** | NO | SI (tema) |

---

### 3. Theme Override

**Se il tema DEVE avere logica specifica:**

```blade
{{-- Themes/Sixteen/resources/views/components/page.blade.php --}}
{{-- Override della view CMS con logica theme-specific --}}

@props(['side' => 'content', 'slug' => '', 'data' => []])

@php
    // Logica theme-specific: carica JSON dal tema
    $configPath = base_path('config/local/fixcity/database/content/pages/'.$slug.'.json');
    // ... logica specifica del tema
@endphp

{{-- Template theme-specific --}}
<div class="page-content {{ $side }}">
    {{-- Renderizza blocchi --}}
</div>
```

**Importante:**
- ✅ La view del tema **override** quella del modulo
- ✅ La logica di business resta nel Component PHP (modulo)
- ✅ Il tema gestisce solo il rendering

---

## 🔧 Troubleshooting

### Errore: "View [sixteen::page] not found"

**Causa:**
- Stai usando `<x-sixteen::page>` invece di `<x-page>`

**Soluzione:**
```blade
{{-- ❌ SBAGLIATO --}}
<x-sixteen::page />

{{-- ✅ CORRETTO --}}
<x-page />
```

---

### Errore: "View [cms::components.page] not found"

**Causa:**
- Il componente CMS non è registrato o la view non esiste

**Soluzione:**
1. Verifica che `Modules/Cms/app/View/Components/Page.php` esista
2. Verifica che `Modules/Cms/resources/views/components/page.blade.php` esista
3. Clear cache: `php artisan view:clear && php artisan config:clear`

---

### Errore: "Page not found" o 404

**Causa:**
- Il file JSON della pagina non esiste o il path è sbagliato

**Soluzione:**
```php
// Nel componente blade del tema
// ❌ SBAGLIATO: double "laravel"
$configPath = base_path('laravel/config/local/fixcity/database/content/pages/'.$slug.'.json');

// ✅ CORRETTO: base_path() è già la directory laravel
$configPath = base_path('config/local/fixcity/database/content/pages/'.$slug.'.json');
```

---

## 📚 Documenti Correlati

- [Component Namespace](architecture-01.md)
- [Layout Architecture](architecture-01.md)
- [Blocks Implementation](../blocks-implementation.md)
- [ThemeServiceProvider](../../app/Providers/ThemeServiceProvider.php)
- [Page Component PHP](../../../../Modules/Cms/app/View/Components/Page.php)
- [Page Component Blade CMS](../../../../Modules/Cms/resources/views/components/page.blade.php)
- [Page Component Blade Theme](../../resources/views/components/page.blade.php)

---

## 🎓 Lezioni Apprese

### 1. Namespace Dinamici

**Prima (SBAGLIATO):**
```blade
<x-sixteen::page />  <!-- Namespace fisso -->
```

**Dopo (CORRETTO):**
```blade
<x-page />  <!-- Namespace dinamico "pub_theme" -->
```

**Vantaggio:**
- Cambi tema → cambi solo `config/xra.php`
- Non devi modificare 100+ file blade

---

### 2. Separation of Concerns

| Layer | Responsabilità | File |
|-------|----------------|------|
| **Component PHP** | Logica di business | `Modules/Cms/app/View/Components/Page.php` |
| **Blade View (CMS)** | Template base | `Modules/Cms/resources/views/components/page.blade.php` |
| **Blade View (Theme)** | Override tema | `Themes/Sixteen/resources/views/components/page.blade.php` |

---

### 3. DRY + KISS

**DRY:**
- Namespace `pub_theme` registrato una volta
- Usato ovunque automaticamente

**KISS:**
- `<x-page>` più semplice di `<x-pub_theme::page>`
- Laravel fa il lavoro pesante

---

## ✅ Checklist Verifica

### Per Nuovi Componenti

```markdown
- [ ] Componente PHP in `Modules/*/app/View/Components/`
- [ ] Blade view in `Modules/*/resources/views/components/`
- [ ] Registrato in `ThemeServiceProvider` con alias
- [ ] Usa namespace `pub_theme` (NON `sixteen`)
- [ ] Documentato con link bidirezionali
```

### Per Nuove Viste

```markdown
- [ ] Usa `<x-page>` (NON `<x-sixteen::page>`)
- [ ] Template minimale (logica nel Component PHP)
- [ ] Props ben definite
- [ ] Override tema opzionale
```

---

**Data:** 2026-04-01  
**Versione:** 1.0  
**Stato:** ✅ Completato  

---

*"<x-page> NON <x-sixteen::page>"*  
*"Component PHP = logica, Blade View = template"*  
*"Namespace dinamico 'pub_theme', NON fisso 'sixteen'"*


---

## Fonte: `docs/architecture/page-routing-architecture.md`

---
title: "PAGE ROUTING ARCHITECTURE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "PAGE ROUTING ARCHITECTURE"
issues: []
discussions: []
status: draft
---

# Page Routing Architecture - Folio + Volt

**Data**: 2026-04-01  
**Status**: ✅ IMPLEMENTED  
**Methodology**: DRY + KISS + Forward-Only

---
## 🎯 Architectural Principle

### ONE `[slug].blade.php` for ALL Pages

**Philosophy**: Single dynamic route handles ALL CMS pages via slug parameter.

**Why**:
- ✅ **DRY**: One blade file manages 38+ pages (NOT 38 separate files)
- ✅ **KISS**: Simple logic with dynamic slug resolution
- ✅ **Maintainability**: Change 1 file, updates all pages
- ✅ **Scalability**: Add new pages without creating blade files
- ✅ **Consistency**: All pages use same structure and lifecycle

---

## 📁 Directory Structure

```
laravel/Themes/Sixteen/resources/views/pages/
├── [container0]/           # CMS container pages (dynamic)
├── [slug].blade.php        # ⭐ SINGLE dynamic route for ALL pages
├── auth/                   # Authentication pages (login, register)
├── tests/                  # Design Comuni test pages
│   ├── [slug].blade.php    # Dynamic route for /it/tests/*
│   └── index.blade.php     # Tests listing page
├── index.blade.php         # Homepage (/)
└── .gitkeep
```

### ❌ REMOVED (Violates Architecture)
```
❌ administration/          # Should use [slug].blade.php
❌ news/                   # Should use [slug].blade.php
❌ services/               # Should use [slug].blade.php
❌ home.blade.php          # Duplicate - use index.blade.php
❌ homepage.blade.php      # Duplicate - use index.blade.php
❌ prova01.blade.php       # Test file - should be in tests/
❌ segnalazioni.blade.php  # Should use [slug].blade.php
```

---

## 🔧 Implementation

### 1. Dynamic Route File

**File**: `laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`

```php
<?php

declare(strict_types=1);

use function Laravel\Folio\middleware;
use function Laravel\Folio\name;
use Livewire\Volt\Component;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;

name('tests.view');
middleware(PageSlugMiddleware::class);

new class extends Component {
    public string $slug = '';
    public string $pageSlug = '';
    public array $data = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->pageSlug = 'tests.'.$slug;
        $this->data = ['slug' => $slug];
    }
};
?>

<x-layouts.app>
    @volt('tests.view')
    <div class="page-content content" data-slug="{{ $pageSlug }}" data-side="content">
        @php
            $blocks = \Modules\Cms\Models\Page::getBlocksBySlug($this->pageSlug, 'content');
        @endphp

        @foreach($blocks as $block)
            @include($block->view, array_merge(['data' => []], $block->data))
        @endforeach
    </div>
    @endvolt
</x-layouts.app>
```

### 2. URL to Route Mapping

| URL | File | Slug | JSON Content |
|-----|------|------|--------------|
| `/it/tests/homepage` | `[slug].blade.php` | `homepage` | `tests.homepage.json` |
| `/it/tests/argomenti` | `[slug].blade.php` | `argomenti` | `tests.argomenti.json` |
| `/it/tests/amministrazione` | `[slug].blade.php` | `amministrazione` | `tests.amministrazione.json` |
| `/it/tests/appuntamento-06-conferma` | `[slug].blade.php` | `appuntamento-06-conferma` | `tests.appuntamento-06-conferma.json` |

### 3. Content Flow

```
1. User requests: /it/tests/homepage
2. Folio routes to: pages/tests/[slug].blade.php
3. Volt Component mounts with: $slug = 'homepage'
4. Component sets: pageSlug = 'tests.homepage'
5. Loads JSON from: config/local/fixcity/database/content/pages/tests.homepage.json
6. Renders blocks via: @include($block->view, $block->data)
7. Output: Full HTML page with header, content, footer
```

---

## 🧩 Block System

### JSON Content Structure

**File**: `laravel/config/local/fixcity/database/content/pages/tests.homepage.json`

```json
{
  "id": "tests.homepage",
  "slug": "tests.homepage",
  "title": {"it": "Homepage", "en": "Homepage"},
  "content_blocks": {
    "it": [
      {
        "id": "block-001",
        "type": "header-slim",
        "view": "pub_theme::components.blocks.header.slim",
        "data": {
          "region": "Nome della Regione",
          "language": "ITA"
        }
      },
      {
        "id": "block-002",
        "type": "hero",
        "view": "pub_theme::components.blocks.hero.homepage",
        "data": {
          "title": "NOME DEL COMUNE",
          "subtitle": "CONTENUTI IN EVIDENZA"
        }
      }
    ]
  }
}
```

### Block View Pattern

**Pattern**: `pub_theme::components.blocks.<type>.<blade>`

**Example**:
- `pub_theme::components.blocks.header.slim`
- `pub_theme::components.blocks.hero.homepage`
- `pub_theme::components.blocks.footer.main`

**NEVER** page-specific:
- ❌ `pub_theme::components.blocks.tests.homepage` (WRONG)
- ✅ `pub_theme::components.blocks.hero.homepage` (CORRECT)

---

## 📋 Rules

### ✅ DO
1. Use `[slug].blade.php` for ALL dynamic CMS pages
2. Store content in JSON files
3. Use universal blocks (NOT page-specific)
4. Keep blade files minimal (logic in PHP/JSON)
5. Use `tests/` folder for Design Comuni pages

### ❌ DON'T
1. Create folder-per-page structure
2. Create individual blade files (homepage.blade.php, etc.)
3. Hardcode HTML in blade files
4. Create page-specific blocks
5. Duplicate functionality across files

---

## 🔄 Migration Guide

### From Old Structure to New

**Before** (❌ WRONG):
```
pages/
├── homepage.blade.php
├── argomenti.blade.php
└── amministrazione.blade.php
```

**After** (✅ CORRECT):
```
pages/
└── [slug].blade.php
    ├── mount($slug)
    └── loads JSON content
```

**Migration Steps**:
1. Create `[slug].blade.php` with Volt component
2. Move content to JSON files
3. Delete old blade files
4. Update documentation

---

## 📊 Benefits

| Metric | Before (Multiple Files) | After ([slug].blade.php) |
|--------|------------------------|--------------------------|
| Blade Files | 38+ | 1 |
| Content Changes | Edit blade + Git | Edit JSON (no code) |
| New Pages | Create blade file | Add JSON only |
| Bug Fixes | Fix 38 files | Fix 1 file |
| Consistency | Varies per file | Guaranteed |
| DRY Violation | HIGH | ZERO |

---

## 🔗 Related Documentation

- **architectural-decisions.md**: Design Comuni philosophy
- **MASTER_IMPLEMENTATION_PLAN.md**: 38 pages plan
- **layout-architecture-map.md**: Layout hierarchy
- **QWEN.md**: Project rules and memories

---

## 🎯 Status

| Component | Status | Notes |
|-----------|--------|-------|
| `[slug].blade.php` | ✅ Implemented | tests/ folder |
| `[container0]/` | ✅ Exists | CMS dynamic pages |
| `auth/` | ✅ Exists | Authentication |
| Old blade files | ✅ Removed | home, homepage, prova01, etc. |
| Documentation | ✅ Created | This file |

---

**Last Updated**: 2026-04-01  
**Maintained By**: Architecture Team  
**Compliance**: DRY ✅ KISS ✅ Forward-Only ✅

## Filament On Frontend Test Pages

The `tests/[slug].blade.php` route can render plain CMS blocks without Filament, but if a block mounts a Filament widget or schema-driven form on the public frontend, the layout used by that slug must load `@filamentStyles` and `@filamentScripts`.

This is required for Filament wizard state and schema Alpine helpers. Without those assets the browser fails with runtime errors like `step is not defined`, `isLastStep is not defined`, and `filamentSchemaComponent is not defined`.

Current known slug: `segnalazione-crea`.

- Per `tests/segnalazione-crea` caricare `@livewireStyles/@livewireScripts` e non `@filamentStyles/@filamentScripts`, salvo che la pagina torni davvero a usare Filament Schemas frontend.


---

## Fonte: `docs/page-directory-structure.md`

---
title: "page directory structure"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-10-22
qmd: "page directory structure"
issues: []
discussions: []
status: draft
---

# Sixteen Page Directory Structure

## Regola canonica

Nel tema `Sixteen` la cartella `resources/views/pages` deve restare minimale e agnostica.

Sono ammessi solo questi entrypoint:

```text
resources/views/pages/
├── [container0]/
│   └── [slug0]/
├── auth/
└── tests/
```

In radice di `pages/` l'**unico file** ammesso e' `index.blade.php` (serve `/{lingua}` montando `home.json`).
`home.blade.php`, `homepage.blade.php` o qualunque altra pagina in radice sono vietati: seconda homepage, `name('home')`
duplicato, file morti che perdono contro `[container0]`. Perche', con le misure:
[why-home-blade-must-not-exist.md](bmad/knowledge/why-home-blade-must-not-exist.md).

## Directory ammesse

- `resources/views/pages/[container0]`
- `resources/views/pages/auth`
- `resources/views/pages/tests`

## Directory vietate

Qualunque directory il cui nome è una pagina (`domande-frequenti`, `blog`, `eventi`, `tickets`) è vietata, anche se non è in un elenco. Folio fa vincere quel nome su `[container0]`: la URL esce dallo slug CMS e da `<x-page>`.

Esempio: `pages/domande-frequenti/index.blade.php` è sbagliato. Folio prova quella cartella prima di `[container0]`, e `/it/domande-frequenti` esce dallo slug `domande-frequenti.index`. Il perché: [why-domande-frequenti-blade-php-must-not-exist.md](bmad/knowledge/why-domande-frequenti-blade-php-must-not-exist.md).

Non devono esistere directory semantiche hardcoded come:

- `resources/views/pages/administration`
- `resources/views/pages/ambiente`
- `resources/views/pages/article`
- `resources/views/pages/articles`
- `resources/views/pages/categories`
- `resources/views/pages/cultura`
- `resources/views/pages/dashboard`
- `resources/views/pages/eventi`
- `resources/views/pages/famiglia`
- `resources/views/pages/genesis`
- `resources/views/pages/lavoro`
- `resources/views/pages/learn`
- `resources/views/pages/mobilita`
- `resources/views/pages/news`
- `resources/views/pages/pages`
- `resources/views/pages/profile`
- `resources/views/pages/salute`
- `resources/views/pages.tickets`
- `resources/views/pages/services`
- `resources/views/pages/sport`
- `resources/views/pages/tickets`
- `resources/views/pages/turismo`

I JSON del tenant seguono la regola opposta: una cartella per contenitore (`pages/services/view.json`, `pages/area-personale/pratiche.json`). È il CMS a conoscere la tassonomia, non l'albero Folio. Vedi [json-content-slug-uniqueness.md](../../../Modules/Cms/docs/wiki/reference/raccolta-funzionalita-parte-c.md#json-content-slug-uniqueness-c88e23f91a).

## Perché

- DRY: un solo router tematico dinamico invece di molti alberi duplicati.
- KISS: meno viste Folio special-case, meno collisioni, meno manutenzione.
- Portabilità: il tema pubblico cambia da `pub_theme`, quindi il routing del tema deve restare generico.
- Coerenza CMS: i contenuti si risolvono da slug e JSON, non da una directory dedicata per dominio editoriale.

## Pattern richiesti

### Tests

Il file [`[slug].blade.php`](../resources/views/pages/tests/[slug].blade.php) è l'unico entrypoint dinamico per tutte le pagine `tests/*`.

Non creare sotto-directory semantiche come `pages/tests/segnalazioni/`: il
segmento `segnalazioni-*` è parte dello slug CMS, non una directory Folio.

Il file [`index.blade.php`](../resources/views/pages/tests/index.blade.php) è l'entrypoint per `/tests`.

### Frontoffice dinamico

Il pattern generico resta:

- `resources/views/pages/[container0]/index.blade.php`
- `resources/views/pages/[container0]/[slug0]/index.blade.php`

### Pagine di dettaglio: chi serve cosa (misurato 2026-10-26, DCP-273)

Il dettaglio di un articolo, di un evento e di una segnalazione non ha una pagina propria: lo serve **la sola** pagina
`[container0]/[slug0]/index.blade.php` (route name `container0.view`). Per sapere chi serve un URL si risolve la rotta
(`php artisan route:list`, o una richiesta HTTP), non si leggono le cartelle `pages` dei moduli.

| URL | Chi decide | Quando risponde 404 |
|---|---|---|
| `/{lang}/blog/{slug}` | `Cms\ResolvePageAction` -> `Blog\ThemeComposer::findPublishedPostBySlug` (`content_type='post'`, pubblicato, `published_at` non nel futuro) | mai: ripiega sul template CMS `blog.view` (vedi sotto) |
| `/{lang}/events/{slug}` | `Cms\ResolvePageAction` -> `Blog\ThemeComposer::findPublishedEventBySlug` (`content_type='event'`, pubblicato) | mai: ripiega su `events.view` |
| `/{lang}/tickets/{id}` | `$specialPage = 'ticket-detail'` se `ctype_digit($slug0)`; dati da `Fixcity\BuildPublicTicketDetailAction` | `abort_if(null, 404)` se la segnalazione non e' visibile a un anonimo |

- Le pagine `Modules/Blog/resources/views/pages/blog/[slug].blade.php` e `events/[slug].blade.php` (route name `blog.show`,
  `events.show`) sono oscurate da questo jolly. **Non si cancellano**: `route('events.show', ...)` e' usata da
  `pages/comune/homepage.blade.php` e da `templates/home.blade.php`.
- Ogni URL di dettaglio pubblico entra nella sitemap tramite `Seo\Contracts\SitemapPathsContract`, dichiarato dal modulo proprietario
  (vedi [DCP-273](../../../Modules/Seo/docs/stories/dcp-273-sitemap-con-le-pagine-di-dettaglio-di-blog-ed-eventi.story.md)).
  Un test confronta i link di `/it/blog` e `/it/events` con la sitemap.
- **Difetto noto (soft-404, non corretto):** un articolo che non esiste (`/it/blog/slug-che-non-esiste`) risponde 200 con il titolo
  «Novita'», perche' la pagina ripiega su `Page::findUniqueBySlug($container0.'.view')`. Per un motore di ricerca e' una pagina vuota con codice
  200. La correzione tocca `Cms\ResolvePageAction` e questa pagina (file condivisi): va decisa con una story, non con un workaround nel tema.

## Layout contract

Le pagine Folio non devono contenere header, footer o skiplink inline. Quegli elementi vivono nel layout:

- [`app.blade.php`](../resources/views/layouts/app.blade.php)
- [`main.blade.php`](../resources/views/layouts/main.blade.php)

## Enforcement (agenti + CI)

- Pest (l'unico controllo che gira, 0,2 s, senza DB): `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit/NoSemanticFolioPageDirectoriesTest.php`.
  **Nessuna CI lo esegue** (misurato 2026-10-22: `ci.yml` costruisce solo il tema, `module-quality-check.yml` lancia solo i test di Notify):
  rilanciarlo prima di ogni commit che tocca `pages/`.
- Hook agenti: `bashscripts/ai/.agents/hooks/theme-pages-guard.sh` rifiuta la creazione di un file in una cartella nuova di `pages/`.
- Wiki: [sixteen-pages-folder-religion.md](wiki/rules/sixteen-pages-folder-religion.md)

## Un URL di modulo risponde 404: cosa fare (e cosa NO)

Il jolly `[container0]/[slug0]` oscura le pagine Folio dei moduli: `/it/profile/edit` da' 404 anche se
`Modules/User/resources/views/pages/profile/edit.blade.php` esiste (misurato 2026-10-22).

| Situazione | Azione |
|---|---|
| Nessuna pagina del FO linka quell'URL | lasciare il 404; correggere i link che lo emettono |
| Serve davvero una pagina | JSON CMS `config/local/fixcity/database/content/pages/<container>/<slug>.json` + widget nel **modulo owner** |
| Serve proprio la pagina del modulo | decisione di prodotto, non un workaround |
| **MAI** | `pages/<dominio>/...` nel tema, nemmeno come alias o redirect (caso reale: `profile/edit`, tre volte) — [why-profile-edit-blade-must-not-exist.md](./bmad/knowledge/why-profile-edit-blade-must-not-exist.md) (D34) |

## Collegamenti

- [why-profile-edit-blade-must-not-exist.md](./bmad/knowledge/why-profile-edit-blade-must-not-exist.md) — perché non ricreare `pages/profile/`
- [folio-no-semantic-pages-tickets.md](./wiki/concepts/folio-no-semantic-pages-tickets.md) — post-mortem STORY-285 (`sixteen::` / `pages/tickets`)
- [README.md](domain-01.md)
- [layout-runtime-contract.md](./layout-runtime-contract.md)
- [component-page-runtime.md](./component-page-runtime.md)
- [../../Modules/Cms/docs/page-directory-structure.md](../../../Modules/Cms/docs/wiki/reference/raccolta-funzionalita-parte-d.md#page-directory-structure-2a41c8327c)


---

## Fonte: `docs/rules/tests-pages-architecture.md`

---
title: "tests pages architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "tests pages architecture"
issues: []
discussions: []
status: draft
---

# Tests Pages Architecture Rules

**Scope:** `laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`

## Golden Rules

### 1. TailwindCSS + Alpine.js ONLY
- **NO** Bootstrap Italia CSS (`bootstrap-italia.min.css`)
- **NO** Bootstrap Italia JS (`bootstrap-italia.bundle.min.js`)
- **NO** CDN links to Bootstrap Italia
- **NO** `asset()` references to Bootstrap CSS/JS
- Bootstrap Italia **SVG sprites** for icons ARE acceptable (just icon files)
- Match Bootstrap class names via **Tailwind @apply** in `style-apply.css`

### 2. Volt Component Pattern
Pages must use Volt component class, NOT raw `@php` blocks:

```blade
<?php
new class extends Component {
    public string $slug = '';
    public string $pageSlug = '';
    public array $data = [];
    public function mount(string $slug = ''): void { ... }
};
?>
```

### 3. Layout
- Use `<x-layouts.app>` ONLY
- NEVER use `<x-layouts.design-comuni>` or custom layouts

### 4. Data Loading
- Use `\Modules\Cms\Models\Page::getBlocksBySlug($this->pageSlug, 'content')`
- NEVER inline raw PHP data loading in `@php` blocks

### 5. Multilingual
- NEVER hardcode Italian text in blade files
- Use `__('namespace::collection.key.type')` pattern
- Example: `__('fixcity::segnalazione.heading.title.label')`

### 6. Single Root Element
- Livewire/Volt components MUST have single root HTML element
- Use canonical root wrapper: `<div class="page-content content" data-slug="{{ $pageSlug }}" data-side="content">...</div>`

## Reference
- See: `pages/[container0]/[slug].blade.php` for correct pattern
- See: `docs/architecture/page-routing-architecture.md`

### 7. HTML Parity Tooling
- Use `bashscripts/html/html-structure-compare.sh` as the canonical parity script
- Pass the output path explicitly; do not hardcode theme paths inside `bashscripts`
- Canonical page output for this phase: `laravel/Themes/Sixteen/docs/prompts/<slug>/body-structure-comparison/`
