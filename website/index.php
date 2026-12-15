<?php
declare(strict_types=1);
$configPath = dirname(__DIR__) . '/config.local.php';
$measurements = [];
$loadError = false;
if (is_file($configPath)) {
    try {
        $config = require $configPath;
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $db = new mysqli($config['db_host'], $config['db_user'], $config['db_password'], $config['db_name']);
        $db->set_charset('utf8mb4');
        $result = $db->query('SELECT value, measured_at FROM measurements ORDER BY id DESC LIMIT 25');
        $measurements = $result->fetch_all(MYSQLI_ASSOC);
    } catch (Throwable $error) {
        error_log('measurement page load failed: ' . $error->getMessage());
        $loadError = true;
    }
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function waterStatus(int $value): string {
    if ($value < 5) return 'AIR MINUM*';
    if ($value <= 25) return 'AIR BERSIH';
    return 'AIR KERUH';
}
$latest = $measurements[0] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Monitoring Kekeruhan Air — Demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>body{min-height:100vh;background:linear-gradient(140deg,#dff5ff,#effaf5);color:#17324d}.hero{padding:2rem 1rem;background:linear-gradient(120deg,#075985,#0f766e);color:#fff}.card{border:0;box-shadow:0 10px 28px #0f3b5718}.reading{font-size:clamp(2.5rem,8vw,5rem);font-weight:750;color:#0e7490}.table-wrap{max-height:60vh;overflow:auto}.notice{font-size:.88rem}</style>
</head>
<body>
<header class="hero text-center"><h1>Monitoring Kekeruhan Air</h1><p class="mb-0">Proyek IoT edukasional · demo lokal dengan data sintetis</p></header>
<main class="container py-4">
  <div class="alert alert-warning notice"><strong>Catatan:</strong> angka demo bukan nilai NTU terkalibrasi dan status bukan penilaian keamanan air minum. Ambang adalah contoh.</div>
  <?php if ($loadError): ?><div class="alert alert-danger">Data belum dapat dimuat. Periksa konfigurasi database lokal.</div><?php endif; ?>
  <section class="card mb-4"><div class="card-body text-center py-4"><h2 class="h5">Pembacaan terbaru</h2>
    <?php if ($latest): ?><div class="reading"><?= e((string)$latest['value']) ?></div><p class="h5"><?= e(waterStatus((int)$latest['value'])) ?></p><p class="text-secondary mb-0"><?= e((string)$latest['measured_at']) ?></p>
    <?php else: ?><p class="text-secondary mb-0">Belum ada pengukuran tersimpan.</p><?php endif; ?>
  </div></section>
  <section class="card"><div class="card-body"><h2 class="h5">Riwayat pengukuran</h2><div class="table-wrap"><table class="table table-striped align-middle"><thead><tr><th>#</th><th>Waktu server</th><th>Nilai demo</th><th>Status demo</th></tr></thead><tbody>
  <?php foreach ($measurements as $index => $row): ?><tr><th><?= $index + 1 ?></th><td><?= e((string)$row['measured_at']) ?></td><td><?= e((string)$row['value']) ?></td><td><?= e(waterStatus((int)$row['value'])) ?></td></tr><?php endforeach; ?>
  <?php if (!$measurements): ?><tr><td colspan="4" class="text-secondary">Belum ada data.</td></tr><?php endif; ?>
  </tbody></table></div></div></section>
  <p class="notice text-secondary mt-3">*Label AIR MINUM hanya label demonstrasi, bukan jaminan layak minum.</p>
</main></body></html>
