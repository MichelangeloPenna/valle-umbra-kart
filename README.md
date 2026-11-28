# Valle Umbra Kart

Sito web del circuito Valle Umbra Kart, realizzato come progetto personale.

## Descrizione
Il sito fornisce informazioni sul circuito, la pista, eventi e servizi offerti, con gestione dei contenuti tramite PHP e database MySQL. Include funzionalità lato server per interazioni con gli utenti e gestione dati, come prenotazioni dei kart.

## Tecnologie utilizzate
- HTML5
- CSS3
- PHP
- MySQL (tramite phpMyAdmin)
- Trigger e stored procedure

## Funzionalità principali
- Visualizzazione delle piste, eventi e servizi del circuito
- Gestione dinamica dei contenuti tramite PHP e MySQL
- Evita prenotazioni doppie tramite trigger e stored procedure
  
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
## Struttura del progetto
- `index.php`: pagina principale con kart, tempi del mese e record della pista
- `registrazione.php`, `Login.php`, `Logout.php`: registrazione e accesso degli utenti (password salvate con hash)
- `prenotazione.php`: prenotazione dei kart, gestita in transazione tramite la stored procedure `InserisciPrenotazione`
- `classifiche.php`: classifiche con i tempi mensili e i record della pista
- `DbConnector.php`: classe per la connessione al database con PDO
- file `.css`: stili delle singole pagine

## Come visualizzare il progetto
1. Installare un server locale con PHP e MySQL, come XAMPP o WAMP.
2. Copiare i file del progetto nella cartella del server (ad esempio `htdocs` in XAMPP).
3. Creare in phpMyAdmin il database `valle_umbra_kart` con le tabelle `utenti`, `kart`, `prenotazioni`, `tempi_mensili` e `record_pista`, oltre al trigger e alla stored procedure descritti sopra.
4. Aprire `http://localhost/` seguito dal nome della cartella del progetto.

La connessione usa le impostazioni predefinite di XAMPP (utente `root` senza password), valide solo in locale.

## Autore
Michelangelo Penna – Junior Software Developer ([LinkedIn](https://www.linkedin.com/in/michelangelopenna))
