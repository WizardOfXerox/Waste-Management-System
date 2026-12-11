<?php
require_once 'config.php';

$sql = "
    SELECT wb.bin_id, wb.bin_code, wb.location, sr.reading_id, sr.recorded_at,
           sr.distance_cm, sr.fill_percent, sr.weight_kg, sr.ir_detected,
           sr.bin_status, sr.led_on, sr.buzzer_on, sr.lcd_message
    FROM waste_bins wb
    LEFT JOIN sensor_readings sr ON sr.reading_id = (
        SELECT s2.reading_id FROM sensor_readings s2 WHERE s2.bin_id = wb.bin_id ORDER BY s2.reading_id DESC LIMIT 1
    )
    WHERE wb.is_active = 1
    ORDER BY wb.bin_code ASC
";

if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'time' => date('h:i:s A'), 'bins' => $pdo->query($sql)->fetchAll()]);
    exit;
}

$bins = $pdo->query($sql)->fetchAll();
$recentReadings = $pdo->query("
    SELECT sr.*, wb.bin_code
    FROM sensor_readings sr
    JOIN waste_bins wb ON wb.bin_id = sr.bin_id
    ORDER BY sr.reading_id DESC LIMIT 15
")->fetchAll();

ob_start();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <span class="text-muted small">Live telemetry auto-updates every 5 seconds from ESP32 POST requests.</span>
  <span class="badge bg-info text-dark" id="sync-time">Last Sync: <?= date('h:i:s A') ?></span>
</div>

<div class="row g-4 mb-4" id="live-bins">
  <?php foreach ($bins as $bin): ?>
    <?php
      $fill = (float)($bin['fill_percent'] ?? 0);
      $barClass = $fill >= 90 ? 'bg-danger' : ($fill >= 70 ? 'bg-warning' : 'bg-success');
    ?>
    <div class="col-12 col-lg-6">
      <div class="card card-clean h-100">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
          <div>
            <h5 class="mb-0 fw-bold"><i class="bi bi-trash-fill me-2 fs-4"></i><?= e($bin['bin_code']) ?></h5>
            <small class="text-muted"><?= e($bin['location'] ?: 'Assigned Station') ?></small>
          </div>
          <?= statusBadge($bin['bin_status'] ?? null) ?>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-1 fw-semibold">
            <span class="h6"><i class="bi bi-bar-chart-steps me-2"></i>Fill Percentage</span>
            <span class="h6"><?= number_format($fill, 1) ?>%</span>
          </div>
          <div class="progress mb-3" style="height: 40px;">
            <div class="progress-bar <?= $barClass ?>" style="width: <?= min(100, max(0, $fill)) ?>%;"><?= number_format($fill, 0) ?>%</div>
          </div>
          <div class="row text-center g-2 mb-3">
            <div class="col-6 bg-light rounded p-3">
              <i class="fa-solid fa-weight-scale fs-4 mb-3"></i>
              <div class="small text-muted">Load Cell Weight</div>
              <div class="fs-4 fw-bold"><?= $bin['weight_kg'] !== null ? number_format((float)$bin['weight_kg'], 2) . ' kg' : 'N/A' ?></div>
              <small class="text-muted">Ultrasonic: <?= $bin['distance_cm'] !== null ? number_format((float)$bin['distance_cm'], 1) . ' cm' : 'N/A' ?></small>
            </div>
            <div class="col-6 bg-light rounded p-3">
              <i class="bi bi-broadcast-pin fs-4 text-primary mb-3  "></i>
              <div class="small text-muted">IR & Indicators</div>
              <div class="mt-1">
                <span class="badge <?= (int)($bin['ir_detected'] ?? 0) === 1 ? 'bg-primary' : 'bg-secondary' ?>">
                  IR: <?= (int)($bin['ir_detected'] ?? 0) === 1 ? 'DETECTED' : 'CLEAR' ?>
                </span>
              </div>
              <small class="text-muted d-block mt-1">
                LED: <?= (int)($bin['led_on'] ?? 0) === 1 ? 'ON' : 'OFF' ?> | Buzzer: <?= (int)($bin['buzzer_on'] ?? 0) === 1 ? 'ON' : 'OFF' ?>
              </small>
            </div>
          </div>
          <div class="lcd-screen"><?= e($bin['lcd_message'] ?: 'No LCD message') ?></div>
        </div>
        <div class="card-footer bg-white small text-muted">Recorded at: <?= e($bin['recorded_at'] ?: 'Never') ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card card-clean p-4">
  <h5 class="fw-bold mb-3"><i class="bi bi-broadcast-pin fs-4 me-3"></i>Raw Sensor Readings</h5>
  <div class="table-responsive">
    <table class="table table-sm table-hover lms-table align-middle">
      <thead class="table-light">
        <tr>
          <th>Bin</th>
          <th>Time</th>
          <th>Dist (cm)</th>
          <th>Fill %</th>
          <th>Weight (kg)</th>
          <th>IR</th>
          <th>Status</th>
          <th>LCD Message</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentReadings as $r): ?>
          <tr>
            <td class="fw-bold"><?= e($r['bin_code']) ?></td>
            <td class="small"><?= e($r['recorded_at']) ?></td>
            <td><?= e($r['distance_cm'] ?? '-') ?></td>
            <td><?= e($r['fill_percent'] ?? '-') ?>%</td>
            <td><?= e($r['weight_kg'] ?? '-') ?></td>
            <td><?= (int)$r['ir_detected'] === 1 ? 'Yes' : 'No' ?></td>
            <td><?= statusBadge($r['bin_status']) ?></td>
            <td class="small font-monospace"><?= e($r['lcd_message']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
setInterval(async () => {
  const res = await fetch('monitoring.php?ajax=1', { cache: 'no-store' });
  const data = await res.json();
  if (!data.ok) return;
  document.getElementById('sync-time').textContent = 'Last Sync: ' + data.time;
  const container = document.getElementById('live-bins');
  container.innerHTML = data.bins.map(bin => {
    const fill = parseFloat(bin.fill_percent ?? 0);
    const barClass = fill >= 90 ? 'bg-danger' : (fill >= 70 ? 'bg-warning' : 'bg-success');
    const badgeMap = { full: 'bg-danger|FULL', near_full: 'bg-warning text-dark|NEARLY FULL', error: 'bg-dark|SENSOR ERROR', normal: 'bg-success|AVAILABLE' };
    const [bCls, bTxt] = (badgeMap[bin.bin_status] || 'bg-secondary|NO DATA').split('|');
    return `
      <div class="col-12 col-lg-6">
        <div class="card card-clean h-100">
          <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div><h5 class="mb-0 fw-bold">${bin.bin_code}</h5><small class="text-muted">${bin.location || 'Assigned Station'}</small></div>
            <span class="badge-status bg-mut ${bCls}">${bTxt}</span>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-1 fw-semibold"><span>Fill Percentage</span><span>${fill.toFixed(1)}%</span></div>
            <div class="progress mb-3" style="height: 40px;"><div class="progress-bar ${barClass}" style="width: ${Math.min(100, Math.max(0, fill))}%;">${Math.round(fill)}%</div></div>
            <div class="row text-center g-2 mb-3">
              <div class="col-6 bg-light rounded p-3">
                <div class="small text-muted">Load Cell Weight</div>
                <div class="fs-4 fw-bold">${bin.weight_kg !== null ? parseFloat(bin.weight_kg).toFixed(2) + ' kg' : 'N/A'}</div>
                <small class="text-muted">Ultrasonic: ${bin.distance_cm !== null ? parseFloat(bin.distance_cm).toFixed(1) + ' cm' : 'N/A'}</small>
              </div>
              <div class="col-6 bg-light rounded p-3">
                <div class="small text-muted">IR & Indicators</div>
                <div class="mt-1"><span class="badge-status ${Number(bin.ir_detected) === 1 ? 'bg-primary' : 'bg-secondary'}">IR: ${Number(bin.ir_detected) === 1 ? 'DETECTED' : 'CLEAR'}</span></div>
                <small class="text-muted d-block mt-1">LED: ${Number(bin.led_on) === 1 ? 'ON' : 'OFF'} | Buzzer: ${Number(bin.buzzer_on) === 1 ? 'ON' : 'OFF'}</small>
              </div>
            </div>
            <div class="lcd-screen">${bin.lcd_message || 'No LCD message'}</div>
          </div>
          <div class="card-footer bg-warning small text-muted p-2">
          <span class="fw-bold mx-3"><i class="bi bi-exclamation-circle-fill fs-5 me-2"></i>Recorded at: </span>  ${bin.recorded_at || 'Never'}</div>
        </div>
      </div>`;
  }).join('');
}, 5000);
</script>
<?php
$content = ob_get_clean();
$pageTitle = 'Waste Level Monitoring';
$activePage = 'monitoring';
require 'layout.php';