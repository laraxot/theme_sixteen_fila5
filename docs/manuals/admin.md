# Sixteen — manuale admin

## Scopo

L'admin della ditta/base non gestisce il tema come gestisce commesse
o magazzino: Sixteen è presentazione del front office. In Fabrino,
inoltre, il tema **non è montato** (solo dichiarato `pub_theme` in
`config/xot.php`): non c'è nulla da amministrare finché il
superadmin non lo monta e lo verifica.

## Accesso

Nessun pannello proprio verificato. Eventuali impostazioni di
presentazione (nome, logo, colori) appartengono alla base ospite e
ai suoi moduli (UI/Xot), non a un'interfaccia admin del tema: i nomi
reali vanno letti nel repo prima di scriverli qui (verifica bloccata
da limite GitHub 429 in questa passata).

## Operazioni

- Segnalare al superadmin difetti di veste: layout rotto, testo
  illeggibile, contrasto insufficiente, pagina non responsive —
  con URL, dispositivo e screenshot.
- Distinguere i difetti di contenuto (testi, dati, prezzi: moduli di
  dominio/base) dai difetti di veste (tema).

## Cosa non può fare

- Montare o attivare il tema: superadmin, con verifica a URL reale.
- Promettere a un cliente pagine «in tema Sixteen» in Fabrino prima
  del montaggio verificato.
- Modificare componenti/layout da interfaccia utente.

## Errori frequenti

- Credere attivo il tema perché compare in `config/xot.php`.
- Chiedere al tema funzioni di dominio (preventivi, area cliente):
  sono moduli, il tema li presenta soltanto se montato.

## Screenshot

Nessuno da catturare lato admin finché il tema non è montato in una
base. Dopo il montaggio: eventuali schermate di impostazione della
base che lo dichiarano, con dati demo, in `docs/manuals/assets/`.
