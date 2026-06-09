<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Colecții</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="items-layout">
    <div class="items-topbar">
        <div class="menu">
            <strong>🗂️ ObjectCollector Dashboard</strong>
            <span style="margin: 0 10px;">|</span>
            <a href="stats.php">Statistici</a>
            <span style="margin: 0 10px;">|</span>
            <a href="logout.php">Logout</a>
        </div>
        
        <?php if (isset($_GET['error']) && $_GET['error'] === 'private_collection'): ?>
        <div class="alert-success" style="background:#f8d7da; color:#721c24; border-color:#f5c6cb;">
            ⚠️ Colecția la care ai încercat să accesezi este privată și nu îți este accesibilă.
        </div>
        <?php endif; ?>

        <h1 style="...">Salut, <?= htmlspecialchars($user['username']) ?>!</h1>
    </div>

    <div class="items-body">
        <aside class="sidebar">
            <?php if (isset($user['role']) && $user['role'] === 'admin'): ?>
                <div class="sidebar-box" style="background-color: #fff3cd; border-color: #ffeeba;">
                    <div class="sidebar-box-title">⚙️ Administrare Globală</div>
                    <a href="admin.php" style="display: block; text-align: center; padding: 8px; background: #856404; color: white !important; border-radius: 6px; font-size: 13px; font-weight: bold; text-decoration: none;">Deschide Panou Admin</a>
                </div>
            <?php endif; ?>

            <div class="sidebar-box">
                <div class="sidebar-box-title">➕ Colecție Nouă</div>
                <form id="add-collection-form">
                    <input type="text" name="name" placeholder="Nume colecție" required>
                    <textarea name="desc" placeholder="Descriere scurtă colecție..." rows="4"></textarea>
                    <button type="submit">Adaugă Colecție</button>
                </form>
            </div>
        </aside>

        <main class="items-main">
            <div id="collections-list-container">
                <p class="no-items">Se încarcă colecțiile tale...</p>
            </div>
            <div id="pagination-container" class="pagination" style="margin-top: 25px;"></div>
        </main>
    </div>
</div>

<script src="js/index.js"></script>
</body>
</html>