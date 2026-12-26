# Sixteen — manuale superadmin / sviluppatore

## Scopo

Montare e mantenere il tema nella base ospite, dichiarandolo
correttamente e verificandolo a un URL reale. Un tema dichiarato ma
non montato non veste nessuna pagina.

## Stato in Fabrino

- Dichiarato `pub_theme` in `config/xot.php` di base_fabrino_fila5,
  **non montato** tra i moduli/temi della base. Decisione da
  prendere: montarlo davvero (submodule/tema attivo + verifica front
  office) oppure togliere/aggiornare la dichiarazione, così config e
  realtà coincidono.
- Contenuto remoto del repo non verificato in questa passata (429):
  README, `module.json`/`composer.json`, branch di default, nomi
  reali di layout/componenti e conteggio `docs/` vanno letti prima
  del push di questi manuali e i manuali allineati ai nomi veri.

## Operazioni

- Montare il tema nella base secondo le convenzioni Laraxot (front
  office Folio + Volt; back office Filament resta dei moduli).
- Dichiarare il tema pubblico in `config/xot.php` (`pub_theme`) solo
  quando è montato, o dichiarare esplicitamente che è pianificato.
- Verificare a URL reale: home e pagine tipo, desktop e mobile,
  accessibilità WCAG 2.2 AA, performance — screenshot con dati demo
  in `docs/manuals/assets/`.
- Rispettare il tetto docs: massimo 100 file `.md` ricorsivi in
  `docs/` del tema; questi manuali ne aggiungono 4, consolidare
  prima se il conteggio lo richiede.

## Cosa non può fare

- Mettere logica di dominio nel tema: commesse, prezzi e giacenze
  restano nei moduli (WorkOrder, Billing, Warehouse).
- Dichiarare attivo un tema non montato, o usare screenshot di
  un'altra base come prova per Fabrino.

## Errori frequenti

- `pub_theme` in config senza montaggio: pagine vestite da altro,
  manuali che promettono Sixteen.
- Docs oltre il tetto di 100 `.md`: consolidare nel second brain
  (`docs/wiki/`) senza perdere conoscenza.
- Componenti duplicati tra tema e modulo UI: un solo proprietario
  per componente, dichiarato.

## Screenshot

Da catturare solo dopo montaggio verificato in una base: home front
office, pagina interna tipo, vista mobile, con base e data
dichiarate. Nessuno esistente/verificato in questa passata.
