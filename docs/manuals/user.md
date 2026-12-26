# Sixteen — manuale utente normale

## Scopo

Dichiarare onestamente: in Fabrino l'utente normale **non interagisce
con Sixteen**, perché il tema è dichiarato come `pub_theme` in
`config/xot.php` della base ma non è montato. Nessuna pagina Fabrino
va descritta come «tema Sixteen» finché montaggio e URL reale non
sono verificati.

## In una base dove il tema è montato

Il visitatore del front office vede le pagine pubbliche (landing,
pagine informative, eventuali aree pubbliche) con layout, tipografia
e componenti del tema. Non fa operazioni «nel tema»: le azioni
(prenotare, chiedere un preventivo, accedere) appartengono ai moduli
di dominio della base; il tema le presenta soltanto.

## Accesso

Nessun accesso proprio: niente login, pannello o permessi del tema
per l'utente finale. L'accesso all'area riservata, se esiste, è del
modulo User e del pannello della base.

## Cosa non può fare

- Cambiare layout, colori o componenti: è lavoro da superadmin.
- Attribuire al tema dati o funzioni di dominio (commesse, prezzi,
  giacenze): stanno nei moduli.

## Errori frequenti

- Confondere «dichiarato in `config/xot.php`» con «attivo»: senza
  montaggio nella base, il tema non veste nessuna pagina.
- Segnalare un difetto di contenuto (testo, prezzo, dato) come
  difetto del tema: il contenuto è dei moduli/base, il tema è la
  veste.

## Screenshot

Nessuno verificato: il tema non è montato in Fabrino, quindi non
esistono screenshot Fabrino di Sixteen da mostrare. Da catturare solo
dopo un montaggio reale in una base, con dati demo: home front
office, una pagina interna tipo, vista mobile. Salvarli in
`docs/manuals/assets/` con nomi semantici, dichiarando base e data.
