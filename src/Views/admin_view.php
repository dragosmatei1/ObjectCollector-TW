<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div style="max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px;">
        <h2>🛠️ Modul de Administrare Globală</h2>
        <p>Sesiune activă ca: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h3>Statistici</h3>
        <div class="admin-stats" style="margin-bottom: 20px;">
            <p>Total Utilizatori Înregistrați: <strong><?= $stats['stats']['total_users'] ?></strong></p>
            <p>Total Colecții Create: <strong><?= $stats['stats']['total_collections'] ?></strong></p>
            <p>Total Obiecte în Sistem: <strong><?= $stats['stats']['total_items'] ?></strong></p>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h3>Utilizatori Înregistrați</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th style="border-bottom: 2px solid #ccc; padding: 10px;">Username</th>
                    <th style="border-bottom: 2px solid #ccc; padding: 10px;">Email</th>
                    <th style="border-bottom: 2px solid #ccc; padding: 10px;">Rol</th>
                    <th style="border-bottom: 2px solid #ccc; padding: 10px;">Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['users'] as $u): ?>
                <tr>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= htmlspecialchars($u['username']) ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= htmlspecialchars($u['emailAddress']) ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= htmlspecialchars($u['role']) ?></td>
                    <td style="padding: 10px; border-bottom: 1px solid #eee;">
                        <?php if ($u['role'] !== 'admin'): ?>
                            <a href="admin.php?delete_user=<?= $u['userId'] ?>" style="color: red; text-decoration: none; font-weight: bold;">Șterge</a>
                        <?php else: ?>
                            <span style="color: #ccc;">Admin</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <a href="index.php" style="text-decoration: none; color: #007BFF;">← Înapoi la Colecțiile mele</a>
    </div>
</body>
</html>