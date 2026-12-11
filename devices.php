<?php
require_once 'config.php';

$devices = $pdo->query("
    SELECT wb.bin_id, wb.bin_code, wb.location, wb.is_active,
           sr.recorded_at, sr.distance_cm, sr.weight_kg, sr.ir_detected,
           sr.bin_status, sr.led_on, sr.buzzer_on,
           TIMESTAMPDIFF(SECOND, sr.recorded_at, NOW()) AS seconds_ago
    FROM waste_bins wb
    LEFT JOIN sensor_readings sr ON sr.reading_id = (
        SELECT s2.reading_id FROM sensor_readings s2 WHERE s2.bin_id = wb.bin_id ORDER BY s2.reading_id DESC LIMIT 1
    )
    ORDER BY wb.bin_code ASC
")->fetchAll();

ob_start();
?>
<div class="row g-4">
  <?php foreach ($devices as $d): ?>
    <?php
      $sec = $d['seconds_ago'];
      $isOnline = ($sec !== null && (int)$sec <= 30);
      $usOk = ($d['distance_cm'] !== null && $d['bin_status'] !== 'error');
      $hxOk = ($d['weight_kg'] !== null);
      $irOk = ($d['ir_detected'] !== null);
    ?>
    <div class="col-12 col-lg-6">
      <div class="card card-clean">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <div>
            <h5 class="mb-0 fw-bold"><i class="bi bi-broadcast-pin me-2"></i> ESP32 Node — <?= e($d['bin_code']) ?></h5>
            <small class="text-muted"><?= e($d['location'] ?: 'Local LAN Node') ?></small>
          </div>
          <?php if ($isOnline): ?>
            <span class="badge-status badge-low fs-6"><i class="bi bi-wifi"></i> ONLINE (<?= (int)$sec ?>s ago)</span>
          <?php else: ?>
            <span class="badge-status badge-full fs-6"><i class="bi bi-wifi-off"></i> OFFLINE</span>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <table class="table table-striped lms-table align-middle mb-0 table-responsive">
            <thead>
              <tr>
                <th>Hardware Component</th>
                <th>State</th>
                <th>Latest Value</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="h6">HC-SR04 Ultrasonic</td>
                <td><?= $usOk ? '<span class="badge-status badge-low">OK</span>' : '<span class="badge-status badge-full">ERROR / NO ECHO</span>' ?></td>
                <td><?= $d['distance_cm'] !== null ? number_format((float)$d['distance_cm'], 2) . ' cm' : '---' ?></td>
              </tr>
              <tr>
                <td class="h6">HX711 + 20kg Load Cell</td>
                <td><?= $hxOk ? '<span class="badge-status badge-low">OK</span>' : '<span class="badge-status badge-nearly">DISCONNECTED</span>' ?></td>
                <td><?= $d['weight_kg'] !== null ? number_format((float)$d['weight_kg'], 3) . ' kg' : 'N/A' ?></td>
              </tr>
              <tr>
                <td class="h6">FC-51 IR Deposit Sensor</td>
                <td><?= $irOk ? '<span class="badge-status badge-low">ACTIVE</span>' : '<span class="badge-status badge-mut">N/A</span>' ?></td>
                <td><?= (int)($d['ir_detected'] ?? 0) === 1 ? 'Triggered' : 'Idle / Clear' ?></td>
              </tr>
              <tr>
                <td class="h6">KY-016 RGB LED Indicator</td>
                <td><?= (int)($d['led_on'] ?? 0) === 1 ? '<span class="badge-status bg-info">ILLUMINATED</span>' : '<span class="badge-status badge-mut">OFF</span>' ?></td>
                <td>Status: <?= strtoupper(e($d['bin_status'] ?? 'unknown')) ?></td>
              </tr>
              <tr>
                <td class="h6">Piezo / Active Buzzer</td>
                <td><?= (int)($d['buzzer_on'] ?? 0) === 1 ? '<span class="badge-status badge-full">SOUNDING</span>' : '<span class="badge-status badge-mut">SILENT</span>' ?></td>
                <td><?= (int)($d['buzzer_on'] ?? 0) === 1 ? 'Alert Active' : 'Standby' ?></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer bg-warning p-2 small text-muted">
          <span class="fw-bold mx-3"><i class="bi bi-exclamation-circle-fill fs-5 me-2"></i>Last Heartbeat Packet: </span> <?= e($d['recorded_at'] ?: 'No packets received yet') ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
$pageTitle = 'Sensor and Device Monitoring';
$activePage = 'devices';
require 'layout.php';