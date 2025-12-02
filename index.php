<?php
require __DIR__ . '/db.php';
$pdo = db();

function createDrivesTable(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS drives (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        hostname VARCHAR(255) NOT NULL,
        serial VARCHAR(255) NOT NULL,
        barcode TEXT NULL,
        part_number VARCHAR(255) NULL,
        make VARCHAR(100) NULL,
        make_other VARCHAR(100) NULL,
        model VARCHAR(255) NULL,
        size_bytes BIGINT UNSIGNED NULL DEFAULT NULL,
        condition_label VARCHAR(100) NULL,
        functioning TINYINT(1) NULL,
        data_present TINYINT(1) NULL,
        label_numbers TEXT NULL,
        notes TEXT NULL,
        scan_code TEXT NULL,
        interface VARCHAR(100) NULL,
        form_factor VARCHAR(100) NULL,
        capacity VARCHAR(50) NULL,
        location VARCHAR(255) NULL,
        date_completed DATE NULL,
        recovered_percentage TINYINT UNSIGNED NULL,
        is_blank TINYINT(1) NULL,
        can_wipe TINYINT(1) NULL,
        no_data_value TINYINT(1) NULL,
        value_estimate VARCHAR(255) NULL,
        age VARCHAR(100) NULL,
        image_data LONGTEXT NULL,
        drive_type VARCHAR(50) NULL,
        last_seen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_host_serial (hostname, serial),
        KEY idx_hostname (hostname), KEY idx_serial (serial)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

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
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'scan_code'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN scan_code TEXT NULL AFTER hostname"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'part_number'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN part_number VARCHAR(255) NULL AFTER serial"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'make'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN make VARCHAR(100) NULL AFTER model"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'make_other'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN make_other VARCHAR(100) NULL AFTER make"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'interface'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN interface VARCHAR(100) NULL AFTER make_other"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'form_factor'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN form_factor VARCHAR(100) NULL AFTER interface"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'capacity'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN capacity VARCHAR(50) NULL AFTER form_factor"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'location'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN location VARCHAR(255) NULL AFTER condition_label"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'date_completed'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN date_completed DATE NULL AFTER location"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'recovered_percentage'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN recovered_percentage TINYINT UNSIGNED NULL AFTER date_completed"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'is_blank'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN is_blank TINYINT(1) NULL AFTER recovered_percentage"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'can_wipe'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN can_wipe TINYINT(1) NULL AFTER is_blank"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'no_data_value'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN no_data_value TINYINT(1) NULL AFTER can_wipe"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'value_estimate'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN value_estimate VARCHAR(255) NULL AFTER no_data_value"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'age'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN age VARCHAR(100) NULL AFTER value_estimate"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'image_data'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN image_data LONGTEXT NULL AFTER age"); }
    } catch (Throwable $e) {}
    try {
        $has = $pdo->query("SHOW COLUMNS FROM drives LIKE 'drive_type'")->fetch();
        if (!$has) { $pdo->exec("ALTER TABLE drives ADD COLUMN drive_type VARCHAR(50) NULL AFTER image_data"); }
    } catch (Throwable $e) {}
}

createDrivesTable($pdo);
ensureColumns($pdo);

function normSize($gb) {
    $val = trim((string) $gb);
    if ($val === '') { return null; }
    return (int) round((float) $val * 1024 * 1024 * 1024);
}

function boolField($value) {
    if ($value === '' || $value === null) { return null; }
    return $value === 'yes' ? 1 : 0;
}

function normalizeFlag($field) {
    return isset($_POST[$field]) ? 1 : 0;
}

function normalizePercent($value) {
    if ($value === '' || $value === null) {
        return null;
    }
    return (int) $value;
}

function getter($key, $default = '') {
    return trim($_POST[$key] ?? $default);
}

/**
 * Render cards HTML for the given rows list.
 */
