# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/INDEX.md`

---
title: "INDEX contratti — Sixteen"
type: index
theme: Sixteen
status: active
created: 2026-11-27
updated: 2026-11-27
qmd: "sixteen contracts index machine readable"
---

# Sixteen behavioral contract index

Inventario machine-readable dei contratti di comportamento del tema **Sixteen**.
Ogni file `type: contract` in questa cartella e' elencato qui; la tabella di lavoro
italiana con i gruppi di invarianti e' in [index.md](contracts-01.md). Il contratto di
presentazione delle pagine Folio (`folio-page-shell.md`, `type: presentation-contract`)
è elencato per completezza: non ha una classe Action PHP.

## Contratti

- [cie-auth-action](contracts-01.md) — `type: contract` — Client OpenID Connect verso l'IdP CIE (`Themes\Sixteen\Actions\CieAuthAction`).
- [folio-page-shell](contracts-01.md) — `type: presentation-contract` — Forma delle pagine Folio di `resources/views/pages` (nessuna classe PHP).
- [sanitize-return-url-action](contracts-01.md) — `type: contract` — Difesa contro l'open redirect nei flussi SPID/CIE (`Themes\Sixteen\Actions\Auth\SanitizeReturnUrlAction`).
- [serve-theme-asset-action](contracts-01.md) — `type: contract` — Ripiego PHP per servire gli asset del tema (`Themes\Sixteen\Actions\Assets\ServeThemeAssetAction`).
- [spid-auth-action](contracts-01.md) — `type: contract` — Service Provider SAML per SPID (`Themes\Sixteen\Actions\SpidAuthAction`).

## Autore

Usa il template [_template.md](contracts-01.md) e il formato descritto in [README.md](contracts-01.md).
Le decisioni dietro i contratti stanno in [../adr/index.md](decisions-01.md).


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti comportamentali — Sixteen"
type: documentation
theme: Sixteen
status: active
---

# Contratti comportamentali — Sixteen

Questa cartella descrive le superfici pubbliche e le Action del tema Sixteen:
input, output, invarianti, effetti ed errori. L'indice di lavoro e' in
[index.md](contracts-01.md) e l'inventario machine-readable in [INDEX.md](contracts-01.md);
per un nuovo contratto usa [_template.md](contracts-01.md).

I contratti restano agnostici rispetto all'applicazione che installa il tema;
contenuti, branding e dati arrivano dalla configurazione dell'host.

## Registro

- [cie-auth-action.md](contracts-01.md)
- [folio-page-shell.md](contracts-01.md)
- [sanitize-return-url-action.md](contracts-01.md)
- [serve-theme-asset-action.md](contracts-01.md)
- [spid-auth-action.md](contracts-01.md)

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

I contratti di **theme_sixteen_fila5** restano accanto alle Action, interfacce o superfici di questo package; root e Xot definiscono lo standard, non copiano le promesse. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**; ogni ID di invariante punta a un group Pest effettivo oppure segnala `non dimostrata`. Se esiste la classe, il docblock deve rimandare al file con `@contract` e `@see`; per temi senza classi PHP non inventare Action/contratti.

- [Standard Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md).
- **BMAD**: prima di cambiare una promessa, fissa nella story owner scope, esclusioni, evidenza e approvazioni richieste.
- **ECC**: i marker di merge rendono invalido l'indice; citare una suite non significa averla eseguita. Distingui `pass`, `fail`, `non eseguito` e registra il debito in [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamentale"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/cie-auth-action.md`

---
title: "Contratto — CieAuthAction"
type: contract
action: "Themes\\Sixteen\\Actions\\CieAuthAction"
theme: Sixteen
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0003-digital-identity-routes-off-by-default.md
  - ../../app/Http/Controllers/CieAuthController.php
  - ../../config/cie.php
---

# Contratto: CieAuthAction

Client OpenID Connect verso l'IdP CIE. La usa `app/Http/Controllers/CieAuthController.php` (e `routes/auth.php:101,118` per lo
stato e il logout universale), con rotte attive solo se l'identità digitale è abilitata
([ADR](decisions-01.md)).

## Input

- Config: `cie.base_url` (default preproduzione `https://preprod.idserver.servizicie.interno.gov.it/idp`; la chiave non è
  definita in `config/cie.php`, vedi «Limiti noti»), `cie.client_id`, `cie.client_secret`, `cie.redirect_uris.callback`
  (fallback `route('cie.callback')`), `cie.certificates.jwks_uri`, `cie.token.algorithms` (`RS256`, `RS384`, `RS512`).
