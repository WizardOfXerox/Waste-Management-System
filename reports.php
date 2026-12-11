<?php
require_once 'config.php';

$period = $_GET['period'] ?? 'daily';
$intervalSql = match ($period) {
    'weekly'  => 'INTERVAL 7 DAY',
    'monthly' => 'INTERVAL 30 DAY',
    default   => 'INTERVAL 1 DAY',
};
$periodLabel = match ($period) {
    'weekly'  => 'Weekly Report (Last 7 Days)',
    'monthly' => 'Monthly Report (Last 30 Days)',
    default   => 'Daily Report (Last 24 Hours)',
};

$summaryStmt = $pdo->query("
    SELECT
        wb.bin_code,
        wb.location,
        COUNT(DISTINCT sr.reading_id) AS reading_count,
        ROUND(AVG(sr.fill_percent), 1) AS avg_fill_pct,
        ROUND(MAX(sr.fill_percent), 1) AS peak_fill_pct,
        COALESCE((
            SELECT SUM(wr.weight_added_kg)
            FROM waste_records wr
            WHERE wr.bin_id = wb.bin_id AND wr.event_type = 'deposit' AND wr.detected_at >= DATE_SUB(NOW(), {$intervalSql})
        ), 0) AS total_deposited_kg,
        COALESCE((
            SELECT SUM(cl.weight_collected_kg)
            FROM collection_logs cl
            WHERE cl.bin_id = wb.bin_id AND cl.collected_at >= DATE_SUB(NOW(), {$intervalSql})
        ), 0) AS total_collected_kg,
        (
            SELECT COUNT(*)
            FROM collection_logs cl2
            WHERE cl2.bin_id = wb.bin_id AND cl2.collected_at >= DATE_SUB(NOW(), {$intervalSql})
        ) AS pickup_count
    FROM waste_bins wb
    LEFT JOIN sensor_readings sr
        ON sr.bin_id = wb.bin_id AND sr.recorded_at >= DATE_SUB(NOW(), {$intervalSql})
    GROUP BY wb.bin_id, wb.bin_code, wb.location
    ORDER BY wb.bin_code ASC
");
$rows = $summaryStmt->fetchAll();

// Optional CSV download
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=swms_{$period}_report_" . date('Ymd') . ".csv");
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Bin Code', 'Location', 'Readings', 'Avg Fill (%)', 'Peak Fill (%)', 'Deposited (kg)', 'Collected (kg)', 'Pickups']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['bin_code'], $r['location'], $r['reading_count'],
            $r['avg_fill_pct'] ?? 0, $r['peak_fill_pct'] ?? 0,
            $r['total_deposited_kg'], $r['total_collected_kg'], $r['pickup_count']
        ]);
    }
    fclose($out);
    exit;
}

ob_start();
?>
<div class="card card-clean p-4 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div class="btn-group" role="group">
      <i class="bi bi-clock-history icon-right ms-1"></i>
      <a href="?period=daily" class="btn btn-<?= $period === 'daily' ? 'primary' : 'outline-primary' ?>"></i>Daily</a>
      <a href="?period=weekly" class="btn btn-<?= $period === 'weekly' ? 'primary' : 'outline-primary' ?>"></i>Weekly</a>
      <a href="?period=monthly" class="btn btn-<?= $period === 'monthly' ? 'primary' : 'outline-primary' ?>"></i>Monthly</a>
    </div>
    <div class="d-flex gap-2">
      <a href="?period=<?= e($period) ?>&export=csv" class="btn btn-outline-success btn-sm">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
      </a>
      <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-printer"></i> Print Report
      </button>
    </div>
  </div>

  <h5 class="fw-bold mb-1"><?= e($periodLabel) ?></h5>
  <p class="text-muted small mb-4">Generated on <?= date('F d, Y h:i A') ?></p>

  <div class="table-responsive">
    <table class="table table-bordered table-striped lms-table align-middle">
      <thead class="table-light">
        <tr>
          <th>Bin Code</th>
          <th>Location</th>
          <th>Sensor Packets</th>
          <th>Avg Fill %</th>
          <th>Peak Fill %</th>
          <th>Waste Deposited (kg)</th>
          <th>Waste Collected (kg)</th>
          <th>Completed Pickups</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $sumDep = 0.0;
          $sumCol = 0.0;
          $sumPickups = 0;
        ?>
        <?php foreach ($rows as $r): ?>
          <?php
            $sumDep += (float)$r['total_deposited_kg'];
            $sumCol += (float)$r['total_collected_kg'];
            $sumPickups += (int)$r['pickup_count'];
          ?>
          <tr>
            <td class="h6"><?= e($r['bin_code']) ?></td>
            <td><?= e($r['location'] ?: '-') ?></td>
            <td><?= (int)$r['reading_count'] ?></td>
            <td><?= $r['avg_fill_pct'] !== null ? e($r['avg_fill_pct']) . '%' : 'N/A' ?></td>
            <td><?= $r['peak_fill_pct'] !== null ? e($r['peak_fill_pct']) . '%' : 'N/A' ?></td>
            <td><?= number_format((float)$r['total_deposited_kg'], 3) ?> kg</td>
            <td class="h6 text-success"><?= number_format((float)$r['total_collected_kg'], 3) ?> kg</td>
            <td><?= (int)$r['pickup_count'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot class="table-light fw-bold">
        <tr>
          <td colspan="5" class="text-end">Total Across All Bins:</td>
          <td><?= number_format($sumDep, 3) ?> kg</td>
          <td class="text-success"><?= number_format($sumCol, 3) ?> kg</td>
          <td><?= $sumPickups ?></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
$pageTitle = 'Smart Waste Management Reports';
$activePage = 'reports';
require 'layout.php';