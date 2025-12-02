<?php
require __DIR__ . '/db.php';

function ensureColumns(PDO $pdo): void {
    static $done = false;
    if ($done) { return; }
    $done = true;
    try { $pdo->exec("ALTER TABLE drives MODIFY size_bytes BIGINT UNSIGNED NULL DEFAULT NULL"); } catch (Throwable $e) {}
    try { $pdo->exec("ALTER TABLE drives MODIFY barcode TEXT NULL"); } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'label_numbers'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN label_numbers TEXT NULL AFTER size_bytes"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'barcode'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN barcode TEXT NULL AFTER serial"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'condition_label'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN condition_label VARCHAR(100) NULL AFTER barcode"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'functioning'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN functioning TINYINT(1) NULL AFTER condition_label"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'data_present'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN data_present TINYINT(1) NULL AFTER functioning"); }
    } catch (Throwable $e) {}
}

// Manual entry preferred; scan kept as optional utility
function fetchDisks(): array {
    return [];
}

$pdo = db();
ensureColumns($pdo);

$drives = fetchDisks();
if (empty($drives)) {
    echo "Scan is disabled. Add drives manually via the web UI.\n";
    exit;
}

$hostname = gethostname();
$stmtInsert = $pdo->prepare(
    'INSERT INTO drives (hostname, serial, model, size_bytes, last_seen)
     VALUES (:hostname, :serial, :model, :size_bytes, NOW())
     ON DUPLICATE KEY UPDATE
       model = VALUES(model),
       last_seen = NOW()'
);

foreach ($drives as $d) {
    $stmtInsert->execute([
        ':hostname'   => $d['hostname'] ?: $hostname,
        ':serial'     => $d['serial'],
        ':model'      => $d['model'],
        ':size_bytes' => $d['size'],
    ]);
}

echo "Scanned " . count($drives) . " drive(s) for host {$hostname}.\n";
