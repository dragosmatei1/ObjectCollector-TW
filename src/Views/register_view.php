<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Creare Cont</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Utilizator" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Parolă" required>
        <button type="submit">Înregistrare</button>
    </form>
    <p>Ai deja cont? <a href="login.php">Loghează-te</a></p>
</body>
</html>