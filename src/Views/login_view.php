<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h2>Autentificare</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'not_authenticated'): ?>
    <div style="background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; padding:10px; border-radius:6px; margin-bottom:10px;">
        ⚠️ Trebuie să fii autentificat pentru a accesa acea pagină.
    </div>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Utilizator" required>
        <input type="password" name="password" placeholder="Parolă" required>
        <button type="submit">Intră în cont</button>
    </form>
    <p>Nu ai cont? <a href="register.php">Înregistrează-te</a></p>
</body>
</html>