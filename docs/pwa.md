---
title: "PWA: il sito installabile sul telefono"
type: guide
theme: Sixteen
created: 2026-12-09
updated: 2026-12-09
issues:
  - "https://github.com/laraxot/theme_sixteen_fila5/issues/123"
related:
  - ../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md
---

# PWA: il sito installabile sul telefono

Decisione di Marco (2026-12-09): l'app di FixCity e' prima una PWA, poi un'app NativePHP sulla stessa API
([Mobile ADR 0004](../../../Modules/Mobile/docs/adr/0004-fixcity-app-pwa-then-native.md)).

## I pezzi

| File | Cosa fa |
|---|---|
| `resources/static/site.webmanifest` (copiato in `public/` dal build) | Nome, icone (192, 512, maskable), `display: standalone`, `start_url: /it?source=pwa`, scorciatoie Segnala, Mappa, Segui. Lo collega `<x-cms::head>` (`Head::applyIcons`). |
| `public_html/sw.js` (repo base) | Service worker minimo, scope `/`. Precarica solo `/offline.html` e l'icona; senza rete una navigazione mostra la pagina offline. **Non mette in cache pagine, API o dati**: segnalazioni, area personale e pagine autenticate arrivano sempre dal server. All'attivazione cancella le cache del vecchio service worker cache-first. |
| `public_html/offline.html` (repo base) | Pagina offline statica, it/en secondo la lingua del telefono, colori del marchio, chiaro/scuro. |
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

## Come si installa

- Android (Chrome): banner o menu ⋮ > **Installa app**.
- iPhone (Safari): **Condividi** > **Aggiungi alla schermata Home**.

Le istruzioni per i cittadini sono nel [manuale](../../../Modules/Fixcity/docs/manuale/cittadini.md).

## Verifica

- `cd laravel && node --test Themes/Sixteen/tests/js/register-service-worker.test.mjs`
- Chromium (Playwright, Pixel 7, 2026-12-09): `Page.getAppManifest` senza errori, `Page.getInstallabilityErrors` vuoto,
  service worker con scope `/`, navigazione senza rete → pagina offline con l'icona.

## Aperto

- Manifest per ente: oggi nome e icone sono di FixCity per tutti i Comuni; un manifest generato dal tenant (nome e logo
  dell'ente) e' il passo successivo.
- Pulsante «Installa l'app» nella pagina (evento `beforeinstallprompt` su Android, istruzioni su iPhone).
