<?php
require 'DbConnector.php';

$conn = new DbConnector("localhost", "root", "", "valle_umbra_kart");

session_start();

$statement = $conn->prepare("SELECT * FROM kart");
$statement->execute();
$kart = $statement->fetchAll(PDO::FETCH_ASSOC);

$mese_corrente = date('Y-m');

$statement = $conn->prepare("
    SELECT t.tempo, t.data_giro, u.nome AS utente_nome, k.tipo AS kart_tipo
    FROM tempi_mensili t
    JOIN utenti u ON t.utente_id = u.id
    JOIN kart k ON t.kart_id = k.id
    WHERE t.data_giro LIKE CONCAT(:mese_corrente, '%')
    ORDER BY t.tempo ASC
    LIMIT 5
");
$statement->bindParam(':mese_corrente', $mese_corrente);
$statement->execute();
$tempi_mensili = $statement->fetchAll(PDO::FETCH_ASSOC);

$statement = $conn->prepare("
    SELECT t.tempo, t.data_giro, u.nome AS utente_nome, k.tipo AS kart_tipo
    FROM record_pista t
    JOIN utenti u ON t.utente_id = u.id
    JOIN kart k ON t.kart_id = k.id
    ORDER BY t.tempo ASC
    LIMIT 5
");
$statement->execute();
$record_pista = $statement->fetchAll(PDO::FETCH_ASSOC);

$soldi = 0;
if (isset($_SESSION['user_id'])) {
    $statement = $conn->prepare("SELECT soldi FROM utenti WHERE id = :user_id");
    $statement->bindParam(':user_id', $_SESSION['user_id']);
    $statement->execute();
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    $soldi = $result['soldi'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valle Umbra Kart</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<header>
    <h1>Valle Umbra Kart - Spello</h1>
</header>
<nav>
    <a href="index.php">Home</a>
    <a href="classifiche.php">Tempi & Classifiche</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="prenotazione.php">Prenotazione</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="registrazione.php">Registrazione</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>
<main>
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="saldo">
            Soldi disponibili: <?php echo number_format($soldi, 2); ?> Euro
        </div>
    <?php endif; ?>
    <div class="section">
        <h2>Benvenuti alla Pista di Go-Kart Valle Umbra</h2>
        <p>“Vieni a vivere l’adrenalina pura al Valle Umbra Kart di Spello! Una pista all’aperto pensata per divertirsi in sicurezza, tra curve tecniche, rettilinei veloci e sfide tra amici. Scegli il tuo kart, abbassa la visiera e prova l’emozione della velocità in un ambiente immerso nel verde dell’Umbria. Ti aspettiamo per una giornata di competizione, risate e passione a tutto gas!”</p>
        <img src="pista.jpg">
    </div>
    <div class="section kart-info">
        <h3>Tipologie di Kart</h3>
        <ul>
            <?php foreach ($kart as $row): ?>
                <li><?php echo htmlspecialchars($row['tipo']) . ' - Velocità max: ' . htmlspecialchars($row['velocita_max']) . ' km/h'; ?></li>
            <?php endforeach; ?>
        </ul>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="prenotazione.php"><button>Prenota Ora</button></a>
        <?php else: ?>
            <p>Effettua il <a href="login.php">login</a> per prenotare.</p>
        <?php endif; ?>
    </div>
    <div class="section leaderboard">
        <h3>Classifica del Mese (Top 5)</h3>
        <?php if (count($tempi_mensili) > 0): ?>
            <table>
                <tr><th>Posizione</th><th>Utente</th><th>Kart</th><th>Tempo</th><th>Data</th></tr>
                <?php $posizione = 1; ?>
                <?php foreach ($tempi_mensili as $row): ?>
                    <tr>
                        <td><?php echo $posizione; ?></td>
                        <td><?php echo htmlspecialchars($row['utente_nome']); ?></td>
                        <td><?php echo htmlspecialchars($row['kart_tipo']); ?></td>
                        <td><?php echo htmlspecialchars($row['tempo']); ?></td>
                        <td><?php echo htmlspecialchars($row['data_giro']); ?></td>
                    </tr>
                    <?php $posizione++; ?>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nessun tempo registrato questo mese.</p>
        <?php endif; ?>
    </div>
    <div class="section leaderboard">
        <h3>Record Assoluti della Pista</h3>
        <?php if (count($record_pista) > 0): ?>
            <table>
                <tr><th>Posizione</th><th>Utente</th><th>Kart</th><th>Tempo</th><th>Data</th></tr>
                <?php $posizione = 1; ?>
                <?php foreach ($record_pista as $row): ?>
                    <tr>
                        <td><?php echo $posizione; ?></td>
                        <td><?php echo htmlspecialchars($row['utente_nome']); ?></td>
                        <td><?php echo htmlspecialchars($row['kart_tipo']); ?></td>
                        <td><?php echo htmlspecialchars($row['tempo']); ?></td>
                        <td><?php echo htmlspecialchars($row['data_giro']); ?></td>
                    </tr>
                    <?php $posizione++; ?>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nessun record assoluto registrato.</p>
        <?php endif; ?>
    </div>
</main>
<footer>
    <p>Contatti: info@valleumbrakart.it | Tel: 123-456789</p>
    <p>Orari: Lun-Dom 9:00-18:00</p>
</footer>
</body>
</html>