function renderDriveCards(array $rows): string {
    ob_start();
    foreach ($rows as $r):
        ?>
        <div class="view-card rounded-3xl border border-slate-800 bg-gradient-to-br from-slate-900/80 to-slate-900/30 p-4 shadow-lg shadow-slate-900/40 transition hover:-translate-y-0.5">
          <div class="flex gap-3">
            <div class="flex h-20 w-20 flex-shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/60">
              <?php if ($r['image_data']): ?>
                <img src="<?= htmlspecialchars($r['image_data']) ?>" alt="Drive image" class="h-full w-full object-cover">
              <?php else: ?>
                <span class="text-xxs text-slate-500">No image</span>
              <?php endif; ?>
            </div>
            <div class="flex-1 space-y-3">
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="text-xs text-slate-400">Drive type · <?= htmlspecialchars($r['drive_type'] ?? 'Unknown') ?></p>
                  <p class="text-lg font-semibold text-white"><?= htmlspecialchars($r['hostname']) ?></p>
                </div>
                <button type="button" class="rounded-full border border-cyan-500/60 px-3 py-1 text-xs font-semibold text-cyan-300 transition hover:border-cyan-400 hover:text-cyan-100" data-drive="<?= jsonAttr([
                  'id' => (int) $r['id'],
                  'hostname' => $r['hostname'],
                  'serial' => $r['serial'],
                  'barcode' => $r['barcode'],
                  'model' => $r['model'],
                  'condition_label' => $r['condition_label'],
                  'functioning' => $r['functioning'],
                  'data_present' => $r['data_present'],
                  'size_gb' => $r['size_bytes'] ? number_format($r['size_bytes'] / (1024*1024*1024), 2, '.', '') : '',
                  'label_numbers' => $r['label_numbers'],
                  'notes' => $r['notes'],
                  'scan_code' => $r['scan_code'],
                  'part_number' => $r['part_number'],
                  'make' => $r['make'],
                  'make_other' => $r['make_other'],
                  'interface' => $r['interface'],
                  'form_factor' => $r['form_factor'],
                  'capacity' => $r['capacity'],
                  'location' => $r['location'],
                  'date_completed' => $r['date_completed'],
                  'recovered_percentage' => $r['recovered_percentage'],
                  'is_blank' => $r['is_blank'],
                  'can_wipe' => $r['can_wipe'],
                  'no_data_value' => $r['no_data_value'],
                  'value_estimate' => $r['value_estimate'],
                  'age' => $r['age'],
                  'drive_type' => $r['drive_type'],
                  'image_data' => $r['image_data'],
                ]) ?>" onclick="openEditModal(this)">Edit</button>
              </div>
              <div class="grid gap-1 text-sm text-slate-300 sm:grid-cols-2">
                <p><span class="font-semibold text-slate-200">Serial:</span> <?= htmlspecialchars($r['serial']) ?></p>
                <p class="text-sm"><span class="text-slate-400">Size:</span> <?= ($r['size_bytes'] === null || $r['size_bytes'] == 0) ? 'Unknown' : number_format($r['size_bytes'] / (1024*1024*1024), 2) . ' GB' ?></p>
                <p><span class="font-semibold text-slate-200">Model:</span> <?= htmlspecialchars($r['model']) ?></p>
                <p class="text-sm"><span class="text-slate-400">Capacity:</span> <?= htmlspecialchars($r['capacity'] ?? 'Unknown') ?></p>
                <p class="text-sm"><span class="text-slate-400">Drive make:</span> <?= htmlspecialchars($r['make'] ?? $r['make_other'] ?? 'Unknown') ?></p>
                <p class="text-sm"><span class="text-slate-400">Interface:</span> <?= htmlspecialchars($r['interface'] ?? 'Unknown') ?> / <?= htmlspecialchars($r['form_factor'] ?? 'Unknown') ?></p>
                <p class="text-sm"><span class="text-slate-400">Part number:</span> <?= htmlspecialchars($r['part_number'] ?? 'Unknown') ?></p>
                <p class="text-sm"><span class="text-slate-400">Scan code:</span> <?= htmlspecialchars($r['scan_code'] ?? 'Unknown') ?></p>
              </div>
              <div class="flex flex-wrap gap-2 text-xs">
                <span class="rounded-full border border-blue-500/30 bg-blue-500/10 px-2 py-1 text-blue-200">Condition: <?= htmlspecialchars($r['condition_label'] ?? 'N/A') ?></span>
                <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2 py-1 text-amber-200">Functioning: <?= $r['functioning'] === null ? 'Unknown' : ($r['functioning'] ? 'Yes' : 'No') ?></span>
                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2 py-1 text-emerald-200">Data: <?= $r['data_present'] === null ? 'Unknown' : ($r['data_present'] ? 'Yes' : 'No') ?></span>
                <?php if ($r['is_blank']): ?>
                  <span class="rounded-full border border-orange-500/40 bg-orange-500/10 px-2 py-1 text-orange-200">Blank</span>
                <?php endif; ?>
              </div>
              <p class="text-sm text-slate-300"><span class="font-semibold text-slate-200">Location:</span> <?= htmlspecialchars($r['location'] ?? 'Unknown') ?> · Recovered <?= htmlspecialchars($r['recovered_percentage'] ?? 'Unknown') ?>%</p>
              <p class="text-sm text-slate-300"><span class="text-slate-400">Completed:</span> <?= htmlspecialchars($r['date_completed'] ?? 'Unknown') ?> · Value: <?= htmlspecialchars($r['value_estimate'] ?? 'Unknown') ?> / Age: <?= htmlspecialchars($r['age'] ?? 'Unknown') ?></p>
              <p class="text-sm text-slate-300"><span class="text-slate-400">Notes:</span> <?= htmlspecialchars($r['notes'] ?? 'None') ?></p>
              <p class="text-xs text-slate-500">Last seen: <?= htmlspecialchars($r['last_seen']) ?></p>
            </div>
          </div>
        </div>
        <?php
    endforeach;
    if (empty($rows)) {
        echo '<div class="rounded-3xl border border-dashed border-slate-800/80 bg-slate-900/50 p-6 text-center text-sm text-slate-400">No drives logged yet.</div>';
    }
    return ob_get_clean();
}

