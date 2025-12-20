<?php
require 'DbConnector.php';

$conn = new DbConnector("localhost", "root", "", "valle_umbra_kart");

session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = hash('crc32b', rand());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['csrf_token']) && $_SESSION['csrf_token'] == $_POST['csrf_token']) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $eta = (int)$_POST['eta'];
        $ruolo = 'user';

        $statement = $conn->prepare("INSERT INTO utenti (nome, email, password, eta, ruolo) VALUES (:nome, :email, :password, :eta, :ruolo)");
        $statement->bindParam(':nome', $nome);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':password', $password);
        $statement->bindParam(':eta', $eta);
        $statement->bindParam(':ruolo', $ruolo);

        if ($statement->execute()) {
            echo "<p class='success'>Registrazione completata! <a href='login.php'>Accedi</a></p>";
        } else {
            echo "<p class='error'>Errore: Email già registrata o dati non validi.</p>";
        }
    } else {
        echo "<p class='error'>Token CSRF non valido.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Valle Umbra Kart</title>
    <link rel="stylesheet" href="registrazione.css">
</head>
<body>
<header>
    <h1>Valle Umbra Kart</h1>
    <div class="auth-buttons">
        <a href="index.php" class="btn btn-home">Home</a>
        <a href="login.php" class="btn">Login</a>
        <a href="registrazione.php" class="btn btn-outline">Registrati</a>
    </div>
</header>
<main>
    <h2>Registrazione</h2>
    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <label for="eta">Età:</label>
        <input type="number" id="eta" name="eta" min="1" required>
        <button type="submit">Registrati</button>
    </form>
</main>
<footer>
    <p>Contatti: info@valleumbrakart.it | Tel: 123-456789</p>
    <p>Orari: Lun-Dom 9:00-18:00</p>
</footer>
</body>
</html>
