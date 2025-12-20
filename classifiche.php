<?php
require 'DbConnector.php';

$conn = new DbConnector("localhost", "root", "", "valle_umbra_kart");

session_start();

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
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempi & Classifiche - Valle Umbra Kart</title>
    <link rel="stylesheet" href="classifiche.css">
</head>
<body>
<header>
    <h1>Valle Umbra Kart - Tempi & Classifiche</h1>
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
    <h2>Classifica del Mese (Top 5)</h2>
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

    <h2>Record Assoluti della Pista</h2>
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
</main>
<footer>
    <p>Contatti: info@valleumbrakart.it | Tel: 123-456789</p>
    <p>Orari: Lun-Dom 9:00-18:00</p>
</footer>
</body>
</html>