- `getLoginUrl(?string $returnUrl)`, `getMobileLoginUrl(?string $returnUrl)`, `processCallback(Request $request)`
  (`code`, `state`, `error`), `logout()`, `refreshToken()`, `getLogoutUrl(?string $returnUrl)`.

## Output

- URL di autorizzazione `…/oidc/authorize` (`response_type=code`, `scope=openid profile email`, `prompt=login`,
  `acr_values=https://www.spid.gov.it/SpidL2`) o `cieid://login?…` per l'app.
- `processCallback`: attributi mappati (`cie_id`, `name`, `surname`, `fiscal_code`, …) da userinfo + claim dell'id_token.
- `refreshToken`: i nuovi token o `null`.

## Invarianti

| ID | Regola | Group Pest |
|:---|:---|:---|
| SIXTEEN-CIE-INV-1 | Un id_token si accetta solo con `alg` tra `cie.token.algorithms` e firma verificata sul JWKS di `cie.certificates.jwks_uri`; senza JWKS configurato il login fallisce con `JWT signature verification unavailable` (mai claim letti da un JWT non verificato). Se viene violata, un JWT non firmato autentica un cittadino. | `SIXTEEN-CIE-INV-1` (prova parziale) |
| SIXTEEN-CIE-INV-2 | `state` della callback deve essere non vuoto e coincidere con `cie.state` in sessione, altrimenti `State parameter mismatch`, prima di qualunque chiamata all'IdP. | — (non dimostrato) |
| SIXTEEN-CIE-INV-3 | Il claim `nonce` deve coincidere con `cie.nonce`; `aud` = `client_id`; `iss` = `base_url`; `exp` nel futuro: ciascuno, se manca o non coincide, dà un'`Exception` dedicata. | — (non dimostrato) |
| SIXTEEN-CIE-INV-4 | Il log di un login riuscito contiene i nomi degli attributi, mai i loro valori (codice fiscale, email: dati personali). Vale per l'Action, non per il controller (vedi «Limiti noti»). | `SIXTEEN-CIE-INV-4` |