function insertOrUpdateDrive(callable $runner) {
    try {
        $runner();
        return '';
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            return 'Duplicate serial/hostname entry detected; change the serial or hostname.';
        }
        return $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        $serial = getter('serial');
        if ($serial === '') {
            $serial = 'manual-' . substr(sha1((string) microtime(true)), 0, 8);
        }
        $notice = insertOrUpdateDrive(function () use ($pdo, $serial) {
            $stmt = $pdo->prepare('INSERT INTO drives (
                hostname, serial, barcode, model, size_bytes, condition_label,
                functioning, data_present, label_numbers, notes, scan_code,
                part_number, make, make_other, interface, form_factor, capacity,
                location, date_completed, recovered_percentage, is_blank,
                can_wipe, no_data_value, value_estimate, age, image_data, drive_type, last_seen
            ) VALUES (
                :hostname, :serial, :barcode, :model, :size_bytes, :condition_label,
                :functioning, :data_present, :label_numbers, :notes, :scan_code,
                :part_number, :make, :make_other, :interface, :form_factor, :capacity,
                :location, :date_completed, :recovered_percentage, :is_blank,
                :can_wipe, :no_data_value, :value_estimate, :age, :image_data, :drive_type, NOW()
            )');
            $stmt->execute([
                ':hostname'         => getter('hostname', 'manual'),
                ':serial'           => $serial,
                ':barcode'          => getter('barcode'),
                ':model'            => getter('model'),
                ':size_bytes'       => normSize($_POST['size_gb'] ?? ''),
                ':condition_label'  => getter('condition_label'),
                ':functioning'      => boolField($_POST['functioning'] ?? ''),
                ':data_present'     => boolField($_POST['data_present'] ?? ''),
                ':label_numbers'    => getter('label_numbers'),
                ':notes'            => getter('notes'),
                ':scan_code'        => getter('scan_code'),
                ':part_number'      => getter('part_number'),
                ':make'             => getter('make'),
                ':make_other'       => getter('make_other'),
                ':interface'        => getter('interface'),
                ':form_factor'      => getter('form_factor'),
                ':capacity'         => getter('capacity'),
                ':location'         => getter('location'),
                ':date_completed'   => getter('date_completed'),
                ':recovered_percentage' => normalizePercent($_POST['recovered_percentage'] ?? ''),
                ':is_blank'         => normalizeFlag('is_blank'),
                ':can_wipe'         => normalizeFlag('can_wipe'),
                ':no_data_value'    => normalizeFlag('no_data_value'),
                ':value_estimate'   => getter('value'),
                ':age'              => getter('age'),
                ':image_data'       => getter('image_data'),
                ':drive_type'       => getter('drive_type'),
            ]);
        });
        if ($notice === '') {
            header('Location: ' . $_SERVER['PHP_SELF'] . '?saved=1');
            exit;
        }
    }
    if (isset($_POST['id'])) {
        $notice = insertOrUpdateDrive(function () use ($pdo) {
            $stmt = $pdo->prepare('UPDATE drives
                SET barcode = :barcode,
                    condition_label = :condition_label,
                    functioning = :functioning,
                    data_present = :data_present,
                    size_bytes = :size_bytes,
                    notes = :notes,
                    label_numbers = :labels,
                    model = :model,
                    hostname = :hostname,
                    scan_code = :scan_code,
                    part_number = :part_number,
                    make = :make,
                    make_other = :make_other,
                    interface = :interface,
                    form_factor = :form_factor,
                    capacity = :capacity,
                    location = :location,
                    date_completed = :date_completed,
                    recovered_percentage = :recovered_percentage,
                    is_blank = :is_blank,
                    can_wipe = :can_wipe,
                    no_data_value = :no_data_value,
                    value_estimate = :value_estimate,
                    age = :age,
                    image_data = :image_data,
                    drive_type = :drive_type,
                    updated_at = NOW()
                WHERE id = :id');
            $stmt->execute([
                ':barcode'          => getter('barcode'),
                ':condition_label'  => getter('condition_label'),
                ':functioning'      => boolField($_POST['functioning'] ?? ''),
                ':data_present'     => boolField($_POST['data_present'] ?? ''),
                ':size_bytes'       => normSize($_POST['size_gb'] ?? ''),
                ':notes'            => getter('notes'),
                ':labels'           => getter('label_numbers'),
                ':model'            => getter('model'),
                ':hostname'         => getter('hostname'),
                ':scan_code'        => getter('scan_code'),
                ':part_number'      => getter('part_number'),
                ':make'             => getter('make'),
                ':make_other'       => getter('make_other'),
                ':interface'        => getter('interface'),
                ':form_factor'      => getter('form_factor'),
                ':capacity'         => getter('capacity'),
                ':location'         => getter('location'),
                ':date_completed'   => getter('date_completed'),
                ':recovered_percentage' => normalizePercent($_POST['recovered_percentage'] ?? ''),
                ':is_blank'         => normalizeFlag('is_blank'),
                ':can_wipe'         => normalizeFlag('can_wipe'),
                ':no_data_value'    => normalizeFlag('no_data_value'),
                ':value_estimate'   => getter('value'),
                ':age'              => getter('age'),
                ':image_data'       => getter('image_data'),
                ':drive_type'       => getter('drive_type'),
                ':id'               => (int) $_POST['id'],
            ]);
        });
        if ($notice === '') {
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query([
                'q'     => $_GET['q'] ?? '',
                'saved' => 1,
            ]));
            exit;
        }
    }
}

if (isset($_POST['admin_sql']) && trim($_POST['admin_sql']) !== '') {
    try {
        $pdo->exec($_POST['admin_sql']);
        $adminMessage = 'SQL executed.';
    } catch (PDOException $e) {
        $adminMessage = 'SQL error: ' . $e->getMessage();
    }
}

 $notice = '';
 $adminMessage = '';

