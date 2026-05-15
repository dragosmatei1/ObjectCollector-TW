<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Autentificare</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Utilizator" required>
        <input type="password" name="password" placeholder="Parolă" required>
        <button type="submit">Intră în cont</button>
    </form>
    <p>Nu ai cont? <a href="register.php">Înregistrează-te</a></p>
</body>
</html>