Prova di INV-1: `tests/Unit/DigitalIdentityAuthenticationSecurityTest.php`, test «CIE rejects an unsigned JWT before reading
claims» (richiede il boot dell'app). Passa con un'eccezione `JWT signature verification…`: dal ramo «JWKS assente» (se
`CIE_JWKS_URI` non è impostata nell'ambiente di test) o da quello «`alg` fuori lista» (se lo è). Non c'è un test per
l'accettazione di un token valido né per gli algoritmi `HS*`. INV-4 è un controllo sul sorgente
(`tests/Unit/AuthAndAssetActionContractsTest.php`, group `SIXTEEN-CIE-INV-4`, senza app).

## Effetti collaterali

In `processCallback`, nell'ordine in cui avvengono:

1. Sessione: lettura di `cie.state` (INV-2); nessuna scrittura.
2. HTTP `POST <base_url>/oidc/token` (scambio del `code`).
3. HTTP `GET <base_url>/oidc/userinfo` con il bearer token.
4. HTTP `GET <jwks_uri>` (in `validateIdToken`, solo se `cie.certificates.jwks_uri` è configurato), poi lettura di
   `cie.nonce` dalla sessione.
5. Log: `Log::info('CIE authentication successful')` con i **soli nomi** degli attributi (`attribute_names`) e `auth_method`
   (SIXTEEN-CIE-INV-4).

Gli altri metodi:

- `getLoginUrl` scrive `cie.state`, `cie.nonce`, `cie.return_url`; `getMobileLoginUrl` scrive anche `cie.auth_method`.
- `logout()`: `POST <base_url>/oidc/revoke` se c'è `cie.refresh_token`, poi cancella `cie.authenticated`, `cie.user_data`,
  `cie.access_token`, `cie.refresh_token`, `cie.state`, `cie.nonce`, `cie.auth_method` (non `cie.return_url`).
- `refreshToken()`: `POST <base_url>/oidc/token` (`grant_type=refresh_token`), scrive `cie.access_token` e, se presente,
  `cie.refresh_token`; `Log::warning` sul fallimento.

## Errori

- `Exception` con messaggi `CIE authentication error: …` (parametro `error` della callback), `State parameter mismatch` (INV-2),
  `Authorization code missing`, `Token exchange failed: <body>`, `UserInfo request failed: <body>`,
  `JWT signature verification unavailable` | `failed` (INV-1), `Nonce|Audience|Issuer verification failed` e `Token expired`
  (INV-3).
- `logout()` e `refreshToken()` non lanciano: loggano un `Log::warning` e proseguono (`refreshToken` torna `null`).

## Non fa

- Non crea né autentica l'utente Laravel: lo fa il controller (`Auth::login`, `UpsertUserFromDigitalIdentityAction`).
- Non sanifica `returnUrl`: lo fa il controller con `SanitizeReturnUrlAction` prima di chiamarla.
- Non mette in cache il JWKS: una richiesta HTTP per ogni login.
- Non consuma `cie.state` e `cie.nonce` dopo un login riuscito: restano in sessione fino a `logout()`.
- Non salva i token del primo scambio nella sessione: `cie.access_token` e `cie.refresh_token` li scrive solo `refreshToken()`,
  che parte da `cie.refresh_token` (mai impostato dal flusso di login), quindi oggi torna `null` al primo giro.

## Limiti noti

- Limite noto: `cie.base_url` non è definita in `config/cie.php` (che ha solo `urls.preprod.base_url` e `urls.prod.base_url`,
  scelti da `environment`): `CieAuthAction.php:37` usa sempre il default di preproduzione, anche con `CIE_ENVIRONMENT=prod`;
  anche il controllo di `iss` (INV-3) confronta con quel valore.
- Limite noto: con `CIE_CLIENT_ID` o `CIE_CLIENT_SECRET` assenti, il costruttore assegna `null` a una proprietà `string`
  (`CieAuthAction.php:38-39`): `TypeError` alla prima risoluzione dell'Action dal container (verificato con PHP 8.4 su una
  classe equivalente), quindi anche le rotte `sixteen.auth.digital-identity.*` di `routes/auth.php`.
- Limite noto: `processCallback` chiama userinfo (passo 3) prima di validare l'id_token (passo 4): il bearer token è usato presso
  l'IdP prima che l'id_token sia verificato.
- Limite noto: `aud` si confronta con `!==` contro `client_id` (`CieAuthAction.php:288`): un id_token con `aud` array, forma
  ammessa da OIDC, verrebbe rifiutato.
- Limite noto: INV-4 vale per l'Action; `CieAuthController.php:137` scrive `fiscal_code` in `Log::info('CIE authentication
  completed')` e `:149` scrive `$request->all()` in `Log::error`; `CieAuthController.php:157` mostra al cittadino
  `$e->getMessage()`, compresi `Token exchange failed: <body>` e `UserInfo request failed: <body>` con il corpo della risposta
  dell'IdP.


---

## Fonte: `docs/contracts/folio-page-shell.md`

---
title: "Contratto — Sixteen Folio page shell"
type: presentation-contract
theme: Sixteen
status: accepted
contract: Themes\\Sixteen\\resources\\views\\pages
created: 2026-11-26
updated: 2026-11-26
related:
  - ../page-directory-structure.md
  - ../folio-page-pattern.md
  - ../../tests/Unit/FolioPageMountContractTest.php
  - ../../tests/Unit/NoSemanticFolioPageDirectoriesTest.php
---

# Sixteen Folio page shell

Contratto di **presentazione**, non di un'Action (nessuna classe PHP da collegare con `@contract`): promette la forma delle
pagine Folio di `resources/views/pages` e cosa non devono fare. È il solo punto in cui il tema decide quali URL esistono; i
contenuti sono blocchi JSON in `config/local/fixcity/database/content/pages/` (`AGENTS.md`). Il file omonimo di Civic descrive
una shell più sottile di questa: vedi «Limiti noti».

## Input

- Parametri Folio ricevuti da `mount()`: `container0`, `slug0`, `container1` (e `token` per `[token].blade.php`).
- `PageSlugMiddleware` (`Modules\Cms\Http\Middleware`) dichiarato con `middleware()` in ogni shell CMS.
- Per `container0.index`: l'esito di `Themes\Sixteen\Actions\Folio\ResolveContainer0IndexAction` (alias, area personale, 404).

## Output

Una pagina Volt che monta `<x-layouts.app>` (`components/layouts/app.blade.php`) e delega il contenuto a `<x-page>` con lo
slug CMS e il data bag ricevuti; oppure un redirect (alias di container, area personale) o un 404.

## Invarianti

| ID | Regola | Group Pest |
|:---|:---|:---|
| SIXTEEN-FOLIO-INV-1 | In ogni pagina Folio con un `Component` Volt il nome `@volt('<nome>')` è un letterale uguale a `name()`; mai `@volt($variabile)` né `@volt('folio.…')`. Se viene violata, Livewire monta il frammento sbagliato o due pagine condividono lo stesso componente. | `SIXTEEN-FOLIO-INV-1` |
| SIXTEEN-FOLIO-INV-2 | I parametri di rotta delle shell `[container0]` si leggono in `mount(string $container0, …)`; mai `request()->route('container0')` né `@php $container0 = …`. | `SIXTEEN-FOLIO-INV-2` |
| SIXTEEN-FOLIO-INV-3 | `resources/views/pages` ha come sole cartelle `[container0]`, `auth` e `tests` e come solo file `index.blade.php`; non esistono `domande-frequenti*` né `profile*`. Se viene violata, una cartella o un file Folio oscura il contenuto CMS (la FAQ) o crea un alias morto che copre un 404 del modulo User. | `SIXTEEN-FOLIO-INV-3` |
| SIXTEEN-FOLIO-INV-4 | La shell `container0.index` non contiene logica di dominio inline: niente `resolveHomeTitle`, `nativePage`, `utilityPage`, `x-dynamic-component`, confronti `=== 'blog'` / `'events'` / `'domande-frequenti'`, `foIndexAliases`, `Auth::check`; alias, area personale e 404 stanno in `ResolveContainer0IndexAction`. | `SIXTEEN-FOLIO-INV-4` |
| SIXTEEN-FOLIO-INV-5 | `/{lang}/{container}/{slug}` senza record né pagina CMS risponde 404, non 200 con il template vuoto `{container}.view` (soft-404). | `SIXTEEN-FOLIO-INV-5` |

INV-1…INV-4 sono controlli sul sorgente, senza app (`tests/Unit/FolioPageMountContractTest.php`,
`tests/Unit/NoSemanticFolioPageDirectoriesTest.php`). INV-5 richiede l'app e un database (`tests/Feature/Pages/DetailNotFoundTest.php`,
il cui terzo test scrive un `Article`): non eseguito in questa passata.

