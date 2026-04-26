<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, emailAddress, passwordHash) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$user, $email, $pass]);
        header("Location: login.php");
        exit;
    } catch (Exception $e) {
        $error = "Eroare: Numele sau email-ul există deja!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Creare Cont</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Utilizator" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Parolă" required><br>
        <button type="submit">Înregistrare</button>
    </form>
    <p>Ai deja cont? <a href="login.php">Loghează-te</a></p>
</body>
</html>