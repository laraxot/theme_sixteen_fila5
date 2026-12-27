# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0032-dcp-452-residui-di-ux-accessibilita-e-messa-in-produzione-del-tema.story.md`

---
id: dcp-452
title: "DCP-452: residui di UX, accessibilità e messa in produzione del tema («Demo», favicon, forced-colors, immagini, target, file .old)"
type: story
status: open
module: Sixteen
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, sixteen, front-office, a11y, ux, produzione, favicon, ente]
qmd: "residui ux accessibilita Demo header region favicon 0 byte ente.php forced-colors target 24px immagini width height srcset file old public_html"
related:
  - ./0028-front-office-production-readiness-audit.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-208-messa-online-compiti-del-fornitore-e-dell-ente.story.md
  - ./dcp-448-accessibilita-del-front-office-aria-faq-focus-e-menu.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/104"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94", "https://github.com/laraxot/theme_sixteen_fila5/discussions/109"]
---

# DCP-452: residui di UX, accessibilità e messa in produzione del tema

Status: **aperta** (2026-11-12). Fase BMAD: Analysis fatta (audit F del 2026-11-11, voci UX-05, 06, 08, 11, 14…25); Solution da decidere sulle due righe che
toccano i dati dell'ente. Registro delle decisioni: DEC-71 e DEC-72 in DCP-200.

I numeri e le cause sono quelli dell'audit di Sixteen (`0028-front-office-production-readiness-audit.story.md`, «Audit F»). Qui sono **riverificati oggi** solo i fatti
indicati come tali; il resto è come misurato l'11 novembre e va rimisurato prima di correggere (regola dell'audit: si riproduce la causa prima del fix).

## Cosa resta e perché conta

| ID | Cosa | Stato della prova |
|---|---|---|
| UX-05 | «Demo» nella fascia alta del front office (la barra «regione»): il blocco `region` ha `name: "Demo"` in `config/local/fixcity/database/content/sections/header.json` (righe 27 e 168, it ed en) | **riverificato oggi** nel file. Visibile anche da loggato |
| UX-14…25 (parte) | `public_html/favicon.ico` da **0 byte** | **riverificato oggi**: 0 byte, data 2026-09-24 |
| UX-14…25 (parte) | file `.old` nel docroot `public_html/`: `info.php.old`, `hot.stale-20260927.old`, `hot.stale2-20260927.old`, `serve-root-test.txt.old`, `test.txt.old` | **riverificato oggi** l'elenco; il rapporto dice che `info.php.old` contiene `phpinfo()`: non l'ho aperto oggi |
| UX-14…25 (parte) | `heading-order` del footer; landmark senza nome (`it-header-slim-right-zone`); `aria-label="breadcrumb"` in inglese; `role="group"` sul form del wizard; «Vai ai contenuti» che punta al breadcrumb; copy «pratiche»/«segnalazioni»; refuso `title-snall-semi-bold` | dal rapporto grezzo, non rimisurati. Il refuso è la classe del riferimento Design Comuni: **non rinominare** senza controllare il CSS |
| UX-06 | `forced-colors`: logo bianco su Canvas, `.btn` senza bordo; esiste già una regola in `20-dc-components.css` (DCP-291 FO-5-20, «da rimisurare») | da provare con Windows High Contrast **reale**, non con l'emulazione |
| UX-08 | immagini senza `width`/`height`/`srcset`, PNG ingrandite, `map-placeholder.svg` da 612 KB nel blog, niente `loading="lazy"` in blog ed eventi | dal rapporto, non rimisurato |
| UX-11 | target sotto 24 px (`a.category` 21, «Leggi tutto» 21), testo sotto 14 px, pulsante cerca 36×36 | dal rapporto; tocca il layout: si fa con screenshot |

## Decisioni aperte (DEC-71 e DEC-72)

**DEC-71, etichetta «Demo».** `ente.php` ha già il campo `region_name` («Barra alta del sito: nome e indirizzo del portale della regione. Senza nome la barra mostra solo lingua
e accesso»), ma `header.json` porta `name: "Demo"` come valore fisso: la barra mostra quindi un nome inventato invece di nascondersi.
Opzioni: (a) togliere il blocco `region` dal JSON finché l'ente non fornisce nome e indirizzo, così la barra mostra solo lingua e accesso come prevede `ente.php`; (b) leggere
`region_name` e `region_url` da `ente.php` invece del valore fisso; (c) tenerlo (solo per ambienti di prova). Proposta: (a) subito, (b) quando l'ente compila i dati.
Non l'ho cambiato: è contenuto del tenant e DCP-289 dice «non inventare valori».

**DEC-72, favicon e dati dell'ente.** `favicon.ico` da 0 byte, e `config/local/fixcity/ente.php` ha **tutte** le chiavi vuote (riverificato: nome, regione, indirizzo,
recapiti, DPO, social). Non è un difetto del tema ma un dato che l'ente deve fornire (DCP-208). Opzioni: (a) l'ente fornisce favicon e dati prima della messa online e il go-live gate
lo verifica; (b) favicon provvisoria del progetto. Proposta: (a). Resta che il nome del Comune manca nell'avviso del passo 1 del wizard (vedi DCP-457).

## Cosa NON faccio

- Non modifico `header.json` né `ente.php` (dati dell'ente) e non cancello i `.old` (i file nel docroot si ritirano con approvazione).
- Non rinomino la classe `title-snall-semi-bold`.

## Criteri di accettazione (quando si lavora)

- [ ] DEC-71 e DEC-72 decise nel registro DCP-200; la barra alta non mostra «Demo» in produzione.
- [ ] `favicon.ico` non vuoto, controllato dal go-live gate.
- [ ] Nessun `.old` in `public_html/` (o decisione scritta di tenerli).
- [ ] Per ogni voce UX-06/08/11/14…25 scelta: misura prima e dopo con la stessa tecnica, e una guardia dove il difetto può tornare.

## Verifica

Nessuna correzione fatta in questa story. I fatti marcati «riverificato oggi» sono stati letti sul disco il 2026-11-12.


---

## Fonte: `docs/stories/0033-dcp-453-ritiro-del-codice-morto-del-tema-decisione.story.md`

---
id: dcp-453
title: "DCP-453: ritiro del codice morto del tema (ComuneControllerTest, pages_old, header-comune, FrontofficeSearchSuggestions): decisione"
type: story
status: needs-decision
module: Sixteen
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, story, sixteen, codice-morto, test-rossi, pages_old, volt, decisione]
qmd: "codice morto sixteen ComuneControllerTest 18 rossi pages_old pages_old1 header-comune FrontofficeSearchSuggestions ritiro suffisso old DEC-70"
related:
  - ./0028-front-office-production-readiness-audit.story.md
  - ./dcp-447-tema-ricostruibile-e-guardie-contro-i-mirror.story.md
  - ../../../../Modules/Fixcity/docs/stories/dcp-200-registro-unico-delle-decisioni-aperte.story.md