## Effetti collaterali

Nell'ordine in cui avvengono, per `container0.index`:

1. `PageSlugMiddleware`.
2. `render()` chiama `ResolveContainer0IndexAction`: può reindirizzare (301 per gli alias; login o pratiche per
   `area-personale`) o fare `abort(404)` se `Page::findUniqueBySlug('<container0>.index')` è `null`.
3. `mount()` imposta `container0`, `pageSlug` e `data` (nessuna scrittura).
4. Un blocco `@php` fuori da Volt legge la pagina CMS (`Page::findUniqueBySlug`) per titolo, descrizione e `parity_page`.

Per `container0.view`: `mount()` chiama `ResolvePageAction`, poi `Page::findUniqueBySlug`, poi i due `abort_if(…, 404)` (INV-5).
Nessuna delle due scrive dati.

## Errori

- 404 da `ResolveContainer0IndexAction` (shell senza pagina CMS) e dai due `abort_if` di `container0.view`
  (`[slug0]/index.blade.php:43` e `:45`); è la protezione di INV-5.
- Redirect 301 verso il container canonico per gli alias in `FrontofficeContainerAliases`.
- Il resto (pagina non risolta, middleware) lo decide `PageSlugMiddleware` / Cms.

## Non fa

- Non crea pagine semantiche parallele per ticket, profili, blog o eventi: una cartella Folio in più è vietata da INV-3.
- Non possiede dati, policy né autorizzazioni: stanno nei moduli owner (`Modules/Fixcity`, `Modules/User`, `Modules/Cms`).
- Non descrive i blocchi `components/blocks/*`: la regola che siano riutilizzabili e guidati dai dati (etichette e URL nel JSON, default
  in `config()`, nessuna copia della stessa vista) è in `AGENTS.md`, senza un contratto né un test d'insieme.

## Limiti noti

- Limite noto: la shell `container0.view` non è «lineare». `[slug0]/index.blade.php` contiene, fuori da Volt, rami speciali per
  `auth/login`, `auth/register`, `tickets/track` e `tickets/<id>`, la ricerca di articoli `blog`/`events` via `ThemeComposer`, e
  per il dettaglio del ticket chiama `BuildPublicTicketDetailAction` con `abort_if($ticketDetail === null, 404)` (riga 114).
  Anche `[container0]/index.blade.php:59` interroga `Page::findUniqueBySlug` nel blocco `@php`. INV-4 copre solo la shell
  `container0.index`, e solo per le stringhe elencate: non vieta le query CMS nel `@php`.
