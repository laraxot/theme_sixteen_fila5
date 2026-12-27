# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0001-data-attributes-named-by-role.md`

---
title: "ADR — Gli attributi data-* si chiamano col ruolo dell'elemento, mai col nome del tema"
type: decision
status: accepted
theme: Sixteen
created: 2026-11-24
updated: 2026-11-26
decision-makers: [team front office]
related:
  - ../data-attribute-rule.md
  - 0002-design-comuni-html-parity.md
---

# ADR: `data-*` per ruolo, non per proprietario

## Contesto

Fino al 2026-10-29 il menu mobile usava `data-sixteen-mobile-nav*` e `resources/js/app.js` scriveva
`data-sixteen-alpine-components` su `<html>`: un prefisso «ordinato» per evitare collisioni. Il riferimento Design Comuni
(33 pagine) usa 12 nomi `data-*` in tutto (`data-element`, `data-bs-*`, `data-step`, ...) e **nessuno** porta il nome di un
tema o di un progetto (inventario e comando di rigenerazione in [data-attribute-rule](domain-01.md)). Con la
[parità HTML](decisions-01.md), un attributo che il riferimento non ha è già una differenza. Che nome dare a un
aggancio per JS, test o analytics?

## Driver della decisione

- Il markup deve restare confrontabile col riferimento: ogni attributo in più è drift.
- Gli agganci devono sopravvivere agli spostamenti di un componente tra temi e moduli.
- Un test o uno strumento di analytics deve poter cercare un ruolo (`data-element`) senza conoscere il tema che ospita
  l'elemento.
- Il nome di un tema o di un progetto nel markup rende il tema non riusabile da un altro ente.

## Alternative scartate

- **Prefisso del tema** (`data-sixteen-*`): evita collisioni che nel riferimento non esistono e introduce drift in ogni pagina.
- **Prefisso del modulo che possiede il componente**: il nome descrive chi ospita, non cosa fa l'elemento; cambia se il
  componente si sposta di modulo.
- **Solo classi CSS come aggancio JS**: accoppia stile e comportamento; resta ammesso solo quando la classe è del riferimento.

## Decisione

Scala di scelta, ci si ferma al primo gradino che basta:

1. l'aggancio che il riferimento ha già (classe, `id`, `data-bs-*`): il renderer canonico `sections/header/v1` vive solo di questi;
2. `data-element="<ruolo>"`, il pattern nativo del riferimento;
3. `data-<comportamento>` generico (`data-mobile-nav`, `data-mobile-nav-toggle`);
4. stato solo runtime con `dataset`, mai nell'HTML renderizzato dal server.

Vietati `data-sixteen-*`, `data-<modulo>-*`, `data-<progetto>-*`, in Blade, JS (`dataset.*`, `getAttribute`) e CSS.

## Conseguenze

- Buono: markup confrontabile col riferimento; gli agganci sopravvivono a spostamenti tra temi e moduli.
- Cattivo: i nomi generici possono collidere tra componenti diversi: chi aggiunge un `data-<comportamento>` cerca prima nel
  riferimento e nel tema.
- Cattivo: la guardia automatica non copre tutto il divieto (vedi «Stato attuale»).

## Stato attuale

- Il «debito» della versione del 2026-11-24 non c'è più: `rg -n "data-mobile-nav" laravel/Themes/Sixteen/resources/views`
  non trova nessuna Blade che emetta `data-mobile-nav*` (restano i selettori opzionali in
  `resources/js/theme/header-mobile-nav.js:6-41` e in due CSS), e `rg -l "data-sixteen" laravel/Themes/Sixteen/public` non trova
  nulla: i bundle serviti sono stati ricostruiti.
- La guardia cerca `data-(sixteen|two|fixcity|techplanner)` e `dataset.(sixteen|fixcity|techplanner)`
  (`tests/Unit/DataAttributeParityContractTest.php:46`): un `data-<modulo>-*` non è intercettato, anche se questo ADR lo vieta.
