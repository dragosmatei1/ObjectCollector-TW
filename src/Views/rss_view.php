<?php
echo '<?xml version="1.0" encoding="UTF-8" ?>';
?>
<rss version="2.0">
<channel>
    <title>Top Categorii</title>
    <link>http://localhost/ObjectCollector-TW/public/stats.php</link>
    <description>Cele mai populare categorii de obiecte</description>
    <?php foreach($rankings as $row): ?>
    <item>
        <title><?= htmlspecialchars($row->itemCategory) ?></title>
        <description>Total obiecte înregistrate: <?= $row->total ?></description>
    </item>
    <?php endforeach; ?>
</channel>
</rss>