- Limite noto: `tests/Unit/FolioPageMountContractTest.php` ha l'elenco dei file di INV-1 e INV-2 scritto a mano (tre o quattro
  pagine): `[token].blade.php` (`name('container1.token')`) non è nell'elenco di INV-2; INV-1 la copre solo per la parte
  «niente `@volt($`».
- Limite noto: nessun test prova che le rotte di `container1.*` (terzo livello) rispettino INV-4; il test per `container0.index`
  è il solo che guarda l'assenza di logica inline.


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice dei contratti — Sixteen"
type: index
theme: Sixteen
status: active
created: 2026-11-27
updated: 2026-11-27
qmd: "sixteen contracts index copertura invarianti spid cie asset folio"
---

# Indice dei contratti — Sixteen

Ogni file `type: contract` descrive una Action del tema con le sei sezioni canoniche
(`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`). La classe
implementatrice e' indicata nella frontmatter `action:`; `folio-page-shell.md` e'
un `presentation-contract` (nessuna classe PHP: copre le pagine Folio).

## Identita' digitale (SPID/CIE)

| Contratto | Action | File | Invarianti (group Pest) |
|---|---|---|---|
| [SpidAuthAction](contracts-01.md) | `Themes\Sixteen\Actions\SpidAuthAction` | [spid-auth-action.md](contracts-01.md) | `SIXTEEN-SPID-INV-1`, `-2`, `-6` con group; `-3`, `-4`, `-5` non dimostrati |
| [CieAuthAction](contracts-01.md) | `Themes\Sixteen\Actions\CieAuthAction` | [cie-auth-action.md](contracts-01.md) | `SIXTEEN-CIE-INV-1` (parziale), `-4` con group; `-2`, `-3` non dimostrati |
| [SanitizeReturnUrlAction](contracts-01.md) | `Themes\Sixteen\Actions\Auth\SanitizeReturnUrlAction` | [sanitize-return-url-action.md](contracts-01.md) | `SIXTEEN-RETURN-INV-1`, `-2`, `-3` con group |

## Asset e presentazione

| Contratto | Action | File | Invarianti (group Pest) |
|---|---|---|---|
| [ServeThemeAssetAction](contracts-01.md) | `Themes\Sixteen\Actions\Assets\ServeThemeAssetAction` | [serve-theme-asset-action.md](contracts-01.md) | `SIXTEEN-ASSET-INV-1` con group; `-2` non dimostrato |
| [Folio page shell](contracts-01.md) | — (presentation-contract su `resources/views/pages`) | [folio-page-shell.md](contracts-01.md) | `SIXTEEN-FOLIO-INV-1`…`-5` con group |

## Note

- Le decisioni dietro i contratti stanno in [../adr/index.md](decisions-01.md) (in particolare ADR 0003 per SPID/CIE e ADR 0004 per gli asset).
- Il template per un nuovo contratto e' [_template.md](contracts-01.md); il formato e' descritto in [README.md](contracts-01.md).


---

## Fonte: `docs/contracts/sanitize-return-url-action.md`

---
title: "Contratto — SanitizeReturnUrlAction"
type: contract
action: "Themes\\Sixteen\\Actions\\Auth\\SanitizeReturnUrlAction"
theme: Sixteen
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Http/Controllers/SpidAuthController.php
  - ../../app/Http/Controllers/CieAuthController.php
---

# Contratto: SanitizeReturnUrlAction

Action pura ma di sicurezza: e' l'unica difesa contro l'open redirect nei flussi SPID/CIE. Senza effetti collaterali,
ha un contratto perche' i controller ne dipendono per non rimandare il cittadino autenticato su un dominio altrui.

## Input

- `execute(Request $request, mixed $candidate, string $fallback)`: `$candidate` arriva da query string o sessione
  (`return_url`), quindi puo' essere qualunque cosa.

## Output