- Il codice di oggi contiene proprio quel caso: `resources/views/components/layouts/main.blade.php:57` mette
  `data-geo-tile-url` e `data-geo-nominatim-url` su `<html>` (il commento alle righe 55-56 ne spiega il motivo: proxy del modulo
  Geo, issue #106) e `resources/views/components/blocks/geo/mappa-static.blade.php:42` ha `data-geo-local="true"` dentro il
  body. Sono nomi `data-<modulo>-*`, vietati dalla Decisione: o si riscrivono secondo la scala (per esempio con la
  configurazione letta dal JS invece che da attributi), o l'ADR ammette un'eccezione scritta per i dati di configurazione su
  `<html>`. Decisione aperta, da prendere con l'owner della parità HTML.

## Conferma

- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit/DataAttributeParityContractTest.php` (sorgente, senza app): il
  primo test fallisce se un Blade, JS o CSS di `resources/` scrive un `data-*` col nome del tema, di un tema fratello o del
  progetto; il secondo fallisce se una Blade emette un `data-mobile-nav*` che nessun JS o CSS legge.
- Per il divieto sui nomi di modulo, comando di review da `laravel/`:
  `rg -n "data-(geo|fixcity|cms|user|ticket)[a-z-]*=" Themes/Sixteen/resources/views` (oggi trova i tre punti elencati sopra;
  a decisione presa deve tornare vuoto o coincidere con l'eccezione scritta). Nessun test automatico oggi; proposta:
  estendere l'espressione regolare del test ai nomi di `Modules/*`.


---

## Fonte: `docs/adr/0002-design-comuni-html-parity.md`

---
title: "ADR — Sixteen e' un clone di Design Comuni: l'HTML del body resta uguale al riferimento"
type: decision
status: accepted
theme: Sixteen
created: 2026-11-24
updated: 2026-11-26
decision-makers: [team front office]
related:
  - ../body-class-rule.md
  - ../data-attribute-rule.md
  - 0001-data-attributes-named-by-role.md
---

# ADR: l'HTML dentro `<body>` e' quello di Design Comuni, cambiano solo CSS e JS

## Contesto

Sixteen è il tema per siti di enti pubblici italiani. Il modello AgID per i siti dei Comuni è il kit
[Design Comuni](https://italia.github.io/design-comuni-pagine-statiche/sito/): le verifiche di conformità (checklist,
`data-element` letti dagli strumenti di monitoraggio) si basano su quel markup. La copia locale del riferimento sta in
`Themes/Sixteen/Main_files/five/` (`index.html`, `accesso-servizio.html`, `segnalazione-01-privacy.html`,
`segnalazione-02-dati.html`, `assets/`). Il tema non usa Bootstrap Italia JS né il suo CSS: Tailwind v4 in
`resources/css/app.css` e Alpine/Livewire (`docs/NO_BOOTSTRAP_ITALIA.md`). Quando il markup «di comodo» diverge dal
riferimento (una classe in più, un wrapper, un attributo proprio), si accetta la differenza o si adatta il CSS?

## Driver della decisione

- La conformità deve essere leggibile dal markup e confrontabile in modo meccanico (diff del `<body>` della pagina servita
  contro la pagina del riferimento), non solo a occhio.
- Un solo sistema di stile: Tailwind per il CSS e Alpine/Livewire per il comportamento, senza il JS di Bootstrap accanto
  (`docs/NO_BOOTSTRAP_ITALIA.md`).
- Le varianti di sezione si scelgono dai JSON del tenant, ma il renderer canonico di ogni sezione è uno solo e resta
  allineato al riferimento (`components/sections/header/v1.blade.php`, `components/sections/footer/v1.blade.php`).
- Ogni differenza dal riferimento va rispiegata a ogni audit: meglio non produrne.

## Alternative scartate

- **Markup proprio «semantico» con il solo aspetto di Design Comuni**: sembra uguale a occhio ma perde i `data-element` e
  la struttura che i controlli AgID leggono; ogni differenza va rispiegata a ogni audit.
- **Bootstrap Italia completo (CSS + JS)**: parità gratuita, ma due sistemi di stile e il JS di Bootstrap accanto a
  Livewire/Alpine; scelta respinta in `docs/NO_BOOTSTRAP_ITALIA.md`.
- **Parità solo visiva (screenshot)**: tollera markup diverso con resa uguale, quindi non protegge accessibilità e
  `data-element`.

## Decisione

- L'HTML dentro `<body>` (esclusi gli `<script>`) di ogni pagina del front office è **uguale** a quello della pagina
  corrispondente del riferimento: stessi tag, classi, `id`, attributi, `data-element`.
- Si sostituiscono solo: CSS (classi del riferimento ristilizzate in Tailwind) e JS (comportamento `data-bs-*` reso da
  Alpine/runtime del tema, `resources/js/theme/header-mobile-nav.js`).
- Le varianti di sezione si scelgono dai JSON di contenuto del tenant (`"view": "pub_theme::components.sections.header.v1"`
  in `config/local/fixcity/database/content/sections/header.json:16`): il renderer canonico è quello allineato al riferimento.
- Regole figlie: [body-class-rule](../body-class-rule.md) (nessuna classe propria sul `<body>`) e
  [attributi `data-*`](decisions-01.md).

## Conseguenze

- Buono: confronto meccanico con il riferimento, conformità AgID leggibile dal markup.
- Cattivo: il CSS deve ricreare in Tailwind classi Bootstrap (`it-header-wrapper`, `navbar-collapsable`, ...); niente
  scorciatoie di markup per comodità del componente.
- Debito: restano varianti legacy di header non allineate (elencate in `../data-attribute-rule.md`); lo script di confronto
  `bashscripts/html/html-structure-compare.sh`, citato dai docs, non esiste nell'albero: il confronto oggi è manuale
  (`curl` + `diff`).

## Stato attuale

- La regola globale «013-design-comuni-html-match» (CRITICAL), citata da questo ADR nella versione del 2026-11-24 e da
  `docs/data-attribute-rule.md`, non è presente in questo checkout: `find . -name '013-design*'` dalla radice del repo non trova
  nulla (`bashscripts/` è un repository a parte). Il contenuto della regola vale quindi qui solo come riportato nella sezione
  Decisione.
- Il test sul footer (sotto) richiede il boot dell'app (`uses(TestCase::class)` con `Tests\TestCase`, riga 12 del file); non
  eseguito in questa passata.

## Conferma

- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Feature/Components/FooterV1DesignComuniStructureTest.php`: la struttura
  del footer (`it-footer > it-footer-main > it-footer-small-prints`) è quella del riferimento (richiede il boot dell'app).
- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit/DataAttributeParityContractTest.php`: nessun `data-*` col nome del
  tema (sorgente, senza app).
- Il resto è solo revisione: diff del `<body>` della pagina servita contro la pagina corrispondente in
  `Themes/Sixteen/Main_files/five/`. Nessuna conferma automatica oggi per header, pagine del wizard e blocchi; proposta: un
  test sorgente che confronti la sequenza di tag e `data-element` di `sections/header/v1.blade.php` con `Main_files/five/index.html`.


---

## Fonte: `docs/adr/0003-digital-identity-routes-off-by-default.md`

---
title: "ADR — Le rotte SPID e CIE del tema sono spente finche' non si abilitano esplicitamente"
type: decision
status: accepted
theme: Sixteen
created: 2026-11-24
updated: 2026-11-26
decision-makers: [team front office]
related:
  - ../contracts/spid-auth-action.md
  - ../contracts/cie-auth-action.md
  - ../../app/Providers/ThemeServiceProvider.php
  - ../../routes/auth.php
---

# ADR: identità digitale (SPID/CIE) disattivata di default

## Contesto

`routes/auth.php` registra login, callback, SLO e metadata SPID e CIE (nomi `spid.*`, `cie.*`), implementati in
`app/Actions/SpidAuthAction.php` e `app/Actions/CieAuthAction.php`: codice scritto a mano, senza libreria SAML/OIDC.
L'incidente SEC-02 (commento in `tests/Feature/Infrastructure/DigitalIdentityRoutesDisabledByDefaultTest.php`): il callback
SPID accettava una `SAMLResponse` senza verificarne la firma, quindi chiunque poteva autenticarsi con un codice fiscale
arbitrario. Un ente che usa il tema senza essere accreditato come Service Provider SPID/CIE non ha certificati né metadati
registrati: le rotte esposte sono solo superficie d'attacco. Le rotte di identità digitale devono esistere di default?

## Driver della decisione

- Un'installazione nuova deve essere sicura per costruzione, senza un passo di hardening da ricordare.
- L'identità digitale richiede certificati, metadati e accreditamento: senza, le rotte non possono funzionare.
- L'incidente SEC-02 ha mostrato che il codice scritto a mano può avere falle di verifica della firma.
- Il login con SPID/CIE è richiesto dai servizi online degli enti accreditati: il codice deve restare disponibile.

## Alternative scartate

- **Rotte sempre attive, pulsanti nascosti in UI**: la superficie d'attacco resta raggiungibile via URL diretto.
- **Rimuovere SPID/CIE dal tema**: il login con identità digitale è richiesto dai servizi online degli enti; il codice serve
  quando l'ente è accreditato.
- **Libreria SAML/OIDC esterna** (es. `onelogin/php-saml`): più solida, ma è una nuova dipendenza da approvare (decisione
  umana, vedi `AGENTS.md`); resta la strada da preferire se si riattiva SPID in produzione.

## Decisione

- `ThemeServiceProvider::registerAuthRoutes()` (`app/Providers/ThemeServiceProvider.php:263`) carica `routes/auth.php` solo se
  `ThemeServiceProvider::digitalIdentityRoutesEnabled()` (riga 324) è vero, cioè `config('sixteen.auth.spid.enabled') === true`
  (env `SIXTEEN_SPID_ENABLED`, default `false` in `config/sixteen.php:153`). Solo il booleano `true` abilita: la stringa
  `'true'` no.
- Anche abilitate, le risposte si accettano solo con firma verificata contro un certificato fidato (SPID) o JWKS configurato
  (CIE): vedi i contratti [SpidAuthAction](contracts-01.md) e [CieAuthAction](contracts-01.md).

## Conseguenze

- Buono: installazione nuova sicura per costruzione; il test sui nomi delle rotte rende visibile ogni regressione.
- Cattivo: attivare SPID richiede env, certificati in `storage/certificates/spid/` e `spid.providers.<p>.cert_file`.
- Cattivo: la decisione protegge l'esposizione, non la correttezza del codice: se qualcuno imposta
  `SIXTEEN_SPID_ENABLED=true`, valgono i limiti dei contratti (AuthnRequest non firmate, `NotOnOrAfter`/`Audience`/digest
  non controllati: vedi «Limiti noti» in `spid-auth-action.md`).

## Stato attuale

- Il «debito» della versione del 2026-11-24 includeva «attributi utente scritti nei log». Per le due Action non è più vero:
  `SpidAuthAction.php:130-134` e `CieAuthAction.php:116-120` registrano solo `attribute_names`. Resta vero nei controller:
  `app/Http/Controllers/SpidAuthController.php:101` e `CieAuthController.php:137` scrivono `fiscal_code` in `Log::info`, e
  `SpidAuthController.php:113` / `CieAuthController.php:149` scrivono `$request->all()` (la `SAMLResponse` intera) in
  `Log::error` quando il callback fallisce. Il test sui log (group `SIXTEEN-SPID-INV-6`) legge solo le Action.
- `routes/auth.php` espone anche `cie.debug` e `cie.status`; `CieAuthController::debug` (riga 298-300) risponde solo con
  `app.debug` attivo e ambiente `local` o `development`.
- Il rifiuto di una `SAMLResponse` priva di firma è provato (`SIXTEEN-SPID-INV-1`); la verifica del digest del `Reference` non
  esiste nel codice (nessuna occorrenza di `Digest` o `Reference` in `SpidAuthAction.php`): con l'identità digitale accesa
  la firma controlla `SignedInfo`, non il contenuto dell'asserzione. Dettaglio e riferimenti nel contratto SPID.

## Conferma

- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Feature/Infrastructure/DigitalIdentityRoutesDisabledByDefaultTest.php`:
  nessuna rotta `spid.*`/`cie.*` con l'identità digitale spenta, e solo `true` booleano la accende (richiede il boot
  dell'app; salta se `SIXTEEN_SPID_ENABLED=true`).
- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit --group=SIXTEEN-SPID-INV-1 --group=SIXTEEN-SPID-INV-2`: una risposta
  senza firma o con stato diverso da Success è rifiutata (senza app).
- `Themes/Sixteen/tests/Unit/DigitalIdentityAuthenticationSecurityTest.php`: un JWT CIE con `alg: none` è rifiutato prima di
  leggere i claim (richiede il boot dell'app).
- Review: ogni PR che abilita `SIXTEEN_SPID_ENABLED` in un ambiente reale deve citare i limiti noti dei due contratti.


---

## Fonte: `docs/adr/0004-theme-assets-via-public-symlink.md`

---
title: "ADR — Gli asset di Sixteen si servono dal symlink public_html/themes/Sixteen, non da PHP"
type: decision
status: accepted
theme: Sixteen
created: 2026-11-24
updated: 2026-11-26
decision-makers: [team front office]
related:
  - ../wiki/concepts/public-html-themes-symlink.md
  - ../contracts/serve-theme-asset-action.md
---

# ADR: asset del tema via symlink relativo, l'Action PHP resta solo come ripiego

## Contesto

La document root è `public_html/`; Vite scrive la build in `Themes/Sixteen/public` (`manifest.json`, `assets/`,
`vite.config.js:20-21`, `outDir: './public'`, `emptyOutDir: false`). Le pagine Design Comuni referenziano gli asset con
percorsi relativi `../assets/...`: per servirli via PHP esistono `app/Actions/Assets/ServeDesignComuniAssetAction.php`
(`/{lingua}/assets/{path}`) e `ServeThemeAssetAction.php` (`/themes/Sixteen/{path}`), che leggono il file dal disco con
cache di un anno. Una copia degli asset in `public_html/` invecchia: dopo `npm run build` la pagina chiede hash che la
copia non ha (404 su `app-<hash>.css`, JS assente, bottoni morti: `docs/wiki/concepts/public-html-themes-symlink.md`).
Chi serve CSS, JS e immagini del tema: il web server da una sola cartella, o PHP?

## Driver della decisione

- Una sola copia degli asset: la build deve essere visibile subito, senza un passo manuale dopo ogni `npm run build`.
- Il web server serve file statici meglio di un processo PHP per ogni immagine.
- Si espone solo ciò che è pubblico: non `resources/`, `node_modules/`, `package.json`.
- Un checkout nuovo o un ambiente senza symlink (NativePHP, `php -S`) deve poter servire comunque il tema.

## Alternative scartate

- **Copia degli asset in `public_html/themes/Sixteen`**: due copie e un passo manuale dimenticato a ogni build.
- **Servire tutto via PHP con `ServeThemeAssetAction`**: un processo PHP per ogni immagine o CSS, e la cache immutabile di
  un anno sarebbe sbagliata per file senza hash nel nome.
- **Symlink all'intero tema**: esporrebbe `resources/`, `node_modules/`, `package.json`; si espone solo `public/`.

## Decisione

- `public_html/themes/Sixteen` è un symlink **relativo** a `../../laravel/Themes/Sixteen/public`, creato da
  `php artisan xot:theme-link` (`Modules/Xot/app/Console/Commands/ThemeLinkCommand.php`). Il web server serve i file senza
  passare da PHP; `@vite([...], 'themes/Sixteen')` risolve nel manifest dietro il link.
- `vite.config.js` ha `emptyOutDir: false` (l'outDir è tracciato in git) e `package.json` non ha più lo script `copy`
  (`scripts`: `build`, `prepare:static-assets`, `prune:assets`, ...).
- Le Action di servizio asset restano come **ripiego**, con le rotte `laravel/routes/web.php:15` e `:20`: servono quando il
  file non è raggiungibile dal web server (WebView di NativePHP, come dice il commento a `web.php:13-14`; ambienti senza
  symlink). Chi le tocca deve mantenere il rifiuto di `..` e il confinamento in `public/`
  ([contratto](contracts-01.md)).

## Conseguenze

- Buono: una sola copia, build visibile subito, nessun asset vecchio.
- Cattivo: su un checkout con `core.symlinks=false` (WSL/Windows) il link diventa un file di testo con il percorso: gli asset
  non si vedono finché il link non si ricrea (`xot:theme-link`).
- Cattivo: il ripiego PHP risponde con `Cache-Control: public, max-age=31536000, immutable` anche a file senza hash nel nome
  (esempio: `design-comuni/assets/images/logo-comune.svg`): se il file cambia, il browser non lo richiede.
- Debito: le due Action hanno quindi chiamanti reali, ma nessun test prova che le rotte siano raggiungibili quando il
  symlink manca; il ripiego è documentato, non dimostrato.

## Stato attuale

- La versione del 2026-11-24 di questo ADR diceva che nessuna rotta registrava le due Action. Era falso: `routes/web.php:15`
  registra `/themes/Sixteen/{path}` → `ServeThemeAssetAction::execute` e `routes/web.php:20` registra `/{lang}/assets/{path}`
  → `ServeDesignComuniAssetAction` (rotte presenti già nella cronologia di `routes/web.php` del 2026-09-28). Corretto qui.
- Il symlink esiste in questo checkout: `readlink public_html/themes/Sixteen` dà `../../laravel/Themes/Sixteen/public/`, con la
  barra finale. Il test di Xot confronta con `../../laravel/Themes/Sixteen/public` (senza barra): dal solo confronto delle due
  stringhe il caso Sixteen non passa su questo checkout. Non verificato con Pest (non eseguito in questa passata).
- `docs/wiki/concepts/public-html-themes-symlink.md` cita ancora `npm run copy`, che non esiste più in `package.json`; la
  regola di Xot `Modules/Xot/docs/wiki/rules/theme-public-symlink.md`, citata dal test e dalla versione precedente di questo
  ADR, non è presente nell'albero.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/ThemePublicSymlinkTest.php`: ogni tema con `public/` ha il link
  relativo e `manifest.json` raggiungibile (test «ogni tema con build ha il symlink relativo»), e nessun `package.json` di
  tema contiene `"copy"` (test «nessun tema conserva lo script npm copy», righe 102-111).
- `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit --group=SIXTEEN-ASSET-INV-1`: l'Action rifiuta `..` e il percorso
  vuoto (gira senza app).
- Controllo manuale equivalente al secondo test: `grep -n '"copy"' laravel/Themes/Sixteen/package.json` non deve trovare
  nulla; `readlink public_html/themes/Sixteen` deve dare un percorso relativo.


---

## Fonte: `docs/adr/README.md`

---
title: "Decisioni architetturali — Sixteen"
type: documentation
theme: Sixteen
status: active
---

# Decisioni architetturali — Sixteen

Gli ADR spiegano le scelte difficili da invertire del tema Sixteen:
accessibilità, struttura delle pagine, asset e integrazione con il design
system. L'indice è in [index.md](decisions-01.md).

Ogni ADR deve includere contesto, driver, alternative scartate, decisione,
conseguenze e una conferma verificabile.

## Decisioni

- [0001 — data attributes nominati per ruolo](decisions-01.md)
- [0002 — parità HTML Design Comuni](decisions-01.md)
- [0003 — route di identità digitale disattivate di default](decisions-01.md)
- [0004 — asset del tema tramite symlink pubblico](decisions-01.md)

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

Questo indice appartiene a **theme_sixteen_fila5**: ogni decisione su codice, dominio o tema va nell'ADR del package owner; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice.

- [Confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md); [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md).
- **BMAD**: la story owner-local conserva `scope`, `must_not_change`, `evidence`, `approval_required` nei cambi rischiosi.
- **ECC**: nessun marker di merge; distinguere la prova eseguita dal semplice riferimento a un test; se la conferma non è disponibile segnare `non eseguita`.
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR. [Runbook](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [Rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — Sixteen"
type: index
theme: Sixteen
status: active
updated: 2026-11-27
---

# Indice degli ADR — Sixteen

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-data-attributes-named-by-role](decisions-01.md) | accepted | Gli agganci `data-*` si chiamano col ruolo dell'elemento, mai col nome del tema: il markup resta confrontabile col riferimento Design Comuni. | Sì: `tests/Unit/DataAttributeParityContractTest.php` |
| [0002-design-comuni-html-parity](decisions-01.md) | accepted | L'HTML dentro `<body>` delle pagine front office è uguale al riferimento Design Comuni: conformità AgID leggibile dal markup. | Sì: test di parità HTML del tema |
| [0003-digital-identity-routes-off-by-default](decisions-01.md) | accepted | Le rotte SPID/CIE (`spid.*`, `cie.*`) si registrano solo con `SIXTEEN_SPID_ENABLED=true`: superficie d'attacco spenta di default. | Sì: `tests/Feature/Infrastructure/DigitalIdentityRoutesDisabledByDefaultTest.php` + group `SIXTEEN-SPID-INV-*` |
| [0004-theme-assets-via-public-symlink](decisions-01.md) | accepted | Gli asset si servono dal symlink `public_html/themes/Sixteen`; le Action PHP restano solo come ripiego documentato. | Sì: `Modules/Xot/tests/Unit/ThemePublicSymlinkTest.php` + group `SIXTEEN-ASSET-INV-*` |

Formato e regole: [README](decisions-01.md). I contratti di comportamento citati dagli ADR stanno in [../contracts/](contracts-01.md).
