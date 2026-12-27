# Sixteen — manuale guest, visitatore non loggato

Il guest è chi apre le pagine pubbliche **senza login**. In
Fabrino oggi il guest **non interagisce con Sixteen**: il tema è
dichiarato `pub_theme` in `config/xot.php` della base ma **non è
montato**, quindi nessuna pagina Fabrino è vestita da Sixteen e
nessuno screenshot Fabrino prova il tema.

## In una base dove il tema è montato e verificato

- Vedi landing e pagine informative con layout, tipografia e
  componenti del tema; leggi, scorri, segui i link pubblici.
- Le azioni (accedere, chiedere un preventivo, approvare da link)
  appartengono ai moduli di dominio della base: il tema le
  presenta soltanto, non contiene commesse, prezzi o clienti.
- Nessun account, pannello o permesso del tema per il guest; il
  login, se esiste, è del modulo User e del pannello della base.

## Cosa non puoi fare

- Cambiare layout, colori o componenti (superadmin/sviluppatore).
- Vedere dati di una ditta perché una pagina è «in tema»: senza
  login e permessi, i dati restano chiusi (policy dei moduli).
- Dare per attivo Sixteen in Fabrino finché montaggio e URL reale
  non sono verificati.

Screenshot: nessuno verificato per Fabrino. Da catturare solo
dopo montaggio reale in una base, dati demo dichiarati: landing
guest desktop/telefono, pagina interna tipo, `/aiuto` se presente,
in `docs/manuals/assets/` con base e data dichiarate.
— Rat-Man