$q = trim($_GET['q'] ?? '');
$typeFilter = trim($_GET['type_filter'] ?? '');
$blankFilter = $_GET['blank_filter'] ?? 'any';

$sql = 'SELECT * FROM drives';
$params = [];
$where = [];

if ($q !== '') {
    $where[] = '(serial LIKE :q OR model LIKE :q OR hostname LIKE :q OR label_numbers LIKE :q OR notes LIKE :q OR barcode LIKE :q OR condition_label LIKE :q OR drive_type LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if ($typeFilter !== '') {
    $where[] = 'drive_type = :drive_type';
    $params[':drive_type'] = $typeFilter;
}
if ($blankFilter === 'blank') {
    $where[] = 'is_blank = 1';
} elseif ($blankFilter === 'nonblank') {
    $where[] = '(is_blank = 0 OR is_blank IS NULL)';
}

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY updated_at DESC, last_seen DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$cardsHtml = renderDriveCards($rows);
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'html' => $cardsHtml,
        'count' => count($rows),
        'notice' => $notice,
    ]);
    exit;
}

function optionSelect($current, array $options) {
    $html = '';
    foreach ($options as $val => $label) {
        $sel = ((string) $current === (string) $val) ? ' selected' : '';
        $html .= '<option value="' . htmlspecialchars((string) $val) . '"' . $sel . '>' . htmlspecialchars($label) . '</option>';
    }
    return $html;
}

function jsonAttr(array $data) {
    $payload = json_encode($data, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);
    return htmlspecialchars($payload, ENT_QUOTES);
}

$typeOptions = [
    '' => 'All drive types',
    'HDD' => 'HDD',
    'SSD' => 'SSD',
    'NVMe' => 'NVMe',
    'SSHD' => 'SSHD',
    'External' => 'External',
    'Other' => 'Other',
];
$blankOptions = [
    'any' => 'Any status',
    'blank' => 'Blank drives',
    'nonblank' => 'Non-blank',
];
$driveTypeSelectOptions = [
    '' => 'Select drive type',
    'HDD' => 'HDD',
    'SSD' => 'SSD',
    'NVMe' => 'NVMe',
    'SSHD' => 'SSHD',
    'External' => 'External',
    'Other' => 'Other',
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HDD Inventory</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
<style>
body.theme-light {
  background-color: #f8fafc;
  color: #0f172a;
}
body.theme-light header {
  background-color: rgba(255,255,255,0.95);
  border-bottom: 1px solid #e2e8f0;
}
body.theme-light .view-card {
  background-color: #ffffff;
  border-color: #e2e8f0;
}
body.theme-light input,
body.theme-light select,
body.theme-light textarea {
  background-color: #f8fafc;
  color: #0f172a;
  border-color: #cbd5f5;
}
.view-card {
  width: 100%;
}
#driveContainer.view-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1rem;
}
#driveContainer.view-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
body.layout-mobile main {
  max-width: 520px;
  padding-left: 1.5rem;
  padding-right: 1.5rem;
}
body.layout-mobile header .max-w-3xl {
  max-width: 520px;
}
</style>
<header class="bg-slate-900/80 backdrop-blur sticky top-0 z-30">
  <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between">
    <div>
      <h1 class="text-lg font-semibold tracking-wide">HDD Inventory</h1>
      <p class="text-xs text-slate-400">Manual logging for client backups</p>
    </div>
  </div>
