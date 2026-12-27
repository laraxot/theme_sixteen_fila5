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