- `$candidate` se valido (un percorso relativo `/…` diventa assoluto sull'host corrente); altrimenti `$fallback` intatto.

## Invarianti

| ID | Regola | Group Pest |
|:---|:---|:---|
| SIXTEEN-RETURN-INV-1 | Un URL con host, schema o porta diversi da quelli della richiesta (compresi `//host` e `javascript:`) da' il fallback. | `SIXTEEN-RETURN-INV-1` |
| SIXTEEN-RETURN-INV-2 | Non-stringa, stringa vuota, `\` o caratteri di controllo (0x00-0x1F, 0x7F) danno il fallback. | `SIXTEEN-RETURN-INV-2` |
| SIXTEEN-RETURN-INV-3 | Un percorso `/…` (non `//`) diventa `<schema>://<host><percorso>` della richiesta. | `SIXTEEN-RETURN-INV-3` |

## Effetti collaterali

Nessuno.

## Errori

- Non lancia: un URL non analizzabile (`Safe\Exceptions\UrlException`) da' il fallback.

## Non fa

- Non valida il `$fallback`: e' fidato per costruzione (rotta interna o `GetPostLoginUrlAction`).
- Non controlla che il percorso esista ne' che l'utente possa vederlo.
- Non ammette sottodomini o host "fratelli": serve l'host identico.


---

## Fonte: `docs/contracts/serve-theme-asset-action.md`

---
title: "Contratto — ServeThemeAssetAction"
type: contract
action: "Themes\\Sixteen\\Actions\\Assets\\ServeThemeAssetAction"
theme: Sixteen
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0004-theme-assets-via-public-symlink.md
  - ../../app/Actions/Assets/ServeDesignComuniAssetAction.php
---

# Contratto: ServeThemeAssetAction

Serve via PHP un file della cartella `public/` del tema. È il **ripiego** per gli asset: il percorso normale passa dal symlink
`public_html/themes/Sixteen` e dal web server ([ADR](decisions-01.md)). Le rotte esistono:
`laravel/routes/web.php:15` (`/themes/Sixteen/{path}` → `execute`) e `laravel/routes/web.php:20`
(`/{lang}/assets/{path}` → `ServeDesignComuniAssetAction`, che delega a questa Action con il prefisso `design-comuni/assets/`).

## Input

- `execute(string $path)`: percorso relativo a `Themes/Sixteen/public`; `\` diventa `/`, gli `/` iniziali si tolgono.
- Dalla rotta `/themes/Sixteen/{path}` il parametro ha vincolo `.*` (`routes/web.php:16`); dalla rotta `/{lang}/assets/{path}`
  arriva già anteposto `design-comuni/assets/` e `{lang}` è ignorato.

## Output

- `BinaryFileResponse` del file, header `Cache-Control: public, max-age=31536000, immutable`.
- Caso speciale: `design-comuni/assets/images/logo-comune.svg` assente in `public/` si serve da
  `Main_files/five/assets/images/logo-comune.svg`.

## Invarianti

| ID | Regola | Group Pest |
|:---|:---|:---|
| SIXTEEN-ASSET-INV-1 | Un percorso vuoto o che contiene `..` (anche con `\`) è 404 prima di qualunque accesso al filesystem. Se viene violata, un percorso come `../.env` raggiunge `base_path()` fuori da `public/`. | `SIXTEEN-ASSET-INV-1` |
| SIXTEEN-ASSET-INV-2 | Si servono solo file sotto `Themes/Sixteen/public` (più l'unico ripiego del logo): mai `resources/`, `config/`, sorgenti. Se viene violata, il tema espone il proprio codice sorgente. | — (non dimostrato) |

SIXTEEN-ASSET-INV-2 oggi discende da INV-1 più il prefisso fisso `Themes/Sixteen/public/` (`ServeThemeAssetAction.php:27`): nessun
test chiede un file esistente fuori da `public/` né il ripiego del logo. Backlog test nel [README](contracts-01.md).

## Effetti collaterali

- Nessuna scrittura, nessuna sessione, nessuna chiamata esterna.
- Lettura del file dal disco (`is_file`, poi `response()->file`).
- Risposta HTTP con cache di un anno: il browser non lo richiede più, quindi i file devono avere nome con hash o non cambiare
  mai.

## Errori

- `NotFoundHttpException` per percorso vuoto o con `..` (INV-1), o per file inesistente. Nessun'altra eccezione è gestita.

## Non fa

- Non è il modo normale di servire gli asset: il web server li serve dal symlink senza passare da PHP.
- Non verifica i symlink dentro `public/`: un link che esce dalla cartella verrebbe seguito (`is_file` segue i link).
- Non imposta `Content-Type` a mano: lo deduce Symfony dall'estensione.
- Non distingue file con hash da file senza hash: la cache `immutable` vale per entrambi.
- Non controlla il parametro `{lang}` della rotta `/{lang}/assets/{path}`, che vale per qualunque coppia di lettere.

## Limiti noti

- Limite noto: un nome di file legittimo che contiene due punti consecutivi (`foo..bar.css`) è rifiutato con 404, perché il
  controllo è `str_contains($relativePath, '..')` (`ServeThemeAssetAction.php:23`) e non lavora per segmenti.
- Limite noto: nessun test prova che le rotte di `routes/web.php` arrivino davvero all'Action quando il symlink manca (vedi ADR,
  «Conseguenze»).


---

## Fonte: `docs/contracts/spid-auth-action.md`

---
title: "Contratto — SpidAuthAction"
type: contract
action: "Themes\\Sixteen\\Actions\\SpidAuthAction"
theme: Sixteen
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../adr/0003-digital-identity-routes-off-by-default.md
  - ../../app/Http/Controllers/SpidAuthController.php
  - ../../tests/Unit/AuthAndAssetActionContractsTest.php
---

# Contratto: SpidAuthAction

Service Provider SAML per SPID. La usa solo `app/Http/Controllers/SpidAuthController.php` (più `routes/auth.php:100,117` per lo
stato), le cui rotte esistono solo con `sixteen.auth.spid.enabled === true` (vedi
[ADR](decisions-01.md)). **Con l'identità digitale accesa valgono i «Limiti noti» in fondo:
la firma è controllata, il contenuto dell'asserzione no.**

## Input

- Costruttore: `spid.entity_id` (fallback `app.url`), rotte `spid.callback` e `spid.slo` (devono esistere: con le rotte spente
  il costruttore fallisce), `spid.providers` (se non è un array, tre IdP di default: `poste`, `sielte`, `tim`; in questo
  progetto `config/spid.php` li definisce, con `cert_file`).
- `getLoginUrl(string $provider, int $level = 2, ?string $returnUrl = null)`.
- `getLogoutUrl(string $provider, string $nameId, string $sessionIndex)`.
- `processCallback(Request $request)`: `SAMLResponse` (base64) e `RelayState` nel POST.

## Output

- `getLoginUrl` / `getLogoutUrl`: URL dell'IdP con `SAMLRequest` (deflate + base64) e `RelayState` = id della richiesta.
- `processCallback`: array normalizzato (`spid_code`, `name`, `surname`, `fiscal_code`, `email`, `mobile`, `birth_date`,
  `birth_place`, `gender`, `address`, `digital_address`, `company_name`, `vat_number`, `provider`, `auth_level`).
- `getMetadata()`: XML del Service Provider.

## Invarianti

| ID | Regola | Group Pest |
|:---|:---|:---|
| SIXTEEN-SPID-INV-1 | Una risposta senza `ds:Signature` viene rifiutata (`Exception('SPID authentication failed')`), anche con `StatusCode` Success. Se viene violata, chiunque può presentare un codice fiscale arbitrario (incidente SEC-02). | `SIXTEEN-SPID-INV-1` |
| SIXTEEN-SPID-INV-2 | Una risposta con `StatusCode` diverso da `urn:oasis:names:tc:SAML:2.0:status:Success` viene rifiutata, prima di ogni controllo di firma. | `SIXTEEN-SPID-INV-2` |
| SIXTEEN-SPID-INV-3 | L'impronta (SHA-1, default di `openssl_x509_fingerprint`) del certificato nella firma deve coincidere con quella del certificato fidato `storage/certificates/spid/<spid.providers.<p>.cert_file>`; senza `cert_file` configurato o con file mancante o vuoto la risposta è rifiutata. Se viene violata, la firma di un IdP qualunque (o di un attaccante) è accettata. | — (non dimostrato) |
| SIXTEEN-SPID-INV-4 | `RelayState` deve essere non vuoto e coincidere con `spid.request_id` in sessione, altrimenti `Exception('RelayState non valido')`: lega il POST alla sessione che ha iniziato il login (CSRF del flusso). Non è anti-replay: vedi «Limiti noti». | — (non dimostrato) |
| SIXTEEN-SPID-INV-5 | Algoritmi di firma accettati: solo RSA-SHA256 (`xmldsig-more#rsa-sha256`) e RSA-SHA1 (`xmldsig#rsa-sha1`); qualunque altro è rifiutato, e la firma sul `SignedInfo` canonicalizzato (C14N) deve verificarsi con la chiave del certificato fidato. | — (non dimostrato) |
| SIXTEEN-SPID-INV-6 | Il log di un login riuscito (`Log::info('SPID authentication successful')`) contiene i nomi degli attributi, mai i loro valori (codice fiscale, email, telefono: dati personali). Vale per l'Action, non per il controller (vedi «Limiti noti»). | `SIXTEEN-SPID-INV-6` |

SIXTEEN-SPID-INV-1, -2 e -6 sono provate senza app (`tests/Unit/AuthAndAssetActionContractsTest.php`); INV-6 è un controllo sul
sorgente (`'attribute_names' => array_keys(` presente, nessun `'user_attributes' =>` in `Log::info`). INV-3, -4 e -5 non hanno
un test: servirebbe una risposta SAML firmata di prova e una sessione.

## Effetti collaterali

- Sessione: `getLoginUrl` scrive `spid.request_id`, `spid.provider`, `spid.return_url`, `spid.auth_level`;
  `getLogoutUrl` scrive `spid.logout_request_id`; `logout()` cancella `spid.authenticated`, `spid.user_data`, `spid.provider`,
  `spid.request_id`, `spid.auth_level` (non `spid.return_url` né `spid.logout_request_id`).
- Lettura file: in `processCallback`, il certificato fidato da `storage_path('certificates/spid/...')`.
- Log: `processCallback` scrive `Log::info('SPID authentication successful')` con il provider e i **soli nomi** degli
  attributi ricevuti (`attribute_names`), mai i valori (SIXTEEN-SPID-INV-6).
- Nessuna chiamata HTTP: il browser va all'IdP tramite redirect.

## Errori

- `InvalidArgumentException` per provider non configurato (`getLoginUrl`, `getLogoutUrl`).
- `Exception('SAMLResponse mancante' | 'RelayState non valido' | 'SAMLResponse non decodificabile')` da `processCallback`
  (INV-4 per il secondo).
- `Exception('SPID authentication failed')` per ogni violazione di stato, firma, certificato o algoritmo (INV-1, -2, -3, -5):
  messaggio unico voluto, non dice all'attaccante quale controllo ha fallito.

## Non fa

- Non autentica l'utente in Laravel e non crea l'utente: lo fa il controller con `Auth::login()` e
  `Modules\User\Actions\Auth\UpsertUserFromDigitalIdentityAction`; il controller scrive anche `spid.authenticated`.
- Non valida l'URL di ritorno: lo fa `SanitizeReturnUrlAction` nel controller ([contratto](contracts-01.md)).
- Non firma le `AuthnRequest` (i metadata dichiarano `AuthnRequestsSigned="true"` a `SpidAuthAction.php:145`: debito verso le
  regole tecniche AgID).
- Non controlla `NotOnOrAfter`, `Audience`, `InResponseTo`, `Destination` né `Issuer` dell'asserzione: non aggiungerli «per
  completezza» qui senza un test; il posto giusto è una libreria SAML dedicata (decisione aperta, [ADR](decisions-01.md)).

## Limiti noti

- Limite noto (sicurezza, da leggere prima di abilitare SPID): `validateSamlResponse` (`SpidAuthAction.php:332-395`) verifica la
  firma sul `SignedInfo` (`openssl_verify` a riga 387) ma non legge né ricalcola `ds:Reference` / `ds:DigestValue` (nessuna
  occorrenza di `Digest` o `Reference` nel file), e `extractUserAttributes` legge `//saml:Attribute` ovunque nel documento
  (riga 407). Quindi la firma non è legata agli attributi letti: da lettura del codice, un `SignedInfo` + `SignatureValue` +
  certificato validi, copiati da una risposta autentica, accompagnerebbero un'asserzione con attributi diversi. Non provato con
  una risposta forgiata (nessuna è stata costruita in questa passata); è il motivo per cui INV-1 non basta come garanzia di
  autenticità.
- Limite noto: `spid.request_id` non viene consumato dopo un login riuscito (`processCallback` non ha `Session::forget`; il
  controller fa solo `Session::pull('spid.return_url')`, `SpidAuthController.php:105`): `RelayState` resta valido fino a `logout()`.
  Inoltre `RelayState` arriva nello stesso POST controllato da chi invia la risposta e `InResponseTo` non si confronta.
- Limite noto: INV-6 vale per l'Action; `SpidAuthController.php:101` scrive `fiscal_code` in `Log::info('SPID authentication
  completed')` e `SpidAuthController.php:113` scrive `$request->all()` (compresa la `SAMLResponse`) in `Log::error` a ogni
  fallimento. Il test di INV-6 non legge i controller.
- Limite noto: il controller mostra al cittadino `$e->getMessage()` (`SpidAuthController.php:121`): i messaggi `SAMLResponse
  mancante` e `RelayState non valido` rivelano quale controllo è fallito, contro l'intento del messaggio unico.
- Limite noto: l'algoritmo RSA-SHA1 resta accettato (INV-5) e l'impronta del certificato è SHA-1.
- Limite noto: il ritorno di `DOMDocument::loadXML` non è controllato (`SpidAuthAction.php:124`).