</header>
<main class="max-w-3xl mx-auto px-4 py-6 space-y-4">
  <div class="flex flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2">
        <button id="themeToggle" type="button" class="rounded-full border border-slate-800 bg-slate-900/70 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:border-cyan-400">🌙</button>
        <button type="button" class="view-toggle rounded-full border border-slate-800 bg-slate-900/70 px-3 py-2 text-xs font-semibold text-slate-200" data-view-mode="list">List view</button>
        <button type="button" class="view-toggle rounded-full border border-slate-800 bg-slate-900/70 px-3 py-2 text-xs font-semibold text-slate-200" data-view-mode="grid">Grid view</button>
        <button id="layoutToggle" type="button" class="rounded-full border border-slate-800 bg-slate-900/70 px-3 py-2 text-xs font-semibold text-slate-200">Desktop</button>
      </div>
      <button type="button" class="whitespace-nowrap rounded-full bg-slate-900/70 px-5 py-3 text-sm font-semibold text-white ring-1 ring-slate-800" onclick="openAddModal()">Add drive</button>
    </div>
    <form method="get" class="flex flex-col gap-3" id="searchForm">
      <div class="flex flex-wrap gap-2">
        <div class="flex-1 min-w-[200px]">
          <label class="text-xs uppercase tracking-wide text-slate-400">Search / scan barcode</label>
          <input autofocus id="q" type="text" name="q" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-3 text-sm text-white focus:border-cyan-400 focus:outline-none" placeholder="Scan or type barcode, serial, model, hostname, notes" value="<?= htmlspecialchars($q) ?>">
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="rounded-2xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-slate-950">Go</button>
          <?php if ($q !== '' || $typeFilter !== '' || $blankFilter !== 'any'): ?>
            <a class="rounded-2xl border border-slate-800 px-4 py-3 text-sm font-semibold text-slate-200 hover:border-cyan-400" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">Clear filters</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="flex flex-wrap gap-3">
        <div class="min-w-[150px] flex-1">
          <label class="text-xs uppercase tracking-wide text-slate-400">Drive type</label>
          <select class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" name="type_filter">
            <?= optionSelect($typeFilter, $typeOptions) ?>
          </select>
        </div>
        <div class="min-w-[150px] flex-1">
          <label class="text-xs uppercase tracking-wide text-slate-400">Blank status</label>
          <select class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" name="blank_filter">
            <?= optionSelect($blankFilter, $blankOptions) ?>
          </select>
        </div>
        <button type="button" id="viewHddBtn" class="rounded-2xl border border-slate-800 px-4 py-3 text-sm font-semibold text-slate-200">View HDD</button>
        <button type="button" id="searchNumbersBtn" class="rounded-2xl border border-slate-800 px-4 py-3 text-sm font-semibold text-slate-200">Search scanned numbers</button>
      </div>
    </form>
  </div>
  <?php if (isset($_GET['saved'])): ?>
    <div class="rounded-2xl border border-emerald-500/60 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
      Drive saved successfully.
    </div>
  <?php endif; ?>
  <?php if (!empty($notice)): ?>
    <div class="rounded-2xl border border-amber-500/60 bg-amber-500/10 px-4 py-3 text-sm text-amber-800">
      <?= htmlspecialchars($notice) ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($adminMessage)): ?>
    <div class="rounded-2xl border border-slate-600 bg-slate-900/60 px-4 py-3 text-sm text-slate-100">
      <?= htmlspecialchars($adminMessage) ?>
    </div>
  <?php endif; ?>
  <div id="resultInfo" class="text-xs text-slate-500">Showing <?= number_format(count($rows)) ?> drive(s)</div>
  <div id="driveContainer" class="view-grid">
    <?= $cardsHtml ?>
  </div>
  <section class="rounded-3xl border border-slate-200/40 bg-slate-900/60 p-4 text-sm text-slate-100">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-semibold">Admin / SQL</h3>
      <span class="text-xs text-slate-400">Use to repair schema or run quick updates.</span>
    </div>
    <form method="post" class="mt-3 space-y-3">
      <textarea name="admin_sql" rows="3" class="w-full rounded-2xl border border-slate-800 bg-slate-950/60 px-3 py-2 text-xs text-slate-100" placeholder="SQL statements, e.g. ALTER TABLE ..."></textarea>
      <button type="submit" class="rounded-2xl bg-amber-500 px-4 py-2 text-xs font-semibold text-slate-950">Execute SQL</button>
    </form>
  </section>
