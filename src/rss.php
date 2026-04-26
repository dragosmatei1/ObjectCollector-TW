<?php
require 'config.php';
header("Content-Type: application/rss+xml; charset=UTF-8");

$stmt = $pdo->query("SELECT itemCategory, COUNT(*) as total FROM items GROUP BY itemCategory ORDER BY total DESC LIMIT 10");

echo '<?xml version="1.0" encoding="UTF-8" ?>';
?>
<rss version="2.0">
<channel>
    <title>Collector App - Top Categorii</title>
    <link>http://localhost/collector/stats.php</link>
    <description>Cele mai populare categorii de obiecte din sistem</description>
    <?php while($row = $stmt->fetch()): ?>
    <item>
        <title><?= htmlspecialchars($row['itemCategory']) ?></title>
        <description>Total obiecte înregistrate: <?= $row['total'] ?></description>
    </item>
    <?php endwhile; ?>
</channel>
</rss>