# Manuali Sixteen (tema)

Sixteen è un tema Laraxot: la veste del front office (presentazione),
non un modulo di dominio. Non contiene commesse, magazzino, clienti o
fatture: quelli stanno nei moduli, il tema decide come si presentano
le pagine pubbliche della base che lo monta.

## Stato in Fabrino: dichiarato, NON montato

- In base_fabrino_fila5, Sixteen è dichiarato come `pub_theme` in
  `config/xot.php`, ma **non è montato** tra i moduli/temi della base
  Fabrino. Dichiararlo in configurazione non lo rende attivo: finché
  non viene montato e verificato a un URL reale, in Fabrino nessun
  utente lo sta usando e nessuna schermata Fabrino va attribuita a
  Sixteen.
- Questi manuali sono stati creati il 25 dicembre 2026 perché
  `docs/manuals/` non risultava presente nella ricognizione
  disponibile; il contenuto remoto del repo (README, `module.json`/
  `composer.json`, branch di default, conteggio `docs/`) **non è
  stato verificato** in questa passata per limite di richieste
  GitHub (429). Prima del push: leggere il repo, correggere questi
  file con i nomi reali di componenti/layout e verificare il tetto
  documentazione qui sotto.

## Tetto documentazione

In ogni modulo e tema, `docs/` incluse le sottocartelle deve
contenere al massimo **100 file `.md` ricorsivi**. Questi manuali
aggiungono 4 file: prima del push contare i `.md` esistenti; se il
totale supererebbe 100, consolidare prima i duplicati nel second
brain (`docs/wiki/`) senza perdere conoscenza, poi aggiungere i
manuali.

## Chi interagisce davvero

| Tipo | Chi è | Perché |
|---|---|---|
| Utente normale | Visitatore del front office, **solo in una base dove il tema è montato** | Vede le pagine pubbliche vestite dal tema; in Fabrino oggi non interagisce con Sixteen |
| Admin | Amministratore della base ospite | Non configura il tema da interfaccia di dominio; eventuali impostazioni sono della base |
| Superadmin | Sviluppatore Laraxot | Monta il tema nella base, lo dichiara in `config/xot.php`, ne mantiene layout e componenti |

**Chi non interagisce**: in Fabrino, allo stato attuale, nessuno —
né cliente, né operaio, né titolare — perché il tema non è montato.
Le schermate Fabrino esistenti (landing, demo front office) non sono
prova di Sixteen attivo.

- [user.md](user.md) · [admin.md](admin.md) · [superadmin.md](superadmin.md)

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/guard-docs-count.sh` da eseguire prima di ogni push che tocca `docs/`.

## Prototipo manuals (28/12/2026)

File minimi obbligatori in `docs/manuals/`: `README.md` (indice),
`guest.md`, `user.md`, `admin.md`, `superadmin.md`,
`assets/README.md` (indice catture: reali esistenti citati + capture
list mancanti esatta). `commercialista.md` solo dove il ruolo è reale
(base e modulo Fabrino: `accountant_readonly`). Pagine argomento extra
solo se già reali in repo, linkate da questo indice, mai duplicati
`manuale-utente.md`/`user-manual.md`. Cap: `docs/` max 100 `.md`
ricorsivi e 10 sottocartelle ricorsive, guard
`scripts/check-docs-cap.sh`. Screenshot solo reali (app accesa, seed
sintetico dichiarato), nessun mockup presentato come reale.