</main>
<div id="driveModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 px-4 py-6">
  <div class="w-full max-w-2xl rounded-3xl border border-slate-800 bg-slate-950/95 p-5 shadow-2xl shadow-slate-950">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h2 id="modalTitle" class="text-xl font-semibold">Add drive</h2>
        <p class="text-xs text-slate-400">Multi-step entry for manual HDD logging</p>
      </div>
      <button type="button" class="rounded-full border border-slate-800 bg-slate-900/60 p-2 text-sm font-semibold text-slate-200 hover:border-cyan-400" onclick="closeModal()">Close</button>
    </div>
    <div class="mt-3">
      <div class="h-1 w-full overflow-hidden rounded-full bg-slate-900">
        <div id="modalProgress" class="h-full w-0 rounded-full bg-gradient-to-r from-cyan-400 to-emerald-400 transition-all duration-300"></div>
      </div>
    </div>
    <form method="post" id="driveForm" class="mt-4 space-y-6">
      <input type="hidden" name="id" id="modalId">
      <input type="hidden" name="create" id="modalCreate" value="">
      <input type="hidden" name="image_data" id="modalImageData">
      <div class="space-y-5">
        <section data-modal-step class="modal-step hidden space-y-4">
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Scan code</label>
              <input name="scan_code" id="modalScanCode" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Scan code">
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Serial</label>
              <input name="serial" id="modalSerial" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Serial number">
            </div>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Part number</label>
              <input name="part_number" id="modalPart" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Part number">
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Make</label>
              <select name="make" id="modalMake" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <option value="">Select</option>
                <option value="Seagate">Seagate</option>
                <option value="Western Digital">Western Digital</option>
                <option value="Toshiba">Toshiba</option>
                <option value="Hitachi">Hitachi</option>
                <option value="Samsung">Samsung</option>
                <option value="Crucial">Crucial</option>
                <option value="HGST">HGST</option>
                <option value="Fujitsu">Fujitsu</option>
                <option value="Maxtor">Maxtor</option>
                <option value="IBM">IBM</option>
                <option value="Other">Other</option>
              </select>
              <div id="modalMakeOtherGroup" class="mt-2 hidden">
                <label class="text-xs uppercase tracking-wide text-slate-400">Other make</label>
                <input name="make_other" id="modalMakeOther" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Specify make">
              </div>
            </div>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Model</label>
              <input name="model" id="modalModel" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Model">
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Client / Host</label>
              <input name="hostname" id="modalHostname" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Client name or tag">
            </div>
          </div>
          <div class="space-y-2">
            <label class="text-xs uppercase tracking-wide text-slate-400">Drive type</label>
            <select name="drive_type" id="modalDriveType" class="w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
              <?= optionSelect('', $driveTypeSelectOptions) ?>
            </select>
          </div>
        </section>
        <section data-modal-step class="modal-step hidden space-y-4">
          <div>
            <label class="text-xs uppercase tracking-wide text-slate-400">Barcode(s)</label>
            <textarea name="barcode" id="modalBarcode" rows="2" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Scan or paste codes, one per line"></textarea>
          </div>
          <div>
            <label class="text-xs uppercase tracking-wide text-slate-400">Label numbers</label>
            <textarea name="label_numbers" id="modalLabels" rows="2" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Other identifiers"></textarea>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Interface</label>
              <select name="interface" id="modalInterface" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <option value="">Select interface</option>
                <option value="SATA">SATA</option>
                <option value="SAS">SAS</option>
                <option value="USB">USB</option>
                <option value="NVMe">NVMe</option>
                <option value="Thunderbolt">Thunderbolt</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Form factor</label>
              <select name="form_factor" id="modalFormFactor" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <option value="">Select form factor</option>
                <option value="2.5&quot;">2.5&quot;</option>
                <option value="3.5&quot;">3.5&quot;</option>
                <option value="M.2">M.2</option>
                <option value="U.2">U.2</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="sm:col-span-2">
              <label class="text-xs uppercase tracking-wide text-slate-400">Capacity</label>
              <select name="capacity" id="modalCapacity" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <option value="">Choose capacity</option>
                <option value="128GB">128 GB</option>
                <option value="256GB">256 GB</option>
                <option value="512GB">512 GB</option>
                <option value="1TB">1 TB</option>
                <option value="2TB">2 TB</option>
                <option value="4TB">4 TB</option>
                <option value="8TB">8 TB</option>
                <option value="Other">Other</option>
              </select>
            </div>
          </div>
          <div class="space-y-2">
            <label class="text-xs uppercase tracking-wide text-slate-400">Drive image</label>
            <input type="file" id="modalImage" accept="image/*" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
            <div class="mt-2 flex items-center gap-2">
              <img id="modalImagePreview" class="hidden h-20 w-20 rounded-2xl border border-slate-800 object-cover" alt="Preview">
              <button type="button" id="modalClearImage" class="hidden rounded-2xl border border-slate-800 px-3 py-2 text-xs font-semibold text-slate-200">Remove image</button>
            </div>
          </div>
          </section>
        <section data-modal-step class="modal-step hidden space-y-4">
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Condition</label>
              <select name="condition_label" id="modalCondition" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <?= optionSelect('', ['' => 'Choose', 'Working' => 'Working', 'Good' => 'Good', 'Clone OK' => 'Clone OK', 'Needs clone' => 'Needs clone', 'Bad sectors' => 'Bad sectors', 'Dead' => 'Dead', 'Uncertain' => 'Uncertain']) ?>
              </select>
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Location</label>
              <input name="location" id="modalLocation" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Desk, shelf, etc.">
            </div>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Functioning</label>
              <select name="functioning" id="modalFunctioning" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <?= optionSelect(null, ['' => 'Unknown', 'yes' => 'Yes', 'no' => 'No']) ?>
              </select>
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Data present</label>
              <select name="data_present" id="modalData" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
                <?= optionSelect(null, ['' => 'Unknown', 'yes' => 'Yes', 'no' => 'No']) ?>
              </select>
            </div>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Size (GB)</label>
              <input name="size_gb" id="modalSize" type="number" step="0.01" min="0" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Optional">
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Date completed</label>
              <input name="date_completed" id="modalDate" type="date" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
            </div>
          </div>
          <div>
            <label class="text-xs uppercase tracking-wide text-slate-400">Recovered percentage</label>
            <select name="recovered_percentage" id="modalRecovered" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white">
              <?php for ($i = 0; $i <= 100; $i += 10): ?>
                <option value="<?= $i ?>"><?= $i ?>%</option>
              <?php endfor; ?>
            </select>
          </div>
        </section>
        <section data-modal-step class="modal-step hidden space-y-4">
          <div>
            <label class="text-xs uppercase tracking-wide text-slate-400">Technician notes</label>
            <textarea name="notes" id="modalNotes" rows="3" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Details, steps, issues"></textarea>
          </div>
          <div class="flex flex-wrap gap-4 text-sm text-slate-200">
            <label class="flex items-center gap-2 text-xs uppercase tracking-wide text-slate-400">
              <input class="h-4 w-4 rounded border-slate-600 bg-slate-900" type="checkbox" name="is_blank">
              Blank
            </label>
            <label class="flex items-center gap-2 text-xs uppercase tracking-wide text-slate-400">
              <input class="h-4 w-4 rounded border-slate-600 bg-slate-900" type="checkbox" name="can_wipe">
              Can wipe
            </label>
            <label class="flex items-center gap-2 text-xs uppercase tracking-wide text-slate-400">
              <input class="h-4 w-4 rounded border-slate-600 bg-slate-900" type="checkbox" name="no_data_value">
              No data value
            </label>
          </div>
          <div class="grid gap-3 sm:grid-cols-2">
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Value</label>
              <input name="value" id="modalValue" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Estimate">
            </div>
            <div>
              <label class="text-xs uppercase tracking-wide text-slate-400">Age</label>
              <input name="age" id="modalAge" type="text" class="mt-1 w-full rounded-2xl border border-slate-800 bg-slate-900/70 px-3 py-2 text-sm text-white" placeholder="Years / months">
            </div>
          </div>
        </section>
      </div>
      <div class="mt-2 flex flex-wrap gap-3 justify-end">
        <button type="button" id="modalPrev" class="hidden rounded-2xl border border-slate-800 px-4 py-3 text-sm font-semibold text-slate-200">Previous</button>
        <button type="button" id="modalNext" class="rounded-2xl border border-cyan-500 bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-200 hover:bg-cyan-500/20">Next</button>
        <button type="submit" id="modalSubmit" class="hidden rounded-2xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950">Save drive</button>
      </div>
    </form>
  </div>
