# Valle Umbra Kart

Sito web del circuito Valle Umbra Kart, realizzato come progetto personale per mostrare competenze nello sviluppo web full-stack e nella gestione di database.

## Descrizione
Il sito fornisce informazioni sul circuito, le piste, eventi e servizi offerti, con gestione dinamica dei contenuti tramite PHP e database MySQL. Include funzionalità lato server per interazioni con gli utenti e gestione dati, come prenotazioni dei kart.

## Tecnologie utilizzate
- HTML5
- CSS3
- PHP
- MySQL (tramite phpMyAdmin)
- Trigger e stored procedure per la gestione automatica dei dati

## Funzionalità principali
- Visualizzazione delle piste, eventi e servizi del circuito
- Gestione dinamica dei contenuti tramite PHP e MySQL
- Evita prenotazioni doppie tramite trigger e stored procedure
- Layout chiaro e navigazione semplice

## Database e logica lato server

### Trigger
Trigger utilizzato per evitare prenotazioni doppie dello stesso kart nello stesso orario:
```sql
BEGIN
    IF EXISTS (
        SELECT 1
        FROM prenotazioni
        WHERE kart_id = NEW.kart_id
        AND data = NEW.data
        AND ora = NEW.ora
        AND stato = 'Confermato'
    ) THEN
        SET NEW.stato = 'Annullato';
        SET NEW.note = 'Il kart è già stato prenotato per questo orario.';
    END IF;
END
```
### Stored Procedure
Stored procedure utilizzata per gestire le prenotazioni dei kart, evitando conflitti sugli slot già occupati:
```sql
BEGIN
    IF EXISTS (
        SELECT 1 
        FROM prenotazioni 
        WHERE kart_id = p_kart_id 
          AND data = p_data 
          AND ora = p_ora 
          AND stato = 'confermato'
    ) THEN
        INSERT INTO prenotazioni (utente_id, kart_id, data, ora, stato, note)
        VALUES (p_utente_id, p_kart_id, p_data, p_ora, 'annullato', 'Slot occupato.');
    ELSE
        INSERT INTO prenotazioni (utente_id, kart_id, data, ora, stato)
        VALUES (p_utente_id, p_kart_id, p_data, p_ora, 'confermato');
    END IF;
END
```
## Come visualizzare il progetto
Per eseguire il sito è necessario un server locale con PHP e MySQL, come XAMPP o WAMP.  
Tutti i file del progetto sono disponibili in questo repository.

## Autore
Michelangelo – studente appassionato di sviluppo web e gestione database
