<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Administrare Globală</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div style="max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
        <h2>🛠️ Modul de Administrare Globală</h2>
        <p>Sesiune activă ca: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <div class="admin-stats">
            <p>Total Utilizatori Înregistrați: <strong><?= $stats['total_users'] ?></strong></p>
            <p>Total Colecții Create: <strong><?= $stats['total_collections'] ?></strong></p>
            <p>Total Obiecte în Sistem: <strong><?= $stats['total_items'] ?></strong></p>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <a href="index.php" style="text-decoration: none; color: #007BFF;">← Înapoi la Colecțiile mele</a>
    </div>
</body>
</html>