</div>
<script>
const modal = document.getElementById('driveModal');
const driveForm = document.getElementById('driveForm');
const modalTitle = document.getElementById('modalTitle');
const modalSubmit = document.getElementById('modalSubmit');
const modalId = document.getElementById('modalId');
const modalCreate = document.getElementById('modalCreate');
const modalPrev = document.getElementById('modalPrev');
const modalNext = document.getElementById('modalNext');
const modalProgress = document.getElementById('modalProgress');
const modalSteps = driveForm.querySelectorAll('[data-modal-step]');
const modalMake = driveForm.querySelector('[name=make]');
const modalMakeOtherGroup = document.getElementById('modalMakeOtherGroup');
const modalMakeOther = driveForm.querySelector('[name=make_other]');
const modalDriveType = driveForm.querySelector('[name=drive_type]');
const modalImageInput = document.getElementById('modalImage');
const modalImagePreview = document.getElementById('modalImagePreview');
const modalImageData = document.getElementById('modalImageData');
const modalClearImage = document.getElementById('modalClearImage');
const viewButtons = document.querySelectorAll('.view-toggle');
const driveContainer = document.getElementById('driveContainer');
const themeToggle = document.getElementById('themeToggle');
const layoutToggle = document.getElementById('layoutToggle');
let modalStepIndex = 0;

function updateModalStep() {
    modalSteps.forEach((step, idx) => step.classList.toggle('hidden', idx !== modalStepIndex));
    modalPrev.classList.toggle('hidden', modalStepIndex === 0);
    modalNext.classList.toggle('hidden', modalStepIndex === modalSteps.length - 1);
    modalSubmit.classList.toggle('hidden', modalStepIndex !== modalSteps.length - 1);
    const progress = ((modalStepIndex + 1) / modalSteps.length) * 100;
    modalProgress.style.width = `${progress}%`;
}

function updateImagePreview(value) {
    if (!modalImagePreview) return;
    if (!value) {
        modalImagePreview.classList.add('hidden');
        modalImagePreview.removeAttribute('src');
        if (modalClearImage) {
            modalClearImage.classList.add('hidden');
        }
        return;
    }
    modalImagePreview.src = value;
    modalImagePreview.classList.remove('hidden');
    if (modalClearImage) {
        modalClearImage.classList.remove('hidden');
    }
}

modalNext.addEventListener('click', () => {
    if (modalStepIndex < modalSteps.length - 1) {
        modalStepIndex++;
        updateModalStep();
    }
});

modalPrev.addEventListener('click', () => {
    if (modalStepIndex > 0) {
        modalStepIndex--;
        updateModalStep();
    }
});

function toggleMakeOtherField() {
    if (!modalMake) return;
    if (modalMake.value === 'Other') {
        modalMakeOtherGroup.classList.remove('hidden');
    } else {
        modalMakeOtherGroup.classList.add('hidden');
        if (modalMakeOther) {
            modalMakeOther.value = '';
        }
    }
}

if (modalMake) {
    modalMake.addEventListener('change', toggleMakeOtherField);
}

modalImageInput?.addEventListener('change', () => {
    const file = modalImageInput.files?.[0];
    if (!file) {
        modalImageData.value = '';
        updateImagePreview('');
        return;
    }
    const reader = new FileReader();
    reader.onload = (event) => {
        const value = event.target.result;
        modalImageData.value = value;
        updateImagePreview(value);
    };
    reader.readAsDataURL(file);
});

modalClearImage?.addEventListener('click', () => {
    modalImageInput.value = '';
    modalImageData.value = '';
    updateImagePreview('');
});

function openAddModal() {
    driveForm.reset();
    modalTitle.textContent = 'Add drive';
    modalSubmit.textContent = 'Add drive';
    modalId.value = '';
    modalCreate.value = '1';
    modalStepIndex = 0;
    updateModalStep();
    toggleMakeOtherField();
    if (modalDriveType) {
        modalDriveType.value = '';
    }
    modalImageData.value = '';
    modalImageInput.value = '';
    updateImagePreview('');
    modal.classList.remove('hidden');
}