issues: ["https://github.com/laraxot/theme_sixteen_fila5/issues/105"]
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/94", "https://github.com/laraxot/theme_sixteen_fila5/discussions/108"]
---

# DCP-453: ritiro del codice morto del tema

Status: **da decidere** (2026-11-12). Fase BMAD: Analysis fatta (audit L-06, L-15); nessuna cancellazione eseguita. Registro: DEC-70 in DCP-200.

## Perché esiste

Il triage dei test rossi del tema (audit L-15) ha lasciato un gruppo di file che **nessun codice vivo usa** e che esistono ancora solo perché li citano dei test. Cancellare
codice e test richiede approvazione (regola del progetto: non si eliminano test senza approvazione), quindi non l'ho fatto: l'ho solo reso innocuo e l'ho elencato qui.

| File o gruppo | Stato misurato | Perché è «morto» |
|---|---|---|
| `Themes/Sixteen/tests/Unit/ComuneControllerTest.php` | **18 rossi** (`RouteNotFoundException`) su 18 della suite Unit del tema: 18 failed, 4 skipped, 432 passed al 2026-11-11 | cluster di test su rotte che non esistono più. Prima del triage il file usava `RefreshDatabase` e faceva un **fatale** alla costruzione della suite (L-06): tolti trait e `migrate`, il file ora si carica |
| `Themes/Sixteen/resources/views/pages_old/` e `pages_old1/` | esistono (riverificato 2026-11-12) | cartelle di pagine vecchie; i loro frammenti Volt sono stati rinominati `pages-old.view` e `pages-old1.view` (DCP-447) per non sovrascrivere la pagina viva. Nessun file cancellato |
| `Themes/Sixteen/resources/views/components/header-comune.blade.php` | esiste (riverificato) | nessun consumer vivo; referenziato solo da test |
| `Themes/Sixteen/app/Presentation/Search/FrontofficeSearchSuggestions.php` | esiste (riverificato) | nessun consumer vivo; il modal di ricerca vivo (`search-modal/design-comuni`) è guidato dal CMS (`$d('suggestions')`) |

I conteggi dei test sono dell'11 novembre: non ho rilanciato la suite di Sixteen oggi.

## Alternative (DEC-70)

| Opzione | Effetto | Rischio |
|---|---|---|
| (a) **Ritirare con il suffisso `.old`** (convenzione già usata, `pages-old.*` di `0b1a4486`) | i file escono dall'autoload e dai test, restano nella storia e leggibili | basso; richiede di aggiornare i pochi test che li citano |
| (b) Cancellare | repository più pulito | non si recupera senza la storia; serve approvazione esplicita per i test |
| (c) Tenere | nessun lavoro | 18 rossi permanenti nella suite: nascondono i rossi veri |

**Proposta: (a).** Metodo: prima si guarda, per ogni file, chi lo richiama oggi (`grep` su `Modules`, `Themes`, `routes`, test), poi si ritira un gruppo alla volta con la suite
Sixteen prima e dopo.

## Cosa NON faccio

Non cancello codice né test; non cambio le rotte per far passare `ComuneControllerTest` (resusciterebbe codice morto per far passare un test vecchio: stesso criterio di
`bmad/decisions/contract-tests-follow-live-files.md`).

## Criteri di accettazione (quando si decide)

- [ ] DEC-70 decisa nel registro DCP-200.
- [ ] Suite `Themes/Sixteen/tests/Unit` senza i 18 rossi del cluster morto, e nessun altro rosso nuovo.
- [ ] I file ritirati sono elencati qui con il commit che li ha ritirati.

## Verifica

Nessuna correzione in questa story; esistenza dei file riverificata il 2026-11-12.


---

## Fonte: `docs/stories/0034-front-office-full-review.story.md`

---
title: "Sixteen - Controllo completo del front office (anonimo e cittadino)"
type: story
bmad: true
status: done
created: 2026-11-12
owner: Themes/Sixteen
related:
  - ../../../../Modules/Fixcity/docs/stories/release-readiness-ci-and-flows.story.md
  - https://github.com/laraxot/module_fixcity_fila5/blob/dev/docs/stories/release-readiness-ci-and-flows.story.md
  - https://github.com/laraxot/theme_sixteen_fila5/issues/116
  - https://github.com/laraxot/theme_sixteen_fila5/issues/117
  - https://github.com/laraxot/module_fixcity_fila5/issues/70
  - https://github.com/laraxot/module_fixcity_fila5/issues/73
---

# Controllo completo del front office

App avviata da zero (PHP 8.4, MariaDB, dati demo) e percorsa con Playwright, desktop 1366 px e mobile 390 px, da anonimo e da
cittadino registrato: registrazione, verifica email, wizard con foto, Traccia, dettaglio, area personale.

## Come lavorare sul CSS del tema (da ricordare)

`postcss/isolate-legacy-important.cjs` limita **ogni** regola fuori ambito agli elementi che NON stanno in una pagina
`data-dc` (`:not(:where(body:has(.page-content[data-dc]) *))`). Quasi tutte le pagine reali sono `data-dc`, quindi una regola
nuova senza prefisso non si applica. Una regola per le pagine reali va scritta con il prefisso
`body:has(.page-content[data-dc]) ...`. In alternativa deve rientrare nelle esenzioni: `.it-header-*`, `.it-footer-*` o
`.it-brand-*` con `!important`, `.cmp-wizard-widget`, `.fc-*`, mappa, editor. Va verificata nel browser sulla pagina vera, non
su una pagina di prova senza `data-dc`.

## Corretto

