# ADR - Header/footer condivisi e Blog opzionale (Sixteen)

Data: 2026-12-29. BMAD + second brain + orchestra agenti.

## Decisione
- Header e footer sono sezioni condivise uniche: layout front usa <x-section slug="header"/> e <x-section slug="footer"/>; sorgente unica components/sections/header/v1 e footer/v1.
- CSS unico per tutte le pagine hub: @vite resources/css/app.css nel layout front; niente CSS inline duplicato header/footer nelle pagine.
- Blog non e in composizione 3viso (gitmodules.ini/modules_statuses): ogni app(ThemeComposer) e protetto da class_exists con fallback vuoto, niente errore log.

## Guard
scripts/check-shared-header-footer.sh verifica x-section, assenza header/footer inline in front, CSS unico e guard Blog.

Firma: Rat-Man