function openEditModal(button) {
    const data = JSON.parse(button.getAttribute('data-drive'));
    modalTitle.textContent = 'Edit drive';
    modalSubmit.textContent = 'Save changes';
    modalId.value = data.id;
    modalCreate.value = '';
    [
        ['scan_code', data.scan_code],
        ['serial', data.serial],
        ['part_number', data.part_number],
        ['model', data.model],
        ['hostname', data.hostname],
        ['barcode', data.barcode],
        ['label_numbers', data.label_numbers],
        ['notes', data.notes],
        ['size_gb', data.size_gb],
        ['interface', data.interface],
        ['form_factor', data.form_factor],
        ['capacity', data.capacity],
        ['location', data.location],
        ['date_completed', data.date_completed],
        ['recovered_percentage', data.recovered_percentage],
        ['value', data.value_estimate],
        ['age', data.age],
        ['drive_type', data.drive_type],
    ].forEach(([name, value]) => {
        const el = driveForm.querySelector(`[name="${name}"]`);
        if (!el) return;
        el.value = value ?? '';
    });
    if (modalMake) {
        modalMake.value = data.make ?? '';
    }
    if (modalMakeOther) {
        modalMakeOther.value = data.make_other ?? '';
    }
    toggleMakeOtherField();
    driveForm.querySelector('[name="condition_label"]').value = data.condition_label ?? '';
    driveForm.querySelector('[name="functioning"]').value = data.functioning === 1 ? 'yes' : data.functioning === 0 ? 'no' : '';
    driveForm.querySelector('[name="data_present"]').value = data.data_present === 1 ? 'yes' : data.data_present === 0 ? 'no' : '';
    driveForm.querySelector('[name="is_blank"]').checked = data.is_blank === 1;
    driveForm.querySelector('[name="can_wipe"]').checked = data.can_wipe === 1;
    driveForm.querySelector('[name="no_data_value"]').checked = data.no_data_value === 1;
    modalImageData.value = data.image_data ?? '';
    modalImageInput.value = '';
    updateImagePreview(data.image_data ?? '');
    modalStepIndex = 0;
    updateModalStep();
    modal.classList.remove('hidden');
}

function closeModal() {
    modal.classList.add('hidden');
}

window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeModal();
    }
});

modal.addEventListener('click', (event) => {
    if (event.target === modal) {
        closeModal();
    }
});

function setViewMode(mode) {
    if (!driveContainer) return;
    driveContainer.classList.toggle('view-grid', mode === 'grid');
    driveContainer.classList.toggle('view-list', mode === 'list');
    viewButtons.forEach(btn => btn.classList.toggle('border-cyan-400 text-cyan-200', btn.dataset.viewMode === mode));
    localStorage.setItem('hddViewMode', mode);
}

viewButtons.forEach(btn => btn.addEventListener('click', () => setViewMode(btn.dataset.viewMode)));

function setTheme(mode) {
    document.body.classList.toggle('theme-light', mode === 'light');
    if (themeToggle) {
        themeToggle.textContent = mode === 'light' ? '☀️' : '🌙';
    }
    localStorage.setItem('hddTheme', mode);
}

themeToggle?.addEventListener('click', () => {
    const nextMode = document.body.classList.contains('theme-light') ? 'dark' : 'light';
    setTheme(nextMode);
});

function setLayout(mode) {
    document.body.classList.toggle('layout-mobile', mode === 'mobile');
    if (layoutToggle) {
        layoutToggle.textContent = mode === 'mobile' ? 'Mobile' : 'Desktop';
    }
    localStorage.setItem('hddLayout', mode);
}

layoutToggle?.addEventListener('click', () => {
    const nextMode = document.body.classList.contains('layout-mobile') ? 'desktop' : 'mobile';
    setLayout(nextMode);
});

setViewMode(localStorage.getItem('hddViewMode') || 'grid');
const storedTheme = localStorage.getItem('hddTheme');
setTheme(storedTheme === 'dark' ? 'dark' : 'light');
setLayout(localStorage.getItem('hddLayout') === 'mobile' ? 'mobile' : 'desktop');
const searchForm = document.getElementById('searchForm');
const searchInput = document.getElementById('q');
const resultInfo = document.getElementById('resultInfo');
const viewHddBtn = document.getElementById('viewHddBtn');
const searchNumbersBtn = document.getElementById('searchNumbersBtn');

let searchTimeout;
const debounceSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => refreshResults(), 350);
};

async function refreshResults() {
    if (!searchForm || !driveContainer) return;
    const params = new URLSearchParams(new FormData(searchForm));
    params.set('ajax', '1');
    const response = await fetch('index.php?' + params);
    if (!response.ok) return;
    const data = await response.json();
    driveContainer.innerHTML = data.html;
    if (resultInfo) {
        resultInfo.textContent = `Showing ${data.count} drive(s)`;
    }
}

searchForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    refreshResults();
});

searchInput?.addEventListener('input', debounceSearch);
searchForm?.querySelectorAll('select').forEach(el => {
    el.addEventListener('change', refreshResults);
});

viewHddBtn?.addEventListener('click', () => {
    const serial = prompt('Enter the serial/scan code to view');
    if (serial) {
        searchInput.value = serial;
        refreshResults();
    }
});

searchNumbersBtn?.addEventListener('click', () => {
    const numbers = prompt('Enter label or barcode numbers to search');
    if (numbers) {
        searchInput.value = numbers;
        refreshResults();
    }
});

updateModalStep();
</script>
</body>
</html>