| Difetto | Correzione |
| --- | --- |
| Campo «Dettagli» nero con testo scuro su dispositivo in tema scuro (#116) | `data-theme="light"` su `<html>` di tutti i layout (daisyUI non applica piu' `color-scheme: dark`), `color-scheme: light`, sfondo bianco dei campi del wizard |
| Traccia senza elenco delle segnalazioni (#117) | «Le tue segnalazioni» per l'utente autenticato (`components/pages/ticket-track.blade.php`), invito ad accedere per l'anonimo; CSS in `app/21-ticket-track.css` |
| Indicatore di caricamento di accesso e registrazione largo ~470 px | Dimensioni fisse a 20 px (SVG proprio e `fi-loading-indicator`), con prefisso `data-dc` |
| Testata con l'email dell'utente | Nome, poi nome e cognome, poi email |
| Voce di menu attiva | Vince il percorso piu' lungo; `header_active` `track` sulla pagina Traccia |
| Piede alto 775 px e copyright su bianco | `min-height: 0`, riga del copyright nella fascia scura |
| Build impossibile senza rete | Tolto il provider `google()` di laravel-vite-plugin (font gia' self-hosted) e `mauve` (inutilizzato) |

## Aperto

- Peso del CSS (3,3 MB su ogni pagina): #102.
- Gravatar e tile caricati prima del consenso: #106.


---

## Fonte: `docs/stories/0035-seo-head-component-sixteen.story.md`

---
title: "[STORY] Head SEO centralizzato per il tema Sixteen"
type: story
module: Sixteen
status: draft
priority: high
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, seo, head, sixteen, laravel-head, docs-first]
qmd: "head SEO sixteen tema component CMS laravel/head documentazione BMAD pianificazione"
related:
  - "../../../../Modules/Cms/docs/stories/0010-seo-head-component.story.md"
  - "../../../../Modules/Cms/docs/seo-head-architecture.md"
  - "../../../../Modules/Cms/docs/wiki/concepts/headernavblock-filament-builder.md"
issues: []
discussions: []
---

# [STORY] Head SEO centralizzato per il tema Sixteen

## Perché

Il tema Sixteen ha attualmente un `<head>` custom e duplicato in più punti:

- `resources/views/pages/index.blade.php` (home) non contiene `<head>` esplicito ma delega a `@extends('layouts.app')`
- `resources/views/livewire/auth/logout.blade.php` ha `<head>` esplicito
- `resources/views/mobile/layout.blade.php` ha `<head>` esplicito
- `resources/views/offline.blade.php` ha `<head>` esplicito

Il modulo Cms possiede già un componente Head completo (`Modules/Cms/app/View/Components/Head.php`) che usa `laravel/head` ed è documentato in `seo-head-architecture.md`. Il componente è già implementato e testato per il tema Two. Questa storia copre l'estensione al tema Sixteen: eliminare i `<head>` duplicati e centralizzare la gestione SEO attraverso il componente Cms.

## Decisione di ownership

- **Cms** possiede il componente visuale/layout `<x-cms::head>` e la sua integrazione con Vite, Livewire, Filament, Alpine e gli stack Blade. La logica SEO (title, description, robots, canonical, hreflang, Schema.org) risiede in Cms.
- **Sixteen** consuma il componente Cms, fornendo solo eventuali override semantici tramite props o stack.
- `laravel/head` è già una dipendenza del modulo Cms (documentato in `seo-head-architecture.md`).

## Acceptance criteria

- [ ] Un solo `<head>` per ciascun layout pubblico di Sixteen che adotta il componente.
- [ ] Charset, viewport, title, description, robots opzionale, theme-color, OG, Twitter, canonical/alternate e asset SEO coerenti con la locale corrente.
- [ ] JSON-LD `Organization` + `WebSite` sulla homepage; sulle pagine interne vengono usati entità pagina + `BreadcrumbList` risolti dal Cms.
- [ ] Dark-mode anti-FOUC e `[x-cloak]` restano prima del primo paint.
- [ ] Nessuna stringa utente hardcoded nelle Blade.
- [ ] PHPStan e test mirati superano i gate del repo.
- [ ] Browser check del tema Sixteen a desktop e 375/768/1440 px senza errori console, head duplicato o contenuto hero nascosto.

## Piano di verifica

1. Testare il render con title/description/robots e homepage/non-homepage.
2. Verificare presenza/assenza dei tag condizionali e unicità dei meta principali.
3. Usare Playwright/Puppeteer se l'app è avviabile: desktop, mobile, dark mode, reduced motion, console e screenshot.
4. Eseguire PHPStan globale e Pest del modulo Cms/Seo.

## Documentazione correlata

- `seo-head-architecture.md` — architettura del componente Head
- `wiki/concepts/headernavblock-filament-builder.md` — header CMS builder
- Storie correlate in `Modules/Cms/docs/stories/`

## Note

Questa storia è in modalità **docs-first** come da istruzioni utente: prima documentare tutto, poi implementare. La documentazione BMAD deve essere creata prima di qualsiasi modifica al codice.

---

## Fonte: `docs/stories/0036-ticket-create-privacy-design-comuni-decision.story.md`

---
id: dcp-456-sixteen
title: "Sixteen: passo privacy tickets/create con informativa a due livelli"
type: story
status: review
module: Sixteen
owner: theme-sixteen
priority: P1
created: 2026-11-12
updated: 2026-11-12
tags: [bmad, ecc, design-comuni, wizard, privacy, progressive-disclosure, wcag]
qmd: "Sixteen tickets create privacy Design Comuni avviso breve link informativa a due livelli"
discussion: "https://github.com/laraxot/theme_sixteen_fila5/discussions/96"
reference: "https://italia.github.io/design-comuni-pagine-statiche/sito/segnalazione-01-privacy.html"
related:
  - "../../../../Modules/Fixcity/docs/stories/dcp-456-passo-1-del-wizard-con-informativa-a-due-livelli.story.md"
  - "../../../../Modules/Fixcity/docs/stories/ticket-create-privacy-avviso-breve.story.md"
---

# DCP-456 — decisione Sixteen sul testo del passo privacy

## Problema e senso

Il primo passo deve spiegare in pochi secondi che cosa sta accettando il cittadino
e dove leggere i dettagli. L'informativa completa è un documento legale; inserirla
nel wizard duplica la fonte e nasconde il consenso in una pagina sproporzionata.
Il riferimento Design Comuni adotta quindi una informativa a due livelli:
avviso essenziale nel flusso e approfondimento raggiungibile dal link.

## Decisione e differenze

La decisione, le alternative scartate e il razionale sono registrati nella
[GitHub discussion #96](https://github.com/laraxot/theme_sixteen_fila5/discussions/96).

| Prima | Decisione | Perché |
|---|---|---|
| `TicketForm::getGdprHtml()` passava tutto il markdown della policy | Renderizzare solo `gdpr_notice.text` localizzato | Riduce il carico cognitivo senza togliere l'informazione essenziale |
| Il wizard duplicava `/privacy` | `/privacy` resta la fonte completa, collegata dal passo | Una sola fonte legale da mantenere |
| Il nome ente poteva mancare | Usare `text_no_name` senza placeholder | Nessun dato tecnico esposto al cittadino |
| Policy non pubblicata | Conservare alert e consenso disabilitato | Non raccogliere dati senza informativa |

Il tema non duplica la copy: il contratto vive nel modulo Fixcity e Sixteen ne
verifica soltanto la resa visuale.

## Contratto visuale

- due paragrafi brevi `text-paragraph`;
- tre link localizzati per lingua: privacy, termini e cookie policy;
- checkbox vicino al link;
- nessun titolo, elenco o paragrafo della policy integrale nello step;
- struttura wizard, autenticazione, validazione e step successivi invariati.

## Acceptance criteria / gate ECC

- [x] policy completa non renderizzata nello step 1;
- [x] link e copy localizzati nelle quattro lingue;
- [x] fallback senza nome ente e alert di policy mancante coperti;
- [x] test Pest nel modulo Fixcity;
- [ ] screenshot autenticati a 375, 768 e 1440 px con account DCP-98;
- [ ] confronto DOM/CSS con il riferimento Design Comuni nei tre viewport.

Verifica applicativa:

```bash
cd laravel
php artisan test --filter='PrivacyStepIsATwoLayerNoticeTest|CreateTicketWizardWidget privacy step notice' Modules/Fixcity/tests
```

La verifica browser autenticata è ancora **non verificata**: senza account DCP-98
il browser anonimo viene correttamente reindirizzato a `/it/auth/login`.

## Fuori scope

Non si modifica `laravel/head`, il componente Cms, il layout Sixteen,
l'autenticazione o il contenuto della pagina CMS `/privacy`.


---

## Fonte: `docs/stories/0037-auth-components-regression-restore.story.md`

---
id: "sixteen-auth-components-regression-restore"
type: "bugfix-story"
title: "Restore auth Blade components deleted in 6cb55f0d (login 500)"
description: "Il commit 6cb55f0d ha cancellato components/auth/{error-summary,field,check}.blade.php ancora referenziati da filament/widgets/auth/* e pages/auth/*: /it/auth/login ritornava 500 'Unable to locate a class or view for component [auth.error-summary]'."
frontmatter:
  severity: "blocker"
  root_cause_commit: "6cb55f0d"
links:
  error: "ViewException: Unable to locate a class or view for component [auth.error-summary]"
---

# Restore auth components — Dev Agent Record

## Perché

`6cb55f0d` (2026-11-11, reorg auth) ha rimosso sei file da `resources/views/components/`:

- `auth/error-summary.blade.php` — usato da login, register, forgot-password, reset-password widget
- `auth/field.blade.php` — usato da register widget
- `auth/check.blade.php` — usato da register widget
- `authentication-card-logo.blade.php` + `authentication-card.blade.php` — servono a `resources/views/auth/*.blade.php` (view legacy non referenziate da route, ma `view:cache` le compila comunque)
- `auth/authentication-card-logo.blade.php` — nessun caller `<x-auth.authentication-card-logo>`

Le classi CSS (`auth-login-alert`, `auth-summary__*`, `auth-field__*`, `auth-check*`) sono rimaste in `components/auth/assets.blade.php`: il vestito c'è, mancava solo il markup.

## Cosa si fa (forward-only)

Re-inserire i tre componenti con il contratto invariato (stesso markup/A11y del DESIGN precedente, verificato contro i caller):

- `<x-auth.error-summary />` — `role="alert"`, `trans_choice('pub_theme::auth_form.summary')`, lista errori `$errors->all()` unique
- `<x-auth.field name label type autocomplete hint required revealable>` — label vera, `aria-invalid`/`aria-describedby`, eye toggle per password
- `<x-auth.check name required>` — checkbox con label slot, errore legato

### Estensione: gate `view:cache`

`php artisan view:cache` compila OGNI `.blade.php` sotto i view path registrati, incluse le view legacy non referenziate da route. Dopo il fix auth il gate falliva ancora su `pub_theme::blocks.services.service-card` (usato da `pages_old1/services/index.blade.php`).

Attraverso scan di compilazione per-file (blade.compiler->compile su tutti i views) sono stati censiti i componenti mancanti: 26 file Sixteen referenziavano ~50 componenti cancellati dallo stesso `6cb55f0d`. Ripristinati da `6cb55f0d^` tutti i file sotto `resources/views/components/` necessari alla compilazione (badge, cards, services, ui/*, accessibility/*, layouts/design-comuni-bare, form-section, action-section, section-border, danger-button, ecc. — 56 file staged con `git add -f` perché `.gitignore` ha il pattern `components`/`layouts` troppo largo e li ignora).

Da notare: `components/` e `layouts/` in `.gitignore` sono pattern senza slash iniziale — matchano `resources/views/components/` e rischiano di far sparire nuovi file dal tracking. Le 246 view component già tracciate lo dimostrano. Da valutare l'ancoraggio `/components` `/layouts` in un task dedicato.

## Verifica

- `curl -s -o /dev/null -w '%{http_code}' http://192.168.1.40:8000/it/auth/login` → 200
- `php artisan view:cache` exit 0 ("Blade templates cached successfully")
- `curl /it/tests` → 200 (era 500 per `layouts.design-comuni-bare` mancante)
- `curl /it/auth/register` → 200
- `vendor/bin/pest Themes/Sixteen/tests/Unit/PartsIncludesResolveTest.php` → passed
- `NoSemanticFolioPageDirectoriesTest` fallisce su `pages/area-personale/` + `pages/pages/` preesistenti — fuori scope, da decidere se le pagine vanno spostate o il test va aggiornato

## Seconda passata (sessione parallela, 2026-11-11): famiglie dinamiche, `.gitignore`, guardia

La scansione statica non vede gli include il cui nome si compone a runtime (`layout-'.$d('layout')`,
`sections.'.$section['type']`). Li ha trovati una scansione HTTP: sitemap per forma di URL (76 su 2108) piu' tutte le
pagine `/it/tests/<slug>` dei JSON (83). Prima: FAQ ×4 lingue in 500 e 20 pagine `/it/tests/*` in 500
(`appuntamento-*`, `segnalazione-*`, `*-area-personale`). Dopo il ripristino: **0 errori 500 sulle 83 pagine tests**, FAQ 200 in it/en/de/es.

Ripristinate da `6cb55f0d^` (solo viste con chiamante vivo o referenziate dal JSON): famiglie `content-page/*` (7),
`report-step/*` (7), `report-area/*` (3), `appointment-step/*` (11), `data-display/*` (7), `layouts/*` (4),
`blocks/geo/mappa-static`, `report-partials/{rating,stepper}`, `wizard/summary-{shell,callout,sections}`.

**`.gitignore` ancorato** (era l'aperto di sopra): `components` → `/components`, `layouts` → `/layouts`. Prima 34 viste
ripristinate stavano su disco ma fuori da git (un commit di sync non le avrebbe incluse, e la sync successiva le avrebbe
perse di nuovo). Ora sono visibili come `??`. Le righe le aveva aggiunte la stessa sync `6cb55f0d`.

**Guardia** `tests/Unit/PartsIncludesResolveTest.php` estesa: la variabile (`$parts`, `$wizard`) si risolve nel file o nelle
cartelle antenate (`report-step/layout-*` eredita `$parts` dal padre); piu' un controllo che `.gitignore` non contenga
`components`/`layouts` senza ancora. Era ROSSA su 4 + 4 + 3 hit prima dei ripristini. Pint ok, Pest 2/2, PHPStan 0.

Ancora aperto: gli include a nome composto a runtime restano coperti solo dalla scansione HTTP (non da un test);
audit dell'area loggata; revisione UI/UX e docs di moduli/temi (vedi i task successivi in questa story).


---

## Fonte: `docs/stories/0038-dcp-458-ticket-privacy-system-copy-and-legal-links.story.md`

---
id: DCP-458-theme
title: Sixteen: parity dello step privacy con copy di sistema e link legali
type: decision
status: linked-to-module-story
related_story: ../../../Modules/Fixcity/docs/stories/0038-dcp-458-ticket-privacy-system-copy-and-legal-links.story.md
discussion: https://github.com/laraxot/theme_sixteen_fila5/discussions/96
issue: https://github.com/laraxot/theme_sixteen_fila5/issues/98
---

Il tema mantiene il markup corto del riferimento Design Comuni: avviso, link privacy,
approfondimenti legali e checkbox. La semantica è di Fixcity e resta nel modulo; Sixteen
non inserisce stringhe o URL hardcoded. Il contratto del componente è data-driven e usa
link già localizzati dal modulo. La verifica visuale deve includere utente autenticato,
375/768/1440 px e controllo di assenza overflow.


---

## Fonte: `docs/stories/0039-audit-qualita.story.md`

---
title: "Audit qualita' — tema Sixteen"
type: story
theme: Sixteen
status: in-progress
created: 2026-11-19
updated: 2026-11-19
issue: https://github.com/laraxot/base_techplanner_fila5/issues/64
tags: [bmad, audit, docs, qualita]
---

# Audit qualita' — tema Sixteen

**Fase BMAD**: Dev + QA. **Issue**: [#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Audit parallelo dei temi (nomi `.md` senza date, indice unico della docs, file morti, PHPStan, test).

## Risultati

- Nomi `.md`: nessun file datato. Le cartelle `Meetup/docs/screenshots/2026-*` non riguardano Sixteen.
- Indici: rimossi gli indici storici `00-index.old.md`, `documentation-index.old.md`, `index.historical-bmad.old.md` e il residuo
  `00-INDEX.md.tmp`; aggiornato il paragrafo in `00-INDEX.md` (indice operativo unico, ingresso `README.md`).
- Nessun duplicato esatto nella docs.

## Codice e test

- PHPStan (`analyse Themes`): 592 errori in Sixteen (soprattutto `config/sixteen.php`, `config/spid.php`, `config/cie.php`,
  `app/Actions/MenuBuilderAction.php`, controller SPID/CIE e test). Non corretti: il tema non e' attivo in questo progetto.
- Pest `tests/Unit`: 382 passati, 61 falliti, 6 saltati. I fallimenti dipendono dall'ambiente: `pub_theme` qui e' Two (viste
  `pub_theme::...` di Sixteen non trovate) e mancano gli asset compilati in `public/assets/`.

## Aperto

- 196 file della docs citano ancora `npm run copy` o `public/themes/...`: vanno corretti o archiviati con calma.
- Ridurre gli indici rimasti (`index.md`, `00-homepage-replication-index.md`, `replikate-master-index.md`, ...).



### Audit UI/UX con impeccable, ui-ux-pro-max e taste (27/12, laraxot/base_fixcity_fila5#783)

`impeccable detect` su 8 pagine (home, elenco, dettaglio, segui, segui con numero, login, FAQ, registrazione) a 390,
768 e 1440 px, sul tenant fixcity (che usa ancora Sixteen). Prima e dopo:

| Rilievo | Prima | Dopo | Esito |
|---|---|---|---|
| `straggler` (parola sola sull'ultima riga) | 26 | 0 | `app/25-text-wrap.css`: `text-wrap: pretty` sui testi |
| `unbalanced-heading` | 2 | 0 | `text-wrap: balance` sui titoli |
| `line-length` (dettaglio, ~113 caratteri) | 2 | 0 | `.td-prose` 46rem -> 60ch |
| `hover-layout-shift` | 50 | 50 | Falso positivo: link «salta al contenuto» nascosti fino al focus |
| `buried-raster` | 9 | 16 | Falso positivo: tile Leaflet durante la dissolvenza |
| `hero-eyebrow-chip`, `kicker-above-heading` | 3 | 3 | Decisione: la categoria sopra il titolo del hero e' un modello Designers Italia; vince il brief, non il gusto della skill |

Test del tema: 1150 passati; 5 falliscono da settimane per componenti `blocks/flow/*` che nessuna pagina mostra
(chiavi `fixcity::segnalazione.*` inesistenti, bottone espanso in `area-personale/dashboard`). Da decidere se
cancellarli (Sixteen e' riferimento legacy). `SeoHeadTest` allineato al fallback og reale (#169).

---

## Fonte: `docs/stories/0701-tests-segnalazione-wizard-parity.story.md`

---
id: "sixteen-fo-tests-segnalazione-wizard"
type: "story"
title: "Tests DesignComuni: complete segnalazione wizard parity (4 steps + elenco + area personale)"
status: in-progress
parent: STORY-701
tags: [design-comuni, segnalazione, wizard, tailwind, alpine, parity, tests-pages]
github_issue: "https://github.com/italia/design-comuni-pagine-statiche/issues"
github_discussion: "https://github.com/italia/design-comuni-pagine-statiche/discussions"
design_ref: "https://italia.github.io/design-comuni-pagine-statiche/sito/segnalazione-01-privacy.html"
created: 2026-10-11
updated: 2026-10-11
---

# Story: Tests DesignComuni — Segnalazione Wizard Parity

## Goal

Create JSON content + Tailwind blade components for all `tests.segnalazione-*` pages
so they visually match `design-comuni-pagine-statiche` segnalazione wizard:

| URL local | Reference | Blade component |
|---|---|---|
| `/it/tests/segnalazione-privacy` | `segnalazione-01-privacy.html` | `flow/segnalazione/01-privacy.blade.php` |
| `/it/tests/segnalazione-dati` | `segnalazione-02-dati.html` | `flow/segnalazione/02-dati.blade.php` |
| `/it/tests/segnalazione-riepilogo` | `segnalazione-03-riepilogo.html` | `flow/segnalazione/03-riepilogo.blade.php` |
| `/it/tests/segnalazione-conferma` | `segnalazione-04-conferma.html` | `flow/segnalazione/04-conferma.blade.php` |
| `/it/tests/segnalazioni-elenco` | `segnalazioni-elenco.html` | `segnalazioni-elenco/default.blade.php` |
| `/it/tests/segnalazione-area-personale` | `segnalazione-area-personale.html` | `segnalazione-area-personale/default.blade.php` |

## Completed

- [x] Converted `01-privacy.blade.php` from Bootstrap Italia to TailwindCSS + Alpine.js
- [x] Converted `02-dati.blade.php` from Bootstrap Italia to TailwindCSS + Alpine.js
- [x] Converted `03-riepilogo.blade.php` from Bootstrap Italia to TailwindCSS + Alpine.js
- [x] Converted `04-conferma.blade.php` from Bootstrap Italia to TailwindCSS + Alpine.js
- [x] Created `tests.segnalazione-privacy.json` content config
- [x] Created `tests.segnalazione-dati.json` content config
- [x] Created `tests.segnalazione-riepilogo.json` content config
- [x] Created `tests.segnalazione-conferma.json` content config
- [x] Created `tests.segnalazioni-elenco.json` content config
- [x] Created `tests.segnalazione-area-personale.json` content config
- [x] Created `segnalazioni-elenco/default.blade.php` (Tailwind, no BS Italia)
- [x] Created `segnalazione-area-personale/default.blade.php` (Tailwind, no BS Italia)
- [x] Verified header.json structure matches Twig template expectations
- [x] Moved all blade files from `resources/view/` to `resources/views/`
- [x] Pint PSR-12: all files formatted
- [x] PHPStan: no new errors introduced


---

## Fonte: `docs/stories/0702-tests-risultati-ricerca-parity.story.md`

---
id: "sixteen-fo-tests-risultati-ricerca-parity"
type: "story"
title: "Tests DesignComuni: risultati-ricerca (search results) parity"
status: todo
parent: STORY-702
tags: [design-comuni, search, risultati-ricerca, tailwind, alpine, parity, tests-pages, bmad]
design_ref: "https://italia.github.io/design-comuni-pagine-statiche/sito/risultati-ricerca.html"
local_route: "http://192.168.1.40:8000/it/tests/risultati-ricerca"
content_json: "laravel/config/local/fixcity/database/content/pages/tests.risultati-ricerca.json"
created: 2026-10-13
updated: 2026-10-13
---

# Story 702 — Tests risultati-ricerca parity

## Goal

Portare `http://192.168.1.40:8000/it/tests/risultati-ricerca` al minimo
90% di body HTML parity e 97% di visual parity con
`https://italia.github.io/design-comuni-pagine-statiche/sito/risultati-ricerca.html`.

## Why now (root cause of the gap)

La rotta `/it/tests/risultati-ricerca` e' servita da
`pages/tests/[slug].blade.php` (Folio `name('tests.view')`) che renderizza
`@volt('tests.view')` + `<x-page :slug="tests.risultati-ricerca">`.
Il blocco CMS attuale e' un componente Livewire/Volt generico che:

1. mostra chiavi di traduzione NON risolte (`fixcity::search.results.title`,
   `fixcity::search.results.subtitle`) invece del testo italiano;
2. produce un `<main>` di sole 46 tag visibili (titolo, sottotitolo, poche
   card "Risultati per cimitero", badge "service") contro le 1227 tag della
   reference;
3. inoltra il `wire:snapshot` Livewire nel DOM (payload ~70 KB), che gonfia
   il body e rompe la comparazione token-per-token;
4. NON contiene breadcrumb, form di ricerca (lente + pulsante "Cerca"),
   filtri sidebar (Tipologie, altre tipologie, argomenti), lista risultati
   con paginazione, rating/feedback e contatti.

La reference `risultati-ricerca.html` ha invece questa struttura DOM:

- `<main>` > `h1.visually-hidden#search-container` ("Ricerca")
- `container` > `cmp-breadcrumbs` (Home / Ricerca)
- `container` > `form-group.cmp-input-search-button` > `input-group`
  (prepend con `svg#it-search` + `input[type=search]` + `btn.btn-primary`
  "Cerca")
- `container` > `row.justify-content-center`
  - `col-lg-3.d-none.d-lg-block.scroll-filter-wrapper` > `fieldset`
    (legend "Tipologie" + checkbox list con contatori, altri filtri)
  - `col-lg-9` > risultati (card con titolo, badge tipo, snippet, categoria,
    data) + paginazione
- `h2.title-medium-2-semi-bold[data-element=feedback-title]` + rating
  (`#rating-feedback`)
- `h2.title-medium-2-semi-bold` + contatti (card contatti + "Problemi in
  città")

## Tasks

- [ ] Creare/aggiornare `tests.risultati-ricerca.json` con tutti i blocchi
      della reference (breadcrumb, search form, filters, results, rating,
      contacts) — contenuto JSON-driven, nessun testo hardcoded nel blade.
- [ ] Creare un blocco riutilizzabile `components/blocks/search-results/`
      (o `catalog-page` dedicato) che renderizzi la struttura reference con
      Tailwind utilities + SVG inline (NO Bootstrap Italia, NO `btn-primary`
      come classe Bootstrap, NO sprite `bootstrap-italia`).
- [ ] Risolvere le chiavi `fixcity::search.results.*`: usare testo italiano
      dal JSON o registrare le chiavi nel language file `fixcity`.
- [ ] Eliminare il `wire:snapshot` Livewire dal body della pagina di test
      (il confronto parity deve misurare il DOM visibile, non il payload
      Livewire). Valutare rendering server-side del blocco per le pagine di
      parity.
- [ ] Filtri sidebar: checkbox `input[type=checkbox]` con contatori,
      `legend.h6.text-uppercase`, accessibili (label/for).
- [ ] Risultati: card con titolo link, badge tipo, snippet, categoria, data;
      paginazione `cmp-pagination`.
- [ ] Rating 1-5 + feedback positivo/negativo + dettaglio opzionale +
      conferma (stessa contract della homepage).
- [ ] Contatti: card "Contatta il comune" + "Problemi in città" con icone
      SVG inline.

## Acceptance criteria

1. body HTML parity >= 90% contro `risultati-ricerca.html` (tag visibili,
   esclusi script/style e snapshot Livewire).
2. visual parity >= 97% a 375/768/1440 px (controlled, con
   `--stub-images picsum.photos`).
3. HTTP 200, zero errori console, zero immagini mancanti, zero overflow
   orizzontale.
4. Zero riferimenti `bootstrap-italia` nel markup di produzione; zero classi
   Bootstrap utility (`d-none`, `d-md-block`, `btn-primary`).
5. WCAG 2.1 AA: focus visibile, label/for, contrasto, nomi accessibili.

## Verification

```bash
npm run build   # da laravel/Themes/Sixteen
node bashscripts/tools/visual/compare-body-html.mjs \
  https://italia.github.io/design-comuni-pagine-statiche/sito/risultati-ricerca.html \
  http://192.168.1.40:8000/it/tests/risultati-ricerca --json
node bashscripts/tools/visual/compare-screenshots.mjs ... --stub-images picsum.photos
curl -sS http://192.168.1.40:8000/it/tests/risultati-ricerca | rg -i \
  "bootstrap-italia\.(min\.css|comuni\.css|bundle)|bootstrap\.loadFonts" | wc -l  # => 0
```

## Definition of done

Metriche allegate alla story (non valutazioni soggettive). Controlled visual
parity e' il release gate; raw parity resta evidence diagnostica.


---

## Fonte: `docs/stories/0703-tests-segnalazione-remaining-parity.story.md`

---
id: "sixteen-fo-tests-segnalazione-remaining-parity"
type: "story"
title: "Tests DesignComuni: remaining segnalazione wizard + elenco + area-personale parity"
status: todo
parent: STORY-703
tags: [design-comuni, segnalazione, wizard, tailwind, alpine, parity, tests-pages, bmad]
design_ref: "https://italia.github.io/design-comuni-pagine-statiche/sito/"
created: 2026-10-13
updated: 2026-10-13
supersedes_note: "STORY-701 e' marcata completed ma le metriche 2026-10-13 mostrano che 4 pagine sono ancora sotto il gate 90%."
---

# Story 703 — Remaining segnalazione wizard parity

## Why this story exists

STORY-701 (`0701-tests-segnalazione-wizard-parity.story.md`) e' marcata
`status: completed`, ma la misura body-tag parity del 2026-10-13 dimostra
che quattro pagine sono ancora ben sotto il gate del 90%:

| URL local | Reference | ref tags | live tags | parity |
|---|---|---:|---:|---:|
| `/it/tests/segnalazione-area-personale` | `segnalazione-area-personale.html` | 986 | 56 | **6%** |
| `/it/tests/segnalazione-dettaglio` | `segnalazione-dettaglio.html` | 850 | 248 | **29%** |
| `/it/tests/segnalazioni-elenco` | `segnalazioni-elenco.html` | 775 | 354 | **46%** |
| `/it/tests/segnalazione-02-dati` | `segnalazione-02-dati.html` | 389 | 313 | **80%** |

STORY-701 va corretta a `status: in-progress` (o `partial`) per non
falsare lo stato del backlog.

## Root cause (per pagina)

- **area-personale (6%)**: il blocco corrente e' una shell quasi vuota;
  manca l'intera area personale (profilo, stato segnalazioni, azioni,
  menu laterale) che la reference renderizza in ~986 tag.
- **dettaglio (29%)**: mancano timeline dello stato, allegati, mappa,
  dettagli ente, azioni cittadino, rating.
- **elenco (46%)**: manca la lista completa con filtri, ordinamento,
  stati e paginazione; restano poche righe.
- **02-dati (80%)**: vicina al gate; mancano campi/label e validazione
  per ~76 tag.

## Tasks

- [ ] Correggere `701-...story.md` a `status: in-progress`.
- [ ] `segnalazione-area-personale`: ricostruire il blocco
      `segnalazione-area-personale/default.blade.php` + JSON
      `tests.segnalazione-area-personale.json` sulla reference.
- [ ] `segnalazione-dettaglio`: completare timeline, allegati, mappa,
      dettagli, azioni in `segnalazione-dettaglio` block + JSON.
- [ ] `segnalazioni-elenco`: completare filtri, ordinamento, stati,
      paginazione in `segnalazioni-elenco/default.blade.php` + JSON.
- [ ] `segnalazione-02-dati`: aggiungere i ~76 tag mancanti (campi,
      label, helper, validazione).
- [ ] Ogni blocco: Tailwind utilities + SVG inline; nessuna classe
      Bootstrap utility (`d-none`, `d-md-block`, `btn-primary`);
      nessun riferimento `bootstrap-italia`.

## Acceptance criteria

1. Ciascuna pagina: body HTML parity >= 90% e visual parity >= 97%
   (controlled) a 375/768/1440 px.
2. HTTP 200, zero errori console, zero immagini mancanti, zero overflow.
3. Zero riferimenti `bootstrap-italia`; zero classi Bootstrap utility.
4. WCAG 2.1 AA pulito (AxeBuilder zero violazioni).

## Verification

```bash
npm run build   # da laravel/Themes/Sixteen
# per pagina: confronto body HTML + screenshot controlled vs reference
node bashscripts/tools/visual/compare-body-html.mjs \
  "https://italia.github.io/design-comuni-pagine-statiche/sito/<ref>.html" \
  "http://192.168.1.40:8000/it/tests/<slug>" --json
```

## Definition of done

Metriche per pagina allegate alla story; 701 riaperta e poi richiusa
solo quando tutte e quattro le pagine superano il gate.


---

## Fonte: `docs/stories/0704-tests-index-parity.story.md`

---
id: "sixteen-fo-tests-index-parity"
type: "story"
title: "Tests DesignComuni: /it/tests/ index parity"
status: todo
parent: STORY-704
tags: [design-comuni, index, tailwind, alpine, parity, tests-pages, bmad]
design_ref: "https://italia.github.io/design-comuni-pagine-statiche/index.html"
local_route: "http://192.168.1.40:8000/it/tests/"
content_json: "laravel/config/local/fixcity/database/content/pages/tests.index.json"
created: 2026-10-13
updated: 2026-10-13
---

# Story 704 — Tests index parity

## Goal

Portare `http://192.168.1.40:8000/it/tests/` al minimo 90% body HTML
parity e 97% visual parity con
`https://italia.github.io/design-comuni-pagine-statiche/index.html`.

## Current state (2026-10-13)

- ref tags: 1492, live tags: 472 -> **32%**.
- La rotta e' `pages/tests/index.blade.php` (`name('tests.index')`);
  il fallback `pageSlug` di `[slug].blade.php` ora e' `tests.index`
  (fix 2026-10-13: prima era `tests`, che non corrispondeva a nessun
  contenuto JSON).

## Root cause

L'index locale e' un elenco sintetico di link alle pagine di test; la
reference e' una landing completa Design Comuni (hero, servizi, novita',
argomenti, siti tematici, contatti, footer). Manca la maggior parte dei
blocchi.

## Tasks

- [ ] Allineare `tests.index.json` ai blocchi della reference.
- [ ] Completare `pages/tests/index.blade.php` (o il blocco che
      renderizza) con i blocchi mancanti in Tailwind + SVG inline.
- [ ] Verificare che `mount()` di `[slug].blade.php` continui a
      passare `tests.index` (non `tests`) quando `$slug` e' vuoto.

## Acceptance criteria

1. body HTML parity >= 90%, visual parity >= 97% (controlled) a
   375/768/1440 px.
2. HTTP 200, zero errori console, zero overflow orizzontale.
3. Zero riferimenti `bootstrap-italia`; zero classi Bootstrap utility.
4. WCAG 2.1 AA pulito.

## Verification

```bash
npm run build   # da laravel/Themes/Sixteen
node bashscripts/tools/visual/compare-body-html.mjs \
  https://italia.github.io/design-comuni-pagine-statiche/index.html \
  http://192.168.1.40:8000/it/tests/ --json
```

## Definition of done

Metriche allegate; controlled visual parity e' il release gate.


---

## Fonte: `docs/stories/0705-tests-domande-frequenti-parity.story.md`

---
id: "sixteen-fo-tests-domande-frequenti-parity"
type: "story"
title: "Tests DesignComuni: /it/tests/domande-frequenti (FAQ) parity"
status: todo
parent: STORY-705
tags: [design-comuni, faq, tailwind, alpine, parity, tests-pages, bmad]
design_ref: "https://italia.github.io/design-comuni-pagine-statiche/sito/domande-frequenti.html"
local_route: "http://192.168.1.40:8000/it/tests/domande-frequenti"
content_json: "laravel/config/local/fixcity/database/content/pages/tests.domande-frequenti.json"
blade_component: "laravel/Themes/Sixteen/resources/views/components/blocks/faq/default.blade.php"
created: 2026-10-13
updated: 2026-10-13
---

# Story — Tests /it/tests/domande-frequenti (FAQ) parity

## Obiettivo
Portare `/it/tests/domande-frequenti` al minimo 90% body HTML parity e 97% visual parity con la reference Design Comuni.

## Stato attuale
- Componente blade `faq/default.blade.php`: ESISTENTE (accordion Alpine, `questions` array, `icon`, `x-data` toggle).
- JSON `tests.domande-frequenti.json`: AGGIORNATO con 4 Q/A reali (accesso servizi, pagamenti, certificato residenza, contatti).
- Stack: Tailwind + Alpine + Lit + DaisyUI + Flowbite (NO Bootstrap Italia).
- Gate: 90% HTML / 97% visual.

## Task
- [x] Verificare componente blade `faq/default.blade.php`.
- [x] Aggiornare JSON con contenuti reali.
- [ ] Verificare rendering locale (`/it/tests/domande-frequenti`) con screenshot a 375/768/1440.
- [ ] Aggiornare BMAD log (docs/wiki/log.md) con decisione.

## Verifica
```bash
node bashscripts/tools/visual/compare-body-html.mjs \
  https://italia.github.io/design-comuni-pagine-statiche/sito/domande-frequenti.html \
  http://192.168.1.40:8000/it/tests/domande-frequenti --json
```

## Storia nuova iniziativa
Iniziativa tracciata con `hindsight_capture_initiative`: `kp-7f8e85f1d7d34532bcd1e7de08753ce2` (FAQ domande-frequenti).


---

## Fonte: `docs/stories/front-office-full-review.story.md`

---
title: "Sixteen - Controllo completo del front office (anonimo e cittadino)"
type: story
bmad: true
status: done
created: 2026-11-12
owner: Themes/Sixteen
related:
  - https://github.com/laraxot/module_fixcity_fila5/blob/dev/docs/stories/release-readiness-ci-and-flows.story.md
  - https://github.com/laraxot/theme_sixteen_fila5/issues/116
  - https://github.com/laraxot/theme_sixteen_fila5/issues/117
  - https://github.com/laraxot/module_fixcity_fila5/issues/70
  - https://github.com/laraxot/module_fixcity_fila5/issues/73
---

# Controllo completo del front office

App avviata da zero (PHP 8.4, MariaDB, dati demo) e percorsa con Playwright, desktop 1366 px e mobile 390 px, da anonimo e da
cittadino registrato: registrazione, verifica email, wizard con foto, Traccia, dettaglio, area personale.

## Come lavorare sul CSS del tema (da ricordare)

`postcss/isolate-legacy-important.cjs` limita **ogni** regola fuori ambito agli elementi che NON stanno in una pagina
`data-dc` (`:not(:where(body:has(.page-content[data-dc]) *))`). Quasi tutte le pagine reali sono `data-dc`, quindi una regola
nuova senza prefisso non si applica. Una regola per le pagine reali va scritta con il prefisso
`body:has(.page-content[data-dc]) ...`. In alternativa deve rientrare nelle esenzioni: `.it-header-*`, `.it-footer-*` o
`.it-brand-*` con `!important`, `.cmp-wizard-widget`, `.fc-*`, mappa, editor. Va verificata nel browser sulla pagina vera, non
su una pagina di prova senza `data-dc`.

## Corretto

| Difetto | Correzione |
| --- | --- |
| Campo «Dettagli» nero con testo scuro su dispositivo in tema scuro (#116) | `data-theme="light"` su `<html>` di tutti i layout (daisyUI non applica piu' `color-scheme: dark`), `color-scheme: light`, sfondo bianco dei campi del wizard |
| Traccia senza elenco delle segnalazioni (#117) | «Le tue segnalazioni» per l'utente autenticato (`components/pages/ticket-track.blade.php`), invito ad accedere per l'anonimo; CSS in `app/21-ticket-track.css` |
| Indicatore di caricamento di accesso e registrazione largo ~470 px | Dimensioni fisse a 20 px (SVG proprio e `fi-loading-indicator`), con prefisso `data-dc` |
| Testata con l'email dell'utente | Nome, poi nome e cognome, poi email |
| Voce di menu attiva | Vince il percorso piu' lungo; `header_active` `track` sulla pagina Traccia |
| Piede alto 775 px e copyright su bianco | `min-height: 0`, riga del copyright nella fascia scura |
| Build impossibile senza rete | Tolto il provider `google()` di laravel-vite-plugin (font gia' self-hosted) e `mauve` (inutilizzato) |

## Aperto

- Peso del CSS (3,3 MB su ogni pagina): #102.
- Gravatar e tile caricati prima del consenso: #106.
