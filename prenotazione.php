<?php
require 'DbConnector.php';

$conn = new DbConnector("localhost", "root", "", "valle_umbra_kart");

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = hash('crc32b', rand());
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['csrf_token']) && $_SESSION['csrf_token'] == $_POST['csrf_token']) {
        $utente_id = $_SESSION['user_id'];
        $kart_id = (int)$_POST['kart_id'];
        $data = $_POST['data'];
        $ora = $_POST['ora'];

        $pdo = new PDO("mysql:host=localhost;dbname=valle_umbra_kart", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->beginTransaction();

        try {
            // Verifica il saldo prima di procedere
            $statement = $pdo->prepare("SELECT soldi FROM utenti WHERE id = :user_id");
            $statement->bindParam(':user_id', $utente_id);
            $statement->execute();
            $result = $statement->fetch(PDO::FETCH_ASSOC);
            $soldi = $result['soldi'];

            if ($soldi < 20) {
                throw new Exception("Saldo insufficiente. Ti servono almeno 20 monete.");
            }

            // Deduci 20 monete
            $nuovo_saldo = $soldi - 20;
            $statement = $pdo->prepare("UPDATE utenti SET soldi = :soldi WHERE id = :user_id");
            $statement->bindParam(':soldi', $nuovo_saldo);
            $statement->bindParam(':user_id', $utente_id);
            $statement->execute();

            // Chiama la stored procedure per la prenotazione
            $statement = $pdo->prepare("CALL InserisciPrenotazione(:utente_id, :kart_id, :data, :ora)");
            $statement->bindParam(':utente_id', $utente_id, PDO::PARAM_INT);
            $statement->bindParam(':kart_id', $kart_id, PDO::PARAM_INT);
            $statement->bindParam(':data', $data);
            $statement->bindParam(':ora', $ora);
            $statement->execute();

            // Fetcha l'ultima prenotazione
            $statement = $pdo->prepare("
                SELECT stato, note 
                FROM prenotazioni 
                WHERE utente_id = :utente_id 
                  AND data = :data 
                  AND ora = :ora 
                ORDER BY id DESC 
                LIMIT 1
            ");
            $statement->bindParam(':utente_id', $utente_id);
            $statement->bindParam(':data', $data);
            $statement->bindParam(':ora', $ora);
            $statement->execute();
            $result = $statement->fetch(PDO::FETCH_ASSOC);

            $pdo->commit();

            if ($result !== false && $pdo->inTransaction() === false) {
                $message = "<p class='success'>Transazione completata con successo! ";
                if ($result['stato'] === 'annullato' && $result['note']) {
                    $message .= htmlspecialchars($result['note']) . "</p>";
                } else {
                    $message .= "Prenotazione effettuata con successo!</p>";
                }
            } else {
                $message = "<p class='error'>Errore: Nessuna prenotazione trovata o transazione non completata.</p>";
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "<p class='error'>Transazione fallita: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p class='error'>Token CSRF non valido.</p>";
    }
}

// Il resto del codice rimane invariato (fetch kart, HTML, etc.)
$statement = $conn->prepare("SELECT * FROM kart");
$statement->execute();
$kart = $statement->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenotazione - Valle Umbra Kart</title>
    <link rel="stylesheet" href="prenotazione.css">
</head>
<body>
<header>
    <h1>Valle Umbra Kart - Prenotazione</h1>
</header>
<nav>
    <a href="index.php">Home</a>
    <a href="classifiche.php">Tempi & Classifiche</a>
    <a href="prenotazione.php">Prenotazione</a>
    <a href="logout.php">Logout</a>
</nav>
<main>
    <h2>Prenotazione</h2>
    <?php echo $message; ?>
    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <label for="kart_id">Tipo di Kart:</label>
        <select id="kart_id" name="kart_id" required>
            <?php foreach ($kart as $row): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['tipo']); ?> (<?php echo htmlspecialchars($row['categoria']); ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <label for="data">Data:</label>
        <input type="date" id="data" name="data" required>
        <label for="ora">Ora:</label>
        <input type="time" id="ora" name="ora" required>
        <button type="submit">Prenota</button>
    </form>
</main>
<footer>
    <p>Contatti: info@valleumbrakart.it | Tel: 123-456789</p>
    <p>Orari: Lun-Dom 9:00-18:00</p>
</footer>
</body>
</html>