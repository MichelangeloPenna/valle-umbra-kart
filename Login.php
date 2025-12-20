<?php
require 'DbConnector.php';

$conn = new DbConnector("localhost", "root", "", "valle_umbra_kart");

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = hash('crc32b', rand());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['csrf_token']) && $_SESSION['csrf_token'] == $_POST['csrf_token']) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $statement = $conn->prepare("SELECT * FROM utenti WHERE email = :email");
        $statement->bindParam(':email', $email);
        $statement->execute();
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nome'] = $user['nome'];
            header("Location: index.php");
        } else {
            echo "<p class='error'>Email o password errati.</p>";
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
    <title>Login - Valle Umbra Kart</title>
    <link rel="stylesheet" href="login.css">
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
    <h2>Login</h2>
    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required class="rounded-input">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required class="rounded-input">
        <button type="submit">Accedi</button>
    </form>
</main>
<footer>
    <p>Contatti: info@valleumbrakart.it | Tel: 123-456789</p>
    <p>Orari: Lun-Dom 9:00-18:00</p>
</footer>
</body>
</html>
